<?php

namespace App\Filament\Auth;

use App\Models\AccessEvent;
use Filament\Auth\Pages\Login as FilamentLogin;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Schemas\Components\Component;
use Filament\Support\Components\Attributes\Unexposed;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class Login extends FilamentLogin
{
    public function hasLogo(): bool
    {
        return false;
    }

    #[Unexposed]
    public function getHeading(): string|Htmlable|null
    {
        return filled($this->userUndertakingMultiFactorAuthentication) ? parent::getHeading() : null;
    }

    protected function getRememberFormComponent(): Component
    {
        return parent::getRememberFormComponent()->hidden()->dehydrated(false);
    }

    private function attemptKey(): string
    {
        $email = $this->data['email'] ?? '';
        $email = is_string($email) ? mb_strtolower(trim($email)) : '';

        return 'tele-login:'.hash_hmac('sha256', $email.'|'.request()->ip(), config('app.key'));
    }

    protected function rateLimit($maxAttempts, $decaySeconds = 60, $method = null, $component = null)
    {
        parent::rateLimit(30, 60, 'authenticate', static::class);
        $this->checkBlock();
    }

    private function checkBlock(): void
    {
        $seconds = RateLimiter::availableIn($this->attemptKey().':blocked');
        if ($seconds > 0) {
            throw ValidationException::withMessages([
                'data.email' => "Demasiados intentos. Vuelve a intentarlo en {$seconds} segundos.",
            ]);
        }
    }

    protected function throwFailureValidationException(): never
    {
        $key = $this->attemptKey();
        $attempts = RateLimiter::hit($key, 900);
        AccessEvent::record(null, $key, $attempts);
        Log::warning('Acceso fallido al inventario', [
            'ip' => request()->ip(), 'referencia' => $key, 'intentos' => $attempts,
        ]);
        if ($attempts >= 5) {
            RateLimiter::hit($key.':blocked', 900);
            RateLimiter::clear($key);
            $this->checkBlock();
        }
        parent::throwFailureValidationException();
    }

    public function authenticate(): ?LoginResponse
    {
        $this->data['remember'] = false;
        $key = $this->attemptKey();
        $lock = Cache::lock($key.':processing', 15);
        if (! $lock->get()) {
            throw ValidationException::withMessages(['data.email' => 'Hay un acceso en curso. Intenta de nuevo en unos segundos.']);
        }
        try {
            $response = parent::authenticate();
            if ($response !== null) {
                RateLimiter::clear($key);
                Log::info('Acceso al inventario', ['usuario' => auth()->id(), 'ip' => request()->ip()]);
                AccessEvent::record(auth()->id());
            }
            return $response;
        } finally {
            $lock->release();
        }
    }
}
