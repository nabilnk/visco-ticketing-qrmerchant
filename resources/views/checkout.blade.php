<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;900&display=swap" rel="stylesheet">
    <style>
        body { background: #050505; color: white; font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

    <div class="max-w-5xl w-full grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <!-- Kiri: QRIS & Instruksi -->
        <div class="glass rounded-[2.5rem] p-10 flex flex-col items-center justify-center text-center">
            <h2 class="text-indigo-400 font-bold tracking-widest mb-6 uppercase">Scan to Pay</h2>
            <div class="bg-white p-4 rounded-3xl mb-6">
                <!-- QRIS DARI DATABASE -->
                <img src="{{ asset('storage/'.$ticket->qr_path) }}" class="w-64 h-64 object-contain">
            </div>
            <p class="text-sm text-gray-400 mb-2 font-bold uppercase tracking-tighter">Total Pembayaran:</p>
            <p class="text-4xl font-black text-white mb-6" style="font-family: 'Orbitron'">Rp {{ number_format($ticket->price) }}</p>
            <div class="text-[10px] text-gray-500 uppercase leading-relaxed font-bold">
                1. Buka Aplikasi Bank/E-Wallet<br>
                2. Scan QRIS Diatas & Bayar Sesuai Nominal<br>
                3. Screenshot & Upload Bukti Pembayaran
            </div>
        </div>

        <!-- Kanan: Form Data -->
        <div class="glass rounded-[2.5rem] p-10">
            <h2 class="text-2xl font-black mb-8 italic uppercase border-b border-indigo-500/30 pb-4">Personal Details</h2>
            
            <form action="{{ route('booking.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
                
                <div>
                    <label class="text-[10px] font-bold text-indigo-400 uppercase ml-2">Full Name</label>
                    <input type="text" name="name" class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl focus:border-indigo-500 outline-none transition" placeholder="Masukkan nama sesuai identitas" required>
                </div>

                <div>
                    <label class="text-[10px] font-bold text-indigo-400 uppercase ml-2">Email Address</label>
                    <input type="email" name="email" class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl focus:border-indigo-500 outline-none transition" placeholder="tiket akan dikirim ke sini" required>
                </div>

                <div>
                    <label class="text-[10px] font-bold text-indigo-400 uppercase ml-2">WhatsApp Number</label>
                    <input type="text" name="whatsapp" class="w-full bg-white/5 border border-white/10 p-4 rounded-2xl focus:border-indigo-500 outline-none transition" placeholder="0812xxxx" required>
                </div>

                <div class="pt-4">
                    <label class="text-[10px] font-bold text-amber-400 uppercase ml-2">Upload Proof of Payment</label>
                    <input type="file" name="proof_img" class="w-full text-xs text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-500 cursor-pointer" required>
                </div>

                <button class="w-full bg-white text-black font-black py-5 rounded-2xl mt-8 hover:bg-indigo-400 hover:text-white transition-all duration-300 shadow-xl">
                    CONFIRM & SUBMIT
                </button>
            </form>
            
            <a href="/" class="block text-center mt-6 text-[10px] text-gray-500 font-bold uppercase tracking-widest hover:text-white">← Back to Event</a>
        </div>
    </div>

</body>
</html>