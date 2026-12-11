<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan QR Aset - SIMANTIK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Import Library Kamera QR --}}
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-center p-4">

    <div class="bg-white p-6 rounded-2xl shadow-xl w-full max-w-md text-center">
        <h2 class="text-2xl font-bold text-[#0B2A6F] mb-2">Scan QR Aset</h2>
        <p class="text-sm text-gray-500 mb-6">Arahkan kamera ke label QR Code pada aset.</p>

        {{-- Kotak Tempat Kamera Muncul --}}
        <div id="reader" class="w-full mx-auto rounded-lg overflow-hidden border-2 border-blue-200"></div>

        <a href="/aset" class="mt-6 inline-block px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-semibold transition">
            Kembali
        </a>
    </div>

    <script>
        // Fungsi ketika QR berhasil terbaca
        function onScanSuccess(decodedText, decodedResult) {
            // 1. Matikan kamera agar tidak scan berkali-kali
            html5QrcodeScanner.clear();
            
            // 2. Beri efek suara atau alert (opsional)
            alert("Aset ditemukan! Mengalihkan ke detail...");

            // 3. Otomatis pindah ke halaman URL yang ada di dalam QR Code
            // Asumsinya QR Code berisi link seperti: http://127.0.0.1:8000/aset/1
            window.location.href = decodedText;
        }

        // Fungsi jika kamera gagal membaca (dibiarkan kosong agar terus mencoba mencari QR)
        function onScanFailure(error) {
            // console.warn(`Code scan error = ${error}`);
        }

        // Konfigurasi Kamera (Kotak Scanner)
        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader",
            { 
                fps: 10, 
                qrbox: { width: 250, height: 250 },
                aspectRatio: 1.0
            },
            /* verbose= */ false
        );
        
        // Nyalakan Kamera
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    </script>
</body>
</html>