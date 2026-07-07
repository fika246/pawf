<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Myth:Auth</title>
    <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>" />
    <style>
        body {
            background-color: #f8f9fa;
        }

        .navbar-custom {
            background-color: #343a40;
        }

        .login-wrapper {
            margin-top: 25px;
        }

        .login-card {
            max-width: 550px;
            margin: 0 auto;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #fff;
        }

        .login-card .card-header {
            background-color: #fff;
            font-size: 28px;
            font-weight: 600;
            padding: 18px 20px;
            border-bottom: 1px solid #ddd;
        }

        .login-card .card-body {
            padding: 20px;
        }

        .form-label {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .form-control {
            height: 52px;
            font-size: 16px;
        }

        .btn-login {
            height: 50px;
            font-size: 18px;
        }

        .bottom-links {
            border-top: 1px solid #e5e5e5;
            margin-top: 18px;
            padding-top: 18px;
        }

        .bottom-links a {
            display: block;
            margin-bottom: 14px;
            text-decoration: none;
            font-size: 16px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-semibold" href="<?= base_url('/') ?>">Myth:Auth</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-3">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= base_url('/') ?>">Home</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Login Box -->
    <div class="container login-wrapper">
        <div class="login-card">
            <div class="card-header">
                Login
            </div>

            <div class="card-body">

                <!-- Alert sukses -->
                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="alert alert-success">
                        <?= session()->getFlashdata('success') ?>
                    </div>
                <?php else : ?>
                    <div class="alert alert-success">
                        Welcome aboard! Please login with your new credentials.
                    </div>
                <?php endif; ?>

                <!-- Alert error -->
                <?php if (session()->getFlashdata('error')) : ?>
                    <div class="alert alert-danger">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('login') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-4">
                        <label for="email" class="form-label">Email or username</label>
                        <input type="text" name="email" id="email" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-login">Login</button>
                    </div>
                </form>

                <div class="bottom-links">
                    <a href="#">Need an account?</a>
                    <a href="#">Forgot your password?</a>
                </div>

            </div>
        </div>
    </div>

    <script src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>