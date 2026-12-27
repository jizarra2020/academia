<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\ImpersonationToken;
use App\Models\PartnerProfile;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // If current user is not super-admin, exclude super-admins from list
        if (! auth()->user()->hasRole('super-admin')) {
            $query->whereDoesntHave('roles', function ($q) {
                $q->where('name', 'super-admin');
            });
        }

        // Stats
        $stats = [
            'total' => User::count(),
            'active' => User::where('status', 'active')->count(),
            'partners' => User::role('partner')->count(),
            'suspended' => User::where('status', 'suspended')->count(),
            'pending_verifications' => PartnerProfile::where('verification_status', 'pending')->count(),
        ];

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->has('role') && $request->role != '') {
            $query->role($request->role);
        }

        // Filter by Verification Status
        if ($request->has('verification') && $request->verification == 'pending') {
            $query->whereHas('partnerProfile', function ($q) {
                $q->where('verification_status', 'pending');
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);
        $plans = Plan::where('is_active', true)->get();
        $courses = Course::where('status', 'published')->get();

        return view('admin.users.index', compact('users', 'stats', 'plans', 'courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string',
            'location' => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
            'plan_id' => 'nullable|exists:plans,id',
            'courses' => 'nullable|array',
            'courses.*' => 'exists:courses,id',
        ]);

        $password = $request->filled('password') ? Hash::make($request->password) : Hash::make('password');

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'location' => $validated['location'] ?? null,
            'country' => $request->input('country'),
            'phone_code' => $request->input('phone_code'),
            'password' => $password,
            'email_verified_at' => $request->boolean('is_verified') ? now() : null,
            'status' => 'active',
            'plan_id' => $validated['plan_id'] ?? null,
            'affiliate_status' => $request->input('affiliate_status') ?: null,
            'auto_publish' => $request->boolean('auto_publish'),
        ]);

        // Roles - Only super-admin can assign admin role
        $roles = [];
        if ($request->boolean('role_admin') && auth()->user()->hasRole('super-admin')) {
            $roles[] = 'admin';
        }
        if ($request->boolean('role_partner')) {
            $roles[] = 'partner';
        }

        // Default role is 'student' if no other roles assigned
        if (empty($roles)) {
            $roles[] = 'student';
        }

        if (method_exists($user, 'syncRoles')) {
            $user->syncRoles($roles);
        }

        // Enrollments
        if ($request->has('courses')) {
            $user->enrolledCourses()->sync($request->courses);
        }

        return response()->json(['success' => true, 'message' => 'Usuario creado correctamente']);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => ['sometimes', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string',
            'location' => 'nullable|string',
            'status' => 'nullable|string',
            'plan_id' => 'nullable|exists:plans,id',
            'courses' => 'nullable|array',
            'courses.*' => 'exists:courses,id',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'location' => $validated['location'] ?? $user->location,
            'country' => $request->input('country') ?? $user->country,
            'phone_code' => $request->input('phone_code') ?? $user->phone_code,
            'status' => $validated['status'] ?? $user->status,
            'plan_id' => $validated['plan_id'] ?? $user->plan_id,
            'affiliate_status' => $request->input('affiliate_status') ?: null,
            'auto_publish' => $request->boolean('auto_publish'),
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $user->update(['password' => Hash::make($request->password)]);
        }

        if ($request->has('is_verified')) {
            if ($request->boolean('is_verified') && ! $user->email_verified_at) {
                $user->forceFill(['email_verified_at' => now()])->save();
            } elseif (! $request->boolean('is_verified')) {
                $user->forceFill(['email_verified_at' => null])->save();
            }
        }

        // Roles - Protect super-admin from being modified
        // If user is super-admin, preserve their role (can't be changed via this form)
        if ($user->hasRole('super-admin')) {
            // Super-admin cannot have their roles modified
            // Only update other fields, not roles
        } else {
            // Normal role assignment logic
            $roles = [];
            if ($request->boolean('role_admin') && auth()->user()->hasRole('super-admin')) {
                $roles[] = 'admin';
            }
            if ($request->boolean('role_partner')) {
                $roles[] = 'partner';
            }

            // Default role is 'student' if no other roles assigned
            if (empty($roles)) {
                $roles[] = 'student';
            }

            if (method_exists($user, 'syncRoles')) {
                $user->syncRoles($roles);
            }
        }

        // Enrollments
        if ($request->has('courses')) {
            $user->enrolledCourses()->sync($request->courses);
        }

        return response()->json(['success' => true, 'message' => 'Usuario actualizado correctamente']);
    }

    public function show($id)
    {
        $user = User::with(['enrolledCourses', 'partnerProfile'])->findOrFail($id);
        $user->roles_list = $user->getRoleNames();
        $user->enrolled_courses_ids = $user->enrolledCourses->pluck('id');
        $user->append('profile_photo_url');

        return response()->json($user);
    }

    public function reviewVerification(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:verified,rejected',
            'comment' => 'nullable|string',
        ]);

        $user = User::findOrFail($id);
        $profile = $user->partnerProfile;

        if (! $profile) {
            return response()->json(['success' => false, 'message' => 'Perfil no encontrado'], 404);
        }

        $profile->verification_status = $request->status;
        // Assuming there is a column for rejection reason or notes, if not we might need to add it or skip it.
        // For now, let's assume we can store it or just use it for notification (not implemented yet).
        // Let's verify migration first. If no column, we just update status.

        $profile->save();

        if ($request->status === 'verified') {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        return response()->json(['success' => true, 'message' => 'Solicitud procesada correctamente']);
    }

    /**
     * Generate impersonation token (Super Admin only)
     * Creates a temporary token and redirects to the token login URL
     */
    public function impersonate($id)
    {
        // Only super-admin can impersonate
        if (! auth()->user()->hasRole('super-admin')) {
            abort(403, 'No tienes permisos para esta acción.');
        }

        $targetUser = User::findOrFail($id);

        // Cannot impersonate another super-admin
        if ($targetUser->hasRole('super-admin')) {
            return redirect()->back()->with('error', 'No puedes impersonar a otro super-admin.');
        }

        // Generate token (does not affect current session)
        $token = ImpersonationToken::generate(auth()->id(), $targetUser->id);

        // Redirect to the token-based login URL (opens in new tab via target="_blank" in view)
        return redirect()->route('impersonate.access', ['token' => $token->token]);
    }

    /**
     * Access site as impersonated user using token
     * This is called in the new tab - creates a fresh session as the target user
     */
    public function accessWithToken($token)
    {
        $impersonationToken = ImpersonationToken::findValid($token);

        if (! $impersonationToken) {
            return redirect()->route('home')->with('error', 'Token de acceso inválido o expirado.');
        }

        // Mark token as used (one-time use)
        $impersonationToken->markAsUsed();

        $adminId = $impersonationToken->admin_id;

        // Login as the target user in THIS session (new tab)
        auth()->login($impersonationToken->targetUser);

        // Store impersonator ID in the NEW session so we can restore it later
        session(['impersonator_id' => $adminId]);

        // Redirect to home
        return redirect()->route('home');
    }
}
