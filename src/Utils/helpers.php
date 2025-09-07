<?php

use Bbim\Otpify\Contracts\Otpifiable;

if (! function_exists('generateRandomCode')) {
    function generateRandomCode($digits)
    {
        return rand(pow(10, $digits - 1), pow(10, $digits) - 1);
    }
}

if (! function_exists('getOtpifiablePhoneNumber')) {
    function getOtpifiablePhoneNumber(Otpifiable $otpifiable)
    {
        $phoneNumber = $otpifiable->phone_number;

        if (method_exists($otpifiable, 'routeOtpForPhoneNumber')) {
            $phoneNumber = $otpifiable->routeOtpForPhoneNumber();
        }

        return $phoneNumber;
    }
}

if (! function_exists('getJudgingScoreMaxValue')) {
    function getJudgingScoreMaxValue(): int
    {
        return (int) config('judging.judging_score_max_value');
    }
}
