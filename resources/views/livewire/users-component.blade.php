<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-12">
            <div class="bg-light rounded h-100 p-4">
                @if (session()->has('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success')}}
                    </div>
                @endif
                <h6 class="mb-4">Data Users</h6>
                <div>
                    <input type="text" class="form-control mb-3 w-25" placeholder="Cari..." wire:model.live="kataKunci">
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Email</th>
                            <th scope="col">Role</th>
                            <th>
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $index => $user)
                            <tr>
                                <th scope="row">{{$index + $users->firstItem()}}</th>
                                <td>{{$user->name}}</td>
                                <td>{{$user->email}}</td>
                                <td>{{$user->role}}</td>
                                <td>
                                    <button class="btn btn-info" wire:click="edit({{$user->id}})"><i class="fa fa-edit"></i></button>
                                    <button class="btn btn-danger" wire:click="destroy({{$user->id}})"  wire:confirm="Apakah anda yakin ingin menghapus pengguna ini ?"><i class="fa fa-trash"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{$users->links()}}
                <button wire:click="create" class="btn btn-primary">Tambah  <i class="fa fa-plus"></i></button>
            </div>
        </div>
    </div>
    @if ($addPage)
        @include('users.create');
    @endif
    @if ($editPage)
        @include('users.edit');
    @endif
</div>

