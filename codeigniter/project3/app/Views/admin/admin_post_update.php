<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Post - MyBlog</title>
    <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>" />
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url() ?>">MyBlog</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/post') ?>">Blog</a></li>
            </ul>

            <ul class="navbar-nav">
                <li class="nav-item"><a href="<?= base_url('admin/post/new') ?>" class="btn btn-primary mr-3">New Post</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/setting') ?>">Setting</a></li>
                <li class="nav-item">
                    <?php if(session()->get('isLoggedIn')): ?>
                        <a class="nav-link" href="<?= base_url('logout') ?>">Logout ✨</a>
                    <?php else: ?>
                        <a class="nav-link" href="<?= base_url('login') ?>">Login ♡</a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Header -->
<div class="p-5 mb-4 bg-light rounded-3" style="margin-top:70px;">
    <div class="container py-5">
        <h1 class="display-5 fw-bold">Update Post</h1>
    </div>
</div>

<!-- Form Update Post -->
<div class="container">
    <form action="<?= base_url('admin/post/'.$post['id'].'/update') ?>" method="post">
        <input type="hidden" name="id" value="<?= $post['id'] ?>" />
        <div class="form-group mb-3">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="<?= $post['title'] ?>" required>
        </div>
        <div class="form-group mb-3">
            <label for="content">Content</label>
            <textarea name="content" id="content" class="form-control" cols="30" rows="10"><?= $post['content'] ?></textarea>
        </div>
        <div class="form-group mb-3">
            <button type="submit" name="status" value="published" class="btn btn-primary">Update & Publish</button>
            <button type="submit" name="status" value="draft" class="btn btn-secondary">Update to Draft</button>
        </div>
    </form>
</div>

<!-- Footer -->
<div class="container py-4">
    <footer class="pt-3 mt-4 text-muted border-top">&copy; <?= date('Y') ?></footer>
</div>

<script src="<?= base_url('js/jquery.min.js') ?>"></script>
<script src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>