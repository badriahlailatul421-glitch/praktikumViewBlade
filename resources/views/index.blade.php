<div>
    <div>
    @extends('layouts.app')

@section('title', 'Halaman Mahasiswa')

@section('content')
    <h2 class="mb-4">Dashboard Mahasiswa</h2>

{{-- Jika belum login --}}
@guest
<div class="alert alert-danger">
    Anda belum login! Silakan login terlebih dahulu.
</div>
@endguest

{{-- Jika sudah login --}}
@auth
<div class="alert alert-success">
    <p class="mb-3">
    Selamat datang, <strong>{{ Auth::user()->name }}</strong>
    @if((Auth::user()->ipk ?? 0) > 3.50)
        ⭐
    @endif
</p>
</div>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Prodi</th>
            <th>SKS</th>
            <th>IPK</th>
            <th>Status</th>
            <th>Kategori</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($mahasiswa as $m)
            <tr>
                <td>{{ $m['nim'] }}</td>
                <td>
    {{ $m['nama'] }}
    @if($m['ipk'] > 3.50)
        ⭐
    @endif
</td>

                <td>{{ $m['prodi'] }}</td>
                <td>{{ $m['sks'] }}</td>
                <td>{{ $m['ipk'] }}</td>

                {{-- Status Lulus --}}
                <td>
                    @if($m['sks'] < 144)
                        Belum Lulus
                    @else
                        Lulus
                    @endif
                </td>

                {{-- Kategori --}}
                <td>
                    @switch(true)
                        @case($m['sks'] < 80)
                            Mahasiswa Baru
                            @break
                        @case($m['sks'] >= 80 && $m['sks'] < 140)
                            Mahasiswa Madya
                            @break
                        @default
                            Mahasiswa Akhir
                    @endswitch
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endauth

@endsection
</div>

</div>
