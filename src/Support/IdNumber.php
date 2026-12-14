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
 * Vietnam identity card number (CMND 9/12 digits and CCCD) patterns,
 * ported from phpviet/validation.
 */
final class IdNumber
{
    private static ?string $pattern = null;

    public static function isValid(mixed $value): bool
    {
        if (! is_string($value) && ! is_int($value)) {
            return false;
        }

        return preg_match(self::pattern(), (string) $value) === 1;
    }

    public static function pattern(): string
    {
        return self::$pattern ??= '~^(('.implode(')|(', [
            self::idPart(false),
            self::idPart(true),
            self::chipIdPart(),
        ]).'))\z~';
    }

    private static function idPart(bool $old): string
    {
        [$range1, $range2] = $old ? [7, 6] : [10, 9];

        return strtr('((::head1::)\d{::range1::})|((::head2::)\d{::range2::})', [
            '::head1::' => implode('|', ['0[0-8]', '1[0-9]', '2[0-9]', '3[0-8]']),
            '::head2::' => implode('|', ['09[015]', '23[01]', '245', '28[015]']),
            '::range1::' => (string) $range1,
            '::range2::' => (string) $range2,
        ]);
    }

    private static function chipIdPart(): string
    {
        return strtr('(::head::)\d{10}', [
            '::head::' => implode('|', [
                '0[012468]', '1[0124579]', '2[024-7]', '3[013-8]', '4[0245689]',
                '5[12468]', '6[024678]', '7[024579]', '8[0234679]', '9[1-6]',
            ]),
        ]);
    }
}
