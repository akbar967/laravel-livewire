<?php

use App\Models\Comment;
use App\Models\Post;
use App\Models\PostView;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.app')] #[Title('Dashboard Analytics')] class extends Component {
    public function with(): array
    {
        $labels = [];
        $chartData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('d M');
            $chartData[] = PostView::whereDate('viewed_at', $date->toDateString())->count();
        }

        return [
            'totalPosts' => Post::count(),
            'totalViews' => Post::sum('views_count') ?? 0,
            'totalComments' => Comment::count(),
            'totalUsers' => User::count(),
            'popularPosts' => Post::orderByDesc('views_count')->take(5)->get(),
            'labels' => $labels,
            'chartData' => $chartData,
        ];
    }
};
?>

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-2">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Dashboard Analytics</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Ringkasan performa dan metrik blog Anda</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('blog.index') }}" target="_blank" class="bg-gray-100 hover:bg-gray-200 text-gray-800 dark:bg-zinc-800 dark:text-gray-200 dark:hover:bg-zinc-700 px-4 py-2 rounded-lg font-medium shadow-xs text-sm transition">
                Lihat Blog ↗
            </a>
            <a href="{{ route('posts.index') }}" wire:navigate class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium shadow-xs text-sm transition">
                Kelola Artikel
            </a>
        </div>
    </div>

    <!-- Livewire 4 Island: Optimalisasi agar bagian metrik ini di-render cepat -->
    @island
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl shadow-xs border border-gray-200 dark:border-zinc-700">
            <h3 class="text-gray-500 dark:text-gray-400 text-xs font-semibold uppercase tracking-wider">Total Artikel</h3>
            <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ number_format($totalPosts) }}</p>
        </div>
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl shadow-xs border border-gray-200 dark:border-zinc-700">
            <h3 class="text-gray-500 dark:text-gray-400 text-xs font-semibold uppercase tracking-wider">Total Views</h3>
            <p class="text-3xl font-bold text-green-600 dark:text-green-400 mt-2">{{ number_format($totalViews) }}</p>
        </div>
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl shadow-xs border border-gray-200 dark:border-zinc-700">
            <h3 class="text-gray-500 dark:text-gray-400 text-xs font-semibold uppercase tracking-wider">Total Komentar</h3>
            <p class="text-3xl font-bold text-blue-600 dark:text-blue-400 mt-2">{{ number_format($totalComments) }}</p>
        </div>
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl shadow-xs border border-gray-200 dark:border-zinc-700">
            <h3 class="text-gray-500 dark:text-gray-400 text-xs font-semibold uppercase tracking-wider">Total Pengguna</h3>
            <p class="text-3xl font-bold text-purple-600 dark:text-purple-400 mt-2">{{ number_format($totalUsers) }}</p>
        </div>
    </div>
    @endisland

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
        <!-- Grafik Tren Views 7 Hari -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl shadow-xs border border-gray-200 dark:border-zinc-700">
            <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">Tren Views (7 Hari Terakhir)</h3>
            
            <div class="relative h-64 w-full">
                <canvas id="viewsChart"></canvas>
            </div>
            
            <div id="viewsChartData" class="hidden" 
                 data-labels="{{ json_encode($labels) }}" 
                 data-counts="{{ json_encode($chartData) }}">
            </div>
        </div>

        <!-- Bagian Artikel Terpopuler -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-xl shadow-xs border border-gray-200 dark:border-zinc-700">
            <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">Artikel Terpopuler</h3>
            <ul class="space-y-3">
                @forelse($popularPosts as $post)
                    <li class="flex justify-between items-center border-b border-gray-100 dark:border-zinc-800 pb-3">
                        <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="font-medium text-gray-800 dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400 truncate mr-4 transition text-sm">
                            {{ $post->title }}
                        </a>
                        <span class="text-xs font-semibold bg-green-50 text-green-700 dark:bg-green-950/50 dark:text-green-300 py-1 px-3 rounded-full whitespace-nowrap">
                            {{ number_format($post->views_count) }} views
                        </span>
                    </li>
                @empty
                    <li class="text-gray-500 dark:text-gray-400 text-sm italic py-4 text-center">Belum ada data artikel.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <!-- Script Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function renderViewsChart() {
            const chartDataEl = document.getElementById('viewsChartData');
            if (!chartDataEl) return;

            const labels = JSON.parse(chartDataEl.dataset.labels || '[]');
            const counts = JSON.parse(chartDataEl.dataset.counts || '[]');
            const canvas = document.getElementById('viewsChart');
            if (!canvas) return;

            // Destroy previous chart instance if exists
            if (window._viewsChartInstance) {
                window._viewsChartInstance.destroy();
            }

            const ctx = canvas.getContext('2d');
            window._viewsChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Views',
                        data: counts,
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { 
                        y: { 
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        } 
                    }
                }
            });
        }

        document.addEventListener('livewire:navigated', renderViewsChart);
        document.addEventListener('DOMContentLoaded', renderViewsChart);
    </script>
</div>

