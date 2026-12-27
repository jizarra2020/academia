<?php

declare(strict_types=1);

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Livewire\Livewire;

test('course details page displays author avatar and publication date', function () {
    $author = User::factory()->create();
    $category = Category::factory()->create();

    $course = Course::factory()->create([
        'user_id' => $author->id,
        'category_id' => $category->id,
        'status' => 'published',
        'created_at' => now()->subMonths(6),
    ]);

    Livewire::test('course-details', ['slug' => $course->slug])
        ->assertSee('Creado por')
        ->assertSee($author->name)
        ->assertSee('Publicado el')
        ->assertSeeHtml($author->profile_photo_url);
});

test('course details page displays last update date when course has been updated', function () {
    $author = User::factory()->create();
    $category = Category::factory()->create();

    $createdAt = now()->subMonths(6);
    $updatedAt = now()->subMonth();

    $course = Course::factory()->create([
        'user_id' => $author->id,
        'category_id' => $category->id,
        'status' => 'published',
        'created_at' => $createdAt,
        'updated_at' => $updatedAt,
    ]);

    Livewire::test('course-details', ['slug' => $course->slug])
        ->assertSee('Publicado el')
        ->assertSee('Actualizado el');
});

test('course details page does not display update date when not significantly updated', function () {
    $author = User::factory()->create();
    $category = Category::factory()->create();

    $createdAt = now()->subMonths(6);

    $course = Course::factory()->create([
        'user_id' => $author->id,
        'category_id' => $category->id,
        'status' => 'published',
        'created_at' => $createdAt,
        'updated_at' => $createdAt->copy()->addHours(12), // Updated same day
    ]);

    Livewire::test('course-details', ['slug' => $course->slug])
        ->assertSee('Publicado el')
        ->assertDontSee('Actualizado el');
});
