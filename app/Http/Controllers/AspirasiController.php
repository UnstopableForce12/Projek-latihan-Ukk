<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InputAspirasi;
use App\Models\Aspirasi;
use Illuminate\Support\Facades\Auth;

class AspirasiController extends Controller
{
    // Tambah di tabel Input_aspirasi
    public function tambahInput(Request $request) {
        $input = $request->validate([
            'lokasi' => ['string', 'max:100'],
            'aspirasi' => ['string', 'max:255'],
            'id_kategori' => ['numeric', 'required'],
        ], [
            'lokasi.max' => 'Lokasi tidak bisa lebih dari 100 karakter',
            'aspirasi.max' => 'Aspirasi tidak bisa lebih dari 255 karakter',
            'id_kategori' => 'Kategori tidak valid'
        ]);

        InputAspirasi::create([
            'nis' => Auth::guard('siswa')->user()->nis,
            'lokasi' => $input['lokasi'],
            'aspirasi' => $input['aspirasi'],
            'id_kategori' => $input['id_kategori'],
        ]);

        return back()->with('input-aspirasi-berhasil', 'Aspirasi berhasil dikirim!');
    }

    public function tambahAspirasi(Request $request) {
        $validasi = $request->validate([
            'status' => 'required|in:menunggu,proses,selesai,ditolak',
            'balasan_admin' => 'required|string|max:255',
        ], [
            'balasan_admin.max' => 'Melebihi batas maksimak karakter:255!'
        ]);

        $inputAspirasi = InputAspirasi::where('id_pelaporan', $request->id_pelaporan)->first();
        if($inputAspirasi) {
            if($inputAspirasi->tanggapan()->exists()) {
                $inputAspirasi->tanggapan()->update([
                    'status' => $validasi['status'],
                    'balasan_admin' => $validasi['balasan_admin'],
                ]);
                return back()->with('berhasil', 'Aspirasi berhasil diperbarui!');
            } else {
                $inputAspirasi->tanggapan()->create([
                    'status' => $validasi['status'],
                    'balasan_admin' => $validasi['balasan_admin'],
                    'id_kategori' => $request->id_kategori,
                ]);
                return back()->with('berhasil', 'Aspirasi berhasil ditambahkan!');
            }
            return back()->with('berhasil', 'Data berhasil ditambahkan');
        } else {
            return back()->with('error', 'Data tidak ditemukan');
        }
    }
}
