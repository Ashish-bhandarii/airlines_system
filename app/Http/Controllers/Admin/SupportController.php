<?php

namespace App\Http\Controllers\Admin;

use App\Models\SupportTicket;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DataTables;

class SupportController extends Controller
{
    public function index(Request $request)
    {
        \Log::info('Admin SupportController@index called', [
            'ajax' => $request->ajax(),
            'admin_id' => auth()->id(),
            'route' => url()->current()
        ]);

        if ($request->ajax()) {
            $data = SupportTicket::query()->with('user')->orderByDesc('created_at');
            return Datatables::of($data)->addIndexColumn()
                ->addColumn('action', function($row) {
                    $btn = '<div class="d-flex gap-1">';
                    $btn .= '<a href="' . route('admin.supports.show', $row->id) . '" class="btn btn-sm btn-info">View</a>';
                    $btn .= '<button class="btn btn-sm btn-warning change-status" data-id="' . $row->id . '">Toggle Status</button>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->addColumn('from', function($row) {
                    // show user name if registered, otherwise use name/email from ticket
                    if ($row->user) {
                        return $row->user->name;
                    }

                    return $row->name ?? $row->email ?? 'Guest';
                })
                ->editColumn('status', fn($row) => '<span class="badge ' . ($row->status ? 'bg-success' : 'bg-secondary') . '">' . $row->status_name . '</span>')
                ->rawColumns(['action', 'status'])
                ->make(true);
        }

        // Also pass recent tickets to the view so admins can see messages
        // even if client-side DataTables fails to load.
        $recent = SupportTicket::with('user')->orderByDesc('created_at')->limit(25)->get();
        \Log::info('Admin SupportController@index recent tickets loaded', ['count' => $recent->count()]);
        return view('admin.supports.index', compact('recent'));
    }

    public function show(SupportTicket $support)
    {
        return view('admin.supports.show', compact('support'));
    }

    public function toggleStatus(Request $request, SupportTicket $support)
    {
        $support->status = ($support->status === 2) ? 0 : $support->status + 1;
        $support->save();
        return back()->with('message', 'Status updated');
    }
}
