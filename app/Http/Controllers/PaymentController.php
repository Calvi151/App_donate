<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;


class PaymentController extends Controller
{
    public function create($campaign_id)
{
    $campaign = Campaign::findOrFail($campaign_id);
    return view('payments.create', compact('campaign'));
}


    public function store(Request $request)
    {
        $request->validate([
            'campaign_id' => 'required|exists:campaigns,id',
            'amount' => 'required|numeric|min:10000',
            'method' => 'required|in:bank_transfer,e_wallet,credit_card'
        ], [
            'amount.min' => 'Minimal donasi adalah Rp 10.000',
            'method.required' => 'Silakan pilih metode pembayaran',
        ]);

        // Buat donation dulu
        $donation = Donation::create([
            'user_id' => Auth::id(),
            'campaign_id' => $request->campaign_id,
            'amount' => $request->amount,
            'message' => $request->message ?? null,
            'is_anonymous' => $request->is_anonymous ?? false,
        ]);

        // Kemudian buat payment
        $payment = Payment::create([
            'donation_id' => $donation->id,
            'method' => $request->method,
            'payment_code' => strtoupper(uniqid('PAY-')),
            'status' => 'pending'
        ]);

        // Update current_amount di campaign
        $campaign = Campaign::findOrFail($request->campaign_id);
        $campaign->updateCurrentAmount();

        // Redirect kembali ke halaman payment dengan success message dan campaign_id
        return redirect()->route('payments.create', ['campaign_id' => $request->campaign_id])
            ->with('success', 'Kode Pembayaran: ' . $payment->payment_code);
    }
}