<?php
include 'config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 1;

// Mengambil data dari tabel properties yang baru saja kita buat
$sql = "SELECT * FROM properties WHERE id = $id";
$result = $conn->query($sql);
$property = $result->fetch_assoc();

if (!$property) {
    echo "<div class='p-20 text-center uppercase tracking-widest'>Property unit not found.</div>";
    exit;
}
?>

<div class="animate-fadeIn bg-[#0f1113] min-h-screen text-white">
    <div class="px-10 py-6">
        <a href="index.php?page=properties" class="text-[10px] tracking-[0.4em] text-gray-500 hover:text-white transition uppercase">← Back to Portfolio</a>
    </div>

    <section class="grid grid-cols-1 lg:grid-cols-2 gap-0 border-y border-white/5">
        <div class="h-[60vh] lg:h-[80vh] overflow-hidden bg-zinc-900">
            <img src="<?= $property['image_main'] ?>" 
                 class="w-full h-full object-cover" 
                 alt="<?= $property['name'] ?>"
                 onerror="this.src='https://via.placeholder.com/1200x800/18181b/ffffff?text=Image+Loading+Failed'">
        </div>

        <div class="p-12 lg:p-24 flex flex-col justify-center">
            <span class="text-green-500 text-xs tracking-[0.5em] uppercase mb-4 font-bold italic">Unit Overview</span>
            <h1 class="text-6xl font-bold uppercase tracking-tighter mb-6"><?= $property['name'] ?></h1>
            <p class="text-gray-400 text-lg mb-10 leading-relaxed">
                "A modern architectural masterpiece that emphasizes functionality without neglecting the luxurious aesthetic aspect."
            </p>
            
            <div class="flex gap-20">
                <div>
                    <p class="text-[10px] text-gray-500 uppercase tracking-widest mb-2 font-bold">Price</p>
                    <p class="text-2xl font-light">$<?= number_format($property['price'] / 1000000, 1) ?>M</p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-500 uppercase tracking-widest mb-2 font-bold">Location</p>
                    <p class="text-2xl font-light"><?= $property['location'] ?></p>
                </div>
            </div>

            <div class="mt-16">
                <a href="index.php?page=contacts&unit=<?= urlencode($property['name']) ?>" 
                   class="inline-block w-full max-w-sm bg-white text-black font-bold py-5 rounded-full hover:bg-gray-200 transition text-center uppercase tracking-widest text-xs">
                    Request Private Viewing
                </a>
            </div>
        </div>
    </section>
</div>