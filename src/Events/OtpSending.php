<?php

namespace Bbim\Otpify\Events;

use Bbim\Otpify\Contracts\Otpifiable;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OtpSending
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Otpifiable $otpifiable,
        public string $code,
        public array $data = []
    ) {}
}
