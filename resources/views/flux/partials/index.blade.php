<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa</title>
    {{-- Asumsi Anda telah menginstal Bootstrap atau mengambil link CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    {{-- KETENTUAN 5.a: Mengincludekan Header --}}
    @include('layouts.header')

    <main class="container mt-4">
        <h1 class="mb-4">Daftar Mahasiswa</h1>

        {{-- KETENTUAN 5.b: Cek apakah pengguna sudah login (@auth) --}}
        @auth
            {{-- KETENTUAN 5.c.a: Menampilkan nama Pengguna yang sedang Login --}}
            <p class="mb-3">Selamat datang, <strong>{{ Auth::user()->name }}</strong>! Berikut daftar mahasiswa:</p>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Program Studi</th>
                            <th>SKS</th>
                            <th>IPK</th>
                            <th>Status</th>
                            <th>Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Perulangan data dari MahasiswaController --}}
                        @foreach ($mahasiswa as $mhs)
                            <tr>
                                <td>{{ $mhs['nim'] }}</td>
                                <td>
                                    {{ $mhs['nama'] }}
                                    {{-- KETENTUAN 5.c.b: IPK diatas 3.50 maka ada ⭐ --}}
                                    @if ($mhs['ipk'] > 3.50)
                                        <span title="Cum Laude" class="text-warning">⭐</span>
                                    @endif
                                </td>
                                <td>{{ $mhs['prodi'] }}</td>
                                <td>{{ $mhs['sks'] }}</td>
                                <td>{{ number_format($mhs['ipk'], 2) }}</td>
                                <td>
                                    {{-- KETENTUAN 5.c.c: SKS kurang dari 144 maka status belum lulus --}}
                                    @if ($mhs['sks'] < 144)
                                        <span class="badge bg-danger">Belum Lulus</span>
                                    @else
                                        <span class="badge bg-success">Lulus</span>
                                    @endif
                                </td>
                                <td>
                                    {{-- KETENTUAN 5.c.d: Menentukan Kategori menggunakan @switch --}}
                                    @switch(true)
                                        @case($mhs['sks'] < 80)
                                            <span class="badge bg-primary">Mahasiswa Baru</span>
                                            @break
                                        @case($mhs['sks'] >= 80 && $mhs['sks'] < 140)
                                            <span class="badge bg-warning text-dark">Mahasiswa Madya</span>
                                            @break
                                        @default
                                            <span class="badge bg-info text-dark">Mahasiswa Akhir</span>
                                    @endswitch
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else
            {{-- Tampilan jika pengguna belum login --}}
            <div class="alert alert-info text-center" role="alert">
                Silakan <a href="{{ route('login') }}">login</a> untuk melihat data.
            </div>
        @endauth

    </main>

    {{-- KETENTUAN 5.a: Mengincludekan Footer --}}
    @include('layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>