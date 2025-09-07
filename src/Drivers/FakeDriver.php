<?php

namespace Bbim\Otpify\Drivers;

use App\Support\Sms\Events\SmsSent;
use Closure;
use Illuminate\Http\Request;
use Bbim\Otpify\Contracts\{Otpifiable, OtpifyDriverInterface};
use Bbim\Otpify\Exceptions\{OtpCodeAdditionalCheckException, OtpCodeAlreadyUsedException, OtpCodeExpiredException, OtpCodeIncorrectException, OtpCodeNotFoundException};
use Bbim\Otpify\Models\OtpifyCode;
use Bbim\Otpify\Traits\CanOtpifyCode;

class FakeDriver implements OtpifyDriverInterface
{
    use CanOtpifyCode;

    /**
     * Execute the driver logic.
     */
    public function send(Request $request, Otpifiable $otpifiable, array $data = []): OtpifyCode
    {
        SmsSent::dispatch(
            'fake',
            [],
            [],
            now()
        );

        return $this->createOtpifyCode(2023, $otpifiable, $otpifiable);
    }

    /**
     * Execute the driver logic.
     */
    public function doesRequireVerifyingByOtp(Request $request, Otpifiable $otpifiable): bool
    {
        return $otpifiable->doesRequireVerifyingByOtp($request);
    }

    /**
     * Execute the driver logic.
     *
     * @param  mixed  $vid
     * @param  mixed  $code
     *
     * @throws OtpCodeAdditionalCheckException
     * @throws OtpCodeAlreadyUsedException
     * @throws OtpCodeExpiredException
     * @throws OtpCodeIncorrectException
     * @throws OtpCodeNotFoundException
     */
    public function verify(Request $request, $vid, $code, ?Closure $additionalCheckCallback = null): string|bool
    {
        $otpifyCode = $this->getOtpifyCode($vid);

        $this->verifyOtpifyCode($otpifyCode, $request, $code);

        $this->setOtpExpiredAt($otpifyCode);

        return true;
    }
}
