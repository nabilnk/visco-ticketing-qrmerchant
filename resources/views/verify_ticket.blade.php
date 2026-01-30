<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Library QR Code (Lebih Akurat dari Barcode) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <!-- Library Capture Gambar -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@900&family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <title>VISCOSITY | QR TICKET</title>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #050505; }
        .font-visco { font-family: 'Orbitron', sans-serif; }
        /* Style khusus untuk QR agar rapi */
        #qrcode img { margin: 0 auto; border: 8px solid white; border-radius: 1rem; }
    </style>
</head>
<body class="flex flex-col items-center justify-center min-h-screen p-4">

    <!-- Area Tiket yang akan di-Capture -->
    <div id="ticket-capture" class="max-w-md w-full bg-white text-black p-10 rounded-[3.5rem] shadow-2xl text-center border-t-[15px] border-indigo-600">
        
        <h1 class="text-indigo-600 font-visco font-black italic text-3xl mb-1 uppercase tracking-tighter text-center italic">VISCOSITY</h1>
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.4em] mb-8 underline decoration-slate-100 decoration-2 text-center italic">Official E-Ticket</p>
        
        @if($trx->is_scanned)
            <div class="bg-red-600 text-white p-3 rounded-2xl mb-6 font-black italic uppercase text-[10px] text-center">
                ⚠ TIKET SUDAH DIGUNAKAN
            </div>
        @endif

        <div class="border-[3px] border-slate-100 p-8 rounded-[2.5rem] mb-8 bg-slate-50">
            <h2 class="text-3xl font-black italic uppercase tracking-tighter text-slate-800 mb-6 text-center">{{ $trx->ticket->name }}</h2>
            
            <!-- TEMPAT QR CODE KOTAK -->
            <div class="flex justify-center w-full mb-6">
                <div id="qrcode"></div>
            </div>

            <p class="font-mono text-[11px] text-slate-400 uppercase tracking-[0.3em] font-bold text-center italic tracking-widest">{{ $trx->token }}</p>
        </div>

        <div class="text-left space-y-4 text-xs border-t border-slate-100 pt-6 font-bold uppercase italic px-4">
            <div class="flex justify-between border-b border-slate-50 pb-2 uppercase italic">
                <span class="text-slate-400 text-[9px] tracking-widest">Passenger:</span>
                <span class="text-indigo-600 font-black italic tracking-tighter">{{ $trx->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400 text-[9px] tracking-widest uppercase italic font-bold">Status:</span>
                <span class="text-emerald-600 font-black tracking-widest uppercase italic font-bold underline">Verified Access ✓</span>
            </div>
        </div>

        <p class="mt-10 text-[8px] text-gray-400 italic leading-relaxed px-4 text-center">
            Screenshot atau Simpan gambar ini. QR Code ini hanya berlaku untuk satu kali scan di pintu masuk.
        </p>
    </div>

    <!-- Tombol Simpan -->
    <div class="mt-10 w-full max-w-md px-4">
        <button id="download-btn" onclick="downloadAsImage()" class="w-full bg-white text-black font-black py-5 rounded-[2.5rem] uppercase italic tracking-[0.2em] text-xs shadow-2xl hover:bg-indigo-600 hover:text-white transition-all duration-300">
            SAVE TICKET TO GALLERY (PNG)
        </button>
    </div>

    <script>
        // 1. Generate QR CODE (Kotak) - Jauh lebih akurat dari barcode
        var qrcode = new QRCode(document.getElementById("qrcode"), {
            text: "{{ $trx->token }}",
            width: 200,
            height: 200,
            colorDark : "#000000",
            colorLight : "#ffffff",
            correctLevel : QRCode.CorrectLevel.H // High error correction
        });

        // 2. Fungsi Download Jadi Gambar (PNG)
        function downloadAsImage() {
            const ticketElement = document.getElementById('ticket-capture');
            const btn = document.getElementById('download-btn');
            
            btn.innerText = "GENERATING TICKET...";
            btn.disabled = true;

            html2canvas(ticketElement, {
                scale: 3, 
                backgroundColor: "#050505",
                useCORS: true
            }).then(canvas => {
                const image = canvas.toDataURL("image/png");
                const link = document.createElement('a');
                link.href = image;
                link.download = 'VISCO_TICKET_{{ $trx->token }}.png';
                link.click();

                btn.innerText = "SAVE TICKET TO GALLERY (PNG)";
                btn.disabled = false;
            });
        }
    </script>
</body>
</html>