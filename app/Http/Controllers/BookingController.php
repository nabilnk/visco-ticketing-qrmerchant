<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller {
    public function index() {
        $tickets = Ticket::latest()->get();
        return view('welcome', compact('tickets'));
    }

    public function store(Request $request) {
        $request->validate([
            'proof_img' => 'required|image|max:2048',
            'ticket_id' => 'required',
            'name' => 'required',
            'email' => 'required|email',
            'whatsapp' => 'required'
        ]);

        $token = 'VISCO-' . Str::upper(Str::random(8));
        $path = $request->file('proof_img')->store('proofs', 'public');

        Transaction::create([
            'token' => $token,
            'ticket_id' => $request->ticket_id,
            'name' => $request->name,
            'email' => $request->email,
            'whatsapp' => $request->whatsapp,
            'proof_img' => $path,
            'status' => 'PENDING'
        ]);

        // Langsung redirect ke Thank You Page (Cek Email)
        return redirect()->route('booking.thankyou')->with('name', $request->name);
    }

    public function checkStatus($token) {
        $trx = Transaction::where('token', $token)->firstOrFail();
        return view('verify_ticket', compact('trx'));
    }
}