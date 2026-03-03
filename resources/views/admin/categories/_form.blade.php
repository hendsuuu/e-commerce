@php $category = $category ?? null; @endphp

<div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori *</label>
        <input type="text" name="name" value="{{ old('name', $category?->name) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" oninput="document.getElementById('cat-slug').value = this.value.toLowerCase().replace(/[^a-z0-9\s-]/g,'').replace(/\s+/g,'-').replace(/-+/g,'-').trim()">
        @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Slug *</label>
        <input type="text" name="slug" id="cat-slug" value="{{ old('slug', $category?->slug) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        @error('slug') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
    </div>
</div>
