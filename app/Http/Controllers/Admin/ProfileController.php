<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\GeoLocationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Show the form for editing the profile.
     */
    public function edit()
    {
        $geoService = new GeoLocationService;
        $countries = $geoService->getCountriesForSelect();

        return view('admin.profile.edit', [
            'user' => auth()->user(),
            'countries' => $countries,
        ]);
    }

    /**
     * Update the profile information.
     */
    public function update(Request $request)
    {
        $user = auth()->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:5'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'max:1024'],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'required_with:current_password', 'confirmed', Password::defaults()],
        ]);
        if ($request->hasFile('photo')) {
            $bunnyActive = (bool) Setting::get('bunny_active', false);
            if ($user->profile_photo_path) {
                if (Storage::disk('bunny')->exists($user->profile_photo_path)) {
                    Storage::disk('bunny')->delete($user->profile_photo_path);
                }
                if (Storage::disk('public')->exists($user->profile_photo_path)) {
                    Storage::disk('public')->delete($user->profile_photo_path);
                }
            }
            $file = $request->file('photo');
            $filename = time().'_'.Str::random(10).'.'.$file->getClientOriginalExtension();
            if ($bunnyActive) {
                try {
                    $basePath = trim(Setting::get('bunny_base_path', '/uploads/'), '/');
                    $imagePath = $basePath.'/profile-photos/'.$filename;
                    $contents = file_get_contents($file->getPathname());
                    Storage::disk('bunny')->put($imagePath, $contents);
                    $user->profile_photo_path = $imagePath;
                } catch (\Exception $e) {
                    $imagePath = 'profile-photos/'.$filename;
                    $contents = file_get_contents($file->getPathname());
                    Storage::disk('public')->put($imagePath, $contents);
                    $user->profile_photo_path = $imagePath;
                }
            } else {
                $imagePath = 'profile-photos/'.$filename;
                $contents = file_get_contents($file->getPathname());
                Storage::disk('public')->put($imagePath, $contents);
                $user->profile_photo_path = $imagePath;
            }
        }
        $user->name = $validated['name'];
        $user->surname = $validated['surname'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'];
        $user->country = $validated['country'];
        if (! empty($validated['country'])) {
            $countries = config('countries.countries');
            $user->location = $countries[$validated['country']]['name'] ?? null;
        }
        $user->bio = $validated['bio'];
        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        $user->save();

        return back()->with('success', 'Perfil actualizado correctamente.');
    }
}
