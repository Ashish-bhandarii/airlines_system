<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Refund;
use App\Models\RefundPolicy;
use App\Services\RefundService;
use Illuminate\Http\Request;

class RefundController extends Controller
{
    protected RefundService $refundService;

    public function __construct(RefundService $refundService)
    {
        $this->refundService = $refundService;
    }

    /**
     * Display refund policies dashboard
     */
    public function index()
    {
        $policies = RefundPolicy::orderBy('priority', 'desc')->get();
        
        $stats = [
            'total_refunds' => Refund::count(),
            'pending_refunds' => Refund::pending()->count(),
            'completed_refunds' => Refund::completed()->count(),
            'total_refunded' => Refund::completed()->sum('refund_amount'),
            'total_forfeited' => Refund::completed()->sum('forfeited_amount'),
        ];
        
        $recentRefunds = Refund::with(['user', 'flight', 'ticket'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.refunds.index', compact('policies', 'stats', 'recentRefunds'));
    }

    /**
     * Display refund policies management
     */
    public function policies()
    {
        $policies = RefundPolicy::orderBy('priority', 'desc')->get();
        
        return view('admin.refunds.policies', compact('policies'));
    }

    /**
     * Store a new refund policy
     */
    public function storePolicy(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'min_hours_before_departure' => 'required|integer|min:0',
            'max_hours_before_departure' => 'nullable|integer|min:0',
            'refund_percentage' => 'required|numeric|min:0|max:100',
            'processing_fee' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'priority' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        RefundPolicy::create($validated);

        return redirect()->route('admin.refunds.policies')
            ->with('success', 'Refund policy created successfully.');
    }

    /**
     * Update a refund policy
     */
    public function updatePolicy(Request $request, RefundPolicy $policy)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'min_hours_before_departure' => 'required|integer|min:0',
            'max_hours_before_departure' => 'nullable|integer|min:0',
            'refund_percentage' => 'required|numeric|min:0|max:100',
            'processing_fee' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'priority' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $policy->update($validated);

        return redirect()->route('admin.refunds.policies')
            ->with('success', 'Refund policy updated successfully.');
    }

    /**
     * Delete a refund policy
     */
    public function destroyPolicy(RefundPolicy $policy)
    {
        $policy->delete();

        return redirect()->route('admin.refunds.policies')
            ->with('success', 'Refund policy deleted successfully.');
    }

    /**
     * Display all refunds
     */
    public function refunds(Request $request)
    {
        $query = Refund::with(['user', 'flight', 'ticket', 'refundPolicy'])
            ->orderBy('created_at', 'desc');
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $refunds = $query->paginate(20);
        
        // Get counts for summary cards
        $pendingCount = Refund::pending()->count();
        $completedCount = Refund::completed()->count();
        $failedCount = Refund::where('status', 'failed')->count();
        
        return view('admin.refunds.list', compact('refunds', 'pendingCount', 'completedCount', 'failedCount'));
    }

    /**
     * View single refund details
     */
    public function showRefund(Refund $refund)
    {
        $refund->load(['user', 'flight', 'ticket', 'refundPolicy']);
        
        return view('admin.refunds.show', compact('refund'));
    }

    /**
     * Process a pending refund manually
     */
    public function processRefund(Refund $refund)
    {
        if ($refund->status !== 'pending') {
            return back()->with('error', 'Refund is not in pending status.');
        }
        
        $this->refundService->completeRefund($refund);
        
        return back()->with('success', 'Refund processed successfully.');
    }

    /**
     * Mark a refund as failed
     */
    public function failRefund(Request $request, Refund $refund)
    {
        if ($refund->status !== 'pending' && $refund->status !== 'processing') {
            return back()->with('error', 'Refund cannot be marked as failed.');
        }
        
        $refund->markAsFailed($request->notes ?? 'Manually marked as failed by admin');
        
        return back()->with('success', 'Refund marked as failed.');
    }
}
