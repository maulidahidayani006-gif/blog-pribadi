<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $article->title }} - Blog Pribadi</title>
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
        <div class="max-w-3xl mx-auto px-4 py-4 flex justify-between items-center">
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

    <div class="max-w-3xl mx-auto px-4 py-10">

        <a href="{{ route('home') }}" class="text-sm text-indigo-600 hover:text-indigo-700">&larr; Kembali ke Beranda</a>

        <article class="bg-white border border-stone-200 rounded-xl p-6 sm:p-8 mt-4">

            @if ($article->thumbnail)
                <img src="{{ asset('storage/' . $article->thumbnail) }}" class="w-full h-64 object-cover rounded-lg mb-6">
            @endif

            <span class="inline-block text-xs font-medium text-amber-700 bg-amber-100 px-2 py-0.5 rounded-full mb-3">{{ $article->category->name }}</span>

            <h1 class="font-display text-3xl font-semibold text-stone-900 leading-tight">{{ $article->title }}</h1>

            <div class="flex items-center gap-2 mt-2 mb-6">
                @if ($article->user->avatar)
                    <img src="{{ asset('storage/' . $article->user->avatar) }}" class="w-6 h-6 rounded-full object-cover">
                @else
                    <div class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-700 text-xs font-semibold flex items-center justify-center">
                        {{ strtoupper(substr($article->user->name, 0, 1)) }}
                    </div>
                @endif
                <p class="text-sm text-stone-500">Oleh {{ $article->user->name }} · {{ $article->created_at->format('d M Y') }}</p>
            </div>

            <div class="text-stone-700 whitespace-pre-line leading-relaxed">{{ $article->content }}</div>

        </article>

        <div class="bg-white border border-stone-200 rounded-xl p-6 sm:p-8 mt-6">

            <h2 class="font-display text-lg font-semibold text-stone-900 mb-5">
                Komentar ({{ $article->comments->count() }})
            </h2>

            @if (session('success'))
                <div class="mb-5 p-3 bg-green-50 text-green-700 border border-green-200 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('comments.store', $article) }}" method="POST" class="mb-8 space-y-3">
                @csrf

                <div>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama kamu" class="w-full border border-stone-200 rounded-lg p-2.5 text-sm">
                    @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <textarea name="comment" rows="3" placeholder="Tulis komentar..." class="w-full border border-stone-200 rounded-lg p-2.5 text-sm">{{ old('comment') }}</textarea>
                    @error('comment') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition">Kirim Komentar</button>
            </form>

            <div class="space-y-5">
                @forelse ($article->comments as $comment)
                    <div class="flex gap-3 border-t border-stone-100 pt-4">
                        <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 text-sm font-semibold flex items-center justify-center flex-shrink-0">
                            {{ strtoupper(substr($comment->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-medium text-stone-900 text-sm">{{ $comment->name }}</p>
                            <p class="text-xs text-stone-400">{{ $comment->created_at->diffForHumans() }}</p>
                            <p class="text-stone-600 mt-1 text-sm">{{ $comment->comment }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-stone-500 text-sm">Belum ada komentar. Jadi yang pertama!</p>
                @endforelse
            </div>

        </div>

    </div>

</body>
</html>