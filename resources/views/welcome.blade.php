<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Golden Bakery | Premium Cake Selection</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        .gold-gradient { background: linear-gradient(135deg, #D4AF37 0%, #F5E08B 50%, #B8860B 100%); }
        .gold-text { color: #D4AF37; }
    </style>
</head>
<body class="bg-[#0f0f0f] text-white">

    <nav class="flex justify-between items-center px-10 py-6 border-b border-gray-800 sticky top-0 bg-[#0f0f0f] z-50">
        <div class="text-2xl font-serif font-bold tracking-widest gold-text">GOLDEN BAKERY</div>
        <div class="space-x-8 text-sm uppercase tracking-widest hidden md:block">
            <a href="#" class="hover:text-[#D4AF37] transition">Home</a>
            <a href="#katalog" class="hover:text-[#D4AF37] transition">Catalog</a>
            <a href="/login" class="border border-[#D4AF37] px-4 py-2 rounded text-[#D4AF37] hover:bg-[#D4AF37] hover:text-black transition">Admin</a>
        </div>
    </nav>

    <header class="relative h-[70vh] flex items-center justify-center text-center px-4 overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-60 z-10"></div>
        <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&q=80&w=1600" class="absolute inset-0 w-full h-full object-cover" alt="Hero Cake">
        
        <div class="relative z-20 max-w-3xl">
            <h2 class="gold-text text-xl mb-4 tracking-[0.3em] uppercase">Handcrafted with Love</h2>
            <h1 class="text-5xl md:text-7xl font-serif mb-6 italic">Rasakan Kemewahan di Setiap Gigitan</h1>
            <a href="#katalog" class="gold-gradient text-black px-10 py-4 font-bold rounded-full hover:scale-105 transition-transform inline-block shadow-lg">LIHAT KATALOG</a>
        </div>
    </header>

    <section id="katalog" class="py-20 px-6 max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-serif italic mb-2">Exclusive Collection</h2>
            <div class="h-1 w-24 gold-gradient mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12">
            @forelse($cakes as $cake)
            <div class="group bg-[#1a1a1a] rounded-2xl overflow-hidden border border-gray-800 hover:border-[#D4AF37] transition-all duration-500 shadow-2xl">
                <div class="h-80 overflow-hidden relative">
                    <img src="{{ asset('storage/' . $cake->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="{{ $cake->name }}">
                    <div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-black to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                        <p class="text-sm italic text-gray-300">{{ $cake->description }}</p>
                    </div>
                </div>

                <div class="p-8 text-center">
                    <h3 class="text-2xl font-serif mb-2">{{ $cake->name }}</h3>
                    <p class="gold-text text-xl font-bold mb-6">Rp {{ number_format($cake->price, 0, ',', '.') }}</p>
                    
                    <form action="{{ route('checkout') }}" method="POST">
                        @csrf
                        <input type="hidden" name="cake_id" value="{{ $cake->id }}">
                        <button type="submit" class="w-full border border-[#D4AF37] gold-text py-3 rounded-xl hover:bg-[#D4AF37] hover:text-black font-bold transition-all uppercase tracking-widest text-sm">
                            Pesan Sekarang
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-20 text-gray-500 italic">
                Maaf, koleksi kue belum tersedia saat ini.
            </div>
            @endforelse
        </div>
    </section>

    <footer class="bg-black py-10 border-t border-gray-900 text-center text-gray-500 text-sm">
        <p>&copy; 2024 Golden Bakery. Premium Ingredients, Royal Experience.</p>
    </footer>

</body>
</html>