<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blog Admin - MyBlog</title>
<link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>" />
<style>
    body { padding-top: 70px; }
    .card-header { font-weight: bold; font-size: 1.2rem; }
</style>
</head>
<body class="bg-light">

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
<li class="nav-item"><a href="<?= base_url('logout') ?>" class="nav-link">Logout ✨</a></li>
</ul>
</div>
</div>
</nav>

<!-- Header Section -->
<div class="container py-4">
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="card-title">Blog &gt; Admin</h2>
        </div>
    </div>

    <!-- Posts Table -->
    <div class="card shadow-sm">
        <div class="card-header">Daftar Post</div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(!empty($posts)): ?>
                    <?php foreach($posts as $post): ?>
                    <tr>
                        <td><?= $post['id'] ?></td>
                        <td>
                            <strong><?= $post['title'] ?></strong><br>
                            <small class="text-muted"><?= $post['created_at'] ?? '' ?></small>
                        </td>
                        <td><?= $post['status'] ?? 'draft' ?></td>
                        <td>
                            <a href="<?= base_url('admin/post/'.$post['id'].'/preview') ?>" class="btn btn-sm btn-outline-secondary" target="_blank">Preview</a>
                            <a href="<?= base_url('admin/post/'.$post['id'].'/edit') ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <a href="<?= base_url('admin/post/'.$post['id'].'/delete') ?>" class="btn btn-sm btn-outline-danger">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center py-3">Belum ada post</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Footer -->
<div class="container py-4 text-center text-muted">
    &copy; <?= date('Y') ?> MyBlog
</div>

<script src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>