<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    // Form upload
    public function create()
    {
        return view('orders.create');
    }

    // Simpan order
    public function store(Request $request)
    {
        $request->validate([
            'customer_name'   => 'required|string|max:100',
            'customer_email'  => 'nullable|email',
            'file'            => 'required|mimes:pdf,doc,docx,jpg,png|max:5120',
            'service_type'    => 'required|in:print,fotocopy,foto',
            'color'           => 'required|in:bw,color',
            'paper_size'      => 'required|in:A4,A3,F4',
            'copies'          => 'required|integer|min:1'
        ]);

        // Simpan file di storage/app/public/uploads
        $path = $request->file('file')->store('uploads', 'public');

        // Simpan ke DB
        Order::create([
            'customer_name'  => $request->customer_name,
            'customer_email' => $request->customer_email,
            'file_path'      => $path,
            'service_type'   => $request->service_type,
            'color'          => $request->color,
            'paper_size'     => $request->paper_size,
            'copies'         => $request->copies,
            'notes'          => $request->notes,
            'status'         => 'pending',
        ]);

        return redirect()->back()->with('success', 'Pesanan berhasil dikirim!');
    }

    // Dashboard admin
    public function index()
    {
        $orders = Order::latest()->get();
        return view('orders.index', compact('orders'));
    }

    // Update status
    public function updateStatus(Order $order, Request $request)
    {
        $order->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Status diperbarui!');
    }

    // Download file
    public function download(Order $order)
    {
        // Path lengkap file
        $filePath = storage_path('app/public/' . $order->file_path);

        // Cek apakah file ada
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }

        // Download file
        return response()->download($filePath);
    }
}
