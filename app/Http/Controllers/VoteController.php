<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vote;

class VoteController extends Controller
{
    // Halaman input token
    public function index()
    {
        return view('vote.index');
    }

    // Validasi token
    public function checkToken(Request $request)
    {
        $request->validate([
            'token' => 'required|string'
        ]);

        $vote = Vote::where('token', $request->token)
            ->where('used', false)
            ->first();

        if (!$vote) {
            return back()->with('error', 'Token tidak valid atau sudah digunakan.');
        }

        return redirect()->route('vote.show', $vote->token);
    }

    // Halaman pilih paslon
    public function show($token)
    {
        $vote = Vote::where('token', $token)->firstOrFail();

        if ($vote->used) {
            return redirect()->route('vote.index')->with('error', 'Token sudah digunakan.');
        }

        return view('vote.show', compact('vote'));
    }

    // Simpan pilihan
    public function store(Request $request, $token)
    {
        $request->validate([
            'paslon' => 'required|in:1,2'
        ]);

        $vote = Vote::where('token', $token)->firstOrFail();

        if ($vote->used) {
            return redirect()->route('vote.index')->with('error', 'Token sudah digunakan.');
        }

        $vote->update([
            'paslon' => $request->paslon,
            'used' => true
        ]);

        return redirect()->route('vote.thanks');
    }

    // Halaman terima kasih
    public function thanks()
    {
        return view('vote.thanks');
    }
}