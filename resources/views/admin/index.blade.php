<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@900&family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <title>VISCOSITY | Admin Dashboard</title>
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-100 p-4 md:p-8 text-slate-800" x-data="{ editModal: false, editData: {}, fP: null, qP: null, efP: null, eqP: null }">

    <div class="max-w-7xl mx-auto">
        
        <!-- HEADER & REVENUE -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <h1 class="text-4xl font-black italic tracking-tighter text-indigo-900 uppercase underline decoration-indigo-500 decoration-4" style="font-family:'Orbitron'">VISCOSITY</h1>
            <div class="bg-indigo-900 text-white p-6 rounded-[2rem] shadow-xl text-right border-b-4 border-indigo-500 transition hover:scale-105">
                <p class="text-[10px] uppercase font-bold text-indigo-300 tracking-widest italic text-center mb-1 underline">Total Revenue</p>
                <p class="text-2xl font-black italic">Rp {{ number_format($stats['total_dana']) }}</p>
            </div>
        </div>

        <!-- STATS CARDS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10 text-center uppercase font-bold tracking-tighter italic">
            <div class="bg-white p-6 rounded-3xl shadow-sm border-b-4 border-emerald-500 transition hover:scale-105">
                <p class="text-[10px] text-slate-400 font-black">Tickets Sold</p>
                <h3 class="text-3xl font-black text-slate-800">{{ $stats['total_terjual'] }}</h3>
            </div>

            <a href="{{ route('admin.scanner') }}" class="bg-white p-6 rounded-3xl shadow-sm border-b-4 border-indigo-600 transition hover:scale-105 group">
                <p class="text-[10px] text-indigo-400 font-black group-hover:underline uppercase underline">Live Attendance (Scan Gate)</p>
                <h3 class="text-3xl font-black text-slate-800">{{ $stats['total_hadir'] }} / {{ $stats['total_terjual'] }}</h3>
            </a>

            <div class="bg-white p-6 rounded-3xl shadow-sm border-b-4 border-amber-500 transition hover:scale-105">
                <p class="text-[10px] text-slate-400 font-black">Pending Review</p>
                <h3 class="text-3xl font-black text-amber-600">{{ $stats['total_pending'] }}</h3>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- KOLOM KIRI: INPUT & LIST TIKET -->
            <div class="lg:col-span-1 space-y-6">
                
                @if(session('success'))
                    <div class="bg-emerald-500 text-white p-4 rounded-2xl mb-4 text-xs font-bold uppercase shadow-lg animate-bounce">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- FORM ADD TICKET -->
                <div class="bg-white p-8 rounded-[2.5rem] shadow-md border border-indigo-50">
                    <h2 class="font-black text-indigo-600 mb-6 italic underline uppercase tracking-tighter text-xl">+ NEW TICKET</h2>
                    <form action="{{ route('admin.ticket.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <input type="text" name="name" placeholder="Ticket Name" class="w-full border p-4 rounded-2xl bg-slate-50 text-sm font-black italic focus:ring-2 focus:ring-indigo-500 outline-none" required>
                        <input type="number" name="price" placeholder="Price (Rp)" class="w-full border p-4 rounded-2xl bg-slate-50 text-sm font-black italic focus:ring-2 focus:ring-indigo-500 outline-none" required>
                        
                        <!-- PREVIEW & UPLOAD (Label Diperbesar) -->
                        <div class="grid grid-cols-2 gap-3 p-4 bg-indigo-50 rounded-3xl border border-indigo-100">
                            <div class="text-center">
                                <label class="text-xs font-black text-indigo-600 uppercase italic block mb-2 underline decoration-white decoration-2">Add Flyer</label>
                                <template x-if="fP"><img :src="fP" class="w-full h-24 object-cover rounded-xl mb-2 shadow-md border-2 border-white"></template>
                                <input type="file" name="image" @change="fP = URL.createObjectURL($event.target.files[0])" class="text-[10px] font-bold w-full" required>
                            </div>
                            <div class="text-center">
                                <label class="text-xs font-black text-indigo-600 uppercase italic block mb-2 underline decoration-white decoration-2">Add QRIS</label>
                                <template x-if="qP"><img :src="qP" class="w-full h-24 object-contain rounded-xl mb-2 shadow-md bg-white p-1 border-2 border-white"></template>
                                <input type="file" name="qr_image" @change="qP = URL.createObjectURL($event.target.files[0])" class="text-[10px] font-bold w-full" required>
                            </div>
                        </div>
                        <button class="w-full bg-indigo-600 text-white font-black py-5 rounded-2xl uppercase tracking-[0.2em] text-xs shadow-lg hover:bg-indigo-900 transition-all italic">Save Ticket</button>
                    </form>
                </div>

                <!-- MANAGEMENT TIKET -->
                <div class="bg-white p-8 rounded-[2.5rem] shadow-md border border-slate-100">
                    <h2 class="font-black text-slate-700 mb-6 italic uppercase text-xs tracking-widest border-b pb-2">Management</h2>
                    <div class="space-y-4">
                        @foreach($tickets as $t)
                        <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-3xl border border-slate-100 transition hover:border-indigo-300">
                            <img src="{{ asset('storage/'.$t->image) }}" class="w-12 h-12 rounded-xl object-cover shadow-sm">
                            <div class="flex-1 font-black text-xs uppercase italic tracking-tighter">{{ $t->name }}</div>
                            <div class="flex gap-2">
                                <button @click="editModal = true; editData = {{ $t }}; efP = null; eqP = null;" class="p-2 bg-indigo-100 text-indigo-600 rounded-xl transition hover:bg-indigo-600 hover:text-white shadow-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg></button>
                                <form action="{{ route('admin.ticket.delete', $t->id) }}" method="POST">@csrf @method('DELETE')<button onclick="return confirm('Hapus tiket ini?')" class="p-2 bg-red-100 text-red-600 rounded-xl transition hover:bg-red-600 hover:text-white shadow-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button></form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- TABEL TRANSAKSI (INVOICES) -->
            <div class="lg:col-span-2 bg-white rounded-[2.5rem] shadow-md border border-slate-100 overflow-hidden">
                <div class="p-8 border-b flex flex-col md:flex-row justify-between items-center bg-white sticky top-0 z-10 gap-4">
                    <h2 class="font-black italic uppercase text-indigo-900 tracking-tighter text-xl underline decoration-indigo-200 decoration-4 italic">Invoices & Incomes</h2>
                    
                    <div class="flex items-center gap-3">
                        <!-- BUTTON DOWNLOAD XLS -->
                        <a href="{{ route('admin.export') }}" class="bg-emerald-600 text-white px-5 py-3 rounded-full text-[10px] font-black italic shadow-lg hover:bg-emerald-700 transition uppercase tracking-widest">↓ Export Data (XLS)</a>
                        
                        <form action="{{ route('admin.dashboard') }}" method="GET" class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name/token..." class="bg-slate-100 rounded-full px-5 py-3 text-xs font-bold outline-none focus:ring-2 focus:ring-indigo-500 border-none shadow-inner w-48 italic">
                        </form>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs uppercase font-bold tracking-tight">
                        <thead class="bg-slate-50 text-slate-400 border-b italic font-black">
                            <tr>
                                <th class="p-6">Buyer Detail</th>
                                <th class="p-6">Ticket</th>
                                <th class="p-6">Status / Visit</th>
                                <th class="p-6 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 font-black italic">
                            @foreach($transactions as $trx)
                            <tr class="hover:bg-indigo-50/50 transition duration-150 group">
                                <td class="p-6">
                                    <p class="text-sm font-black text-slate-800">{{ $trx->name }}</p>
                                    <p class="text-[10px] text-slate-400 font-medium normal-case tracking-normal italic">{{ $trx->email }} | {{ $trx->whatsapp }}</p>
                                </td>
                                <td class="p-6 text-indigo-600 text-sm font-black italic uppercase">{{ $trx->ticket->name ?? 'Deleted' }}</td>
                                <td class="p-6">
                                    <div class="flex flex-col gap-2">
                                        @if($trx->status == 'SUCCESS') 
                                            <span class="bg-emerald-500 text-white px-3 py-1.5 rounded-full text-[9px] font-black italic text-center shadow-sm uppercase tracking-widest">✓ PAID</span>
                                            <!-- STATUS VISITED DIPERJELAS -->
                                            @if($trx->is_scanned)
                                                <span class="bg-indigo-600 text-white px-3 py-1.5 rounded-full text-[8px] font-black italic text-center shadow-md animate-pulse">⚡ VISITED: {{ $trx->scanned_at }}</span>
                                            @else
                                                <span class="text-[8px] text-slate-300 italic text-center uppercase tracking-tighter">Not Checked-in</span>
                                            @endif
                                        @else 
                                            <span class="bg-amber-100 text-amber-600 px-3 py-1.5 rounded-full animate-pulse text-[9px] font-black italic text-center uppercase tracking-widest">⚠ PENDING</span> 
                                        @endif
                                    </div>
                                </td>
                                <td class="p-6">
                                    <div class="flex justify-center gap-2">
                                        <!-- 1. APPROVE -->
                                        @if($trx->status == 'PENDING') 
                                        <form action="{{ route('admin.approve', $trx->id) }}" method="POST">
                                            @csrf
                                            <button title="Approve" class="p-3 bg-emerald-500 text-white rounded-xl shadow-md hover:scale-110 transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></button>
                                        </form> 
                                        @endif

                                        <!-- 2. RESEND EMAIL (Kirim Ulang) -->
                                        @if($trx->status == 'SUCCESS')
                                        <form action="{{ route('admin.resend', $trx->id) }}" method="POST">
                                            @csrf
                                            <button title="Resend Ticket" class="p-3 bg-amber-500 text-white rounded-xl shadow-md hover:scale-110 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                            </button>
                                        </form>
                                        @endif
                                        
                                        <!-- 3. CEK BUKTI -->
                                        <a href="{{ asset('storage/'.$trx->proof_img) }}" target="_blank" title="Check Proof" class="p-3 bg-blue-500 text-white rounded-xl shadow-md hover:scale-110 transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg></a>
                                        
                                        <!-- 4. WHATSAPP -->
                                        @php $wa = preg_replace('/[^0-9]/', '', $trx->whatsapp); if(str_starts_with($wa, '0')) { $wa = '62' . substr($wa, 1); } elseif(str_starts_with($wa, '8')) { $wa = '62' . $wa; } @endphp
                                        <a href="https://wa.me/{{ $wa }}" target="_blank" title="WhatsApp" class="p-3 bg-slate-900 text-white rounded-xl shadow-md hover:scale-110 transition"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg></a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT TIKET -->
    <div x-show="editModal" class="fixed inset-0 bg-black/80 flex items-center justify-center p-4 z-[999] backdrop-blur-sm" x-cloak x-transition>
        <div class="bg-white rounded-[3rem] p-10 max-w-md w-full shadow-2xl" @click.away="editModal = false">
            <h2 class="text-xl font-black mb-6 italic underline uppercase text-indigo-900 tracking-tighter italic">Edit Ticket Configuration</h2>
            <form :action="'/admin/tickets/' + editData.id" method="POST" enctype="multipart/form-data" class="space-y-4 font-black italic">
                @csrf @method('PUT')
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-slate-400 ml-2 uppercase italic tracking-widest underline decoration-indigo-200">Ticket Name</label>
                    <input type="text" name="name" x-model="editData.name" class="w-full border p-4 rounded-2xl bg-slate-50 text-sm font-black italic focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-slate-400 ml-2 uppercase italic tracking-widest underline decoration-indigo-200">Price (Rp)</label>
                    <input type="number" name="price" x-model="editData.price" class="w-full border p-4 rounded-2xl bg-slate-50 text-sm font-black italic focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                
                <div class="grid grid-cols-2 gap-3 p-6 bg-indigo-50 rounded-[2rem] text-center border border-indigo-100">
                    <div>
                        <label class="text-xs font-black text-indigo-600 uppercase italic block mb-2 underline">New Flyer</label>
                        <img :src="efP || '/storage/' + editData.image" class="w-full h-20 object-cover rounded-xl mb-2 shadow-sm border-2 border-white">
                        <input type="file" name="image" @change="efP = URL.createObjectURL($event.target.files[0])" class="text-[9px] w-full font-bold italic">
                    </div>
                    <div>
                        <label class="text-xs font-black text-indigo-600 uppercase italic block mb-2 underline">New QRIS</label>
                        <img :src="eqP || '/storage/' + editData.qr_path" class="w-full h-20 object-contain rounded-xl mb-2 shadow-sm bg-white p-1 border-2 border-white">
                        <input type="file" name="qr_image" @change="eqP = URL.createObjectURL($event.target.files[0])" class="text-[10px] w-full font-bold italic">
                    </div>
                </div>
                
                <div class="flex gap-2 pt-4">
                    <button type="button" @click="editModal = false" class="flex-1 bg-slate-100 py-4 rounded-2xl font-black uppercase text-[10px] italic hover:bg-slate-200 transition tracking-widest">Batal</button>
                    <button type="submit" class="flex-1 bg-indigo-600 text-white py-4 rounded-2xl font-black uppercase text-[10px] italic hover:bg-indigo-700 transition shadow-lg shadow-indigo-200 tracking-widest">Update Data</button>
                </div>
            </form>
        </div>
    </div>
    <style>[x-cloak] { display: none !important; }</style>
</body>
</html>