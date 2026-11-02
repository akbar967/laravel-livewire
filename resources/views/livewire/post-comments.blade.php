<div class="mt-12 border-t border-gray-200 pt-8">
    <h3 class="text-2xl font-bold text-gray-900 mb-6">Komentar ({{ $comments->count() }})</h3>

    <!-- Form Tambah Komentar Utama -->
    @auth
        <form wire:submit="postComment" class="mb-10">
            <textarea wire:model="newComment" rows="3" class="w-full border-gray-300 rounded-lg shadow-xs focus:border-blue-500 focus:ring focus:ring-blue-200 p-3" placeholder="Tulis komentar atau pendapatmu di sini..."></textarea>
            @error('newComment') <span class="text-red-500 text-sm block mt-1">{{ $message }}</span> @enderror
            
            <div class="flex justify-end mt-2">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 font-medium transition cursor-pointer">
                    <span wire:loading.remove wire:target="postComment">Kirim Komentar</span>
                    <span wire:loading wire:target="postComment">Mengirim...</span>
                </button>
            </div>
        </form>
    @else
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 text-center mb-10">
            <p class="text-gray-600 mb-4">Silakan login untuk bergabung dalam diskusi.</p>
            <a href="{{ route('login') }}" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 inline-block font-medium transition" wire:navigate>Login Sekarang</a>
        </div>
    @endauth

    <!-- Daftar Komentar -->
    <div class="space-y-6">
        @forelse($comments as $comment)
            <!-- Komentar Utama -->
            <div class="bg-white p-5 rounded-lg border border-gray-200 shadow-xs" wire:key="comment-{{ $comment->id }}">
                <div class="flex gap-4">
                    <!-- Avatar menggunakan UI-Avatars -->
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($comment->user->name) }}&background=random" alt="{{ $comment->user->name }}" class="w-10 h-10 rounded-full flex-shrink-0">
                    
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-1">
                            <h4 class="font-bold text-gray-900">{{ $comment->user->name }}</h4>
                            <div class="flex items-center gap-3">
                                <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                @if(auth()->check() && (auth()->id() === $comment->user_id || auth()->user()->hasRole('admin')))
                                    <button wire:click="deleteComment({{ $comment->id }})" wire:confirm="Hapus komentar ini?" class="text-xs text-red-500 hover:text-red-700">
                                        Hapus
                                    </button>
                                @endif
                            </div>
                        </div>
                        <p class="text-gray-700 mb-3">{{ $comment->content }}</p>
                        
                        <!-- Tombol Reply -->
                        @auth
                            <button wire:click="startReply({{ $comment->id }})" class="text-sm text-blue-600 hover:underline font-medium cursor-pointer">
                                Balas
                            </button>
                        @endauth

                        <!-- Form Balasan (MUNCUL JIKA TOMBOL BALAS DIKLIK) -->
                        @if($replyingTo === $comment->id)
                            <form wire:submit="postReply" class="mt-4 flex flex-col gap-2">
                                <textarea wire:model="replyContent" rows="2" class="w-full border-gray-300 rounded-lg shadow-xs p-3 text-sm focus:border-blue-500 focus:ring focus:ring-blue-200" placeholder="Tulis balasanmu..."></textarea>
                                @error('replyContent') <span class="text-red-500 text-xs block">{{ $message }}</span> @enderror
                                <div class="flex justify-end gap-2">
                                    <button type="button" wire:click="cancelReply" class="px-4 py-2 text-sm bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 cursor-pointer">Batal</button>
                                    <button type="submit" class="px-4 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer">
                                        <span wire:loading.remove wire:target="postReply">Kirim Balasan</span>
                                        <span wire:loading wire:target="postReply">Mengirim...</span>
                                    </button>
                                </div>
                            </form>
                        @endif

                        <!-- Nested Replies (Daftar Balasan di Bawah Komentar Utama) -->
                        @if($comment->replies->count() > 0)
                            <div class="mt-6 space-y-4 pl-4 border-l-2 border-gray-200">
                                @foreach($comment->replies as $reply)
                                    <div class="flex gap-3" wire:key="reply-{{ $reply->id }}">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($reply->user->name) }}&background=random" alt="{{ $reply->user->name }}" class="w-8 h-8 rounded-full flex-shrink-0">
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between mb-1">
                                                <h5 class="font-bold text-sm text-gray-900">{{ $reply->user->name }}</h5>
                                                <div class="flex items-center gap-2">
                                                    <span class="text-xs text-gray-500">{{ $reply->created_at->diffForHumans() }}</span>
                                                    @if(auth()->check() && (auth()->id() === $reply->user_id || auth()->user()->hasRole('admin')))
                                                        <button wire:click="deleteComment({{ $reply->id }})" wire:confirm="Hapus balasan ini?" class="text-xs text-red-500 hover:text-red-700">
                                                            Hapus
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                            <p class="text-sm text-gray-700">{{ $reply->content }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-center py-6">Belum ada komentar. Jadilah yang pertama memberikan pendapat!</p>
        @endforelse
    </div>
</div>

