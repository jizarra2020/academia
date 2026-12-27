<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\PartnerProfile;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    protected FileUploadService $fileUpload;

    public function __construct(FileUploadService $fileUpload)
    {
        $this->fileUpload = $fileUpload;
    }

    public function show()
    {
        $user = Auth::user();
        $profile = $user->partnerProfile ?? new PartnerProfile;

        return view('partner.profile.show', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $allowedImageTypes = $this->fileUpload->getAllowedImageTypes();
        $maxImageSize = $this->fileUpload->getMaxImageSize();

        $usernameRules = [];
        if ($request->filled('username') && ! $user->username_changed) {
            $usernameRules = [
                'username' => [
                    'required',
                    'string',
                    'min:3',
                    'max:30',
                    'regex:/^[a-z0-9_-]+$/',
                    'unique:users,username,'.$user->id,
                ],
            ];
        }

        $request->validate(array_merge([
            'name' => 'required|string|max:255',
            'surname' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:500',
            'professional_title' => 'nullable|string|max:255',
            'public_email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'public_phone' => 'nullable|string|max:50',
            'photo' => 'nullable|mimes:'.$allowedImageTypes.'|max:'.$maxImageSize,
            'banner' => 'nullable|mimes:'.$allowedImageTypes.'|max:4096',
        ], $usernameRules), [
            'photo.mimes' => 'La foto de perfil debe ser un archivo de tipo: '.$allowedImageTypes.'.',
            'photo.max' => 'La foto de perfil no debe pesar más de '.($maxImageSize / 1024).'MB.',
            'banner.mimes' => 'El banner debe ser un archivo de tipo: '.$allowedImageTypes.'.',
            'banner.max' => 'El banner no debe pesar más de 4MB.',
            'username.required' => 'El nombre de usuario es obligatorio.',
            'username.min' => 'El nombre de usuario debe tener al menos 3 caracteres.',
            'username.max' => 'El nombre de usuario no puede tener más de 30 caracteres.',
            'username.regex' => 'El nombre de usuario solo puede contener letras minúsculas, números, guiones y guión bajo.',
            'username.unique' => 'Este nombre de usuario ya está en uso.',
        ]);

        // 1. Update User Record (Personal Info)
        $user->name = $request->name;
        if ($request->has('surname')) {
            $user->surname = $request->surname;
        }
        $user->bio = $request->bio;

        // Handle username (solo se puede cambiar una vez)
        if ($request->filled('username') && ! $user->username_changed) {
            $user->username = strtolower($request->username);
            $user->username_changed = true;
        }

        // Handle Profile Photo Upload using centralized service
        if ($request->hasFile('photo')) {
            $path = $this->fileUpload->replace($request->file('photo'), 'profile-photos', $user->profile_photo_path);
            $user->profile_photo_path = $path;
        }

        $user->save();

        // 2. Update/Create Partner Profile Record
        $profile = $user->partnerProfile ?? new PartnerProfile(['user_id' => $user->id]);

        $profile->professional_title = $request->professional_title;
        $profile->public_email = $request->public_email;
        $profile->website = $request->website;
        $profile->public_phone = $request->public_phone;
        $profile->is_public = $request->has('is_public');

        // Handle Banner Upload using centralized service
        if ($request->hasFile('banner')) {
            $path = $this->fileUpload->replace($request->file('banner'), 'partner-banners', $profile->banner_path);
            $profile->banner_path = $path;
        }

        // Handle JSON fields
        if ($request->has('social_links')) {
            $profile->social_links = array_filter($request->social_links);
        }

        if ($request->has('achievements')) {
            $achievements = is_string($request->achievements) ? json_decode($request->achievements, true) : $request->achievements;
            $profile->achievements = $achievements;
        }

        if ($request->has('experiences')) {
            $experiences = is_string($request->experiences) ? json_decode($request->experiences, true) : $request->experiences;
            $profile->experiences = $experiences;
        }

        if ($request->has('skills')) {
            $skills = is_string($request->skills) ? json_decode($request->skills, true) : $request->skills;
            if (is_string($skills) && str_contains($skills, ',')) {
                $skills = array_map('trim', explode(',', $skills));
            }
            $profile->skills = $skills;
        }

        $profile->save();

        return redirect()->back()->with('success', 'Perfil actualizado correctamente.');
    }

    public function verify(Request $request)
    {
        $allowedImageTypes = $this->fileUpload->getAllowedImageTypes();

        $request->validate([
            'doc_front' => 'required|mimes:'.$allowedImageTypes.'|max:4096',
            'doc_back' => 'required|mimes:'.$allowedImageTypes.'|max:4096',
        ], [
            'doc_front.required' => 'La foto frontal del documento es obligatoria.',
            'doc_front.mimes' => 'El archivo frontal debe ser de tipo: '.$allowedImageTypes.'.',
            'doc_front.max' => 'La imagen frontal no debe pesar más de 4MB.',
            'doc_back.required' => 'La foto trasera del documento es obligatoria.',
            'doc_back.mimes' => 'El archivo trasero debe ser de tipo: '.$allowedImageTypes.'.',
            'doc_back.max' => 'La imagen trasera no debe pesar más de 4MB.',
        ]);

        $user = Auth::user();
        $profile = $user->partnerProfile ?? new PartnerProfile(['user_id' => $user->id]);

        // Upload verification documents using centralized service
        if ($request->hasFile('doc_front')) {
            $path = $this->fileUpload->replace($request->file('doc_front'), 'verification-docs', $profile->verification_doc_front);
            $profile->verification_doc_front = $path;
        }

        if ($request->hasFile('doc_back')) {
            $path = $this->fileUpload->replace($request->file('doc_back'), 'verification-docs', $profile->verification_doc_back);
            $profile->verification_doc_back = $path;
        }

        $profile->verification_status = 'pending';
        $profile->save();

        return response()->json(['success' => true, 'message' => 'Solicitud enviada correctamente.']);
    }
}
