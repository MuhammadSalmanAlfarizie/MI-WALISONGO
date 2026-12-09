<div id="sidebar">

    <div class="sidebar-wrapper active">

        <div class="sidebar-header position-relative">

            <div class="d-flex justify-content-between align-items-center">

                <div class="logo">

                    <a href="{{ route('siswa.dashboard') }}">
                        <h5 class="mb-0">MI Walisongo</h5>
                    </a>

                </div>

                <div class="theme-toggle d-flex align-items-center">

                    <div class="form-check form-switch mb-0">

                        <input class="form-check-input me-0" type="checkbox" id="toggle-dark" style="cursor:pointer"
                            aria-label="Dark mode">

                    </div>

                </div>

                <div class="sidebar-toggler x">

                    <a href="#" class="sidebar-hide d-xl-none d-block">

                        <i class="bi bi-x bi-middle"></i>

                    </a>

                </div>

            </div>

        </div>

        <div class="sidebar-menu">

            <ul class="menu">

                <li class="sidebar-title">Menu Utama</li>

                <li class="sidebar-item {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">

                    <a href="{{ route('siswa.dashboard') }}" class="sidebar-link">

                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>

                    </a>

                </li>

                <li class="sidebar-title">Akademik</li>

                <li class="sidebar-item {{ request()->routeIs('siswa.data_diri') ? 'active' : '' }}">

                    <a href="{{ route('siswa.data_diri') }}" class="sidebar-link">

                        <i class="bi bi-person-vcard-fill"></i>
                        <span>Data Diri Siswa</span>

                    </a>

                </li>

                <li class="sidebar-item {{ request()->routeIs('siswa.kelas') ? 'active' : '' }}">

                    <a href="{{ route('siswa.kelas') }}" class="sidebar-link">

                        <i class="bi bi-door-open-fill"></i>
                        <span>Kelas Saya</span>

                    </a>

                </li>

                <li class="sidebar-item {{ request()->routeIs('siswa.jadwal') ? 'active' : '' }}">

                    <a href="{{ route('siswa.jadwal') }}" class="sidebar-link">

                        <i class="bi bi-calendar-week-fill"></i>
                        <span>Jadwal Pelajaran</span>

                    </a>

                </li>

                <li class="sidebar-item {{ request()->routeIs('siswa.mata_pelajaran') ? 'active' : '' }}">

                    <a href="{{ route('siswa.mata_pelajaran') }}" class="sidebar-link">

                        <i class="bi bi-book-fill"></i>
                        <span>Mata Pelajaran</span>

                    </a>

                </li>

                <li class="sidebar-item {{ request()->routeIs('siswa.guru') ? 'active' : '' }}">

                    <a href="{{ route('siswa.guru') }}" class="sidebar-link">

                        <i class="bi bi-person-badge-fill"></i>
                        <span>Guru Pengajar</span>

                    </a>

                </li>

                <li class="sidebar-item {{ request()->routeIs('siswa.riwayat_kelas') ? 'active' : '' }}">

                    <a href="{{ route('siswa.riwayat_kelas') }}" class="sidebar-link">

                        <i class="bi bi-clock-history"></i>
                        <span>Riwayat Kelas</span>

                    </a>

                </li>

                <li class="sidebar-title">Informasi</li>

                <li class="sidebar-item {{ request()->routeIs('siswa.pengumuman.*') ? 'active' : '' }}">

                    <a href="{{ route('siswa.pengumuman.index') }}" class="sidebar-link">

                        <i class="bi bi-megaphone-fill"></i>
                        <span>Pengumuman</span>

                    </a>

                </li>

                <li class="sidebar-item {{ request()->routeIs('siswa.profil_sekolah') ? 'active' : '' }}">

                    <a href="{{ route('siswa.profil_sekolah') }}" class="sidebar-link">

                        <i class="bi bi-building"></i>
                        <span>Profil Sekolah</span>

                    </a>

                </li>

                <li class="sidebar-title">Pengaturan</li>

                <li class="sidebar-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">

                    <a href="{{ route('profile.index') }}" class="sidebar-link">

                        <i class="bi bi-person-circle"></i>
                        <span>Profil</span>

                    </a>

                </li>

                <li class="sidebar-item">

                    <form action="{{ route('logout') }}" method="POST">

                        @csrf

                        <button type="submit" class="sidebar-link border-0 bg-transparent w-100 text-start"
                            onclick="return confirm('Apakah Anda yakin ingin logout?')">

                            <i class="bi bi-box-arrow-right"></i>
                            <span>Logout</span>

                        </button>

                    </form>

                </li>

            </ul>

        </div>

    </div>

</div>
