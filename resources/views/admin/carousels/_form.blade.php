@php $carousel = $carousel ?? null; @endphp

<div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
    @if($carousel && $carousel->image)
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Saat Ini</label>
        <img src="{{ $carousel->image_url }}" alt="Current" class="w-full max-w-sm rounded-lg">
    </div>
    @endif
    
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Banner {{ $carousel ? '' : '*' }}</label>
        <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        <p class="text-xs text-gray-400 mt-1">Rekomendasi: 1200x500px. Max 4MB.</p>
        @error('image') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
            <input type="text" name="title" value="{{ old('title', $carousel?->title) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Subjudul</label>
            <input type="text" name="subtitle" value="{{ old('subtitle', $carousel?->subtitle) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Teks Tombol CTA</label>
            <input type="text" name="cta_text" value="{{ old('cta_text', $carousel?->cta_text) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="Belanja Sekarang">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Link CTA</label>
            <input type="text" name="cta_link" value="{{ old('cta_link', $carousel?->cta_link) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="/#products">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $carousel?->sort_order ?? 0) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" min="0">
        </div>
        <div class="flex items-end pb-1">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $carousel?->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                <span class="text-sm text-gray-700">Aktif</span>
            </label>
        </div>
    </div>
</div>
