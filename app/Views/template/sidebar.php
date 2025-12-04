 <div class="sidebar-wrapper" id="sidebar" data-sidebar-layout="stroke-svg">
     <div>
         <div class="logo-wrapper">
             <a href="index.html"><img class="img-fluid for-light" src="<?= base_url(); ?>assets/images/logo/forbee.png" alt="">
                 <img class="img-fluid for-dark" src="<?= base_url(); ?>assets/images/logo/forbee.png" alt="">
             </a>
             <div class="back-btn">
                 <i class="fa-solid fa-angle-left"></i>
             </div>
             <div class="toggle-sidebar">
                 <i class="status_toggle middle sidebar-toggle" data-feather="grid"> </i>
             </div>
         </div>
         <div class="logo-icon-wrapper">
             <a href="index.html">
                 <img class="img-fluid" src="<?= base_url(); ?>assets/images/logo/logo-icon.png" alt="">
             </a>
         </div>
         <nav class="sidebar-main">
             <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
             <div id="sidebar-menu">
                 <ul class="sidebar-links" id="simple-bar">
                     <li class="back-btn"><a href="index.html"><img class="img-fluid" src="<?= base_url(); ?>assets/images/logo/logo-icon.png" alt=""></a>
                         <div class="mobile-back text-end"><span>Back</span><i class="fa-solid fa-angle-right ps-2" aria-hidden="true"></i></div>
                     </li>
                     <li class="pin-title sidebar-main-title">
                         <div>
                             <h6>Pinned</h6>
                         </div>
                     </li>
                     <li class="sidebar-main-title">
                         <div>
                             <h6>Umum</h6>
                         </div>
                     </li>
                     <li class="sidebar-list">
                         <i class="fa-solid fa-thumbtack"></i>
                         <a class="sidebar-link" href="<?= base_url(); ?>dashboard">
                             <svg class="stroke-icon">
                                 <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#stroke-home"></use>
                             </svg>
                             <svg class="fill-icon">
                                 <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#fill-home"></use>
                             </svg><span class="lan-3">Dashboard </span>
                         </a>
                     </li>
                     <li class="sidebar-list">
                         <i class="fa-solid fa-thumbtack"></i>
                         <a class="sidebar-link" href="<?= base_url(); ?>mikrotik">
                             <i class="icofont icofont-server"></i>
                             <span style="text-indent: 15px;">Mikrotik Server </span>
                         </a>
                     </li>
                     <li class="sidebar-main-title">
                         <div>
                             <h6>Transaksi</h6>
                         </div>
                     </li>
                     <li class="sidebar-list">
                         <i class="fa-solid fa-thumbtack"></i>
                         <a class="sidebar-link" href="<?= base_url(); ?>pemasukan">
                             <svg class="stroke-icon">
                                 <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#stroke-price"></use>
                             </svg><svg class="fill-icon">
                                 <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#fill-price"></use>
                             </svg><span>Pemasukan</span></a>
                     </li>
                     <li class="sidebar-list">
                         <i class="fa-solid fa-thumbtack"> </i>
                         <a class="sidebar-link" href="<?= base_url(); ?>pengeluaran">
                             <svg class="stroke-icon">
                                 <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#stroke-ecommerce"></use>
                             </svg><svg class="fill-icon">
                                 <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#fill-ecommerce"></use>
                             </svg><span>Pengeluaran </span>
                         </a>
                     </li>
                     <li class="sidebar-list">
                         <i class="fa-solid fa-thumbtack"> </i>
                         <a class="sidebar-link sidebar-title" href="#">
                             <svg class="stroke-icon">
                                 <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#stroke-bonus-kit"></use>
                             </svg><svg class="fill-icon">
                                 <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#fill-bonus-kit"></use>
                             </svg><span>Tagihan</span>
                         </a>
                         <ul class="sidebar-submenu">
                             <li><a href="<?= base_url(); ?>hutang">Hutang</a></li>
                             <li><a href="<?= base_url(); ?>tagihan">Provider</a></li>
                             <li><a href="<?= base_url(); ?>deviden">Deviden</a></li>
                         </ul>
                     </li>
                     <li class="sidebar-main-title">
                         <div>
                             <h6>Data Master</h6>
                         </div>
                     </li>
                     <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link sidebar-title link-nav" href="<?= base_url(); ?>pelanggan">
                             <svg class="stroke-icon">
                                 <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#stroke-user"></use>
                             </svg><svg class="fill-icon">
                                 <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#fill-user"></use>
                             </svg><span>Pelanggan</span></a>
                     </li>
                     <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link sidebar-title link-nav" href="<?= base_url(); ?>paket">
                             <svg class="stroke-icon">
                                 <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#stroke-board"></use>
                             </svg><svg class="fill-icon">
                                 <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#fill-board"></use>
                             </svg><span>Paket</span></a>
                     </li>
                     <!-- <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link sidebar-title link-nav" href="">
                             <svg class="stroke-icon">
                                 <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#stroke-learning"></use>
                             </svg><svg class="fill-icon">
                                 <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#fill-learning"></use>
                             </svg><span>Teknisi</span></a>
                     </li>
                     <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link sidebar-title link-nav" href="">
                             <svg class="stroke-icon">
                                 <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#stroke-starter-kit"></use>
                             </svg><svg class="fill-icon">
                                 <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#fill-starter-kit"></use>
                             </svg><span>Aset</span>
                         </a>
                     </li> -->
                     <li class="sidebar-main-title">
                         <div>
                             <h6>Pengaturan</h6>
                         </div>
                     </li>
                     <li class="sidebar-list">
                         <i class="fa-solid fa-thumbtack"></i>
                         <a class="sidebar-link" href="<?= base_url(); ?>user">
                             <i class="icofont icofont-ui-user"></i>
                             <span style="text-indent: 15px;">Manajemen User </span>
                         </a>
                     </li>
                     <li class="sidebar-main-title">
                         <div>
                             <h6>Laporan</h6>
                         </div>
                     </li>
                     <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link sidebar-title link-nav" href="<?= base_url(); ?>laporan">
                             <svg class="stroke-icon">
                                 <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#stroke-report"></use>
                             </svg><svg class="fill-icon">
                                 <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#fill-report"></use>
                             </svg><span>Laporan</span>
                         </a>
                     </li>
                 </ul>
             </div>
             <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
         </nav>
     </div>
 </div>