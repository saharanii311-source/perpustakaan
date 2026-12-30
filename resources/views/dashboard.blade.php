@extends('layouts.panel')
@section('title', 'Dashboard')

@section('content')
<h1 class="text-2xl font-bold mb-1">PANEL TRANSAKSI & SIRKULASI PEMINJAMAN</h1>
<p class="text-sm font-semibold text-slate-600 mb-3">METRIK SIRKULASI</p>

{{-- 3 KARTU METRIK --}}
<div class="grid sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow p-5 flex items-center gap-4">
        <div class="text-3xl bg-slate-100 rounded p-3">📚</div>
        <div>
            <div class="text-xs text-slate-500 font-semibold">TOTAL JUDUL BUKU</div>
            <div class="text-2xl font-bold">{{ number_format($totalJudulBuku) }}</div>
            <div class="text-xs text-slate-500">Judul</div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-5 flex items-center gap-4">
        <div class="text-3xl bg-slate-100 rounded p-3">📖</div>
        <div>
            <div class="text-xs text-slate-500 font-semibold">BUKU DIPINJAM</div>
            <div class="text-2xl font-bold">{{ number_format($bukuSedangDipinjam) }}</div>
            <div class="text-xs text-slate-500">Buku</div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-5 flex items-center gap-4">
        <div class="text-3xl bg-slate-100 rounded p-3">👤</div>
        <div>
            <div class="text-xs text-slate-500 font-semibold">ANGGOTA AKTIF</div>
            <div class="text-2xl font-bold">{{ number_format($peminjamAktif) }}</div>
            <div class="text-xs text-slate-500">Mahasiswa</div>
        </div>
    </div>
</div>

{{-- TABEL TRANSAKSI AKTIF --}}
<div class="bg-white rounded-lg shadow p-5">
    <div class="flex flex-wrap justify-between items-center gap-2 mb-4">
        <h2 class="font-bold text-lg">TRANSAKSI PEMINJAMAN AKTIF</h2>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('loans.create') }}" class="bg-blue-900 text-white px-4 py-2 rounded text-sm">+ Transaksi Baru</a>
        @endif
    </div>

    <form method="GET" class="flex flex-wrap gap-3 mb-4 text-sm items-center">
        <label>Status:
            <select name="status" onchange="this.form.submit()" class="border rounded px-2 py-1">
                <option value="dipinjam" @selected($status === 'dipinjam')>Dipinjam</option>
                <option value="kembali" @selected($status === 'kembali')>Kembali</option>
            </select>
        </label>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari Peminjam"
               class="border rounded px-3 py-1 ml-auto">
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-100 text-xs text-slate-600">
                <tr>
                    <th class="p-3">NAMA</th>
                    <th class="p-3">JUDUL BUKU</th>
                    <th class="p-3">TGL PINJAM / TENGGAT</th>
                    <th class="p-3">STATUS</th>
                    <th class="p-3">AKSI</th>
                </tr>
            </thead>
            <tbody>
            @forelse($loans as $loan)
                <tr class="border-t">
                    <td class="p-3">
                        <div class="font-semibold">{{ $loan->user->name }}</div>
                        <div class="text-xs text-slate-500">{{ $loan->user->email }}</div>
                    </td>
                    <td class="p-3">{{ $loan->book->judul }}</td>
                    <td class="p-3">
                        {{ $loan->tanggal_pinjam->format('d/m/y') }} - {{ $loan->jatuh_tempo->format('d/m/y') }}
                        @if($loan->status === 'dipinjam' && $loan->hari_terlambat > 0)
                            <div class="text-xs text-red-600">(Denda: Rp {{ number_format($loan->denda, 0, ',', '.') }})</div>
                        @elseif($loan->status === 'dipinjam')
                            <div class="text-xs text-slate-500">(Tenggat: {{ $loan->jatuh_tempo->diffForHumans() }})</div>
                        @endif
                    </td>
                    <td class="p-3">
                        @if($loan->status === 'kembali')
                            <span class="px-2 py-1 rounded text-xs bg-slate-200">Kembali</span>
                        @elseif($loan->hari_terlambat > 0)
                            <span class="px-2 py-1 rounded text-xs bg-red-100 text-red-700">Terlambat</span>
                        @else
                            <span class="px-2 py-1 rounded text-xs bg-green-100 text-green-700">Dipinjam</span>
                        @endif
                    </td>
                    <td class="p-3">
                        @if(auth()->user()->role === 'admin' && $loan->status === 'dipinjam')
                            <form method="POST" action="{{ route('loans.return', $loan) }}"
                                  onsubmit="return confirm('Konfirmasi pengembalian?')">
                                @csrf
                                @method('PATCH')
                                <button class="border border-blue-900 text-blue-900 px-3 py-1 rounded text-xs hover:bg-blue-50">
                                    Confirm Return
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-4 text-center text-slate-500">Tidak ada transaksi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('loans.index') }}" class="inline-block mt-3 text-sm text-blue-900">Lihat semua transaksi &rarr;</a>
</div>
@endsection