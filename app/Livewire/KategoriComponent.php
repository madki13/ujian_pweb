<?php

namespace App\Livewire;

use App\Models\Kategori;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

class KategoriComponent extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';
    public $nama, $id, $deskripsi, $cari;
    public function render()
    {
        if ($this->cari != '') {
            $data['kategori'] = Kategori::where('nama', 'like', '%' . $this->cari . '%')->paginate(10);
        } else {
            $data['kategori'] = Kategori::paginate(10);
        }
        $layout['title'] = 'Kategori';
        return view('livewire.kategori-component', $data)->layoutData($layout);
    }
    public function store()
    {
        $this->validate([
            'nama' => 'required',
            'deskripsi' => 'required',
        ],[
            'nama.required' => 'Nama Kategori tidak Boleh Kosong!',
            'deskripsi.required' => 'Deskripsi Kategori tidak Boleh Kosong!'
        ]);
        Kategori::create([
            'nama' => $this->nama,
            'deskripsi' => $this->deskripsi
        ]);
        session()->flash('success', 'Berhasil Disimpan!');
        return redirect()->route('kategori');
    }
    public function edit($id)
    {
        $kategori = Kategori::find($id);
        $this->id = $kategori->id;
        $this->nama = $kategori->nama;
        $this->deskripsi = $kategori->deskripsi;
    }
    public function update()
    {
        $kategori = Kategori::find($this->id);
        $kategori->update([
            'nama' => $this->nama,
            'deskripsi' => $this->deskripsi
        ]); 
        $this->reset();
        session()->flash('success', 'Berhasil Diubah!');
        return redirect()->route('kategori');
    }
    public function confirm($id)
    {
        $this->id = $id;
    }
    public function destroy()
    {
        $kategori = Kategori::find($this->id);
        $kategori->delete();
        session()->flash('success', 'Berhasil Dihapus!');
        return redirect()->route('kategori');
    }
}
