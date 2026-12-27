<?php

use App\Models\Course;
use App\Models\CourseEmailCampaign;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('partner cannot send marketing email to course they do not own', function () {
    // Create two partners
    $owner = User::factory()->create();
    $owner->assignRole('partner');

    $otherPartner = User::factory()->create();
    $otherPartner->assignRole('partner');

    // Create a course owned by the first partner
    $course = Course::factory()->create([
        'user_id' => $owner->id,
        'status' => 'published',
    ]);

    // Enroll some students
    $students = User::factory()->count(3)->create();
    foreach ($students as $student) {
        $course->enrolledStudents()->attach($student->id, [
            'enrolled_at' => now(),
        ]);
    }

    // Try to send email as the other partner
    $response = $this->actingAs($otherPartner)
        ->postJson("/panel-socios/curso/{$course->slug}/marketing", [
            'subject' => 'Test Subject',
            'content' => 'Test Content',
            'recipient_type' => 'all',
        ]);

    $response->assertForbidden();
});

test('partner can send marketing email to their own course', function () {
    $partner = User::factory()->create();
    $partner->assignRole('partner');

    $course = Course::factory()->create([
        'user_id' => $partner->id,
        'status' => 'published',
    ]);

    // Enroll some students
    $students = User::factory()->count(3)->create();
    foreach ($students as $student) {
        $course->enrolledStudents()->attach($student->id, [
            'enrolled_at' => now(),
        ]);
    }

    $response = $this->actingAs($partner)
        ->postJson("/panel-socios/curso/{$course->slug}/marketing", [
            'subject' => 'Test Subject',
            'content' => 'Test Content',
            'recipient_type' => 'all',
        ]);

    $response->assertSuccessful();
    $response->assertJsonStructure([
        'success',
        'message',
        'campaign',
    ]);
});

test('admin can send marketing email to any course', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $partner = User::factory()->create();
    $partner->assignRole('partner');

    $course = Course::factory()->create([
        'user_id' => $partner->id,
        'status' => 'published',
    ]);

    // Enroll some students
    $students = User::factory()->count(3)->create();
    foreach ($students as $student) {
        $course->enrolledStudents()->attach($student->id, [
            'enrolled_at' => now(),
        ]);
    }

    $response = $this->actingAs($admin)
        ->postJson("/panel-socios/curso/{$course->slug}/marketing", [
            'subject' => 'Test Subject',
            'content' => 'Test Content',
            'recipient_type' => 'all',
        ]);

    $response->assertSuccessful();
});

test('partner cannot delete marketing campaign from course they do not own', function () {
    $owner = User::factory()->create();
    $owner->assignRole('partner');

    $otherPartner = User::factory()->create();
    $otherPartner->assignRole('partner');

    $course = Course::factory()->create([
        'user_id' => $owner->id,
        'status' => 'published',
    ]);

    $campaign = CourseEmailCampaign::create([
        'course_id' => $course->id,
        'user_id' => $owner->id,
        'subject' => 'Test',
        'content' => 'Test Content',
        'recipient_type' => 'all',
        'recipients_count' => 5,
        'sent_at' => now(),
    ]);

    $response = $this->actingAs($otherPartner)
        ->deleteJson("/panel-socios/curso/{$course->slug}/marketing/{$campaign->id}");

    $response->assertForbidden();
});
