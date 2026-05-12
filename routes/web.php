<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\{
    HomeController,
    AirlineController,
    AirportController,
    CustomerController,
    PlaneController,
    FlightController,
    ProfileController,
    TicketController,
    PaymentController,
    PricingController,
    RefundController
};

use App\Http\Controllers\SandboxController;
use App\Http\Controllers\SidebarControler;
use App\Http\Controllers\Admin\Api\SeatController;

Auth::routes();

Route::group(["prefix" => 'dashboard'], function () {
    Route::group(['middleware' => 'auth'], function () {
        /* ================== USER ROUTES ================== */

        //profile
        Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');
        Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profile/update-password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');


        //tickets
        Route::get('tickets/show-flights', [TicketController::class, 'showFlights'])->name('tickets.flights');
        Route::get('tickets/user-tickets', [TicketController::class, 'userTickets'])->name('tickets.userTickets');
        Route::post('tickets/book', [TicketController::class, 'book'])->name('tickets.book');
        Route::post('tickets/cancel-flight', [TicketController::class, 'cancel'])->name('tickets.cancel');
        Route::post('tickets/refund-preview', [TicketController::class, 'getRefundPreview'])->name('tickets.refundPreview');
            // customer support
            Route::get('support', [\App\Http\Controllers\SupportController::class, 'create'])->name('support.create');
            Route::post('support', [\App\Http\Controllers\SupportController::class, 'store'])->name('support.store');
        Route::get('tickets/download/{ticket}', [TicketController::class, 'downloadTicket'])->name('tickets.download');

        // Payment Routes
        Route::get('payment/select-method', [PaymentController::class, 'showPaymentMethods'])->name('payment.select');
        Route::post('payment/khalti/initiate', [PaymentController::class, 'initiateKhalti'])->name('payment.khalti.initiate');
        Route::get('payment/khalti/callback', [PaymentController::class, 'khaltiCallback'])->name('payment.khalti.callback');
        Route::post('payment/esewa/initiate', [PaymentController::class, 'initiateEsewa'])->name('payment.esewa.initiate');
        Route::get('payment/esewa/success', [PaymentController::class, 'esewaSuccess'])->name('payment.esewa.success');
        Route::get('payment/esewa/failure', [PaymentController::class, 'esewaFailure'])->name('payment.esewa.failure');
        Route::get('payment/success', [PaymentController::class, 'success'])->name('payment.success');
        Route::get('payment/failure', [PaymentController::class, 'failure'])->name('payment.failure');
        Route::get('payment/cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');

        // User Dashboard (root for logged-in users) - redirect admins to admin dashboard
        Route::get('/', function () {
            if (Auth::check() && Auth::user()->is_admin) {
                return redirect()->route('admin.root');
            }
            return app(HomeController::class)->userDashboard();
        })->name('root');

        /* ================== ADMIN ROUTES ================== */
        Route::group(['middleware' => 'admin'], function () {
            Route::get('admin', [HomeController::class, 'root'])->name('admin.root');

            //get count of tickets
            Route::get('/ticket-status-count', [SidebarControler::class, 'ticketStatusCount'])->name('ticketStatusCount');

            //airlines
            Route::resource("airlines", AirlineController::class);

            //planes
            Route::resource("planes", PlaneController::class)->except('show');

            //airports
            Route::resource("airports", AirportController::class)->except('show');

            // Quick API for creating cities on the fly from the airport form
            Route::post('cities/ajax', [\App\Http\Controllers\Admin\Api\CityController::class, 'store'])->name('citys.ajaxStore');

            //flights
            Route::get("flights/get-planes-by-airline", [FlightController::class, 'getPlanesByAirline'])->name('flights.getPlanesByAirline');
            Route::resource("flights", FlightController::class)->except('show');

            //tickets
            Route::get('tickets', [TicketController::class, 'index'])->name('tickets.index');
            Route::post('tickets/change-status/{ticket}', [TicketController::class, 'changeStatus'])->name('tickets.changeStatus');

            //customers
            Route::get("customers", [CustomerController::class, "index"])->name('customers.index');
            Route::get("customers/{user}", [CustomerController::class, "show"])->name('customers.show');
                // support tickets
                Route::get('admin/support', [\App\Http\Controllers\Admin\SupportController::class, 'index'])->name('admin.supports.index');
                Route::get('admin/support/{support}', [\App\Http\Controllers\Admin\SupportController::class, 'show'])->name('admin.supports.show');
                Route::post('admin/support/{support}/toggle', [\App\Http\Controllers\Admin\SupportController::class, 'toggleStatus'])->name('admin.supports.toggle');

            // ================== DYNAMIC PRICING ROUTES ==================
            Route::prefix('pricing')->name('admin.pricing.')->group(function () {
                Route::get('/', [PricingController::class, 'index'])->name('index');
                
                // Pricing Rules
                Route::get('/rules', [PricingController::class, 'rules'])->name('rules');
                Route::post('/rules', [PricingController::class, 'storeRule'])->name('rules.store');
                Route::put('/rules/{rule}', [PricingController::class, 'updateRule'])->name('rules.update');
                Route::delete('/rules/{rule}', [PricingController::class, 'destroyRule'])->name('rules.destroy');
                Route::post('/rules/{rule}/toggle', [PricingController::class, 'toggleRule'])->name('rules.toggle');
                
                // Seasonal Pricing
                Route::get('/seasonal', [PricingController::class, 'seasonal'])->name('seasonal');
                Route::post('/seasonal', [PricingController::class, 'storeSeasonal'])->name('seasonal.store');
                Route::put('/seasonal/{seasonal}', [PricingController::class, 'updateSeasonal'])->name('seasonal.update');
                Route::delete('/seasonal/{seasonal}', [PricingController::class, 'destroySeasonal'])->name('seasonal.destroy');
                
                // Global Settings
                Route::get('/settings', [PricingController::class, 'settings'])->name('settings');
                Route::post('/settings', [PricingController::class, 'updateSettings'])->name('settings.update');
                
                // Flight-specific pricing
                Route::get('/flight/{flight?}', [PricingController::class, 'flightPricing'])->name('flight');
                Route::post('/flight/{flight}', [PricingController::class, 'updateFlightPricing'])->name('flight.update');
                Route::delete('/flight/{flight}', [PricingController::class, 'resetFlightPricing'])->name('flight.reset');
                
                // Simulation & Testing
                Route::get('/simulate', [PricingController::class, 'simulate'])->name('simulate');
                Route::post('/simulate', [PricingController::class, 'simulateApi'])->name('api.simulate');
                Route::post('/recalculate', [PricingController::class, 'recalculateAll'])->name('recalculate');
                
                // API endpoints
                Route::get('/api/price/{flight}', [PricingController::class, 'getPrice'])->name('api.price');
                Route::get('/api/breakdown/{flight}', [PricingController::class, 'getBreakdown'])->name('api.breakdown');
            });

            // ================== REFUND MANAGEMENT ROUTES ==================
            Route::prefix('refunds')->name('admin.refunds.')->group(function () {
                Route::get('/', [RefundController::class, 'index'])->name('index');
                
                // Refund Policies
                Route::get('/policies', [RefundController::class, 'policies'])->name('policies');
                Route::post('/policies', [RefundController::class, 'storePolicy'])->name('policies.store');
                Route::put('/policies/{policy}', [RefundController::class, 'updatePolicy'])->name('policies.update');
                Route::delete('/policies/{policy}', [RefundController::class, 'destroyPolicy'])->name('policies.destroy');
                
                // Refund List
                Route::get('/list', [RefundController::class, 'refunds'])->name('list');
                Route::get('/show/{refund}', [RefundController::class, 'showRefund'])->name('show');
                Route::post('/process/{refund}', [RefundController::class, 'processRefund'])->name('process');
                Route::post('/fail/{refund}', [RefundController::class, 'failRefund'])->name('fail');
            });
        });
    });
});

// Root route - redirect authenticated users to dashboard
Route::get('/', function () {
    if (Auth::check()) {
        // If user is authenticated, redirect to dashboard
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.root');
        }
        return redirect()->route('root');
    }
    // If not authenticated, show landing page
    return view('index');
})->name('home');

//Language Translation
Route::get('/index/{locale}', [HomeController::class, 'lang']);

// Public seat map route (used by the seat-selection JS). Placed in web routes
// to avoid API middleware (Sanctum) issues on local setups.
Route::get('/flights/{flight}/seats', [SeatController::class, 'getSeats'])->name('flights.seats');

Route::post('/store-temp-file', [HomeController::class, 'storeTempFile'])->name('storeTempFile');
Route::post('/delete-temp-file', [HomeController::class, 'deleteTempFile'])->name('deleteTempFile');

Route::get('/get-random-customer', [SandboxController::class, 'randomCustomer'])->name('randomCustomer');

//render files inside views/template folder
Route::get('{any}', [HomeController::class, 'index'])->name('index');
