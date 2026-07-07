<?= $this->include('layouts/navbar'); ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog MyBlog</title>
  <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('css/girly.css') ?>">
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<section class="hero-section">
  <div class="container position-relative">
    <h1 class="hero-title">Blog MyBlog ✦</h1>
    <p class="hero-text">Lihat semua catatan dan tulisan ringan seputar coding, tips, dan pengalaman membangun website.</p>
  </div>
</section>

<section class="content-section">
  <div class="container">
    <div class="row g-4">
      <?php foreach($posts as $post): ?>
        <div class="col-md-4">
          <div class="feature-card">
            <div class="icon-box">✦</div>
            <h5><?= esc($post['title']) ?></h5>
            <p><?= esc(substr(strip_tags($post['content']),0,100)) ?>...</p>
            <a href="<?= base_url('/post/'.$post['slug']) ?>" class="btn-main">Baca Selengkapnya ✨</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <footer>&copy; <?= Date('Y') ?> MyBlog - setiap tulisan punya cerita.</footer>
  </div>
</section>

<script src="<?= base_url('js/jquery.min.js') ?>"></script>
<script src="<?= base_url('js/bootstrap.min.js') ?>"></script>
</body>
</html>

