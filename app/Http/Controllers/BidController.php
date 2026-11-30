<?php

/**
 * =========================================================================
 * QUEST 2: KEAMANAN APLIKASI (APPLICATION SECURITY HARDENING)
 * NAMA    : MUHAMMAD HADIL
 * NIM     : [MASUKKAN_NIM_ANDA_DI_SINI]
 * FOKUS   : MITIGASI XSS & SQLi PADA PENAWARAN (BIDDING)
 * =========================================================================
 */

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Bid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BidController extends Controller
{
    /**
     * Mengajukan penawaran baru untuk sebuah proyek (Developer)
     * Sanitasi proposal mencegah XSS & validasi numeric mencegah SQL Injection
     */
    public function store(Request $request, Project $project)
    {
        if (Auth::user()->role !== 'developer') {
            abort(403, 'Hanya developer yang dapat mengajukan penawaran.');
        }

        if (!$project->isOpen()) {
            return back()->with('error', 'Lelang untuk proyek ini sudah ditutup.');
        }

        $validated = $request->validate([
            'harga' => 'required|numeric|min:1',
            'durasi' => 'required|integer|min:1',
            'proposal' => 'required|string',
        ]);

        $exists = Bid::where('project_id', $project->id)
            ->where('developer_id', Auth::id())
            ->exists();

        if ($exists) {
            return back()->with('error', 'Anda sudah mengajukan penawaran untuk proyek ini.');
        }

        // Sanitasi proposal dari tag HTML / script injection
        $sanitizedProposal = strip_tags($validated['proposal']);

        $project->bids()->create([
            'developer_id' => Auth::id(),
            'harga' => $validated['harga'],
            'durasi' => $validated['durasi'],
            'proposal' => $sanitizedProposal,
        ]);

        return back()->with('success', 'Penawaran berhasil dikirim secara aman.');
    }

    /**
     * Memilih pemenang lelang dan menutup proyek (Klien pemilik proyek)
     * Menggunakan DB::transaction untuk mencegah race condition & menjaga konsistensi state
     */
    public function pickWinner(Request $request, Project $project, Bid $bid)
    {
        if ((int)Auth::id() !== (int)$project->client_id) {
            abort(403, 'Anda bukan pemilik proyek ini.');
        }

        if ($project->status !== 'terbuka') {
            return back()->with('error', 'Proyek sudah ditutup.');
        }

        if ((int)$bid->project_id !== (int)$project->id) {
            return back()->with('error', 'Penawaran tidak valid untuk proyek ini.');
        }

        DB::transaction(function () use ($project, $bid) {
            $bid->update(['is_winner' => true]);
            $project->update(['status' => 'ditutup']);
        });

        return back()->with('success', 'Pemenang lelang telah dipilih dan proyek ditutup.');
    }
}
