<?php

namespace App\Livewire;

use App\Models\Pinjam;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class KembaliComponent extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';

    public $judul, $member, $tglkembali, $selisih;

    public function render()
    {
        $layout['title'] = 'Pengembalian Buku';
        $data['pinjam'] = Pinjam::where('status', 'pinjam')->paginate(10);
        return view('livewire.kembali-component', $data)->layoutData($layout);
    }
    public function pilih($id){
        $pinjam = Pinjam::find($id);
        $this->judul = $pinjam->buku->judul;
        $this->member = $pinjam->user->nama;
        $this->tglkembali = $pinjam->tgl_kembali;
        $today = new \DateTime();
        $selisih = $this->tglkembali->diff($today);
    }
}