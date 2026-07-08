<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\AlatCamping;
use App\Models\Penyewaan;
use App\Models\DetailPenyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SewaController extends Controller
{
    public function create(AlatCamping $alat)
    {
        return view('user.sewa.create', compact('alat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required',
            'jumlah' => 'required|integer|min:1',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_sewa',
        ]);

        $alat = AlatCamping::findOrFail($request->alat_id);

        if ($request->jumlah > $alat->stok) {
            return back()->with('error', 'Stok alat tidak mencukupi.');
        }

        $hari = \Carbon\Carbon::parse($request->tanggal_sewa)
            ->diffInDays(\Carbon\Carbon::parse($request->tanggal_kembali));

        if ($hari == 0) {
            $hari = 1;
        }

        $subtotal = $hari * $alat->harga_sewa * $request->jumlah;

        $penyewaan = Penyewaan::create([
            'user_id' => Auth::id(),
            'tanggal_sewa' => $request->tanggal_sewa,
            'tanggal_kembali' => $request->tanggal_kembali,
            'total_harga' => $subtotal,
            'status' => 'Menunggu',
        ]);

        DetailPenyewaan::create([
            'penyewaan_id' => $penyewaan->id,
            'alat_camping_id' => $alat->id,
            'jumlah' => $request->jumlah,
            'harga' => $alat->harga_sewa,
            'subtotal' => $subtotal,
        ]);

        $alat->stok -= $request->jumlah;

        if ($alat->stok <= 0) {
            $alat->status = 'Tidak Tersedia';
        }

        $alat->save();

        return redirect()->route('riwayat')
            ->with('success', 'Penyewaan berhasil dibuat.');
    }

    public function riwayat()
{
    $penyewaan = Penyewaan::where('user_id', Auth::id())
                    ->latest()
                    ->get();

    return view('user.riwayat.index', compact('penyewaan'));
}
}