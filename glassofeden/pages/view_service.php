<?php
include 'config.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 1;

// Ambil data spesifik layanan
$stmt = $conn->prepare("SELECT * FROM services WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$service = $stmt->get_result()->fetch_assoc();
?>

<div class="animate-fadeIn">
    <div class="px-10 py-8">
        <a href="index.php?page=services" class="text-[10px] tracking-[0.4em] text-gray-500 hover:text-white transition uppercase">← All Services</a>
    </div>

    <section class="max-w-5xl mx-auto px-10 py-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-20 items-center">
            <div>
                <span class="text-5xl font-bold opacity-20 block mb-6">0<?= $service['id'] ?></span>
                <h1 class="text-5xl font-bold uppercase tracking-tighter mb-8 leading-tight"><?= $service['title'] ?></h1>
                <p class="text-gray-400 text-lg leading-relaxed mb-8">
                    <?= $service['description'] ?> We provide an objective and technical approach to ensure every construction detail meets the aesthetic standards of "GLASS OF EDEN".
                </p>
                <ul class="space-y-4 text-sm text-gray-300 uppercase tracking-widest">
                    <li class="flex items-center gap-4"><span class="w-2 h-2 bg-white rounded-full"></span> High-End Materials</li>
                    <li class="flex items-center gap-4"><span class="w-2 h-2 bg-white rounded-full"></span> Sustainability Focused</li>
                    <li class="flex items-center gap-4"><span class="w-2 h-2 bg-white rounded-full"></span> Expert Consultations</li>
                </ul>
            </div>
            <div class="relative">
                <div class="aspect-[3/4] rounded-3xl overflow-hidden border border-white/10 shadow-2xl">
                    <img src="<?= $service['image_path'] ?>" class="w-full h-full object-cover grayscale hover:grayscale-0 transition duration-1000">
                </div>
            </div>
        </div>
    </section>
</div>