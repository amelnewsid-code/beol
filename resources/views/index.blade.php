@extends('layouts.app')

@section('title', 'BeOL - Berita Online Terpercaya')
@section('meta_description', 'BeOL adalah portal berita online terpercaya dengan informasi terkini seputar Politik, Nasional, International, Regional, Finance, Bisnis, Sosial, dan Metafisika')

@section('content')
<main class="container mx-auto px-4 py-8">
    <!-- Trending Slider Section -->
    <section class="mb-12">
        <div class="flex items-center gap-2 mb-6">
            <i class="bi bi-fire text-red-600 text-2xl"></i>
            <h2 class="text-2xl font-bold text-gray-900">Trending Hari Ini</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            @foreach($trendingArticles->take(3) as $article)
                <a href="{{ route('articles.show', $article->slug) }}" class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="relative pb-60">
                        <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black to-transparent"></div>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                        <span class="inline-block bg-red-600 px-2 py-1 rounded text-xs font-bold mb-2">
                            <i class="bi bi-arrow-up"></i> TRENDING
                        </span>
                        <h3 class="font-bold text-lg line-clamp-2">{{ $article->title }}</h3>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Featured News -->
    <section class="mb-12">
        <div class="flex items-center gap-2 mb-6">
            <i class="bi bi-star-fill text-yellow-500 text-2xl"></i>
            <h2 class="text-2xl font-bold text-gray-900">Pilihan Editor</h2>
        </div>

        @if($featuredArticle)
            <a href="{{ route('articles.show', $featuredArticle->slug) }}" class="block group relative overflow-hidden rounded-lg shadow-lg mb-8 hover:shadow-xl transition">
                <div class="relative h-96">
                    <img src="{{ asset('storage/' . $featuredArticle->featured_image) }}" alt="{{ $featuredArticle->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent"></div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 p-8 text-white">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="bg-yellow-500 text-gray-900 px-3 py-1 rounded text-sm font-bold">
                            <i class="bi bi-star-fill"></i> PILIHAN EDITOR
                        </span>
                        <span class="bg-blue-600 px-3 py-1 rounded text-sm font-bold">{{ $featuredArticle->category->name }}</span>
                    </div>
                    <h1 class="text-3xl font-bold mb-3 line-clamp-3">{{ $featuredArticle->title }}</h1>
                    <p class="text-gray-200 line-clamp-2 mb-3">{{ $featuredArticle->excerpt }}</p>
                    <div class="flex items-center gap-4 text-sm">
                        <span><i class="bi bi-calendar"></i> {{ $featuredArticle->created_at->diffForHumans() }}</span>
                        <span><i class="bi bi-eye"></i> {{ number_format($featuredArticle->views, 0, ',', '.') }} views</span>
                        <span><i class="bi bi-clock"></i> {{ $featuredArticle->reading_time }} menit</span>
                    </div>
                </div>
            </a>
        @endif
    </section>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column - Articles -->
        <div class="lg:col-span-2">
            <!-- Latest Articles -->
            <section class="mb-12">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-2">
                        <i class="bi bi-newspaper text-blue-600 text-2xl"></i>
                        <h2 class="text-2xl font-bold text-gray-900">Berita Terbaru</h2>
                    </div>
                </div>

                <!-- Articles Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    @foreach($latestArticles as $article)
                        <a href="{{ route('articles.show', $article->slug) }}" class="group rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
                            <div class="relative pb-48 overflow-hidden bg-gray-300">
                                <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @if($article->is_breaking_news)
                                    <div class="absolute top-3 left-3">
                                        <span class="bg-red-600 text-white px-2 py-1 rounded text-xs font-bold flex items-center gap-1">
                                            <i class="bi bi-lightning-fill"></i> BREAKING
                                        </span>
                                    </div>
                                @endif
                            </div>
                            <div class="p-4">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="bg-blue-600 text-white px-2 py-1 rounded text-xs font-bold">{{ $article->category->name }}</span>
                                    @if($article->is_trending)
                                        <span class="bg-red-600 text-white px-2 py-1 rounded text-xs font-bold flex items-center gap-1">
                                            <i class="bi bi-fire"></i> TRENDING
                                        </span>
                                    @endif
                                </div>
                                <h3 class="font-bold text-lg text-gray-900 line-clamp-2 group-hover:text-blue-600 mb-2">{{ $article->title }}</h3>
                                <p class="text-gray-600 text-sm line-clamp-2 mb-3">{{ $article->excerpt }}</p>
                                <div class="flex items-center gap-3 text-xs text-gray-500">
                                    <span>{{ $article->created_at->format('d M Y') }}</span>
                                    <span><i class="bi bi-eye"></i> {{ number_format($article->views, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <!-- All Articles List View -->
                <h3 class="text-xl font-bold text-gray-900 mb-4">Semua Berita</h3>
                <div class="space-y-4">
                    @foreach($allArticles as $article)
                        <a href="{{ route('articles.show', $article->slug) }}" class="flex gap-4 p-4 rounded-lg hover:bg-gray-100 transition group">
                            <div class="w-32 h-24 rounded overflow-hidden flex-shrink-0 bg-gray-300">
                                <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="bg-blue-600 text-white px-2 py-0.5 rounded text-xs font-bold">{{ $article->category->name }}</span>
                                </div>
                                <h3 class="font-bold text-gray-900 line-clamp-2 group-hover:text-blue-600 mb-2">{{ $article->title }}</h3>
                                <p class="text-gray-600 text-sm line-clamp-1 mb-2">{{ $article->excerpt }}</p>
                                <div class="flex items-center gap-3 text-xs text-gray-500">
                                    <span>{{ $article->created_at->format('d M Y H:i') }}</span>
                                    <span><i class="bi bi-eye"></i> {{ number_format($article->views, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $allArticles->links('pagination::tailwind') }}
                </div>
            </section>
        </div>

        <!-- Right Sidebar -->
        <aside class="lg:col-span-1">
            <!-- Popular Articles Widget -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex items-center gap-2 mb-4">
                    <i class="bi bi-hand-thumbs-up text-orange-500 text-xl"></i>
                    <h3 class="text-lg font-bold text-gray-900">Populer</h3>
                </div>
                <ul class="space-y-4">
                    @foreach($popularArticles->take(5) as $index => $article)
                        <li class="pb-4 border-b border-gray-200 last:border-b-0">
                            <div class="flex gap-2 mb-2">
                                <span class="text-2xl font-bold text-blue-600">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <a href="{{ route('articles.show', $article->slug) }}" class="font-bold text-gray-900 hover:text-blue-600 transition line-clamp-2">
                                    {{ $article->title }}
                                </a>
                            </div>
                            <p class="text-xs text-gray-500">{{ $article->created_at->format('d M Y') }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Categories Widget -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex items-center gap-2 mb-4">
                    <i class="bi bi-list text-purple-600 text-xl"></i>
                    <h3 class="text-lg font-bold text-gray-900">Kategori</h3>
                </div>
                <div class="space-y-2">
                    @foreach($categories as $category)
                        <a href="{{ route('articles.category', $category->slug) }}" class="flex justify-between items-center p-2 rounded hover:bg-gray-100 transition">
                            <span class="text-gray-700">{{ $category->name }}</span>
                            <span class="bg-blue-600 text-white px-2 py-1 rounded text-xs font-bold">{{ $category->articles_count ?? 0 }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Newsletter Widget -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-lg shadow-md p-6 text-white mb-6">
                <div class="flex items-center gap-2 mb-4">
                    <i class="bi bi-envelope text-lg"></i>
                    <h3 class="text-lg font-bold">Newsletter</h3>
                </div>
                <p class="text-sm mb-4">Dapatkan berita terbaru langsung ke email Anda setiap hari</p>
                <form class="flex flex-col gap-2">
                    <input type="email" placeholder="Email Anda" class="px-3 py-2 rounded text-gray-900 text-sm focus:outline-none" required>
                    <button type="submit" class="bg-yellow-500 text-gray-900 px-3 py-2 rounded font-bold hover:bg-yellow-600 transition">
                        Subscribe
                    </button>
                </form>
            </div>

            <!-- Ad Space -->
            <div class="bg-gray-200 rounded-lg p-6 flex items-center justify-center text-gray-500 text-sm h-80">
                <!-- AdSense Sidebar -->
                {!! env('ADSENSE_SIDEBAR_CODE', '<!-- Ad Space -->') !!}
            </div>
        </aside>
    </div>
</main>

<style>
    @keyframes marquee {
        0% { transform: translateX(100%); }
        100% { transform: translateX(-100%); }
    }
    .animate-marquee {
        animation: marquee 15s linear infinite;
    }
</style>
@endsection
