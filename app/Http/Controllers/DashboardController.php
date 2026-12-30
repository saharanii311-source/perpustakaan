<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $totalJudulBuku     = Book::count();
        $bukuSedangDipinjam = Loan::where('status', 'dipinjam')->count();
        $peminjamAktif      = Loan::where('status', 'dipinjam')->distinct('user_id')->count('user_id');

        $status = $request->status ?: 'dipinjam';

        $loans = Loan::with(['user', 'book'])
            ->when($user->role !== 'admin', fn ($q) => $q->where('user_id', $user->id))
            ->where('status', $status)
            ->when($request->q, fn ($q, $v) => $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%$v%")))
            ->latest()->take(10)->get();

        return view('dashboard', compact(
            'totalJudulBuku', 'bukuSedangDipinjam', 'peminjamAktif', 'loans', 'status'
        ));
    }
}