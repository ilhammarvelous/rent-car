<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-12">
            <div class="bg-light rounded h-100 p-4">
                @if (session()->has('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success')}}
                    </div>
                @endif
                @if (session()->has('error'))
                    <div class="alert alert-danger" role="alert">
                        {{ session('error')}}
                    </div>
                @endif
                <h6 class="mb-4">Data Mobil</h6>
                <div class="row">
                    @foreach ($mobils as $mobil)
                    <div class="col-md-4">
                        <div class="card shadow" style="width: 15rem;">
                            <img src="{{asset('storage/mobil/'. $mobil->foto)}}" class="mt-2 card-img-top" alt="">
                            <div class="card-body">
                                <h5 class="card-title">{{$mobil->merek}}</h5>
                            </div>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">No Polisi : {{$mobil->nopolisi}}</li>
                                    <li class="list-group-item">Harga : @rupiah($mobil->harga)</li>
                                    <li class="list-group-item">Kapasitas : {{$mobil->kapasitas}}</li>
                                </ul>
                            <div class="card-body">
                                <button wire:click="create({{$mobil->id}}, {{$mobil->harga}})" class="btn btn-primary w-100">Sewa</button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                {{$mobils->links()}}
            </div>
        </div>
    </div>
    @if ($addPage)
        @include('transaksi.create');
    @endif
</div>
