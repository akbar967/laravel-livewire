<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts.app')] class extends Component {
    use WithFileUploads;

    public Post $post;

    #[Validate('required|string|min:3|max:255')]
    public string $title = '';

    #[Validate('nullable|string|max:500')]
    public string $excerpt = '';

    #[Validate('required|string|min:5')]
    public string $content = '';

    #[Validate('nullable|image|max:2048')]
    public $featured_image;

    public ?string $existing_image = null;

    #[Validate('required|in:draft,published,archived')]
    public string $status = 'draft';

    public array $selectedCategories = [];

    public array $selectedTags = [];

    public function mount(Post $post): void
    {
        // Authorization: Admin or author of post
        if (
            !auth()->user()->hasRole('admin')
            && !auth()->user()->can('edit all posts')
            && $post->user_id !== auth()->id()
        ) {
            abort(403);
        }

        $this->post = $post;
        $this->title = $post->title;
        $this->excerpt = $post->excerpt ?? '';
        $this->content = $post->content;
        $this->status = $post->status;
        $this->existing_image = $post->featured_image;
        $this->selectedCategories = $post->categories()->pluck('categories.id')->toArray();
        $this->selectedTags = $post->tags()->pluck('tags.id')->toArray();
    }

    public function with(): array
    {
        return [
            'categories' => Category::all(),
            'tags' => Tag::all(),
        ];
    }

    public function update()
    {
        $this->validate();

        $this->post->title = $this->title;
        $this->post->excerpt = $this->excerpt ?: Str::limit(strip_tags($this->content), 150);
        $this->post->content = $this->content;
        $this->post->status = $this->status;

        if ($this->featured_image) {
            if ($this->post->featured_image) {
                Storage::disk('public')->delete($this->post->featured_image);
            }
            $this->post->featured_image = $this->featured_image->store('posts', 'public');
        }

        if ($this->status === 'published' && !$this->post->published_at) {
            $this->post->published_at = now();
        }

        $this->post->save();

        $this->post->categories()->sync($this->selectedCategories);
        $this->post->tags()->sync($this->selectedTags);

        session()->flash('success', 'Post updated successfully!');

        return redirect()->route('posts.index');
    }
};
?>

<div>
    <!-- Trix Editor Assets -->
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    <style>
        trix-editor { min-height: 250px !important; }
        .dark trix-editor { background-color: #27272a; color: #fff; border-color: #3f3f46; }
        .dark trix-toolbar .trix-button { background-color: #3f3f46; color: #fff; border-color: #52525b; }
    </style>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Post</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Update article details and taxonomy</p>
        </div>

        <a href="{{ route('posts.index') }}"
            class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-zinc-800 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-zinc-700 transition"
            wire:navigate>
            Back to Posts
        </a>
    </div>

    <form wire:submit="update" class="bg-white dark:bg-zinc-900 p-6 rounded-lg shadow-xs border border-gray-200 dark:border-zinc-700 space-y-6">
        <!-- Title -->
        <div>
            <label for="title" class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-1">
                Title <span class="text-red-500">*</span>
            </label>
            <input type="text" id="title" wire:model="title"
                class="w-full rounded-md border-gray-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white shadow-xs focus:border-indigo-500 focus:ring-indigo-500 text-sm p-2.5">
            @error('title') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Excerpt -->
        <div>
            <label for="excerpt" class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-1">
                Excerpt (Ringkasan)
            </label>
            <textarea id="excerpt" wire:model="excerpt" rows="2"
                class="w-full rounded-md border-gray-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white shadow-xs focus:border-indigo-500 focus:ring-indigo-500 text-sm p-2.5"></textarea>
            @error('excerpt') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Content (Trix Editor) -->
        <div>
            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-1">
                Content <span class="text-red-500">*</span>
            </label>
            <div wire:ignore>
                <input id="x-content" type="hidden" wire:model="content" value="{{ $content }}">
                <trix-editor input="x-content"
                    class="rounded-md border-gray-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white shadow-xs min-h-[250px] p-3"
                    x-data
                    x-on:trix-change="$wire.content = $event.target.value">
                </trix-editor>
            </div>
            @error('content') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Featured Image -->
        <div>
            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-1">Featured Image</label>
            @if ($existing_image && !$featured_image)
                <div class="mb-3">
                    <span class="text-xs text-gray-500 block mb-1">Gambar saat ini:</span>
                    <img src="{{ Storage::url($existing_image) }}" class="h-32 rounded-md object-cover border border-gray-200">
                </div>
            @endif

            <input type="file" wire:model="featured_image" accept="image/*"
                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-zinc-800 dark:file:text-indigo-400">
            <div wire:loading wire:target="featured_image" class="text-xs text-indigo-600 mt-1">Mengupload gambar...</div>
            @if ($featured_image)
                <div class="mt-2">
                    <span class="text-xs text-gray-500 block mb-1">Gambar baru:</span>
                    <img src="{{ $featured_image->temporaryUrl() }}" class="h-32 rounded-md object-cover border border-gray-200">
                </div>
            @endif
            @error('featured_image') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Categories & Tags Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Categories -->
            <div>
                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-2">Categories</label>
                <div class="max-h-48 overflow-y-auto border border-gray-200 dark:border-zinc-700 rounded-md p-3 space-y-2 dark:bg-zinc-800">
                    @foreach($categories as $cat)
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" wire:model="selectedCategories" value="{{ $cat->id }}"
                                class="rounded border-gray-300 text-blue-600 shadow-xs focus:ring-blue-500">
                            <span class="w-3 h-3 rounded-full" style="background-color: {{ $cat->color }}"></span>
                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ $cat->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Tags -->
            <div>
                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-2">Tags</label>
                <div class="max-h-48 overflow-y-auto border border-gray-200 dark:border-zinc-700 rounded-md p-3 space-y-2 dark:bg-zinc-800">
                    @foreach($tags as $t)
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" wire:model="selectedTags" value="{{ $t->id }}"
                                class="rounded border-gray-300 text-blue-600 shadow-xs focus:ring-blue-500">
                            <span class="text-sm text-gray-700 dark:text-gray-300">#{{ $t->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Status -->
        <div>
            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-1">Status</label>
            <select wire:model="status" class="w-full sm:w-60 rounded-md border-gray-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white shadow-xs focus:border-indigo-500 focus:ring-indigo-500 text-sm p-2.5">
                <option value="draft">Draft</option>
                <option value="published">Published</option>
                <option value="archived">Archived</option>
            </select>
            @error('status') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Submit Buttons -->
        <div class="pt-4 flex items-center justify-end gap-3 border-t border-gray-200 dark:border-zinc-700">
            <a href="{{ route('posts.index') }}"
                class="px-4 py-2 border border-gray-300 dark:border-zinc-700 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-zinc-800"
                wire:navigate>
                Batal
            </a>
            <button type="submit"
                class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs uppercase tracking-widest rounded-md shadow-xs transition cursor-pointer">
                <span wire:loading.remove wire:target="update">Perbarui Artikel</span>
                <span wire:loading wire:target="update">Memperbarui...</span>
            </button>
        </div>
    </form>
</div>
