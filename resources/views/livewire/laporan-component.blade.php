<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-12">
            <div class="bg-light rounded h-100 p-4">
                @if (session()->has('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success')}}
                    </div>
                @endif
                <h6 class="mb-4">Data Laporan Transaksi</h6>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <input type="date" wire:model="tanggal1" class="form-control" placeholder="Tanggal">
                    </div>
                    <div class="col-md-1 mt-2">
                        S/d
                    </div>
                    <div class="col-md-4">
                        <input type="date" wire:model="tanggal2" class="form-control" placeholder="Tanggal">
                    </div>
                    <div class="col-md-2 mt-1">
                        <button class="btn btn-sm btn-primary" wire:click="cari">Filter</button>
                    </div>

                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">No Polisi</th>
                            <th scope="col">Merek Mobil</th>
                            <th scope="col">Nama Pemesan</th>
                            <th scope="col">Alamat</th>
                            <th scope="col">Lama Pesan</th>
                            <th scope="col">Tanggal Pesan</th>
                            <th scope="col">Tanggal Selesai</th>
                            <th scope="col">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksi as $index => $data)
                            <tr>
                                <td scope="row">{{$index + $transaksi->firstItem()}}</td>
                                <td>{{$data->mobil->nopolisi ?? '-'}}</td>
                                <td>{{$data->mobil->merek ?? '-'}}</td>/
                                <td>{{$data->nama}}</td>
                                <td>{{$data->alamat}}</td>
                                <td>{{$data->lama}} Hari</td>
                                <td>{{$data->tgl_pesan}}</td>
                                <td>{{$data->tgl_selesai}}</td>
                                <td>@rupiah($data->total)</td>
                            </tr>
                        @empty
                            <td colspan="8" class="text-center">Data Laporan Transaksi Belum Ada!</td>
                        @endforelse
                    </tbody>
                </table>
                {{$transaksi->links()}}
                <button class="btn btn-primary" wire:click="exportpdf">Export PDF</button>
            </div>
        </div>
    </div>
</div>
