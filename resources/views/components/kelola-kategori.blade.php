<?php

use Livewire\Component;
use App\Models\Kategori;

new class extends Component {
    // --- Properti Form TAMBAH ---
    public $judul_tambah = '';
    public $deskripsi_tambah = '';

    // --- Properti Form EDIT ---
    public $search_edit = ''; 
    public $id_edit_pilih = ''; 
    public $deskripsi_edit = '';

    // --- Properti Form HAPUS ---
    public $search_hapus = '';
    public $id_hapus_pilih = '';

    public function with()
    {
        return [
            // Saran untuk form tambah (mencegah duplikat)
            'saran_tambah' => Kategori::where('judul_kategori', 'like', '%' . $this->judul_tambah . '%')->limit(3)->get(),
            
            // List hasil pencarian untuk dropdown Edit
            'list_edit' => Kategori::where('judul_kategori', 'like', '%' . $this->search_edit . '%')->limit(5)->get(),
            
            // List hasil pencarian untuk dropdown Hapus
            'list_hapus' => Kategori::where('judul_kategori', 'like', '%' . $this->search_hapus . '%')->limit(5)->get(),
        ];
    }

    // Hook: Saat kategori dipilih di dropdown Edit, isi textarea deskripsi
    public function updatedIdEditPilih($id)
    {
        $kategori = Kategori::find($id);
        $this->deskripsi_edit = $kategori ? $kategori->keterangan_kategori : '';
    }

    public function simpan()
    {
        $this->validate([
            'judul_tambah' => 'required|min:3|unique:kategori,judul_kategori',
            'deskripsi_tambah' => 'required|min:5',
        ]);

        Kategori::create([
            'judul_kategori' => $this->judul_tambah,
            'keterangan_kategori' => $this->deskripsi_tambah,
        ]);

        $this->reset(['judul_tambah', 'deskripsi_tambah']);
        session()->flash('message', 'Kategori baru berhasil ditambahkan! ✅');
    }

    public function update()
    {
        $this->validate(['deskripsi_edit' => 'required|min:5']);
        
        Kategori::where('id_kategori', $this->id_edit_pilih)->update([
            'keterangan_kategori' => $this->deskripsi_edit
        ]);

        $this->reset(['id_edit_pilih', 'search_edit', 'deskripsi_edit']);
        session()->flash('message', 'Kategori berhasil diperbarui! ✍️');
    }

    public function hapus()
    {
        if ($this->id_hapus_pilih) {
            Kategori::destroy($this->id_hapus_pilih);
            $this->reset(['id_hapus_pilih', 'search_hapus']);
            session()->flash('message', 'Kategori berhasil dihapus! 🗑️');
        }
    }
}; ?>

<div style="max-width: 800px; margin: auto; font-family: sans-serif;">
    @if (session()->has('message'))
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
            {{ session('message') }}
        </div>
    @endif

    <div style="display: grid; grid-template-columns: 1fr; gap: 20px;">
        
        <form wire:submit.prevent="simpan" style="background: #f9f9f9; padding: 20px; border-radius: 10px; border: 1px solid #ddd;">
            <h3 style="margin-top: 0;">Tambah Kategori ➕</h3>
            <div style="margin-bottom: 10px;">
                <label>Judul Baru:</label>
                <input type="text" wire:model.live="judul_tambah" style="width: 100%; padding: 8px; margin-top: 5px;" placeholder="Input nama kategori...">
                @if($judul_tambah)
                    <small style="color: gray;">Saran (Cek Duplikat): 
                        @foreach($saran_tambah as $s) <strong>{{ $s->judul_kategori }}</strong>{{ !$loop->last ? ',' : '' }} @endforeach
                    </small>
                @endif
                @error('judul_tambah') <br><span style="color:red; font-size: 12px;">{{ $message }}</span> @enderror
            </div>
            <div style="margin-bottom: 10px;">
                <label>Deskripsi:</label>
                <textarea wire:model="deskripsi_tambah" style="width: 100%; padding: 8px; margin-top: 5px;" rows="3"></textarea>
            </div>
            <button type="submit" style="background: blueviolet; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Simpan Kategori</button>
        </form>

        <form wire:submit.prevent="update" style="background: #fffbe6; padding: 20px; border-radius: 10px; border: 1px solid #ffe58f;">
            <h3 style="margin-top: 0;">Edit Kategori ✍️</h3>
            <div style="margin-bottom: 10px;">
                <label>Cari Kategori:</label>
                <input type="search" wire:model.live="search_edit" style="width: 100%; padding: 8px;" placeholder="Ketik nama kategori yang dicari...">
            </div>
            <div style="margin-bottom: 10px;">
                <select wire:model.live="id_edit_pilih" style="width: 100%; padding: 8px;">
                    <option value="">-- Pilih Hasil Pencarian --</option>
                    @foreach ($list_edit as $list)
                        <option value="{{ $list->id_kategori }}">{{ $list->judul_kategori }}</option>
                    @endforeach
                </select>
            </div>
            @if($id_edit_pilih)
                <div style="margin-bottom: 10px;">
                    <label>Edit Deskripsi:</label>
                    <textarea wire:model="deskripsi_edit" style="width: 100%; padding: 8px;" rows="3"></textarea>
                </div>
                <button type="submit" style="background: #fadb14; color: black; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold;">Update Kategori</button>
            @endif
        </form>

        <form wire:submit.prevent="hapus" style="background: #fff1f0; padding: 20px; border-radius: 10px; border: 1px solid #ffa39e;">
            <h3 style="margin-top: 0; color: #cf1322;">Hapus Kategori 🗑️</h3>
            <div style="margin-bottom: 10px;">
                <input type="search" wire:model.live="search_hapus" style="width: 100%; padding: 8px;" placeholder="Cari kategori yang akan dihapus...">
            </div>
            <div style="margin-bottom: 10px;">
                <select wire:model="id_hapus_pilih" style="width: 100%; padding: 8px;">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($list_hapus as $list)
                        <option value="{{ $list->id_kategori }}">{{ $list->judul_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" onclick="return confirm('Yakin ingin menghapus?')" style="background: #ff4d4f; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Hapus Sekarang</button>
        </form>

    </div>
</div>