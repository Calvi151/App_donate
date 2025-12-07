<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Campaign
        $totalCampaign = Campaign::count();

        // Total Donasi (jumlah rupiah)
        $totalDonasi = Donation::sum('amount');

        // Donasi Terakhir (donasi paling baru)
        $donasiTerakhir = Donation::latest()->first()?->amount ?? 0;

        // Campaign Aktif dengan relasi
        $campaigns = Campaign::where('status', 'active')
            ->with(['category', 'donations'])
            ->get();

        return view('dashboard', compact(
            'totalCampaign',
            'totalDonasi',
            'donasiTerakhir',
            'campaigns'
        ));
    }
}