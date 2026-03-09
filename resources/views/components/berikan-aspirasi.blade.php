<?php

use App\Models\InputAspirasi;
use App\Models\Kategori;
use Livewire\Component; // Pastikan menggunakan Volt Component jika ini file .blade.php
use Illuminate\Support\Facades\Auth;

new class extends Component {
    // Properti ini untuk menyimpan State Input (Ringan)
    public $id_kategori = '';
    public $lokasi = '';
    public $isi = '';

    // Gunakan with() untuk data dari Database (Berat/Collection)
    public function with()
    {
        return [
            'daftar_kategori' => Kategori::all(),
        ];
    }

    public function simpan()
    {
        $this->validate([
            'id_kategori' => 'required',
            'lokasi' => 'required',
            'isi' => 'required|min:10',
        ], [
            'isi.min' => 'Minimal 10 karakter!'
        ]);

        InputAspirasi::create([
            'nis' => Auth::guard('siswa')->user()->nis,
            'id_kategori' => $this->id_kategori,
            'lokasi' => $this->lokasi,
            'aspirasi' => $this->isi,
        ]);

        $this->dispatch('aspirasi-baru');

        $this->reset(['id_kategori', 'lokasi', 'isi']);
        session()->flash('message', 'Aspirasi berhasil dikirim!');
    }
}; ?>

<div>
    @if (session()->has('message'))
        <div style="color: green; padding: 10px; border: 1px solid green; margin-bottom: 10px;">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="simpan">
        <div class="form-group">
            <label>Kategori Keluhan</label>
            <select wire:model="id_kategori" required>
                <option value="">Pilih Kategori</option>
                {{-- Gunakan nama variabel dari with() --}}
                @forelse ($daftar_kategori as $i)
                    <option value="{{ $i->id_kategori }}">{{ $i->judul_kategori }}</option>
                @empty
                    <option value="">Tidak ada kategori...</option>
                @endforelse
            </select>
            @error('id_kategori') <span style="color:red">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Lokasi</label>
            <input type="text" wire:model="lokasi" placeholder="Masukkan lokasi spesifik" required>
            @error('lokasi') <span style="color:red">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Isi Aspirasi</label>
            <textarea wire:model="isi" rows="5" placeholder="Tuliskan keluhan atau saran Anda..." required></textarea>
            @error('isi') <span style="color:red">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn-submit">Kirim Laporan</button>
    </form>
</div>