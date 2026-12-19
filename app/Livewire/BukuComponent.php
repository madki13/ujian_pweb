<?php

namespace App\Livewire;

use App\Models\Buku;
use App\models\Kategori;
use Illuminate\Support\Facades\Redirect;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class BukuComponent extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';
    public $kategori, $judul, $penulis, $penerbit, $isbn, $tahun, $jumlah, $cari, $id;
    public function render()
    {
        if ($this->cari != '') {
            $data['buku'] = Buku::where('judul', 'like', '%' . $this->cari . '%')->paginate(10);
        } else {
            $data['buku'] = Buku::paginate(10);
        }

        $data['category'] = Kategori::all();
        $layout['title'] = 'Buku';
        return view('livewire.buku-component', $data)->layoutData($layout);
    }
    public function store()
    {
        $this->validate([
            'judul' => 'required',
            'kategori' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required',
            'isbn' => 'required',
            'jumlah' => 'required'
        ],[
            'judul.required' => 'Judul Buku Tidak Boleh kosong!',
            'kategori.required' => 'Kategori Buku Tidak Boleh kosong!',
            'penulis.required' => 'Penulis Buku Tidak Boleh kosong!',
            'penerbit.required' => 'Penerbit Buku Tidak Boleh kosong!',
            'tahun.required' => 'Tahun Buku Tidak Boleh kosong!',
            'isbn.required' => 'ISBN Buku Tidak Boleh kosong!',
            'jumlah.required' => 'Jumlah Buku Tidak Boleh kosong!'
        ]);

        Buku::create([
            'judul' => $this->judul,
            'kategori_id' => $this->kategori,
            'penulis' => $this->penulis,
            'penerbit' => $this->penerbit,
            'tahun_terbit' => $this->tahun,
            'isbn' => $this->isbn,
            'jumlah' => $this->jumlah
        ]);
        $this->reset();
        session()->flash('success', 'Berhasil Tambah!');
        return redirect()->route('buku');

    }
    public function edit($id)
    {
        $buku = Buku::find($id);
        $this->id = $buku->id;
        $this->judul = $buku->judul;
        $this->kategori = $buku->kategori->nama;
        $this->penulis = $buku->penulis;
        $this->penerbit = $buku->penerbit;
        $this->tahun = $buku->tahun;
        $this->isbn = $buku->isbn;
        $this->jumlah = $buku->jumlah;
    }
    public function update()
    {
        $buku = Buku::find($this->id);
        $buku->update([
            'judul' => $this->judul,
            'kategori_id' => $this->kategori,
            'penulis' => $this->penulis,
            'penerbit' => $this->penerbit,
            'tahun_terbit' => $this->tahun,
            'isbn' => $this->isbn,
            'jumlah' => $this->jumlah 
        ]);
        $this->reset();
        session()->flash('success', 'Berhasil Ubah!');
        return redirect()->route('buku');
    }
    public function confirm($id)
    {
        $this->id = $id;
    }
    public function destroy()
    {
        $buku = Buku::find($this->id);
        $buku->delete();
        $this->reset();
        session()->flash('success', 'Berhasil Hapus!');
        return redirect()->route('buku');
    }
}
