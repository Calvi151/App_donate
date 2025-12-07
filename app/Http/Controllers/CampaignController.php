<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campaign;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class CampaignController extends Controller
{
    public function index() {
        $campaigns = Campaign::with('category')->latest()->get();
        return view('campaigns.index', compact('campaigns'));
    }

    public function create() {
        $categories = Category::all();
        return view('campaigns.create', compact('categories'));
    }

    public function store(Request $request) {
        try {
            // Validasi input
            $data = $request->validate([
                'category_id' => 'required|exists:categories,id',
                'title'       => 'required|string|max:255',
                'description' => 'required|string',
                'target_amount' => 'required|integer|min:1',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            // Handle upload gambar
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('campaigns', 'public');
            }

            // Set default values
            $data['current_amount'] = 0;
            $data['status'] = 'active';

            // Simpan ke database
            $campaign = Campaign::create($data);

            // Log untuk debugging
            Log::info('Campaign created successfully', ['campaign_id' => $campaign->id]);

            return redirect()->route('campaigns.index')
                ->with('success', 'Campaign "' . $campaign->title . '" berhasil ditambahkan!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', 'Validasi gagal. Periksa kembali form Anda.');

        } catch (\Exception $e) {
            Log::error('Failed to create campaign', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan campaign: ' . $e->getMessage());
        }
    }

    public function show(Campaign $campaign)
{
    // Load relasi yang diperlukan
    $campaign->load(['category', 'donations.user']);
    
    // Hitung statistik
    $totalDonors = $campaign->donations()->count();
    $avgDonation = $campaign->donations()->avg('amount');
    
    return view('campaigns.show', compact('campaign', 'totalDonors', 'avgDonation'));
}

    public function edit($id) {
        $campaign = Campaign::findOrFail($id);
        $categories = Category::all();
        return view('campaigns.edit', compact('campaign', 'categories'));
    }

    public function update(Request $request, $id) {
        try {
            $campaign = Campaign::findOrFail($id);

            $data = $request->validate([
                'category_id' => 'required|exists:categories,id',
                'title'       => 'required|string|max:255',
                'description' => 'required|string',
                'target_amount' => 'required|integer|min:1',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            if ($request->hasFile('image')) {
                // Hapus gambar lama jika ada
                if ($campaign->image) {
                    Storage::disk('public')->delete($campaign->image);
                }
                $data['image'] = $request->file('image')->store('campaigns', 'public');
            }

            $campaign->update($data);

            return redirect()->route('campaigns.index')
                ->with('success', 'Campaign berhasil diupdate!');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal mengupdate campaign: ' . $e->getMessage());
        }
    }

    public function destroy($id) {
        try {
            $campaign = Campaign::findOrFail($id);
            
            // Hapus gambar jika ada
            if ($campaign->image) {
                Storage::disk('public')->delete($campaign->image);
            }

            $campaign->delete();

            return redirect()->route('campaigns.index')
                ->with('success', 'Campaign berhasil dihapus!');

        } catch (\Exception $e) {
            return back()
                ->with('error', 'Gagal menghapus campaign: ' . $e->getMessage());
        }
    }
}