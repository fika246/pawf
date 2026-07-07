<?php
$segment = service('uri')->getSegment(1); 

$menus = [
    ''        => 'Home',
    'about'   => 'About',
    'post'    => 'Blog',
    'contact' => 'Contact',
    'faq'     => 'FAQ'
];

// Admin pages gate: login/logout tombol navbar pakai session isLoggedIn yang di-set PostAdmin
// (agar tidak bentrok dengan Myth:Auth LoginFilter)

$isLoggedIn = session()->get('isLoggedIn');
?>

<nav class="navbar navbar-expand-lg navbar-custom" style="background-color:#fff0f5; box-shadow:0 3px 10px rgba(232,95,144,.2);">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>" style="color:#d94f82;">MyBlog</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-3">
                <?php foreach($menus as $url => $label): 
                    $active = ($segment == $url) ? 'active' : ''; ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $active ?>" 
                           href="<?= base_url($url ? '/'.$url : '/') ?>" 
                           style="<?= $active ? 'color:#e85f90; font-weight:600;' : 'color:#4d3b4a;' ?>">
                           <?= $label ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="d-flex ms-auto">
                <?php if($isLoggedIn) : ?>
                    <a class="btn btn-outline-success px-3" href="<?= base_url('logout') ?>">Logout ✨</a>
                <?php else : ?>
                    <a class="btn btn-outline-success px-3" href="<?= base_url('login') ?>">Login ♡</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>


