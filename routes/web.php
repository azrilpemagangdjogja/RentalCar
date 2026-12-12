<?php

use App\Http\Controllers\AppIdentityController;
use App\Http\Controllers\AppPaymentController;
use App\Http\Controllers\ApprovalJoinVehicleController;
use App\Http\Controllers\ApprovalVehicleDocument;
use App\Http\Controllers\BreadcrumbController;
use App\Http\Controllers\GetMitraIdentityPhotoController;
use App\Http\Controllers\GetVehicleDocumentPhotoController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\LayoutsController;
use App\Http\Controllers\MitraIdentityController;
use App\Http\Controllers\UserHistoryController;
use App\Http\Controllers\XenditController;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\AuthController;
use App\Models\LandingHero;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\VehiclesController;
use App\Http\Controllers\VehicleTypeController;
use App\Http\Controllers\PickupLocationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegionFilterController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AdminLandingHeroController;
use App\Http\Controllers\AdminLandingAboutController;
use App\Http\Controllers\AdminLandingHowtoController;
use App\Http\Controllers\RentalTimeController;
use App\Http\Controllers\JoinPickupLocationController;
use App\Http\Controllers\ApprovalMitraIdentityController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\VehicleTransmissionController;
use App\Http\Controllers\ApprovalVehicleController;
use App\Http\Controllers\VehicleAdminController;
use App\Http\Controllers\MyCartController;


//Landing Page

Route::get('/', [LandingPageController::class, 'index'])->name('landing.page');



// Authorize utk Login & Logout ataupun Registrasi dan yang bisa diakses semua entitas
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/authorized', [AuthController::class, 'authorized'])->name('authorized');
Route::post('/registration', [AuthController::class, 'registration'])->name('registration');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::resource('user-history', UserHistoryController::class);
Route::get('/message/{id}/create', [MessageController::class, 'create'])->name('message.create');
Route::post('/message/{id}/new', [MessageController::class, 'new'])->name('message.new');
Route::post('/message/{id}/send', [MessageController::class, 'send'])->name('message.send');
Route::resource('message', MessageController::class);
Route::resource('profile', ProfileController::class);
Route::get('/vehicle/{id}/show', [VehicleController::class, 'show'])->name('vehicle.show');




// Fitur Khusus User
Route::middleware(['auth', 'role:User'])->group(function () {
    Route::get('first-vehicle-create', [VehiclesController::class, 'create'])->name('first.vehicle.create');
    Route::get('/customer-dashboard', [LayoutsController::class, 'indexcustomer'])->name('customer.dashboard');
    Route::resource('vehicles', VehiclesController::class);

    Route::get('/transaction', [TransactionController::class, 'index'])->name('transaction.index');
    Route::get('/transaction/{vehicle}/ordering', [TransactionController::class, 'ordering'])->name('transaction.ordering');
    Route::get('/transaction/{id}/user-ordering', [TransactionController::class, 'userOrdering'])->name('transaction.userOrdering');
    Route::post('/transaction/{vehicle}/order', [TransactionController::class, 'order'])->name('transaction.order');
    Route::get('/transaction/{id}/payment', [TransactionController::class, 'detailPayment'])->name('transaction.detailPayment');
    Route::patch('/transaction/{id}/checkout', [TransactionController::class, 'checkout'])->name('transaction.checkout');

    Route::post('/xendit/payment', [XenditController::class, 'payment'])->name('xendit.payment');
    Route::post('/xendit/webhook', [XenditController::class, 'webhook'])->name('xendit.webhook');

    Route::get('/search', [SearchController::class, 'customer'])->name('search.customer');

    Route::get('my-cart', [MyCartController::class, 'index'])->name('my-cart.index');
    Route::post('my-cart/{vehicle}/add', [MyCartController::class, 'add'])->name('my-cart.add');
    Route::delete('my-cart/{id}/delete', [MyCartController::class, 'delete'])->name('my-cart.delete');

    // Cek Apakah dia sedang mengajukan mitra namun belum mengajukan kendaraan
    Route::middleware(['auth', 'has.approvement.mitra.hasnt.vehicle.approval'])->group(function () {
        Route::resource('mitra-identity', MitraIdentityController::class);
    });
});

// Fitur khusus User yg memiliki status_mitra = 'Verified' 
Route::middleware(['auth', 'mitra.verified'])->group(function () {
    Route::resource('vehicle', VehicleController::class);
    Route::middleware(['auth', 'mitra.vehicle.check'])->group(function () {
        Route::get('/mitra-dashboard', [LayoutsController::class, 'indexmitra'])->name('mitra.dashboard');
        Route::get('/join-pickup-location/{id}/veh', [JoinPickupLocationController::class, 'veh'])->name('join-pickup-location.veh');
        Route::get('/join-pickup-location/{pickupLocation}/vehun', [JoinPickupLocationController::class, 'vehun'])->name('join-pickup-location.vehun');
        Route::post('/join-pickup-location/{pickupLocation}/unveh/{vehicle}', [JoinPickupLocationController::class, 'unveh'])->name('join-pickup-location.unveh');
        Route::post('/join-pickup-location/{pickupLocation}/addveh/{vehicle}', [JoinPickupLocationController::class, 'addveh'])->name('join-pickup-location.addveh');
        Route::patch('/join-pickup-location/{pickupLocation}/cancelveh/{vehicle}', [JoinPickupLocationController::class, 'cancelveh'])->name('join-pickup-location.cancelveh');
        Route::resource('join-pickup-location', JoinPickupLocationController::class);

        Route::patch('/transaction/{id}/mitra-approval', [TransactionController::class, 'mitraApproval'])->name('transaction.mitraApproval');
        Route::get('/transaction/{id}/mitra-ordering', [TransactionController::class, 'mitraOrdering'])->name('transaction.mitraOrdering');
    });
});

// Fitur khusus staff
Route::middleware(['auth', 'role:Staff'])->group(function () {
    Route::get('/staff-dashboard', [LayoutsController::class, 'indexstaff'])->name('staff.dashboard');

    Route::get('/staff/transaction', [TransactionController::class, 'staffIndex'])->name('transaction.staff.index');
    Route::get('/transaction/{id}/staff-approving', [TransactionController::class, 'staffApproving'])->name('transaction.staffApproving');
    Route::patch('/transaction/{id}/staff-approval', [TransactionController::class, 'staffApproval'])->name('transaction.staffApproval');
    Route::patch('/transaction/{id}/not-coming/{user}', [TransactionController::class, 'notComing'])->name('transaction.notComing');
    Route::get('/transaction/{id}/staff-ordering', [TransactionController::class, 'staffOrdering'])->name('transaction.staffOrdering');
});

// Fitur Khusus Admin & Superadmin
Route::middleware(['auth', 'role:Admin,Superadmin'])->group(function () {
    Route::get('/admin-dashboard', [LayoutsController::class, 'index'])->name('admin.dashboard');
    Route::resource('user', UserController::class);
    Route::get('/app-identity/edit', [AppIdentityController::class, 'create'])->name('app-identity.edit');
    Route::put('/app-identity', [AppIdentityController::class, 'update'])->name('app-identity.update');
    Route::get('/mitra-identity-photo/{mitra}/{photo}', [GetMitraIdentityPhotoController::class, 'identity'])->name('mitra-identity-photo');
    Route::get('/approval-mitra-identity-photo/{mitra}/{photo}', [GetMitraIdentityPhotoController::class, 'approval'])->name('approval-mitra-identity-photo');
    Route::get('/vehicle-document-photo/{vehicle}/{photo}', [GetVehicleDocumentPhotoController::class, 'document'])->name('vehicle-document-photo');
    Route::get('/approval-vehicle-document-photo/{vehicle}/{photo}', [GetVehicleDocumentPhotoController::class, 'approval'])->name('approval-vehicle-document-photo');
    Route::resource('app-payment', AppPaymentController::class);
    Route::resource('app-identity', AppIdentityController::class);
    Route::resource('vehicle-type', VehicleTypeController::class);
    Route::resource('vehicle-transmission', VehicleTransmissionController::class);
    Route::resource('region-filter', RegionFilterController::class);
    Route::resource('rental-time', RentalTimeController::class);
    Route::resource('vehicle-admin', VehicleAdminController::class);
    Route::resource('breadcrumb', BreadcrumbController::class);

    Route::get('/admin/transaction', [TransactionController::class, 'adminIndex'])->name('transaction.admin.index');
    Route::patch('/transaction/{id}/admin-approval', [TransactionController::class, 'adminApproval'])->name('transaction.adminApproval');
    Route::get('/transaction/{id}/admin-ordering', [TransactionController::class, 'adminOrdering'])->name('transaction.adminOrdering');

    Route::resource('approval-mitra-identity', ApprovalMitraIdentityController::class);
    Route::patch('/approval-mitra-identity/{id}/approve', [ApprovalMitraIdentityController::class, 'approve'])->name('approval-mitra-identity.approve');
    Route::patch('/approval-mitra-identity/{id}/reject', [ApprovalMitraIdentityController::class, 'reject'])->name('approval-mitra-identity.reject');
    Route::get('/approval-mitra-identity/{id}/rejection', [ApprovalMitraIdentityController::class, 'rejection'])->name('approval-mitra-identity.rejection');

    Route::patch('/approval-vehicle/{id}/approve', [ApprovalVehicleController::class, 'approve'])->name('approval-vehicle.approve');
    Route::get('/approval-vehicle/{id}/rejection', [ApprovalVehicleController::class, 'rejection'])->name('approval-vehicle.rejection');
    Route::patch('/approval-vehicle/{id}/reject', [ApprovalVehicleController::class, 'reject'])->name('approval-vhhhhehicle.reject');
    Route::resource('approval-vehicle', ApprovalVehicleController::class);

    Route::patch('/approval-join-vehicle/{id}/approve', [ApprovalJoinVehicleController::class, 'approve'])->name('approval-join-vehicle.approve');
    Route::get('/approval-join-vehicle/{id}/rejection', [ApprovalJoinVehicleController::class, 'rejection'])->name('approval-join-vehicle.rejection');
    Route::patch('/approval-join-vehicle/{id}/reject', [ApprovalJoinVehicleController::class, 'reject'])->name('approval-join-vehicle.reject');
    Route::patch('/approval-join-vehicle/{id}/outing', [ApprovalJoinVehicleController::class, 'outing'])->name('approval-join-vehicle.outing');
    Route::resource('approval-join-vehicle', ApprovalJoinVehicleController::class);

    Route::patch('/pickup-location/{id}/status', [PickupLocationController::class, 'status'])->name('pickup-location.status');
    // Route::get('/pickup-location/{id}/veh', [PickupLocationController::class,'veh'])->name('pickup-location.veh');
    // Route::post('/pickup-location/{pickupLocation}/addveh/{vehicle}', [PickupLocationController::class,'addveh'])->name('pickup-location.addveh');
    // Route::patch('/pickup-location/{pickupLocation}/unveh/{vehicle}', [PickupLocationController::class,'unveh'])->name('pickup-location.unveh');
    Route::get('/pickup-location/{id}/manage', [PickupLocationController::class, 'manage'])->name('pickup-location.manage');
    Route::put('/pickup-location/{id}/addmanage', [PickupLocationController::class, 'addmanage'])->name('pickup-location.addmanage');
    Route::get('/pickup-location/{id}/profile', [PickupLocationController::class, 'profile'])->name('pickup-location.profile');
    Route::put('/pickup-location/{id}/addprofile', [PickupLocationController::class, 'addprofile'])->name('pickup-location.addprofile');
    Route::resource('pickup-location', PickupLocationController::class);

    // Landing Page
    // Hero Section
    Route::get('hero', [AdminLandingHeroController::class, 'hero'])->name('landing.hero');
    Route::get('hero-edit', [AdminLandingHeroController::class, 'heroedit'])->name('landing.hero.edit');
    Route::put('hero/{id}/update', [AdminLandingHeroController::class, 'heroupdate'])->name('landing.hero.update');
    Route::post('hero-create', [AdminLandingHeroController::class, 'herocreate'])->name('landing.hero.create');

    // About Section
    Route::get('about', [AdminLandingAboutController::class, 'about'])->name('landing.about');
    Route::get('about-edit', [AdminLandingAboutController::class, 'aboutedit'])->name('landing.about.edit');
    Route::put('about/{id}/update', [AdminLandingAboutController::class, 'aboutupdate'])->name('landing.about.update');
    Route::post('about-create', [AdminLandingAboutController::class, 'aboutcreate'])->name('landing.about.create');

    // How To
    Route::get('howto', [AdminLandingHowtoController::class, 'howto'])->name('landing.howto');
    Route::get('howto-edit', [AdminLandingHowtoController::class, 'howtoedit'])->name('landing.howto.edit');
    Route::put('howto/{id}/update', [AdminLandingHowtoController::class, 'howtoupdate'])->name('landing.howto.update');
    Route::post('howto-create', [AdminLandingHowtoController::class, 'howtocreate'])->name('landing.howto.create');
});