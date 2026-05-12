<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use App\Models\FlightPricing;
use App\Models\PricingRule;
use App\Models\PricingSetting;
use App\Models\SeasonalPricing;
use App\Services\Pricing\DynamicPricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PricingController extends Controller
{
    protected DynamicPricingService $pricingService;

    public function __construct(DynamicPricingService $pricingService)
    {
        $this->pricingService = $pricingService;
    }

    /**
     * Display pricing dashboard
     */
    public function index()
    {
        $settings = PricingSetting::all()->pluck('value', 'key');
        $rulesCount = PricingRule::count();
        $activeRulesCount = PricingRule::active()->count();
        $seasonalCount = SeasonalPricing::count();
        
        // Get sample pricing for a random flight
        $sampleFlight = Flight::where('departure', '>', now())->first();
        $samplePricing = $sampleFlight ? $this->pricingService->getPricingBreakdown($sampleFlight) : null;

        return view('admin.pricing.index', compact(
            'settings',
            'rulesCount',
            'activeRulesCount',
            'seasonalCount',
            'sampleFlight',
            'samplePricing'
        ));
    }

    /**
     * Display pricing rules
     */
    public function rules()
    {
        $rules = PricingRule::orderBy('type')->orderBy('priority', 'desc')->get();
        $types = PricingRule::getTypes();
        
        return view('admin.pricing.rules', compact('rules', 'types'));
    }

    /**
     * Store a new pricing rule
     */
    public function storeRule(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:occupancy,time_to_departure,day_of_week,time_of_day,surge',
            'multiplier' => 'required|numeric|min:0.1|max:5',
            'priority' => 'required|integer|min:0|max:1000',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
            'conditions' => 'nullable|array',
        ]);

        $validated['is_active'] = $request->has('is_active');

        PricingRule::create($validated);
        Cache::flush();

        return redirect()->route('admin.pricing.rules')
            ->with('success', 'Pricing rule created successfully.');
    }

    /**
     * Update a pricing rule
     */
    public function updateRule(Request $request, PricingRule $rule)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:occupancy,time_to_departure,day_of_week,time_of_day,surge',
            'multiplier' => 'required|numeric|min:0.1|max:5',
            'priority' => 'required|integer|min:0|max:1000',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
            'conditions' => 'nullable|array',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $rule->update($validated);
        Cache::flush();

        return redirect()->route('admin.pricing.rules')
            ->with('success', 'Pricing rule updated successfully.');
    }

    /**
     * Delete a pricing rule
     */
    public function destroyRule(PricingRule $rule)
    {
        $rule->delete();
        Cache::flush();

        return redirect()->route('admin.pricing.rules')
            ->with('success', 'Pricing rule deleted successfully.');
    }

    /**
     * Toggle rule active status
     */
    public function toggleRule(PricingRule $rule)
    {
        $rule->update(['is_active' => !$rule->is_active]);
        Cache::flush();

        return response()->json([
            'success' => true,
            'is_active' => $rule->is_active,
            'message' => $rule->is_active ? 'Rule activated' : 'Rule deactivated',
        ]);
    }

    /**
     * Display seasonal pricing
     */
    public function seasonal()
    {
        $seasons = SeasonalPricing::orderBy('start_date')->get();
        
        return view('admin.pricing.seasonal', compact('seasons'));
    }

    /**
     * Store a new seasonal pricing
     */
    public function storeSeasonal(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'multiplier' => 'required|numeric|min:0.1|max:5',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        SeasonalPricing::create($validated);
        Cache::flush();

        return redirect()->route('admin.pricing.seasonal')
            ->with('success', 'Seasonal pricing created successfully.');
    }

    /**
     * Update seasonal pricing
     */
    public function updateSeasonal(Request $request, SeasonalPricing $seasonal)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'multiplier' => 'required|numeric|min:0.1|max:5',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $seasonal->update($validated);
        Cache::flush();

        return redirect()->route('admin.pricing.seasonal')
            ->with('success', 'Seasonal pricing updated successfully.');
    }

    /**
     * Delete seasonal pricing
     */
    public function destroySeasonal(SeasonalPricing $seasonal)
    {
        $seasonal->delete();
        Cache::flush();

        return redirect()->route('admin.pricing.seasonal')
            ->with('success', 'Seasonal pricing deleted successfully.');
    }

    /**
     * Display global settings
     */
    public function settings()
    {
        $settings = PricingSetting::all();
        
        return view('admin.pricing.settings', compact('settings'));
    }

    /**
     * Update global settings
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'dynamic_pricing_enabled' => 'boolean',
            'surge_threshold' => 'required|integer|min:1|max:100',
            'surge_multiplier' => 'required|numeric|min:1|max:3',
            'min_economy_price' => 'required|numeric|min:0',
            'max_economy_price' => 'required|numeric|min:0',
            'min_business_price' => 'required|numeric|min:0',
            'max_business_price' => 'required|numeric|min:0',
            'business_class_multiplier' => 'required|numeric|min:1|max:5',
        ]);

        PricingSetting::setValue('dynamic_pricing_enabled', $request->has('dynamic_pricing_enabled') ? 'true' : 'false', 'boolean');
        PricingSetting::setValue('surge_threshold', $validated['surge_threshold'], 'integer');
        PricingSetting::setValue('surge_multiplier', $validated['surge_multiplier'], 'number');
        PricingSetting::setValue('min_economy_price', $validated['min_economy_price'], 'number');
        PricingSetting::setValue('max_economy_price', $validated['max_economy_price'], 'number');
        PricingSetting::setValue('min_business_price', $validated['min_business_price'], 'number');
        PricingSetting::setValue('max_business_price', $validated['max_business_price'], 'number');
        PricingSetting::setValue('business_class_multiplier', $validated['business_class_multiplier'], 'number');

        Cache::flush();

        return redirect()->route('admin.pricing.settings')
            ->with('success', 'Pricing settings updated successfully.');
    }

    /**
     * Flight-specific pricing management
     */
    public function flightPricing(Request $request, ?Flight $flight = null)
    {
        $flights = Flight::where('departure', '>', now())
            ->orderBy('departure')
            ->get();
        
        $selectedFlight = $flight ?? ($request->has('id') ? Flight::find($request->id) : null);
        $flightPricing = null;
        $currentEconomyPrice = null;
        $currentBusinessPrice = null;
        $economyMultiplier = null;
        $businessMultiplier = null;
        
        if ($selectedFlight) {
            $flightPricing = $selectedFlight->flightPricing;
            $economyBreakdown = $this->pricingService->getPricingBreakdown($selectedFlight, 'economy');
            $businessBreakdown = $this->pricingService->getPricingBreakdown($selectedFlight, 'business');
            
            $currentEconomyPrice = $economyBreakdown['final_price'] ?? $selectedFlight->price;
            $currentBusinessPrice = $businessBreakdown['final_price'] ?? round($selectedFlight->price * 1.5);
            $economyMultiplier = round($economyBreakdown['total_multiplier'] ?? 1, 2);
            $businessMultiplier = round($businessBreakdown['total_multiplier'] ?? 1, 2);
        }
        
        return view('admin.pricing.flight', compact(
            'flights',
            'selectedFlight',
            'flightPricing',
            'currentEconomyPrice',
            'currentBusinessPrice',
            'economyMultiplier',
            'businessMultiplier'
        ));
    }

    /**
     * Update flight-specific pricing
     */
    public function updateFlightPricing(Request $request, Flight $flight)
    {
        $validated = $request->validate([
            'base_economy_price' => 'nullable|numeric|min:0',
            'base_business_price' => 'nullable|numeric|min:0',
            'min_economy_price' => 'nullable|numeric|min:0',
            'max_economy_price' => 'nullable|numeric|min:0',
            'min_business_price' => 'nullable|numeric|min:0',
            'max_business_price' => 'nullable|numeric|min:0',
            'dynamic_pricing_enabled' => 'boolean',
            'manual_multiplier' => 'required|numeric|min:0.1|max:5',
            'override_reason' => 'nullable|string|max:255',
        ]);

        $validated['dynamic_pricing_enabled'] = $request->has('dynamic_pricing_enabled');

        FlightPricing::updateOrCreate(
            ['flight_id' => $flight->id],
            $validated
        );

        $this->pricingService->clearCache($flight);

        return redirect()->route('admin.pricing.flight', $flight)
            ->with('success', 'Flight pricing updated successfully.');
    }

    /**
     * Reset flight-specific pricing
     */
    public function resetFlightPricing(Flight $flight)
    {
        $flight->flightPricing()->delete();
        $this->pricingService->clearCache($flight);
        
        return response()->json([
            'success' => true,
            'message' => 'Flight pricing reset to default.'
        ]);
    }

    /**
     * API: Get dynamic price for a flight
     */
    public function getPrice(Flight $flight, Request $request)
    {
        $class = $request->get('class', 'economy');
        $pricing = $this->pricingService->calculatePrice($flight, $class);
        
        return response()->json($pricing);
    }

    /**
     * API: Get pricing breakdown for a flight
     */
    public function getBreakdown(Flight $flight, Request $request)
    {
        $class = $request->get('class', 'economy');
        $breakdown = $this->pricingService->getPricingBreakdown($flight, $class);
        
        return response()->json($breakdown);
    }

    /**
     * Recalculate all flight prices (clear cache)
     */
    public function recalculateAll()
    {
        $this->pricingService->clearAllCache();
        
        return redirect()->back()->with('success', 'All flight prices have been recalculated.');
    }

    /**
     * Simulate pricing page
     */
    public function simulate()
    {
        $flights = Flight::where('departure', '>', now())
            ->orderBy('departure')
            ->take(50)
            ->get();
        
        return view('admin.pricing.simulate', compact('flights'));
    }

    /**
     * API: Simulate pricing calculation
     */
    public function simulateApi(Request $request)
    {
        $flight = Flight::findOrFail($request->flight_id);
        $class = $request->seat_class ?? 'economy';
        
        // Get full breakdown
        $breakdown = $this->pricingService->getPricingBreakdown($flight, $class);
        
        // Override with simulation parameters if provided
        if ($request->filled('occupancy_override') || $request->filled('days_override')) {
            // Create simulated context
            $overrides = [];
            if ($request->filled('occupancy_override')) {
                $overrides['occupancy'] = (int) $request->occupancy_override;
            }
            if ($request->filled('days_override')) {
                $overrides['days_until_departure'] = (int) $request->days_override;
            }
            
            $breakdown = $this->pricingService->simulatePricing($flight, $class, $overrides);
        }
        
        return response()->json($breakdown);
    }
}
