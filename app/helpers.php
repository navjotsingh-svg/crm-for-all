<?php

if (! function_exists('crm_label')) {
    function crm_label(string $key): string
    {
        $company = auth()->user()?->company;

        return app(\App\Services\IndustryService::class)->label($key, $company);
    }
}

if (! function_exists('company_has_module')) {
    function company_has_module(string $module): bool
    {
        return app(\App\Services\IndustryService::class)->currentCompanyHasModule($module);
    }
}

if (! function_exists('inr')) {
    /**
     * Format an amount in Indian Rupees (INR).
     */
    function inr(float|int|string|null $amount, bool $showDecimals = false): string
    {
        $value = (float) ($amount ?? 0);
        $symbol = config('currency.symbol', '₹');
        $decimals = $showDecimals ? 2 : (floor($value) === $value ? 0 : 2);

        return $symbol . number_format($value, $decimals);
    }
}
