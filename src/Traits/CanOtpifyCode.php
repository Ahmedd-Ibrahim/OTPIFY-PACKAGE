<?php

namespace Bbim\Otpify\Traits;

use App\Enums\VerificationMethod;
use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Bbim\Otpify\Contracts\Otpifiable;
use Bbim\Otpify\Drivers\AbsherDriver;
use Bbim\Otpify\Drivers\EmailDriver;
use Bbim\Otpify\Drivers\FakeAbsherDriver;
use Bbim\Otpify\Drivers\FakeDriver;
use Bbim\Otpify\Drivers\TwilioSmsDriver;
use Bbim\Otpify\Exceptions\OtpCodeAdditionalCheckException;
use Bbim\Otpify\Exceptions\OtpCodeAlreadyUsedException;
use Bbim\Otpify\Exceptions\OtpCodeExpiredException;
use Bbim\Otpify\Exceptions\OtpCodeIncorrectException;
use Bbim\Otpify\Exceptions\OtpCodeNotFoundException;
use Bbim\Otpify\Exceptions\OtpifiableNotEqualAuthUserException;
use Bbim\Otpify\Facades\Otpify;
use Bbim\Otpify\Models\OtpifyCode;

trait CanOtpifyCode
{
    /**
     *  createOtpifyCode
     *
     * @param  mixed  $code
     * @param  Model|null  $initiator
     */
    public function createOtpifyCode(
        $code,
        Otpifiable $otpifiable,
        Model|Otpifiable|null $initiator = null,
        array $data = []
    ): OtpifyCode {
        return OtpifyCode::create([
            'id' => (string) Str::uuid(),
            'initiator_id' => optional($initiator)->getKey(),
            'initiator_type' => optional($initiator)->getMorphClass(),
            'otpifiable_id' => $otpifiable->getKey(),
            'otpifiable_type' => $otpifiable->getMorphClass(),
            'otp_code' => $code,
            'expiration_date' => now()->addMinutes((int)config('otpify.code_expiration_time')),
            'data' => $data,
            'driver' => $this->getDriverName(),
        ]);
    }

    /**
     * @throws OtpCodeAdditionalCheckException
     * @throws OtpCodeAlreadyUsedException
     * @throws OtpCodeExpiredException
     * @throws OtpCodeIncorrectException
     * @throws OtpifiableNotEqualAuthUserException
     */
    public function verifyOtpifyCode(OtpifyCode $otpifyCode, Request $request, $code, ?Closure $additionalCheckCallback = null): void
    {
        if (auth()->user() != null) {
            if (auth()->user()->getAuthIdentifier() !== $otpifyCode->otpifiable_id) {
                throw new OtpifiableNotEqualAuthUserException();
            }
        }

        if (! Hash::check($code, $otpifyCode->otp_code)) {
            throw new OtpCodeIncorrectException;
        }

        if ($otpifyCode->expired_at != null) {
            throw new OtpCodeAlreadyUsedException;
        }

        if ($this->isCodeExpired($otpifyCode->expiration_date)) {
            throw new OtpCodeExpiredException;
        }

        if ($additionalCheckCallback) {
            if (! $additionalCheckCallback($request, $otpifyCode)) {
                throw new OtpCodeAdditionalCheckException;
            }
        }
    }

    /**
     * @throws OtpCodeNotFoundException
     */
    public function getOtpifyCode($vid): OtpifyCode
    {
        $otpifyCode = OtpifyCode::where('id', $vid)->first();

        if (! $otpifyCode) {
            throw new OtpCodeNotFoundException;
        }

        return $otpifyCode;
    }

    public function isCodeExpired($expirationDate): bool
    {
        return $expirationDate->lt(now());
    }

    public function setOtpExpiredAt(OtpifyCode $otpifyCode): void
    {
        $otpifyCode->update(['expired_at' => now()]);
    }

    public function createAuthorizationToken(array $data, User $user)
    {
        return Otpify::generateAuthorizationToken($data, $user);
    }

    private function getDriverName(): string
    {
        $driverNameArray = explode('\\', get_class());
        $driverName = end($driverNameArray);
        $parts = explode('Driver', $driverName);

        return Str::snake($parts[0]);
    }
    private function getVerificationMethod(): string
    {
        return match (get_class()) {
            TwilioSmsDriver::class => VerificationMethod::Phone,
            EmailDriver::class, FakeDriver::class, FakeAbsherDriver::class, AbsherDriver::class => VerificationMethod::Email,
        };
    }
}
