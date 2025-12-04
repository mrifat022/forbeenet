<div class="tap-top"><i data-feather="chevrons-up"></i></div><!-- tap on tap ends--><!-- page-wrapper Start-->
<div class="page-wrapper compact-wrapper" id="pageWrapper"><!-- Page Header Start-->
    <div class="page-header">
        <div class="header-wrapper row m-0">
            <div class="header-logo-wrapper col-auto p-0">
                <div class="logo-wrapper"><a href="index.html"><img class="img-fluid for-light" src="<?= base_url(); ?>assets/images/logo/logo.png" alt=""><img class="img-fluid for-dark" src="<?= base_url(); ?>assets/images/logo/logo_dark.png" alt=""></a></div>
                <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="align-center"></i></div>
            </div>
            <div class="nav-right col-xxl-7 col-xl-6 col-md-7 col-8 pull-right right-header p-0 ms-auto">
                <ul class="nav-menus">
                    <li class="fullscreen-body"> <span><svg id="maximize-screen">
                                <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#full-screen"></use>
                            </svg></span></li>
                    <li> <span class="header-search"><svg>
                                <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#search"></use>
                            </svg></span></li>
                    <li>
                        <div class="mode"><svg>
                                <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#moon"></use>
                            </svg></div>
                    </li>
                    <li class="onhover-dropdown">
                        <div class="notification-box"><svg>
                                <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#notification"></use>
                            </svg><span class="badge rounded-pill badge-success">4 </span></div>
                        <div class="onhover-show-div notification-dropdown">
                            <h6 class="f-18 mb-0 dropdown-title">Notifications </h6>
                            <ul>
                                <li class="b-l-primary border-4 toast default-show-toast align-items-center text-light border-0 fade show" aria-live="assertive" aria-atomic="true" data-bs-autohide="false">
                                    <div class="d-flex justify-content-between">
                                        <div class="toast-body">
                                            <p>Delivery processing</p>
                                        </div><button class="btn-close btn-close-white me-2 m-auto" type="button" data-bs-dismiss="toast" aria-label="Close"></button>
                                    </div>
                                </li>
                                <li class="b-l-success border-4 toast default-show-toast align-items-center text-light border-0 fade show" aria-live="assertive" aria-atomic="true" data-bs-autohide="false">
                                    <div class="d-flex justify-content-between">
                                        <div class="toast-body">
                                            <p>Order Complete</p>
                                        </div><button class="btn-close btn-close-white me-2 m-auto" type="button" data-bs-dismiss="toast" aria-label="Close"></button>
                                    </div>
                                </li>
                                <li class="b-l-secondary border-4 toast default-show-toast align-items-center text-light border-0 fade show" aria-live="assertive" aria-atomic="true" data-bs-autohide="false">
                                    <div class="d-flex justify-content-between">
                                        <div class="toast-body">
                                            <p>Tickets Generated</p>
                                        </div><button class="btn-close btn-close-white me-2 m-auto" type="button" data-bs-dismiss="toast" aria-label="Close"></button>
                                    </div>
                                </li>
                                <li class="b-l-warning border-4 toast default-show-toast align-items-center text-light border-0 fade show" aria-live="assertive" aria-atomic="true" data-bs-autohide="false">
                                    <div class="d-flex justify-content-between">
                                        <div class="toast-body">
                                            <p>Delivery Complete</p>
                                        </div><button class="btn-close btn-close-white me-2 m-auto" type="button" data-bs-dismiss="toast" aria-label="Close"></button>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="profile-nav onhover-dropdown pe-0 py-0">
                        <div class="d-flex profile-media"><img class="b-r-10" src="<?= base_url(); ?>assets/images/dashboard/profile.png" alt="">
                            <?php
                            $db = \Config\Database::connect();
                            $user_id = session('user_id');
                            $user = null;
                            if ($user_id) {
                                $user = $db->table('users')
                                    ->where('user_id', $user_id)
                                    ->get()
                                    ->getRow();
                            }
                            ?>
                            <div class="flex-grow-1"><span><?= $user ? $user->full_name : 'User' ?></span>
                                <p class="mb-0">
                                    <?= $user ? ($user->role == 1 ? 'Admin' : 'Teknisi') : 'User' ?>
                                    <i class="middle fa-solid fa-angle-down"></i>
                                </p>
                            </div>
                        </div>
                        <ul class="profile-dropdown onhover-show-div">
                            <!-- <li><a href="sign-up.html"><i data-feather="user"></i><span>Account </span></a></li>
                            <li><a href="mail-box.html"><i data-feather="mail"></i><span>Inbox</span></a></li>
                            <li><a href="task.html"><i data-feather="file-text"></i><span>Taskboard</span></a></li>
                            <li><a href="add-user.html"><i data-feather="settings"></i><span>Settings</span></a></li> -->
                            <li><a href="<?= site_url('auth/logout') ?>"><i data-feather="log-in"> </i><span>Log out</span></a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>