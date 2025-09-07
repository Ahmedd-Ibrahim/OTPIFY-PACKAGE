<?php

namespace Bbim\Otpify\Facades;

use Bbim\Otpify\Models\OtpifyCode;
use Illuminate\Support\Facades\Facade;

/**
 * @method static verifyAuthorizationToken(mixed $input)
 * @method static generateAuthorizationToken(array $data)
 * @method static driver($otp_driver)
 * @method static getOtpifyDrivers()
 * @method static OtpifyCode send(mixed $request, User $user)
 */
class Otpify extends Facade
{
    /**
     * Get the registered name of the component.
     *
     *
     * @throws \RuntimeException
     */
    protected static function getFacadeAccessor(): string
    {
        return 'otpify';
    }
}
