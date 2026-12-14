<?php

declare(strict_types=1);

/**
 * @link https://github.com/quochao5622/laravel-validation
 *
 * @copyright (c) PHP Viet
 * @license [MIT](https://opensource.org/licenses/MIT)
 */

namespace PHPViet\Laravel\Validation\Support;

/**
 * Vietnam phone number patterns (logic ported from phpviet/validation).
 */
final class PhoneNumber
{
    private const MOBILE_HEADS = ['3[2-9]', '5[2689]', '7[06-9]', '8[1-9]', '9[0-9]'];

    private const LAND_LINE_HEADS = [
        '20[3-9]', '21[0-689]', '22[0-25-9]', '23[2-9]', '24[0-9]',
        '25[124-9]', '26[0-39]', '27[0-7]', '28[0-9]', '29[0-4679]',
    ];

    public static function isMobile(mixed $value): bool
    {
        return self::match(self::MOBILE_HEADS, $value);
    }

    public static function isLandLine(mixed $value): bool
    {
        return self::match(self::LAND_LINE_HEADS, $value);
    }

    /**
     * @param  list<string>  $heads
     */
    private static function match(array $heads, mixed $value): bool
    {
        if (! is_string($value) && ! is_int($value)) {
            return false;
        }

        return preg_match('~^(\+?84|0)('.implode('|', $heads).')\d{7}\z~', (string) $value) === 1;
    }
}
