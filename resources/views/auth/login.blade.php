<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Golden Bakery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#0f0f0f] flex items-center justify-center h-screen px-4">
    
    <div class="bg-white p-8 rounded-2xl shadow-[0_20px_50px_rgba(212,175,55,0.2)] w-full max-w-md border-t-[10px] border-[#D4AF37] relative overflow-hidden">
        
        <div class="absolute top-0 right-0 w-24 h-24 bg-[#D4AF37] opacity-10 rounded-bl-full"></div>

        <div class="text-center mb-10">
            <h1 class="text-3xl font-serif font-bold text-[#D4AF37] tracking-widest">GOLDEN BAKERY</h1>
            <p class="text-gray-400 text-xs mt-2 uppercase tracking-[0.2em] font-semibold">Administrator Portal</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-600 p-3 mb-6 text-sm rounded flex items-center animate-shake">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1 tracking-widest">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" 
                    class="w-full border-b-2 border-gray-100 focus:border-[#D4AF37] outline-none py-2 transition-all duration-300 text-gray-700 placeholder-gray-300" 
                    placeholder="admin@goldenbaking.com" required>
            </div>
            
            <div class="mb-8">
                <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1 tracking-widest">Password</label>
                <input type="password" name="password" 
                    class="w-full border-b-2 border-gray-100 focus:border-[#D4AF37] outline-none py-2 transition-all duration-300 text-gray-700 placeholder-gray-300" 
                    placeholder="••••••••" required>
            </div>

            <button type="submit" class="w-full bg-black text-[#D4AF37] font-bold py-4 rounded-xl hover:bg-gray-800 shadow-xl transition-all duration-300 transform hover:-translate-y-1 uppercase tracking-widest text-xs">
                Sign In
            </button>
        </form>

        <div class="mt-8 text-center">
            <a href="/" class="text-gray-400 text-[10px] hover:text-[#D4AF37] transition-all uppercase tracking-widest">
                ← Kembali ke Halaman Utama
            </a>
        </div>
    </div>

    <script>
        // Notifikasi saat Logout Berhasil
        @if(session('logout_success'))
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: 'success',
                title: 'Logout Berhasil',
                text: "{{ session('logout_success') }}",
                iconColor: '#D4AF37',
                background: '#fff'
            });
        @endif
    </script>

    <style>
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        .animate-shake { animation: shake 0.3s ease-in-out; }
    </style>
</body>
</html>