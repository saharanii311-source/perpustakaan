@extends('layouts.panel')

@section('content')
<div>
    <h1>{{ isset($book) ? 'Edit Buku' : 'Tambah Buku Baru' }}</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ isset($book) ? route('books.update', $book->id) : route('books.store') }}" method="POST">
        @csrf
        @if(isset($book))
            @method('PUT')
        @endif

        <div>
            <label for="isbn">ISBN</label>
            <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn ?? '') }}" required>
        </div>

        <div>
            <label for="judul">Judul</label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $book->judul ?? '') }}" required>
        </div>

        <div>
            <label for="pengarang">Pengarang</label>
            <input type="text" id="pengarang" name="pengarang" value="{{ old('pengarang', $book->pengarang ?? '') }}" required>
        </div>

        <div>
            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok" value="{{ old('stok', $book->stok ?? 0) }}" min="0" required>
        </div>

        <div>
            <button type="submit">{{ isset($book) ? 'Perbarui' : 'Simpan' }}</button>
            <a href="{{ route('books.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection