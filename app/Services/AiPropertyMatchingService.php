<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\Project;
use Illuminate\Support\Str;

class AiPropertyMatchingService
{
    /**
     * @return array{
     *     budget: ?string,
     *     location: ?string,
     *     unit_type: ?string,
     *     keywords: list<string>,
     *     has_criteria: bool
     * }
     */
    public function requirements(Lead $lead): array
    {
        $budget = $lead->budget ? trim($lead->budget) : null;
        $location = collect([$lead->location, $lead->city])->filter()->unique()->implode(', ') ?: null;
        $unitType = $this->detectBhkLabel($lead) ?? ($lead->property_type ? trim($lead->property_type) : null);
        $keywords = $this->extractKeywords($lead);

        return [
            'budget' => $budget,
            'location' => $location,
            'unit_type' => $unitType,
            'keywords' => $keywords,
            'has_criteria' => $budget || $location || $unitType || $keywords !== [],
        ];
    }

    /**
     * @return list<array{
     *     project: Project,
     *     score: int,
     *     match_label: string,
     *     reasons: list<string>,
     *     insight: string
     * }>
     */
    public function matches(Lead $lead, ?int $limit = null): array
    {
        $limit = $limit ?? (int) config('ai_property_match.max_suggestions', 5);
        $minScore = (int) config('ai_property_match.min_score', 35);
        $requirements = $this->requirements($lead);

        if (! $requirements['has_criteria']) {
            return [];
        }

        $budgetRange = $this->parseBudgetRange($lead->budget);
        $bhkKey = $this->detectBhkKey($lead);
        $keywords = $requirements['keywords'];
        $locationTokens = $this->locationTokens($lead);

        $query = Project::query()->when(
            config('ai_property_match.active_only', true),
            fn ($q) => $q->where('staus', 1)
        );

        if ($lead->company_id) {
            $query->where('company_id', $lead->company_id);
        }

        $candidates = $query->orderBy('name')->get();
        $results = [];

        foreach ($candidates as $project) {
            $scores = $this->scoreProject($project, $budgetRange, $bhkKey, $locationTokens, $keywords);
            $score = (int) round($scores['total']);

            if ($score < $minScore) {
                continue;
            }

            $results[] = [
                'project' => $project,
                'score' => $score,
                'match_label' => $this->matchLabel($score),
                'reasons' => $scores['reasons'],
                'insight' => $this->buildInsight($score, $scores['reasons']),
            ];
        }

        usort($results, fn ($a, $b) => $b['score'] <=> $a['score'] ?: strcmp($a['project']->name, $b['project']->name));

        return array_slice($results, 0, $limit);
    }

    /**
     * @param  array{min: ?float, max: ?float}|null  $budgetRange
     * @param  list<string>  $locationTokens
     * @param  list<string>  $keywords
     * @return array{total: float, reasons: list<string>}
     */
    private function scoreProject(Project $project, ?array $budgetRange, ?string $bhkKey, array $locationTokens, array $keywords): array
    {
        $weights = config('ai_property_match.weights', []);
        $reasons = [];
        $weighted = 0.0;
        $totalWeight = 0.0;

        if ($budgetRange) {
            $budgetScore = $this->scoreBudget($project, $budgetRange);
            $weighted += $budgetScore * ($weights['budget'] ?? 35);
            $totalWeight += $weights['budget'] ?? 35;
            if ($budgetScore >= 70) {
                $reasons[] = 'Within budget';
            } elseif ($budgetScore >= 40) {
                $reasons[] = 'Close to budget';
            }
        }

        if ($locationTokens !== []) {
            $locationScore = $this->scoreLocation($project, $locationTokens);
            $weighted += $locationScore * ($weights['location'] ?? 30);
            $totalWeight += $weights['location'] ?? 30;
            if ($locationScore >= 70) {
                $reasons[] = 'Location match';
            }
        }

        if ($bhkKey) {
            $unitScore = $this->scoreUnitType($project, $bhkKey);
            $weighted += $unitScore * ($weights['unit_type'] ?? 25);
            $totalWeight += $weights['unit_type'] ?? 25;
            if ($unitScore >= 80) {
                $reasons[] = config('projects.unit_type_options.'.$bhkKey, 'Unit type').' available';
            }
        }

        if ($keywords !== []) {
            $keywordScore = $this->scoreKeywords($project, $keywords);
            $weighted += $keywordScore * ($weights['keywords'] ?? 10);
            $totalWeight += $weights['keywords'] ?? 10;
            if ($keywordScore >= 60) {
                $reasons[] = 'Near '.Str::title($keywords[0]);
            }
        }

        if ($totalWeight === 0.0) {
            return ['total' => 0, 'reasons' => []];
        }

        return [
            'total' => $weighted / $totalWeight,
            'reasons' => array_values(array_unique($reasons)),
        ];
    }

    /**
     * @param  array{min: ?float, max: ?float}  $budgetRange
     */
    private function scoreBudget(Project $project, array $budgetRange): float
    {
        $leadMin = $budgetRange['min'];
        $leadMax = $budgetRange['max'];

        if ($project->price_min === null && $project->price_max === null) {
            return 50;
        }

        $projMin = (float) ($project->price_min ?? $project->price_max);
        $projMax = (float) ($project->price_max ?? $project->price_min);

        if ($leadMin !== null && $leadMax !== null && $projMax >= $leadMin && $projMin <= $leadMax) {
            $target = ($leadMin + $leadMax) / 2;
            $mid = ($projMin + $projMax) / 2;

            return max(70, 100 - (abs($target - $mid) / max($target, 1)) * 40);
        }

        if ($leadMin !== null && $leadMax === null) {
            $target = $leadMin;
            if ($target >= $projMin && $target <= $projMax) {
                return 100;
            }
            $tolerance = $target * ((int) config('ai_property_match.budget_tolerance_percent', 15) / 100);
            $nearest = min(abs($target - $projMin), abs($target - $projMax));

            return max(0, 100 - ($nearest / max($tolerance, 1)) * 50);
        }

        return 40;
    }

    /**
     * @param  list<string>  $tokens
     */
    private function scoreLocation(Project $project, array $tokens): float
    {
        $haystack = $this->normalize($this->projectSearchText($project));
        $best = 0.0;

        foreach ($tokens as $token) {
            if ($token === '' || strlen($token) < 3) {
                continue;
            }
            if (str_contains($haystack, $token)) {
                $best = max($best, 100.0);
                continue;
            }
            similar_text($token, $this->normalize($project->city ?? ''), $cityPct);
            similar_text($token, $this->normalize($project->location ?? ''), $locPct);
            $best = max($best, $cityPct, $locPct * 0.9);
        }

        return min(100, $best);
    }

    private function scoreUnitType(Project $project, string $bhkKey): float
    {
        $types = $project->unit_types ?? [];

        if ($types === []) {
            return 35;
        }

        if (in_array($bhkKey, $types, true)) {
            return 100;
        }

        $wantedBhk = (int) preg_replace('/\D/', '', $bhkKey);
        foreach ($types as $type) {
            $num = (int) preg_replace('/\D/', '', (string) $type);
            if ($num > 0 && abs($num - $wantedBhk) === 1) {
                return 65;
            }
        }

        if (in_array('villa', $types, true) && str_contains($bhkKey, 'villa')) {
            return 90;
        }

        return 15;
    }

    /**
     * @param  list<string>  $keywords
     */
    private function scoreKeywords(Project $project, array $keywords): float
    {
        $haystack = $this->normalize($this->projectSearchText($project));
        $hits = 0;

        foreach ($keywords as $keyword) {
            if ($keyword !== '' && str_contains($haystack, $this->normalize($keyword))) {
                $hits++;
            }
        }

        if ($hits === 0) {
            return 0;
        }

        return min(100, ($hits / count($keywords)) * 100);
    }

    private function projectSearchText(Project $project): string
    {
        return collect([
            $project->name,
            $project->location,
            $project->city,
            $project->state,
            $project->description,
            $project->highlights,
            $project->builder_name,
            $project->maps_url,
        ])->filter()->implode(' ');
    }

    /**
     * @return list<string>
     */
    private function locationTokens(Lead $lead): array
    {
        $parts = collect([$lead->city, $lead->location])
            ->filter()
            ->flatMap(fn ($v) => preg_split('/[,|\/\-]+/', (string) $v))
            ->map(fn ($v) => $this->normalize(trim($v)))
            ->filter(fn ($v) => strlen($v) >= 3)
            ->unique()
            ->values()
            ->all();

        return $parts;
    }

    /**
     * @return list<string>
     */
    private function extractKeywords(Lead $lead): array
    {
        $text = collect([$lead->location, $lead->notes, $lead->project])
            ->filter()
            ->implode(' ');

        $keywords = [];

        if (preg_match('/\bnear\s+([^,.;]+)/iu', $text, $m)) {
            $keywords[] = trim($m[1]);
        }

        if (preg_match_all('/\b([a-z][a-z0-9]*(?:\s+[a-z][a-z0-9]*){0,3}\s+road|highway|sector\s*\d+)\b/iu', $text, $matches)) {
            foreach ($matches[1] as $phrase) {
                $keywords[] = trim($phrase);
            }
        }

        return collect($keywords)
            ->map(fn ($k) => trim($k))
            ->filter(fn ($k) => strlen($k) >= 4)
            ->unique()
            ->take(3)
            ->values()
            ->all();
    }

    private function detectBhkKey(Lead $lead): ?string
    {
        $text = collect([$lead->property_type, $lead->notes, $lead->location, $lead->project])
            ->filter()
            ->implode(' ');

        if (preg_match('/\b(\d)\s*bhk\b/i', $text, $m)) {
            return $m[1].'_bhk';
        }

        if (preg_match('/\b(studio|villa|penthouse|plot)\b/i', $text, $m)) {
            return Str::lower($m[1]);
        }

        return null;
    }

    private function detectBhkLabel(Lead $lead): ?string
    {
        $key = $this->detectBhkKey($lead);

        if (! $key) {
            return null;
        }

        return config('projects.unit_type_options.'.$key, strtoupper(str_replace('_', ' ', $key)));
    }

    /**
     * @return array{min: ?float, max: ?float}|null
     */
    private function parseBudgetRange(?string $budget): ?array
    {
        if (! $budget || trim($budget) === '') {
            return null;
        }

        $text = trim($budget);

        if (preg_match_all('/([\d.]+)\s*(crore|cr|lakh|lac|l)\b/i', $text, $matches, PREG_SET_ORDER)) {
            $values = [];
            foreach ($matches as $match) {
                $values[] = $this->amountToRupees((float) $match[1], $match[2]);
            }
            if (count($values) === 1) {
                $v = $values[0];

                return ['min' => $v, 'max' => null];
            }
            if (count($values) >= 2) {
                sort($values);

                return ['min' => $values[0], 'max' => $values[count($values) - 1]];
            }
        }

        if (preg_match('/([\d.]+)/', $text, $m)) {
            $num = (float) $m[1];
            if ($num >= 100000) {
                return ['min' => $num, 'max' => null];
            }
            if ($num >= 1000) {
                return ['min' => $num * 1000, 'max' => null];
            }

            return ['min' => $num * 100000, 'max' => null];
        }

        return null;
    }

    private function amountToRupees(float $amount, string $unit): float
    {
        $unit = Str::lower($unit);

        if (in_array($unit, ['crore', 'cr'], true)) {
            return $amount * 10000000;
        }

        return $amount * 100000;
    }

    private function normalize(string $value): string
    {
        return Str::lower(preg_replace('/\s+/', ' ', trim($value)) ?? '');
    }

    private function matchLabel(int $score): string
    {
        return match (true) {
            $score >= 85 => 'Excellent match',
            $score >= 70 => 'Strong match',
            $score >= 55 => 'Good match',
            default => 'Possible match',
        };
    }

    /**
     * @param  list<string>  $reasons
     */
    private function buildInsight(int $score, array $reasons): string
    {
        if ($score >= 85) {
            return 'Top pick — aligns closely with this lead\'s budget, location, and unit preference.';
        }
        if ($reasons !== []) {
            return 'Recommended based on '.Str::lower(implode(', ', array_slice($reasons, 0, 2))).'.';
        }

        return 'Worth sharing with the lead for comparison.';
    }

    public function formatBudgetShort(?string $budget): ?string
    {
        if (! $budget) {
            return null;
        }

        $range = $this->parseBudgetRange($budget);
        if (! $range) {
            return $budget;
        }

        $fmt = function (?float $rupees) {
            if ($rupees === null) {
                return null;
            }
            if ($rupees >= 10000000) {
                return rtrim(rtrim(number_format($rupees / 10000000, 1), '0'), '.').'Cr';
            }

            return rtrim(rtrim(number_format($rupees / 100000, 1), '0'), '.').'L';
        };

        if ($range['max'] !== null && $range['min'] !== null) {
            return $fmt($range['min']).' – '.$fmt($range['max']);
        }

        return $fmt($range['min']);
    }
}
