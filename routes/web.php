<?php

use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\AffiliateController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\LegalController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\PayoutController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UploadSettingsFileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\IzipayWebhookController;
use App\Http\Controllers\MercadoPagoWebhookController;
use App\Http\Controllers\Partner\CourseController;
use App\Http\Controllers\Partner\CoursePackageController;
// use App\Http\Controllers\Partner\ResourceController;
use App\Http\Controllers\Partner\DashboardController;
use App\Http\Controllers\Partner\ProfileController;
use App\Http\Controllers\Partner\PromptController;
use App\Http\Controllers\Partner\ServiceController;
use App\Http\Controllers\Partner\WithdrawalController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PayPalWebhookController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TestStreamController;
use App\Livewire\Account\Courses;
use App\Livewire\Account\Dashboard;
use App\Livewire\Account\Messages;
use App\Livewire\Account\Purchases;
use App\Livewire\Account\Settings;
use App\Livewire\Account\SocialConnections;
use App\Livewire\Admin\Finance\Transactions;
use App\Livewire\Admin\ManageHomeAds;
use App\Livewire\Admin\Plans\ManagePlans;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Auth\Unified;
use App\Livewire\Blog\Details\Index as BlogDetailsIndex;
use App\Livewire\Blog\Index;
use App\Livewire\Checkout\Success;
use App\Livewire\Cursos\Detalles\Index as CourseDetailsIndex;
use App\Livewire\Cursos\Player\Index as CoursePlayerIndex;
use App\Livewire\Pages\Affiliates;
use App\Livewire\Pages\Download;
use App\Livewire\Pages\Home;
use App\Livewire\Pages\Instructors;
use App\Livewire\Pages\Legal;
use App\Livewire\Pages\PackageShow;
use App\Livewire\Pages\Pricing;
use App\Livewire\Pages\Vip;
use App\Livewire\Partner\Blog\Edit\Index as BlogEdit;
use App\Livewire\Partner\Resources\Edit;
use App\Livewire\Prompts\Show;
use App\Livewire\Recursos;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/', Home::class)->name('home');

// Dashboard route removed - using /admin instead

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

// Unified Auth Page (Login + Register) - Solo para usuarios no autenticados
Route::get('/acceso', Unified::class)
    ->middleware('guest')
    ->name('login');

Route::get('/registro', Unified::class)
    ->middleware('guest')
    ->name('register');

// Password Reset
Route::get('/restablecer-contrasena/{token}', ResetPassword::class)
    ->middleware('guest')
    ->name('password.reset');

// Impersonation Access (Token-based, no auth required)
Route::get('/impersonate/{token}', [UserController::class, 'accessWithToken'])->name('impersonate.access');

// Social Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/facebook', [SocialAuthController::class, 'redirectToFacebook'])->name('auth.facebook');
});

Route::get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::get('/auth/facebook/callback', [SocialAuthController::class, 'handleFacebookCallback'])->name('auth.facebook.callback');

// Referral Link - Captura el código y redirige al registro
Route::get('/ref/{code}', function ($code) {
    // Solo guardar si NO existe ya una cookie de referido (primer referido tiene prioridad)
    if (! request()->cookie('referral_code')) {
        // Cookie de 30 días (43200 minutos)
        $cookie = cookie('referral_code', $code, 43200, '/', null, false, true);

        return redirect()->route('login', ['ref' => $code])->withCookie($cookie);
    }

    // Si ya tiene cookie, redirigir sin cambiarla
    return redirect()->route('login');
})->name('referral.link');

// Public Pages Routes
Route::get('/buscar', [SearchController::class, 'index'])->name('search');
Route::get('/cursos', App\Livewire\Cursos\Index::class)->name('courses.index');
Route::get('/cursos/{slug}', CourseDetailsIndex::class)->name('courses.show');
Route::get('/cursos/{slug}/aprender', CoursePlayerIndex::class)->name('courses.learn')->middleware('auth');
Route::view('/paquetes', 'packages.index')->name('packages.index');
Route::get('/paquetes/{slug}', PackageShow::class)->name('packages.show');

Route::get('/blog', Index::class)->name('blog.index');
Route::get('/blog/{slug}', BlogDetailsIndex::class)->name('blog.show');
Route::get('/precios', Pricing::class)->name('pricing');
Route::view('/sobre-nosotros', 'pages.about')->name('about');
Route::get('/instructores', Instructors::class)->name('instructors');
Route::view('/prompts', 'prompts.index')->name('prompts.index');
Route::get('/ver-prompt/{slug}', Show::class)->name('prompts.show');
Route::get('/afiliados', Affiliates::class)->name('affiliates');

// New Public & Feature Pages
Route::get('/recursos', Recursos::class)->name('recursos.index');
Route::get('/servicios', App\Livewire\Services\Index::class)->name('services.index');
Route::get('/servicio/{slug}', App\Livewire\Services\Show::class)->name('services.show');
Route::get('/recurso/{slug}', Recursos\Detalles\Index::class)->name('resources.show');
Route::get('/descargar/iniciar/{fileId}', [DownloadController::class, 'initiate'])->name('download.initiate');
Route::get('/descargar/limite-alcanzado', [DownloadController::class, 'limitReached'])->name('download.limit-reached');
Route::get('/descargar/acceso-denegado', [DownloadController::class, 'accessDenied'])->name('download.access-denied');
Route::get('/descargar/{id}', Download::class)->name('download.show');
Route::get('/socio-vip', Vip::class)->name('vip');
Route::get('/perfil', App\Livewire\Profile\Show::class)->name('profile.public');
Route::get('/perfil/{user}', App\Livewire\Profile\Show::class)->name('profile.show');

// Checkout y Carrito - URL limpias, carrito en sesión
Route::get('/finalizar-compra', App\Livewire\Checkout\Index::class)->name('checkout');
Route::get('/suscribirse/{id}', App\Livewire\Checkout\Index::class)->name('checkout.plan');
Route::post('/carrito/agregar', [PaymentController::class, 'addToCart'])->name('cart.add');
Route::post('/carrito/comprar', [PaymentController::class, 'buyNow'])->name('cart.buyNow');

// Payment Routes (require auth for payment processing)
Route::middleware(['auth'])->group(function () {
    Route::post('/payment/create', [PaymentController::class, 'createPayment'])->name('payment.create');
    Route::get('/payment/execute', [PaymentController::class, 'executePayment'])->name('payment.execute');
    Route::get('/payment/cancel', [PaymentController::class, 'cancelPayment'])->name('payment.cancel');
    Route::get('/payment/success/{transaction}', Success::class)->name('payment.success');

    // Free orders
    Route::post('/orders/free', [PaymentController::class, 'processFreeOrder'])->name('orders.free');

    // Izipay - Create payment requires auth
    Route::post('/payment/izipay/create', [PaymentController::class, 'createIzipayPayment'])->name('payment.izipay.create');

    // Mercado Pago - Create preference requires auth
    Route::post('/payment/mercadopago/create', [PaymentController::class, 'createMercadoPagoPayment'])->name('payment.mercadopago.create');
});

// Mercado Pago return URL - No auth middleware (session may expire while paying)
Route::get('/payment/mercadopago/return', [PaymentController::class, 'mercadoPagoReturn'])->name('payment.mercadopago.return');

// Izipay Callback - No auth middleware (handles session recovery internally)
Route::post('/payment/izipay/callback', [PaymentController::class, 'izipayCallback'])->name('payment.izipay.callback');

// Izipay Webhook (no auth required)
Route::post('/webhooks/izipay', [IzipayWebhookController::class, 'handle'])->name('webhooks.izipay');

// PayPal Webhook (no auth required)
Route::post('/webhooks/paypal', [PayPalWebhookController::class, 'handle'])->name('webhooks.paypal');

// Mercado Pago Webhook (no auth required)
Route::post('/webhooks/mercadopago', [MercadoPagoWebhookController::class, 'handle'])->name('webhooks.mercadopago');

// Legal Pages
Route::get('/legal/{type}', Legal::class)->name('legal.show');
Route::get('/legal/privacidad', fn () => redirect()->route('legal.show', 'privacidad'))->name('legal.privacy');
Route::get('/legal/terminos', fn () => redirect()->route('legal.show', 'terminos'))->name('legal.terms');
Route::get('/legal/reembolso', fn () => redirect()->route('legal.show', 'reembolso'))->name('legal.refund');
Route::get('/legal/socios', fn () => redirect()->route('legal.show', 'socios'))->name('legal.partners');

// User Account Pages
Route::get('/mi-cuenta', Dashboard::class)->middleware('auth')->name('account.index');
Route::get('/mi-cuenta/compras', Purchases::class)->middleware('auth')->name('account.purchases');
Route::get('/mi-cuenta/cursos', Courses::class)->middleware('auth')->name('account.courses');
Route::get('/mi-cuenta/mensajes', Messages::class)->middleware('auth')->name('account.messages');
Route::get('/mi-cuenta/configuracion', Settings::class)->middleware('auth')->name('account.settings');
Route::get('/mi-cuenta/conexiones-sociales', SocialConnections::class)->middleware('auth')->name('account.social-connections');
Route::get('/mi-cuenta/conexiones-sociales/{provider}', [SocialAuthController::class, 'redirectToProviderConnection'])
    ->middleware('auth')
    ->whereIn('provider', ['google', 'facebook'])
    ->name('account.social.connect');
Route::delete('/mi-cuenta/conexiones-sociales/{provider}', [SocialAuthController::class, 'disconnectProvider'])
    ->middleware('auth')
    ->whereIn('provider', ['google', 'facebook'])
    ->name('account.social.disconnect');

// Partner Panel Routes
Route::prefix('panel-socios')->middleware(['auth', 'verified', 'partner.access'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('partner.dashboard');

    // Courses
    Route::get('/mis-cursos', App\Livewire\Partner\Courses\Index::class)->name('partner.courses.index');
    Route::get('/curso/{course:slug}/editar', App\Livewire\Partner\Courses\Edit\Index::class)->name('partner.courses.edit');
    Route::put('/curso/{course:slug}', [CourseController::class, 'update'])->name('partner.courses.update');
    Route::get('/curso/{course:slug}/slug-check', [CourseController::class, 'checkSlug'])->name('partner.courses.check-slug');

    Route::delete('/curso/{course:slug}', [CourseController::class, 'destroy'])->name('partner.courses.destroy');
    Route::get('/nuevo-curso', fn () => redirect()->route('partner.courses.index'))->name('partner.courses.create');

    // Course Packages
    Route::get('/mis-paquetes', [CoursePackageController::class, 'index'])->name('partner.packages.index');
    Route::post('/paquetes', [CoursePackageController::class, 'store'])->name('partner.packages.store');
    Route::get('/paquete/{package:slug}/editar', [CoursePackageController::class, 'edit'])->name('partner.packages.edit');
    Route::put('/paquete/{package:slug}', [CoursePackageController::class, 'update'])->name('partner.packages.update');
    Route::delete('/paquete/{package:slug}', [CoursePackageController::class, 'destroy'])->name('partner.packages.destroy');
    Route::post('/paquete/{package:slug}/image', [CoursePackageController::class, 'uploadImage'])->name('partner.packages.upload-image');
    Route::post('/paquete/{package:slug}/status', [CoursePackageController::class, 'changeStatus'])->name('partner.packages.change-status');
    Route::post('/paquete/{package:slug}/promo-video/create', [CoursePackageController::class, 'createPromoVideo'])->name('partner.packages.create-promo-video');
    Route::post('/paquete/{package:slug}/promo-video/save', [CoursePackageController::class, 'savePromoVideo'])->name('partner.packages.save-promo-video');

    // Course Media Uploads
    Route::post('/curso/{course:slug}/thumbnail', [CourseController::class, 'uploadThumbnail'])->name('partner.courses.upload-thumbnail');
    Route::post('/curso/{course:slug}/promo-video/create', [CourseController::class, 'createPromoVideo'])->name('partner.courses.create-promo-video');
    Route::post('/curso/{course:slug}/promo-video/save', [CourseController::class, 'savePromoVideo'])->name('partner.courses.save-promo-video');
    Route::post('/curso/{course:slug}/resource', [CourseController::class, 'uploadResource'])->name('partner.courses.upload-resource');

    // Prompts
    Route::get('/mis-prompts', [PromptController::class, 'index'])->name('partner.prompts.index');
    Route::post('/prompts', [PromptController::class, 'store'])->name('partner.prompts.store');
    Route::get('/prompt/{prompt:slug}/editar', [PromptController::class, 'edit'])->name('partner.prompts.edit');
    Route::put('/prompt/{prompt}', [PromptController::class, 'update'])->name('partner.prompts.update');
    Route::delete('/prompt/{prompt}', [PromptController::class, 'destroy'])->name('partner.prompts.destroy');
    Route::post('/prompt/{prompt}/image', [PromptController::class, 'uploadImage'])->name('partner.prompts.upload-image');
    Route::post('/prompt/{prompt}/cover', [PromptController::class, 'updateCover'])->name('partner.prompts.update-cover');
    Route::delete('/prompt/{prompt}/image/{image}', [PromptController::class, 'deleteImage'])->name('partner.prompts.delete-image');
    Route::get('/nuevo-prompt', fn () => redirect()->route('partner.prompts.index'))->name('partner.prompts.create');
    Route::get('/mis-recursos', App\Livewire\Partner\Resources\Index::class)->name('partner.resources.index');
    Route::get('/recurso/{resource}/editar', Edit::class)->name('partner.resources.edit');
    // Route::view('/nuevo-recurso', 'partner.resources.edit')->name('partner.resources.create'); // REPLACED
    Route::get('/nuevo-recurso', fn () => redirect()->route('partner.resources.index'))->name('partner.resources.create');
    Route::get('/afiliados', App\Livewire\Partner\Affiliates\Index::class)->name('partner.affiliates.index');
    Route::view('/billetera', 'partner.finance.wallet')->name('partner.finance.wallet');
    Route::get('/pagos', [WithdrawalController::class, 'index'])->name('partner.finance.payouts');
    Route::get('/analiticas', App\Livewire\Partner\Analytics\Index::class)->name('partner.analytics.index');
    // Blog
    Route::get('/mis-blogs', App\Livewire\Partner\Blog\Index::class)->name('partner.blog.index');
    Route::get('/blogs/{post}/editar', BlogEdit::class)->name('partner.blog.edit');

    // Services
    Route::get('/mis-servicios', [ServiceController::class, 'index'])->name('partner.services.index');
    Route::post('/servicios', [ServiceController::class, 'store'])->name('partner.services.store');
    Route::get('/servicio/{service}/editar', [ServiceController::class, 'edit'])->name('partner.services.edit');
    Route::get('/servicio/{service}/slug-check', [ServiceController::class, 'checkSlug'])->name('partner.services.check-slug');
    Route::put('/servicio/{service}', [ServiceController::class, 'update'])->name('partner.services.update');
    Route::delete('/servicio/{service}', [ServiceController::class, 'destroy'])->name('partner.services.destroy');
    Route::post('/servicio/{service}/image', [ServiceController::class, 'uploadImage'])->name('partner.services.upload-image');
    Route::delete('/servicio/{service}/image/{image}', [ServiceController::class, 'deleteImage'])->name('partner.services.delete-image');
    Route::post('/servicio/{service}/promo-video/create', [ServiceController::class, 'createPromoVideo'])->name('partner.services.create-promo-video');
    Route::get('/nuevo-servicio', fn () => redirect()->route('partner.services.index'))->name('partner.services.create');
    Route::get('/perfil', [ProfileController::class, 'show'])->name('partner.profile.show');
    Route::post('/perfil', [ProfileController::class, 'update'])->name('partner.profile.update');
    Route::post('/perfil/verificacion', [ProfileController::class, 'verify'])->name('partner.profile.verify');

    // Community & Communication
    Route::get('/clientes', App\Livewire\Partner\Clients\Index::class)->name('partner.clients.index');
    Route::view('/mensajes', 'partner.messages.index')->name('partner.messages.index');
    Route::view('/comentarios', 'partner.comments.index')->name('partner.comments.index');
    Route::view('/resenas', 'partner.reviews.index')->name('partner.reviews.index');

    // Settings
    Route::view('/configuracion-pago', 'partner.settings.payment')->name('partner.settings.payment');
});

// Admin Panel Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified', 'admin.access'])->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    // Users (Livewire)
    Route::get('/usuarios', App\Livewire\Admin\Users\Index::class)->name('users.index');
    Route::get('/usuarios/{id}', [UserController::class, 'show'])->name('users.show'); // JSON endpoint kept for compatibility
    Route::get('/usuarios/{id}/impersonate', [UserController::class, 'impersonate'])->name('users.impersonate');

    // Affiliates
    // Affiliates (Socios)
    Route::get('/afiliados', [AffiliateController::class, 'index'])->name('affiliates.index');
    Route::put('/afiliados/nivel/{id}', [AffiliateController::class, 'updateLevel'])->name('affiliates.update_level');
    Route::post('/afiliados/aprobar/{id}', [AffiliateController::class, 'approveRequest'])->name('affiliates.approve');
    Route::post('/afiliados/rechazar/{id}', [AffiliateController::class, 'rejectRequest'])->name('affiliates.reject');

    // Achievements (Livewire)
    Route::get('/logros', App\Livewire\Admin\Achievements\Index::class)->name('achievements.index');
    Route::get('/logros/{id}', [AchievementController::class, 'show'])->name('achievements.show'); // JSON endpoint
    Route::post('/logros', [AchievementController::class, 'store'])->name('achievements.store');
    Route::put('/logros/{id}', [AchievementController::class, 'update'])->name('achievements.update');
    Route::delete('/logros/{id}', [AchievementController::class, 'destroy'])->name('achievements.destroy');
    Route::post('/logros/assign', [AchievementController::class, 'assignToUser'])->name('achievements.assign');
    Route::get('/logros-usuarios', [AchievementController::class, 'searchUsers'])->name('achievements.search-users');

    // Prompts Routes
    Route::get('/prompts', [App\Http\Controllers\Admin\PromptController::class, 'index'])->name('prompts.index');
    Route::get('/prompts/{id}', [App\Http\Controllers\Admin\PromptController::class, 'show'])->name('prompts.show');
    Route::put('/prompts/{id}', [App\Http\Controllers\Admin\PromptController::class, 'update'])->name('prompts.update');
    Route::post('/prompts/{id}/status', [App\Http\Controllers\Admin\PromptController::class, 'updatePromptStatus'])->name('prompts.updateStatus');
    Route::post('/prompts/{id}/approve', [App\Http\Controllers\Admin\PromptController::class, 'approve'])->name('prompts.approve');
    Route::post('/prompts/{id}/reject', [App\Http\Controllers\Admin\PromptController::class, 'reject'])->name('prompts.reject');
    Route::delete('/prompts/{id}', [App\Http\Controllers\Admin\PromptController::class, 'destroyPrompt'])->name('prompts.destroy');

    Route::post('/prompts/models', [App\Http\Controllers\Admin\PromptController::class, 'storeModel'])->name('prompts.models.store');
    Route::put('/prompts/models/{id}', [App\Http\Controllers\Admin\PromptController::class, 'updateModel'])->name('prompts.models.update');
    Route::delete('/prompts/models/{id}', [App\Http\Controllers\Admin\PromptController::class, 'destroyModel'])->name('prompts.models.destroy');

    Route::post('/prompts/categories', [App\Http\Controllers\Admin\PromptController::class, 'storeCategory'])->name('prompts.categories.store');
    Route::put('/prompts/categories/{id}', [App\Http\Controllers\Admin\PromptController::class, 'updateCategory'])->name('prompts.categories.update');
    Route::delete('/prompts/categories/{id}', [App\Http\Controllers\Admin\PromptController::class, 'destroyCategory'])->name('prompts.categories.destroy');

    // Courses Routes
    Route::get('/cursos', App\Livewire\Admin\Courses\Index::class)->name('courses.index');

    // Finance Routes
    Route::get('/finanzas-transacciones', Transactions::class)->name('finance.transactions');
    Route::get('/finanzas-transacciones/{id}', [TransactionController::class, 'show'])->name('finance.transactions.show');
    Route::post('/finanzas-transacciones/{id}/refund', [TransactionController::class, 'refund'])->name('finance.transactions.refund');
    Route::get('/finanzas-pagos', [PayoutController::class, 'index'])->name('finance.payouts');
    Route::post('/finanzas-pagos/{id}/process', [PayoutController::class, 'process'])->name('finance.payouts.process');
    Route::post('/finanzas-pagos/{id}/reject', [PayoutController::class, 'reject'])->name('finance.payouts.reject');

    // Blog Management
    Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
    Route::post('/blog/posts/{id}/status', [BlogController::class, 'updateBlogStatus'])->name('blog.posts.updateStatus');
    Route::delete('/blog/posts/{id}', [BlogController::class, 'destroyBlogPost'])->name('blog.posts.destroy');
    Route::post('/blog/categories', [BlogController::class, 'storeCategory'])->name('blog.categories.store');
    Route::put('/blog/categories/{id}', [BlogController::class, 'updateCategory'])->name('blog.categories.update');
    Route::delete('/blog/categories/{id}', [BlogController::class, 'destroyCategory'])->name('blog.categories.destroy');

    // Comments & Reviews Management
    Route::get('/comentarios', [CommentController::class, 'index'])->name('comments.index');
    Route::patch('/comentarios/{comment}/estado', [CommentController::class, 'updateStatus'])->name('comments.status.update');
    Route::post('/comentarios/{comment}/respuesta', [CommentController::class, 'reply'])->name('comments.reply');
    Route::delete('/comentarios/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::put('/comentarios/configuracion', [CommentController::class, 'updateSettings'])->name('comments.settings.update');

    // Services Management
    Route::get('/servicios', [App\Http\Controllers\Admin\ServiceController::class, 'index'])->name('services.index');
    Route::put('/servicios/{id}', [App\Http\Controllers\Admin\ServiceController::class, 'update'])->name('services.update');
    Route::post('/servicios/categories', [App\Http\Controllers\Admin\ServiceController::class, 'storeCategory'])->name('services.categories.store');
    Route::put('/servicios/categories/{id}', [App\Http\Controllers\Admin\ServiceController::class, 'updateCategory'])->name('services.categories.update');
    Route::delete('/servicios/categories/{id}', [App\Http\Controllers\Admin\ServiceController::class, 'destroyCategory'])->name('services.categories.destroy');
    Route::post('/servicios/categories/{id}/toggle-status', [App\Http\Controllers\Admin\ServiceController::class, 'toggleCategoryStatus'])->name('services.categories.toggle-status');
    Route::post('/servicios/{id}/status', [App\Http\Controllers\Admin\ServiceController::class, 'updateStatus'])->name('services.updateStatus');
    Route::delete('/servicios/{id}', [App\Http\Controllers\Admin\ServiceController::class, 'destroy'])->name('services.destroy');

    // Resources Management
    Route::get('/recursos', [ResourceController::class, 'index'])->name('resources.index');
    Route::get('/recursos/{id}', [ResourceController::class, 'show'])->name('resources.show');
    Route::put('/recursos/{id}', [ResourceController::class, 'update'])->name('resources.update');
    Route::post('/recursos/{id}/status', [ResourceController::class, 'updateStatus'])->name('resources.updateStatus');
    Route::delete('/recursos/{id}', [ResourceController::class, 'destroy'])->name('resources.destroy');

    Route::post('/recursos/types', [ResourceController::class, 'storeType'])->name('resources.types.store');
    Route::put('/recursos/types/{id}', [ResourceController::class, 'updateType'])->name('resources.types.update');
    Route::delete('/recursos/types/{id}', [ResourceController::class, 'destroyType'])->name('resources.types.destroy');
    Route::post('/recursos/types/{id}/toggle-status', [ResourceController::class, 'toggleTypeStatus'])->name('resources.types.toggleStatus');

    Route::post('/recursos/categories', [ResourceController::class, 'storeCategory'])->name('resources.categories.store');
    Route::put('/recursos/categories/{id}', [ResourceController::class, 'updateCategory'])->name('resources.categories.update');
    Route::delete('/recursos/categories/{id}', [ResourceController::class, 'destroyCategory'])->name('resources.categories.destroy');
    Route::post('/recursos/categories/{id}/toggle-status', [ResourceController::class, 'toggleCategoryStatus'])->name('resources.categories.toggleStatus');

    Route::post('/recursos/usages', [ResourceController::class, 'storeUsage'])->name('resources.usages.store');
    Route::put('/recursos/usages/{id}', [ResourceController::class, 'updateUsage'])->name('resources.usages.update');
    Route::delete('/recursos/usages/{id}', [ResourceController::class, 'destroyUsage'])->name('resources.usages.destroy');

    Route::post('/recursos/licenses', [ResourceController::class, 'storeLicense'])->name('resources.licenses.store');
    Route::put('/recursos/licenses/{id}', [ResourceController::class, 'updateLicense'])->name('resources.licenses.update');
    Route::delete('/recursos/licenses/{id}', [ResourceController::class, 'destroyLicense'])->name('resources.licenses.destroy');

    // Resource Specs (AJAX)
    Route::get('/recursos/types/{id}/specs', [ResourceController::class, 'getSpecs'])->name('resources.specs.index');
    Route::post('/recursos/specs', [ResourceController::class, 'storeSpec'])->name('resources.specs.store');
    Route::put('/recursos/specs/{id}', [ResourceController::class, 'updateSpec'])->name('resources.specs.update');
    Route::post('/recursos/specs/reorder', [ResourceController::class, 'reorderSpecs'])->name('resources.specs.reorder');
    Route::delete('/recursos/specs/{id}', [ResourceController::class, 'destroySpec'])->name('resources.specs.destroy');

    // Roles & Permissions Management
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::get('/roles/{role}', [RoleController::class, 'show'])->name('roles.show');
    Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
    Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');

    // Notifications
    Route::get('/notificaciones', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notificaciones/latest', [NotificationController::class, 'getLatest'])->name('notifications.latest');
    Route::get('/notificaciones/count', [NotificationController::class, 'unreadCount'])->name('notifications.count');
    Route::post('/notificaciones/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notificaciones/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    Route::get('/planes', ManagePlans::class)->name('plans.index');
    Route::get('/anuncios', ManageHomeAds::class)->name('home-ads.index');
    Route::get('/extras/apariencia', App\Livewire\Admin\Appearance\Index::class)->name('extras.appearance');
    Route::get('/configuracion', function () {
        abort_if(! auth()->user()->hasRole('super-admin'), 404);

        return view('admin.settings.index');
    })->name('settings.index');
    Route::get('/perfil', [App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/perfil', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/politicas', [LegalController::class, 'edit'])->name('legal.index');
    Route::post('/politicas', [LegalController::class, 'update'])->name('legal.update');

    // Upload settings files (logo, favicon, etc.)
    Route::post('/upload-settings-file', [UploadSettingsFileController::class, 'upload'])->name('upload.settings.file');

    // Test Bunny Stream
    Route::get('/test-stream', [TestStreamController::class, 'index'])->name('test.stream.index');
    Route::post('/test-stream-upload', [TestStreamController::class, 'upload'])->name('test.stream.upload');
    Route::post('/test-stream/create', [TestStreamController::class, 'create'])->name('test.stream.create');
});
