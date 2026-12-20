<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayarans = DB::table('pembayarans')
            ->orderByDesc('id')
            ->get();

        return view('admin.pembayaran', compact('pembayarans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_pesanan' => ['required', 'string', 'max:100'],
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'nominal' => ['required', 'integer', 'min:1'],
            'bukti_bayar' => ['required', 'image', 'max:2048'],
        ]);

        $path = $request->file('bukti_bayar')
            ->store('pembayaran', 'local');

        DB::table('pembayarans')->insert([
            'kode_pesanan' => $data['kode_pesanan'],
            'nama_pelanggan' => $data['nama_pelanggan'],
            'nominal' => $data['nominal'],
            'bukti_bayar' => $path,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil disimpan.');
    }

    public function bukti($id)
    {
        $pembayaran = DB::table('pembayarans')->where('id', $id)->first();

        abort_unless(
            $pembayaran && Storage::disk('local')->exists($pembayaran->bukti_bayar),
            404
        );

        return response()->file(
            Storage::disk('local')->path($pembayaran->bukti_bayar)
        );
    }
}