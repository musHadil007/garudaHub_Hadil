{{--
=========================================================================
QUEST 2: PENGAMANAN STORED XSS PADA DESKRIPSI PROYEK
NAMA    : MUHAMMAD HADIL
NIM     : [MASUKKAN_NIM_ANDA_DI_SINI]
MITIGASI: Output Encoding otomatis menggunakan Blade syntax {{ }}
          (htmlspecialchars dengan flag ENT_QUOTES dan UTF-8)
=========================================================================
--}}
@extends('layouts.app')

@section('title', $project->judul)

@section('content')
<div class="card">
    <h1>
        {{ $project->judul }}
        <span class="badge {{ $project->status === 'terbuka' ? 'open' : 'closed' }}">{{ $project->status }}</span>
    </h1>
    <p class="muted">
        Kategori: <b>{{ $project->kategori }}</b> |
        Klien: <b>{{ $project->client->name }}</b> |
        Budget: Rp {{ number_format($project->budget_min, 0, ',', '.') }} - Rp {{ number_format($project->budget_max, 0, ',', '.') }} |
        Batas lelang: <b>{{ $project->batas_lelang->format('d M Y') }}</b>
    </p>

    {{-- MITIGASI STORED XSS: {{ }} secara otomatis meng-encode semua karakter HTML khusus (&, <, >, ", ') --}}
    <div style="margin-top: 14px; white-space: pre-line;">
        {{ $project->deskripsi }}
    </div>
</div>

<div class="card">
    <h2>Penawaran Masuk ({{ $project->bids->count() }})</h2>
    @if($project->bids->isEmpty())
        <p class="muted">Belum ada penawaran untuk proyek ini.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Developer</th>
                    <th>Harga</th>
                    <th>Durasi</th>
                    <th>Proposal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($project->bids as $bid)
                    <tr class="{{ $bid->is_winner ? 'winner' : '' }}">
                        <td>
                            <b>{{ $bid->developer->name }}</b>
                            @if($bid->is_winner)
                                <span class="badge win" style="margin-left: 6px;">Pemenang Lelang</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($bid->harga, 0, ',', '.') }}</td>
                        <td>{{ $bid->durasi }} hari</td>
                        {{-- Output Encoding juga diterapkan pada proposal penawaran --}}
                        <td style="white-space: pre-line;">{{ $bid->proposal }}</td>
                        <td>
                            @if($isOwner && $project->status === 'terbuka')
                                <form method="POST" action="{{ route('bids.pick', ['project' => $project->id, 'bid' => $bid->id]) }}" onsubmit="return confirm('Pilih penawaran ini sebagai pemenang lelang? Proyek akan ditutup.')">
                                    @csrf
                                    <button type="submit" class="sm">Pilih Pemenang</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@auth
    @if(auth()->user()->isDeveloper())
        <div class="card">
            <h2>Ajukan Penawaran</h2>
            @if(!$project->isOpen())
                <p class="muted">Lelang sudah ditutup atau batas waktu telah lewat; penawaran tidak dapat diajukan.</p>
            @elseif($alreadyBid)
                <p class="muted">Anda sudah mengajukan penawaran untuk proyek ini.</p>
            @else
                <form method="POST" action="{{ route('bids.store', $project->id) }}">
                    @csrf
                    <div class="row">
                        <div>
                            <label for="harga">Harga Penawaran (Rp)</label>
                            <input type="number" id="harga" name="harga" min="1" value="{{ old('harga') }}" required>
                        </div>
                        <div>
                            <label for="durasi">Durasi Pengerjaan (hari)</label>
                            <input type="number" id="durasi" name="durasi" min="1" value="{{ old('durasi') }}" required>
                        </div>
                    </div>
                    <label for="proposal">Proposal / Rencana Solusi</label>
                    <textarea id="proposal" name="proposal" required placeholder="Jelaskan pendekatan teknis, teknologi yang digunakan, serta pengalaman Anda...">{{ old('proposal') }}</textarea>
                    <p style="margin-top: 14px;">
                        <button type="submit">Kirim Penawaran</button>
                    </p>
                </form>
            @endif
        </div>
    @endif
@else
    @if($project->isOpen())
        <div class="card">
            <p><a href="{{ route('login') }}">Masuk</a> sebagai developer untuk mengajukan penawaran pada proyek ini.</p>
        </div>
    @endif
@endauth
@endsection
