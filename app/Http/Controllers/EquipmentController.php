<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use App\Http\Requests\StoreEquipmentRequest;
use App\Http\Requests\UpdateEquipmentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipment::with('category');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        $equipment = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::all();

        return view('equipment.index', compact(
            'equipment',
            'categories'
        ));
    }

    public function create()
    {
        $categories = Category::all();

        return view('equipment.create', compact('categories'));
    }

    public function store(StoreEquipmentRequest $request)
    {
        try {
            Equipment::create($request->validated());

            return redirect()
                ->route('equipment.index')
                ->with('success', 'Data peralatan berhasil ditambahkan.');

        } catch (Throwable $e) {
            Log::error('Gagal menambahkan peralatan: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menambahkan peralatan. Silakan coba kembali.');
        }
    }

    public function show(Equipment $equipment)
    {
        $equipment->load('category');

        return view('equipment.show', compact('equipment'));
    }

    public function edit(Equipment $equipment)
    {
        $categories = Category::all();

        return view('equipment.edit', compact(
            'equipment',
            'categories'
        ));
    }

    public function update(
        UpdateEquipmentRequest $request,
        Equipment $equipment
    ) {
        try {
            $equipment->update($request->validated());

            return redirect()
                ->route('equipment.index')
                ->with('success', 'Data peralatan berhasil diperbarui.');

        } catch (Throwable $e) {
            Log::error('Gagal memperbarui peralatan: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui peralatan. Silakan coba kembali.');
        }
    }

    public function destroy(Equipment $equipment)
    {
        try {
            $equipment->delete();

            return redirect()
                ->route('equipment.index')
                ->with('success', 'Data peralatan berhasil dihapus.');

        } catch (Throwable $e) {
            Log::error('Gagal menghapus peralatan: ' . $e->getMessage());

            return redirect()
                ->route('equipment.index')
                ->with('error', 'Terjadi kesalahan saat menghapus peralatan. Silakan coba kembali.');
        }
    }
}
