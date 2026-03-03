<x-admin-layout title="Carousel" header="Carousel / Banner">
    <div class="mb-6 flex items-center justify-between">
        <p class="text-sm text-gray-500">Kelola banner carousel di halaman utama</p>
        <a href="{{ route('admin.carousels.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Banner
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($carousels as $carousel)
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="aspect-[2.4/1] bg-gray-100 overflow-hidden">
                <img src="{{ $carousel->image_url }}" alt="{{ $carousel->title }}" class="w-full h-full object-cover">
            </div>
            <div class="p-4">
                <h4 class="font-semibold text-gray-900 text-sm">{{ $carousel->title ?? 'Tanpa Judul' }}</h4>
                <p class="text-xs text-gray-500 mt-1">{{ $carousel->subtitle }}</p>
                <div class="flex items-center justify-between mt-3">
                    <div class="flex items-center gap-2">
                        @if($carousel->is_active)
                            <span class="px-2 py-0.5 rounded-full text-xs bg-green-50 text-green-700">Aktif</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-xs bg-red-50 text-red-700">Nonaktif</span>
                        @endif
                        <span class="text-xs text-gray-400">Order: {{ $carousel->sort_order }}</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <a href="{{ route('admin.carousels.edit', $carousel) }}" class="text-indigo-600 hover:text-indigo-800 p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <form method="POST" action="{{ route('admin.carousels.destroy', $carousel) }}" onsubmit="return confirm('Hapus banner ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 p-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12 bg-white rounded-xl border border-gray-200">
            <p class="text-gray-500">Belum ada banner carousel.</p>
        </div>
        @endforelse
    </div>
    @if($carousels->hasPages())
    <div class="mt-4">{{ $carousels->links() }}</div>
    @endif
</x-admin-layout>
