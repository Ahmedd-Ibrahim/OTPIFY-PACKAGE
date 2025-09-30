<?php

namespace Bbim\Otpify\Events;

use Bbim\Otpify\Models\OtpifyCode;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Throwable;

class OtpVerificationFailed
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public OtpifyCode $otpifyCode,
        public string $code,
        public Throwable $exception
    ) {}
}
