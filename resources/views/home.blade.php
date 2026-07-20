<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blog Pribadi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Fraunces', serif; }
    </style>
</head>
<body class="bg-stone-50 text-stone-800">

    <nav class="border-b border-stone-200 bg-white">
        <div class="max-w-5xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="font-display text-2xl font-semibold text-stone-900">Blog Pribadi</a>
            <div class="text-sm">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-indigo-600 font-medium hover:text-indigo-700">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-stone-600 hover:text-stone-900 mr-5">Masuk</a>
                    <a href="{{ route('register') }}" class="text-indigo-600 font-medium hover:text-indigo-700">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <header class="max-w-5xl mx-auto px-4 pt-12 pb-8">
        <p class="text-sm font-medium text-indigo-600 mb-2">Tulisan santai, kadang serius, kadang absurd</p>
        <h1 class="font-display text-4xl sm:text-5xl font-semibold text-stone-900 leading-tight">
            Cerita, opini, dan hal-hal random dari kepala Maulida.
        </h1>
    </header>

    <div class="max-w-5xl mx-auto px-4 pb-16">

        <form action="{{ route('home') }}" method="GET" class="flex flex-col sm:flex-row gap-3 mb-10 bg-white border border-stone-200 rounded-xl p-3">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul artikel..." class="flex-1 border-0 focus:ring-0 text-stone-800 placeholder-stone-400">
            <select name="category" class="border border-stone-200 rounded-lg px-3 py-2 text-sm text-stone-700">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition">Cari</button>
        </form>

        <div class="grid gap-5">
            @forelse ($articles as $article)
                <a href="{{ route('article.show', $article) }}" class="group flex flex-col sm:flex-row gap-5 bg-white border border-stone-200 rounded-xl p-5 hover:border-indigo-200 hover:shadow-sm transition">
                    @if ($article->thumbnail)
                        <img src="{{ asset('storage/' . $article->thumbnail) }}" class="w-full sm:w-36 h-36 object-cover rounded-lg flex-shrink-0">
                    @else
                        <div class="w-full sm:w-36 h-36 bg-stone-100 rounded-lg flex items-center justify-center text-stone-300 text-xs flex-shrink-0">Tanpa gambar</div>
                    @endif
                    <div class="flex-1">
                        <span class="inline-block text-xs font-medium text-amber-700 bg-amber-100 px-2 py-0.5 rounded-full mb-2">{{ $article->category->name }}</span>
                        <h2 class="font-display text-xl font-semibold text-stone-900 group-hover:text-indigo-600 transition">{{ $article->title }}</h2>
                        <p class="text-sm text-stone-500 mt-1">Oleh {{ $article->user->name }} · {{ $article->created_at->format('d M Y') }}</p>
                        <p class="text-stone-600 mt-2 text-sm leading-relaxed">{{ substr(strip_tags($article->content), 0, 140) }}...</p>
                    </div>
                </a>
            @empty
                <div class="text-center py-16 bg-white border border-dashed border-stone-300 rounded-xl">
                    <p class="text-stone-500">Belum ada artikel yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $articles->links() }}
        </div>

    </div>

</body>
</html>