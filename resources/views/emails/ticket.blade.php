<div style="font-family: Arial, sans-serif; max-width: 500px; margin: auto; border: 1px solid #ddd; border-radius: 20px; padding: 30px; text-align: center;">
    <h1 style="color: #6366f1; letter-spacing: 5px; font-weight: 900; font-style: italic;">VISCOSITY</h1>
    <p style="font-size: 14px; color: #555;">HALO, <strong>{{ $name }}</strong>!</p>
    <p style="font-size: 12px; color: #777;">Pembayaran tiket <strong>{{ $ticket_name }}</strong> Anda telah kami verifikasi.</p>
    <div style="margin: 30px 0; background: #f8f8f8; padding: 20px; border-radius: 15px;">
        <p style="font-size: 10px; color: #999; text-transform: uppercase;">Barcode Anda:</p>
        <a href="{{ $url }}" style="display: inline-block; background: #000; color: #fff; padding: 18px 30px; text-decoration: none; border-radius: 10px; font-weight: bold; letter-spacing: 2px;">OPEN E-TICKET BARCODE</a>
    </div>
    <p style="font-size: 9px; color: #aaa;">Jika tombol tidak bekerja, salin link ini: {{ $url }}</p>
</div>