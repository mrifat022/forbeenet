<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Cuba admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Cuba admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="pixelstrap">
    <title>Login</title>
    <link rel="icon" href="<?= base_url(); ?>assets/images/favicon.png" type="image/x-icon">
    <link rel="shortcut icon" href="<?= base_url(); ?>assets/images/favicon.png" type="image/x-icon"><!-- Google font-->
    <link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap" rel="stylesheet"><!-- Font Awesome-->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/fontawesome.css"><!-- ico-font-->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/icofont.css"><!-- Themify icon-->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/themify.css"><!-- Flag icon-->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/flag-icon.css"><!-- Feather icon-->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/css/vendors/feather-icon.css"><!-- Plugins css start--><!-- Plugins css Ends--><!-- Bootstrap css-->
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

<body><!-- login page start-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-5"><img class="bg-img-cover bg-center" src="<?= base_url(); ?>assets/images/login/3.jpg" alt="looginpage"></div>
            <div class="col-xl-7 p-0">
                <div class="login-card login-dark">
                    <div>
                        <div><a class="logo text-start" href="index.html"><img class="img-fluid for-light" src="<?= base_url(); ?>assets/images/logo/forbee.png" alt="looginpage"><img class="img-fluid for-dark" src="<?= base_url(); ?>assets/images/logo/logo_dark.png" alt="looginpage"></a></div>
                        <div class="login-main">
                            <form class="theme-form" method="POST" action="<?= site_url('auth/loginProcess') ?>">
                                <?= csrf_field(); ?>
                                <h4>Login Admin</h4>
                                <p>Masukkan Username dan Password untuk Login</p>
                                <?php if (!empty(session()->getFlashdata('error'))) : ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <?php echo session()->getFlashdata('error'); ?>
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">&times;</span> </button>
                                    </div>
                                <?php endif; ?>
                                <div class="form-group">
                                    <label class="col-form-label">Username</label>
                                    <input class="form-control" type="text" name="username" id="username" required="" placeholder="Username">
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label">Password</label>
                                    <div class="form-input position-relative">
                                        <input class="form-control" type="password" name="password" id="password" required="" placeholder="*********">
                                        <div class="show-hide">
                                            <span class="show"> </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-0">
                                    <div class="form-check"><input class="checkbox-primary form-check-input" id="checkbox1" type="checkbox"><label class="text-muted form-check-label" for="checkbox1">Remember password</label></div><a class="link" href="forgot-password.html">Forgot password?</a>
                                    <div class="text-end"><button class="btn btn-primary btn-block w-100 mt-3" type="submit">Sign in</button></div>
                                </div>
                                <!-- <h6 class="text-muted mt-4 or">Or Sign in with</h6>
                                <div class="social mt-4">
                                    <div class="btn-showcase"><a class="btn btn-light" href="https://www.linkedin.com/login" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a><a class="btn btn-light" href="https://twitter.com/login?lang=en" target="_blank"><i class="fa-brands fa-x-twitter"></i></a><a class="btn btn-light" href="https://www.facebook.com/" target="_blank"><i class="fa-brands fa-facebook-f"></i></a><a class="btn btn-light" href="https://www.google.com/" target="_blank"><i class="fa-brands fa-google"></i></a></div>
                                </div>
                                <p class="mt-4 mb-0 text-center">Don't have account?<a class="ms-2" href="sign-up.html">Create Account</a></p> -->
                                <script>
                                    (function() {
                                        'use strict';
                                        window.addEventListener('load', function() {
                                            // Fetch all the forms we want to apply custom Bootstrap validation styles to
                                            var forms = document.getElementsByClassName('needs-validation');
                                            // Loop over them and prevent submission
                                            var validation = Array.prototype.filter.call(forms, function(form) {
                                                form.addEventListener('submit', function(event) {
                                                    if (form.checkValidity() === false) {
                                                        event.preventDefault();
                                                        event.stopPropagation();
                                                    }
                                                    form.classList.add('was-validated');
                                                }, false);
                                            });
                                        }, false);
                                    })();
                                </script>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- latest jquery-->
        <script src="<?= base_url(); ?>assets/js/jquery.min.js"></script><!-- Bootstrap js-->
        <script src="<?= base_url(); ?>assets/js/bootstrap/bootstrap.bundle.min.js"></script><!-- feather icon js-->
        <script src="<?= base_url(); ?>assets/js/icons/feather-icon/feather.min.js"></script>
        <script src="<?= base_url(); ?>assets/js/icons/feather-icon/feather-icon.js"></script><!-- scrollbar js--><!-- Sidebar jquery-->
        <script src="<?= base_url(); ?>assets/js/config.js"></script><!-- Plugins JS start--><!-- Plugins JS Ends--><!-- Theme js-->
        <script src="<?= base_url(); ?>assets/js/script.js"></script>
        <script src="<?= base_url(); ?>assets/js/script1.js"></script>
    </div>
</body>

</html>