<div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-sm border border-gray-200 mt-6">
    <a href="{{ route('blog.index') }}" wire:navigate class="text-blue-600 hover:underline mb-6 inline-block font-medium">&larr; Kembali ke Daftar Artikel</a>
    
    <h1 class="text-4xl font-extrabold mb-4 text-gray-900">{{ $post->title }}</h1>
    
    <div class="flex items-center text-gray-500 text-sm mb-6 pb-4 border-b">
        <span>Ditulis oleh <strong class="text-gray-700">{{ optional($post->user)->name ?? 'Admin' }}</strong></span>
        <span class="mx-2">•</span>
        <span>{{ $post->created_at->format('d F Y') }}</span>
        
        <!-- INI KODE BARU UNTUK MENAMPILKAN JUMLAH VIEW -->
        <span class="mx-2">•</span>
        <span class="font-semibold text-gray-700">
            {{ number_format($post->views_count) }} {{ Str::plural('view', $post->views_count) }}
        </span>
    </div>

    <!-- Menampilkan Label Kategori dan Tag -->
    <div class="flex flex-wrap items-center gap-4 mb-8">
        <div class="flex gap-2">
            @foreach($post->categories as $cat)
                <a href="{{ route('blog.index', ['category' => $cat->slug]) }}" wire:navigate class="text-xs font-semibold px-3 py-1 rounded-full hover:opacity-80 transition" style="background-color: {{ $cat->color }}20; color: {{ $cat->color }}; border: 1px solid {{ $cat->color }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
        
        @if($post->tags->count() > 0)
            <div class="flex gap-2 border-l-2 border-gray-200 pl-4">
                @foreach($post->tags as $tag)
                    <a href="{{ route('blog.index', ['tag' => $tag->slug]) }}" wire:navigate class="text-xs text-gray-600 bg-gray-100 border border-gray-200 px-3 py-1 rounded-full hover:bg-gray-200 transition">
                        #{{ $tag->name }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Konten Artikel -->
    <div class="prose prose-lg max-w-none text-gray-800 mb-10 pb-10 border-b">
        {!! $post->content !!}
    </div>

    <!-- Komponen Komentar -->
    <livewire:post-comments :post="$post" />

</div>