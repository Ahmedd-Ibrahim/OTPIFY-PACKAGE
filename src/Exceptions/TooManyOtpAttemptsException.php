<?php

namespace Bbim\Otpify\Exceptions;

use Exception;

class TooManyOtpAttemptsException extends Exception
{
    protected $message = 'Too many OTP attempts. Please try again later.';

    public function __construct(int $retryAfter = 0)
    {
        $this->message = $retryAfter > 0
            ? "Too many OTP attempts. Please try again in {$retryAfter} seconds."
            : 'Too many OTP attempts. Please try again later.';

        parent::__construct($this->message);
    }
}
