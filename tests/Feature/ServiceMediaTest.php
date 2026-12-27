<?php

declare(strict_types=1);

use App\Livewire\Services\Show;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceImage;
use App\Models\Setting;
use App\Models\User;
use App\Services\BunnyStreamService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

if (! function_exists('createServiceForPartner')) {
    function createServiceForPartner(User $user): Service
    {
        $category = ServiceCategory::create([
            'name' => 'Servicios de Prueba',
            'slug' => 'servicios-de-prueba',
        ]);

        return Service::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Servicio Demo',
            'slug' => 'servicio-demo',
            'description' => 'Servicio inicial',
            'status' => 'draft',
        ]);
    }
}

if (! function_exists('createCourseForPartner')) {
    function createCourseForPartner(User $user, string $status = 'published'): Course
    {
        $category = CourseCategory::firstOrCreate(
            ['slug' => 'cursos-de-prueba'],
            ['name' => 'Cursos de Prueba']
        );

        return Course::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Curso Relacionado',
            'slug' => 'curso-relacionado-'.$status.'-'.$user->id,
            'description' => 'Curso de apoyo',
            'status' => $status,
        ]);
    }
}

it('guarda la url del video y la url demo del servicio', function () {
    $user = User::factory()->create();
    $user->assignRole('partner');

    $service = createServiceForPartner($user);

    $response = $this->actingAs($user)->putJson(route('partner.services.update', $service->slug), [
        'promo_video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        'promo_video_path' => null,
        'demo_url' => 'https://demo.elitmasteracademy.test',
    ]);

    $response->assertSuccessful()
        ->assertJsonPath('success', true)
        ->assertJsonPath('service.promo_video_url', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ')
        ->assertJsonPath('service.demo_url', 'https://demo.elitmasteracademy.test');

    expect($service->fresh()->promo_video_url)->toBe('https://www.youtube.com/watch?v=dQw4w9WgXcQ')
        ->and($service->fresh()->promo_video_path)->toBeNull()
        ->and($service->fresh()->demo_url)->toBe('https://demo.elitmasteracademy.test');
});

it('permite personalizar la url del servicio antes de publicar', function () {
    $user = User::factory()->create();
    $user->assignRole('partner');

    $service = createServiceForPartner($user);

    $response = $this->actingAs($user)->putJson(route('partner.services.update', $service->slug), [
        'title' => 'Servicio Demo',
        'slug' => 'Mi URL Personalizada 2026',
    ]);

    $response->assertSuccessful()
        ->assertJsonPath('success', true)
        ->assertJsonPath('service.slug', 'mi-url-personalizada-2026')
        ->assertJsonPath('edit_url', route('partner.services.edit', 'mi-url-personalizada-2026'));

    expect($service->fresh()->slug)->toBe('mi-url-personalizada-2026');
});

it('mantiene bloqueada la url del servicio despues de la primera publicacion', function () {
    $user = User::factory()->create();
    $user->assignRole('partner');

    $service = createServiceForPartner($user);

    $publishResponse = $this->actingAs($user)->putJson(route('partner.services.update', $service->slug), [
        'status' => 'public',
        'title' => 'Servicio Demo',
        'slug' => 'url-seo-definitiva',
    ]);

    $publishResponse->assertSuccessful()
        ->assertJsonPath('service.slug', 'url-seo-definitiva');

    $service->refresh();

    expect($service->slug)->toBe('url-seo-definitiva')
        ->and($service->slug_locked_at)->not->toBeNull();

    $service->refresh();

    $updateResponse = $this->actingAs($user)->putJson(route('partner.services.update', $service->slug), [
        'title' => 'Servicio Renombrado',
        'slug' => 'nuevo-slug-ignorado',
        'status' => 'draft',
    ]);

    $updateResponse->assertSuccessful()
        ->assertJsonPath('service.slug', 'url-seo-definitiva');

    $service->refresh();

    expect($service->slug)->toBe('url-seo-definitiva')
        ->and($service->status)->toBe('draft')
        ->and($service->slug_locked_at)->not->toBeNull();

    $slugCheckResponse = $this->actingAs($user)->getJson(route('partner.services.check-slug', $service->slug).'?slug=intento-cambiar-url');

    $slugCheckResponse->assertSuccessful()
        ->assertJsonPath('slug', 'url-seo-definitiva')
        ->assertJsonPath('available', false)
        ->assertJsonPath('message', 'Si deseas forzar el cambio, comunicate con el administrador.');
});

it('valida en vivo si la url personalizada del servicio esta disponible', function () {
    $user = User::factory()->create();
    $user->assignRole('partner');

    $service = createServiceForPartner($user);

    Service::create([
        'user_id' => $user->id,
        'category_id' => $service->category_id,
        'title' => 'Otro Servicio',
        'slug' => 'url-ocupada',
        'description' => 'Otro servicio',
        'status' => 'draft',
    ]);

    $occupiedResponse = $this->actingAs($user)->getJson(route('partner.services.check-slug', $service->slug), [
        'slug' => 'URL ocupada',
    ]);

    $occupiedResponse->assertSuccessful()
        ->assertJsonPath('available', false)
        ->assertJsonPath('slug', 'url-ocupada')
        ->assertJsonPath('message', 'URL ya en uso');

    $availableResponse = $this->actingAs($user)->getJson(route('partner.services.check-slug', $service->slug).'?slug=mi-url-libre');

    $availableResponse->assertSuccessful()
        ->assertJsonPath('available', true)
        ->assertJsonPath('slug', 'mi-url-libre')
        ->assertJsonPath('message', 'URL disponible');
});

it('guarda un curso relacionado del mismo partner en el servicio', function () {
    $user = User::factory()->create();
    $user->assignRole('partner');

    $service = createServiceForPartner($user);
    $course = createCourseForPartner($user);

    $response = $this->actingAs($user)->putJson(route('partner.services.update', $service->slug), [
        'related_course_id' => $course->id,
    ]);

    $response->assertSuccessful()
        ->assertJsonPath('success', true)
        ->assertJsonPath('service.related_course_id', $course->id)
        ->assertJsonPath('service.related_course.slug', $course->slug);

    expect($service->fresh()->related_course_id)->toBe($course->id);
});

it('guarda el tipo de cobro y periodo de cada paquete del servicio', function () {
    $user = User::factory()->create();
    $user->assignRole('partner');

    $service = createServiceForPartner($user);

    $response = $this->actingAs($user)->putJson(route('partner.services.update', $service->slug), [
        'packages' => [
            [
                'name' => 'Pago Único',
                'description' => 'Plan único',
                'price' => 49.99,
                'billing_type' => 'one_time',
                'features' => [],
                'is_featured' => false,
            ],
            [
                'name' => 'Suscripción Pro',
                'description' => 'Plan renovable',
                'price' => 99.99,
                'billing_type' => 'recurring',
                'billing_interval_unit' => 'month',
                'billing_interval_count' => 3,
                'features' => [],
                'is_featured' => true,
            ],
        ],
    ]);

    $response->assertSuccessful()
        ->assertJsonPath('success', true);

    $packages = $service->fresh()->packages()->orderBy('sort_order')->get();

    expect($packages)->toHaveCount(2)
        ->and($packages[0]->billing_type)->toBe('one_time')
        ->and($packages[0]->billing_interval_unit)->toBeNull()
        ->and($packages[0]->billing_interval_count)->toBeNull()
        ->and($packages[1]->billing_type)->toBe('recurring')
        ->and($packages[1]->billing_interval_unit)->toBe('month')
        ->and($packages[1]->billing_interval_count)->toBe(3);
});

it('sube el video del servicio al almacenamiento local cuando bunny stream esta desactivado', function () {
    Storage::fake('public');
    Setting::set('bunny_active', '0');
    Setting::set('allowed_video_types', 'mp4');
    Setting::set('max_file_size', '51200');

    $user = User::factory()->create();
    $user->assignRole('partner');

    $service = createServiceForPartner($user);

    $response = $this->actingAs($user)->put(route('partner.services.update', $service->slug), [
        'promo_video_file' => UploadedFile::fake()->create('promo.mp4', 1024, 'video/mp4'),
    ], [
        'Accept' => 'application/json',
    ]);

    $response->assertSuccessful()
        ->assertJsonPath('success', true);

    $service->refresh();

    expect($service->promo_video_path)->not->toBeNull()
        ->and($service->promo_video_url)->toBeNull()
        ->and($service->promo_video_path)->toStartWith('services/videos/');

    Storage::disk('public')->assertExists($service->promo_video_path);
});

it('sube imagenes a la galeria del servicio desde el boton anadir imagen', function () {
    Storage::fake('public');
    Setting::set('bunny_active', '0');
    Setting::set('allowed_image_types', 'jpg,jpeg,png,webp');
    Setting::set('max_image_size', '5120');

    $user = User::factory()->create();
    $user->assignRole('partner');

    $service = createServiceForPartner($user);

    $response = $this->actingAs($user)->post(route('partner.services.upload-image', $service->slug), [
        'type' => 'gallery',
        'image' => UploadedFile::fake()->image('gallery-image.png', 1200, 800),
    ], [
        'Accept' => 'application/json',
    ]);

    $response->assertSuccessful()
        ->assertJsonPath('success', true);

    $galleryImage = ServiceImage::query()->where('service_id', $service->id)->first();

    expect($galleryImage)->not->toBeNull()
        ->and($galleryImage?->image_path)->toStartWith('services/gallery/');

    Storage::disk('public')->assertExists($galleryImage->image_path);
});

it('muestra los botones de demo y video en la pagina publica del servicio', function () {
    $user = User::factory()->create();
    $service = createServiceForPartner($user);

    $service->update([
        'status' => 'public',
        'promo_video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        'demo_url' => 'https://demo.elitmasteracademy.test',
    ]);

    $response = $this->get(route('services.show', $service->slug));

    $response->assertSuccessful()
        ->assertSee('Ver Demo')
        ->assertSee('Ver Video')
        ->assertSee('https://demo.elitmasteracademy.test', false)
        ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1&amp;rel=0', false)
        ->assertSee('activeMedia: "image"', false);
});

it('muestra el boton ver curso si existe un curso relacionado publicado', function () {
    $user = User::factory()->create();
    $service = createServiceForPartner($user);
    $course = createCourseForPartner($user, 'published');

    $service->update([
        'status' => 'public',
        'related_course_id' => $course->id,
    ]);

    $response = $this->get(route('services.show', $service->slug));

    $response->assertSuccessful()
        ->assertSee('Ver Curso')
        ->assertSee(route('courses.show', $course->slug), false);
});

it('muestra la galeria del servicio con estructura de modal en la vista publica', function () {
    $user = User::factory()->create();
    $service = createServiceForPartner($user);

    $service->update([
        'status' => 'public',
        'image_path' => 'services/images/cover-image.png',
    ]);

    $service->images()->create([
        'image_path' => 'services/gallery/gallery-image.png',
    ]);

    $response = $this->get(route('services.show', $service->slug));

    $response->assertSuccessful()
        ->assertSee('services/images/cover-image.png', false)
        ->assertSee('services/gallery/gallery-image.png', false)
        ->assertSee('galleryOpen: false', false)
        ->assertSee('x-teleport="body"', false);
});

it('muestra el periodo de cobro en la vista publica y en checkout', function () {
    $user = User::factory()->create();
    $service = createServiceForPartner($user);

    $service->update([
        'status' => 'public',
    ]);

    $service->packages()->create([
        'name' => 'Basico',
        'description' => 'Plan base',
        'price' => 49.99,
        'billing_type' => 'one_time',
        'features' => [['name' => 'Entrega', 'included' => true]],
        'is_featured' => false,
    ]);

    $premiumPackage = $service->packages()->create([
        'name' => 'Premium',
        'description' => 'Plan premium',
        'price' => 99.99,
        'billing_type' => 'recurring',
        'billing_interval_unit' => 'month',
        'billing_interval_count' => 3,
        'features' => [['name' => 'Entrega', 'included' => true]],
        'is_featured' => true,
    ]);

    $publicResponse = $this->get(route('services.show', $service->slug));

    $publicResponse->assertSuccessful()
        ->assertSee('Cobro')
        ->assertSee('Pago único')
        ->assertSee('Cada 3 meses')
        ->assertSee('$99.99 / 3 meses');

    $checkoutResponse = $this->withSession([
        'cart' => [
            'service_package_'.$premiumPackage->id => [
                'type' => 'service_package',
                'id' => $premiumPackage->id,
            ],
        ],
    ])->get(route('checkout'));

    $checkoutResponse->assertSuccessful()
        ->assertSee('Paquete: Premium · Cada 3 meses');
});

it('elige un plan desde el comparador y redirige a finalizar compra', function () {
    $user = User::factory()->create();
    $service = createServiceForPartner($user);

    $basicPackage = $service->packages()->create([
        'name' => 'Basico',
        'description' => 'Plan base',
        'price' => 49.99,
        'features' => [['name' => 'Entrega', 'included' => true]],
        'is_featured' => false,
    ]);

    $service->packages()->create([
        'name' => 'Premium',
        'description' => 'Plan premium',
        'price' => 99.99,
        'features' => [['name' => 'Entrega', 'included' => true]],
        'is_featured' => true,
    ]);

    Livewire::test(Show::class, ['slug' => $service->slug])
        ->call('choosePlan', 0)
        ->assertRedirect(route('checkout'));

    expect(session('cart'))
        ->toHaveKey('service_package_'.$basicPackage->id)
        ->and(session('cart')['service_package_'.$basicPackage->id]['type'])->toBe('service_package')
        ->and(session('cart')['service_package_'.$basicPackage->id]['id'])->toBe($basicPackage->id);
});

it('permite a un partner cargar la vista de edicion de su servicio sin errores', function () {
    $user = User::factory()->create();
    $user->assignRole('partner');

    $service = createServiceForPartner($user);

    $response = $this->actingAs($user)->get(route('partner.services.edit', $service->slug));

    $response->assertSuccessful()
        ->assertSee($service->title)
        ->assertDontSee('RouteNotFoundException');
});

it('inicia la creacion de video promocional en bunny stream para un servicio', function () {
    $user = User::factory()->create();
    $user->assignRole('partner');

    $service = createServiceForPartner($user);

    $mockBunny = Mockery::mock(BunnyStreamService::class);
    $mockBunny->shouldReceive('createPromoVideoForService')
        ->once()
        ->with(Mockery::on(fn ($arg) => $arg->id === $service->id), null)
        ->andReturn([
            'video_id' => 'dummy-video-guid-123',
            'authorization_signature' => 'dummy-signature',
            'expiration_time' => time() + 3600,
            'library_id' => '12345',
        ]);

    $this->app->instance(BunnyStreamService::class, $mockBunny);

    $response = $this->actingAs($user)->postJson(route('partner.services.create-promo-video', $service->slug), [
        'title' => 'Video de prueba',
    ]);

    $response->assertSuccessful()
        ->assertJsonPath('video_id', 'dummy-video-guid-123')
        ->assertJsonPath('library_id', '12345');
});
