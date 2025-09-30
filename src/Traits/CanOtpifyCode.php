<?php

namespace Bbim\Otpify\Traits;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Bbim\Otpify\Contracts\Otpifiable;
use Bbim\Otpify\Exceptions\OtpCodeAdditionalCheckException;
use Bbim\Otpify\Exceptions\OtpCodeAlreadyUsedException;
use Bbim\Otpify\Exceptions\OtpCodeExpiredException;
use Bbim\Otpify\Exceptions\OtpCodeIncorrectException;
use Bbim\Otpify\Exceptions\OtpCodeNotFoundException;
use Bbim\Otpify\Exceptions\OtpifiableNotEqualAuthUserException;
use Bbim\Otpify\Facades\Otpify;
use Bbim\Otpify\Models\OtpifyCode;
use Bbim\Otpify\Traits\DispatchesOtpEvents;

trait CanOtpifyCode
{
    use DispatchesOtpEvents;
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
        $modelClass = $this->getOtpifyCodeModel();

        return $modelClass::create([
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
        $this->dispatchOtpVerifying($otpifyCode, $code);

        try {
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

            $this->dispatchOtpVerified($otpifyCode);
        } catch (\Throwable $e) {
            $this->dispatchOtpVerificationFailed($otpifyCode, $code, $e);
            throw $e;
        }
    }

    /**
     * @throws OtpCodeNotFoundException
     */
    public function getOtpifyCode($vid): OtpifyCode
    {
        $modelClass = $this->getOtpifyCodeModel();
        $otpifyCode = $modelClass::where('id', $vid)->first();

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

    public function createAuthorizationToken(array $data, Model|Otpifiable $user)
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
        $driverName = $this->getDriverName();
        return config("otpify.verification_methods.{$driverName}", 'email');
    }

    /**
     * Get the OtpifyCode model class.
     *
     * @return string
     */
    protected function getOtpifyCodeModel(): string
    {
        return config('otpify.models.otp_code', \Bbim\Otpify\Models\OtpifyCode::class);
    }
}
