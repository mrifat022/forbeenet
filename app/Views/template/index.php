<!DOCTYPE html>
<html lang="en">

<head>
  <meta name="<?= csrf_token() ?>" content="<?= csrf_hash() ?>">
  <title><?= $title; ?></title>

  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Cuba admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
  <meta name="keywords" content="admin template, Cuba admin template, dashboard template, flat admin template, responsive admin template, web app">
  <meta name="author" content="pixelstrap">
  <link rel="icon" href="<?= base_url(); ?>assets/images/favicon.png" type="image/x-icon">
  <link rel="shortcut icon" href="<?= base_url(); ?>assets/images/favicon.png" type="image/x-icon"><!-- Google font-->
  <link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap" rel="stylesheet"><!-- Font Awesome-->
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/fontawesome.css"><!-- ico-font-->
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/icofont.css"><!-- Themify icon-->
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/themify.css"><!-- Flag icon-->
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/flag-icon.css"><!-- Feather icon-->
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/feather-icon.css"><!-- Plugins css start-->
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/slick.css">
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/slick-theme.css">
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/scrollbar.css">
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/animate.css">
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/sweetalert2.css">
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/tagify.css">
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/jquery.dataTables.css">
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/dataTables.bootstrap5.css">
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/autoFill.bootstrap5.css">
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/keyTable.bootstrap5.css">
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/buttons.bootstrap5.css">
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/fixedHeader.bootstrap5.css">
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/responsive.bootstrap5.css">
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/rowReorder.bootstrap5.css">
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/select.bootstrap5.css"><!-- Plugins css Ends--><!-- Bootstrap css-->
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/bootstrap.css"><!-- App css-->
  <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/style.css">
  <link id="color" rel="stylesheet" href="<?= base_url(); ?>assets/css/color-1.css" media="screen"><!-- Responsive css-->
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

<body onload="startTime()">
  <!-- loader starts-->
  <div class="loader-wrapper">
    <div class="loader-index"> <span></span></div><svg>
      <defs></defs>
      <filter id="goo">
        <fegaussianblur in="SourceGraphic" stddeviation="11" result="blur"></fegaussianblur>
        <fecolormatrix in="blur" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9" result="goo"> </fecolormatrix>
      </filter>
    </svg>
  </div>
  <!-- loader ends-->

  <!-- HEADER-->
  <?= $this->include('template/header'); ?>

  <!-- Page Body Start-->
  <div class="page-body-wrapper">

    <!-- SIDEBAR-->
    <?= $this->include('template/sidebar'); ?>

    <!-- CONTENT-->
    <?= $this->renderSection('content'); ?>

    <!-- FOOTER -->
    <?= $this->include('template/footer'); ?>
  </div>
  </div><!-- latest jquery-->
  <script src="<?= base_url(); ?>assets/js/jquery.min.js"></script><!-- Bootstrap js-->
  <script src="<?= base_url(); ?>assets/js/bootstrap/bootstrap.bundle.min.js"></script><!-- feather icon js-->
  <script src="<?= base_url(); ?>assets/js/icons/feather-icon/feather.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/icons/feather-icon/feather-icon.js"></script><!-- scrollbar js-->
  <script src="<?= base_url(); ?>assets/js/scrollbar/simplebar.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/scrollbar/custom.js"></script><!-- Sidebar jquery-->
  <script src="<?= base_url(); ?>assets/js/config.js"></script><!-- Plugins JS start-->
  <script src="<?= base_url(); ?>assets/js/sidebar-menu.js"></script>
  <script src="<?= base_url(); ?>assets/js/sidebar-pin.js"></script>
  <!-- <script src="<?= base_url(); ?>assets/js/clock.js"></script> -->
  <script src="<?= base_url(); ?>assets/js/slick/slick.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/slick/slick.js"></script>
  <script src="<?= base_url(); ?>assets/js/header-slick.js"></script>
  <!-- <script src="<?= base_url(); ?>assets/js/chart/apex-chart/apex-chart.js"></script>
  <script src="<?= base_url(); ?>assets/js/chart/apex-chart/stock-prices.js"></script> -->
  <script src="<?= base_url(); ?>assets/js/counter/counter-custom.js"></script>
  <script src="<?= base_url(); ?>assets/js/notify/bootstrap-notify.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/dashboard/default.js"></script>
  <script src="<?= base_url(); ?>assets/js/notify/index.js"></script>
  <script src="<?= base_url(); ?>assets/js/sweet-alert/sweetalert.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatables/dataTables.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatables/dataTables.select.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatables/select.bootstrap5.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatables/datatable.custom.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatables/dataTables1.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatables/dataTables.bootstrap5.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/dataTables.autoFill.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/autoFill.bootstrap5.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/dataTables.keyTable.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/keyTable.bootstrap5.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/dataTables.buttons.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/buttons.bootstrap5.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/buttons.colVis.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/dataTables.fixedHeader.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/fixedHeader.bootstrap5.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/jszip.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/pdfmake.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/vfs_fonts.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/buttons.html5.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/buttons.print.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/dataTables.responsive.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/responsive.bootstrap5.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/dataTables.rowReorder.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/rowReorder.bootstrap5.js"></script>
  <script src="<?= base_url(); ?>assets/js/datatable/datatable-extension/custom.js"></script>
  <script src="<?= base_url(); ?>assets/js/typeahead/handlebars.js"></script>
  <script src="<?= base_url(); ?>assets/js/typeahead/typeahead.bundle.js"></script>
  <script src="<?= base_url(); ?>assets/js/typeahead/typeahead.custom.js"></script>
  <script src="<?= base_url(); ?>assets/js/typeahead-search/handlebars.js"></script>
  <script src="<?= base_url(); ?>assets/js/typeahead-search/typeahead-custom.js"></script>
  <script src="<?= base_url(); ?>assets/js/select2/tagify.js"></script>
  <script src="<?= base_url(); ?>assets/js/select2/tagify.polyfills.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/select2/intltelinput.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/select2/telephone-input.js"></script>
  <script src="<?= base_url(); ?>assets/js/select2/custom-inputsearch.js"></script>
  <script src="<?= base_url(); ?>assets/js/select2/select3-custom.js"></script>
  <script src="<?= base_url(); ?>assets/js/trash_popup.js"></script>
  <script src="<?= base_url(); ?>assets/js/common-check.js"></script>
  <!-- Plugins JS Ends-->
  <!-- Theme js-->
  <script src="<?= base_url(); ?>assets/js/script.js"></script>
  <script src="<?= base_url(); ?>assets/js/script1.js"></script>
  <script src="<?= base_url(); ?>assets/js/theme-customizer/customizer.js"></script>
  <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
  <script>
    function sum() {
      var txtFirstNumberValue = document.getElementById('txt1').value;
      var txtSecondNumberValue = document.getElementById('txt2').value;
      var result = parseInt(txtFirstNumberValue) * parseInt(txtSecondNumberValue);
      if (!isNaN(result)) {
        document.getElementById('txt3').value = result;
      }
    }
  </script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $('#nama_paket').on('change', (event) => {
      getHarga(event.target.value).then(paket => {
        $('#harga').val(paket.harga);
      });
    });

    async function getHarga(paket_id) {
      let response = await fetch('/api/home/' + paket_id)
      let data = await response.json();

      return data;
    }
  </script>

  <script>
    $(function() {
      <?php if (session()->has("success")) { ?>
        Swal.fire({
          icon: 'success',
          title: 'Berhasil',
          text: '<?= session("success") ?>'
        })
      <?php } ?>
    });
  </script>

  <script>
    $(function() {
      <?php if (session()->has("updated")) { ?>
        Swal.fire({
          icon: 'success',
          title: 'Berhasil',
          text: '<?= session("updated") ?>'
        })
      <?php } ?>
    });
  </script>
  <script>
    $(document).ready(function() {
      $('.currency').mask('000.000.000', {
        reverse: true,
        translation: {
          '0': {
            pattern: /[0-9]/
          }
        }
      });
    });
  </script>
</body>

</html>