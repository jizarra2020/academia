<?php

declare(strict_types=1);

use App\Models\AiModel;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\CoursePackage;
use App\Models\PartnerProfile;
use App\Models\Plan;
use App\Models\Prompt;
use App\Models\PromptCategory;
use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\ResourceType;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServicePackage;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function configurePublicCurrencySettings(): void
{
    Setting::set('default_currency', 'USD');
    Setting::set('currency_symbol_position', 'prefix');
    Setting::set('currency_decimal_places', '2');
    Setting::set('currency_decimal_separator', '.');
    Setting::set('currency_thousands_separator', ',');
    Setting::set('currencies', json_encode([
        [
            'code' => 'USD',
            'name' => 'Dolar estadounidense',
            'symbol' => '$',
            'rate' => 1,
            'icon_path' => '',
        ],
        [
            'code' => 'PEN',
            'name' => 'Sol peruano',
            'symbol' => 'S/',
            'rate' => 3.75,
            'icon_path' => '',
        ],
    ]));
}

function createPublicCourse(User $author, string $slug, float $price, bool $featured = false): Course
{
    $category = CourseCategory::firstOrCreate(
        ['slug' => 'categoria-currency-courses'],
        ['name' => 'Categoria Currency Courses']
    );

    return Course::create([
        'user_id' => $author->id,
        'category_id' => $category->id,
        'title' => 'Curso '.$slug,
        'slug' => $slug,
        'description' => 'Curso publico para pruebas de moneda.',
        'status' => 'published',
        'price' => $price,
        'is_featured' => $featured,
        'students_count' => 12,
    ]);
}

function createPublicService(User $author, string $slug, float $packagePrice): Service
{
    $category = ServiceCategory::create([
        'name' => 'Categoria '.$slug,
        'slug' => 'categoria-'.$slug,
    ]);

    $service = Service::create([
        'user_id' => $author->id,
        'category_id' => $category->id,
        'title' => 'Servicio '.$slug,
        'slug' => $slug,
        'description' => 'Servicio publico para pruebas de moneda.',
        'status' => 'public',
    ]);

    ServicePackage::create([
        'service_id' => $service->id,
        'name' => 'Plan Base '.$slug,
        'description' => 'Plan base',
        'price' => $packagePrice,
        'sort_order' => 1,
        'billing_type' => ServicePackage::BILLING_TYPE_ONE_TIME,
        'features' => [],
        'is_featured' => false,
    ]);

    return $service;
}

function createPublicResource(User $author, string $slug, float $price): Resource
{
    $category = ResourceCategory::create([
        'name' => 'Categoria '.$slug,
        'slug' => 'categoria-'.$slug,
    ]);

    $type = ResourceType::create([
        'name' => 'Tipo '.$slug,
        'slug' => 'tipo-'.$slug,
    ]);

    return Resource::create([
        'user_id' => $author->id,
        'resource_category_id' => $category->id,
        'resource_type_id' => $type->id,
        'title' => 'Recurso '.$slug,
        'slug' => $slug,
        'description' => 'Recurso publico para pruebas de moneda.',
        'price' => $price,
        'status' => 'active',
        'views' => 50,
    ]);
}

function createPublicPrompt(User $author, string $slug, float $price): Prompt
{
    $model = AiModel::create([
        'name' => 'GPT Test '.$slug,
        'type' => 'llm',
        'developer' => 'OpenAI',
    ]);

    $category = PromptCategory::firstOrCreate(
        ['slug' => 'categoria-currency-prompts'],
        ['name' => 'Categoria Currency Prompts']
    );

    return Prompt::create([
        'user_id' => $author->id,
        'ai_model_id' => $model->id,
        'category_id' => $category->id,
        'title' => 'Prompt '.$slug,
        'slug' => $slug,
        'description' => 'Prompt publico para pruebas de moneda.',
        'prompt_text' => 'Haz algo util.',
        'instructions' => 'Sigue instrucciones.',
        'price' => $price,
        'status' => 'active',
    ]);
}

function createPlan(
    string $type,
    string $slug,
    float $price,
    ?float $discountPrice = null,
    string $billingCycle = 'monthly',
    array $metadata = []
): Plan {
    return Plan::create([
        'name' => 'Plan '.$slug,
        'slug' => $slug,
        'description' => 'Plan publico para pruebas de moneda.',
        'type' => $type,
        'price' => $price,
        'discount_price' => $discountPrice,
        'billing_cycle' => $billingCycle,
        'features' => [],
        'metadata' => $metadata,
        'is_active' => true,
    ]);
}

function createPublicCoursePackage(User $author, string $slug, float $price, ?float $salePrice = null): CoursePackage
{
    $category = CourseCategory::firstOrCreate(
        ['slug' => 'categoria-currency-packages'],
        ['name' => 'Categoria Currency Packages']
    );

    $package = CoursePackage::create([
        'user_id' => $author->id,
        'category_id' => $category->id,
        'title' => 'Paquete '.$slug,
        'slug' => $slug,
        'description' => 'Paquete publico para pruebas de moneda.',
        'price' => $price,
        'sale_price' => $salePrice,
        'status' => 'published',
        'is_active' => true,
    ]);

    $firstCourse = createPublicCourse($author, $slug.'-curso-1', 100);
    $secondCourse = createPublicCourse($author, $slug.'-curso-2', 60);

    $package->courses()->attach([
        $firstCourse->id => ['position' => 1],
        $secondCourse->id => ['position' => 2],
    ]);

    return $package->fresh(['courses.category', 'user']);
}

it('muestra precios convertidos en las cards publicas de la home', function () {
    configurePublicCurrencySettings();

    $author = User::factory()->create(['name' => 'Autor Home']);

    createPublicCourse($author, 'curso-home-currency', 100, true);
    createPublicResource($author, 'recurso-home-currency', 20);
    createPublicPrompt($author, 'prompt-home-currency', 30.5);
    createPublicService($author, 'servicio-home-currency', 40);

    $this->withSession(['selected_currency' => 'PEN'])
        ->get(route('home'))
        ->assertOk()
        ->assertSee('S/375.00', false)
        ->assertSee('S/75.00', false)
        ->assertSee('S/114.38', false)
        ->assertSee('S/150.00', false)
        ->assertDontSee('$100', false)
        ->assertDontSee('$20', false)
        ->assertDontSee('$30.50', false)
        ->assertDontSee('$40.00', false);
});

it('muestra precios convertidos en las cards del perfil publico', function () {
    configurePublicCurrencySettings();

    $partner = User::factory()->create(['name' => 'Partner Perfil']);

    PartnerProfile::create([
        'user_id' => $partner->id,
        'professional_title' => 'Consultor IA',
        'is_public' => true,
        'verification_status' => 'verified',
    ]);

    createPublicCourse($partner, 'curso-perfil-currency', 120);
    createPublicService($partner, 'servicio-perfil-currency', 80);
    createPublicResource($partner, 'recurso-perfil-currency', 20);

    $this->withSession(['selected_currency' => 'PEN'])
        ->get(route('profile.show', $partner))
        ->assertOk()
        ->assertSee('S/450.00', false)
        ->assertSee('S/300.00', false)
        ->assertSee('S/75.00', false)
        ->assertDontSee('$120.00', false)
        ->assertDontSee('$80.00', false)
        ->assertDontSee('$20.00', false);
});

it('muestra precios convertidos en las paginas publicas restantes', function () {
    configurePublicCurrencySettings();

    $author = User::factory()->create(['name' => 'Autor Paginas']);

    createPlan('instructor', 'instructor-currency', 100, null, 'monthly', [
        'commission_percent' => 80,
    ]);

    createPlan('subscription', 'subscription-currency', 29, null, 'monthly', [
        'pricing' => [
            ['cycle' => 'monthly', 'price' => 29],
        ],
    ]);

    $package = createPublicCoursePackage($author, 'package-currency', 160, 120);

    $this->withSession(['selected_currency' => 'PEN'])
        ->get(route('instructors'))
        ->assertOk()
        ->assertSee('S/375.00', false)
        ->assertSee('S/2M+', false)
        ->assertDontSee('$100.00', false);

    $this->withSession(['selected_currency' => 'PEN'])
        ->get(route('pricing'))
        ->assertOk()
        ->assertSee('S/108.75', false)
        ->assertDontSee('$29.00', false);

    $this->withSession(['selected_currency' => 'PEN'])
        ->get(route('vip'))
        ->assertOk()
        ->assertSee('S/37.46', false)
        ->assertSee('S/108.75', false)
        ->assertDontSee('$29', false)
        ->assertDontSee('$95', false);

    $this->withSession(['selected_currency' => 'PEN'])
        ->get(route('packages.show', $package->slug))
        ->assertOk()
        ->assertSee('S/450.00', false)
        ->assertSee('S/600.00', false)
        ->assertSee('S/375.00', false)
        ->assertSee('S/225.00', false)
        ->assertDontSee('$120.00', false)
        ->assertDontSee('$160.00', false)
        ->assertDontSee('$100.00', false)
        ->assertDontSee('$60.00', false);
});
