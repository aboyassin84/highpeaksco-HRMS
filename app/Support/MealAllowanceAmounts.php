<?php

namespace App\Support;

/**
 * بدل الإعاشة يُحسب دائماً بالدينار.
 * لموظف الدولار يكون المبلغ خارج صافي الدولار.
 * اللقطات القديمة التي خُزنت فيها إعاشة الدولار بالدولار تبقى كما هي.
 */
class MealAllowanceAmounts
{
    public static function fromRow($row): array
    {
        $get = function (string $key, $default = null) use ($row) {
            if (is_array($row)) {
                return $row[$key] ?? $default;
            }

            return $row->{$key} ?? $default;
        };

        $currency = $get('currency', 'LYD') ?: 'LYD';
        $meal = (float) ($get('meal_allowance', 0) ?? 0);
        $mealLyd = (float) ($get('meal_allowance_in_lyd', 0) ?? 0);
        $mealCurrency = $get('meal_currency');
        $flag = $get('meal_separate_from_net');

        $alreadyLyd = $mealCurrency === 'LYD'
            || $currency !== 'USD'
            || $mealLyd > 0
            || $flag === true
            || $flag === 1
            || $flag === '1';
        if ($alreadyLyd) {
            $lyd = $mealLyd > 0 ? $mealLyd : $meal;

            return [
                'lyd' => round($lyd, 2),
                'usd' => 0.0,
                'separate' => $currency === 'USD' && $lyd > 0,
            ];
        }

        return [
            'lyd' => 0.0,
            'usd' => round($meal, 2),
            'separate' => false,
        ];
    }

    public static function separateLyd($row): float
    {
        $meal = self::fromRow($row);

        return $meal['separate'] ? $meal['lyd'] : 0.0;
    }
}
