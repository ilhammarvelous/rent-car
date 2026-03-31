<?php

namespace App\Livewire;

use App\Models\Mobil;
use App\Models\Transaksi;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class TransaksiComponent extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';
    public $addPage, $lihatPage = false;
    public $nama, $ponsel, $alamat, $lama, $tgl_pesan, $tgl_selesai, $harga, $mobil_id, $total;
    public $dataTransaksi = array();

    public function render()
    {
        $data['mobils'] = Mobil::paginate(6);
        return view('livewire.transaksi-component', $data);
    }

    public function create($id, $harga)
    {
        $this->mobil_id = $id;
        $this->harga = $harga;
        $this->addPage = true;
    }

    public function hitung()
    {
        $lama = $this->lama;
        $harga = $this->harga;
        $this->total = $lama * $harga;
    }

    public function store()
    {
        $this->validate([
            'nama' => 'required',
            'ponsel' => 'required',
            'alamat' => 'required',
            'lama' => 'required',
            'tgl_pesan' => 'required',
            'tgl_selesai' => 'required',
        ], [
            'nama.required' => 'Nama Wajib Diisi!',
            'ponsel.required' => 'Nomor Ponsel Wajib Diisi!',
            'alamat.required' => 'Alamat Wajib Diisi!',
            'lama.required' => 'Lama Pemesanan Wajib Diisi!',
            'tgl_pesan.required' => 'Tanggal Mulai Pesan Wajib Diisi!',
            'tgl_selesai.required' => 'Tanggal Selesai Wajib Diisi'
        ]);

        $cari = Transaksi::where('mobil_id', $this->mobil_id)
            ->where('tgl_pesan', $this->tgl_pesan)
            ->where('status', '!=', 'SELESAI')->count();

        if ($cari == 1) {
            session()->flash('error', 'Mobil Sudah Ada Yang Memesan!');
        } else {
            Transaksi::create([
                'user_id' => auth()->user()->id,
                'mobil_id' => $this->mobil_id,
                'nama' => $this->nama,
                'ponsel' => $this->ponsel,
                'lama' => $this->lama,
                'alamat' => $this->alamat,
                'tgl_pesan' => $this->tgl_pesan,
                'tgl_selesai' => $this->tgl_selesai,
                'total' => $this->total,
                'status' => 'TUNGGU'
            ]);
            session()->flash('success', 'Transaksi Berhasil Disimpan!');
        }
        $this->dispatch('lihat-transaksi');
        $this->reset();
    }
}
