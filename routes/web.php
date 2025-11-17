<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\CoffinController;
use App\Http\Controllers\Admin\AmbulanceController;
use App\Http\Controllers\Admin\FuneralController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\ConsultationController;
use App\Http\Controllers\PageController;
use App\Models\Testimonial;
use App\Http\Controllers\PublicTestimonialController;
use App\Http\Controllers\Admin\TestimonialInviteController;
use App\Http\Controllers\Admin\CredentialController;

// Route untuk Homepage (URL: lamtama-app.test/)
Route::get('/', function () {
    try {
        $homeTestimonials = Testimonial::query()
            ->where('status', 'approved')
            ->latest()
            ->take(12)
            ->get(['customer_name', 'message', 'rating']);
    } catch (\Exception $e) {
        // Database is down, show empty testimonials
        $homeTestimonials = collect();
    }

    return view('home', compact('homeTestimonials'));
});

// Quick access to setup guide during setup
Route::get('/setup', function () {
    return view('admin.credentials.setup');
})->name('setup');

// Route untuk Login Page (URL: lamtama-app.test/login)
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Route untuk About Us Page (URL: lamtama-app.test/about)
Route::get('/about', function () {
    return view('about.index');
});

// Catalog (dynamic from DB)
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\OrderController as PublicOrderController;

Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalog/package/{package}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/catalog/coffin/{coffin}', [CatalogController::class, 'showCoffin'])->name('catalog.coffin.show');
// Serve the official PDF catalog stored at project root
Route::get('/catalog.pdf', function () {
    $pdf = base_path('KATALOG LAMTAMA.pdf');
    if (!file_exists($pdf)) {
        abort(404);
    }
    return response()->file($pdf, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="KATALOG-LAMTAMA.pdf"'
    ]);
})->name('catalog.pdf');

// Public ordering routes
Route::get('/order/create/{package}', [PublicOrderController::class, 'create'])->name('public.orders.create');
Route::post('/orders/submit', [PublicOrderController::class, 'store'])->name('public.orders.store');
Route::get('/orders/thankyou/{order}', [PublicOrderController::class, 'thankyou'])->name('public.orders.thankyou');

// Frontend-only purchase page (no backend submission)
Route::get('/purchase/{package}', function (\App\Models\Package $package) {
    return view('orders.purchase_frontend', compact('package'));
})->name('orders.purchase.frontend');

// Public Contact Form
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'storeContact'])->name('contact.store');

// Public Consultation Form
Route::get('/consultation', [PageController::class, 'consultation'])->name('consultation');
Route::post('/consultation', [PageController::class, 'storeConsultation'])->name('consultation.store');
Route::get('/consultation/submitted', [PageController::class, 'consultationSubmitted'])->name('consultation.submitted');

// Public Testimonials
Route::get('/testimonials', [PublicTestimonialController::class, 'index'])->name('testimonials');
// Token-based testimonial invite (public, no auth)
Route::get('/testimonial/{token}', [PublicTestimonialController::class, 'showInvite'])->name('testimonial.invite.show');
Route::post('/testimonial/{token}', [PublicTestimonialController::class, 'submitInvite'])->name('testimonial.invite.submit');

// Customer Service Packages Routes (Layanan)
use App\Http\Controllers\Customer\PackageController as CustomerPackageController;
use App\Http\Controllers\Customer\ServiceRequestController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;

Route::get('/layanan', [CustomerPackageController::class, 'index'])->name('packages.index');
Route::get('/layanan/{package:slug}', [CustomerPackageController::class, 'show'])->name('packages.show');

// Service Request Wizard (Ajukan Layanan) - Protected by auth
Route::middleware('auth')->prefix('ajukan')->name('order.')->group(function () {
    Route::get('/{package:slug}', [ServiceRequestController::class, 'start'])->name('start');
    Route::post('/step1', [ServiceRequestController::class, 'storeStep1'])->name('step1');
    Route::get('/step2', [ServiceRequestController::class, 'uploadDocuments'])->name('step2');
    Route::post('/step2', [ServiceRequestController::class, 'storeStep2'])->name('step2.store');
    Route::get('/step3', [ServiceRequestController::class, 'schedule'])->name('step3');
    Route::post('/step3', [ServiceRequestController::class, 'storeStep3'])->name('step3.store');
    Route::get('/review', [ServiceRequestController::class, 'review'])->name('review');
    Route::post('/confirm', [ServiceRequestController::class, 'confirm'])->name('confirm');
});

// Customer Orders (Pesanan Saya) - Protected by auth
Route::middleware('auth')->prefix('pesanan')->name('orders.')->group(function () {
    Route::get('/', [CustomerOrderController::class, 'index'])->name('index');
    Route::get('/{order}', [CustomerOrderController::class, 'show'])->name('show');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Dashboard page
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/export/sales', [DashboardController::class, 'export'])->name('dashboard.export');
    
    // Credentials Management
    Route::get('credentials/setup', [CredentialController::class, 'setup'])->name('credentials.setup');
    Route::resource('credentials', CredentialController::class);
    
    // Resource Controllers
    Route::resources([
        'customers' => CustomerController::class,
        'orders' => OrderController::class,
        'packages' => PackageController::class,
        'coffins' => CoffinController::class,
        'ambulances' => AmbulanceController::class,
        'funerals' => FuneralController::class,
        'teams' => TeamController::class,
        'vehicles' => VehicleController::class,
        'faqs' => FaqController::class,
    ]);

    // Controllers with limited actions
    Route::resource('contacts', ContactController::class)->only([
        'index', 'show', 'update', 'destroy'
    ]);

    // Testimonial Invites (must be defined BEFORE testimonials resource to avoid route conflicts)
    Route::get('testimonials/invites', [TestimonialInviteController::class, 'index'])->name('testimonial-invites.index');
    Route::get('testimonials/invites/create', [TestimonialInviteController::class, 'create'])->name('testimonial-invites.create');
    Route::post('testimonials/invites', [TestimonialInviteController::class, 'store'])->name('testimonial-invites.store');
    Route::delete('testimonials/invites/{invite}', [TestimonialInviteController::class, 'destroy'])->name('testimonial-invites.destroy');
    
    Route::resource('testimonials', TestimonialController::class)->only([
        'index', 'show', 'update', 'destroy'
    ]);
    
    Route::resource('consultations', ConsultationController::class)->only([
        'index', 'show', 'update', 'destroy'
    ]);

    // Order status update route
    Route::post('orders/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::post('orders/verify', [OrderController::class, 'verify'])->name('orders.verify');
});
