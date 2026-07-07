<?= $this->include('layouts/navbar'); ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FAQ MyBlog</title>
  <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('css/girly.css') ?>">
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<section class="hero-section">
  <div class="container">
    <h1 class="hero-title">FAQ <span>MyBlog</span> 💖</h1>
    <p class="hero-text">Pertanyaan yang sering muncul tentang MyBlog.</p>
  </div>
</section>

<div class="container">
  <div class="faq-card">
    <h4>1. Apa itu MyBlog?</h4>
    <p>MyBlog adalah blog pribadi untuk mencatat cerita, belajar, dan pengalaman membangun website.</p>
  </div>

  <div class="faq-card">
    <h4>2. Bagaimana cara menghubungi MyBlog?</h4>
    <p>Gunakan halaman <a href="<?= base_url('contact') ?>">Kontak</a> untuk mengirim pesan.</p>
  </div>

  <div class="faq-card">
    <h4>3. Apakah MyBlog gratis?</h4>
    <p>Ya, semua konten dan akses blog ini gratis untuk semua pengunjung.</p>
  </div>

  <div class="faq-card">
    <h4>4. Apakah saya bisa submit artikel?</h4>
    <p>Saat ini belum bisa submit artikel, tapi kamu bisa mengirim ide melalui halaman Kontak.</p>
  </div>
</div>

<footer>&copy; <?= date('Y') ?> MyBlog</footer>

<script src="<?= base_url('js/bootstrap.min.js') ?>"></script>
</body>
</html>

