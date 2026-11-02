<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berhenti Berlangganan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200 text-center max-w-md">
        <div class="text-green-500 text-5xl mb-4">✅</div>
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Berhasil Unsubscribe</h1>
        <p class="text-gray-600 mb-6">Kamu telah berhasil berhenti berlangganan. Kami tidak akan mengirimkan email notifikasi lagi ke alamat emailmu.</p>
        <a href="{{ url('/') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition">
            Kembali ke Beranda
        </a>
    </div>
</body>
</html>