<?php

namespace App\Livewire\Auth;

use App\Models\BlockedDevice;
use App\Models\DeviceFingerprint;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('components.layouts.auth.blank')]
class Unified extends Component
{
    public string $mode = 'login';

    public ?string $referral_code = null;

    public ?User $sponsor = null;

    #[Validate('required|email')]
    public string $login_email = '';

    #[Validate('required|min:6')]
    public string $login_password = '';

    public bool $remember = false;

    #[Validate('required|string|max:255')]
    public string $first_name = '';

    #[Validate('required|string|max:255')]
    public string $last_name = '';

    #[Validate('required|email|unique:users,email')]
    public string $register_email = '';

    #[Validate('required|min:8|confirmed')]
    public string $register_password = '';

    public string $register_password_confirmation = '';

    #[Validate('required|email')]
    public string $forgot_email = '';

    public string $fingerprint_hash = '';

    public array $fingerprint_data = [];

    public ?string $captcha_token = null;

    public function mount(): void
    {
        $cookieRef = request()->cookie('referral_code');
        $urlRef = request()->query('ref');
        $this->referral_code = $cookieRef ?: $urlRef;
        if ($this->referral_code) {
            $this->sponsor = User::where('referral_code', $this->referral_code)->first();
            if ($urlRef && ! $cookieRef) {
                cookie()->queue('referral_code', $this->referral_code, 43200);
            }
        }
        if (request()->routeIs('register')) {
            $this->mode = 'register';
        }
    }

    public function switchMode(string $mode): void
    {
        $this->mode = $mode;
        $this->resetErrorBag();
    }

    public function login(): void
    {
        $this->validate([
            'login_email' => 'required|email',
            'login_password' => 'required',
        ]);

        if (! $this->verifyCaptcha()) {
            return;
        }

        if (Auth::attempt(['email' => $this->login_email, 'password' => $this->login_password], $this->remember)) {
            request()->session()->regenerate();
            session()->forget('referral_code');
            $user = Auth::user();
            if ($user->hasRole(['super-admin', 'admin'])) {
                $defaultUrl = '/admin';
            } elseif ($user->hasRole('partner')) {
                $defaultUrl = '/panel-socios';
            } else {
                $defaultUrl = '/mi-cuenta';
            }
            $this->redirect(session()->pull('url.intended', $defaultUrl));
        } else {
            $this->addError('login_email', 'Las credenciales no coinciden con nuestros registros.');
        }
    }

    public function register(): void
    {
        $validated = $this->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'register_email' => 'required|email|unique:users,email',
            'register_password' => 'required|min:8|confirmed',
        ]);

        if (! $this->verifyCaptcha()) {
            return;
        }

        $ip = request()->ip();
        if (BlockedDevice::isBlocked($this->fingerprint_hash ?: null, $ip)) {
            $this->addError('register_email', 'No es posible crear una cuenta desde este dispositivo. Si crees que es un error, contacta a soporte.');

            return;
        }
        if ($this->fingerprint_hash && DeviceFingerprint::wasUsedForRegistration($this->fingerprint_hash)) {
            $existingUser = DeviceFingerprint::getUserByFingerprint($this->fingerprint_hash);
            $this->addError('register_email', 'Ya tienes una cuenta. Inicia sesión con tu cuenta existente, de lo contrario tu cuenta podría ser suspendida.');

            return;
        }
        if (DeviceFingerprint::ipUsedForRegistration($ip)) {
            $existingUser = DeviceFingerprint::getUserByIp($ip);
            $this->addError('register_email', 'Ya tienes una cuenta. Inicia sesión con tu cuenta existente, de lo contrario tu cuenta podría ser suspendida.');

            return;
        }
        $sponsorId = null;
        if ($this->sponsor) {
            $sponsorId = $this->sponsor->id;
        }
        $user = User::create([
            'name' => $validated['first_name'].' '.$validated['last_name'],
            'email' => $validated['register_email'],
            'password' => Hash::make($validated['register_password']),
            'sponsor_id' => $sponsorId,
        ]);
        $user->assignRole('student');
        DeviceFingerprint::createForUser($user, array_merge($this->fingerprint_data, [
            'fingerprint_hash' => $this->fingerprint_hash ?: DeviceFingerprint::generateHash($this->fingerprint_data),
            'ip_address' => $ip,
            'user_agent' => request()->userAgent(),
        ]), true);
        cookie()->queue(cookie()->forget('referral_code'));
        Auth::login($user);
        request()->session()->regenerate();
        $this->redirect('/mi-cuenta');
    }

    public function forgotPassword(): void
    {
        $this->validate([
            'forgot_email' => 'required|email',
        ]);

        if (! $this->verifyCaptcha()) {
            return;
        }

        $status = Password::sendResetLink(
            ['email' => $this->forgot_email]
        );
        if ($status === Password::RESET_LINK_SENT) {
            session()->flash('status', '¡Enlace de recuperación enviado! Revisa tu correo electrónico.');
        } else {
            $this->addError('forgot_email', __($status));
        }
    }

    public function render()
    {
        return view('livewire.auth.unified-view');
    }

    private function verifyCaptcha(): bool
    {
        $provider = Setting::get('captcha_provider', 'none');

        if ($provider === 'none') {
            return true;
        }

        if (empty($this->captcha_token)) {
            $this->addError('captcha', 'Por favor, completa el CAPTCHA para continuar.');

            return false;
        }

        if ($provider === 'cloudflare') {
            $secret = Setting::get('cloudflare_turnstile_secret_key');
            $response = Http::asForm()->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => $secret,
                'response' => $this->captcha_token,
                'remoteip' => request()->ip(),
            ]);

            if (! $response->json('success')) {
                $this->addError('captcha', 'Error al verificar el CAPTCHA de Cloudflare. Intenta nuevamente.');

                return false;
            }
        } elseif ($provider === 'google') {
            $secret = Setting::get('google_recaptcha_secret_key');
            $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secret,
                'response' => $this->captcha_token,
                'remoteip' => request()->ip(),
            ]);

            if (! $response->json('success')) {
                $this->addError('captcha', 'Error al verificar el reCAPTCHA de Google. Intenta nuevamente.');

                return false;
            }
        }

        return true;
    }
}
