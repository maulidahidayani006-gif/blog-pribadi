<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">Foto Profil & Bio</h2>
        <p class="mt-1 text-sm text-gray-600">Update foto profil dan bio singkat kamu.</p>
    </header>

    <form method="post" action="{{ route('profile.photo-bio') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf

        @if ($user->avatar)
            <img src="{{ asset('storage/' . $user->avatar) }}" class="w-20 h-20 rounded-full object-cover mb-2">
        @endif

        <div>
            <x-input-label for="avatar" value="Foto Profil" />
            <input type="file" id="avatar" name="avatar" class="mt-1 block w-full text-sm text-gray-600">
            <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
        </div>

        <div>
            <x-input-label for="bio" value="Bio" />
            <textarea id="bio" name="bio" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('bio', $user->bio) }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('bio')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>Simpan</x-primary-button>
            @if (session('status') === 'photo-bio-updated')
                <p class="text-sm text-gray-600">Tersimpan.</p>
            @endif
        </div>
    </form>
</section>