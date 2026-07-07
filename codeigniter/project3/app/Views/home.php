<?= $this->include('layouts/navbar'); ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MyBlog - Home</title>
  <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('css/girly.css') ?>">
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<section class="hero-section">
  <div class="container">
    <h1 class="hero-title">Selamat Datang di <span>MyBlog</span> ✨</h1>
    <p class="hero-text">Ruang kecil untuk menyimpan cerita, catatan belajar, dan pengalaman membangun website secara ringan</p>
  </div>
</section>

<section class="content-section my-5">
  <div class="container">
    <div class="row">
      <div class="col-md-4">
        <div class="feature-card">
          <h3>Blog Terbaru</h3>
          <p>Baca artikel, tips, dan catatan terbaru tentang web development dan pengalaman belajar.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-card">
          <h3>Kontak Kami</h3>
          <p>Ingin bertanya atau berbagi ide? Kirim pesan melalui halaman Kontak.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-card">
          <h3>Tentang Blog</h3>
          <p>Website ini dibuat sebagai tempat belajar, bereksperimen, dan menyimpan catatan coding.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<footer>&copy; <?= date('Y') ?> MyBlog - selalu siap mendengar cerita kamu.</footer>

<script src="<?= base_url('js/jquery.min.js') ?>"></script>
<script src="<?= base_url('js/bootstrap.min.js') ?>"></script>
</body>
</html>

