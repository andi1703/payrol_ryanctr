<header id="page-topbar">
    <div class="navbar-header">
        <div class="d-flex">
            <!-- LOGO -->
            <div class="navbar-brand-box d-flex align-items-center">

                <!-- dark image -->
                <!-- <a href="<?php echo base_url() ?>dashboard" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="<?php echo base_url() ?>assets_back/images/logo-sm-dark.png" alt="Logo Small" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="<?php echo base_url() ?>assets_back/images/logo-dark.png" alt="Logo Dark" height="45">
                    </span>
                </a> -->

                <a href="<?php echo base_url() ?>dashboard" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="<?php echo base_url() ?>file/logo/logo-sm.png" alt="Logo Small" height="40">
                    </span>
                    <span class="logo-lg">
                        <img src="<?php echo base_url() ?>file/logo/logo-light.png" alt="Logo Light" height="45" class="mt-2 mb-2">
                    </span>
                </a>

            </div>


            <button type="button" class="btn btn-sm px-3 font-size-24 header-item waves-effect d-flex align-items-center my-auto" id="vertical-menu-btn">
                <i class="ri-menu-2-line align-middle"></i>
            </button>

        </div>

        <div class="d-flex">

            <div class="dropdown d-inline-block d-lg-none ml-2">
                <button type="button" class="btn header-item noti-icon waves-effect" id="page-header-search-dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="ri-search-line"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-0" aria-labelledby="page-header-search-dropdown">

                    <form class="p-3">
                        <div class="form-group m-0">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search ...">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="submit"><i class="ri-search-line"></i></button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="dropdown d-none d-lg-inline-block ml-1">
                <button type="button" class="btn header-item noti-icon waves-effect" data-toggle="fullscreen">
                    <i class="ri-fullscreen-line"></i>
                </button>
            </div>

            <div class="dropdown d-inline-block user-dropdown">
                <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img class="rounded-circle header-profile-user" src="<?php echo base_url() ?>assets_back/images/users/avatar-2.jpg" alt="Header Avatar">
                    <span class="d-none d-xl-inline-block ml-1" style="font-size:13px;font-weight:600;">
                        <?php echo htmlspecialchars($this->session->userdata('nama') ?: 'Admin'); ?>
                    </span>
                    <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                </button>

                <div class="dropdown-menu dropdown-menu-right">
                    <div class="dropdown-item-text py-2 px-3">
                        <p class="mb-0" style="font-size:12px;font-weight:700;color:#1e293b;">
                            <?php echo htmlspecialchars($this->session->userdata('nama') ?: '-'); ?>
                        </p>
                        <p class="mb-0" style="font-size:11px;color:#64748b;">
                            <?php echo htmlspecialchars($this->session->userdata('nama_role') ?: ''); ?>
                        </p>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger" href="<?php echo base_url('logout'); ?>">
                        <i class="ri-shut-down-line align-middle mr-1 text-danger"></i> Logout
                    </a>
                </div>
            </div>

            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item noti-icon right-bar-toggle waves-effect">
                    <i class="ri-settings-2-line"></i>
                </button>
            </div>

        </div>
    </div>
</header>