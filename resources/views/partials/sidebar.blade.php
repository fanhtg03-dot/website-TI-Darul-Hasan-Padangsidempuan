<div class="main-sidebar">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand mt-3 school-sidebar-brand">
            <img src="{{ asset(optional($pengaturan)->logo ?? 'default-logo.png') }}" alt="Logo Sekolah"
                class="school-sidebar-logo">

            <a href="{{ route('admin.dashboard') }}" class="school-sidebar-name">
                {{ optional($pengaturan)->name ?? config('app.name') }}
            </a>
        </div>

        <div class="sidebar-brand sidebar-brand-sm">
            <a href="#">{{ strtoupper(substr(config('app.name'), 0, 2)) }}</a>
        </div>

        <ul class="sidebar-menu">
            @if (Auth::check() && Auth::user()->roles == 'admin')

                <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-columns"></i> <span>Dashboard</span>
                    </a>
                </li>

                <li class="menu-header">Master Data</li>

                <li class="{{ request()->routeIs('jurusan.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('jurusan.index') }}"><i class="fas fa-book"></i>
                        <span>Jurusan</span></a>
                </li>

                <li class="{{ request()->routeIs('mapel.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('mapel.index') }}"><i class="fas fa-book"></i> <span>Mata
                            Pelajaran</span></a>
                </li>

                <li class="{{ request()->routeIs('guru.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('guru.index') }}"><i class="fas fa-user"></i> <span>Guru</span></a>
                </li>

                <li class="{{ request()->routeIs('kelas.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('kelas.index') }}"><i class="far fa-building"></i>
                        <span>Kelas</span></a>
                </li>

                <li class="{{ request()->routeIs('siswa.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('siswa.index') }}"><i class="fas fa-users"></i>
                        <span>Siswa</span></a>
                </li>

                <li class="{{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('jadwal.index') }}"><i class="fas fa-calendar"></i>
                        <span>Jadwal</span></a>
                </li>

                <li class="{{ request()->routeIs('user.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('user.index') }}"><i class="fas fa-user"></i> <span>User</span></a>
                </li>

                <li class="{{ request()->routeIs('pengumuman-sekolah.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('pengumuman-sekolah.index') }}"><i class="fas fa-bullhorn"></i>
                        <span>Pengumuman</span></a>
                </li>
                @php
                    $ppdbMenunggu = \App\Models\Pendaftaran::where('status', 'menunggu')->count();
                @endphp

                <li class="{{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.pendaftaran.index') }}">
                        <i class="fas fa-user-plus"></i>
                        <span>Pendaftaran PPDB</span>

                        @if ($ppdbMenunggu > 0)
                            <span class="badge badge-danger badge-pill ml-auto">
                                {{ $ppdbMenunggu }}
                            </span>
                        @endif
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.berita.index') }}">
                        <i class="fas fa-newspaper"></i>
                        <span>Berita dan Pengumuman</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.agenda.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.agenda.index') }}">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Agenda Sekolah</span>
                    </a>
                </li>


                <li class="{{ request()->routeIs('admin.prestasi.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.prestasi.index') }}">
                        <i class="fas fa-trophy"></i>
                        <span>Prestasi Siswa</span>
                    </a>
                </li>


                <li class="{{ request()->routeIs('admin.kegiatan.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.kegiatan.index') }}">
                        <i class="fas fa-images"></i>
                        <span>Kegiatan Sekolah</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.galeri.index') }}">
                        <i class="fas fa-camera"></i>
                        <span>Galeri Sekolah</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('pengaturan.index') }}"><i class="fas fa-cog"></i>
                        <span>Pengaturan</span></a>
                </li>

            @elseif (Auth::check() && Auth::user()->roles == 'guru')

                <li><a class="nav-link" href="{{ route('guru.dashboard') }}"><i class="fas fa-columns"></i>
                        <span>Dashboard</span></a></li>
                <li class="menu-header">Master Data</li>
                <li><a class="nav-link" href="{{ route('materi.index') }}"><i class="fas fa-book"></i>
                        <span>Materi</span></a></li>
                <li><a class="nav-link" href="{{ route('tugas.index') }}"><i class="fas fa-list"></i> <span>Tugas</span></a>
                </li>

            @elseif (Auth::check() && Auth::user()->roles == 'siswa')

                <li><a class="nav-link" href="{{ route('siswa.dashboard') }}"><i class="fas fa-columns"></i>
                        <span>Dashboard</span></a></li>
                <li><a class="nav-link" href="{{ route('siswa.materi') }}"><i class="fas fa-book"></i>
                        <span>Materi</span></a></li>
                <li><a class="nav-link" href="{{ route('siswa.tugas') }}"><i class="fas fa-list"></i> <span>Tugas</span></a>
                </li>

            @elseif (Auth::check() && Auth::user()->roles == 'orangtua')

                <li><a class="nav-link" href="{{ route('orangtua.dashboard') }}"><i class="fas fa-columns"></i>
                        <span>Dashboard</span></a></li>
                <li><a class="nav-link" href="{{ route('orangtua.tugas.siswa') }}"><i class="fas fa-list"></i>
                        <span>Tugas</span></a></li>

            @endif
        </ul>
    </aside>
</div>