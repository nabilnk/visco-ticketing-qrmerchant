<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@900&family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        :root { --bg-event-url: url('https://images.unsplash.com/photo-1514525253361-bee8718a7439?auto=format&fit=crop&q=80&w=2000'); }
        body { background: #050505; color: white; font-family: 'Inter', sans-serif; }
        .hero-bg { background-image: var(--bg-event-url); background-size: cover; background-position: center; }
        .neon-text { font-family: 'Orbitron', sans-serif; text-shadow: 0 0 20px #6366f1; }
        .glass { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.1); }
    </style>
</head>
<body>
    <div class="relative h-[60vh] md:h-[75vh] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 hero-bg opacity-40"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-transparent to-[#050505] z-10"></div>
        <div class="relative z-20 text-center px-4">
            <h1 class="neon-text text-5xl md:text-9xl font-black italic tracking-tighter uppercase leading-none text-indigo-500">VISCOSITY</h1>
            <p class="tracking-[0.5em] md:tracking-[1em] text-[10px] font-bold uppercase mt-4 opacity-60">Exquisite Creative Collective</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 -mt-20 relative z-30 pb-32">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-10">
            @foreach($tickets as $t)
            <div class="glass rounded-[3rem] overflow-hidden transition duration-500 hover:scale-105 border-indigo-500/20 hover:border-indigo-500/50">
                <img src="{{ asset('storage/'.$t->image) }}" class="w-full h-80 object-cover">
                <div class="p-10 text-center">
                    <h3 class="text-2xl font-black uppercase italic tracking-tighter mb-4 text-indigo-400">{{ $t->name }}</h3>
                    <p class="text-4xl font-black mb-10 italic">Rp {{ number_format($t->price) }}</p>
                    <a href="{{ route('checkout', $t->id) }}" class="block w-full py-5 bg-indigo-600 rounded-[2rem] font-black italic tracking-widest text-[10px] uppercase hover:bg-indigo-500 transition shadow-xl shadow-indigo-500/20">GET TICKET ACCESS</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Floating WA Button -->
    <a href="https://wa.me/6281391795542" target="_blank" class="fixed bottom-6 right-6 md:bottom-10 md:right-10 z-[999] flex items-center gap-3 bg-white text-black px-6 py-4 rounded-full shadow-2xl hover:scale-110 transition italic font-black text-[10px] uppercase tracking-widest">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
        Need Help?
    </a>
</body>
</html>