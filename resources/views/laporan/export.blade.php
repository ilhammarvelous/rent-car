<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
</head>
<body>
    <h1 class="text-center">Laporan Transaksi</h1>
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
            @forelse ($transaksi as $data)
                <tr>
                    <td scope="row">{{$loop->iteration}}</td>
                    <td>{{$data->mobil->nopolisi}}</td>
                    <td>{{$data->mobil->merek}}</td>
                    <td>{{$data->nama}}</td>
                    <td>{{$data->alamat}}</td>
                    <td>{{$data->lama}} Hari</td>
                    <td>{{$data->tgl_pesan}}</td>
                    <td>{{$data->tgl_selesai}}</td>
                    <td>{{$data->total}}</td>
                </tr>
            @empty
                <td colspan="8" class="text-center">Data Laporan Transaksi Belum Ada!</td>
            @endforelse
        </tbody>
    </table>
</body>
</html>