<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donation;
use Illuminate\Support\Facades\Auth;

class DonationController extends Controller
{
    public function store(Request $request, $campaignId)
    {
        $request->validate([
            'amount' => 'required|integer'
        ]);

        // Buat donasi
        $donation = Donation::create([
            'user_id'     => Auth::id(),
            'campaign_id' => $campaignId,
            'amount'      => $request->amount
        ]);

        // Redirect ke halaman pembayaran
        return redirect()->route('payments.create', $campaignId);

    }
}
