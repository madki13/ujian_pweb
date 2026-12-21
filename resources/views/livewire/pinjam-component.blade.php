<div>
    <div class="card">
<div class="card-header">
    Pinjam Buku
</div>
        <div class="card-body">
        @if (session()->has('success'))
            <div class="alert alert-success" role="alert">
                {{session('success')}}
            </div>
        @endif
        <input type="text" wire:model.live="cari" class="form-control w-50" placeholder="Cari.....">
        <div class="table-responsive">
        <table class="table">
                <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Buku</th>
                            <th scope="col">Member</th>
                            <th scope="col">Tanggal Pinjam</th>
                            <th scope="col">Tanggal Kembali</th>
                            <th scope="col">Status</th>
                            <th>Proses</th>
                        </tr>
                </thead>
                <tbody>
                    @foreach ($pinjam as $data)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $data->buku->judul }}</td>
                            <td>{{ $data->user->nama }}</td>
                            <td>{{ $data->tgl_pinjam }}</td>
                            <td>{{ $data->tgl_kembali }}</td>
                            <td>{{ $data->status }}</td>
                            <td>
                                <a href="#" wire:click="edit({{ $data->id}})" class="btn btn-sm btn-info" data-toggle="modal" data-target="#editPage">Ubah</a>
                                <a href="#" wire:click="confirm({{ $data->id}})" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deletePage">Hapus</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                {{$pinjam->links()}}
            </div>
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addPage">Tambah</button>
        </div>
    </div>


    <!-- Modal Tambah -->
<div wire:ignore.self class="modal fade" id="addPage" tabindex="-1" aria-labelledby="addPageLabel" aria-hidden="true">
    <div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="addPageLabel">Tambah Pinjam Buku</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">
            <form>
                <div class="form-group">
                    <label>Judul Buku</label>
                    <select wire:model="buku" class="form-control">
                        <option value="">--Pilih Buku--</option>
                        @foreach ($book as $data)
                            <option value="{{ $data->id }}">{{ $data->judul }}</option>
                        @endforeach
                    </select>
                    @error('buku_id')
                        <small class="form-text text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Member</label>
                    <select wire:model="user" class="form-control">
                        <option value="">--Pilih Member--</option>
                        @foreach ($member as $data)
                            <option value="{{ $data->id }}">{{ $data->nama }}</option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <small class="form-text text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </form>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" wire:click="store" class="btn btn-primary">Save</button>
        </div>
            </div>
        </div>
    </div>

<!-- Modal Edit -->
<div wire:ignore.self class="modal fade" id="editPage" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Ubah Pinjam Buku</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">
            <form>
                <div class="form-group">
                    <label>Judul Buku</label>
                    <select wire:model="buku" class="form-control">
                        <option value="">--Pilih Buku--</option>
                        @foreach ($book as $data)
                            <option value="{{ $data->id }}">{{ $data->judul }}</option>
                        @endforeach
                    </select>
                    @error('buku')
                        <small class="form-text text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Member</label>
                    <select wire:model="user" class="form-control">
                        <option value="">--Pilih Member--</option>
                        @foreach ($member as $data)
                            <option value="{{ $data->id }}">{{ $data->nama }}</option>
                        @endforeach
                    </select>
                    @error('user')
                        <small class="form-text text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </form>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" wire:click="update" class="btn btn-primary">Save changes</button>
        </div>
    </div>
    </div>
</div>

<!-- Modal Hapus -->
<div wire:ignore.self class="modal fade" id="deletePage" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Ubah User</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">
            <p>Yakin ingin menghapus data?</p>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" wire:click="destroy" class="btn btn-primary">Delete</button>
        </div>
    </div>
    </div>
</div>