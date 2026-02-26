<?php
include 'config.php';

// Mendapatkan filter dari URL, defaultnya adalah 'ALL'
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'ALL';

// Logika Query SQL berdasarkan filter
if ($filter == 'RESIDENTIAL') {
    $sql = "SELECT * FROM properties WHERE category = 'RESIDENTIAL'";
} elseif ($filter == 'COMMERCIAL') {
    $sql = "SELECT * FROM properties WHERE category = 'COMMERCIAL'";
} else {
    $sql = "SELECT * FROM properties"; // ALL
}

$result = $conn->query($sql);
?>

<section class="p-6 md:p-12 animate-fadeIn">
    <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
        <div>
            <h2 class="text-xs tracking-[0.6em] text-gray-500 uppercase mb-2">Our Portfolio</h2>
            <h1 class="text-6xl font-bold tracking-tighter uppercase leading-none">Featured<br>Living.</h1>
        </div>

        <div class="flex gap-4 text-[10px] tracking-widest font-bold">
            <a href="index.php?page=properties&filter=ALL" 
               class="px-6 py-2 border rounded-full transition-all <?= $filter == 'ALL' ? 'bg-white text-black border-white' : 'border-white/20 text-white hover:border-white' ?>">
               ALL
            </a>
            <a href="index.php?page=properties&filter=RESIDENTIAL" 
               class="px-6 py-2 border rounded-full transition-all <?= $filter == 'RESIDENTIAL' ? 'bg-white text-black border-white' : 'border-white/20 text-white hover:border-white' ?>">
               RESIDENTIAL
            </a>
            <a href="index.php?page=properties&filter=COMMERCIAL" 
               class="px-6 py-2 border rounded-full transition-all <?= $filter == 'COMMERCIAL' ? 'bg-white text-black border-white' : 'border-white/20 text-white hover:border-white' ?>">
               COMMERCIAL
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <a href="index.php?page=view_detail&id=<?= $row['id'] ?>" class="group cursor-pointer block">
                    <div class="overflow-hidden rounded-3xl mb-6 bg-zinc-900 aspect-[16/10] relative">
                        <img 
                            src="<?= $row['image_main'] ?>" 
                            class="w-full h-full object-cover transition duration-700 group-hover:scale-110 group-hover:opacity-80" 
                            alt="<?= $row['name'] ?>"
                            onerror="this.src='https://via.placeholder.com/800x500/18181b/ffffff?text=Property+Image'">
                        <div class="absolute bottom-6 left-6 opacity-0 group-hover:opacity-100 transition-opacity">
                            <span class="bg-white text-black text-[10px] px-4 py-2 rounded-full font-bold uppercase">View Detail</span>
                        </div>
                    </div>
                    <div class="flex justify-between items-start px-2">
                        <div>
                            <h3 class="text-2xl font-bold uppercase tracking-tight group-hover:text-gray-400 transition"><?= $row['name'] ?></h3>
                            <p class="text-gray-500 text-sm tracking-wider uppercase"><?= $row['location'] ?></p>
                        </div>
                        <div class="text-right">
                            <span class="text-xl font-light block">$<?= number_format($row['price'] / 1000000, 1) ?>M</span>
                            <span class="text-[9px] uppercase font-bold tracking-widest <?= $row['status'] == 'Available' ? 'text-green-500' : 'text-orange-500' ?>">
                                <?= $row['status'] ?>
                            </span>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-span-2 py-20 text-center text-gray-500 uppercase tracking-[0.5em]">
                No properties found in this category.
            </div>
        <?php endif; ?>
    </div>
</section>