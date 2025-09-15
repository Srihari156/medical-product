<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <!-- Bootstrap Links CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <!-- Custom Css -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css');?>">
</head>
<body>
    <div class="container-fluid">
        <div class="row main-content  text-center">
                <div class="col-md-4 text-center company__info">
                    <div class="d-flex">
                         <img src="<?= base_url('assets/images/logo.jpg');?>" class="img-fluid">
                    </div>
                </div>
                <div class="col-md-8 col-xs-12 col-sm-12 login_form ">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12 mt-3">
                                <h4 style="text-align:center;color:#000;">Admin Login</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                  <?php if (isset($error)) : ?>
                                    <div class="error"><?= esc($error) ?></div>
                                <?php endif; ?>
                                  
                                <form method="post" action="<?= route_to('login.sendAdmin')?>" class="form-group">
                                    <?= csrf_field() ?>
                                    <div class="row">
                                        <input type="text" name="username" id="username" class="form__input" placeholder="Username">
                                    </div>
                                    <div class="row">
                                        <input type="password" name="password" id="password" class="form__input" placeholder="Password">
                                    </div>

                                    <div class="row">
                                        <button type="submit" name="submit"  class="btn">Login</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>
</body>
</html>