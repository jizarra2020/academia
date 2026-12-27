<?php

declare(strict_types=1);

use App\Models\Course;
use App\Models\CourseAnnouncement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('partner can create announcement for their course sending to all students', function () {
    $partner = User::factory()->create();
    $partner->assignRole('partner');

    $course = Course::factory()->create([
        'user_id' => $partner->id,
        'status' => 'published',
    ]);

    $response = $this->actingAs($partner)
        ->postJson("/panel-socios/curso/{$course->slug}/announcements", [
            'title' => 'Test Announcement',
            'content' => '<p>Hello students!</p>',
            'notify_students' => false,
            'recipient_type' => 'all',
            'recipient_id' => null,
        ]);

    $response->assertSuccessful();
    $response->assertJson(['success' => true]);
    expect(CourseAnnouncement::where('course_id', $course->id)->exists())->toBeTrue();
});

test('partner can create announcement for a specific student', function () {
    $partner = User::factory()->create();
    $partner->assignRole('partner');

    $course = Course::factory()->create([
        'user_id' => $partner->id,
        'status' => 'published',
    ]);

    $student = User::factory()->create();
    $course->enrolledStudents()->attach($student->id, ['enrolled_at' => now()]);

    $response = $this->actingAs($partner)
        ->postJson("/panel-socios/curso/{$course->slug}/announcements", [
            'title' => 'Personal Announcement',
            'content' => '<p>Hello!</p>',
            'notify_students' => false,
            'recipient_type' => 'specific',
            'recipient_id' => $student->id,
        ]);

    $response->assertSuccessful();
    $response->assertJson(['success' => true]);
});

test('announcement store requires title', function () {
    $partner = User::factory()->create();
    $partner->assignRole('partner');

    $course = Course::factory()->create(['user_id' => $partner->id]);

    $response = $this->actingAs($partner)
        ->postJson("/panel-socios/curso/{$course->slug}/announcements", [
            'title' => '',
            'content' => '<p>Content</p>',
            'recipient_type' => 'all',
            'recipient_id' => null,
        ]);

    $response->assertUnprocessable();
    $response->assertJsonValidationErrors(['title']);
});

test('announcement store requires content', function () {
    $partner = User::factory()->create();
    $partner->assignRole('partner');

    $course = Course::factory()->create(['user_id' => $partner->id]);

    $response = $this->actingAs($partner)
        ->postJson("/panel-socios/curso/{$course->slug}/announcements", [
            'title' => 'Test',
            'content' => '',
            'recipient_type' => 'all',
            'recipient_id' => null,
        ]);

    $response->assertUnprocessable();
    $response->assertJsonValidationErrors(['content']);
});

test('partner cannot create announcement for course they do not own', function () {
    $owner = User::factory()->create();
    $owner->assignRole('partner');

    $otherPartner = User::factory()->create();
    $otherPartner->assignRole('partner');

    $course = Course::factory()->create(['user_id' => $owner->id]);

    $response = $this->actingAs($otherPartner)
        ->postJson("/panel-socios/curso/{$course->slug}/announcements", [
            'title' => 'Test',
            'content' => '<p>Content</p>',
            'recipient_type' => 'all',
            'recipient_id' => null,
        ]);

    $response->assertForbidden();
});

test('partner can list announcements for their course', function () {
    $partner = User::factory()->create();
    $partner->assignRole('partner');

    $course = Course::factory()->create(['user_id' => $partner->id]);

    CourseAnnouncement::factory()->create([
        'course_id' => $course->id,
        'user_id' => $partner->id,
    ]);

    $response = $this->actingAs($partner)
        ->getJson("/panel-socios/curso/{$course->slug}/announcements");

    $response->assertSuccessful();
    $response->assertJsonCount(1, 'announcements');
});

test('partner can delete their own announcement', function () {
    $partner = User::factory()->create();
    $partner->assignRole('partner');

    $course = Course::factory()->create(['user_id' => $partner->id]);

    $announcement = CourseAnnouncement::factory()->create([
        'course_id' => $course->id,
        'user_id' => $partner->id,
    ]);

    $response = $this->actingAs($partner)
        ->deleteJson("/panel-socios/curso/{$course->slug}/announcements/{$announcement->id}");

    $response->assertSuccessful();
    expect(CourseAnnouncement::find($announcement->id))->toBeNull();
});
