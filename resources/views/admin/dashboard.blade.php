<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Golden Bakery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    
    <nav class="bg-black text-[#D4AF37] px-8 py-4 flex justify-between items-center shadow-lg">
        <h1 class="text-2xl font-bold tracking-widest uppercase">GOLDEN BAKERY <span class="text-white text-sm font-light">| ADMIN</span></h1>
        <div class="flex items-center gap-4">
            <span class="text-white uppercase text-xs font-semibold tracking-wider italic">Welcome, {{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" id="logout-form">
                @csrf
                <button type="submit" class="bg-[#D4AF37] text-black px-6 py-1.5 rounded-full text-sm font-bold hover:bg-white hover:text-[#D4AF37] transition-all duration-300 shadow-md transform hover:scale-105">
                    LOGOUT
                </button>
            </form>
        </div>
    </nav>

    <div class="p-8 max-w-7xl mx-auto">
        
        @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 shadow-sm flex justify-between items-center">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-green-900 font-bold">&times;</button>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 sticky top-8">
                    <h2 class="text-xl font-bold mb-6 text-gray-800 border-b pb-2">Tambah Koleksi Kue</h2>
                    <form action="{{ route('admin.cake.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1 tracking-widest">NAMA KUE</label>
                            <input type="text" name="name" class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-[#D4AF37] outline-none transition" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1 tracking-widest">HARGA (Rp)</label>
                            <input type="number" name="price" class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-[#D4AF37] outline-none transition" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1 tracking-widest">DESKRIPSI</label>
                            <textarea name="description" rows="3" class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-[#D4AF37] outline-none transition" required></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1 tracking-widest">FOTO KUE</label>
                            <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#D4AF37] file:text-black hover:file:bg-black hover:file:text-[#D4AF37] transition cursor-pointer" required>
                        </div>
                        <button type="submit" class="w-full bg-black text-[#D4AF37] py-3 rounded-lg font-bold hover:bg-gray-800 transition shadow-lg transform active:scale-95 uppercase tracking-widest">
                            PUBLIKASIKAN KUE
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-8">
                
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-[#D4AF37] p-4 flex justify-between items-center">
                        <h2 class="text-black font-bold flex items-center gap-2 tracking-wide uppercase">
                            <span>🛒</span> Monitoring Pesanan
                        </h2>
                        <span class="bg-black text-[#D4AF37] text-[10px] px-2 py-1 rounded-full font-bold">LIVE UPDATES</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50 text-gray-600 text-[10px] uppercase tracking-widest">
                                <tr>
                                    <th class="p-4 border-b">Invoice</th>
                                    <th class="p-4 border-b">Pelanggan</th>
                                    <th class="p-4 border-b">Total</th>
                                    <th class="p-4 border-b text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($orders as $order)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="p-4 font-mono font-bold text-sm text-blue-600 underline">{{ $order->number }}</td>
                                    <td class="p-4 text-gray-700 font-semibold">{{ $order->customer_name }}</td>
                                    <td class="p-4 font-bold text-gray-900 italic">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td class="p-4 text-center">
                                        @if($order->status == 'success')
                                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-[10px] font-bold uppercase border border-green-200">Success</span>
                                        @else
                                            <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-[10px] font-bold uppercase border border-amber-200">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="p-12 text-center text-gray-400 italic">Belum ada pesanan yang masuk ke sistem.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-bold mb-6 text-gray-800 border-b pb-2 italic tracking-wide">Katalog Kue Aktif</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-6">
                        @foreach($cakes as $cake)
                        <div class="group relative border rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                            <img src="{{ asset('storage/' . $cake->image) }}" class="w-full h-40 object-cover group-hover:scale-110 transition duration-500">
                            <div class="p-3 bg-white relative z-10">
                                <h4 class="text-xs font-bold truncate uppercase tracking-tighter">{{ $cake->name }}</h4>
                                <p class="text-[11px] text-[#B8860B] font-bold italic text-right mt-1">Rp {{ number_format($cake->price, 0, ',', '.') }}</p>
                            </div>
                            <form action="{{ route('admin.cake.destroy', $cake->id) }}" method="POST" class="absolute top-2 right-2 z-20">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDelete(this.form)" class="bg-red-500 text-white p-2 rounded-full shadow-lg opacity-0 group-hover:opacity-100 transition duration-300 hover:bg-red-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        // Notifikasi Login Berhasil
        @if(session('login_success'))
            Swal.fire({
                icon: 'success',
                title: 'Login Berhasil!',
                text: "{{ session('login_success') }}",
                confirmButtonColor: '#D4AF37',
                iconColor: '#D4AF37',
                background: '#fff',
                timer: 3000
            });
        @endif

        // Konfirmasi Hapus Kue
        function confirmDelete(form) {
            Swal.fire({
                title: 'Hapus Kue?',
                text: "Kue yang dihapus tidak dapat dikembalikan ke katalog!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#000',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>

</body>
</html>