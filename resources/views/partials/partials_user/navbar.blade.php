<nav class="bg-white py-3 shadow-sm sticky-top">
    <!-- Container diatur menjadi flexbox yang membagi elemen ke kiri, tengah, dan kanan -->
    <div class="container d-flex justify-content-between align-items-center">
        
        <!-- BAGIAN KIRI: Logo & Teks -->
        <a href="/" class="text-decoration-none d-flex align-items-center gap-2">
            <!-- Pastikan kamu memiliki gambar logo bunga ini di folder public/assets/img -->
            <img src="{{ asset('assets/img/logo-bunga.png') }}" alt="Logo Bunga" style="height: 55px;"> 
            
            <!-- Teks Logo -->
            <div class="d-flex flex-column justify-content-center">
                <h1 class="mb-0 fw-bold" style="color: #9C2A5C; font-size: 22px; font-family: serif; line-height: 1.1;">
                    ELORA<br>BEAUTY
                </h1>
                <small style="color: #D38EAA; font-size: 10px; letter-spacing: 2px; font-weight: bold;">
                    MUA PROFESIONAL
                </small>
            </div>
        </a>

        <!-- BAGIAN TENGAH: Menu Navigasi -->
        <!-- d-none d-md-flex digunakan agar menu berjejer hilang di layar HP dan digantikan hamburger -->
        <ul class="nav gap-4 d-none d-md-flex align-items-center mb-0" style="font-family: serif;">
            <li class="nav-item">
                <a class="nav-link fw-bold px-0" href="/" style="color: #9C2A5C; font-size: 17px;">Beranda</a>
            </li>
            <li class="nav-item">
                <a class="nav-link fw-bold px-0" href="/#tentang" style="color: #9C2A5C; font-size: 17px;">Tentang</a>
            </li>
            <li class="nav-item">
                <a class="nav-link fw-bold px-0" href="/katalog" style="color: #9C2A5C; font-size: 17px;">Katalog</a>
            </li>
            <li class="nav-item">
                <a class="nav-link fw-bold px-0" href="/testimoni" style="color: #9C2A5C; font-size: 17px;">Testimoni</a>
            </li>
        </ul>
        
        <!-- BAGIAN KANAN: Tombol Auth / Login & Hamburger Mobile -->
        <div class="d-flex align-items-center gap-3">
            @auth
                <!-- Dropdown Profil jika sudah Login -->
                <div class="dropdown">
                    <button class="btn text-white rounded-pill fw-medium px-4 py-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background-color: #E25E97; border: none;">
                        <i class="bi bi-person-circle"></i> {{ explode(' ', Auth::user()->name ?? 'Customer')[0] }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow" style="border-radius: 10px;">
                        <li>
                            <a class="dropdown-item fw-medium" href="/riwayat" style="color: #9C2A5C;">
                                <i class="bi bi-clock-history"></i> Riwayat Pesanan
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger fw-bold" href="/logout">
                                <i class="bi bi-box-arrow-right"></i> Keluar
                            </a>
                        </li>
                    </ul>
                </div>
            @else
                <!-- Tombol Login (Bentuk Kapsul/Pill) -->
                <a href="/login" class="btn text-white rounded-pill fw-bold px-4 py-2" style="background-color: #E25E97; font-size: 16px;">
                    Login
                </a>
            @endauth

            <!-- Tombol Hamburger untuk tampilan Mobile -->
            <button class="hamburger d-md-none bg-transparent border-0 fs-2" onclick="toggleMenu()" style="color: #9C2A5C;">
                <i class="bi bi-list"></i>
            </button>
        </div>

    </div>
</nav>