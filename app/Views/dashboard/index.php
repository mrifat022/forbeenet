<?= $this->extend('template/index'); ?>

<?= $this->section('content'); ?>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <!-- Filter code here if needed -->
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"> <svg class="stroke-icon">
                                    <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#stroke-home"></use>
                                </svg></a></li>
                        <li class="breadcrumb-item">Dashboard</li>
                        <li class="breadcrumb-item active">Default</li>
                    </ol>
                </div>
            </div>
        </div>
    </div><!-- Container-fluid starts-->

    <div class="container-fluid default-dashboard">
        <div class="row">
            <!-- Welcome Card - Full width on mobile, half on tablet, 1/3 on desktop -->
            <div class="col-12 col-md-6 col-xl-4 mb-3">
                <div class="card profile-box h-100">
                    <div class="card-body">
                        <div class="d-flex flex-column flex-lg-row media-wrapper justify-content-between">
                            <div class="flex-grow-1 mb-3 mb-lg-0">
                                <div class="greeting-user">
                                    <h2 class="f-w-600">Selamat Datang<br><?= isset($user) && $user ? $user->full_name : 'User' ?>!</h2>
                                    <p>Berikut Perkembangan Laporan Hari Ini!</p>
                                    <div class="whatsnew-btn">
                                        <a class="btn btn-outline-white" href="user-profile.html" target="_blank">View Profile</a>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex flex-column align-items-center">
                                <div class="clockbox"><svg id="clock" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 600">
                                        <g id="face">
                                            <circle class="circle" cx="300" cy="300" r="253.9"></circle>
                                            <path class="hour-marks" d="M300.5 94V61M506 300.5h32M300.5 506v33M94 300.5H60M411.3 107.8l7.9-13.8M493 190.2l13-7.4M492.1 411.4l16.5 9.5M411 492.3l8.9 15.3M189 492.3l-9.2 15.9M107.7 411L93 419.5M107.5 189.3l-17.1-9.9M188.1 108.2l-9-15.6"></path>
                                            <circle class="mid-circle" cx="300" cy="300" r="16.2"></circle>
                                        </g>
                                        <g id="hour">
                                            <path class="hour-hand" d="M300.5 298V142"></path>
                                            <circle class="sizing-box" cx="300" cy="300" r="253.9"></circle>
                                        </g>
                                        <g id="minute">
                                            <path class="minute-hand" d="M300.5 298V67"></path>
                                            <circle class="sizing-box" cx="300" cy="300" r="253.9"></circle>
                                        </g>
                                        <g id="second">
                                            <path class="second-hand" d="M300.5 350V55"></path>
                                            <circle class="sizing-box" cx="300" cy="300" r="253.9"></circle>
                                        </g>
                                    </svg>
                                </div>
                                <div class="badge f-10 p-0" id="txt"></div>
                            </div>
                        </div>
                        <div class="cartoon"><img class="img-fluid" src="<?= base_url(); ?>assets/images/dashboard/cartoon.svg" alt="vector women with laptop"></div>
                    </div>
                </div>
            </div>

            <!-- Widget Cards - 2 columns on mobile, 3 on tablet, 6 on desktop -->
            <div class="col-12 col-md-6 col-xl-8">
                <div class="row g-3">
                    <!-- Pelanggan -->
                    <div class="col-6 col-sm-6 col-lg-4">
                        <div class="card widget-1">
                            <div class="card-body">
                                <div class="widget-content">
                                    <div class="widget-round success">
                                        <div class="bg-round">
                                            <svg>
                                                <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#c-customer"></use>
                                            </svg>
                                            <svg class="half-circle svg-fill">
                                                <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#halfcircle"></use>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="f-light">Pelanggan</span>
                                        <h4><span><?= $total_pelanggan ?></span></h4>
                                    </div>
                                </div>
                                <div class="font-success f-w-500">
                                    <i class="bookmark-search me-1" data-feather="trending-up"></i>
                                    <span class="txt-success">+<?= $new_pelanggan ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pemasukan -->
                    <div class="col-6 col-sm-6 col-lg-4">
                        <div class="card widget-1">
                            <div class="card-body">
                                <div class="widget-content">
                                    <div class="widget-round success">
                                        <div class="bg-round">
                                            <svg class="fill-success">
                                                <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#c-revenue"></use>
                                            </svg>
                                            <svg class="half-circle svg-fill">
                                                <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#halfcircle"></use>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="f-light">Pemasukan</span>
                                        <h4 class="text-truncate"><span><?= format_rupiah($total_pemasukan) ?></span></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pengeluaran -->
                    <div class="col-6 col-sm-6 col-lg-4">
                        <div class="card widget-1">
                            <div class="card-body">
                                <div class="widget-content">
                                    <div class="widget-round secondary">
                                        <div class="bg-round">
                                            <svg>
                                                <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#c-revenue"></use>
                                            </svg>
                                            <svg class="half-circle svg-fill">
                                                <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#halfcircle"></use>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="f-light">Pengeluaran</span>
                                        <h4 class="text-truncate"><span><?= format_rupiah($total_pengeluaran) ?></span></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tagihan -->
                    <div class="col-6 col-sm-6 col-lg-4">
                        <div class="card widget-1">
                            <div class="card-body">
                                <div class="widget-content">
                                    <div class="widget-round primary">
                                        <div class="bg-round">
                                            <svg class="fill-primary">
                                                <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#c-invoice"></use>
                                            </svg>
                                            <svg class="half-circle svg-fill">
                                                <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#halfcircle"></use>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="f-light">Tagihan</span>
                                        <h4 class="text-truncate"><span><?= format_rupiah($total_tagihan) ?></span></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hutang -->
                    <div class="col-6 col-sm-6 col-lg-4">
                        <div class="card widget-1">
                            <div class="card-body">
                                <div class="widget-content">
                                    <div class="widget-round warning">
                                        <div class="bg-round">
                                            <i class="fa-solid fa-credit-card-alt"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="f-light">Hutang</span>
                                        <h4 class="text-truncate"><span><?= format_rupiah($total_hutang) ?></span></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Profit -->
                    <div class="col-6 col-sm-6 col-lg-4">
                        <div class="card widget-1">
                            <div class="card-body">
                                <div class="widget-content">
                                    <div class="widget-round warning">
                                        <div class="bg-round">
                                            <svg class="fill-warning">
                                                <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#c-profit"></use>
                                            </svg>
                                            <svg class="half-circle svg-fill">
                                                <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#halfcircle"></use>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="f-light">Profit</span>
                                        <h4 class="text-truncate"><span><?= format_rupiah($profit) ?></span></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- Container-fluid Ends-->
</div>

<?= $this->endSection(); ?>