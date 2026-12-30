<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@battle.com',
        ], ['name' => 'Perpustakaan Demo', 'password' => bcrypt('password'), 'role' => 'admin']);
        $budi = User::updateOrCreate([
            'email' => 'budi@battle.com',
        ], ['name' => 'Budi S.', 'password' => bcrypt('password'), 'role' => 'member']);
        $ani = User::updateOrCreate([
            'email' => 'ani@battle.com',
        ], ['name' => 'Ani M.', 'password' => bcrypt('password'), 'role' => 'member']);

        $books = [
            ['9786020000001', 'Pemrograman Web Laravel', 'Budi Raharjo', 5],
            ['9786020000002', 'Struktur Data C++', 'Rinaldi Munir', 4],
            ['9786020000003', 'Basis Data Lanjut', 'Fathansyah', 6],
            ['9786020000004', 'Jaringan Komputer', 'Andrew Tanenbaum', 3],
            ['9786020000005', 'Algoritma dan Pemrograman', 'Inggriani Liem', 8],
            ['9786020000006', 'Rekayasa Perangkat Lunak', 'Roger Pressman', 4],
        ];
        foreach ($books as [$isbn, $judul, $pengarang, $stok]) {
            Book::updateOrCreate(['isbn' => $isbn], compact('judul', 'pengarang', 'stok'));
        }

        $b1 = Book::where('isbn', '9786020000001')->first();
        $b2 = Book::where('isbn', '9786020000002')->first();
        Loan::create(['user_id' => $budi->id, 'book_id' => $b1->id, 'tanggal_pinjam' => now()->subDays(5), 'status' => 'dipinjam']);
        Loan::create(['user_id' => $ani->id, 'book_id' => $b2->id, 'tanggal_pinjam' => now()->subDays(17), 'status' => 'dipinjam']); // terlambat
        $b1->decrement('stok');
        $b2->decrement('stok');

    }
}
