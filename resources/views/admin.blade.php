<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | CV Dopatech Solution</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Font: Inter & Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; scroll-behavior: smooth; }
        .font-heading { font-family: 'Poppins', sans-serif; }
        .glass-header {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        /* Style tambahan untuk transisi warna breadcrumb */
        .breadcrumb-link { transition: color 0.3s ease; }
    </style>
</head>

<body class="bg-slate-50 min-h-screen flex flex-col text-slate-800">

    <!-- ✅ MODERN HEADER -->
    <header class="glass-header sticky top-0 z-50 border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3 group cursor-default">
                        <div class="w-12 h-12 flex items-center justify-center transition-transform group-hover:scale-110 duration-300">
                            <img src="{{ asset('images/logo.png') }}" 
                                 alt="Logo" 
                                 class="w-full h-full object-contain"
                                 onerror="this.style.display='none'">
                        </div>
                        <div class="flex flex-col">
                            <span class="font-heading text-xl font-bold text-slate-900 leading-none tracking-tight">DOPATECH</span>
                            <span class="text-[10px] font-black text-blue-600 tracking-[0.2em] uppercase mt-1">Solution</span>
                        </div>
                    </div>
                </div>

                <!-- PINDAHAN BREADCRUMB DI HEADER -->
                <nav id="breadcrumb-nav" class="hidden lg:flex text-[10px] font-black text-slate-400 uppercase tracking-widest gap-2">
                    <a href="#dashboard" class="breadcrumb-link hover:text-blue-600 transition-colors">Dashboard</a>
                    <span>/</span>
                    <a href="#order-management" class="breadcrumb-link hover:text-blue-600 transition-colors">Order Management</a>
                    <span>/</span>
                    <a href="#kelola-faq" class="breadcrumb-link hover:text-blue-600 transition-colors">Kelola FAQ</a>
                </nav>
                
                <nav class="flex items-center gap-6">
                    <a href="/" class="hidden md:flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-blue-600 transition-colors group">
                        <svg class="w-4 h-4 group-hover:-translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        Lihat Website
                    </a>
                    <div class="h-8 w-[1px] bg-slate-200 hidden md:block"></div>
                    <div class="flex items-center gap-3 bg-white p-1.5 pr-4 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow cursor-pointer">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white text-xs font-bold shadow-inner">
                            AD
                        </div>
                        <div class="hidden sm:block">
                            <p class="text-[10px] font-black text-slate-400 uppercase leading-none">Logged in as</p>
                            <p class="text-xs font-bold text-slate-700 mt-0.5">Administrator</p>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </header>

    <main id="dashboard" class="flex-grow p-4 md:p-10 relative">
        <!-- FIXED: Menambahkan pointer-events-none agar tidak menghalangi klik pada elemen di bawahnya -->
        <div class="fixed inset-0 flex items-center justify-center pointer-events-none opacity-[0.03] z-0">
            <img src="{{ asset('images/logo.png') }}" alt="Watermark" class="w-1/3 max-w-[500px] object-contain">
        </div>

        <div class="max-w-7xl mx-auto relative z-10">
            <!-- Notifikasi -->
            @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-sm font-bold">{{ session('success') }}</span>
            </div>
            @endif

            <!-- 2. BAGIAN PESANAN MASUK -->
            <div id="order-management" class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 scroll-mt-32">
                <div>
                    <!-- Breadcrumb lama dihapus dari sini -->
                    <h2 class="text-4xl font-black text-slate-900 font-heading tracking-tight">Pesanan Masuk</h2>
                    <p class="text-slate-500 font-medium mt-1">Kelola dan pantau status produksi banner pelanggan Anda.</p>
                </div>
                
                <div class="flex gap-4">
                    <div class="bg-white px-6 py-4 rounded-[2rem] shadow-sm border border-slate-200 flex items-center gap-4">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Total Order</p>
                            <p class="text-2xl font-black text-slate-900 leading-none">{{ isset($orders) ? count($orders) : 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/60 border border-slate-200 overflow-hidden transition-all mb-16">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200">
                                <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Customer</th>
                                <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Spesifikasi</th>
                                <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">Status Produksi</th>
                                <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">Desain</th>
                                <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-right">Manajemen</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @isset($orders)
                                @foreach($orders as $o)
                                <tr class="hover:bg-blue-50/40 transition-all group">
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-slate-500 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                                {{ substr($o->nama_customer, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-900 group-hover:text-blue-700 transition-colors">{{ $o->nama_customer }}</div>
                                                <div class="text-xs text-blue-500 font-bold mt-0.5 tracking-tight flex items-center gap-1">
                                                    {{ $o->no_hp }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="text-sm font-bold text-slate-700">{{ $o->panjang }}m × {{ $o->lebar }}m</div>
                                        <div class="text-xs font-black text-emerald-600 mt-1 tracking-wider uppercase">Rp {{ number_format($o->harga, 0, ',', '.') }}</div>
                                    </td>
                                    <td class="px-8 py-6 text-center">
                                        @php
                                            $statusStyles = [
                                                'menunggu' => 'bg-amber-100 text-amber-700 border-amber-200',
                                                'diproses' => 'bg-blue-100 text-blue-700 border-blue-200',
                                                'selesai' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                            ][$o->status] ?? 'bg-slate-100 text-slate-700';
                                        @endphp
                                        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[10px] font-black border {{ $statusStyles }} uppercase tracking-widest shadow-sm">
                                            {{ $o->status }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6 text-center">
                                        @if($o->file_desain)
                                            <a href="/storage/{{ $o->file_desain }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-blue-600 hover:text-white text-slate-600 rounded-xl transition-all font-bold text-xs group/btn shadow-sm">
                                                View Art
                                            </a>
                                        @else
                                            <span class="text-[10px] text-slate-300 italic font-black uppercase tracking-widest">No Design</span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-6 text-right">
                                        <div class="flex flex-col items-end gap-3">
                                            <form method="POST" action="/update-status/{{ $o->id }}" class="flex items-center gap-2">
                                                @csrf
                                                <select name="status" class="appearance-none text-[10px] font-black bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 focus:ring-4 focus:ring-blue-100 outline-none cursor-pointer shadow-sm text-slate-700 uppercase tracking-wider">
                                                    <option value="menunggu" {{ $o->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                                    <option value="diproses" {{ $o->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                                    <option value="selesai" {{ $o->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                </select>
                                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-black px-4 py-2.5 rounded-xl transition-all active:scale-95 shadow-md shadow-blue-100 uppercase tracking-widest">
                                                    Sync
                                                </button>
                                            </form>
                                            <a href="/delete-order/{{ $o->id }}" onclick="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?')" class="text-[9px] font-black text-slate-400 hover:text-red-500 flex items-center gap-1.5 transition-colors uppercase tracking-[0.15em] mr-1">
                                                Hapus Order
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            @endisset
                        </tbody>
                    </table>
                </div>
                
                @if(!isset($orders) || count($orders) == 0)
                <div class="py-32 text-center flex flex-col items-center">
                    <div class="w-24 h-24 bg-slate-50 rounded-[2rem] flex items-center justify-center mb-6 border-2 border-dashed border-slate-200">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Belum Ada Pesanan</h3>
                    <p class="text-slate-400 text-sm mt-1">Daftar pesanan baru akan muncul secara otomatis di sini.</p>
                </div>
                @endif
            </div>

            <hr class="border-slate-200 mb-16">

            <!-- 1. BAGIAN FAQ -->
            <div id="kelola-faq" class="mb-16 scroll-mt-32">
                <div class="mb-6">
                    <h2 class="text-3xl font-black text-slate-900 font-heading tracking-tight">Kelola FAQ</h2>
                    <p class="text-slate-500 font-medium mt-1">Tambahkan pertanyaan yang sering diajukan pelanggan.</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-1">
                        <div class="bg-white p-8 rounded-[2rem] border border-slate-200 shadow-sm">
                            <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-6">Tambah FAQ Baru</h3>
                            <form action="{{ route('admin.faq.store') }}" method="POST" class="space-y-5">
                                @csrf
                                <div>
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-2 block">Pertanyaan</label>
                                    <input type="text" name="question" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-4 focus:ring-blue-100 outline-none transition-all" placeholder="Contoh: Berapa lama pengerjaan?">
                                </div>
                                <div>
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-2 block">Jawaban</label>
                                    <textarea name="answer" required rows="4" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-4 focus:ring-blue-100 outline-none transition-all" placeholder="Tulis jawaban di sini..."></textarea>
                                </div>
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-xl shadow-lg shadow-blue-100 transition-all active:scale-[0.98] uppercase text-[10px] tracking-widest">
                                    Publish FAQ
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200">
                                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Daftar Tanya Jawab</th>
                                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @isset($faqs)
                                        @forelse($faqs as $faq)
                                        <tr class="hover:bg-slate-50/50 transition-colors">
                                            <td class="px-6 py-5">
                                                <div class="font-bold text-slate-900 mb-1 text-sm">{{ $faq->question }}</div>
                                                <div class="text-xs text-slate-500 leading-relaxed">{{ $faq->answer }}</div>
                                            </td>
                                            <td class="px-6 py-5 text-right">
                                                <form action="{{ route('admin.faq.destroy', $faq->id) }}" method="POST" onsubmit="return confirm('Hapus FAQ ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-400 hover:text-red-600 p-2 transition-colors">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="2" class="px-6 py-10 text-center text-slate-400 text-xs italic">Belum ada FAQ yang dibuat.</td>
                                        </tr>
                                        @endforelse
                                    @else
                                        <tr>
                                            <td colspan="2" class="px-6 py-10 text-center text-slate-400 text-xs italic">Data FAQ tidak terdeteksi dari Controller.</td>
                                        </tr>
                                    @endisset
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <footer class="bg-[#0f172a] text-slate-400 py-12 mt-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-8">
                <div class="flex items-center gap-4">
                    <div class="p-2 bg-slate-800 rounded-xl">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Footer" class="w-7 h-7 brightness-125 grayscale opacity-70">
                    </div>
                    <div class="flex flex-col">
                        <span class="text-white font-heading font-bold text-sm tracking-tight uppercase">Dopatech Solution</span>
                        <p class="text-[10px] font-bold tracking-[0.1em] text-slate-500 uppercase mt-0.5">Admin Management System</p>
                    </div>
                </div>

                <div class="flex flex-wrap justify-center gap-8 items-center">
                    <div class="flex items-center gap-2 px-4 py-2 bg-slate-800/50 rounded-full border border-slate-700">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-[10px] font-black text-slate-300 tracking-widest uppercase">Server Operational</span>
                    </div>
                    <div class="h-5 w-[1px] bg-slate-700 hidden md:block"></div>
                    <p class="text-[10px] font-black tracking-[0.2em] uppercase opacity-40">
                        &copy; 2026 DOPATECH. v2.0-stable
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- SCRIPT UNTUK MEMPERBAIKI BREADCRUMB OTOMATIS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sections = ['dashboard', 'order-management', 'kelola-faq'];
            const links = document.querySelectorAll('.breadcrumb-link');

            function updateActiveBreadcrumb() {
                let currentSection = sections[0];
                
                sections.forEach(sectionId => {
                    const section = document.getElementById(sectionId);
                    if (section) {
                        const rect = section.getBoundingClientRect();
                        // Jika bagian atas seksi sudah melewati batas header
                        if (rect.top <= 150) {
                            currentSection = sectionId;
                        }
                    }
                });

                links.forEach(link => {
                    link.classList.remove('text-blue-600');
                    link.classList.add('text-slate-400');
                    if (link.getAttribute('href') === '#' + currentSection) {
                        link.classList.add('text-blue-600');
                        link.classList.remove('text-slate-400');
                    }
                });
            }

            window.addEventListener('scroll', updateActiveBreadcrumb);
            updateActiveBreadcrumb(); // Jalankan saat awal load
        });
    </script>
</body>
</html>