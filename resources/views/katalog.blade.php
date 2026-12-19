@extends('layouts.guest')

@section('title', 'Katalog Makeup - Elora Beauty')

@section('content')
<section class="mt-4 pb-5" style="background: #FAE4ED; min-height: 80vh;">
    <div class="layanan mt-3 pt-5">
        <div class="judul">
            <small class="subjudul">MAKEUP</small>
            <h2 class="judul-tentang">Katalog Lengkap Kami</h2>
        </div>

        <div class="container mt-5">
            <div class="row justify-content-center g-4">

                @foreach($katalogs as $katalog)
                <div class="col-md-3">
                    <!-- 1. Tambahkan h-100 agar tinggi card memenuhi kolom -->
                    <div class="card layanan-card h-100">
                        
                        <!-- 2. Tambahkan style height dan object-fit agar gambar seragam -->
                        <img src="{{ asset('storage/katalog/' . $katalog->gambar) }}" 
                             class="card-img-top" 
                             alt="makeup" 
                             style="height: 250px; object-fit: cover;">
                        
                        <!-- 3. Jadikan card-body sebagai flex-column -->
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                {{ $katalog->nama_katalog}}
                            </h5>
                            
                            <!-- 4. Batasi teks deskripsi maksimal 3 baris agar rapi -->
                            <p class="card-text" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis;">
                                {{ $katalog->deskripsi }}
                            </p>
                            
                            <!-- 5. Bungkus harga dan tombol, lalu beri margin-top: auto (mt-auto) -->
                            <div class="mt-auto">
                                <h5 class="card-pay mb-0">
                                    Rp. {{ number_format($katalog->harga, 0, ',', '.') }}
                                </h5>
                                
                                <a href="/pesan/{{ $katalog->id_katalog }}" class="btn submit w-100 mt-3 text-white" style="background-color: #A9265B; border-radius: 10px;">
                                    Booking Ini
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
        </div>
    </div>
</section>
@endsection