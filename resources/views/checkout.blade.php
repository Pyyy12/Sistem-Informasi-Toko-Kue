<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran | Golden Bakery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    
    <script type="text/javascript"
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #0f0f0f; }
        .font-serif { font-family: 'Playfair Display', serif; }
        .gold-gradient { background: linear-gradient(135deg, #D4AF37 0%, #F5E08B 50%, #B8860B 100%); }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6">

    <div class="max-w-md w-full bg-white rounded-3xl shadow-[0_20px_50px_rgba(212,175,55,0.3)] overflow-hidden border-t-8 border-[#D4AF37]">
        <div class="p-8 text-center border-b border-gray-100">
            <h1 class="text-2xl font-serif font-bold text-[#D4AF37] tracking-widest uppercase">Konfirmasi Pesanan</h1>
            <p class="text-gray-400 text-xs mt-2 italic">Hampir Selesai! Segera selesaikan kemewahan ini.</p>
        </div>

        <div class="p-8 space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-gray-500 text-sm uppercase font-semibold">Nomor Invoice</span>
                <span class="font-mono font-bold text-gray-800">{{ $order->number }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-500 text-sm uppercase font-semibold">Pelanggan</span>
                <span class="text-gray-800 font-semibold">{{ $order->customer_name }}</span>
            </div>
            <hr class="border-dashed border-gray-200">
            <div class="flex justify-between items-center pt-2">
                <span class="text-gray-800 font-bold uppercase tracking-widest">Total Bayar</span>
                <span class="text-2xl font-bold text-[#D4AF37]">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="p-8 bg-gray-50">
            <button id="pay-button" class="w-full gold-gradient text-black font-bold py-4 rounded-2xl shadow-lg hover:scale-105 transition-all duration-300 uppercase tracking-widest">
                Bayar Sekarang
            </button>
            
            <p class="text-[10px] text-center text-gray-400 mt-4 uppercase tracking-tighter">
                Secure Payment Powered by Midtrans
            </p>
        </div>
    </div>

    <script type="text/javascript">
        var payButton = document.getElementById('pay-button');
        payButton.addEventListener('click', function () {
            // snapToken diambil dari controller yang dikirim ke view
            window.snap.pay('{{ $snapToken }}', {
                onSuccess: function(result) {
                    /* Anda bisa arahkan ke halaman sukses */
                    alert("Pembayaran Berhasil! Terima kasih."); 
                    window.location.href = "/";
                },
                onPending: function(result) {
                    /* Anda bisa arahkan ke halaman menunggu */
                    alert("Menunggu Pembayaran..."); 
                    console.log(result);
                },
                onError: function(result) {
                    /* Anda bisa arahkan ke halaman gagal */
                    alert("Pembayaran Gagal!"); 
                    console.log(result);
                },
                onClose: function() {
                    /* Jika user menutup popup tanpa bayar */
                    alert('Anda menutup popup sebelum menyelesaikan pembayaran');
                }
            });
        });
    </script>
</body>
</html>