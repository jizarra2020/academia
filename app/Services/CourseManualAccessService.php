<?php

namespace App\Services;

use App\Models\Course;
use App\Models\User;
use App\Notifications\CourseManualAccessGranted;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CourseManualAccessService
{
    public function searchAffiliates(Course $course, User $partner, string $email): Collection
    {
        $term = trim($email);

        if (mb_strlen($term) < 2) {
            return collect();
        }

        $matches = $partner->referrals()
            ->where(function ($query) use ($term) {
                $query->where('email', 'like', '%'.$term.'%')
                    ->orWhere('name', 'like', '%'.$term.'%');
            })
            ->orderBy('email')
            ->limit(8)
            ->get(['users.id', 'users.name', 'users.email']);

        $existingEnrollments = DB::table('course_user')
            ->where('course_id', $course->id)
            ->whereIn('user_id', $matches->pluck('id'))
            ->get()
            ->keyBy('user_id');

        return $matches->map(function (User $user) use ($existingEnrollments): array {
            $existingEnrollment = $existingEnrollments->get($user->id);

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'already_has_access' => $existingEnrollment !== null,
                'access_origin' => $existingEnrollment?->access_origin,
                'access_origin_label' => $this->formatAccessOriginLabel($existingEnrollment?->access_origin),
            ];
        })->values();
    }

    public function grantManualAccess(
        Course $course,
        User $partner,
        array $userIds,
        bool $sendNotification,
        ?string $emailSubject = null,
        ?string $emailMessage = null,
    ): array {
        $normalizedUserIds = collect($userIds)
            ->map(fn ($userId) => (int) $userId)
            ->filter(fn ($userId) => $userId > 0)
            ->unique()
            ->values();

        $validAffiliates = $partner->referrals()
            ->whereIn('users.id', $normalizedUserIds)
            ->get(['users.id', 'users.name', 'users.email'])
            ->keyBy('id');

        $existingEnrollments = DB::table('course_user')
            ->where('course_id', $course->id)
            ->whereIn('user_id', $normalizedUserIds)
            ->get()
            ->keyBy('user_id');

        $grantedUsers = collect();
        $skippedAlreadyEnrolled = collect();
        $skippedInvalidUsers = collect();
        $dispatchFailures = [];

        DB::transaction(function () use (
            $course,
            $partner,
            $normalizedUserIds,
            $validAffiliates,
            $existingEnrollments,
            $grantedUsers,
            $skippedAlreadyEnrolled,
            $skippedInvalidUsers
        ): void {
            $now = now();
            $grantedCount = 0;

            foreach ($normalizedUserIds as $userId) {
                $affiliate = $validAffiliates->get($userId);

                if (! $affiliate instanceof User) {
                    $skippedInvalidUsers->push($userId);

                    continue;
                }

                if ($existingEnrollments->has($userId)) {
                    $skippedAlreadyEnrolled->push($affiliate);

                    continue;
                }

                DB::table('course_user')->insert([
                    'user_id' => $affiliate->id,
                    'course_id' => $course->id,
                    'progress' => 0,
                    'completed_at' => null,
                    'last_accessed_at' => null,
                    'last_lesson_id' => null,
                    'enrolled_at' => $now,
                    'purchased_plan_index' => null,
                    'access_origin' => 'manual',
                    'granted_by' => $partner->id,
                    'manual_granted_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $grantedUsers->push($affiliate);
                $existingEnrollments->put($userId, (object) ['access_origin' => 'manual']);
                $grantedCount++;
            }

            if ($grantedCount > 0) {
                $course->increment('students_count', $grantedCount);
            }
        });

        if ($sendNotification) {
            foreach ($grantedUsers as $grantedUser) {
                try {
                    $grantedUser->notify(new CourseManualAccessGranted(
                        course: $course,
                        instructor: $partner,
                        customSubject: $emailSubject,
                        customMessage: $emailMessage,
                    ));
                } catch (\Throwable $exception) {
                    $dispatchFailures[] = $grantedUser->email;

                    Log::error('No se pudo despachar la notificación de acceso manual al curso.', [
                        'course_id' => $course->id,
                        'granted_user_id' => $grantedUser->id,
                        'granted_user_email' => $grantedUser->email,
                        'partner_id' => $partner->id,
                        'error' => $exception->getMessage(),
                    ]);
                }
            }
        }

        return [
            'granted_count' => $grantedUsers->count(),
            'skipped_existing_count' => $skippedAlreadyEnrolled->count(),
            'skipped_invalid_count' => $skippedInvalidUsers->count(),
            'notification_failures_count' => count($dispatchFailures),
            'notification_failures' => $dispatchFailures,
            'enrollments' => $this->getCourseEnrollments($course),
            'manual_accesses' => $this->getManualAccesses($course),
        ];
    }

    public function revokeManualAccess(Course $course, User $student): array
    {
        $manualEnrollment = DB::table('course_user')
            ->where('course_id', $course->id)
            ->where('user_id', $student->id)
            ->where('access_origin', 'manual')
            ->first();

        if (! $manualEnrollment) {
            return [
                'revoked' => false,
                'message' => 'Solo se pueden revocar accesos manuales vigentes.',
                'enrollments' => $this->getCourseEnrollments($course),
                'manual_accesses' => $this->getManualAccesses($course),
            ];
        }

        DB::transaction(function () use ($course, $student): void {
            DB::table('course_user')
                ->where('course_id', $course->id)
                ->where('user_id', $student->id)
                ->where('access_origin', 'manual')
                ->delete();

            if ((int) $course->students_count > 0) {
                $course->decrement('students_count');
            }
        });

        return [
            'revoked' => true,
            'message' => 'Acceso manual revocado correctamente.',
            'enrollments' => $this->getCourseEnrollments($course->fresh()),
            'manual_accesses' => $this->getManualAccesses($course->fresh()),
        ];
    }

    public function getCourseEnrollments(Course $course): array
    {
        return $course->enrollments()
            ->with('sponsor')
            ->orderByPivot('enrolled_at', 'desc')
            ->get()
            ->map(function (User $student): array {
                $enrolledAt = $this->parsePivotTimestamp($student->pivot->enrolled_at);
                $manualGrantedAt = $this->parsePivotTimestamp($student->pivot->manual_granted_at);

                return [
                    'id' => $student->id,
                    'name' => $student->name,
                    'email' => $student->email,
                    'enrolled_at' => $enrolledAt?->toIso8601String(),
                    'enrolled_at_label' => $enrolledAt?->translatedFormat('d M Y H:i'),
                    'manual_granted_at' => $manualGrantedAt?->toIso8601String(),
                    'manual_granted_at_label' => $manualGrantedAt?->translatedFormat('d M Y H:i'),
                    'status' => $student->pivot->completed_at ? 'Completado' : 'Activo',
                    'origin' => $this->formatAccessOriginLabel($student->pivot->access_origin),
                    'origin_key' => $student->pivot->access_origin,
                    'can_revoke' => $student->pivot->access_origin === 'manual',
                    'sponsor_name' => $student->sponsor?->name,
                ];
            })
            ->values()
            ->all();
    }

    public function getManualAccesses(Course $course): array
    {
        return $course->manualAccessStudents()
            ->with('sponsor')
            ->orderByPivot('manual_granted_at', 'desc')
            ->get()
            ->map(function (User $student): array {
                $grantedAt = $this->parsePivotTimestamp($student->pivot->manual_granted_at ?? $student->pivot->enrolled_at);
                $status = $student->pivot->completed_at ? 'Completado' : 'Activo';

                return [
                    'id' => $student->id,
                    'name' => $student->name,
                    'email' => $student->email,
                    'granted_at' => $grantedAt?->toIso8601String(),
                    'granted_at_label' => $grantedAt?->translatedFormat('d M Y H:i'),
                    'status' => $status,
                    'origin' => $this->formatAccessOriginLabel($student->pivot->access_origin),
                    'granted_by' => $student->pivot->granted_by,
                ];
            })
            ->values()
            ->all();
    }

    public function buildGrantSummary(array $result, bool $sendNotification): string
    {
        $messages = [];

        if ($result['granted_count'] > 0) {
            $messages[] = $result['granted_count'].' acceso(s) manual(es) asignado(s) correctamente.';
        }

        if ($result['skipped_existing_count'] > 0) {
            $messages[] = $result['skipped_existing_count'].' usuario(s) ya tenían acceso y fueron omitidos.';
        }

        if ($result['skipped_invalid_count'] > 0) {
            $messages[] = $result['skipped_invalid_count'].' usuario(s) no pertenecen a tu red de afiliados o no fueron válidos.';
        }

        if ($sendNotification && $result['notification_failures_count'] > 0) {
            $messages[] = 'Se concedió el acceso, pero '.$result['notification_failures_count'].' correo(s) no pudieron encolarse.';
        } elseif ($sendNotification && $result['granted_count'] > 0) {
            $messages[] = 'Las notificaciones fueron enviadas a la cola de correo.';
        }

        return implode(' ', $messages) ?: 'No se pudo conceder el acceso manual solicitado.';
    }

    private function formatAccessOriginLabel(?string $origin): string
    {
        return match ($origin) {
            'manual' => 'Inscripción manual',
            'purchase' => 'Compra directa',
            'package' => 'Paquete de cursos',
            'free' => 'Inscripción gratuita',
            default => 'Acceso existente',
        };
    }

    private function parsePivotTimestamp(mixed $value): ?Carbon
    {
        if ($value instanceof Carbon) {
            return $value;
        }

        if (blank($value)) {
            return null;
        }

        return Carbon::parse($value);
    }
}
