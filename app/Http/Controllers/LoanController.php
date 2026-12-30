<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\User;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index(request $r)
    {
        $user = $r->user();

        $loans = Loan::query(['user', 'book'])

            ->when($user->role !== 'admin', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($r->status, function ($query) use ($r) {
                $query->where('status', $r->status);
            })
            ->when($user->role === 'admin' && $r->q, function ($query) use ($r) {
                $query->whereHas('user', function ($q) use ($r) {
                    $q->where('name', 'like', "%{$r->q}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('loans.index', compact('loans'));
    }
    public function create()
    {
        return view('loans.create', [
            'members' => User::where('role', 'member')->orderBy('name')->get(),
            'books' => Book::where('stok', '>', 0)->orderBy('judul')->get(),
        ]);
    }
    public function store(Request $r)
    {
        $user = $r->user();
        $rules = ['book_id' => 'required|exists:books,id'];
        if ($user->role === 'admin') {
            $rules['user_id'] = 'required|exists:users,id';
        }
        $data = $r->validate($rules);
        $peminjamId = $user->role === 'admin' ? $data['user_id'] : $user->id;

        DB::transaction(function () use ($data, $peminjamId) {
            $book = Book::lockForUpdate()->findOrFail($data['book_id']);

            if ($book->stok < 1) {
                throw ValidationException::withMessages(['book_id' => 'Stok buku habis.']);
            }

            $sudah = Loan::where('user_id', $peminjamId)
                ->where('book_id', $book->id)
                ->where('status', 'dipinjam')
                ->exists();

            if ($sudah) {
                throw ValidationException::withMessages(['book_id' => 'Buku ini masih dalam peminjaman oleh anggota tersebut.']);
            }

            Loan::create([
                'user_id' => $peminjamId,
                'book_id' => $book->id,
                'tanggal_pinjam' => today(),
                'status' => 'dipinjam',
            ]);

            // Kurangi stok buku
            $book->decrement('stok');
        });

        return redirect()->route('loans.index')->with('success', 'Transaksi peminjaman berhasil dibuat.');
    }
    public function giveBack(Loan $loan)
    {
        if ($loan->status === 'kembali') {
            return back()->with('error', 'Buku sudah dikembalikan.');
        }

        DB::transaction(function () use ($loan) {
            $loan->update(['status' => 'kembali']);
            $loan->book->increment('stok');
        });

        return redirect()->route('loans.index')->with('success', 'Pengembalian buku berhasil dicatat.');
    }
}
