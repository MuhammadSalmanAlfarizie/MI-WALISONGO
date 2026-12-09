<div id="sidebar">

    <div class="sidebar-wrapper active">

        <div class="sidebar-header position-relative">

            <div class="d-flex justify-content-between align-items-center">

                <div class="logo">
                    <a href="{{ route('admin.dashboard') }}">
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

                <li class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-title">Data Master</li>

                <li class="sidebar-item {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.siswa.index') }}" class="sidebar-link">
                        <i class="bi bi-people-fill"></i>
                        <span>Data Siswa</span>
                    </a>
                </li>

                <li class="sidebar-item {{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.guru.index') }}" class="sidebar-link">
                        <i class="bi bi-person-badge-fill"></i>
                        <span>Data Guru</span>
                    </a>
                </li>

                <li class="sidebar-item {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.kelas.index') }}" class="sidebar-link">
                        <i class="bi bi-door-open-fill"></i>
                        <span>Data Kelas</span>
                    </a>
                </li>

                <li class="sidebar-item {{ request()->routeIs('admin.mata_pelajaran.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.mata_pelajaran.index') }}" class="sidebar-link">
                        <i class="bi bi-book-fill"></i>
                        <span>Mata Pelajaran</span>
                    </a>
                </li>

                <li class="sidebar-title">Akademik</li>

                <li class="sidebar-item {{ request()->routeIs('admin.tahun_ajaran.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.tahun_ajaran.index') }}" class="sidebar-link">
                        <i class="bi bi-calendar-event-fill"></i>
                        <span>Tahun Ajaran</span>
                    </a>
                </li>

                <li class="sidebar-item {{ request()->routeIs('admin.siswa_kelas.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.siswa_kelas.index') }}" class="sidebar-link">
                        <i class="bi bi-person-lines-fill"></i>
                        <span>Penempatan Siswa</span>
                    </a>
                </li>

                <li class="sidebar-item {{ request()->routeIs('admin.jadwal_pelajaran.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.jadwal_pelajaran.index') }}" class="sidebar-link">
                        <i class="bi bi-calendar-week-fill"></i>
                        <span>Jadwal Pelajaran</span>
                    </a>
                </li>

                <li class="sidebar-item {{ request()->routeIs('admin.pengumuman.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.pengumuman.index') }}" class="sidebar-link">
                        <i class="bi bi-megaphone-fill"></i>
                        <span>Pengumuman</span>
                    </a>
                </li>

                <li class="sidebar-title">Pengaturan</li>

                <li class="sidebar-item {{ request()->routeIs('admin.akun.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.akun.index') }}" class="sidebar-link">
                        <i class="bi bi-person-gear"></i>
                        <span>Manajemen Akun</span>
                    </a>
                </li>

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
