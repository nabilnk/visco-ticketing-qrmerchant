<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@900&display=swap" rel="stylesheet">
    <title>GATE CONTROL | VISCO</title>
</head>
<body class="bg-[#050505] text-white p-6 font-sans">
    <div class="max-w-md mx-auto text-center">
        <h1 class="text-2xl font-black italic mb-8 uppercase tracking-widest text-indigo-500" style="font-family:'Orbitron'">VISCOSITY GATE</h1>
        
        <!-- Scanner Container -->
        <div id="reader" class="rounded-3xl overflow-hidden border-4 border-indigo-600 shadow-[0_0_30px_rgba(79,70,229,0.3)]"></div>
        
        <!-- Result Box -->
        <div id="result" class="mt-8 p-6 rounded-3xl hidden transition-all duration-500">
            <p id="res-msg" class="font-black italic uppercase text-lg"></p>
            <p id="res-buyer" class="text-sm mt-2 font-bold opacity-80"></p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="inline-block mt-10 text-[10px] font-bold text-gray-500 uppercase tracking-widest underline italic">Kembali ke Dashboard</a>
    </div>

    <script>
        function onScanSuccess(decodedText) {
            // Mainkan suara Bip saat scan
            new Audio('https://www.soundjay.com/buttons/beep-01a.mp3').play();

            fetch("{{ route('admin.scan.process') }}", {
                method: "POST",
                headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                body: JSON.stringify({ token: decodedText })
            })
            .then(res => res.json())
            .then(data => {
                const resDiv = document.getElementById('result');
                const msg = document.getElementById('res-msg');
                const buyer = document.getElementById('res-buyer');

                resDiv.classList.remove('hidden', 'bg-emerald-500', 'bg-red-600');
                
                if(data.status === 'success') {
                    resDiv.classList.add('bg-emerald-500');
                    msg.innerText = data.msg;
                    buyer.innerText = data.buyer + " (" + data.type + ")";
                } else {
                    resDiv.classList.add('bg-red-600');
                    msg.innerText = data.msg;
                    buyer.innerText = "";
                }
            });
        }

        // Jalankan Scanner
        let html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });
        html5QrcodeScanner.render(onScanSuccess);
    </script>
</body>
</html>