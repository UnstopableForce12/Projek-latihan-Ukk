<?php

use Livewire\Component;
use App\Models\InputAspirasi;
use App\Models\Aspirasi;
use App\Models\Kategori;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;

new class extends Component {
    use WithPagination;

    // Filter Properties
    public $search_nis = '';
    public $filter_kategori = '';
    public $start_date = '';
    public $end_date = '';
    public $filter_status = '';

    // Properties untuk Form Update Admin (Data yang akan diisi ke Modal)
    public $id_pilih, $id_kat_pilih, $status_update, $balasan_admin, $isi_aspirasi, $waktu_pilih, $rating;

    #[On('aspirasi-baru')]
    public function updateList()
    {
        $this->resetPage();
    }

    // Fungsi untuk mengambil data ke dalam properti sebelum modal tampil
    public function loadDetail($id)
    {
        $aspirasi = InputAspirasi::with('tanggapan')->where('id_pelaporan', $id)->first();

        if ($aspirasi) {
            $this->id_pilih = $aspirasi->id_pelaporan;
            $this->id_kat_pilih = $aspirasi->id_kategori;
            $this->isi_aspirasi = $aspirasi->aspirasi;
            $this->waktu_pilih = $aspirasi->created_at->format('d-m-Y');
            $this->status_update = $aspirasi->tanggapan->status ?? 'dalam_antrean';
            $this->balasan_admin = $aspirasi->tanggapan->balasan_admin ?? '';
            $this->rating = $aspirasi->tanggapan->feedback ?? '0';

            // Dispatch ke JS untuk buka modal (karena CSS modal Anda pakai display:block)
            $this->dispatch('tampil-modal');
        }
    }

    public function simpanTanggapan()
    {
        // 1. Keamanan: Pastikan hanya admin yang bisa memproses
        if (!Auth::guard('admin')->check()) {
            return;
        }

        // 2. Validasi: Sama seperti di Controller Anda
        $this->validate(
            [
                'status_update' => 'required|in:dalam_antrean,menunggu,proses,selesai,ditolak',
                'balasan_admin' => 'required|string|max:255',
                'rating' => 'numeric|min:1|max:5',
            ],
            [
                'balasan_admin.required' => 'Isi balasan tidak boleh kosong!',
                'balasan_admin.max' => 'Melebihi batas maksimal karakter: 255!',
            ],
        );

        // 3. Cari Data Aspirasi
        $inputAspirasi = InputAspirasi::where('id_pelaporan', $this->id_pilih)->first();

        if ($inputAspirasi) {
            // 4. Logika Update atau Create (Menggabungkan logika if-else Controller Anda)
            // Kita gunakan updateOrCreate pada model Tanggapan melalui relasi
            $inputAspirasi->tanggapan()->updateOrCreate(
                // Parameter 1: Kriteria pencarian (apakah sudah ada tanggapan untuk laporan ini?)
                ['id_pelaporan' => $this->id_pilih],

                // Parameter 2: Data yang diisi/diperbarui
                [
                    'id_kategori' => $this->id_kat_pilih,
                    'status' => $this->status_update,
                    'balasan_admin' => $this->balasan_admin,
                    'feedback' => $this->rating,
                    // Gunakan updated_at secara otomatis, atau tgl_tanggapan jika itu kolom khusus Anda
                    'updated_at' => now(),
                ],
            );

            // 5. Notifikasi & Tutup Modal
            session()->flash('message', 'Aspirasi berhasil diperbarui!');
            $this->dispatch('tutup-modal');
        } else {
            session()->flash('error', 'Data aspirasi tidak ditemukan!');
        }
    }

    public function hapus($id_pelaporan)
    {
        $aspirasi = InputAspirasi::where('id_pelaporan', $id_pelaporan)->first();
        if ($aspirasi) {
            $aspirasi->delete();
            session()->flash('message', 'Aspirasi berhasil dihapus!');
        }
    }

    public function updated($property)
    {
        if (in_array($property, ['search_nis', 'filter_kategori', 'start_date', 'end_date', 'filter_status'])) {
            $this->resetPage();
        }
    }

    public function with(): array
    {
        $query = InputAspirasi::with(['tanggapan', 'kategori']);

        if (Auth::guard('siswa')->check()) {
            $query->where('nis', Auth::guard('siswa')->user()->nis);
        }

        if (Auth::guard('admin')->check()) {
            $query->when($this->search_nis, fn($q) => $q->where('nis', 'like', "%{$this->search_nis}%"));
        }

        $query->when($this->filter_kategori, fn($q) => $q->where('id_kategori', $this->filter_kategori));
        $query->when($this->start_date, fn($q) => $q->whereDate('created_at', '>=', $this->start_date));
        $query->when($this->end_date, fn($q) => $q->whereDate('created_at', '<=', $this->end_date));

        $query->when($this->filter_status, function ($q) {
            if ($this->filter_status === 'dalam_antrean') {
                return $q->whereDoesntHave('tanggapan');
            }
            return $q->whereHas('tanggapan', fn($qr) => $qr->where('status', $this->filter_status));
        });

        return [
            'data' => $query->latest()->paginate(5),
            'kategoris' => Kategori::all(),
        ];
    }
}; ?>

<div class="card">
    <style>
        nav svg {
            width: 20px !important;
            display: inline !important;
        }

        .form-update-admin {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .form-update-admin label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 0.85rem;
        }

        .form-update-admin select,
        .form-update-admin textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 6px;
            margin-bottom: 10px;
            font-family: inherit;
        }

        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
        }

        .star-rating input {
            display: none;
        }

        .star-rating label {
            font-size: 3rem;
            color: #d1d5db;
            /* Gray-300 */
            cursor: pointer;
            transition: color 0.2s ease-in-out, transform 0.1s ease;
        }

        /* Hover effect */
        .star-rating label:hover,
        .star-rating label:hover~label {
            color: #fbbf24;
            /* Amber-400 */
            transform: scale(1.1);
        }

        /* Checked state (the stars to the left of the checked input) */
        .star-rating input:checked~label {
            color: #f59e0b;
            /* Amber-500 */
        }
    </style>

    <h3>Daftar Aspirasi {{ Auth::guard('admin')->check() ? 'Siswa' : 'Anda' }}</h3>

    @if (session()->has('message'))
        <div style="color: green; padding: 10px; border: 1px solid green; margin-bottom: 10px; border-radius: 8px;">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="" class="filter-form">
        <div class="filter-grid"
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
            @if (Auth('admin')->check())
                <div class="filter-group">
                    <label>Cari NIS</label>
                    <input type="text" class="filter-input" placeholder="1220..." wire:model.live="search_nis">
                </div>
            @endif

            <div class="filter-group">
                <label>Mulai Tanggal</label>
                <input type="date" class="filter-input" wire:model.live="start_date">
            </div>

            <div class="filter-group">
                <label>Akhir Tanggal</label>
                <input type="date" class="filter-input" wire:model.live="end_date">
            </div>

            <div class="filter-group">
                <label>Kategori</label>
                <select class="filter-input" wire:model.live="filter_kategori">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $k)
                        <option value="{{ $k->id_kategori }}">{{ $k->judul_kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label>Status</label>
                <select class="filter-input" wire:model.live="filter_status">
                    <option value="">Semua Status</option>
                    <option value="dalam_antrean">Dalam Antrean</option>
                    <option value="proses">Proses</option>
                    <option value="selesai">Selesai</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>

            <div class="filter-group" style="display: flex; align-items: flex-end;">
                <button type="button"
                    wire:click="$set('search_nis', ''); $set('start_date', ''); $set('end_date', ''); $set('filter_kategori', ''); $set('filter_status', '');"
                    class="btn-filter"
                    style="background: #64748b; color: white; border: none; padding: 8px 15px; border-radius: 6px; cursor: pointer;">
                    Reset Filter
                </button>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    @if (Auth('admin')->check())
                        <th>NIS</th>
                    @endif
                    <th>Lokasi</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $a)
                    <tr>
                        <td>{{ $a->created_at->format('d-m-Y') }}</td>
                        @if (Auth('admin')->check())
                            <td>{{ $a->nis }}</td>
                        @endif
                        <td>{{ $a->lokasi }}</td>
                        <td>{{ $a->kategori->judul_kategori }}</td>
                        <td>
                            <span class="status-pill {{ $a->tanggapan->status ?? 'dalam_antrean' }}">
                                {{ $a->tanggapan ? ($a->tanggapan->status == 'dalam_antrean' ? 'dalam antrean' : $a->tanggapan->status) : 'dalam antrean' }}
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <button class="btn-detail" wire:click="loadDetail('{{ $a->id_pelaporan }}')">
                                    Detail
                                </button>
                                <button wire:click="hapus('{{ $a->id_pelaporan }}')"
                                    wire:confirm="Yakin ingin menghapus?"
                                    style="background: #ef4444; color: white; border: none; padding: 5px 10px; border-radius: 6px; cursor: pointer; font-size: 0.8rem;">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Data tidak ditemukan...</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $data->links() }}

    <div id="modalDetail" class="modal" wire:ignore.self>
        <div class="modal-content">
            <div class="modal-header">
                <h3 style="margin:0; font-size: 1rem;">Detail & Tanggapan</h3>
                <span style="cursor:pointer; font-size:1.5rem" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
                <p style="font-size: 0.85rem;"><strong>ID Pelaporan:</strong> {{ $id_pilih }}</p>
                <p style="font-size: 0.85rem; margin-top:5px;"><strong>Tanggal:</strong> {{ $waktu_pilih }}</p>
                <p style="margin-top:10px; font-weight: 600; font-size: 0.9rem;">Isi Aspirasi:</p>
                <p style="color:#64748b; font-size: 0.9rem; background: #f8fafc; padding: 10px; border-radius: 6px;">
                    {{ $isi_aspirasi }}</p>

                @if (Auth::guard('admin')->check())
                    <div class="form-update-admin">
                        <form wire:submit.prevent="simpanTanggapan">
                            <label>Status Progres:</label>
                            <select wire:model="status_update">
                                <option value="menunggu">Menunggu</option>
                                <option value="proses">Proses</option>
                                <option value="selesai">Selesai</option>
                                <option value="ditolak">Ditolak</option>
                            </select>

                            <label>Balasan Admin:</label>
                            <textarea wire:model="balasan_admin" placeholder="Tulis tanggapan atau instruksi..."></textarea>

                            <div class="star-rating mb-6" id="starContainer">
                                <input wire:model="rating" type="radio" name="rating" id="star-5" value="5">
                                <label for="star-5" title="5 Bintang">★</label>

                                <input wire:model="rating" type="radio" name="rating" id="star-4" value="4">
                                <label for="star-4" title="4 Bintang">★</label>

                                <input wire:model="rating" type="radio" name="rating" id="star-3" value="3">
                                <label for="star-3" title="3 Bintang">★</label>

                                <input wire:model="rating" type="radio" name="rating" id="star-2" value="2">
                                <label for="star-2" title="2 Bintang">★</label>

                                <input wire:model="rating" type="radio" name="rating" id="star-1"
                                    value="1">
                                <label for="star-1" title="1 Bintang">★</label>
                            </div>

                            <button
                                style="width:100%; padding:10px; border:none; background:blueviolet; color:white; border-radius:8px; cursor:pointer; font-weight:600;"
                                type="submit" wire:loading.attr="disabled">

                                <span wire:loading.remove wire:target="simpanTanggapan">
                                    Simpan Perubahan
                                </span>

                                <span wire:loading wire:target="simpanTanggapan">
                                    ⏳ Menyimpan...
                                </span>
                            </button>
                        </form>
                    </div>
                @else
                    <p style="margin-top:15px; font-weight: 600; font-size: 0.9rem;">Balasan Admin:</p>
                    <textarea readonly>{{ $balasan_admin ?: 'Belum ada tanggapan dari admin.' }}</textarea>
                @endif

                @if (Auth::guard('siswa')->check())
                    <div class="star-rating mb-6" id="starContainer">
                        <input disabled wire:model="rating" type="radio" name="rating" id="star-5" value="5">
                        <label for="star-5" title="5 Bintang">★</label>

                        <input disabled wire:model="rating" type="radio" name="rating" id="star-4" value="4">
                        <label for="star-4" title="4 Bintang">★</label>

                        <input disabled wire:model="rating" type="radio" name="rating" id="star-3" value="3">
                        <label for="star-3" title="3 Bintang">★</label>

                        <input disabled wire:model="rating" type="radio" name="rating" id="star-2" value="2">
                        <label for="star-2" title="2 Bintang">★</label>

                        <input disabled wire:model="rating" type="radio" name="rating" id="star-1" value="1">
                        <label for="star-1" title="1 Bintang">★</label>
                    </div>
                @endif

                <button onclick="closeModal()"
                    style="width:100%; margin-top:10px; padding:10px; border:none; background:#e2e8f0; border-radius:8px; cursor:pointer; font-weight:600;">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('tampil-modal', () => {
            document.getElementById('modalDetail').style.display = "flex";
        });
        window.addEventListener('tutup-modal', () => {
            document.getElementById('modalDetail').style.display = "none";
        });

        function closeModal() {
            document.getElementById('modalDetail').style.display = "none";
        }
    </script>
</div>
