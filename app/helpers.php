<?php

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
