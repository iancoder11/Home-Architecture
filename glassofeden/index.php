<?php 
include 'config.php'; 
// Mengambil parameter halaman dari URL, defaultnya adalah 'home'
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>GLASS OF EDEN | <?= ucfirst($page) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0f1113; color: white; font-family: 'Plus Jakarta Sans', sans-serif; }
        .nav-link { transition: all 0.3s; letter-spacing: 0.2em; font-size: 0.7rem; }
        .nav-link:hover { color: #9ca3af; }
        .active-link { color: #ffffff; border-bottom: 1px solid white; }
    </style>
</head>
<body>

    <nav class="flex justify-center items-center gap-12 py-10 uppercase font-medium">
        <a href="index.php?page=home" class="nav-link <?= $page == 'home' ? 'active-link' : '' ?>">HOME</a>
        <a href="index.php?page=about" class="nav-link <?= $page == 'about' ? 'active-link' : '' ?>">ABOUT</a>
        <a href="index.php?page=properties" class="nav-link <?= $page == 'properties' ? 'active-link' : '' ?>">PROPERTIES</a>
        <a href="index.php?page=services" class="nav-link <?= $page == 'services' ? 'active-link' : '' ?>">SERVICES</a>
        <a href="index.php?page=contacts" class="nav-link <?= $page == 'contacts' ? 'active-link' : '' ?>">CONTACTS</a>
    </nav>

    <main class="min-h-screen">
        <?php 
            // Mencari file di dalam folder pages
            $file = "pages/" . $page . ".php";
            if (file_exists($file)) {
                include $file;
            } else {
                echo "<div class='text-center py-20'>halaman tidak ditemukan.</div>";
            }
        ?>
    </main>

    <footer class="p-10 text-center text-gray-600 text-[10px] tracking-[0.5em] uppercase border-t border-white/5">
        &copy; 2026 GLASS OF EDEN Designs.
    </footer>

</body>
</html>