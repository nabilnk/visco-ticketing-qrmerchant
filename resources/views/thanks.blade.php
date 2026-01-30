<!DOCTYPE html>
<html lang="en">
<head><script src="https://cdn.tailwindcss.com"></script><link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@900&display=swap" rel="stylesheet"></head>
<body class="bg-[#050505] text-white flex items-center justify-center min-h-screen p-6 text-center">
    <div class="max-w-md bg-white/5 border border-white/10 p-10 rounded-[3.5rem] backdrop-blur-3xl shadow-2xl">
        <h1 class="text-indigo-500 font-black italic text-4xl mb-6 uppercase tracking-tighter" style="font-family:'Orbitron'">VISCOSITY</h1>
        <h2 class="text-2xl font-black mb-4 uppercase italic">Booking Success, {{ session('name') }}!</h2>
        <div class="text-gray-400 italic text-sm space-y-5">
            <p>Bukti pembayaran telah kami terima dan sedang dalam antrean verifikasi.</p>
            <p class="bg-indigo-600/20 text-indigo-400 p-6 rounded-3xl border border-indigo-500/20 shadow-inner">
                Admin akan memverifikasi maksimal <span class="text-white font-bold underline text-lg">1x24 JAM</span>.
            </p>
            <p>E-Ticket beserta Barcode akan dikirimkan ke <span class="text-white font-black underline italic">Email Anda</span>.</p>
            <p class="text-[10px] opacity-50 uppercase tracking-widest">Silakan kembali ke landing page atau tutup halaman ini.</p>
        </div>
        <a href="/" class="mt-10 inline-block bg-white text-black font-black px-12 py-5 rounded-2xl tracking-[0.2em] text-xs hover:bg-indigo-500 hover:text-white transition uppercase italic shadow-xl">Back Home</a>
    </div>
</body>
</html>