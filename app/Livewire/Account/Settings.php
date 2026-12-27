<?php

namespace App\Livewire\Account;

use App\Models\Setting;
use App\Services\FileUploadService;
use App\Services\GeoLocationService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Settings extends Component
{
    use WithFileUploads;

    public $name;

    public $surname;

    public $phone;

    public $location;

    public $photo;

    // Country and phone code system
    public $country;

    public $countries = [];

    public $current_password;

    public $new_password;

    public $new_password_confirmation;

    // Preferences (mocked for now as column might not exist)
    public $notifications = [
        'new_content' => true,
        'progress_reminders' => true,
        'partner_promos' => false,
    ];

    public function mount()
    {
        $user = auth()->user();
        $this->name = $user->name;
        $this->surname = $user->surname;
        $this->phone = $user->phone;
        $this->location = $user->location;

        // Load countries from GeoLocationService
        $geoService = app(GeoLocationService::class);
        $this->countries = $geoService->getCountriesForSelect();

        // Set country from user or detect by IP
        if ($user->country) {
            $this->country = $user->country;
        } else {
            $detected = $geoService->detectCountry();
            $this->country = $detected['code'];
        }
    }

    public function updatedCountry($value)
    {
        // Sync phone code when country changes (if needed for display)
        // The phone_code will be saved when updating private data
    }

    public function getProfilePhotoUrlProperty()
    {
        if ($this->photo) {
            return $this->photo->temporaryUrl();
        }

        $user = auth()->user();

        if ($user->profile_photo_path) {
            $path = $user->profile_photo_path;
            $bunnyActive = Setting::get('bunny_active');

            if ($bunnyActive) {
                $pullZone = rtrim(Setting::get('bunny_pull_zone'), '/');
                if (empty($pullZone)) {
                    return Storage::disk('bunny')->url($path);
                } else {
                    return $pullZone.'/'.ltrim($path, '/');
                }
            }

            return asset('storage/'.$path);
        }

        return 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=334155&color=fff';
    }

    public function updateProfileInformation()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'surname' => 'nullable|string|max:255',
            'photo' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,avif|max:10240', // 10MB Max
            'phone' => 'nullable|string|max:20',
            'country' => 'required|size:2',
        ]);

        $user = auth()->user();

        if ($this->photo) {
            $fileUpload = app(FileUploadService::class);
            $path = $fileUpload->replace($this->photo, 'profile-photos', $user->profile_photo_path);
            $user->update(['profile_photo_path' => $path]);
        }

        $phoneCode = null;
        if (isset($this->countries[$this->country])) {
            $phoneCode = $this->countries[$this->country]['phone_code'];
        }

        $user->update([
            'name' => $this->name,
            'surname' => $this->surname,
            'phone' => $this->phone,
            'country' => $this->country,
            'phone_code' => $phoneCode,
        ]);

        $this->dispatch('saved');
    }

    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required|current_password',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();
        $user->forceFill([
            'password' => Hash::make($this->new_password),
        ])->save();

        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        $this->dispatch('saved');
    }

    public function render()
    {
        return view('livewire.account.settings')
            ->layout('layouts.account');
    }
}
