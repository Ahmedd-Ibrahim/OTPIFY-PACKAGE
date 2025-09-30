<?php

namespace Bbim\Otpify\Contracts;

use Illuminate\Http\Request;
use Propaganistas\LaravelPhone\PhoneNumber;

interface Otpifiable
{
    public function doesRequireVerifyingByOtp(Request $request): bool;

    public function getPhoneNumber(): string|PhoneNumber;

    public function getNationalId(): string;

    public function getMorphClass();

    public function getKey();
}
