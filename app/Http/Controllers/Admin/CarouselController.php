<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CarouselRequest;
use App\Models\Carousel;
use Illuminate\Support\Facades\Storage;

class CarouselController extends Controller
{
    public function index()
    {
        $carousels = Carousel::orderBy('sort_order')->paginate(10);
        return view('admin.carousels.index', compact('carousels'));
    }

    public function create()
    {
        return view('admin.carousels.create');
    }

    public function store(CarouselRequest $request)
    {
        $data = $request->validated();
        $data['image'] = $request->file('image')->store('carousels', 'public');
        $data['is_active'] = $request->boolean('is_active');

        Carousel::create($data);

        return redirect()->route('admin.carousels.index')
            ->with('success', 'Carousel berhasil ditambahkan.');
    }

    public function edit(Carousel $carousel)
    {
        return view('admin.carousels.edit', compact('carousel'));
    }

    public function update(CarouselRequest $request, Carousel $carousel)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($carousel->image && $carousel->image !== 'carousels/placeholder.jpg') {
                Storage::disk('public')->delete($carousel->image);
            }
            $data['image'] = $request->file('image')->store('carousels', 'public');
        } else {
            unset($data['image']);
        }

        $data['is_active'] = $request->boolean('is_active');
        $carousel->update($data);

        return redirect()->route('admin.carousels.index')
            ->with('success', 'Carousel berhasil diperbarui.');
    }

    public function destroy(Carousel $carousel)
    {
        if ($carousel->image && $carousel->image !== 'carousels/placeholder.jpg') {
            Storage::disk('public')->delete($carousel->image);
        }

        $carousel->delete();
        return redirect()->route('admin.carousels.index')
            ->with('success', 'Carousel berhasil dihapus.');
    }
}
