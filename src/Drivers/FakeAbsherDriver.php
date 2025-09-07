<?php

namespace Bbim\Otpify\Drivers;

use Closure;
use Illuminate\Http\Request;
use Bbim\Otpify\Contracts\Otpifiable;
use Bbim\Otpify\Contracts\OtpifyDriverInterface;
use Bbim\Otpify\Exceptions\OtpCodeAdditionalCheckException;
use Bbim\Otpify\Exceptions\OtpCodeAlreadyUsedException;
use Bbim\Otpify\Exceptions\OtpCodeExpiredException;
use Bbim\Otpify\Exceptions\OtpCodeIncorrectException;
use Bbim\Otpify\Exceptions\OtpCodeNotFoundException;
use Bbim\Otpify\Models\OtpifyCode;
use Bbim\Otpify\Traits\CanOtpifyCode;

class FakeAbsherDriver implements OtpifyDriverInterface
{
    use CanOtpifyCode;

    /**
     * Execute the driver logic.
     */
    public function send(Request $request, Otpifiable $otpifiable, array $data = []): OtpifyCode
    {
        return $this->createOtpifyCode(null, $otpifiable, $otpifiable);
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
        if ($otpifyCode->expired_at != null) {
            throw new OtpCodeAlreadyUsedException;
        }

        if ($this->isCodeExpired($otpifyCode->expiration_date)) {
            throw new OtpCodeExpiredException;
        }

        if ($additionalCheckCallback instanceof Closure && ! $additionalCheckCallback($request, $otpifyCode)) {
            throw new OtpCodeAdditionalCheckException;
        }

        if ($code === '2023') {
            $otpifyCode->otpifiable->update([
                'customer_details' => [
                    'issueLocationAr' => '',
                    'englishName' => 'Mahmod Mohammed Fahed Ali',
                    'arabicFatherName' => 'محمد',
                    'englishFatherName' => 'Mohammed',
                    'gender' => 'Male',
                    'dobHijri' => '1430/11/09',
                    'cardIssueDateHijri' => '1439/02/27',
                    'englishFirstName' => 'Mahmod',
                    'issueLocationEn' => '',
                    'cardIssueDateGregorian' => '2017/11/16',
                    'englishGrandFatherName' => 'Fahed',
                    'userid' => '2309470215',
                    'arabicGrandFatherName' => 'فهد',
                    'idVersionNo' => '4',
                    'arabicNationality' => 'الفلبين',
                    'arabicName' => 'محمود محمد فهد علي',
                    'arabicFirstName' => 'محمود',
                    'nationalityCode' => '315',
                    'nationality' => 'Philippines',
                    'dob' => '2009/10/28',
                    'englishFamilyName' => 'Ali',
                    'idExpiryDateHijri' => '1448/09/11',
                    'arabicFamilyName' => 'علي',
                    'idExpiryDateGregorian' => '2027/02/18',
                ],
            ]);

            $this->setOtpExpiredAt($otpifyCode);

            return true;
            // return $this->createAuthorizationToken($request->all());
        } else {
            throw new OtpCodeIncorrectException;
        }
    }
}
