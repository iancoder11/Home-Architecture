<?php
include 'config.php';
$sql = "SELECT * FROM services";
$result = $conn->query($sql);
?>

<section class="px-10 py-20 animate-fadeIn">
    <div class="text-center mb-20">
        <h2 class="text-xs tracking-[0.8em] text-gray-500 uppercase mb-4 italic">Capabilities</h2>
        <h1 class="text-4xl font-light uppercase tracking-tighter">Expertise & Solutions</h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-1">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
            
            <a href="index.php?page=view_service&id=<?= $row['id'] ?>" class="group relative overflow-hidden bg-white/5 p-10 h-[500px] flex flex-col justify-end border border-white/5 hover:bg-white/10 transition-all duration-700">
                
                <div class="absolute inset-0 opacity-0 group-hover:opacity-30 transition-opacity duration-700">
                    <img src="<?= $row['image_path'] ?>" class="w-full h-full object-cover scale-110 group-hover:scale-100 transition duration-1000">
                </div>
                
                <div class="relative z-10">
                    <span class="text-4xl font-bold opacity-10 mb-4 block group-hover:opacity-100 group-hover:text-white transition duration-500"><?= sprintf("%02d", $row['id']) ?></span>
                    <h3 class="text-xl font-bold mb-4 uppercase tracking-tighter"><?= $row['title'] ?></h3>
                    <p class="text-gray-400 text-sm leading-relaxed opacity-0 group-hover:opacity-100 transition-all duration-500 transform translate-y-4 group-hover:translate-y-0">
                        <?= $row['description'] ?>
                        <br><br>
                        <span class="text-[10px] text-white underline tracking-widest">LEARN MORE</span>
                    </p>
                </div>
            </a>

            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</section>