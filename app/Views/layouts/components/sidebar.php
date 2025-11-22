<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="<?= base_url('dashboard') ?>" class="text-nowrap logo-img">
                <img src="<?= base_url('assets/images/logos/logo.svg') ?>" alt="">
            </a>
            <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                <i class="ti ti-x fs-6"></i>
            </div>
        </div>

        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar>
            <ul id="sidebarnav">
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Home</span>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link <?= ($page ?? '') == 'dashboard' ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>" aria-expanded="false">
                        <i class="ti ti-atom"></i>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>

                <li><span class="sidebar-divider lg"></span></li>

                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">UI</span>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link <?= ($page ?? '') == 'ui-buttons' ? 'active' : '' ?>" href="<?= base_url('ui-buttons') ?>" aria-expanded="false">
                        <i class="ti ti-layers-subtract"></i>
                        <span class="hide-menu">Buttons</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link <?= ($page ?? '') == 'ui-alerts' ? 'active' : '' ?>" href="<?= base_url('ui-alerts') ?>" aria-expanded="false">
                        <i class="ti ti-alert-circle"></i>
                        <span class="hide-menu">Alerts</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link <?= ($page ?? '') == 'ui-cards' ? 'active' : '' ?>" href="<?= base_url('ui-cards') ?>" aria-expanded="false">
                        <i class="ti ti-cards"></i>
                        <span class="hide-menu">Card</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link <?= ($page ?? '') == 'ui-forms' ? 'active' : '' ?>" href="<?= base_url('ui-forms') ?>" aria-expanded="false">
                        <i class="ti ti-file-text"></i>
                        <span class="hide-menu">Forms</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link <?= ($page ?? '') == 'ui-typography' ? 'active' : '' ?>" href="<?= base_url('ui-typography') ?>" aria-expanded="false">
                        <i class="ti ti-typography"></i>
                        <span class="hide-menu">Typography</span>
                    </a>
                </li>

                <li><span class="sidebar-divider lg"></span></li>

                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Auth</span>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="<?= base_url('login') ?>" aria-expanded="false">
                        <i class="ti ti-login"></i>
                        <span class="hide-menu">Login</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="<?= base_url('register') ?>" aria-expanded="false">
                        <i class="ti ti-user-plus"></i>
                        <span class="hide-menu">Register</span>
                    </a>
                </li>

                <li><span class="sidebar-divider lg"></span></li>

                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Extra</span>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link <?= ($page ?? '') == 'icon-tabler' ? 'active' : '' ?>" href="<?= base_url('icon-tabler') ?>" aria-expanded="false">
                        <i class="ti ti-archive"></i>
                        <span class="hide-menu">Tabler Icon</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link <?= ($page ?? '') == 'sample-page' ? 'active' : '' ?>" href="<?= base_url('sample-page') ?>" aria-expanded="false">
                        <i class="ti ti-file"></i>
                        <span class="hide-menu">Sample Page</span>
                    </a>
                </li>
            </ul>
            <!-- 
            <div class="unlimited-access hide-menu bg-light-secondary position-relative mb-7 mt-5 rounded">
                <div class="d-flex">
                    <div class="unlimited-access-title me-3">
                        <h6 class="fw-semibold fs-4 mb-6 text-dark w-85">Check My Github</h6>
                        <a href="https://github.com/AbhishekkMalviya" target="_blank" class="btn btn-secondary fs-2 fw-semibold">Check</a>
                    </div>
                    <div class="unlimited-access-img">
                        <img src="<?= base_url('assets/images/backgrounds/rocket.png') ?>" alt="" class="img-fluid">
                    </div>
                </div>
            </div> -->
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>