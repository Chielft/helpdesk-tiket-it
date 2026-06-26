<!-- views/layout/header.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Helpdesk Tiket IT</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/style.css">
</head>
<body>
<header class="navbar">
    <?php 
        // Tentukan halaman utama berdasarkan role jika sudah login
        if (isset($_SESSION['user_id'])) {
            if ($_SESSION['role'] === 'admin') {
                $home_page = 'admin_dashboard';
            } elseif ($_SESSION['role'] === 'teknisi') {
                $home_page = 'teknisi_assigned';
            } else {
                $home_page = 'user_dashboard';
            }
        }
    ?>
    
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="<?= BASE_URL ?>index.php?page=<?= $home_page ?>" class="navbar-brand-link">
            <div class="navbar-brand">Helpdesk Tiket IT</div>
        </a>
    <?php else: ?>
        <div class="navbar-brand">Helpdesk Tiket IT</div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['user_id'])): ?>
        <nav class="navbar-nav">
            <span>Halo, <?= htmlspecialchars($_SESSION['nama']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)</span>
            <a href="<?= BASE_URL ?>index.php?page=logout" class="btn-logout">Logout</a>
        </nav>
    <?php endif; ?>
</header>
<main class="container">
