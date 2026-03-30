<?php

namespace App\Services\Captcha;

use App\Exceptions\Auth\CaptchaNotConfiguredException;
use App\Exceptions\Auth\CaptchaResponseMissingException;
use App\Exceptions\Auth\CaptchaVerificationFailedException;
use App\Exceptions\Auth\CaptchaVerificationUnavailableException;
use App\Exceptions\Auth\InvalidCaptchaVerificationResponseException;
use App\Models\Auth\RegistrationCaptchaChallenge;
use App\Models\Captcha\RegistrationCaptchaConfiguration;
use App\Models\Captcha\RegistrationCaptchaVerificationRequest;
use App\Models\Captcha\RegistrationCaptchaVerificationResult;

final class GoogleRecaptchaService implements IGoogleRecaptchaService
{
    private const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    // This method creates the default captcha service with environment configuration.
    public static function createDefault(): self
    {
        return new self(new RegistrationCaptchaConfiguration(
            trim((string) getenv('GOOGLE_RECAPTCHA_SITE_KEY')),
            trim((string) getenv('GOOGLE_RECAPTCHA_SECRET_KEY')),
        ));
    }

    // This method creates the captcha service with the provided configuration model.
    public function __construct(
        private readonly RegistrationCaptchaConfiguration $configuration,
    ) {}

    // This method creates the public registration captcha challenge for the register page.
    public function createChallenge(): RegistrationCaptchaChallenge
    {
        return new RegistrationCaptchaChallenge($this->configuration->siteKey);
    }

    // This method validates the submitted registration captcha response.
    public function validateResponse(string $responseToken, string $remoteIp = ''): void
    {
        $token = trim($responseToken);
        $this->ensureConfigured();

        if ($token === '') {
            throw new CaptchaResponseMissingException();
        }

        $request = new RegistrationCaptchaVerificationRequest(
            $this->configuration->secretKey,
            $token,
            trim($remoteIp),
        );

        if ($this->verify($request)->isValid) {
            return;
        }

        throw new CaptchaVerificationFailedException();
    }

    // This method blocks registration when the Google reCAPTCHA keys are missing.
    private function ensureConfigured(): void
    {
        if ($this->configuration->siteKey !== '' && $this->configuration->secretKey !== '') {
            return;
        }

        throw new CaptchaNotConfiguredException();
    }

    // This method sends the verification request and returns the typed verification result.
    private function verify(RegistrationCaptchaVerificationRequest $request): RegistrationCaptchaVerificationResult
    {
        return $this->decodeVerification($this->sendVerification($request));
    }

    // This method sends the raw Google verification request and returns the response body.
    private function sendVerification(RegistrationCaptchaVerificationRequest $request): string
    {
        $curl = curl_init();

        curl_setopt($curl, CURLOPT_URL, self::VERIFY_URL);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $this->buildRequestBody($request));
        curl_setopt($curl, CURLOPT_TIMEOUT, 10);

        $body = curl_exec($curl);
        $error = curl_error($curl);
        $curl = null;

        if ($body !== false && $error === '') {
            return (string) $body;
        }

        throw new CaptchaVerificationUnavailableException();
    }

    // This method builds the Google verification request body from the typed request model.
    private function buildRequestBody(RegistrationCaptchaVerificationRequest $request): string
    {
        $body = 'secret=' . rawurlencode($request->secretKey);
        $body .= '&response=' . rawurlencode($request->responseToken);

        if ($request->remoteIp !== '') {
            $body .= '&remoteip=' . rawurlencode($request->remoteIp);
        }

        return $body;
    }

    // This method decodes the raw Google verification response into a typed result model.
    private function decodeVerification(string $body): RegistrationCaptchaVerificationResult
    {
        $decoded = json_decode($body);

        if ($decoded instanceof \stdClass && property_exists($decoded, 'success')) {
            return new RegistrationCaptchaVerificationResult((bool) $decoded->success);
        }

        throw new InvalidCaptchaVerificationResponseException();
    }
}
