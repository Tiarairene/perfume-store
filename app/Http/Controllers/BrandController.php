<?php
namespace App\Http\Controllers;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class BrandController extends Controller
{
    // Menampilkan seluruh data brand
    public function index()
    {
        $brands = Brand::all();

        return view('brands.index', compact('brands'));
    }

    // Menampilkan halaman tambah brand
    public function create()
    {
        return view('brands.create');
    }

    // Menyimpan data brand baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_brand' => 'required|string|max:100',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi' => 'nullable|string'
        ]);

        $data = $request->only([
            'nama_brand',
            'deskripsi'
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')
                ->store('brand', 'public');
        }

        Brand::create($data);

        return redirect()
            ->route('brands.index')
            ->with('success', 'Brand berhasil ditambahkan!');
    }

    // Menampilkan halaman edit brand
    public function edit($id)
    {
        $brand = Brand::findOrFail($id);

        return view('brands.edit', compact('brand'));
    }

    // Memperbarui data brand
    public function update(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);

        $request->validate([
            'nama_brand' => 'required|string|max:100',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi' => 'nullable|string'
        ]);

        $data = $request->only([
            'nama_brand',
            'deskripsi'
        ]);

        if ($request->hasFile('logo')) {
            if ($brand->logo) {
                Storage::disk('public')->delete($brand->logo);
            }

            $data['logo'] = $request->file('logo')
                ->store('brand', 'public');
        }

        $brand->update($data);

        return redirect()
            ->route('brands.index')
            ->with('success', 'Brand berhasil diperbarui!');
    }

    // Menghapus data brand
    public function destroy($id)
    {
        $brand = Brand::findOrFail($id);

        if ($brand->logo) {
            Storage::disk('public')->delete($brand->logo);
        }

        $brand->delete();

        return redirect()
            ->route('brands.index')
            ->with('success', 'Brand berhasil dihapus!');
    }
}
