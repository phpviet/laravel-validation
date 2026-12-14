<?php

declare(strict_types=1);

/**
 * @link https://github.com/quochao5622/laravel-validation
 *
 * @copyright (c) PHP Viet
 * @license [MIT](https://opensource.org/licenses/MIT)
 */

namespace PHPViet\Laravel\Validation\Rules;

use PHPViet\Laravel\Validation\Support\PhoneNumber;

/**
 * @author Vuong Minh <vuongxuongminh@gmail.com>
 *
 * @since 1.0.0
 */
class MobileVN extends CallableRule
{
    public function passes($attribute, $value): bool
    {
        return PhoneNumber::isMobile($value);
    }

    public function message(): string
    {
        return __('phpVietValidation::validation.mobile');
    }
}
