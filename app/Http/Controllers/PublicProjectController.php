<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class PublicProjectController extends Controller
{
    public function show(string $shareToken): View
    {
        $project = Project::withoutGlobalScopes()
            ->with(['company', 'gallery', 'floorPlans', 'brochures'])
            ->where('share_token', $shareToken)
            ->where('public_enabled', true)
            ->where('staus', 1)
            ->firstOrFail();

        $company = $project->company;
        $whatsappNumber = $this->whatsappDigits($company?->phone);
        $inquiryMessage = rawurlencode(
            "Hi, I'm interested in {$project->name}".($project->city ? " ({$project->city})" : '').'. Please share more details.'
        );

        return view('public.project-show', [
            'project' => $project,
            'company' => $company,
            'whatsappUrl' => $whatsappNumber ? "https://wa.me/{$whatsappNumber}?text={$inquiryMessage}" : null,
            'callUrl' => $company?->phone ? 'tel:'.preg_replace('/\s+/', '', $company->phone) : null,
        ]);
    }

    private function whatsappDigits(?string $phone): ?string
    {
        if (! $phone) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);

        if ($digits === '') {
            return null;
        }

        if (strlen($digits) === 10) {
            return '91'.$digits;
        }

        return $digits;
    }
}
