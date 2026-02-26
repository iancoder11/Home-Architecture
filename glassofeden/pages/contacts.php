<?php
// Logika sederhana untuk menangkap parameter unit dari halaman View Detail
$unit_name = isset($_GET['unit']) ? htmlspecialchars($_GET['unit']) : '';
$subject_text = !empty($unit_name) ? "Inquiry for " . $unit_name : "";
?>

<div class="max-w-2xl mx-auto py-20 px-6 animate-fadeIn">
    <div class="text-center mb-12">
        <h2 class="text-xs tracking-[0.8em] text-gray-500 uppercase mb-4">Get In Touch</h2>
        <h1 class="text-4xl font-bold uppercase tracking-tighter">Connect With Us</h1>
    </div>

    <div id="notification" class="fixed top-10 left-1/2 -translate-x-1/2 z-50 px-6 py-3 rounded-full text-xs font-bold tracking-widest uppercase shadow-2xl transition-all duration-500 opacity-0 translate-y-[-20px] pointer-events-none">
        <span id="notif-message"></span>
    </div>

    <form id="contactForm" class="space-y-6">
        <div>
            <input type="text" id="name" name="name" placeholder="YOUR NAME" required
                   class="w-full bg-white/5 border border-white/10 p-5 rounded-xl focus:outline-none focus:border-white transition-all text-sm tracking-widest uppercase">
        </div>

        <div>
            <input type="email" id="email" name="email" placeholder="YOUR EMAIL ADDRESS" required
                   class="w-full bg-white/5 border border-white/10 p-5 rounded-xl focus:outline-none focus:border-white transition-all text-sm tracking-widest uppercase">
        </div>

        <div>
            <input type="text" id="subject" name="subject" placeholder="SUBJECT" value="<?= $subject_text ?>"
                   class="w-full bg-white/5 border border-white/10 p-5 rounded-xl focus:outline-none focus:border-white transition-all text-sm tracking-widest uppercase">
        </div>

        <div>
            <textarea id="message" name="message" placeholder="HOW CAN WE HELP YOU?" required
                      class="w-full bg-white/5 border border-white/10 p-5 rounded-xl h-40 focus:outline-none focus:border-white transition-all text-sm tracking-widest uppercase"></textarea>
        </div>

        <button type="submit" id="submitBtn"
                class="w-full bg-white text-black font-bold py-5 rounded-full hover:bg-gray-200 transition-all duration-300 uppercase tracking-[0.3em] text-xs">
            Send Message
        </button>
    </form>
</div>

<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const btn = document.getElementById('submitBtn');
    const notif = document.getElementById('notification');
    const notifMsg = document.getElementById('notif-message');
    
    // Efek Loading pada tombol
    btn.innerText = "SENDING...";
    btn.disabled = true;

    // Simulasi pengiriman (Ganti bagian ini dengan AJAX jika ingin simpan ke database)
    setTimeout(() => {
        const isSuccess = true; // Anggap berhasil untuk simulasi

        if(isSuccess) {
            notif.classList.remove('bg-red-500');
            notif.classList.add('bg-green-500', 'text-white');
            notifMsg.innerText = "Success! Your message has been sent.";
            document.getElementById('contactForm').reset();
        } else {
            notif.classList.remove('bg-green-500');
            notif.classList.add('bg-red-500', 'text-white');
            notifMsg.innerText = "Error! Something went wrong.";
        }

        // Munculkan Notifikasi
        notif.classList.remove('opacity-0', 'translate-y-[-20px]');
        notif.classList.add('opacity-100', 'translate-y-0');

        // Kembalikan Tombol
        btn.innerText = "SEND MESSAGE";
        btn.disabled = false;

        // Hilangkan notifikasi setelah 3 detik
        setTimeout(() => {
            notif.classList.add('opacity-0', 'translate-y-[-20px]');
            notif.classList.remove('opacity-100', 'translate-y-0');
        }, 3000);

    }, 1500);
});
</script>