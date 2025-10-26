<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name') }} | Sistem Peminjaman Buku Sekolah</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/02b1edd5b5.js" crossorigin="anonymous"></script>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:wght@300;400;600&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <style>
    :root {
      --dominant: #DFCAB5;
      --red: #AC342C;
      --gold: #C6A676;
      --leaf: #7C5F45;
      --text-dark: #3E2F2E;
    }
    body { font-family: 'Poppins', sans-serif; }
  </style>
</head>

<body class="bg-[--dominant] text-[--text-dark]">

<!-- Mobile Sidebar Controls -->
<button data-sidebar-toggle class="lg:hidden fixed top-4 left-4 z-50 inline-flex items-center justify-center w-12 h-12 rounded-full bg-white/90 shadow-lg border border-[--gold]/60 text-[--red] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[--red]" aria-controls="sidebar" aria-expanded="false">
  <span class="material-symbols-rounded text-3xl">menu</span>
  <span class="sr-only">Open navigation</span>
</button>
<div id="sidebarOverlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"></div>

<!-- Sidebar Navigation -->
<aside id="sidebar" class="fixed left-0 top-0 h-screen w-72 bg-[--dominant] shadow-lg z-40 overflow-y-auto transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
    <div class="p-6 pt-10">
        <!-- Brand -->
        <div class="flex items-center justify-between mb-8">
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group">
                <div class="w-12 h-12 rounded-full bg-[#AC342C] flex items-center justify-center text-white font-bold text-xl">
                    <i class="fa-solid fa-book"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-[#AC342C] tracking-widest">LIBRARY</p>
                    <p class="text-sm font-bold bg-gradient-to-r from-[#AC342C] to-[#7C5F45] bg-clip-text text-transparent">
                        {{ config('app.name') }}
                    </p>
                </div>
            </a>
            <button data-sidebar-toggle class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/90 border border-[--gold]/60 text-[--leaf] shadow" aria-label="Close navigation">
                <span class="material-symbols-rounded text-2xl">close</span>
            </button>
        </div>

        <!-- Menu -->
        <nav class="space-y-2 mb-8">
            <p class="text-xs font-semibold text-[#7C5F45]/70 tracking-widest px-4 mb-4">MENU</p>

            <a href="#hero" class="flex items-center gap-3 px-4 py-3 rounded-lg text-[#3E2F2E] hover:bg-[#E8D7C1] hover:text-[#AC342C] transition font-medium">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-[#C6A676] to-[#AC342C] flex items-center justify-center text-white">
                    <i class="fa-solid fa-compass text-sm"></i>
                </div>
                <span>Discover</span>
            </a>

            <a href="#katalog" class="flex items-center gap-3 px-4 py-3 rounded-lg text-[#3E2F2E] hover:bg-[#E8D7C1] hover:text-[#AC342C] transition font-medium">
                <i class="fa-solid fa-th text-[#7C5F45] text-lg"></i>
                <span>Katalog</span>
            </a>

        </nav>

        <hr class="border-[#E1CDB0] my-6">

        <!-- Auth Section -->
        <div class="mt-[14rem] space-y-2">
            @auth
                <div class="px-4 py-3 rounded-lg bg-gradient-to-r from-[#ffffff] shadow-sm to-[#f6e3cb] border border-[#E1CDB0] mb-4">
                    <p class="text-xs text-[#7C5F45]/70 mb-2">Logged in as</p>
                    <p class="font-semibold text-[#3E2F2E] text-sm">{{ auth()->user()->name }}</p>
                </div>
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.books.index') }}" 
                   class="w-full px-4 py-2 rounded-lg font-semibold text-white bg-gradient-to-r from-[#7C5F45] to-[#AC342C] hover:shadow-lg transition text-center text-sm">
                    Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-[#3E2F2E] hover:bg-[#F2DDC6] hover:text-[#AC342C] transition font-medium">
                        <i class="fa-solid fa-sign-out-alt text-[#7C5F45] text-lg"></i>
                        <span>Log out</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" 
                   class="w-full px-4 py-2 rounded-lg font-semibold text-[#3E2F2E] border-2 border-[#C6A676] hover:border-[#AC342C] transition text-center text-sm mr-2">
                    Masuk
                </a>
                <a href="{{ route('register') }}" 
                   class="w-full px-4 py-2 rounded-lg font-semibold text-white bg-gradient-to-r from-[#C6A676] to-[#AC342C] hover:shadow-lg transition text-center text-sm">
                    Daftar
                </a>
            @endauth
        </div>
    </div>
</aside>

<main class="transition-[margin] duration-300 lg:ml-72">
  <section id="hero" class=" relative overflow-hidden bg-gradient-to-br from-[--dominant] via-white to-[--gold]/10 pt-[11rem] pb-[7rem]">
    <div class="fixed top-7 right-6 flex items-center gap-4 z-30">
      @auth
      <div class="flex items-center gap-3 px-4 py-2 rounded-full bg-white shadow-md border border-[--gold]/40">
        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[--red] to-[--gold] flex items-center justify-center text-white text-sm font-bold">
          {{ substr(auth()->user()->name, 0, 1) }}
        </div>
        <span class="text-sm font-semibold text-[--text-dark]">{{ auth()->user()->name }}</span>
      </div>
      @endauth
    </div>

    <div class="max-w-6xl mx-auto px-6 relative z-10">
      <div class="grid lg:grid-cols-2 gap-12 items-center">
        <div class="space-y-8">
          <span class="px-4 py-2 rounded-full bg-[--gold]/30 text-[--red] font-semibold text-sm inline-block">
            ✨ Perpustakaan Digital
          </span>

          <h1 class="text-5xl lg:text-6xl font-bold leading-tight mb-4">
            <span class="bg-gradient-to-r from-[--red] to-[--gold] bg-clip-text text-transparent">Discover</span>
          </h1>
          <p class="text-xl text-[--text-dark]/80 leading-relaxed">
            Jelajahi koleksi buku terlengkap sekolah kami. Cari, baca ringkasan, dan pinjam buku favorit dalam sekali klik.
          </p>

          <form method="GET" action="{{ route('landing') }}" class="flex gap-3">
            <div class="flex-1 relative">
              <select name="category" class="absolute left-4 top-1/2 -translate-y-1/2 bg-transparent border-none focus:outline-none font-medium text-[--text-dark] text-sm">
                <option value="">All Categories</option>
                @foreach ($categories as $categoryOption)
                <option value="{{ $categoryOption }}" @selected($categoryOption === $activeCategory)>
                  {{ $categoryOption }}
                </option>
                @endforeach
              </select>
              <input type="text" name="q" value="{{ $search }}" placeholder="find the book you like ..." class="w-full pl-40 pr-4 py-3 rounded-full border-2 border-[--gold]/40 focus:border-[--red] focus:outline-none transition bg-white">
            </div>
            <button type="submit" class="px-8 py-3 rounded-full font-semibold text-white bg-gradient-to-r from-[--red] to-[--gold] hover:shadow-lg transition">
              Search
            </button>
          </form>

          <div class="flex flex-wrap gap-4 pt-4">
            <a href="#katalog" class="px-6 py-3 rounded-full font-semibold text-white bg-gradient-to-r from-[--red] to-[--gold] hover:shadow-lg hover:scale-105 transition inline-flex items-center gap-2">
              <i class="fa-solid fa-search"></i> Jelajahi Katalog
            </a>
          </div>
        </div>

        <div class="hidden lg:flex items-center justify-center">
          <div class="relative w-full h-96">
            <div class="absolute top-0 left-0 w-40 h-56 bg-gradient-to-br from-[--gold]/40 to-[--dominant] rounded-2xl shadow-xl transform -rotate-6 hover:scale-105 transition overflow-hidden">
              @if ($books->count() > 0 && $books[0]->cover_image_path)
              <img src="{{ asset('storage/' . $books[0]->cover_image_path) }}" class="w-full h-full object-cover">
              @else
              <div class="w-full h-full flex items-center justify-center text-6xl">📕</div>
              @endif
            </div>
            <div class="absolute top-8 left-1/2 -translate-x-1/2 w-40 h-56 bg-gradient-to-br from-[--red]/20 to-[--gold]/40 rounded-2xl shadow-2xl hover:scale-110 transition overflow-hidden z-10">
              @if ($books->count() > 1 && $books[1]->cover_image_path)
              <img src="{{ asset('storage/' . $books[1]->cover_image_path) }}" class="w-full h-full object-cover">
              @else
              <div class="w-full h-full flex items-center justify-center text-6xl">📗</div>
              @endif
            </div>
            <div class="absolute top-0 right-0 w-40 h-56 bg-gradient-to-br from-[--gold]/40 to-[--red]/20 rounded-2xl shadow-xl transform rotate-6 hover:scale-105 transition overflow-hidden">
              @if ($books->count() > 2 && $books[2]->cover_image_path)
              <img src="{{ asset('storage/' . $books[2]->cover_image_path) }}" class="w-full h-full object-cover">
              @else
              <div class="w-full h-full flex items-center justify-center text-6xl">📙</div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>




    <section id="katalog" class=" bg-gradient-to-bl from-[--dominant] via-white to-[--gold]/10 pt-[11rem] pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-12 text-center">
                <p  class="text-black font-semibold text-sm tracking-widest mb-2">KOLEKSI KAMI</p>
                <h2 class="text-3xl md:text-4xl font-bold text-[--red] mb-4">Temukan Bahan Bacaan Pilihan</h2>
                <p class="text-gray-600">Menampilkan {{ $books->count() }} dari {{ $books->total() }} koleksi yang siap dipinjam.</p>
            </div>

            <!-- Search & Filter -->
            <form method="GET" action="{{ route('landing') }}" class="mb-12">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1 relative">
                        <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul atau penulis..." 
                               class="w-full px-6 py-3 rounded-full border-2 border-gray-200 focus:border-[--red] focus:outline-none transition">
                        <i class="fa-solid fa-search absolute right-4 top-3.5 text-gray-400"></i>
                    </div>
                    <select name="category" class="px-6 py-3 rounded-full border-2 border-gray-200 focus:border-[--red] focus:outline-none transition font-medium">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $categoryOption)
                            <option value="{{ $categoryOption }}" @selected($categoryOption === $activeCategory)>
                                {{ $categoryOption }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-8 py-3 rounded-full font-semibold text-white bg-[--red] hover:shadow-lg transition">
                        Terapkan
                    </button>
                </div>
            </form>

            <!-- Books Grid -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($books as $book)
                    <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition duration-300 transform hover:-translate-y-2">
                        <!-- Book Cover -->
                        <div class="relative h-64 bg-gradient-to-br from-pink-100 to-green-100 overflow-hidden">
                            @if ($book->cover_image_path)
                                <img src="{{ asset('storage/' . $book->cover_image_path) }}" alt="{{ $book->title }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-6xl">📕</div>
                            @endif
                            <!-- Category Badge -->
                            <div class="absolute top-4 left-4 px-3 py-1 rounded-full bg-white/90 backdrop-blur text-xs font-bold text-pink-500">
                                {{ $book->category }}
                            </div>
                        </div>

                        <!-- Book Info -->
                        <div class="flex h-full flex-col p-6">
                            <h3 class="text-lg font-bold text-dusk mb-1 line-clamp-2">{{ $book->title }}</h3>
                            <p class="text-sm font-medium text-dusk/60 mb-3">{{ $book->author ?? 'Penulis tidak diketahui' }}</p>

                            <p class="text-sm text-dusk/70 line-clamp-3">
                                {{ \Illuminate\Support\Str::limit($book->description, 120) }}
                            </p>

                            <div class="mt-6 space-y-4">
                                <!-- Stock & Date -->
                                <div class="flex items-center justify-between border-b border-sand pb-4 text-xs text-dusk/60">
                                    <span class="font-semibold">
                                        <i class="fa-solid fa-box text-forest"></i> Stok: {{ $book->quantity }}
                                    </span>
                                    <span>
                                        <i class="fa-solid fa-calendar text-rose-500"></i> {{ optional($book->updated_at)->translatedFormat('d M Y') }}
                                    </span>
                                </div>

                                <!-- Actions -->
                                <div class="flex gap-2">
                                    <a href="{{ route('landing.books.show', $book) }}"
                                       class="flex-1 rounded-full bg-eggshell px-3 py-2 text-center text-sm font-semibold text-dusk transition hover:bg-rose-100 hover:text-rose-500">
                                        <i class="fa-solid fa-info-circle"></i> Info
                                    </a>
                                    @auth
                                        @if (auth()->user()->isStudent())
                                            <a href="{{ route('student.books.show', $book) }}"
                                               class="flex-1 rounded-full bg-gradient-to-r from-rose-400 to-rose-500 px-3 py-2 text-center text-sm font-semibold text-white transition hover:shadow-lg">
                                                <i class="fa-solid fa-book"></i> Pinjam
                                            </a>
                                        @else
                                            <a href="{{ route('admin.books.edit', $book) }}"
                                               class="flex-1 rounded-full bg-gradient-to-r from-forest to-mint-600 px-3 py-2 text-center text-sm font-semibold text-white transition hover:shadow-lg">
                                                <i class="fa-solid fa-pen"></i> Kelola
                                            </a>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}"
                                           class="flex-1 rounded-full bg-gradient-to-r from-rose-400 to-rose-500 px-3 py-2 text-center text-sm font-semibold text-white transition hover:shadow-lg">
                                            <i class="fa-solid fa-book"></i> Pinjam
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-lg text-gray-500">Belum ada buku yang sesuai dengan pencarianmu.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $books->links() }}
            </div>
        </div>
</section>
    
       <footer class=" bg-gradient-to-br from-[--dominant] via-white to-[--gold]/10 py-6">
            <div class="mx-auto flex max-w-7xl flex-col gap-3 px-6 text-xs text-dusk/60 md:flex-row md:items-center md:justify-between">
                <p>&copy; {{ now()->year }} {{ config('app.name') }} Library Platform. All rights reserved.</p>
                <p class="uppercase tracking-[0.35em] text-dusk/40">Modern tools for connected libraries.</p>
            </div>
        </footer>
</main>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggleButtons = document.querySelectorAll('[data-sidebar-toggle]');

    if (!sidebar || toggleButtons.length === 0) {
      return;
    }

    const body = document.body;

    const openSidebar = () => {
      sidebar.classList.remove('-translate-x-full');
      overlay?.classList.remove('hidden');
      toggleButtons.forEach((btn) => btn.setAttribute('aria-expanded', 'true'));
      body.classList.add('overflow-hidden');
    };

    const closeSidebar = () => {
      sidebar.classList.add('-translate-x-full');
      overlay?.classList.add('hidden');
      toggleButtons.forEach((btn) => btn.setAttribute('aria-expanded', 'false'));
      body.classList.remove('overflow-hidden');
    };

    toggleButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const isClosed = sidebar.classList.contains('-translate-x-full');
        if (isClosed) {
          openSidebar();
        } else {
          closeSidebar();
        }
      });
    });

    overlay?.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        closeSidebar();
      }
    });

    window.addEventListener('resize', () => {
      if (window.innerWidth >= 1024) {
        closeSidebar();
      }
    });
  });
</script>

</body>
</html>
