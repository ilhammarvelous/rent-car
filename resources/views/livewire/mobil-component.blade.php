<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-12">
            <div class="bg-light rounded h-100 p-4">
                @if (session()->has('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success')}}
                    </div>
                @endif
                <h6 class="mb-4">Data Mobil</h6>
                <div class="row">
                    <div class="col-md-6">
                        <button wire:click="create()" class="btn btn-primary">Tambah <i class="fa fa-plus"></i></button>
                    </div>
                    <div class="col-md-4 mx-5">
                        <input type="text" class="form-control mb-3 w-100" placeholder="Cari...." wire:model.live="kataKunci">
                    </div>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">No Polisi</th>
                            <th scope="col">Merek</th>
                            <th scope="col">Jenis</th>
                            <th scope="col">Kapasitas</th>
                            <th>Harga</th>
                            <th>Foto</th>
                            <th>
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mobils as $index => $mobil)
                            <tr>
                                <td scope="row">{{$index + $mobils->firstItem()}}</td>
                                <td>{{$mobil->nopolisi}}</td>
                                <td>{{$mobil->merek}}</td>
                                <td>{{$mobil->jenis}}</td>
                                <td>{{$mobil->kapasitas}}</td>
                                <td>@rupiah($mobil->harga)</td>
                                <td>
                                    <img src="{{asset('storage/mobil/'. $mobil->foto ) }}" width="120" alt="{{$mobil->merek}}">
                                </td>
                                <td>
                                    <button class="btn btn-info" wire:click="edit({{$mobil->id}})"><i class="fa fa-edit"></i></button>
                                    <button class="btn btn-danger" wire:click="destroy({{$mobil->id}})"><i class="fa fa-trash"></i></button>
                                </td>
                            </tr>
                        @empty
                            <td colspan="7" class="text-center">Data Mobil Belum Ada!</td>
                        @endforelse
                    </tbody>
                </table>
                {{$mobils->links()}}
            </div>
        </div>
    </div>
    @if ($addPage)
        @include('mobil.create');
    @endif
    @if ($editPage)
        @include('mobil.edit');
    @endif
</div>
