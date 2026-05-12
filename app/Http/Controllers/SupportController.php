<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use App\Notifications\SupportTicketSubmitted;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function create()
    {
        return view('support.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000'
        ]);

        // If user logged in, use user id
        if (auth()->check()) {
            $data['user_id'] = auth()->id();
        }

        $ticket = SupportTicket::create($data);
        Log::info('SupportTicket created', ['ticket_id' => $ticket->id, 'user_id' => $ticket->user_id ?? null]);

        // notify admins (mail + database). Wrap in try/catch because some
        // environments may not have mail configured (which would trigger
        // Symfony Mime exceptions) — falling back to database notifications
        // is safer for dev/local environments.
        $admins = \App\Models\User::where('is_admin', 1)->get();
        if ($admins->count()) {
            try {
                Notification::send($admins, new SupportTicketSubmitted($ticket));
            } catch (\Throwable $e) {
                Log::warning('Failed to send support ticket notification: ' . $e->getMessage());
            }
        }

        return redirect()->route('support.create')->with('message', 'Your message has been submitted. Our team will contact you shortly.');
    }
}
