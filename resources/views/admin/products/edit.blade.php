<x-admin-layout title="Edit Produk" header="Edit Produk: {{ $product->name }}">
    <div class="max-w-3xl">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf @method('PUT')
            @include('admin.products._form', ['product' => $product])
            
            {{-- Existing Gallery --}}
            @if($product->images->count() > 0)
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Galeri Saat Ini</label>
                <div class="flex flex-wrap gap-3">
                    @foreach($product->images as $img)
                    <div class="relative group">
                        <div class="w-24 h-24 rounded-lg overflow-hidden bg-gray-100">
                            <img src="{{ $img->image_url }}" alt="Gallery" class="w-full h-full object-cover">
                        </div>
                        <form method="POST" action="{{ route('admin.products.deleteImage', $img) }}" onsubmit="return confirm('Hapus gambar ini?')" class="absolute -top-2 -right-2">
                            @csrf @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs hover:bg-red-600 shadow opacity-0 group-hover:opacity-100 transition">&times;</button>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="flex gap-3">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-medium">Update Produk</button>
                <a href="{{ route('admin.products.index') }}" class="border border-gray-300 text-gray-700 px-6 py-2.5 rounded-lg hover:bg-gray-50 transition text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>
