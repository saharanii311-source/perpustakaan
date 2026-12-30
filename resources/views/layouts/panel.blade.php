<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Perpustakaan Digital Kampus')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
<div class="min-h-screen md:flex">

    {{-- SIDEBAR --}}
    <aside class="md:w-56 bg-white border-r p-4">
        <div class="font-bold text-sm leading-tight mb-6">📖 PERPUSTAKAAN<br>DIGITAL KAMPUS</div>
        <p class="text-xs text-slate-500 mb-2">NAVIGASI</p>
        <nav class="space-y-1 text-sm">
            <a href="{{ route('dashboard') }}"
               class="block px-3 py-2 rounded {{ request()->routeIs('dashboard') ? 'bg-blue-900 text-white' : 'hover:bg-slate-100' }}">Dashboard</a>
            <a href="{{ route('books.index') }}"
               class="block px-3 py-2 rounded {{ request()->routeIs('books.*') ? 'bg-blue-900 text-white' : 'hover:bg-slate-100' }}">Katalog</a>
            <a href="{{ route('loans.index') }}"
               class="block px-3 py-2 rounded {{ request()->routeIs('loans.*') ? 'bg-blue-900 text-white' : 'hover:bg-slate-100' }}">Peminjaman</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded hover:bg-slate-100">Keluar</button>
            </form>
        </nav>
    </aside>

    {{-- KONTEN --}}
    <div class="flex-1 min-w-0">
        <header class="bg-white border-b px-6 py-3 flex flex-wrap justify-between items-center gap-2">
            <form method="GET" action="{{ route('books.index') }}" class="flex">
                <input type="text" name="q" placeholder="Cari judul/pengarang..."
                       class="border rounded-l px-3 py-1.5 text-sm w-64">
                <button class="bg-blue-900 text-white px-3 rounded-r text-sm">Cari</button>
            </form>
            <div class="text-sm">
                {{ auth()->user()->name }}
                <span class="text-xs bg-slate-200 rounded px-2 py-0.5">{{ auth()->user()->role }}</span>
            </div>
        </header>

        <main class="p-6">
            @if(session('success'))
                <div class="mb-4 rounded bg-green-100 text-green-800 px-4 py-2 text-sm">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 rounded bg-red-100 text-red-800 px-4 py-2 text-sm">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-4 rounded bg-red-100 text-red-800 px-4 py-2 text-sm">
                    <ul class="list-disc ml-5">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>