<?php

namespace Bim\Otpify\Drivers;

use App\Support\Sms\Events\SmsSent;
use Closure;
use Illuminate\Http\Request;
use Bim\Otpify\Contracts\{Otpifiable, OtpifyDriverInterface};
use Bim\Otpify\Exceptions\{OtpCodeAdditionalCheckException, OtpCodeAlreadyUsedException, OtpCodeExpiredException, OtpCodeIncorrectException, OtpCodeNotFoundException};
use Bim\Otpify\Models\OtpifyCode;
use Bim\Otpify\Traits\CanOtpifyCode;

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
