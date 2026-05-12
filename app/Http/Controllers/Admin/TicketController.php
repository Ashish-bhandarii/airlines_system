<?php

namespace App\Http\Controllers\Admin;

use App\Models\Ticket;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Airline;
use App\Models\City;
use App\Models\Flight;
use App\Services\RefundService;
use DataTables;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    protected RefundService $refundService;

    public function __construct(RefundService $refundService)
    {
        $this->refundService = $refundService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data =  Ticket::query()
                ->select('tickets.*')
                ->selectSub(function ($query) {
                    $query->from('tickets as grouped')
                        ->selectRaw("GROUP_CONCAT(grouped.seat_number ORDER BY grouped.seat_number SEPARATOR ', ')")
                        ->whereColumn('grouped.booking_reference', 'tickets.booking_reference')
                        ->whereColumn('grouped.user_id', 'tickets.user_id')
                        ->whereColumn('grouped.flight_id', 'tickets.flight_id')
                        ->whereNull('grouped.deleted_at');
                }, 'seat_list')
                ->selectSub(function ($query) {
                    $query->from('tickets as grouped')
                        ->selectRaw('COUNT(*)')
                        ->whereColumn('grouped.booking_reference', 'tickets.booking_reference')
                        ->whereColumn('grouped.user_id', 'tickets.user_id')
                        ->whereColumn('grouped.flight_id', 'tickets.flight_id')
                        ->whereNull('grouped.deleted_at');
                }, 'seat_count')
                ->orderByDesc('created_at')
                ->when($request->status, function ($query) use ($request) {
                    switch ($request->status) {
                        case 'pending':
                            return $query->whereStatus(0);
                            break;

                        case 'approved':
                            return $query->whereStatus(1);
                            break;

                        case 'canceled':
                            return  $query->whereStatus(2);
                            break;
                        default:
                            return $query;
                            break;
                    }
                })
                ->when($request->airline, function ($query) use ($request) {
                    return $query->whereHas('flight', function ($query) use ($request) {
                        return $query->where('airline_id', $request->airline);
                    });
                })
                ->when($request->origin, function ($query) use ($request) {
                    return $query->whereHas('flight', function ($query) use ($request) {
                        return $query->where('origin_id', $request->origin);
                    });
                })
                ->when($request->destination, function ($query) use ($request) {
                    return $query->whereHas('flight', function ($query) use ($request) {
                        return $query->where('destination_id', $request->destination);
                    });
                })
                ->when($request->departure, function ($query) use ($request) {
                    return $query->whereHas('flight', function ($query) use ($request) {
                        return $query->whereDate('departure', ">=", $request->departure);
                    });
                })
                ->when($request->arrival, function ($query) use ($request) {
                    return $query->whereHas('flight', function ($query) use ($request) {
                        return $query->whereDate('arrival', $request->arrival);
                    });
                })
                ->where(function ($query) {
                    // Include approved (status = 1) and cancelled (status = 2) tickets
                    $query->where('status', '!=', 0)
                        // Explicitly ensure cancelled tickets (status = 2) are always visible in admin
                        ->orWhere('status', 2)
                        ->orWhere(function ($pending) {
                            $pending->where('status', 0)
                                ->whereNotNull('booking_reference')
                                ->whereRaw('tickets.id = (
                                    SELECT MIN(t2.id)
                                    FROM tickets AS t2
                                    WHERE t2.booking_reference = tickets.booking_reference
                                      AND t2.user_id = tickets.user_id
                                      AND t2.flight_id = tickets.flight_id
                                      AND t2.deleted_at IS NULL
                                )');
                        })
                        ->orWhere(function ($legacySingle) {
                            $legacySingle->where('status', 0)
                                ->whereNull('booking_reference');
                        });
                });
            return Datatables::of($data)->addIndexColumn()
                ->setRowClass(fn ($row) => 'align-middle')
                ->addColumn('action', function ($row) {
                    $html = '';
                    $seatLabel = $row->status === 'pending' ? ($row->seat_list ?? $row->seat_number) : $row->seat_number;
                    $seatTotal = $row->status === 'pending' ? (int) ($row->seat_count ?? 1) : 1;

                    $html .= '<button type="button" class="btn btn-sm btn-primary waves-effect waves-light me-1 cancel-btn" data-bs-toggle="modal" data-bs-target="#chanegStatusModal" data-url="' . route("tickets.changeStatus", $row->id) . '" data-booking="' . e($row->booking_reference) . '" data-seats="' . e($seatLabel) . '" data-total="' . $seatTotal . '">Change Status</button>';

                    // Admins can also download approved tickets from admin table
                    if ($row->status === 'approved') {
                        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class) || class_exists(\Barryvdh\DomPDF\ServiceProvider::class)) {
                            $html .= ' <a class="btn btn-sm btn-success" href="' . route('tickets.download', $row->id) . '" target="_blank" rel="noopener"><i class="bx bx-download"></i> Download</a>';
                        } else {
                            $html .= ' <button class="btn btn-sm btn-secondary" disabled title="PDF package not installed"><i class="bx bx-download"></i> ' . __('messages.pdf_not_installed_short') . '</button>';
                        }
                    }

                    return $html;
                })
                ->editColumn('flight_info', function ($row) {
                    $td = '<td>';
                    $td .= '<div class="">';
                    $td .= '<p class="fw-bold">' . __('translation.flight.flight_number') . ': <span class="fw-normal">' . $row->flight->flight_number . '</span></p>';
                    $td .= '<p class="fw-bold">' . __('translation.flight.plane_code') . ': <span class="fw-normal">' . $row->flight->plane->code . '</span></p>';
                    $td .= '<p class="fw-bold">' . __('translation.flight.airline') . ': <span class="fw-normal">' . $row->flight->airline->name . '</span></p>';
                    $td .= '<p class="fw-bold">' . __('translation.flight.price') . ': <span class="fw-normal">' . formatPrice($row->flight->price) . '</span></p>';
                    $td .= "</div>";
                    $td .= "</td>";
                    return $td;
                })
                ->editColumn('route', function ($row) {
                    $td = '<td>';
                    $td .= '<div class="">';
                    $td .= '<p class="fw-bold">' . __('translation.flight.origin') . ': <span class="fw-normal">' . airportName($row->flight->origin->name) . '</span></p>';
                    $td .= '<p class="fw-bold">' . __('translation.flight.destination') . ': <span class="fw-normal">' . airportName($row->flight->destination->name) . '</span></p>';
                    $td .= "</div>";
                    $td .= "</td>";
                    return $td;
                })
                ->editColumn('time', function ($row) {
                    $td = '<td>';
                    $td .= '<div class="">';
                    $td .= '<p class="fw-bold">' . __('translation.flight.departure') . ': <span class="fw-normal">' . formatDateWithTimezone($row->flight->departure) . '</span></p>';
                    $td .= '<p class="fw-bold">' . __('translation.flight.arrival') . ': <span class="fw-normal">' . formatDateWithTimezone($row->flight->arrival) . '</span></p>';
                    $td .= "</div>";
                    $td .= "</td>";
                    return $td;
                })
                ->editColumn('seat_number', function ($row) {
                    $isPendingGroup = $row->status === 'pending';
                    $seats = $isPendingGroup ? ($row->seat_list ?? $row->seat_number) : $row->seat_number;
                    $count = $isPendingGroup ? max((int) ($row->seat_count ?? 1), 1) : 1;

                    $html = '<div class="fw-semibold">' . e($seats) . '</div>';
                    if ($count > 1) {
                        $html .= '<span class="badge badge-soft-info mt-1">' . $count . ' seats</span>';
                    }

                    return $html;
                })
                ->editColumn("status", fn ($row) => '<span class="badge badge-pill badge-soft-' . getStatusColor($row->status) . ' font-size-14 p-2">' . ucfirst($row->status) . '</span>')
                ->rawColumns(['flight_info', 'route', 'time', 'action', 'status', 'seat_number'])
                ->make(true);
        }

        $cities = City::pluck('name', 'id')->toArray();
        $airlines = Airline::pluck('name', 'id');

        return view('admin.tickets.index', compact('cities', 'airlines'));
    }

    public function changeStatus(Request $request, Ticket $ticket)
    {

        try {

            $status = 0;
            if ($request->status == 'approve') {
                $status = 1;
            } else if ($request->status == 'canceled') {
                $status = 2;
            }

            $applyAll = $request->boolean('apply_all');
            $updated = 0;

            if ($applyAll && $ticket->booking_reference) {
                $updated = Ticket::query()
                    ->where('booking_reference', $ticket->booking_reference)
                    ->whereNull('deleted_at')
                    ->update(['status' => $status]);
            } else {
                $ticket->update([
                    'status' => $status
                ]);
                $updated = 1;
            }

            return $this->josnResponse(true, "Ticket status updated successfully.", Response::HTTP_CREATED, [
                'updated' => $updated,
            ]);
        } catch (\Throwable $th) {
            return response()->json(['message' => showErrorMessage($th)], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    public function showFlights(Request $request)
    {
        if ($request->ajax()) {
            // Ensure departure filter is not in the past
            $departureFilter = $request->departure;
            if ($departureFilter && strtotime($departureFilter) < strtotime(date('Y-m-d'))) {
                $departureFilter = date('Y-m-d'); // Reset to today if past date
            }
            
            $data = Flight::with(['plane', 'airline', 'origin', 'destination'])
                // Only show upcoming flights (departure date/time is in the future)
                ->where('departure', '>', now())
                ->when($request->airline, function ($query) use ($request) {
                    return $query->where('airline_id', $request->airline);
                })
                ->when($request->origin, function ($query) use ($request) {
                    return $query->where('origin_id', $request->origin);
                })
                ->when($request->destination, function ($query) use ($request) {
                    return $query->where('destination_id', $request->destination);
                })
                ->when($departureFilter, function ($query) use ($departureFilter) {
                    return $query->whereDate('departure', ">=", $departureFilter);
                })
                ->when($request->arrival, function ($query) use ($request) {
                    // Ensure arrival filter is also not in the past
                    $arrivalDate = $request->arrival;
                    if (strtotime($arrivalDate) >= strtotime(date('Y-m-d'))) {
                        return $query->whereDate('arrival', $arrivalDate);
                    }
                    return $query;
                });

            // Filter by flight type if provided (domestic / international)
            if ($request->has('flight_type') && $request->flight_type !== '') {
                if ($request->flight_type === 'domestic') {
                    $data->domestic();
                } elseif ($request->flight_type === 'international') {
                    $data->international();
                }
            }
            return Datatables::of($data)->addIndexColumn()
                ->setRowClass(fn ($row) => 'align-middle')
                ->addColumn('action', function ($row) {
                    if ($row->remain_seats <= 0) {
                        return '<button class="btn btn-sm btn-secondary" disabled>' . __('messages.no_seats_left') . '</button>';
                    }

                    return '<button data-id="' . $row->id . '" data-remain="' . $row->remain_seats . '" type="button" class="btn btn-primary waves-effect waves-light book-btn">' . __('buttons.book_flight') . '</button>';
                })
                ->editColumn('flight_info', function ($row) {
                    $td = '<td>';
                    $td .= '<div class="">';
                    $td .= '<p class="fw-bold">' . __('translation.flight.flight_number') . ': <span class="fw-normal">' . $row->flight_number . '</span></p>';
                    $td .= '<p class="fw-bold">' . __('translation.flight.plane_code') . ': <span class="fw-normal">' . $row->plane->code . '</span></p>';
                    $td .= '<p class="fw-bold">' . __('translation.flight.airline') . ': <span class="fw-normal">' . $row->airline->name . '</span></p>';
                    if ($row->base_price && $row->base_price != $row->price) {
                        if ($row->price < $row->base_price) {
                            $td .= '<p class="fw-bold">' . __('translation.flight.price') . ': <span class="fw-normal"><del>' . formatPrice($row->base_price) . '</del> ' . formatPrice($row->price) . '</span> <span class="badge bg-success">Discount</span></p>';
                        } else {
                            $td .= '<p class="fw-bold">' . __('translation.flight.price') . ': <span class="fw-normal"><del>' . formatPrice($row->base_price) . '</del> ' . formatPrice($row->price) . '</span> <span class="badge bg-danger">Price Surge</span></p>';
                        }
                    } else {
                        $td .= '<p class="fw-bold">' . __('translation.flight.price') . ': <span class="fw-normal">' . formatPrice($row->price) . '</span></p>';
                    }
                    $td .= "</div>";
                    $td .= "</td>";
                    return $td;
                })
                ->editColumn('route', function ($row) {
                    $td = '<td>';
                    $td .= '<div class="">';
                    $td .= '<p class="fw-bold">' . __('translation.flight.origin') . ': <span class="fw-normal">' . airportName($row->origin->name) . '</span></p>';
                    $td .= '<p class="fw-bold">' . __('translation.flight.destination') . ': <span class="fw-normal">' . airportName($row->destination->name) . '</span></p>';
                    $td .= "</div>";
                    $td .= "</td>";
                    return $td;
                })
                ->editColumn('time', function ($row) {
                    $td = '<td>';
                    $td .= '<div class="">';
                    $td .= '<p class="fw-bold">' . __('translation.flight.departure') . ': <span class="fw-normal">' . formatDateWithTimezone($row->departure) . '</span></p>';
                    $td .= '<p class="fw-bold">' . __('translation.flight.arrival') . ': <span class="fw-normal">' . formatDateWithTimezone($row->arrival) . '</span></p>';
                    $td .= "</div>";
                    $td .= "</td>";
                    return $td;
                })
                ->editColumn('capacity', function ($row) {
                    $td = '<td>';
                    $td .= '<div class="">';
                    $td .= '<p class="fw-bold">' . __('translation.flight.seats') . ': <span class="fw-normal">' . $row->seats . '</span></p>';
                    $td .= '<p class="fw-bold">' . __('translation.flight.remain_seats') . ': <span class="fw-normal">' . $row->remain_seats . '</span></p>';
                    $td .= "</div>";
                    $td .= "</td>";
                    return $td;
                })
                ->rawColumns(['flight_info', 'route', 'time', 'capacity', 'action'])
                ->make(true);
        }

        $cities = City::pluck('name', 'id')->toArray();
        $airlines = Airline::pluck('name', 'id');

        return view('admin.tickets.booking', compact('cities', 'airlines'));
    }

    // show user booked flighits
    public function userTickets(Request $request)
    {

        if ($request->ajax()) {
            $data =  Ticket::query()
                ->select('tickets.*')
                ->selectSub(function ($query) {
                    $query->from('tickets as grouped')
                        ->selectRaw("GROUP_CONCAT(grouped.seat_number ORDER BY grouped.seat_number SEPARATOR ', ')")
                        ->whereColumn('grouped.booking_reference', 'tickets.booking_reference')
                        ->whereColumn('grouped.user_id', 'tickets.user_id')
                        ->whereColumn('grouped.flight_id', 'tickets.flight_id')
                        ->whereNull('grouped.deleted_at');
                }, 'seat_list')
                ->selectSub(function ($query) {
                    $query->from('tickets as grouped')
                        ->selectRaw('COUNT(*)')
                        ->whereColumn('grouped.booking_reference', 'tickets.booking_reference')
                        ->whereColumn('grouped.user_id', 'tickets.user_id')
                        ->whereColumn('grouped.flight_id', 'tickets.flight_id')
                        ->whereNull('grouped.deleted_at');
                }, 'seat_count')
                ->whereUserId(auth()->id())
                ->orderByDesc('created_at')
                ->when($request->airline, function ($query) use ($request) {
                    return $query->whereHas('flight', function ($query) use ($request) {
                        return $query->where('airline_id', $request->airline);
                    });
                })
                ->when($request->origin, function ($query) use ($request) {
                    return $query->whereHas('flight', function ($query) use ($request) {
                        return $query->where('origin_id', $request->origin);
                    });
                })
                ->when($request->destination, function ($query) use ($request) {
                    return $query->whereHas('flight', function ($query) use ($request) {
                        return $query->where('destination_id', $request->destination);
                    });
                })
                ->when($request->departure, function ($query) use ($request) {
                    return $query->whereHas('flight', function ($query) use ($request) {
                        return $query->whereDate('departure', ">=", $request->departure);
                    });
                })
                ->when($request->arrival, function ($query) use ($request) {
                    return $query->whereHas('flight', function ($query) use ($request) {
                        return $query->whereDate('arrival', $request->arrival);
                    });
                })
                ->where(function ($query) {
                    $query->where('status', '!=', 0)
                        ->orWhere(function ($pending) {
                            $pending->where('status', 0)
                                ->whereNotNull('booking_reference')
                                ->whereRaw('tickets.id = (
                                    SELECT MIN(t2.id)
                                    FROM tickets AS t2
                                    WHERE t2.booking_reference = tickets.booking_reference
                                      AND t2.user_id = tickets.user_id
                                      AND t2.flight_id = tickets.flight_id
                                      AND t2.deleted_at IS NULL
                                )');
                        })
                        ->orWhere(function ($legacySingle) {
                            $legacySingle->where('status', 0)
                                ->whereNull('booking_reference');
                        });
                });
            return Datatables::of($data)->addIndexColumn()
                ->setRowClass(fn ($row) => 'align-middle')
                ->addColumn('action', function ($row) {
                    $td = '<td>';
                    $td .= '<div class="d-flex justify-content-center gap-1">';
                    
                    // Show download button only for approved tickets
                    if ($row->status === 'approved') {
                        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class) || class_exists(\Barryvdh\DomPDF\ServiceProvider::class)) {
                            $td .= '<a href="' . route('tickets.download', $row->id) . '" target="_blank" rel="noopener" class="btn btn-sm btn-success waves-effect waves-light" title="Download Ticket">';
                            $td .= '<i class="bx bx-download"></i> Download';
                            $td .= '</a>';
                        } else {
                            // show disabled button with brief info
                            $td .= '<button class="btn btn-sm btn-secondary" disabled title="PDF package not installed">';
                            $td .= '<i class="bx bx-download"></i> ' . __('messages.pdf_not_installed_short');
                            $td .= '</button>';
                        }
                    }
                    
                    // Show cancel button only for pending or approved tickets that can still be cancelled
                    // Cancellation is allowed up to 24 hours before departure
                    $canCancel = false;
                    $cancelMessage = '';
                    if ($row->status !== 'cancelled') {
                        $departureTime = $row->flight->departure_time ?? $row->flight->departure;
                        $hoursUntilDeparture = now()->diffInHours($departureTime, false);
                        $minHoursBeforeDeparture = config('app.cancellation_hours_before_departure', 24);
                        
                        if ($hoursUntilDeparture < 0) {
                            // Flight has already departed
                            $cancelMessage = 'Flight has departed';
                        } elseif ($hoursUntilDeparture < $minHoursBeforeDeparture) {
                            // Too close to departure
                            $cancelMessage = 'Cannot cancel within ' . $minHoursBeforeDeparture . 'h of departure';
                        } else {
                            $canCancel = true;
                        }
                        
                        if ($canCancel) {
                            $td .= '<a href="javascript:void(0)" data-id="' . $row->id . '" type="button" class="btn btn-sm btn-outline-danger waves-effect waves-light cancel-btn">' . __('buttons.cancel_flight') . '</a>';
                        } else {
                            $td .= '<span class="badge bg-secondary" title="' . $cancelMessage . '"><i class="bx bx-lock-alt"></i> ' . $cancelMessage . '</span>';
                        }
                    }
                    
                    $td .= "</div>";
                    $td .= "</td>";
                    return $td;
                })
                ->editColumn('flight_info', function ($row) {
                    $td = '<td>';
                    $td .= '<div class="">';
                    $td .= '<p class="fw-bold">' . __('translation.flight.flight_number') . ': <span class="fw-normal">' . $row->flight->flight_number . '</span></p>';
                    $td .= '<p class="fw-bold">' . __('translation.flight.plane_code') . ': <span class="fw-normal">' . $row->flight->plane->code . '</span></p>';
                    $td .= '<p class="fw-bold">' . __('translation.flight.airline') . ': <span class="fw-normal">' . $row->flight->airline->name . '</span></p>';
                    $td .= '<p class="fw-bold">' . __('translation.flight.price') . ': <span class="fw-normal">' . formatPrice($row->flight->price) . '</span></p>';
                    $td .= "</div>";
                    $td .= "</td>";
                    return $td;
                })
                ->editColumn('route', function ($row) {
                    $td = '<td>';
                    $td .= '<div class="">';
                    $td .= '<p class="fw-bold">' . __('translation.flight.origin') . ': <span class="fw-normal">' . airportName($row->flight->origin->name) . '</span></p>';
                    $td .= '<p class="fw-bold">' . __('translation.flight.destination') . ': <span class="fw-normal">' . airportName($row->flight->destination->name) . '</span></p>';
                    $td .= "</div>";
                    $td .= "</td>";
                    return $td;
                })
                ->editColumn('time', function ($row) {
                    $td = '<td>';
                    $td .= '<div class="">';
                    $td .= '<p class="fw-bold">' . __('translation.flight.departure') . ': <span class="fw-normal">' . formatDateWithTimezone($row->flight->departure) . '</span></p>';
                    $td .= '<p class="fw-bold">' . __('translation.flight.arrival') . ': <span class="fw-normal">' . formatDateWithTimezone($row->flight->arrival) . '</span></p>';
                    $td .= "</div>";
                    $td .= "</td>";
                    return $td;
                })
                ->editColumn('seat_number', function ($row) {
                    $isPendingGroup = $row->status === 'pending';
                    $seats = $isPendingGroup ? ($row->seat_list ?? $row->seat_number) : $row->seat_number;
                    $count = $isPendingGroup ? max((int) ($row->seat_count ?? 1), 1) : 1;

                    $html = '<div class="fw-semibold">' . e($seats) . '</div>';
                    if ($count > 1) {
                        $html .= '<span class="badge badge-soft-info mt-1">' . $count . ' seats</span>';
                    }

                    return $html;
                })
                ->editColumn("status", function ($row) {
                    return '<span class="badge badge-pill badge-soft-' . getStatusColor($row->status) . ' font-size-14 p-2">' . ucfirst($row->status) . '</span>';
                })
                ->rawColumns(['flight_info', 'route', 'time', 'action', 'status', 'seat_number'])
                ->make(true);
        }

        $cities = City::pluck('name', 'id')->toArray();
        $airlines = Airline::pluck('name', 'id');

        return view('admin.tickets.user-tickets', compact('cities', 'airlines'));
    }

    public function book(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'seat_numbers' => 'required|array|min:1',
            'seat_numbers.*' => 'string',
        ]);

        try {
            $seatNumbers = collect($request->seat_numbers)
                ->filter()
                ->map(fn ($seat) => strtoupper(trim($seat)))
                ->unique()
                ->values();

            $bookingReference = (string) Str::uuid();

            if ($seatNumbers->isEmpty()) {
                return $this->josnResponse(false, 'Please select at least one seat.', Response::HTTP_BAD_REQUEST);
            }

            $bookedSeats = [];

            DB::transaction(function () use ($request, $seatNumbers, &$bookedSeats, $bookingReference) {
                /** @var Flight $flight */
                $flight = Flight::lockForUpdate()->find($request->flight_id);

                if (!$flight) {
                    throw new \RuntimeException('Flight not found.');
                }

                // Validate that departure date is valid (not null)
                if (!$flight->departure) {
                    throw new \RuntimeException('Invalid flight: departure date is not set.');
                }

                // Validate that the flight hasn't already departed
                if ($flight->departure->isPast()) {
                    throw new \RuntimeException('Cannot book a flight that has already departed. The departure time has passed.');
                }

                if ($flight->remain_seats < $seatNumbers->count()) {
                    throw new \RuntimeException(__('api.not_enough_seats'));
                }

                $alreadyTaken = Ticket::where('flight_id', $flight->id)
                    ->whereIn('seat_number', $seatNumbers->all())
                    ->pluck('seat_number');

                if ($alreadyTaken->isNotEmpty()) {
                    throw new \RuntimeException('Seat(s) already booked: ' . $alreadyTaken->implode(', '));
                }

                $timestamp = now();
                $payload = $seatNumbers->map(fn ($seat) => [
                    'flight_id' => $flight->id,
                    'user_id' => auth()->id(),
                    'seat_number' => $seat,
                    'booking_reference' => $bookingReference,
                    'status' => 0,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ])->all();

                Ticket::insert($payload);
                $bookedSeats = $seatNumbers->all();

                $flight->decrement('remain_seats', $seatNumbers->count());
            });

            return $this->josnResponse(true, __('api.booking_success'), Response::HTTP_CREATED, [
                'seats' => $bookedSeats,
                'booking_reference' => $bookingReference,
            ]);
        } catch (\RuntimeException $validationException) {
            return $this->josnResponse(false, $validationException->getMessage(), Response::HTTP_BAD_REQUEST);
        } catch (\Throwable $th) {
            return response()->json(['message' => showErrorMessage($th)], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function cancel(Request $request)
    {
        try {
            $request->validate([
                'id' => 'required|exists:tickets,id',
            ]);

            $ticket = Ticket::find($request->id);

            if (!$ticket) {
                return $this->josnResponse(false, __('api.ticket_not_found'), Response::HTTP_NOT_FOUND);
            }

            //check ticket is booked by user
            if ($ticket->user_id != auth()->id()) {
                return $this->josnResponse(false, __('api.not_your_ticket'), Response::HTTP_FORBIDDEN);
            }

            // Check if ticket can be cancelled based on departure time
            $flight = $ticket->flight;
            $departureTime = $flight->departure_time ?? $flight->departure;
            $hoursUntilDeparture = now()->diffInHours($departureTime, false);
            $minHoursBeforeDeparture = config('app.cancellation_hours_before_departure', 24);
            
            if ($hoursUntilDeparture < 0) {
                return $this->josnResponse(false, __('messages.flight_already_departed'), Response::HTTP_FORBIDDEN);
            }
            
            if ($hoursUntilDeparture < $minHoursBeforeDeparture) {
                return $this->josnResponse(false, __('messages.cancellation_too_late', ['hours' => $minHoursBeforeDeparture]), Response::HTTP_FORBIDDEN);
            }

            DB::transaction(function () use ($ticket) {
                // Lock the flight row so remain_seats updates are consistent under concurrency.
                $flight = Flight::lockForUpdate()->find($ticket->flight_id);

                // Cancel entire booking if it exists (multi-seat booking_reference), otherwise cancel the single ticket.
                $ticketsToCancel = Ticket::query()
                    ->where('flight_id', $ticket->flight_id)
                    ->where('user_id', $ticket->user_id)
                    ->when($ticket->booking_reference, function ($q) use ($ticket) {
                        return $q->where('booking_reference', $ticket->booking_reference);
                    }, function ($q) use ($ticket) {
                        return $q->where('id', $ticket->id);
                    })
                    ->where('status', '!=', 2)
                    ->lockForUpdate()
                    ->get();

                $seatCount = $ticketsToCancel->count();

                // Free seats in inventory (remain_seats)
                if ($seatCount > 0) {
                    $flight?->increment('remain_seats', $seatCount);
                }

                // Mark tickets as cancelled (do NOT delete) so admins can still see the cancellation.
                Ticket::query()
                    ->whereIn('id', $ticketsToCancel->pluck('id')->all())
                    ->update(['status' => 2]);

                // Process refunds for each cancelled ticket
                foreach ($ticketsToCancel as $cancelledTicket) {
                    try {
                        $this->refundService->processRefund($cancelledTicket, 'User initiated cancellation');
                    } catch (\Exception $e) {
                        // Log refund failure but don't block cancellation
                        \Log::error('Refund processing failed', [
                            'ticket_id' => $cancelledTicket->id,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
            });

            // Get refund info for response message
            $refundInfo = $this->refundService->calculateRefund($ticket);
            $refundMessage = '';
            if ($refundInfo['refund_amount'] > 0) {
                $refundMessage = ' Rs ' . number_format($refundInfo['refund_amount'], 2) . ' will be refunded to your account.';
            }

            return $this->josnResponse(true, __('messages.cancel_success') . $refundMessage, Response::HTTP_OK, [
                'refund_amount' => $refundInfo['refund_amount'],
                'refund_percentage' => $refundInfo['refund_percentage'],
                'forfeited_amount' => $refundInfo['forfeited_amount'],
            ]);
        } catch (\Throwable $th) {
            return $this->josnResponse(false, __('api.internal_server_error'), Response::HTTP_INTERNAL_SERVER_ERROR, null, showErrorMessage($th));
        }
    }

    /**
     * Get refund preview for a ticket before cancellation
     */
    public function getRefundPreview(Request $request)
    {
        try {
            $request->validate([
                'id' => 'required|exists:tickets,id',
            ]);

            $ticket = Ticket::with('flight')->find($request->id);

            if (!$ticket) {
                return response()->json(['error' => 'Ticket not found'], 404);
            }

            if ($ticket->user_id != auth()->id()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            $refundInfo = $this->refundService->calculateRefund($ticket);
            
            // Get all tickets in the same booking
            $ticketCount = 1;
            if ($ticket->booking_reference) {
                $ticketCount = Ticket::where('booking_reference', $ticket->booking_reference)
                    ->where('user_id', auth()->id())
                    ->where('status', '!=', 2)
                    ->count();
            }
            
            // Calculate total refund for all tickets
            $totalRefund = $refundInfo['refund_amount'] * $ticketCount;
            $totalForfeited = $refundInfo['forfeited_amount'] * $ticketCount;
            
            return response()->json([
                'can_refund' => $refundInfo['can_refund'],
                'reason' => $refundInfo['reason'] ?? null,
                'ticket_count' => $ticketCount,
                'per_ticket' => [
                    'original_amount' => $refundInfo['original_amount'],
                    'refund_amount' => $refundInfo['refund_amount'],
                    'forfeited_amount' => $refundInfo['forfeited_amount'],
                ],
                'total' => [
                    'original_amount' => $refundInfo['original_amount'] * $ticketCount,
                    'refund_amount' => $totalRefund,
                    'forfeited_amount' => $totalForfeited,
                ],
                'refund_percentage' => $refundInfo['refund_percentage'],
                'processing_fee' => $refundInfo['processing_fee'] ?? 0,
                'hours_before_departure' => $refundInfo['hours_before_departure'],
                'policy_name' => $refundInfo['policy_name'] ?? 'No Refund',
            ]);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function downloadTicket(Ticket $ticket)
    {
        try {
            // Allow admins to download any ticket; otherwise ensure user owns ticket
            if ($ticket->user_id != auth()->id() && !(auth()->user()?->is_admin ?? false)) {
                abort(403, 'Unauthorized access to ticket');
            }

            // Check if ticket is approved
            if ($ticket->status !== 'approved') {
                return back()->with('error', 'Only approved tickets can be downloaded.');
            }

            // Load relationships with country data for flight type detection
            $ticket->load([
                'flight.airline', 
                'flight.plane', 
                'flight.origin.city.country', 
                'flight.destination.city.country', 
                'user'
            ]);

            // Ensure PDF package is installed
            if (!class_exists(\Barryvdh\DomPDF\Facade\Pdf::class) && !class_exists(\Barryvdh\DomPDF\ServiceProvider::class)) {
                return back()->with('error', __('messages.pdf_not_installed_help'));
            }

            // Generate PDF - Using new 2-page template
            $pdf = \PDF::loadView('admin.tickets.ticket-pdf-2page', compact('ticket'))
                ->setPaper('a4', 'portrait')
                ->setOptions([
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled' => true,
                    'defaultFont' => 'DejaVu Sans'
                ]);

            // Download with custom filename
            $filename = 'Neflyr-Ticket-' . $ticket->flight->flight_number . '-' . $ticket->user->name . '.pdf';
            
            return $pdf->download($filename);
        } catch (\Throwable $th) {
            return back()->with('error', 'Failed to download ticket: ' . $th->getMessage());
        }
    }
}
