@extends('layouts.panel')
@section('title', 'Katalog Buku')

@section('content')
<div class="bg-white rounded-lg shadow p-5">

    <div class="flex flex-wrap justify-between items-center gap-2 mb-4">
        <h2 class="font-bold text-lg">DAFTAR BUKU</h2>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('books.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded text-sm">+ Tambah Buku Baru</a>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-100">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">ISBN</th>
                    <th class="p-3">Judul</th>
                    <th class="p-3">Pengarang</th>
                    <th class="p-3">Stok</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($books as $book)
                <tr class="border-t">
                    <td class="p-3">{{ $books->firstItem() + $loop->index }}</td>
                    <td class="p-3">{{ $book->isbn }}</td>
                    <td class="p-3">{{ $book->judul }}</td>
                    <td class="p-3">{{ $book->pengarang }}</td>
                    <td class="p-3">{{ $book->stok }}</td>
                    <td class="p-3 whitespace-nowrap">

                        {{-- Member: tombol Pinjam --}}
                        @if(auth()->user()->role === 'member')
                            @if($book->stok > 0)
                                <form action="{{ route('loans.store') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="book_id" value="{{ $book->id }}">
                                    <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded text-xs">Pinjam</button>
                                </form>
                            @else
                                <span class="text-red-600 text-xs">Stok habis</span>
                            @endif
                        @endif

                        {{-- Admin: Edit dan Hapus --}}
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('books.edit', $book) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 ml-2">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-4 text-center text-slate-500">Tidak ada data buku.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $books->links() }}</div>
</div>
@endsection