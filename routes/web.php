<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Order; 
use App\Models\Faq; 
use App\Http\Controllers\FaqController;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- HALAMAN PELANGGAN ---

Route::get('/', function () {
    $faqs = Faq::all(); 
    return view('order', compact('faqs')); 
});

// Proses simpan pesanan dari pelanggan
Route::post('/order', function (Request $request) {
    $request->validate([
        'nama_customer' => 'required|string|max:255',
        'no_hp' => 'required|string|max:20',
        'panjang' => 'required|numeric',
        'lebar' => 'required|numeric',
        'file_desain' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
    ]);

    $luas = $request->panjang * $request->lebar;
    $total_harga = $luas * 20000; 

    $filePath = null;
    if ($request->hasFile('file_desain')) {
        $filePath = $request->file('file_desain')->store('desain', 'public');
    }

    Order::create([
        'nama_customer' => $request->nama_customer,
        'no_hp' => $request->no_hp,
        'panjang' => $request->panjang,
        'lebar' => $request->lebar,
        'luas' => $luas,
        'harga' => $total_harga, 
        'file_desain' => $filePath,
        'status' => 'menunggu' 
    ]);

    return redirect('/')->with('success', 'Pesanan Anda berhasil dikirim!');
})->name('orders.store');


// --- FITUR ADMIN ---

// Halaman Dashboard Admin
Route::get('/admin', function () {
    $orders = Order::latest()->get(); 
    $faqs = Faq::all(); 
    return view('admin', compact('orders', 'faqs')); 
})->name('admin.index');

// Update Status Pesanan (Dihapus /admin-nya agar sinkron dengan form di blade)
Route::post('/update-status/{id}', function (Request $request, $id) {
    $order = Order::findOrFail($id);
    $order->update(['status' => $request->status]);
    return redirect('/admin')->with('success', 'Status pesanan diperbarui!');
})->name('admin.orders.update');

// Hapus Pesanan (Dihapus /admin-nya agar sinkron dengan link di blade)
Route::get('/delete-order/{id}', function ($id) {
    $order = Order::findOrFail($id);
    if ($order->file_desain) {
        Storage::disk('public')->delete($order->file_desain);
    }
    $order->delete();
    return redirect('/admin')->with('success', 'Pesanan telah dihapus!');
})->name('admin.orders.delete');


// --- FITUR FAQ ---

// Route simpan FAQ
Route::post('/faq', [FaqController::class, 'store'])->name('admin.faq.store');

// Route hapus FAQ 
Route::delete('/faq/{id}', [FaqController::class, 'destroy'])->name('admin.faq.destroy');