<?php

namespace Bbim\Otpify\Events;

use Bbim\Otpify\Models\OtpifyCode;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OtpVerifying
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public OtpifyCode $otpifyCode,
        public string $code
    ) {}
}
