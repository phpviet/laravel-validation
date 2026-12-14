<?php

declare(strict_types=1);

/**
 * @link https://github.com/quochao5622/laravel-validation
 *
 * @copyright (c) PHP Viet
 * @license [MIT](https://opensource.org/licenses/MIT)
 */

namespace PHPViet\Laravel\Validation\Rules;

use Illuminate\Contracts\Validation\Rule;

/**
 * @author Vuong Minh <vuongxuongminh@gmail.com>
 *
 * @since 1.0.0
 */
abstract class CallableRule implements Rule
{
    /**
     * Cho phép dùng rule dưới dạng extension của Validator.
     */
    public function __invoke(string $attribute, mixed $value, mixed $parameters = null, mixed $validator = null): bool
    {
        return $this->passes($attribute, $value);
    }
}
