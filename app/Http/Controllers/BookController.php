<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    private function rules(?Book $book = null): array
    {
        return [
            'isbn'      => ['required', 'string', 'max:20', 'unique:books,isbn' . ($book ? ',' . $book->id : '')],
            'judul'     => ['required', 'string', 'max:255'],
            'pengarang' => ['required', 'string', 'max:255'],
            'stok'      => ['required', 'integer', 'min:0'],
        ];
    }
    
    public function index(Request $request) // Tambahkan parameter Request $request di sini
    {
        $books = Book::query()
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('judul', 'like', "%$v%")->orWhere('pengarang', 'like', "%$v%")->orWhere('isbn', 'like', "%$v%")))
            ->orderBy('judul')->paginate(10)->withQueryString();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.form');
    }

    public function store(Request $request)
    {
        Book::create($request->validate($this->rules()));

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book) 
    {
        return view('books.form', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $book->update($request->validate($this->rules($book)));

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book) 
    {
        if (method_exists($book, 'loans') && $book->loans()->where('status', 'dipinjam')->exists()) {
            return back()->with('error', 'Buku sedang dipinjam, tidak dapat dihapus.');
        }
        
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }
}