<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vote;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    // Halaman perolehan suara
    public function suara()
    {
        $paslon1 = Vote::where('paslon', 1)->count();
        $paslon2 = Vote::where('paslon', 2)->count();

        return view('admin.suara', compact('paslon1', 'paslon2'));
    }

    // Halaman token
    public function tokens()
    {
        $tokens = Vote::pluck('token')->filter(); // hanya token yang tidak null
        return view('admin.tokens', compact('tokens'));
    }

    // Generate token sesuai jumlah input
    public function generateToken(Request $request)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1'
        ]);

        for ($i = 0; $i < $request->jumlah; $i++) {
            $token = strtoupper(Str::random(6));
            Vote::create(['token' => $token]);
        }

        return back()->with('success', 'Token berhasil dibuat.');
    }

    // Hapus semua token
    public function deleteAllTokens()
    {
        Vote::truncate(); // hapus semua data dari tabel votes
        return back()->with('success', 'Semua token berhasil dihapus.');
    }

    // Download semua token ke CSV
    public function downloadTokens()
    {
        $tokens = Vote::pluck('token')->filter();

        $response = new StreamedResponse(function () use ($tokens) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Token']); // header CSV
            foreach ($tokens as $token) {
                fputcsv($handle, [$token]);
            }
            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="tokens.csv"');

        return $response;
    }
}