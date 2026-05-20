<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    // Fungsi untuk menyimpan FAQ baru dari admin
    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required',
            'answer' => 'required',
        ]);

        Faq::create($request->all());

        return back()->with('success', 'FAQ Berhasil ditambahkan!');
    }

    // Fungsi untuk menghapus FAQ
    public function destroy($id)
    {
        Faq::findOrFail($id)->delete();
        return back()->with('success', 'FAQ Berhasil dihapus!');
    }
}