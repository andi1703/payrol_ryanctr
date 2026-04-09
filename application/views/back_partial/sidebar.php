<div class="vertical-menu">
    <div data-simplebar class="h-100">
        <div id="sidebar-menu">
            <?php
            $current = uri_string();
            $isDashboardActive = ($current === 'dashboard' || $current === '');
            $isAbsenActive = (strpos($current, 'Back_Absen') !== false || strpos($current, 'back_absen') !== false);
            $isLaporanAbsenActive = (strpos($current, 'Back_Laporan_Absen') !== false || strpos($current, 'laporan_absen') !== false);
            $isKaryawanActive = (strpos($current, 'karyawan') !== false || strpos($current, 'Back_Karyawan') !== false);
            $isJabatanActive = (strpos($current, 'jabatan') !== false || strpos($current, 'Back_Jabatan') !== false);
            $isJamKerjaActive = (strpos($current, 'jam_kerja') !== false || strpos($current, 'Back_JamKerja') !== false || strpos($current, 'Back_JabatanJamKerja') !== false);
            $isHariLiburActive = (strpos($current, 'Back_HariLibur') !== false || strpos($current, 'hari_libur') !== false);
            $isCutiBersamaActive = (strpos($current, 'Back_CutiBersama') !== false || strpos($current, 'cuti_bersama') !== false);
            $isHakCutiActive = (strpos($current, 'Back_HakCutiJabatan') !== false || strpos($current, 'hak_cuti_jabatan') !== false);
            $isCutiKaryawanActive = (strpos($current, 'Back_Cuti') !== false || strpos($current, 'cuti_karyawan') !== false);
            $isMasterDataActive = ($isKaryawanActive || $isJabatanActive || $isJamKerjaActive || $isHariLiburActive || $isCutiBersamaActive || $isHakCutiActive);
            $isPelanggaranActive  = (strpos($current, 'Back_Pelanggaran') !== false);
            $isInputPelActive    = (strpos($current, 'Back_Pelanggaran/input') !== false);
            $isKategoriPelActive = (strpos($current, 'Back_Pelanggaran/kategori') !== false);
            $isLaporanPelActive  = ($isPelanggaranActive && !$isInputPelActive && !$isKategoriPelActive);
            $isKasbonActive      = (strpos($current, 'Back_Kasbon') !== false);
            ?>

            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="<?php echo $isDashboardActive ? 'mm-active' : ''; ?>">
                    <a href="<?php echo base_url('dashboard'); ?>" class="waves-effect">
                        <i class="bx bx-home-circle"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="menu-title">ABSENSI</li>

                <li class="<?php echo $isAbsenActive ? 'mm-active' : ''; ?>">
                    <a href="<?php echo base_url('Back_Absen/scan'); ?>" class="waves-effect">
                        <i class="bx bx-qr-scan"></i>
                        <span>Scan Absensi</span>
                    </a>
                </li>

                <li class="<?php echo $isLaporanAbsenActive ? 'mm-active' : ''; ?>">
                    <a href="<?php echo base_url('Back_Laporan_Absen'); ?>" class="waves-effect">
                        <i class="bx bx-bar-chart-alt-2"></i>
                        <span>Laporan Absensi</span>
                    </a>
                </li>

                <li class="<?php echo $isCutiKaryawanActive ? 'mm-active' : ''; ?>">
                    <a href="<?php echo base_url('Back_Cuti'); ?>" class="waves-effect">
                        <i class="bx bx-calendar-check"></i>
                        <span>Kelola Cuti Karyawan</span>
                    </a>
                </li>

                <li class="<?php echo $isMasterDataActive ? 'mm-active' : ''; ?>">
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="bx bx-server"></i>
                        <span>Master Data Absensi</span>
                    </a>

                    <ul class="sub-menu" aria-expanded="false">

                        <!-- MANAJEMEN KARYAWAN -->
                        <li class="menu-title">MANAJEMEN KARYAWAN</li>
                        <li class="<?php echo $isKaryawanActive ? 'mm-active' : ''; ?>">
                            <a href="<?php echo base_url('Back_Karyawan'); ?>">
                                <i class="bx bx-user"></i> Karyawan
                            </a>
                        </li>
                        <li class="<?php echo $isJabatanActive ? 'mm-active' : ''; ?>">
                            <a href="<?php echo base_url('Back_Jabatan'); ?>">
                                <i class="bx bx-briefcase"></i> Jabatan
                            </a>
                        </li>

                        <!-- MANAJEMEN JAM KERJA -->
                        <li class="menu-title">MANAJEMEN JAM KERJA</li>

                        <ul class="sub-menu" aria-expanded="false">
                            <li class="<?php echo ($current == 'Back_JamKerja' || strpos($current, 'Back_JamKerja/index') !== false || strpos($current, 'Back_JamKerja/add') !== false || strpos($current, 'Back_JamKerja/edit') !== false) ? 'mm-active' : ''; ?>">
                                <a href="<?php echo base_url('Back_JamKerja'); ?>">
                                    <i class="bx bx-list-ul"></i> Template Jam Kerja
                                </a>
                            </li>
                            <li class="<?php echo (strpos($current, 'Back_JabatanJamKerja') !== false) ? 'mm-active' : ''; ?>">
                                <a href="<?php echo base_url('Back_JabatanJamKerja'); ?>">
                                    <i class="bx bx-briefcase"></i> Setting Jam Kerja
                                </a>
                            </li>
                        </ul>

                        <li class="<?php echo $isHariLiburActive ? 'mm-active' : ''; ?>">
                            <a href="<?php echo base_url('Back_HariLibur'); ?>">
                                <i class="bx bx-calendar-event"></i> Hari Libur Nasional
                            </a>
                        </li>

                        <!-- MANAJEMEN CUTI -->
                        <li class="menu-title">MANAJEMEN CUTI</li>

                        <li class="<?php echo $isCutiBersamaActive ? 'mm-active' : ''; ?>">
                            <a href="<?php echo base_url('Back_CutiBersama'); ?>">
                                <i class="bx bx-calendar-minus"></i> Cuti Bersama
                            </a>
                        </li>
                        <li class="<?php echo $isHakCutiActive ? 'mm-active' : ''; ?>">
                            <a href="<?php echo base_url('Back_HakCutiJabatan'); ?>">
                                <i class="bx bx-id-card"></i> Hak Cuti Jabatan
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- PENGGAJIAN -->
                <li class="menu-title">PENGGAJIAN</li>

                <li class="<?php echo $isPelanggaranActive ? 'mm-active' : ''; ?>">
                    <a href="javascript:void(0);" class="has-arrow waves-effect">
                        <i class="bx bx-error-circle"></i>
                        <span>Potongan Poin</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li class="<?php echo $isInputPelActive ? 'mm-active' : ''; ?>">
                            <a href="<?php echo base_url('Back_Pelanggaran/input'); ?>">
                                <i class="bx bx-edit"></i>Input Potongan Poin
                            </a>
                        </li>
                        <li class="<?php echo $isLaporanPelActive ? 'mm-active' : ''; ?>">
                            <a href="<?php echo base_url('Back_Pelanggaran'); ?>">
                                <i class="bx bx-calendar-check"></i>Laporan Poin
                            </a>
                        </li>
                        <li class="<?php echo $isKategoriPelActive ? 'mm-active' : ''; ?>">
                            <a href="<?php echo base_url('Back_Pelanggaran/kategori'); ?>">
                                <i class="bx bx-category"></i>Kategori Poin
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="<?php echo $isKasbonActive ? 'mm-active' : ''; ?>">
                    <a href="javascript:void(0);" class="has-arrow waves-effect">
                        <i class="bx bx-money"></i>
                        <span>Kasbon Karyawan</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li class="<?php echo ($isKasbonActive && strpos($current, 'Back_Kasbon/laporan') === false) ? 'mm-active' : ''; ?>">
                            <a href="<?php echo base_url('Back_Kasbon'); ?>">
                                <i class="bx bx-list-ul"></i>Daftar Kasbon
                            </a>
                        </li>
                        <li class="<?php echo (strpos($current, 'Back_Kasbon/laporan') !== false) ? 'mm-active' : ''; ?>">
                            <a href="<?php echo base_url('Back_Kasbon/laporan'); ?>">
                                <i class="bx bx-bar-chart-alt-2"></i>Laporan Kasbon
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>

            <style>
                /* keep sidebar usable on small screens */
                @media (max-width: 767px) {
                    .vertical-menu {
                        position: fixed;
                        top: 56px;
                        left: 0;
                        bottom: 0;
                        width: 220px;
                        z-index: 1030;
                        background: #2a3f54;
                    }

                    #layout-wrapper .main-content {
                        margin-left: 0 !important;
                    }
                }
            </style>
        </div>
    </div>
</div>