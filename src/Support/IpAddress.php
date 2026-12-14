<?php

declare(strict_types=1);

/**
 * @link https://github.com/quochao5622/laravel-validation
 *
 * @copyright (c) PHP Viet
 * @license [MIT](https://opensource.org/licenses/MIT)
 */

namespace PHPViet\Laravel\Validation\Support;

use IPLib\Address\AddressInterface;
use IPLib\Address\Type;
use IPLib\Factory;
use InvalidArgumentException;

/**
 * Checks whether an IP address belongs to a Vietnam range
 * (logic and range data ported from phpviet/validation).
 */
final class IpAddress
{
    public const IPV4 = Type::T_IPv4;

    public const IPV6 = Type::T_IPv6;

    /** @var array<string, array<int|string, mixed>> */
    private static array $ranges = [];

    public static function isVietnam(mixed $value, ?int $version = null): bool
    {
        if ($version !== null && $version !== self::IPV4 && $version !== self::IPV6) {
            throw new InvalidArgumentException(sprintf(
                'Only versions %d, %d are supported: %d given',
                self::IPV4,
                self::IPV6,
                $version
            ));
        }

        if (! is_string($value) || ($ip = Factory::parseAddressString($value)) === null) {
            return false;
        }

        $actual = $ip->getAddressType();

        if ($version !== null && $actual !== $version) {
            return false;
        }

        $ranges = self::findRanges($value, $actual);

        return $ranges !== null && self::inRanges($ip, $ranges);
    }

    /**
     * @return list<array{0: string, 1: string}>|null
     */
    private static function findRanges(string $ip, int $version): ?array
    {
        if ($version === self::IPV4) {
            $keys = explode('.', $ip);
            $map = self::load('v4');
        } else {
            $keys = explode(':', $ip);
            $map = self::load('v6');
        }

        while (($key = array_shift($keys)) !== null) {
            if (isset($map[$key])) {
                $map = $map[$key];

                continue;
            }

            return $map['range'] ?? null;
        }

        return null;
    }

    /**
     * @param  list<array{0: string, 1: string}>  $ranges
     */
    private static function inRanges(AddressInterface $ip, array $ranges): bool
    {
        foreach ($ranges as [$begin, $end]) {
            $subnet = Factory::getRangeFromBoundaries($begin, $end);

            if ($subnet !== null && $subnet->contains($ip)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array<int|string, mixed>
     */
    private static function load(string $family): array
    {
        return self::$ranges[$family] ??= require __DIR__.'/../../resources/data/ip-'.$family.'-range.php';
    }
}
