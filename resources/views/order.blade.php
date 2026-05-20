<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Banner & Layanan | CV Dopatech Solution</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Font: Inter & Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-heading { font-family: 'Poppins', sans-serif; }
        html { scroll-behavior: smooth; }
        
        .modal-enter { animation: modalFadeIn 0.3s ease-out forwards; }
        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        /* Accordion for FAQ */
        .faq-content { max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out; }
        .faq-item.active .faq-content { max-height: 200px; }
        .faq-item.active .faq-icon { transform: rotate(180deg); }

        /* Animation untuk Balon WA */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        .animate-float { animation: float 2s ease-in-out infinite; }
    </style>
</head>

<body class="bg-slate-50 min-h-screen flex flex-col text-slate-800">

    <!-- ✅ HEADER / NAVBAR -->
    <header class="bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-slate-100 shadow-sm">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 flex items-center justify-center bg-white rounded-lg shadow-sm border border-slate-100 p-1">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h1 class="font-heading text-lg font-bold text-slate-900 leading-tight">DOPATECH</h1>
                        <p class="text-[9px] tracking-widest font-bold text-blue-600 uppercase">Solution IT & Print</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#layanan" class="text-slate-600 hover:text-blue-600 font-medium transition text-sm">Layanan</a>
                    <a href="#order" class="text-slate-600 hover:text-blue-600 font-medium transition text-sm">Order</a>
                    <a href="#faq" class="text-slate-600 hover:text-blue-600 font-medium transition text-sm">FAQ</a>
                </div>
            </div>
        </nav>
    </header>

    <!-- ✅ HERO / LAYANAN SECTION -->
    <section id="layanan" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <!-- ✅ TAMBAHAN: KHUSUS PESAN BANNER -->
                <span class="inline-block px-4 py-1.5 rounded-full bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-[0.2em] mb-4 border border-blue-100">Khusus Pesan Banner</span>
                
                <h2 class="text-3xl font-black text-slate-900 font-heading mb-4 uppercase tracking-tight">Mengapa Pilih Dopatech?</h2>
                <p class="text-slate-500 max-w-2xl mx-auto italic">Kualitas cetak terbaik dengan teknologi terbaru untuk hasil yang maksimal.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 bg-slate-50 rounded-[2rem] border border-slate-100 hover:shadow-xl transition-all group">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Proses Cepat</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Pesanan Anda dikerjakan di hari yang sama dengan jaminan ketepatan waktu.</p>
                </div>
                <div class="p-8 bg-slate-50 rounded-[2rem] border border-slate-100 hover:shadow-xl transition-all group">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Kualitas Premium</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Tinta original dan bahan banner pilihan memastikan warna tajam dan tahan lama.</p>
                </div>
                <div class="p-8 bg-slate-50 rounded-[2rem] border border-slate-100 hover:shadow-xl transition-all group">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Harga Kompetitif</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Dapatkan penawaran harga terbaik untuk partai besar maupun satuan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ✅ FORM ORDER SECTION -->
    <main id="order" class="py-20 flex flex-col items-center justify-center px-4 relative overflow-hidden bg-slate-50">
        <!-- Notifikasi Berhasil -->
        @if(session('success'))
        <div id="alert-success" class="mb-6 max-w-xl w-full p-4 bg-emerald-100 text-emerald-700 rounded-2xl border border-emerald-200 text-sm font-bold flex justify-between items-center animate-bounce">
            <span>✅ {{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-emerald-900">✕</button>
        </div>
        @endif

        <div class="max-w-xl w-full bg-white rounded-[2.5rem] shadow-2xl shadow-blue-900/5 border border-slate-100 overflow-hidden relative z-10">
            <div class="bg-blue-600 px-6 py-10 text-center text-white">
                <h2 class="text-2xl font-bold font-heading">Formulir Pesanan</h2>
                <p class="text-blue-100 text-xs mt-1 italic">Harga: Rp 20.000 / m²</p>
            </div>
            
            <div class="p-8">
                <form id="orderForm" action="{{ url('/order') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Nama Customer</label>
                        <input type="text" name="nama_customer" placeholder="" required class="w-full px-4 py-3.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50 focus:bg-white transition-all bg-slate-50 outline-none text-sm">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">WhatsApp</label>
                        <input type="tel" name="no_hp" placeholder="" required class="w-full px-4 py-3.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50 focus:bg-white transition-all bg-slate-50 outline-none text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Panjang (m)</label>
                            <input type="number" step="0.1" name="panjang" id="input-panjang" placeholder="0.0" required class="w-full px-4 py-3.5 rounded-xl border border-slate-200 bg-slate-50 outline-none text-sm focus:border-blue-500">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Lebar (m)</label>
                            <input type="number" step="0.1" name="lebar" id="input-lebar" placeholder="0.0" required class="w-full px-4 py-3.5 rounded-xl border border-slate-200 bg-slate-50 outline-none text-sm focus:border-blue-500">
                        </div>
                    </div>

                    <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 flex justify-between items-center">
                        <div>
                            <p class="text-[10px] font-bold text-blue-400 uppercase tracking-wider">Estimasi Total</p>
                            <p id="display-harga" class="text-xl font-black text-blue-700 leading-none">Rp 0</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-bold text-blue-400 uppercase tracking-wider">Luas</p>
                            <p id="display-luas" class="text-sm font-bold text-blue-600">0 m²</p>
                        </div>
                    </div>

                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">File Desain</label>
                        <div class="border-2 border-dashed border-slate-200 rounded-2xl p-6 text-center hover:border-blue-400 transition-colors bg-slate-50">
                            <input type="file" name="file_desain" id="file-upload" class="hidden" accept=".pdf,.jpg,.jpeg,.png">
                            <label for="file-upload" class="cursor-pointer block">
                                <svg class="w-8 h-8 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                <span class="text-xs font-bold text-blue-600 block">Klik untuk upload</span>
                                <span id="file-name" class="text-[10px] text-slate-400 truncate block mt-1">Maksimal 10MB (PDF/JPG)</span>
                            </label>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-black py-4 rounded-xl shadow-lg transition-all active:scale-95 text-sm uppercase tracking-widest">Kirim Pesanan</button>
                </form>
            </div>
        </div>
    </main>

    <!-- ✅ FAQ SECTION (LOGIKA SAMBUNG DATABASE) -->
    <section id="faq" class="py-20 bg-white">
        <div class="max-w-3xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-black text-slate-900 font-heading mb-4">FAQ</h2>
                <p class="text-slate-500">Pertanyaan yang sering diajukan pelanggan.</p>
            </div>
            
            <div class="space-y-4">
                @isset($faqs)
                    @forelse($faqs as $faq)
                    <div class="faq-item border border-slate-100 rounded-2xl bg-slate-50 overflow-hidden cursor-pointer" onclick="this.classList.toggle('active')">
                        <div class="p-6 flex justify-between items-center">
                            <span class="font-bold text-slate-800">{{ $faq->question }}</span>
                            <svg class="faq-icon w-5 h-5 text-slate-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                        <div class="faq-content px-6 pb-6 text-sm text-slate-500 leading-relaxed">
                            {{ $faq->answer }}
                        </div>
                    </div>
                    @empty
                    <!-- Fallback jika database kosong (menggunakan kode asli kamu) -->
                    <div class="faq-item border border-slate-100 rounded-2xl bg-slate-50 overflow-hidden cursor-pointer" onclick="this.classList.toggle('active')">
                        <div class="p-6 flex justify-between items-center">
                            <span class="font-bold text-slate-800">Berapa lama proses cetak banner?</span>
                            <svg class="faq-icon w-5 h-5 text-slate-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                        <div class="faq-content px-6 pb-6 text-sm text-slate-500 leading-relaxed">
                            Biasanya memakan waktu 1-3 jam setelah desain disetujui, tergantung antrian dan ukuran banner yang dipesan.
                        </div>
                    </div>
                    @endforelse
                @else
                    <!-- Kode default jika variabel $faqs tidak dikirim -->
                    <p class="text-center text-slate-400 text-xs">Menunggu data FAQ dari server...</p>
                @endisset
            </div>
        </div>
    </section>

    <!-- ✅ FOOTER -->
    <footer class="bg-[#0f172a] border-t border-slate-800 py-16 text-slate-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <div class="md:col-span-2 space-y-6 text-center md:text-left">
                    <div class="flex items-center justify-center md:justify-start gap-3">
                        <div class="p-1 bg-white rounded-lg w-10 h-10">
                             <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
                        </div>
                        <span class="font-heading font-bold text-white text-xl">DOPATECH SOLUTION</span>
                    </div>
                    <p class="text-sm max-w-sm mx-auto md:mx-0 leading-relaxed">
                        Partner terpercaya untuk solusi IT dan Percetakan Digital. Mengutamakan kualitas dan kepuasan pelanggan di setiap lembar cetakan.
                    </p>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-6 text-sm uppercase tracking-widest">Navigasi</h4>
                    <ul class="space-y-4 text-sm">
                        <li><a href="#layanan" class="hover:text-blue-400 transition">Keunggulan</a></li>
                        <li><a href="#order" class="hover:text-blue-400 transition">Pesan Sekarang</a></li>
                        <li><a href="#faq" class="hover:text-blue-400 transition">FAQ</a></li>
                    </ul>
                </div>

                <div class="space-y-4">
                    <h4 class="text-white font-bold mb-6 text-sm uppercase tracking-widest">Lokasi</h4>
                    <p class="text-sm leading-relaxed text-center md:text-left">
                        Jl. Kh. Abdul Karim No.46,<br>
                        Pangeranan, Kec.Bangkalan
                    </p>
                    <div class="pt-2 flex justify-center md:justify-start">
                        <span class="text-emerald-400 text-xs font-black uppercase tracking-tighter flex items-center gap-2">
                            <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                            Online ( 07:00 - 16:00 )
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="mt-16 pt-8 border-t border-slate-800 text-center">
                <p class="text-[10px] font-bold tracking-[0.2em] uppercase opacity-50">
                    &copy; 2026 CV. DOPATECH SOLUTION. ALL RIGHTS RESERVED.
                </p>
            </div>
        </div>
    </footer>

    <!-- ✅ FLOATING CONTACT (BALON BAWAH) -->
    <div class="fixed bottom-6 right-6 z-[60] flex flex-col items-end">
        <div class="bg-slate-800 text-white text-[10px] py-1.5 px-4 rounded-xl mb-3 animate-float shadow-2xl relative">
            Ada Pertanyaan?
            <div class="absolute -bottom-1 right-5 w-2 h-2 bg-slate-800 rotate-45"></div>
        </div>
        <a href="https://wa.me/6287865085373?text=Halo%20Dopatech%20Solution%2C%20saya%20ingin%20tanya%20mengenai%20layanan%20cetak%20banner." target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-2xl shadow-2xl transition-all active:scale-95 group">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.72.94 3.659 1.437 5.63 1.438h.008c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        </a>
    </div>

    <script>
        // Logika Estimasi Harga Otomatis
        const inputPanjang = document.getElementById('input-panjang');
        const inputLebar = document.getElementById('input-lebar');
        const displayHarga = document.getElementById('display-harga');
        const displayLuas = document.getElementById('display-luas');
        const fileInput = document.getElementById('file-upload');
        const fileNameSpan = document.getElementById('file-name');

        function updateEstimasi() {
            const p = parseFloat(inputPanjang.value) || 0;
            const l = parseFloat(inputLebar.value) || 0;
            const luas = p * l;
            const harga = luas * 20000;

            displayLuas.textContent = luas.toFixed(2) + " m²";
            displayHarga.textContent = "Rp " + harga.toLocaleString('id-ID');
        }

        inputPanjang.addEventListener('input', updateEstimasi);
        inputLebar.addEventListener('input', updateEstimasi);

        // File name preview
        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                fileNameSpan.textContent = "File: " + this.files[0].name;
                fileNameSpan.classList.remove('text-slate-400');
                fileNameSpan.classList.add('text-blue-600', 'font-bold');
            }
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>

</body>
</html>