<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
    
    <!-- Bagian Kiri: Sidebar Filter -->
    <aside class="lg:col-span-1 space-y-6">
        <!-- Kolom Cari -->
        <div>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari artikel..." class="w-full p-3 border border-gray-300 rounded-lg shadow-sm">
        </div>

        <!-- Daftar Kategori -->
        <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-200">
            <h3 class="font-bold text-lg mb-4 text-gray-800">Kategori</h3>
            <ul class="space-y-2">
                @foreach($categories as $cat)
                    <li>
                        <!-- $set('category', 'slug') akan otomatis memicu filter kategori di Livewire -->
                        <button wire:click="$set('category', '{{ $cat->slug }}')" class="flex items-center justify-between w-full text-left {{ $category === $cat->slug ? 'text-blue-600 font-bold' : 'text-gray-600 hover:text-blue-600' }}">
                            <span class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full" style="background-color: {{ $cat->color }}"></span>
                                {{ $cat->name }}
                            </span>
                            <span class="bg-gray-100 text-gray-500 text-xs px-2 py-1 rounded-full">{{ $cat->posts_count }}</span>
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Daftar Tag -->
        <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-200">
            <h3 class="font-bold text-lg mb-4 text-gray-800">Tags</h3>
            <div class="flex flex-wrap gap-2">
                @foreach($tags as $t)
                    <button wire:click="$set('tag', '{{ $t->slug }}')" class="px-3 py-1 text-sm rounded-full border {{ $tag === $t->slug ? 'bg-blue-600 text-white border-blue-600' : 'bg-gray-50 text-gray-600 border-gray-200 hover:bg-gray-200' }}">
                        {{ $t->name }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Tombol Reset -->
        @if($search || $category || $tag)
            <button wire:click="clearFilters" class="w-full bg-red-50 text-red-600 font-medium py-2 rounded-lg hover:bg-red-100 transition">
                Hapus Filter
            </button>
        @endif
    </aside>

    <!-- Bagian Kanan: Grid Artikel -->
    <div class="lg:col-span-3">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($posts as $post)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 flex flex-col hover:shadow-md transition">
                    
                    <!-- Label Kategori di Atas Judul -->
                    <div class="flex gap-2 mb-3">
                        @foreach($post->categories as $cat)
                            <span class="text-xs font-semibold px-2 py-1 rounded-full" style="background-color: {{ $cat->color }}20; color: {{ $cat->color }}">
                                {{ $cat->name }}
                            </span>
                        @endforeach
                    </div>
                    
                    <h2 class="text-xl font-bold mb-2 line-clamp-2">
                        <a href="{{ route('blog.show', $post->slug) }}" wire:navigate class="hover:text-blue-600">{{ $post->title }}</a>
                    </h2>
                    
                    <p class="text-gray-500 text-xs mb-4">Oleh {{ optional($post->user)->name ?? 'Admin' }}</p>
                    <div class="text-gray-700 text-sm line-clamp-3 mb-4 flex-grow">{!! strip_tags($post->content) !!}</div>
                    
                    <a href="{{ route('blog.show', $post->slug) }}" wire:navigate class="inline-block mt-auto text-blue-600 text-sm font-semibold hover:underline">Baca selengkapnya &rarr;</a>
                </div>
            @empty
                <div class="col-span-2 text-center text-gray-500 py-16 border-2 border-dashed rounded-lg bg-white">
                    Tidak ada artikel yang cocok dengan filter yang kamu pilih.
                </div>
            @endforelse
        </div>
<!-- Komponen Form Berlangganan -->
        <livewire:subscribe-form />
        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    </div>
</div>

