<?php

namespace App\Menu\Filters;

use App\Services\IndustryService;
use Illuminate\Support\Facades\Auth;
use JeroenNoten\LaravelAdminLte\Menu\Filters\FilterInterface;

class IndustryModuleFilter implements FilterInterface
{
    public function __construct(
        private IndustryService $industries
    ) {}

  /**
   * @param  array<string, mixed>  $item
   * @return array<string, mixed>
   */
    public function transform($item)
    {
        if (empty($item['industry_module'])) {
            return $item;
        }

        $user = Auth::user();

        if (! $user || ! $user->company_id) {
            $item['restricted'] = true;

            return $item;
        }

        $company = $user->relationLoaded('company') ? $user->company : $user->company()->first();

        if (! $company || ! $this->industries->companyHasModule($company, $item['industry_module'])) {
            $item['restricted'] = true;

            return $item;
        }

        $item = $this->applyDynamicLabels($item, $company);

        return $item;
    }

  /**
   * @param  array<string, mixed>  $item
   * @return array<string, mixed>
   */
    private function applyDynamicLabels(array $item, $company): array
    {
        return match ($item['industry_module']) {
            'products' => array_merge($item, ['text' => $this->industries->label('project_plural', $company)]),
            'catalog_links' => array_merge($item, ['text' => $this->industries->label('catalog_links', $company)]),
            default => $item,
        };
    }
}
