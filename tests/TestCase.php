<?php

namespace Tests;

use Database\Seeders\RoleAndPermissionSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Ensure roles and default sponsor user are always available in test DB after RefreshDatabase
        if (in_array(RefreshDatabase::class, class_uses_recursive(static::class))) {
            $this->seed(RoleAndPermissionSeeder::class);
            $this->seed(UserSeeder::class);
        }
    }
}
