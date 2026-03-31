<?php

namespace App\Livewire;

use App\Models\Mobil;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class MobilComponent extends Component
{
    use WithPagination, WithoutUrlPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap';
    public $addPage, $editPage = false;
    public $nopolisi, $merek, $jenis, $kapasitas, $harga, $foto, $id, $kataKunci;

    public function render()
    {
        if ($this->kataKunci != null) {
            $data['mobils'] = Mobil::where('nopolisi', 'like', '%' . $this->kataKunci . '%')
                ->orWhere('merek', 'like', '%' . $this->kataKunci . '%')
                ->orWhere('jenis', 'like', '%' . $this->kataKunci . '%')
                ->orWhere('harga', 'like', '%' . $this->kataKunci . '%')
                ->paginate(3);
        } else {
            $data['mobils'] = Mobil::paginate(3);
        }
        return view('livewire.mobil-component', $data);
    }

    public function create()
    {
        $this->addPage = true;
    }

    public function store()
    {
        $this->validate([
            'nopolisi' => 'required',
            'merek' => 'required',
            'jenis' => 'required',
            'kapasitas' => 'required',
            'harga' => 'required',
            'foto' => 'required|image'
        ], [
            'nopolisi.required' => 'Nomor Polisi Wajib Diisi',
            'merek.required' => 'Merek Wajib Diisi',
            'jenis.required' => 'Jenis Wajib Diisi',
            'kapasitas.required' => 'Kapasitas Wajib Diisi',
            'harga.required' => 'Harga Wajib Diisi',
            'foto.required' => 'Foto Wajib Diisi',
            'foto.image' => 'Format Foto Harus Image!'
        ]);

        $this->foto->storeAs('mobil', $this->foto->hashName());
        Mobil::create([
            'user_id' => auth()->user()->id,
            'nopolisi' => $this->nopolisi,
            'merek' => $this->merek,
            'jenis' => $this->jenis,
            'kapasitas' => $this->kapasitas,
            'harga' => $this->harga,
            'foto' => $this->foto->hashName()
        ]);
        session()->flash('success', 'Berhasil Menyimpan Data!');
        $this->reset();
    }

    public function edit($id)
    {
        $this->editPage = true;
        $this->id = $id;

        $mobil = Mobil::find($id);
        $this->nopolisi = $mobil->nopolisi;
        $this->merek = $mobil->merek;
        $this->jenis = $mobil->jenis;
        $this->kapasitas = $mobil->kapasitas;
        $this->harga = $mobil->harga;
    }

    public function update()
    {
        $mobil = Mobil::find($this->id);
        if (empty($this->foto)) {
            $mobil->update([
                'user_id' => auth()->user()->id,
                'nopolisi' => $this->nopolisi,
                'merek' => $this->merek,
                'jenis' => $this->jenis,
                'kapasitas' => $this->kapasitas,
                'harga' => $this->harga,
            ]);
        } else {
            unlink(public_path('storage/mobil/' . $mobil->foto));
            $this->foto->storeAs('mobil', $this->foto->hashName());
            $mobil->update([
                'user_id' => auth()->user()->id,
                'nopolisi' => $this->nopolisi,
                'merek' => $this->merek,
                'jenis' => $this->jenis,
                'kapasitas' => $this->kapasitas,
                'harga' => $this->harga,
                'foto' => $this->foto->hashName()
            ]);
        }
        session()->flash('success', 'Berhasil Mengedit Data!');
        $this->reset();
    }

    public function destroy($id)
    {
        $mobil = Mobil::find($id);
        unlink(public_path('storage/mobil/' . $mobil->foto));
        $mobil->delete();
        session()->flash('success', 'Berhasil Menghapus Data!');
        $this->reset();
    }
}
