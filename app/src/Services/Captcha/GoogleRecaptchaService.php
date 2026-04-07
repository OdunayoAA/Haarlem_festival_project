<?php

namespace App\Services\Captcha;

use App\Exceptions\ConflictException;
use App\Exceptions\ValidationException;
use App\Models\Auth\RegistrationCaptchaChallenge;
use App\Models\Captcha\RegistrationCaptchaConfiguration;
use App\Models\Captcha\RegistrationCaptchaVerificationRequest;
use App\Models\Captcha\RegistrationCaptchaVerificationResult;

final class GoogleRecaptchaService implements IGoogleRecaptchaService
{
    private const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    // Creates the default captcha service with environment configuration. //
    public static function createDefault(): self
    {
        return new self(new RegistrationCaptchaConfiguration(
            trim((string) getenv('GOOGLE_RECAPTCHA_SITE_KEY')),
            trim((string) getenv('GOOGLE_RECAPTCHA_SECRET_KEY')),
        ));
    }

    // Creates the captcha service with the provided configuration model. //
    public function __construct(
        private readonly RegistrationCaptchaConfiguration $configuration,
    ) {}

    // Creates the public registration captcha challenge for the register page. //
    public function createChallenge(): RegistrationCaptchaChallenge
    {
        return new RegistrationCaptchaChallenge($this->configuration->siteKey);
    }

    // Validates one submitted registration captcha response. //
    public function validateResponse(string $responseToken, string $remoteIp = ''): void
    {
        $token = trim($responseToken);
        $this->ensureConfigured();

        if ($token === '') {
            throw new ValidationException('Please complete the captcha challenge.');
        }

        $request = new RegistrationCaptchaVerificationRequest(
            $this->configuration->secretKey,
            $token,
            trim($remoteIp),
        );

        if ($this->verify($request)->isValid) {
            return;
        }

        throw new ValidationException('Captcha verification failed. Please try again.');
    }

    // Blocks registration when the Google reCAPTCHA keys are missing. //
    private function ensureConfigured(): void
    {
        if ($this->configuration->siteKey !== '' && $this->configuration->secretKey !== '') {
            return;
        }

        throw new ConflictException('Registration is temporarily unavailable. Google reCAPTCHA is not configured.');
    }

    // Sends the verification request and returns the typed verification result. //
    private function verify(RegistrationCaptchaVerificationRequest $request): RegistrationCaptchaVerificationResult
    {
        return $this->decodeVerification($this->sendVerification($request));
    }

    // Sends the raw Google verification request and returns the response body. //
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

        throw new ConflictException('Captcha verification is temporarily unavailable. Please try again later.');
    }

    // Builds the Google verification request body from the typed request model. //
    private function buildRequestBody(RegistrationCaptchaVerificationRequest $request): string
    {
        $body = 'secret=' . rawurlencode($request->secretKey);
        $body .= '&response=' . rawurlencode($request->responseToken);

        if ($request->remoteIp !== '') {
            $body .= '&remoteip=' . rawurlencode($request->remoteIp);
        }

        return $body;
    }

    // Decodes the raw Google verification response into a typed result model. //
    private function decodeVerification(string $body): RegistrationCaptchaVerificationResult
    {
        $decoded = json_decode($body);

        if ($decoded instanceof \stdClass && property_exists($decoded, 'success')) {
            return new RegistrationCaptchaVerificationResult((bool) $decoded->success);
        }

        throw new ConflictException('Captcha verification returned an invalid response.');
    }
}
