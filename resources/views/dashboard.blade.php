<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Artikel Saya
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between mb-6">
                    <a href="{{ route('categories.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded">
                        Kelola Kategori
                    </a>
                    <a href="{{ route('articles.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">
                        + Tulis Artikel Baru
                    </a>
                </div>

                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Judul</th>
                            <th class="py-2">Status</th>
                            <th class="py-2">Tanggal</th>
                            <th class="py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($articles as $article)
                            <tr class="border-b">
                                <td class="py-2">{{ $article->title }}</td>
                                <td class="py-2">
                                    <span class="px-2 py-1 text-xs rounded {{ $article->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                        {{ $article->status }}
                                    </span>
                                </td>
                                <td class="py-2">{{ $article->created_at->format('d M Y') }}</td>
                                <td class="py-2 space-x-2">
                                    <a href="{{ route('articles.edit', $article) }}" class="text-blue-600">Edit</a>
                                    <form action="{{ route('articles.destroy', $article) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus artikel ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-gray-500">Belum ada artikel. Yuk tulis yang pertama!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>