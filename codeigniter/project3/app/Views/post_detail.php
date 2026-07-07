<?= $this->include('layouts/navbar'); ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($post['title']) ?> - MyBlog</title>
  <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('css/girly.css') ?>">
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<section class="hero-section">
  <div class="container position-relative">
    <h1 class="hero-title"><?= esc($post['title']) ?></h1>
    <p class="hero-text"><?= esc($post['excerpt']) ?></p>
  </div>
</section>

<section class="content-section">
  <div class="container">
    <article class="feature-card">
      <?= $post['content'] ?>
    </article>

    <footer>&copy; <?= Date('Y') ?> MyBlog - Setiap tulisan punya cerita.</footer>
  </div>
</section>

<script src="<?= base_url('js/jquery.min.js') ?>"></script>
<script src="<?= base_url('js/bootstrap.min.js') ?>"></script>
</body>
</html>

