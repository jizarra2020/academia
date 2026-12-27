<?php

namespace App\Livewire\Checkout;

use App\Models\User;
use App\Notifications\WelcomeSetPassword;
use App\Services\GeoLocationService;
use App\Support\CurrencyManager;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Livewire\Component;

class CheckoutAuth extends Component
{
    public $email = '';

    public $name = '';

    public $password = '';

    public $phone = '';

    public $phoneCode = '+51';

    public $country = 'PE';

    public $isRegistered = false;

    public $readyToRegister = false;

    public $isAuthenticated = false;

    public $profileIncomplete = false;

    public $countries = [];

    public $detectedCountry = null;

    protected function rules()
    {
        return [
            'email' => 'required|email',
            'password' => $this->isRegistered ? 'required' : 'nullable',
            'name' => (! $this->isRegistered && $this->readyToRegister) ? 'required|min:3' : 'nullable',
            'phone' => (! $this->isRegistered && $this->readyToRegister) ? 'required|min:7' : 'nullable',
            'country' => 'required|size:2',
        ];
    }

    public function mount()
    {
        // Load countries
        $geoService = app(GeoLocationService::class);
        $this->countries = $geoService->getCountriesForSelect();

        // Detect country by IP
        $detected = $geoService->detectCountry();
        $this->detectedCountry = $detected;
        $this->country = $detected['code'];
        $this->phoneCode = $detected['phone_code'];

        if (Auth::check()) {
            $user = Auth::user();
            $this->isAuthenticated = true;
            $this->email = $user->email;
            $this->name = $user->name;
            $this->phone = $user->phone ?? '';

            // Use user's saved country or detected
            if ($user->country) {
                $this->country = $user->country;
                $this->phoneCode = $user->phone_code ?? $detected['phone_code'];
            }

            // Si falta teléfono o país, se muestran los campos editables.
            // El país es obligatorio para poder comprar (determina moneda y pasarelas).
            $this->profileIncomplete = empty($user->phone) || empty($user->country);
        }
    }

    /**
     * Set the session currency to the user's country currency (if supported),
     * so the checkout shows the gateways available for that country by default.
     * The user can still pick another currency with the selector.
     */
    protected function applyCountryCurrency(?string $country): void
    {
        if (! $country) {
            return;
        }

        $currency = CurrencyManager::resolveAutoCurrency(null, $country);

        if (CurrencyManager::isSupported($currency)) {
            session(['selected_currency' => $currency]);
        }
    }

    /**
     * Save missing contact data (phone/country) for an authenticated user.
     */
    public function updateProfile()
    {
        $this->validate([
            'phone' => 'required|min:7',
            'country' => 'required|size:2',
        ]);

        $user = Auth::user();
        $user->phone = $this->phone;
        $user->phone_code = $this->phoneCode;
        $user->country = $this->country;
        $user->save();

        $this->applyCountryCurrency($this->country);

        // Refresh the full page so the payment methods for the new currency appear
        return redirect()->to(route('checkout'));
    }

    public function updatedEmail($value)
    {
        $this->validateOnly('email');

        $user = User::where('email', $value)->first();

        if ($user) {
            $this->isRegistered = true;
            $this->readyToRegister = false;
        } else {
            $this->isRegistered = false;
            $this->readyToRegister = true;
        }
    }

    public function updatedCountry($value)
    {
        $countries = config('countries.countries');
        if (isset($countries[$value])) {
            $this->phoneCode = $countries[$value]['phone_code'];
        }
    }

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            $this->isAuthenticated = true;
            $user = Auth::user();
            $this->name = $user->name;
            $this->phone = $user->phone ?? '';
            if ($user->country) {
                $this->country = $user->country;
                $this->phoneCode = $user->phone_code ?? $this->phoneCode;
                $this->applyCountryCurrency($user->country);
            }

            // Refresh the full page to show payment methods
            return redirect()->to(route('checkout'));
        }

        $this->addError('password', 'Las credenciales no coinciden con nuestros registros.');
    }

    public function registerAndContinue()
    {
        $this->validate([
            'email' => 'required|email|unique:users,email',
            'name' => 'required|min:3',
            'phone' => 'required|min:7',
            'country' => 'required|size:2',
        ]);

        // Create user with billing info
        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'phone_code' => $this->phoneCode,
            'country' => $this->country,
            'password' => Hash::make(Str::random(16)),
        ]);

        // Generate Password Reset Token
        $token = Password::createToken($user);

        // Send Notification
        try {
            $user->notify(new WelcomeSetPassword($token));
        } catch (\Exception $e) {
            // Log error but continue
        }

        // Login
        Auth::login($user);
        $this->isAuthenticated = true;

        $this->applyCountryCurrency($this->country);

        // Refresh the full page to show payment methods
        return redirect()->to(route('checkout'));
    }

    public function render()
    {
        return view('livewire.checkout.checkout-auth');
    }
}
