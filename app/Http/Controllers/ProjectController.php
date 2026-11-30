<?php

/**
 * =========================================================================
 * QUEST 2: KEAMANAN APLIKASI (APPLICATION SECURITY HARDENING)
 * NAMA    : MUHAMMAD HADIL
 * NIM     : [MASUKKAN_NIM_ANDA_DI_SINI]
 * FOKUS   : MITIGASI SQL INJECTION, STORED XSS, CSRF, & SESSION MANAGEMENT
 * =========================================================================
 */

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Menampilkan daftar semua proyek dengan pencarian.
     * MITIGASI SQL INJECTION: Menggunakan Parameter Binding / Eloquent Query Builder (PDO Prepared Statements)
     */
    public function index(Request $request)
    {
        $search = trim((string)$request->input('q'));

        $projects = Project::with(['client', 'bids'])
            ->withCount('bids')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                      ->orWhere('kategori', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('projects.index', compact('projects', 'search'));
    }

    /**
     * Menampilkan detail satu proyek beserta penawarannya.
     * MITIGASI STORED XSS: Output di-encode secara otomatis oleh Blade {{ }} (htmlspecialchars)
     */
    public function show($id)
    {
        // Eloquent findOrFail aman dari SQL Injection
        $project = Project::with(['client', 'bids.developer'])->findOrFail($id);
        $user = Auth::user();

        $isOwner = $user && $user->role === 'klien' && (int)$user->id === (int)$project->client_id;
        $alreadyBid = false;

        if ($user && $user->role === 'developer') {
            $alreadyBid = $project->bids->contains('developer_id', $user->id);
        }

        return view('projects.show', compact('project', 'isOwner', 'alreadyBid'));
    }

    /**
     * Menampilkan formulir pasang proyek (hanya klien).
     */
    public function create()
    {
        if (Auth::user()->role !== 'klien') {
            abort(403, 'Hanya klien yang dapat memasang proyek.');
        }

        return view('projects.create');
    }

    /**
     * Menyimpan proyek baru ke database.
     * MITIGASI STORED XSS & INPUT SANITIZATION:
     * - Validasi tipe data ketat
     * - Sanitasi tag HTML berbahaya menggunakan strip_tags()
     * - Parameter binding otomatis oleh Eloquent create()
     */
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'klien') {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string|max:50',
            'budget_min' => 'required|numeric|min:0',
            'budget_max' => 'required|numeric|gte:budget_min',
            'batas_lelang' => 'required|date|after_or_equal:today',
        ], [
            'budget_max.gte' => 'Budget maksimum harus lebih besar atau sama dengan budget minimum.',
            'batas_lelang.after_or_equal' => 'Batas lelang harus tanggal hari ini atau yang akan datang.',
        ]);

        // Sanitasi input teks dari injeksi tag skrip / payload XSS
        $validated['judul'] = strip_tags($validated['judul']);
        $validated['kategori'] = strip_tags($validated['kategori']);
        $validated['deskripsi'] = strip_tags($validated['deskripsi']);

        Auth::user()->projects()->create($validated);

        return redirect()->route('dashboard')->with('success', 'Proyek berhasil dipasang secara aman.');
    }
}
