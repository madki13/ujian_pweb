<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use App\Models\User;

class UserComponent extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme='bootstrap';
    public $nama, $telepon, $email, $password, $id, $cari;
    public function render()
    {
        $layout['title'] = 'kelola user';
        if($this->cari!=""){
            $data['user'] = User::where('nama', 'like', '%'.$this->cari.'%')
            ->orWhere('email', 'like', '%'.$this->cari.'%')
            ->paginate(10);
        } else{
            $data['user'] = User::paginate(10);
        }
        
        return view('livewire.user-component', $data)->layoutData($layout);
    }
    public function store()
    {
        $this->validate([
            'nama'=>'required',
            'telepon'=>'required|unique:users,telepon',
            'email'=>'required|email|unique:users,email',
            'password'=>'required'
        ],[
            'nama.required'=>'Nama tidak Boleh Kosong!',
            'telepon.required'=>'Nomor telepon tidak Boleh Kosong!',
            'telepon.unique'=>'Nomor telepon sudah digunakan!',
            'email.required'=>'Email tidak Boleh Kosong!',
            'email.email'=>'Format Email Salah!',
            'email.unique'=>'Email sudah digunakan!',
            'password.required'=>'Password tidak Boleh Kosong!'
        ]);
        User::create([
            'nama'=>$this->nama,
            'telepon'=>$this->telepon,
            'email'=>$this->email,
            'password'=>$this->password,
            'jenis'=>'admin'
        ]);
        session()->flash('success', 'Berhasil Simpan!');
        $this->reset();
    }
    public function edit ($id)
    {
        $user = User::find($id);
        $this->nama = $user->nama;
        $this->telepon = $user->telepon;
        $this->email = $user->email;
        $this->id = $user->id;
    }
    public function update()
    {
        $user = User::find($this->id);
        if($this->password==""){
            $user->update([
            'nama'=>$this->nama,
            'telepon'=>$this->telepon,
            'email'=>$this->email
            ]);
        }
        else{
            $user->update([
                'nama'=>$this->nama,
                'telepon'=>$this->telepon,
                'email'=>$this->email,
                'password'=>$this->password
            ]);
        }
        session()->flash('success', 'Berhasil Ubah!');
        $this->reset();
    }
    public function confirm($id)
    {
        $this->id = $id;
    }
    public function destroy()
    {
        $user = User::find($this->id);
        $user->delete();
        session()->flash('success', 'Berhasil Hapus!');
        $this->reset();
    }
}