<div class="bg-blue-50 dark:bg-zinc-900 border border-blue-100 dark:border-zinc-700 rounded-xl p-8 my-10 text-center shadow-xs">
    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Berlangganan Artikel Baru</h3>
    <p class="text-gray-600 dark:text-gray-400 mb-6 text-sm">Dapatkan pemberitahuan langsung ke emailmu setiap kali kami menerbitkan artikel baru.</p>

    <!-- Jika berhasil subscribe, tampilkan pesan sukses -->
    @if($isSubscribed)
        <div class="bg-green-100 text-green-800 dark:bg-green-950/50 dark:text-green-300 p-4 rounded-lg font-medium max-w-md mx-auto text-sm">
            🎉 Terima kasih! Kamu telah berhasil berlangganan.
        </div>
    <!-- Jika belum, tampilkan form input email -->
    @else
        <form wire:submit="subscribe" class="max-w-md mx-auto flex flex-col sm:flex-row gap-3">
            <div class="flex-1 text-left">
                <input type="email" wire:model="email" placeholder="Masukkan alamat emailmu..." 
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white focus:ring-blue-500 focus:border-blue-500 shadow-xs text-sm">
                @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <button type="submit" 
                class="bg-blue-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-700 shadow-xs transition text-sm cursor-pointer whitespace-nowrap">
                <span wire:loading.remove wire:target="subscribe">Subscribe</span>
                <span wire:loading wire:target="subscribe">Memproses...</span>
            </button>
        </form>
    @endif
</div>

