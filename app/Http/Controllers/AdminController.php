<?php
namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller {
    public function index(Request $request)
    {
        $search = $request->search;
        $tickets = Ticket::latest()->get();
        
        $transactions = Transaction::with('ticket')
            ->when($search, function($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('token', 'like', "%{$search}%");
            })->latest()->get();

        $stats = [
            'total_terjual' => Transaction::where('status', 'SUCCESS')->count(),
            'total_hadir'   => Transaction::where('is_scanned', true)->count(), // STATISTIK BARU
            'total_pending' => Transaction::where('status', 'PENDING')->count(),
            'total_dana'    => Transaction::where('status', 'SUCCESS')->get()->sum(fn($t) => $t->ticket->price ?? 0),
        ];

        return view('admin.index', compact('tickets', 'transactions', 'stats'));
    }

    public function storeTicket(Request $request) {
        $pathImg = $request->file('image')->store('flyers', 'public');
        $pathQr = $request->file('qr_image')->store('qrs', 'public');

        Ticket::create([
            'name' => $request->name,
            'price' => $request->price,
            'image' => $pathImg,
            'qr_path' => $pathQr
        ]);
        return back()->with('success', 'Ticket Created!');
    }

    public function approve($id) {
        $trx = Transaction::findOrFail($id);
        $trx->update(['status' => 'SUCCESS']);

        // Logic Kirim Email Barcode
        $details = [
            'name' => $trx->name,
            'ticket_name' => $trx->ticket->name,
            'url' => route('check.status', $trx->token)
        ];

        try {
            Mail::send('emails.ticket', $details, function($m) use ($trx) {
                $m->to($trx->email)->subject('VISCOSITY | Your E-Ticket is Ready!');
            });
        } catch (\Exception $e) {}

        return back()->with('success', 'Approved & Email Sent!');
    }

    public function deleteTicket($id) {
        Ticket::find($id)->delete();
        return back();
    }

    public function updateTicket(Request $request, $id) {
        $ticket = Ticket::find($id);
        $data = $request->only(['name', 'price']);
        if($request->hasFile('image')) $data['image'] = $request->file('image')->store('flyers', 'public');
        if($request->hasFile('qr_image')) $data['qr_path'] = $request->file('qr_image')->store('qrs', 'public');
        $ticket->update($data);
        return back();
    }

    public function processScan(Request $request)
    {
        $trx = Transaction::where('token', $request->token)->first();

        if (!$trx) {
            return response()->json(['status' => 'error', 'msg' => 'TIKET TIDAK TERDAFTAR!']);
        }
        if ($trx->status !== 'SUCCESS') {
            return response()->json(['status' => 'error', 'msg' => 'TIKET BELUM DIBAYAR!']);
        }
        if ($trx->is_scanned) {
            return response()->json(['status' => 'error', 'msg' => 'TIKET SUDAH DIGUNAKAN! (Scan: ' . $trx->scanned_at . ')']);
        }

        // Berhasil Scan: Ubah status menjadi sudah hadir
        $trx->update([
            'is_scanned' => true,
            'scanned_at' => now()
        ]);

        return response()->json([
            'status' => 'success', 
            'msg' => 'CHECK-IN BERHASIL!',
            'buyer' => $trx->name,
            'type' => $trx->ticket->name
        ]);
    }

    // Tambahkan fungsi ini di AdminController.php
    public function resendEmail($id)
    {
        $trx = Transaction::findOrFail($id);
        
        // Hanya bisa kirim ulang jika status sudah SUCCESS
        if ($trx->status !== 'SUCCESS') {
            return back()->with('error', 'Tiket belum di-approve!');
        }

        $details = [
            'name' => $trx->name,
            'ticket_name' => $trx->ticket->name,
            'url' => route('check.status', $trx->token)
        ];

        try {
            Mail::send('emails.ticket', $details, function($m) use ($trx) {
                $m->to($trx->email)->subject('RE-SEND: VISCOSITY | Your E-Ticket');
            });
            return back()->with('success', 'Email berhasil dikirim ulang!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal kirim email: ' . $e->getMessage());
        }
    }


    public function exportData()
    {
        $transactions = Transaction::with('ticket')->latest()->get();
        
        $filename = "VISCO_DATA_PEMBELI_" . date('Ymd_His') . ".csv";
        
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Token', 'Nama', 'Email', 'WhatsApp', 'Jenis Tiket', 'Status Bayar', 'Sudah Datang', 'Waktu Kedatangan'];

        $callback = function() use($transactions, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($transactions as $row) {
                fputcsv($file, [
                    $row->token,
                    $row->name,
                    $row->email,
                    $row->whatsapp,
                    $row->ticket->name ?? 'N/A',
                    $row->status,
                    $row->is_scanned ? 'SUDAH HADIR' : 'BELUM DATANG',
                    $row->scanned_at ?? '-'
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    
}