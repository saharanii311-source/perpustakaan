@extends('layouts.panel')
@section('title', auth()->user()->isAdmin() ? 'Panel Transaksi & Sirkulasi' : 'Riwayat Peminjaman Saya')

@section('content')
<div class="bg-white rounded shadow p-4">
  <div class="flex flex-wrap justify-between gap-2 mb-3">
    <form method="GET" class="flex flex-wrap gap-2 text-sm">
      <select name="status" class="border rounded px-2 py-1">
        <option value="">Semua Status</option>
        <option value="dipinjam" @selected(request('status') == 'dipinjam')>Dipinjam</option>
        <option value="kembali" @selected(request('status') == 'kembali')>Kembali</option>
      </select>
      @if(auth()->user()->isAdmin())
        <input name="q" value="{{ request('q') }}" placeholder="Cari peminjam..." class="border rounded px-2 py-1">
      @endif
      <button class="bg-slate-700 text-white px-3 rounded">Filter</button>
    </form>
    @if(auth()->user()->isAdmin())
      <a href="{{ route('loans.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded text-sm">+ Transaksi Baru</a>
    @endif
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="bg-slate-100">
        <tr>
          <th class="p-2">Peminjam</th>
          <th class="p-2">Judul Buku</th>
          <th class="p-2">Tgl Pinjam / Tenggat</th>
          <th class="p-2">Status</th>
          <th class="p-2">Denda</th>
          <th class="p-2">Aksi</th>
        </tr>
      </thead>
      <tbody>
      @forelse($loans as $l)
        <tr class="border-t">
          <td class="p-2">{{ $l->user->name }}</td>
          <td class="p-2">{{ $l->book->judul }}</td>
          <td class="p-2">
            {{ $l->tanggal_pinjam->format('d/m/y') }} - {{ $l->jatuh_tempo->format('d/m/y') }}
            @if($l->tanggal_kembali)
              <div class="text-xs text-slate-500">Kembali: {{ $l->tanggal_kembali->format('d/m/y') }}</div>
            @endif
          </td>
          <td class="p-2">
            @if($l->status === 'kembali')
              <span class="px-2 py-0.5 rounded text-xs bg-slate-200">Kembali</span>
            @elseif($l->hari_terlambat > 0)
              <span class="px-2 py-0.5 rounded text-xs bg-red-100 text-red-700">Terlambat</span>
            @else
              <span class="px-2 py-0.5 rounded text-xs bg-green-100 text-green-700">Dipinjam</span>
            @endif
          </td>
          <td class="p-2">{{ $l->denda > 0 ? 'Rp '.number_format($l->denda, 0, ',', '.') : '-' }}</td>
          <td class="p-2">
            @if(auth()->user()->isAdmin() && $l->status === 'dipinjam')
              <form method="POST" action="{{ route('loans.return', $l) }}" onsubmit="return confirm('Konfirmasi pengembalian?')">
                @csrf
                @method('PATCH')
                <button class="bg-blue-600 text-white px-3 py-1 rounded">Kembalikan Buku</button>
              </form>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="p-4 text-center text-slate-500">Belum ada transaksi.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $loans->links() }}</div>
</div>
@endsection