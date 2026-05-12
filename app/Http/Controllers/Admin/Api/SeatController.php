<?php
namespace App\Http\Controllers\Admin\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Flight;
use App\Models\SeatLock;
use App\Services\Pricing\DynamicPricingService;

class SeatController extends Controller
{
    protected DynamicPricingService $pricingService;

    public function __construct(DynamicPricingService $pricingService)
    {
        $this->pricingService = $pricingService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage. 
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * Fetch and return the seat layout for a given flight.
     *
     * @param  Flight  $flight
     * @return \Illuminate\Http\Response
     */
    public function getSeats(Flight $flight)
    {
        try {
            $flight->load('plane');

            if (!$flight->plane) {
                return response()->json([
                    'error' => 'Plane not found for this flight'
                ], 404);
            }

            // Only treat active tickets as booked seats (exclude cancelled).
            // Soft-deleted tickets are already excluded by the Ticket model's SoftDeletes scope.
            $bookedSeats = $flight->tickets()
                ->whereNotNull('seat_number')
                ->whereIn('status', [0, 1]) // 0=pending, 1=approved
                ->pluck('seat_number')
                ->toArray();

            // Get locked seats (seats currently being paid for by other users)
            $lockedSeats = SeatLock::where('flight_id', $flight->id)
                ->active()
                ->where(function($query) {
                    // Exclude current user's own locks
                    if (auth()->check()) {
                        $query->where('user_id', '!=', auth()->id());
                    }
                })
                ->pluck('seat_number')
                ->toArray();

            // Calculate seat class distribution
            // Business class: First 20% of rows (or minimum 2 rows)
            // Economy class: Remaining 80% of rows
            $layout = $flight->plane->layout ?? '3-3';
            $layoutParts = explode('-', $layout);
            $seatsPerRow = array_sum(array_map('intval', $layoutParts));
            $totalRows = ceil($flight->plane->capacity / $seatsPerRow);
            
            // Business class gets first ~20% of rows (minimum 2 rows, maximum 6 rows)
            $businessRows = max(2, min(6, ceil($totalRows * 0.2)));
            
            // Generate seat lists for each class
            $businessSeats = [];
            $economySeats = [];
            $seatLetters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
            
            for ($row = 1; $row <= $totalRows; $row++) {
                for ($seat = 0; $seat < $seatsPerRow; $seat++) {
                    $seatNumber = $row . $seatLetters[$seat];
                    if ($row <= $businessRows) {
                        $businessSeats[] = $seatNumber;
                    } else {
                        $economySeats[] = $seatNumber;
                    }
                }
            }

            // Get dynamic prices
            $economyPricing = $this->pricingService->calculatePrice($flight, 'economy');
            $businessPricing = $this->pricingService->calculatePrice($flight, 'business');

            return response()->json([
                'capacity' => $flight->plane->capacity,
                'layout' => $layout,
                'booked' => $bookedSeats,
                'locked' => $lockedSeats,
                'business_rows' => $businessRows,
                'business_seats' => $businessSeats,
                'economy_seats' => $economySeats,
                'flight' => [
                    'id' => $flight->id,
                    'price' => $flight->price,
                    'economy_price' => $economyPricing['final_price'],
                    'business_price' => $businessPricing['final_price'],
                    'base_economy_price' => $economyPricing['base_price'],
                    'base_business_price' => $businessPricing['base_price'],
                    'is_dynamic' => $economyPricing['is_dynamic'],
                ],
                'pricing' => [
                    'economy' => [
                        'final_price' => $economyPricing['final_price'],
                        'base_price' => $economyPricing['base_price'],
                        'multiplier' => $economyPricing['multiplier'],
                        'is_dynamic' => $economyPricing['is_dynamic'],
                    ],
                    'business' => [
                        'final_price' => $businessPricing['final_price'],
                        'base_price' => $businessPricing['base_price'],
                        'multiplier' => $businessPricing['multiplier'],
                        'is_dynamic' => $businessPricing['is_dynamic'],
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to load seat map: ' . $e->getMessage()
            ], 500);
        }
    }
}


