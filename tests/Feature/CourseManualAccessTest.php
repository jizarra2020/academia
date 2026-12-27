<?php

declare(strict_types=1);

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\User;
use App\Notifications\CourseManualAccessGranted;
use Illuminate\Contracts\Notifications\Dispatcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

function createPartnerUser(array $attributes = []): User
{
    $partner = User::factory()->create(array_merge([
        'email_verified_at' => now(),
    ], $attributes));
    $partner->assignRole('partner');

    return $partner;
}

function createCourseForManualAccess(User $partner, string $slug = 'curso-acceso-manual'): Course
{
    $category = CourseCategory::firstOrCreate(
        ['slug' => 'categoria-acceso-manual'],
        ['name' => 'Categoria Acceso Manual']
    );

    return Course::create([
        'user_id' => $partner->id,
        'category_id' => $category->id,
        'title' => 'Curso Acceso Manual '.strtoupper($slug),
        'slug' => $slug,
        'description' => 'Curso de prueba',
        'status' => 'draft',
        'price' => 0,
        'students_count' => 0,
    ]);
}

afterEach(function () {
    Mockery::close();
});

it('muestra la pestaña de estudiantes inscritos dentro del editor del curso', function () {
    $partner = createPartnerUser();
    $course = createCourseForManualAccess($partner);

    $response = $this->actingAs($partner)->get(route('partner.courses.edit', $course->slug));

    $response->assertSuccessful()
        ->assertSee('Estudiantes inscritos')
        ->assertSee('Agregar estudiante')
        ->assertSee('partner.courses.manual-access.search', false);
});

it('muestra todos los usuarios inscritos con su origen diferenciado en la pestaña', function () {
    $partner = createPartnerUser();
    $course = createCourseForManualAccess($partner, 'curso-listado-inscritos');
    $manualStudent = User::factory()->create([
        'name' => 'Alumno Manual',
        'email' => 'manual-listado@example.com',
        'sponsor_id' => $partner->id,
    ]);
    $purchaseStudent = User::factory()->create([
        'name' => 'Alumno Compra',
        'email' => 'compra-listado@example.com',
        'sponsor_id' => null,
    ]);

    $course->enrolledStudents()->attach($manualStudent->id, [
        'enrolled_at' => now()->subDay(),
        'purchased_plan_index' => null,
        'access_origin' => 'manual',
        'granted_by' => $partner->id,
        'manual_granted_at' => now()->subDay(),
    ]);
    $course->enrolledStudents()->attach($purchaseStudent->id, [
        'enrolled_at' => now(),
        'purchased_plan_index' => null,
        'access_origin' => 'purchase',
        'granted_by' => null,
        'manual_granted_at' => null,
    ]);
    $course->update(['students_count' => 2]);

    $response = $this->actingAs($partner)->get(route('partner.courses.edit', $course->slug));

    $response->assertSuccessful()
        ->assertSee('Usuarios inscritos en el curso')
        ->assertSee($manualStudent->name)
        ->assertSee($purchaseStudent->name)
        ->assertSee('Inscripción manual')
        ->assertSee('Compra directa')
        ->assertSee('Revocar manual')
        ->assertSee('Protegido por origen');
});

it('solo busca afiliados de la red del partner autenticado', function () {
    $partner = createPartnerUser(['name' => 'Partner Uno']);
    $otherPartner = createPartnerUser(['name' => 'Partner Dos', 'email' => 'otro-partner@example.com']);
    $course = createCourseForManualAccess($partner);

    $ownAffiliate = User::factory()->create([
        'name' => 'Afiliado Propio',
        'email' => 'propio@example.com',
        'sponsor_id' => $partner->id,
    ]);
    $foreignAffiliate = User::factory()->create([
        'name' => 'Afiliado Ajeno',
        'email' => 'ajeno@example.com',
        'sponsor_id' => $otherPartner->id,
    ]);

    $response = $this->actingAs($partner)->getJson(
        route('partner.courses.manual-access.search', $course->slug).'?email=example.com'
    );

    $response->assertSuccessful()
        ->assertJsonCount(1, 'results')
        ->assertJsonPath('results.0.id', $ownAffiliate->id)
        ->assertJsonPath('results.0.email', $ownAffiliate->email);

    expect(collect($response->json('results'))->pluck('id')->contains($foreignAffiliate->id))->toBeFalse();
});

it('bloquea la gestion de acceso manual sobre cursos de otro partner', function () {
    $owner = createPartnerUser();
    $attacker = createPartnerUser(['email' => 'attacker@example.com']);
    $course = createCourseForManualAccess($owner, 'curso-ajeno-acceso-manual');
    $affiliate = User::factory()->create([
        'email' => 'afiliado-owner@example.com',
        'sponsor_id' => $owner->id,
    ]);

    $this->actingAs($attacker)
        ->getJson(route('partner.courses.manual-access.search', $course->slug).'?email=afiliado')
        ->assertForbidden();

    $this->actingAs($attacker)
        ->postJson(route('partner.courses.manual-access.grant', $course->slug), [
            'user_ids' => [$affiliate->id],
            'send_notification' => false,
        ])
        ->assertForbidden();
});

it('concede acceso manual a multiples afiliados y evita duplicados', function () {
    $partner = createPartnerUser();
    $course = createCourseForManualAccess($partner, 'curso-grant-multiple');
    $firstAffiliate = User::factory()->create([
        'email' => 'uno@example.com',
        'sponsor_id' => $partner->id,
    ]);
    $secondAffiliate = User::factory()->create([
        'email' => 'dos@example.com',
        'sponsor_id' => $partner->id,
    ]);

    $grantResponse = $this->actingAs($partner)->postJson(route('partner.courses.manual-access.grant', $course->slug), [
        'user_ids' => [$firstAffiliate->id, $secondAffiliate->id],
        'send_notification' => false,
    ]);

    $grantResponse->assertSuccessful()
        ->assertJsonPath('result.granted_count', 2)
        ->assertJsonPath('result.skipped_existing_count', 0)
        ->assertJsonPath('result.skipped_invalid_count', 0);

    $this->assertDatabaseHas('course_user', [
        'course_id' => $course->id,
        'user_id' => $firstAffiliate->id,
        'access_origin' => 'manual',
        'granted_by' => $partner->id,
    ]);
    $this->assertDatabaseHas('course_user', [
        'course_id' => $course->id,
        'user_id' => $secondAffiliate->id,
        'access_origin' => 'manual',
        'granted_by' => $partner->id,
    ]);

    expect($course->fresh()->students_count)->toBe(2);

    $duplicateResponse = $this->actingAs($partner)->postJson(route('partner.courses.manual-access.grant', $course->slug), [
        'user_ids' => [$firstAffiliate->id, $secondAffiliate->id],
        'send_notification' => false,
    ]);

    $duplicateResponse->assertStatus(422)
        ->assertJsonPath('result.granted_count', 0)
        ->assertJsonPath('result.skipped_existing_count', 2);

    expect(DB::table('course_user')->where('course_id', $course->id)->count())->toBe(2);
});

it('omite usuarios fuera de la red pero conserva los grants validos', function () {
    $partner = createPartnerUser();
    $otherPartner = createPartnerUser(['email' => 'otro@partner.com']);
    $course = createCourseForManualAccess($partner, 'curso-ids-mixtos');
    $validAffiliate = User::factory()->create([
        'email' => 'valido@example.com',
        'sponsor_id' => $partner->id,
    ]);
    $foreignAffiliate = User::factory()->create([
        'email' => 'ajeno@example.com',
        'sponsor_id' => $otherPartner->id,
    ]);

    $response = $this->actingAs($partner)->postJson(route('partner.courses.manual-access.grant', $course->slug), [
        'user_ids' => [$validAffiliate->id, $foreignAffiliate->id],
        'send_notification' => false,
    ]);

    $response->assertSuccessful()
        ->assertJsonPath('result.granted_count', 1)
        ->assertJsonPath('result.skipped_invalid_count', 1);

    $this->assertDatabaseHas('course_user', [
        'course_id' => $course->id,
        'user_id' => $validAffiliate->id,
        'access_origin' => 'manual',
    ]);
    $this->assertDatabaseMissing('course_user', [
        'course_id' => $course->id,
        'user_id' => $foreignAffiliate->id,
    ]);
});

it('envia la notificacion por correo con asunto por defecto y boton de acceso', function () {
    Notification::fake();

    $partner = createPartnerUser(['name' => 'Mentor Elite']);
    $course = createCourseForManualAccess($partner, 'curso-mail-default');
    $affiliate = User::factory()->create([
        'name' => 'Alumno Uno',
        'email' => 'alumno-uno@example.com',
        'sponsor_id' => $partner->id,
    ]);

    $response = $this->actingAs($partner)->postJson(route('partner.courses.manual-access.grant', $course->slug), [
        'user_ids' => [$affiliate->id],
        'send_notification' => true,
        'email_subject' => '',
        'email_message' => '',
    ]);

    $response->assertSuccessful()
        ->assertJsonPath('result.notification_failures_count', 0);

    Notification::assertSentTo($affiliate, CourseManualAccessGranted::class, function (CourseManualAccessGranted $notification) use ($affiliate, $course, $partner) {
        $mail = $notification->toMail($affiliate);

        expect($mail->subject)->toBe('Has recibido acceso a un nuevo curso')
            ->and($mail->actionText)->toBe('Acceder al curso')
            ->and($mail->actionUrl)->toBe(route('courses.learn', $course->slug))
            ->and($mail->greeting)->toBe('Hola, '.$affiliate->name.'.')
            ->and($mail->introLines[0])->toContain($partner->name)
            ->and($mail->introLines[0])->toContain($course->title);

        return true;
    });
});

it('reemplaza placeholders en el correo personalizado', function () {
    Notification::fake();

    $partner = createPartnerUser(['name' => 'Mentor Visionario']);
    $course = createCourseForManualAccess($partner, 'curso-mail-custom');
    $affiliate = User::factory()->create([
        'name' => 'Alumno Premium',
        'email' => 'alumno-premium@example.com',
        'sponsor_id' => $partner->id,
    ]);

    $response = $this->actingAs($partner)->postJson(route('partner.courses.manual-access.grant', $course->slug), [
        'user_ids' => [$affiliate->id],
        'send_notification' => true,
        'email_subject' => 'Acceso listo para {nombre_usuario}',
        'email_message' => "Hola {nombre_usuario}\nTu curso es {nombre_curso}\nInstructor: {nombre_instructor}",
    ]);

    $response->assertSuccessful();

    Notification::assertSentTo($affiliate, CourseManualAccessGranted::class, function (CourseManualAccessGranted $notification) use ($affiliate, $course, $partner) {
        $mail = $notification->toMail($affiliate);

        expect($mail->subject)->toBe('Acceso listo para '.$affiliate->name)
            ->and($mail->introLines)->toBe([
                'Hola '.$affiliate->name,
                'Tu curso es '.$course->title,
                'Instructor: '.$partner->name,
            ]);

        return true;
    });
});

it('si falla el despacho del correo no revierte el acceso manual concedido', function () {
    $partner = createPartnerUser();
    $course = createCourseForManualAccess($partner, 'curso-dispatch-fallido');
    $affiliate = User::factory()->create([
        'email' => 'cola-fallida@example.com',
        'sponsor_id' => $partner->id,
    ]);

    $dispatcher = Mockery::mock(Dispatcher::class);
    $dispatcher->shouldReceive('send')->andThrow(new RuntimeException('queue offline'));
    $dispatcher->shouldReceive('sendNow')->andThrow(new RuntimeException('queue offline'));
    $this->app->instance(Dispatcher::class, $dispatcher);

    $response = $this->actingAs($partner)->postJson(route('partner.courses.manual-access.grant', $course->slug), [
        'user_ids' => [$affiliate->id],
        'send_notification' => true,
    ]);

    $response->assertSuccessful()
        ->assertJsonPath('result.granted_count', 1)
        ->assertJsonPath('result.notification_failures_count', 1);

    $this->assertDatabaseHas('course_user', [
        'course_id' => $course->id,
        'user_id' => $affiliate->id,
        'access_origin' => 'manual',
    ]);
});

it('revoca solo accesos manuales y no toca accesos de compra', function () {
    $partner = createPartnerUser();
    $course = createCourseForManualAccess($partner, 'curso-revoke-manual');
    $manualAffiliate = User::factory()->create([
        'email' => 'manual@example.com',
        'sponsor_id' => $partner->id,
    ]);
    $purchaseAffiliate = User::factory()->create([
        'email' => 'purchase@example.com',
        'sponsor_id' => $partner->id,
    ]);

    $course->enrolledStudents()->attach($manualAffiliate->id, [
        'enrolled_at' => now(),
        'purchased_plan_index' => null,
        'access_origin' => 'manual',
        'granted_by' => $partner->id,
        'manual_granted_at' => now(),
    ]);
    $course->enrolledStudents()->attach($purchaseAffiliate->id, [
        'enrolled_at' => now(),
        'purchased_plan_index' => null,
        'access_origin' => 'purchase',
        'granted_by' => null,
        'manual_granted_at' => null,
    ]);
    $course->update(['students_count' => 2]);

    $revokeManual = $this->actingAs($partner)->deleteJson(
        route('partner.courses.manual-access.revoke', ['course' => $course->slug, 'user' => $manualAffiliate->id])
    );

    $revokeManual->assertSuccessful()
        ->assertJsonPath('success', true);

    $this->assertDatabaseMissing('course_user', [
        'course_id' => $course->id,
        'user_id' => $manualAffiliate->id,
        'access_origin' => 'manual',
    ]);
    $this->assertDatabaseHas('course_user', [
        'course_id' => $course->id,
        'user_id' => $purchaseAffiliate->id,
        'access_origin' => 'purchase',
    ]);

    $revokePurchase = $this->actingAs($partner)->deleteJson(
        route('partner.courses.manual-access.revoke', ['course' => $course->slug, 'user' => $purchaseAffiliate->id])
    );

    $revokePurchase->assertStatus(422)
        ->assertJsonPath('success', false);

    $this->assertDatabaseHas('course_user', [
        'course_id' => $course->id,
        'user_id' => $purchaseAffiliate->id,
        'access_origin' => 'purchase',
    ]);
    expect($course->fresh()->students_count)->toBe(1);
});
