@extends('layouts.panel')
@section('title', 'Transaksi Peminjaman Baru')

@section('content')
<div class="bg-white rounded shadow p-6 max-w-xl">
    <form method="POST" action="{{ route('loans.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Anggota</label>
            <select name="user_id" class="w-full border rounded px-3 py-2 text-sm">
                <option value="">-- Pilih anggota --</option>
                @foreach($members as $m)
                    <option value="{{ $m->id }}" @selected(old('user_id') == $m->id)>{{ $m->name }} ({{ $m->email }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Buku</label>
            <select name="book_id" class="w-full border rounded px-3 py-2 text-sm">
                <option value="">-- Pilih buku --</option>
                @foreach($books as $b)
                    <option value="{{ $b->id }}" @selected(old('book_id') == $b->id)>{{ $b->judul }} (stok {{ $b->stok }})</option>
                @endforeach
            </select>
        </div>
        <p class="text-xs text-slate-500">Tanggal pinjam otomatis hari ini. Batas pengembalian 7 hari.</p>
        <div class="flex gap-2">
            <button class="bg-blue-600 text-white px-4 py-2 rounded text-sm">Simpan</button>
            <a href="{{ route('loans.index') }}" class="px-4 py-2 rounded border text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection