<x-admin-layout title="Tambah Banner" header="Tambah Banner Carousel">
    <div class="max-w-xl">
        <form method="POST" action="{{ route('admin.carousels.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @include('admin.carousels._form')
            <div class="flex gap-3">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-medium">Simpan</button>
                <a href="{{ route('admin.carousels.index') }}" class="border border-gray-300 text-gray-700 px-6 py-2.5 rounded-lg hover:bg-gray-50 transition text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>
