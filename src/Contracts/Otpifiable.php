<?php

namespace Bbim\Otpify\Contracts;

use Illuminate\Http\Request;

interface Otpifiable
{
    public function doesRequireVerifyingByOtp(Request $request): bool;

    public function getPhoneNumber(): \Propaganistas\LaravelPhone\PhoneNumber;

    public function getNationalId(): string;

    public function getMorphClass();

    public function getKey();
}
