<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Blog' }} - MyBlog</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 font-sans">
    <!-- Navbar -->
    <nav class="bg-white shadow p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="/blog" class="text-2xl font-extrabold text-blue-600">MyBlog</a>
            <div class="flex gap-4">
                <a href="/blog" wire:navigate class="font-medium text-gray-600 hover:text-blue-600">Home</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="font-medium text-gray-600 hover:text-blue-600">Admin Panel</a>
                @else
                    <a href="{{ route('login') }}" class="font-medium text-gray-600 hover:text-blue-600">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="max-w-7xl mx-auto py-10 px-4">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-white text-center p-6 mt-10 border-t">
        <p class="text-sm text-gray-500">&copy; {{ date('Y') }} MyBlog. All rights reserved.</p>
    </footer>
</body>
</html>