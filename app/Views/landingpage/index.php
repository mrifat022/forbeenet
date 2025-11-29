<!DOCTYPE html>
<html lang="en">
<style>
    .social-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.1);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .social-circle i {
        font-size: 22px;
        color: #fff;
    }

    .social-circle:hover {
        transform: translateY(-5px);
    }

    .social-circle.instagram:hover {
        background: linear-gradient(45deg, #f09433, #bc1888);
    }

    .social-circle.youtube:hover {
        background: #FF0000;
    }

    .social-circle.facebook:hover {
        background: #1877F2;
    }

    .social-circle.whatsapp:hover {
        background: #25D366;
    }

    /* Footer Divider */
    .footer-divider {
        width: 2px;
        height: 150px;
        background: linear-gradient(to bottom, transparent, rgba(255, 255, 255, 0.3), transparent);
    }

    @media (max-width: 1199px) {
        .footer-divider {
            display: none;
        }
    }

    /* Responsive Benefit Cards */
    .benefit-box {
        padding: 1rem !important;
        border-radius: 15px;
        transition: transform 0.3s ease;
    }

    .benefit-box:hover {
        transform: translateY(-5px);
    }

    @media (max-width: 767px) {
        .benefit-box {
            padding: 0.75rem !important;
        }

        .benefit-box h5 {
            font-size: 1rem;
        }

        .benefit-box small {
            font-size: 0.7rem;
        }

        .benefit-box i {
            font-size: 22px !important;
        }
    }

    /* Responsive Feature Cards */
    @media (max-width: 991px) {
        .feature-box {
            margin-bottom: 1rem;
        }
    }

    @media (max-width: 575px) {
        .feature-section {
            margin-top: 80px !important;
            padding-top: 50px !important;
        }
    }

    /* Responsive Pricing Cards */
    .pricing-simple {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .pricing-simple:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    @media (max-width: 991px) {
        .pricing-simple h5 span {
            font-size: 2rem !important;
        }
    }

    @media (max-width: 575px) {
        .pricing-simple h5 span {
            font-size: 1.75rem !important;
        }
    }

    /* Responsive Footer */
    @media (max-width: 1199px) {
        .footer-contact {
            margin-bottom: 2rem;
        }
    }

    @media (max-width: 767px) {
        .social-icons {
            justify-content: start !important;
        }

        .footer-contact h6 {
            font-size: 1rem;
        }

        .footer-contact p {
            font-size: 0.875rem;
        }
    }

    .contact-icon-circle {
        width: 50px;
        height: 50px;
        min-width: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid rgba(255, 255, 255, 0.2);
    }

    .contact-icon-circle i {
        font-size: 20px;
        color: #fff;
    }

    /* Contact Text */
    .footer-contact p {
        font-size: 14px;
        line-height: 1.5;
    }

    .footer-contact small {
        font-size: 12px;
        line-height: 1.4;
    }
</style>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Cuba admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Cuba admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="pixelstrap">
    <link rel="icon" href="<?= base_url(); ?>assets/images/favicon.png" type="image/x-icon">
    <link rel="shortcut icon" href="<?= base_url(); ?>assets/images/favicon.png" type="image/x-icon">
    <title>Forbee.net</title>
    <!-- Google font-->
    <link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@700&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/fontawesome.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets/fontawesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/icofont.css">
    <link rel="icon" href="<?= base_url(); ?>assets/svg/landing-icons.svg">
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/slick.css">
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/slick-theme.css">
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/animate.css">
    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/bootstrap.css">
    <!-- App css-->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/style.css">
    <!-- Responsive css-->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/responsive.css">
    <script defer src="<?= base_url(); ?>assets/css/color-1.js"></script>
    <script defer src="<?= base_url(); ?>assets/css/color-2.js"></script>
    <script defer src="<?= base_url(); ?>assets/css/color-3.js"></script>
    <script defer src="<?= base_url(); ?>assets/css/color-4.js"></script>
    <script defer src="<?= base_url(); ?>assets/css/color-5.js"></script>
    <script defer src="<?= base_url(); ?>assets/css/color-6.js"></script>
    <script defer src="<?= base_url(); ?>assets/css/responsive.js"></script>
    <script defer src="<?= base_url(); ?>assets/css/style.js"></script>
    <link href="<?= base_url(); ?>assets/css/color-1.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/color-2.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/color-3.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/color-4.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/color-5.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/color-6.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/responsive.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet">
</head>

<body class="landing-page">
    <!-- tap on top starts-->
    <div class="tap-top">
        <i data-feather="chevrons-up"></i>
    </div>
    <!-- tap on tap ends-->
    <!-- page-wrapper Start-->
    <div class="landing-page">
        <!-- landing page header start-->
        <div class="sticky-header">
            <header>
                <nav class="navbar navbar-b navbar-dark navbar-trans navbar-expand-xl fixed-top nav-padding" id="sidebar-menu"><a class="navbar-brand p-0" href="#"><img class="img-fluid" src="<?= base_url(); ?>assets/images/landing/landing_logo.png" alt=""></a><button class="navbar-toggler navabr_btn-set custom_nav" type="button" data-bs-toggle="collapse" data-bs-target="#navbarDefault" aria-controls="navbarDefault" aria-expanded="false" aria-label="Toggle navigation"><span></span><span></span><span></span></button>
                    <div class="navbar-collapse justify-content-center collapse hidenav" id="navbarDefault">
                        <ul class="navbar-nav navbar_nav_modify" id="scroll-spy">
                            <li class="nav-item"><a class="nav-link" href="#home">Beranda</a></li>
                            <li class="nav-item"><a class="nav-link" href="#features">Fitur</a></li>
                            <li class="nav-item"><a class="nav-link" href="#package">Paket</a></li>
                            <li class="nav-item">
                                <a class="btn btn-pill btn-primary" href="https://terralink.bayarinternet.com/customer/login" type="button">
                                    <h6 class="text-white"> Portal Pelanggan</h6>
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </header>
        </div>
        <!-- Page Body Start            -->
        <div class="landing-home" id="home">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-sm-10">
                        <div class="content text-center">
                            <div>
                                <h6 class="content-title">
                                    <img class="arrow-decore" src="<?= base_url(); ?>assets/images/landing/decore/arrow.svg" alt="">
                                    <span class="sub-title">Mempersembahkan </span>
                                </h6>
                                <h1 class="wow fadeIn">Internet <span>Super Cepat </span> untuk Hidup Digital Anda</h1>
                                <p class="mt-3 wow fadeIn">Nikmati koneksi internet fiber optik berkecepatan tinggi hingga 1 Gbps dengan harga terjangkau. Cocok untuk streaming, gaming, dan work from home.</p>
                                <div class="btn mt-4">
                                    <div class="buy-btn rounded-pill">
                                        <a class="nav-link js-scroll" href="https://1.envato.market/3GVzd" target="_blank">
                                            <i class="fa-solid fa-rocket me-2"></i>Daftar Sekarang
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-8 col-lg-10 mt-4">
                        <div class="row g-2 g-md-3 justify-content-center">
                            <!-- Card 1 -->
                            <div class="col-lg-2 col-md-4 col-4">
                                <div class="benefit-box pink text-center p-3">
                                    <div class="mb-1">
                                        <i class="fa-solid fa-tower-broadcast" style="font-size: 28px; color: #fff;"></i>
                                    </div>
                                    <h5 class="text-white mb-0">50+</h5>
                                    <small class="text-white d-block">Area Coverage</small>
                                </div>
                            </div>

                            <!-- Card 2 -->
                            <div class="col-lg-2 col-md-4 col-4">
                                <div class="benefit-box purple text-center p-3">
                                    <div class="mb-1">
                                        <i class="fa-solid fa-clock" style="font-size: 28px; color: #fff;"></i>
                                    </div>
                                    <h5 class="text-white mb-0">99.9%</h5>
                                    <small class="text-white d-block">Uptime</small>
                                </div>
                            </div>

                            <!-- Card 3 -->
                            <div class="col-lg-2 col-md-4 col-4">
                                <div class="benefit-box red text-center p-3">
                                    <div class="mb-1">
                                        <i class="fa-solid fa-headset" style="font-size: 28px; color: #fff;"></i>
                                    </div>
                                    <h5 class="text-white mb-0">24/7</h5>
                                    <small class="text-white d-block">Support</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-9 col-md-10 col-11 mt-4">
                        <div class="card common-hover">
                            <div class="card-header border-t-danger">
                                <h5><i class="fa-solid fa-search me-2"></i>Cek Tagihan Anda</h5>
                            </div>
                            <div class="card-body">
                                <div class="input-group input-group-lg">
                                    <input class="form-control" type="text" id="customer_id_input" placeholder="Masukkan ID Customer" aria-label="Customer ID" aria-describedby="button-addon2" />
                                    <button class="btn btn-warning d-none d-sm-block" id="button-check-billing" type="button">Cek Tagihan</button>
                                    <button class="btn btn-warning d-block d-sm-none" id="button-check-billing-mobile" type="button"><i class="fa-solid fa-search"></i></button>
                                </div>
                                <i class="fa-solid fa-exclamation-circle mt-3"></i> <span> ID Customer dapat ditemukan pada tagihan atau konfirmasi pendaftaran Anda</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <section class="section-space feature-section" style="margin-top: 150px; padding-top: 100px;" id="features">
            <ul class="decoration">
                <li class="round-gif"><img src="<?= base_url(); ?>assets/images/landing/gifs/5.gif" alt=""></li>
            </ul>
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 wow pulse">
                        <div class="landing-title">
                            <h5 class="sub-title">Mengapa Memilih TERRALINK SOLUSINDO?</h5>
                            <h2> Memperkenalkan <span class="gradient-5">Fitur Utama</span></h2>
                            <p>Kami berkomitmen memberikan layanan internet terbaik dengan teknologi terdepan dan dukungan pelanggan yang luar biasa.</p>
                        </div>
                        <div class="vector-image"> <img src="<?= base_url(); ?>assets/images/landing/vectors/2.svg" alt="vector women"></div>
                    </div>
                </div>
                <div class="row g-3 g-md-4">
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="feature-box common-card bg-feature-1">
                            <div class="feature-icon"> <img src="<?= base_url(); ?>assets/images/landing/feature-icon/speed.svg" alt="" width="40" height="40"></div>
                            <h2>Kecepatan Tinggi</h2>
                            <br>
                            <p class="mb-0">Nikmati kecepatan download hingga 1 Gbps dengan teknologi fiber optik terbaru. Perfect untuk streaming 4K dan gaming online. </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="feature-box common-card bg-feature-2">
                            <div class="feature-icon"> <img src="<?= base_url(); ?>assets/images/landing/feature-icon/network-wireless.svg" alt="" width="30" height="30"></div>
                            <h2>Jaringan Stabil</h2>
                            <br>
                            <p class="mb-0">Uptime 99.9% dengan redundant network infrastructure. Tidak ada lag atau putus koneksi saat sedang penting.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="feature-box common-card bg-feature-3">
                            <div class="feature-icon"> <img src="<?= base_url(); ?>assets/images/landing/feature-icon/support.svg" alt="" width="30" height="30"></div>
                            <h2>Support 24/7</h2>
                            <br>
                            <p class="mb-0">Tim teknis berpengalaman siap membantu Anda kapan saja. Chat, call, atau WhatsApp - respons dalam 5 menit.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="feature-box common-card bg-feature-4">
                            <div class="feature-icon"> <img src="<?= base_url(); ?>assets/images/landing/feature-icon/dollar-bag.svg" alt="" width="30" height="30"></div>
                            <h2>Harga Terjangkau</h2>
                            <br>
                            <p class="mb-0">Paket internet dengan harga kompetitif mulai dari Rp 299K/bulan. Tanpa biaya tersembunyi, semua sudah termasuk.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="feature-box common-card bg-feature-5">
                            <div class="feature-icon"> <img src="<?= base_url(); ?>assets/images/landing/feature-icon/5.svg" alt=""></div>
                            <h2>Instalasi Gratis</h2>
                            <br>
                            <p class="mb-0">Pemasangan dan konfigurasi gratis oleh teknisi bersertifikat. Siap digunakan dalam 24 jam setelah pendaftaran.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="feature-box common-card bg-feature-5">
                            <div class="feature-icon"> <img src="<?= base_url(); ?>assets/images/landing/feature-icon/6.svg" alt=""></div>
                            <h2>WiFi Router Premium</h2>
                            <br>
                            <p class="mb-0">Router WiFi 6 gratis dengan coverage hingga 300m². Support multiple device tanpa lag atau lemot. </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="section-space framework-section" id="package">
            <div class="container">
                <ul class="decoration">
                    <li class="loader-line-gif"><img src="<?= base_url(); ?>assets/images/landing/gifs/6.gif" alt=""></li>
                    <li class="wavy-gif"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 251 38">
                            <path fill="none" stroke-width="10" stroke-miterlimit="10" d="M0,9C17.93,9,17.93,29,35.85,29S53.78,9,71.71,9s17.92,20,35.85,20S125.49,9,143.42,9s17.93,20,35.86,20S197.21,9,215.14,9,233.07,29,251,29"></path>
                        </svg></li>
                </ul>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="landing-title">
                            <h5 class="sub-title">Pilhan Paket Bervariasi</h5>
                            <h2>Pilih <span class="gradient-7">Paket</span> Sesuai Kebutuhan</h2>
                            <p>Paket internet fleksibel untuk rumah, bisnis, dan enterprise. Semua paket sudah termasuk instalasi gratis dan router WiFi.</p>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-body pricing-content">
                                <div class="row g-sm-4 g-3 justify-content-center">
                                    <!-- Card 1: Basic -->
                                    <div class="col-lg-4 col-md-6 col-sm-10">
                                        <div class="card text-center pricing-simple h-100">
                                            <div class="card-body">
                                                <h4>Basic</h4>
                                                <h5>
                                                    <span style="font-size: 2.5rem; font-weight: 700;">Rp 125k</span>
                                                    <small style="font-size: 1rem; font-weight: 400;"> / Bulan</small>
                                                </h5>
                                                <ul class="pricing-content">
                                                    <li><i class="fa-solid fa-circle-check"></i>Kecepatan 10 Mbps</li>
                                                    <li><i class="fa-solid fa-circle-check"></i>Unlimited Kuota</li>
                                                    <li><i class="fa-solid fa-circle-check"></i>Instalasi Gratis</li>
                                                    <li><i class="fa-solid fa-circle-check"></i>Support 24/7</li>
                                                </ul>
                                            </div>
                                            <a class="btn btn-lg btn-primary btn-block" href="#">Pilih Paket</a>
                                        </div>
                                    </div>

                                    <!-- Card 2: Pro -->
                                    <div class="col-lg-4 col-md-6 col-sm-10">
                                        <div class="card text-center pricing-simple h-100">
                                            <div class="card-body">
                                                <h4>Pro</h4>
                                                <h5>
                                                    <span style="font-size: 2.5rem; font-weight: 700;">Rp 150k</span>
                                                    <small style="font-size: 1rem; font-weight: 400;"> / Bulan</small>
                                                </h5>
                                                <ul class="pricing-content">
                                                    <li><i class="fa-solid fa-circle-check"></i>Kecepatan 15 Mbps</li>
                                                    <li><i class="fa-solid fa-circle-check"></i>Unlimited Kuota</li>
                                                    <li><i class="fa-solid fa-circle-check"></i>Instalasi Gratis</li>
                                                    <li><i class="fa-solid fa-circle-check"></i>Support 24/7</li>
                                                </ul>
                                            </div>
                                            <a class="btn btn-lg btn-primary btn-block" href="#">Pilih Paket</a>
                                        </div>
                                    </div>

                                    <!-- Card 3: Enterprise -->
                                    <div class="col-lg-4 col-md-6 col-sm-10">
                                        <div class="card text-center pricing-simple h-100">
                                            <div class="card-body">
                                                <h4>Enterprise</h4>
                                                <h5>
                                                    <span style="font-size: 2.5rem; font-weight: 700;">Rp 175k</span>
                                                    <small style="font-size: 1rem; font-weight: 400;"> / Bulan</small>
                                                </h5>
                                                <ul class="pricing-content">
                                                    <li><i class="fa-solid fa-circle-check"></i>Kecepatan 20 Mbps</li>
                                                    <li><i class="fa-solid fa-circle-check"></i>Unlimited Kuota</li>
                                                    <li><i class="fa-solid fa-circle-check"></i>Instalasi Gratis</li>
                                                    <li><i class="fa-solid fa-circle-check"></i>Support 24/7</li>
                                                </ul>
                                            </div>
                                            <a class="btn btn-lg btn-primary btn-block" href="#">Pilih Paket</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <footer class="footer-bg">
            <div class="container">
                <div class="landing ptb50">
                    <!-- <div class="feature-content">
                        <ul>
                            <li>
                                <h4>Trending Template</h4><img src="<?= base_url(); ?>assets/images/landing/feature-img.png" alt="leaf golden">
                            </li>
                            <li>
                                <h4>Overall Best rated Template</h4><img src="<?= base_url(); ?>assets/images/landing/feature-img.png" alt="leaf golden">
                            </li>
                            <li>
                                <h4>Weekly Best Seller</h4><img src="<?= base_url(); ?>assets/images/landing/feature-img.png" alt="leaf golden">
                            </li>
                        </ul>
                    </div>
                    <div class="landing-title">
                        <h2>Build a <span class="gradient-13">stunning site </span> today</h2>
                        <p>The Cuba Bootstrap Admin Theme Trusted By Many Developers World Wide.If You like Our Template So Please Rate Us.</p>
                    </div>
                    <div class="footer-content">
                        <ul class="license-list">
                            <li> <img src="<?= base_url(); ?>assets/images/landing/icon/right.svg" alt="Right icon">
                                <h6>Free future template updates</h6>
                            </li>
                            <li> <img src="<?= base_url(); ?>assets/images/landing/icon/right.svg" alt="Right icon">
                                <h6>Premium bundled plugins</h6>
                            </li>
                            <li> <img src="<?= base_url(); ?>assets/images/landing/icon/right.svg" alt="Right icon">
                                <h6>Quality checked by Envato</h6>
                            </li>
                        </ul><a class="btn btn-lg btn-primary rounded-pill purchase-btn" target="_blank" href="https://1.envato.market/3GVzd">Buy Now </a>
                    </div> -->
                    <div class="row">
                        <div class="col-xl-4 col-lg-12 col-md-12">
                            <div class="footer-contact text-start text-lg-center text-xl-start">
                                <a href="index.html">
                                    <img src="<?= base_url(); ?>assets/images/logo/forbee.png" alt="logo">
                                </a>
                                <p class="text-white mt-3">Internet dari warga untuk warga, cepat, hemat, dan selalu siap mendukung aktivitas sehari-hari. Forbee.net menjadi solusi terbaik untuk menghadirkan koneksi aman, hemat, dan nyaman bagi seluruh lingkungan.</p>
                            </div>
                        </div>
                        <div class="col-xl-2 d-none d-xl-flex align-items-center justify-content-center">
                            <div class="footer-divider"></div>
                        </div>
                        <div class="col-xl-2 col-lg-6 col-md-6 col-sm-6">
                            <div class="footer-contact text-start">
                                <h6 class="text-white mb-3">MEDIA SOSIAL</h6>
                                <div class="social-icons d-flex gap-3">
                                    <div class="social-circle instagram">
                                        <i class="fab fa-instagram"></i>
                                    </div>
                                    <div class="social-circle youtube">
                                        <i class="fab fa-youtube"></i>
                                    </div>
                                    <div class="social-circle facebook">
                                        <i class="fab fa-facebook-f"></i>
                                    </div>
                                    <div class="social-circle whatsapp">
                                        <i class="fab fa-whatsapp"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-1 d-none d-xl-flex align-items-center justify-content-center">
                            <div class="footer-divider"></div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                            <div class="footer-contact text-start">
                                <h6 class="text-white mb-4">FORBEE HOME CARE</h6>

                                <!-- Email Contact -->
                                <div class="d-flex align-items-start mb-3">
                                    <div class="contact-icon-circle me-3">
                                        <i class="fa-solid fa-envelope"></i>
                                    </div>
                                    <div>
                                        <p class="text-white mb-0">homecare@forbee.net</p>
                                        <small class="text-white-50">Hubungi kami</small>
                                    </div>
                                </div>

                                <!-- Phone Contact -->
                                <div class="d-flex align-items-start mb-3">
                                    <div class="contact-icon-circle me-3">
                                        <i class="fa-solid fa-headset"></i>
                                    </div>
                                    <div>
                                        <p class="text-white mb-0">Contact Center: <strong>1500933</strong></p>
                                        <small class="text-white-50">HOTLINE 24 Jam</small>
                                    </div>
                                </div>

                                <!-- Address -->
                                <div class="d-flex align-items-start mb-3">
                                    <div class="contact-icon-circle me-3">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </div>
                                    <div>
                                        <p class="text-white mb-0">MidPlaza 2, 8th Floor</p>
                                        <small class="text-white-50">Jl Jendral Sudirman Kav 10-11<br>Jakarta 10220 – Indonesia</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sub-footer row g-2">
                    <div class="col-md-6 col-12 text-center text-md-start">
                        <h6 class="mb-0">Copyright © 2025 Forbee.net, All rights reserved.</h6>
                    </div>
                    <div class="col-md-6 col-12 text-center text-md-end">
                        <ul>
                            <li>
                                <h6 class="mb-0">Find us on</h6>
                            </li>
                            <li> <a href="https://www.facebook.com/"><i class="fa-brands fa-square-facebook"></i></a></li>
                            <li><a href="https://twitter.com/login"> <i class="fa-brands fa-square-x-twitter"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>
    </div><!-- latest jquery-->
    <script src="<?= base_url(); ?>assets/js/jquery-3.5.1.min.js"></script><!-- Bootstrap js-->
    <script src="<?= base_url(); ?>assets/js/bootstrap/bootstrap.bundle.min.js"></script><!-- feather icon js-->
    <script src="<?= base_url(); ?>assets/js/icons/feather-icon/feather.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/icons/feather-icon/feather-icon.js"></script><!-- Plugins JS start-->
    <script src="<?= base_url(); ?>assets/js/tooltip-init.js"></script>
    <script src="<?= base_url(); ?>assets/js/animation/wow/wow.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/landing_sticky.js"></script>
    <script src="<?= base_url(); ?>assets/js/landing.js"></script>
    <script src="<?= base_url(); ?>assets/js/jarallax_libs/libs.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/slick/slick.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/slick/slick.js"></script>
    <script src="<?= base_url(); ?>assets/js/landing-slick.js"></script><!-- Plugins JS Ends-->

    <!-- Custom Check Billing Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const customerIdInput = document.getElementById('customer_id_input');
            const btnCheckBilling = document.getElementById('button-check-billing');
            const btnCheckBillingMobile = document.getElementById('button-check-billing-mobile');

            function checkBilling() {
                const customerId = customerIdInput.value.trim();

                if (customerId === '') {
                    alert('Silakan masukkan ID Customer terlebih dahulu');
                    customerIdInput.focus();
                    return;
                }

                // Redirect to check billing page with customer ID
                const url = 'https://terralink.bayarinternet.com/check-billing/' + customerId;
                window.open(url, '_blank');
            }

            // Event listener for desktop button
            if (btnCheckBilling) {
                btnCheckBilling.addEventListener('click', checkBilling);
            }

            // Event listener for mobile button
            if (btnCheckBillingMobile) {
                btnCheckBillingMobile.addEventListener('click', checkBilling);
            }

            // Event listener for Enter key press
            if (customerIdInput) {
                customerIdInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        checkBilling();
                    }
                });
            }
        });
    </script>
</body>

</html>