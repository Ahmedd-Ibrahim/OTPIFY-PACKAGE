<?php

namespace Bbim\Otpify\Contracts;

use Illuminate\Http\Request;
use Bbim\Otpify\Models\OtpifyCode;

interface OtpifyDriverInterface
{
    /**
     * Execute the driver logic.
     */
    public function send(Request $request, Otpifiable $otpifiable, array $data = []): OtpifyCode;

    /**
     * Execute the driver logic.
     */
    public function doesRequireVerifyingByOtp(Request $request, Otpifiable $otpifiable): bool;

    /**
     * Execute the driver logic.
     */
    public function verify(Request $request, $vid, $code, ?\Closure $additionalCheckCallback = null): string|bool;
}
