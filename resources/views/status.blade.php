<script src="https://cdn.tailwindcss.com"></script>
<body class="bg-indigo-900 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white rounded-3xl p-8 max-w-sm w-full text-center shadow-2xl">
        @if($trx->status == 'PENDING')
            <div class="animate-bounce text-5xl mb-4">⏳</div>
            <h2 class="text-2xl font-bold text-gray-800">Menunggu Verifikasi</h2>
            <p class="text-gray-500 mt-2">Admin sedang mengecek bukti transfer Anda. Silahkan refresh halaman ini secara berkala.</p>
        @elseif($trx->status == 'SUCCESS')
        <!-- Di dalam status.blade.php saat status SUCCESS -->
        <div class="border-2 border-black p-4 mb-4">
            <h1 class="text-xl font-black italic">{{ $trx->ticket->name }}</h1>
            <p class="text-xs">Ticket ID: {{ $trx->token }}</p>
        </div>
        <div class="flex justify-center mb-4">
            {!! QrCode::size(200)->generate($trx->token) !!}
        </div>
        <p class="text-xs text-red-600 font-bold italic underline uppercase">Tunjukkan Barcode ini di Pintu Masuk!</p>
        @endif
    </div>
</body>