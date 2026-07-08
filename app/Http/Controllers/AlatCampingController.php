<?php

namespace App\Http\Controllers;

use App\Models\AlatCamping;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AlatCampingController extends Controller
{
    // Menampilkan data alat
    public function index()
    {
        $alat = AlatCamping::with('kategori')->latest()->get();

        return view('admin.alat.index', compact('alat'));
    }

    // Form tambah alat
    public function create()
    {
        $kategori = Kategori::all();

        return view('admin.alat.create', compact('kategori'));
    }

    // Simpan alat
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required',
            'nama_alat' => 'required',
            'harga_sewa' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi' => 'nullable',
            'status' => 'required'
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {

            $gambar = time().'.'.$request->gambar->extension();

            $request->gambar->move(public_path('gambar'), $gambar);

        }

        AlatCamping::create([

            'kategori_id' => $request->kategori_id,
            'nama_alat' => $request->nama_alat,
            'harga_sewa' => $request->harga_sewa,
            'stok' => $request->stok,
            'gambar' => $gambar,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,

        ]);

        return redirect()->route('alat.index')
            ->with('success','Data berhasil ditambahkan');
    }

    // Detail alat (belum dipakai)
    public function show(AlatCamping $alat)
    {
        //
    }

    // Form edit alat
    public function edit(AlatCamping $alat)
    {
        $kategori = Kategori::all();

        return view('admin.alat.edit', compact('alat','kategori'));
    }

    // Update alat
    public function update(Request $request, AlatCamping $alat)
    {
        $request->validate([
            'kategori_id' => 'required',
            'nama_alat' => 'required',
            'harga_sewa' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi' => 'nullable',
            'status' => 'required'
        ]);

        $gambar = $alat->gambar;

        if ($request->hasFile('gambar')) {

            if ($gambar && file_exists(public_path('gambar/'.$gambar))) {

                unlink(public_path('gambar/'.$gambar));

            }

            $gambar = time().'.'.$request->gambar->extension();

            $request->gambar->move(public_path('gambar'), $gambar);

        }

        $alat->update([

            'kategori_id' => $request->kategori_id,
            'nama_alat' => $request->nama_alat,
            'harga_sewa' => $request->harga_sewa,
            'stok' => $request->stok,
            'gambar' => $gambar,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,

        ]);

        return redirect()->route('alat.index')
            ->with('success','Data berhasil diupdate');
    }

    // Hapus alat
    public function destroy(AlatCamping $alat)
    {
        if ($alat->gambar && file_exists(public_path('gambar/'.$alat->gambar))) {

            unlink(public_path('gambar/'.$alat->gambar));

        }

        $alat->delete();

        return redirect()->route('alat.index')
            ->with('success','Data berhasil dihapus');
    }
}