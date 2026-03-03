<x-admin-layout title="Tambah Produk" header="Tambah Produk">
    <div class="max-w-3xl">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @include('admin.products._form')
            <div class="flex gap-3">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-medium">Simpan Produk</button>
                <a href="{{ route('admin.products.index') }}" class="border border-gray-300 text-gray-700 px-6 py-2.5 rounded-lg hover:bg-gray-50 transition text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>
