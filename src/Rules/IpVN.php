<?php

declare(strict_types=1);

/**
 * @link https://github.com/quochao5622/laravel-validation
 *
 * @copyright (c) PHP Viet
 * @license [MIT](https://opensource.org/licenses/MIT)
 */

namespace PHPViet\Laravel\Validation\Rules;

use PHPViet\Laravel\Validation\Support\IpAddress;

/**
 * @author Vuong Minh <vuongxuongminh@gmail.com>
 *
 * @since 1.0.0
 */
class IpVN extends CallableRule
{
    public const IPV4 = IpAddress::IPV4;

    public const IPV6 = IpAddress::IPV6;

    public function __construct(protected ?int $version = null)
    {
    }

    public function passes($attribute, $value): bool
    {
        return IpAddress::isVietnam($value, $this->version);
    }

    public function message(): string
    {
        return match ($this->version) {
            self::IPV4 => __('phpVietValidation::validation.ip.v4'),
            self::IPV6 => __('phpVietValidation::validation.ip.v6'),
            default => __('phpVietValidation::validation.ip.default'),
        };
    }
}
