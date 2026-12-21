<?php

namespace App\Livewire;

use App\Models\Pinjam;
use App\Models\Pengembalian;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class KembaliComponent extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';

    public $id, $judul, $member, $tglkembali, $selisih, $status, $kembali, $lama;

    public function render()
    {
        $layout['title'] = 'Pengembalian Buku';
        $data['pinjam'] = Pinjam::where('status', 'pinjam')->paginate(10);
        $data['pengembalian'] = Pengembalian::paginate(10);
        return view('livewire.kembali-component', $data)->layoutData($layout);
    }
    public function pilih($id){
        $pinjam = Pinjam::find($id);
        $this->id = $pinjam->id;
        $this->judul = $pinjam->buku->judul;
        $this->member = $pinjam->user->nama;
        $this->tglkembali = $pinjam->tgl_kembali;

        $kembali = new \DateTime($this->tglkembali);
        $today = new \DateTime();
        $selisih = $today->diff($kembali);
        // $this->status = $selisih->invert;
        if ($selisih->invert == 1) {
            $this->status = true;
            $this->lama   = $selisih->days;   
        $this->kembali = $this->lama * 1000;
        } else {
            $this->status = false;
            $this->lama   = 0;   
            $this->kembali = 0;
        }
    }
    public function store () {
        if ($this ->status == true) {
            $denda = $this->lama * 1000;       
        } else {
            $denda = 0;
        }
        $pinjam = Pinjam::find($this->id);
        Pengembalian::create([
            'pinjam_id' => $this->id,
            'tgl_kembali' => date('Y-m-d'),
            'denda' => $denda,
        ]);
        $pinjam->update([
            'status' => 'kembali',
        ]);
        $this->reset();
        session()->flash('success', 'Data berhasil disimpan');
        return redirect()->route('kembali');
    }
}
