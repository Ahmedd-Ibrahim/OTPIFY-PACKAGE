<?php

namespace Bbim\Otpify\Events;

use Bbim\Otpify\Contracts\Otpifiable;
use Bbim\Otpify\Models\OtpifyCode;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OtpSent
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Otpifiable $otpifiable,
        public OtpifyCode $otpifyCode
    ) {}
}
