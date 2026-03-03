<x-admin-layout title="Edit Kategori" header="Edit Kategori: {{ $category->name }}">
    <div class="max-w-xl">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="space-y-6">
            @csrf @method('PUT')
            @include('admin.categories._form', ['category' => $category])
            <div class="flex gap-3">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-medium">Update</button>
                <a href="{{ route('admin.categories.index') }}" class="border border-gray-300 text-gray-700 px-6 py-2.5 rounded-lg hover:bg-gray-50 transition text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>
