@extends('layouts.public')

@section('title', 'Feed - Ink & Paper')

@section('page-content')
    <div class="pb-section-gap max-w-container-max mx-auto px-gutter grid grid-cols-1 md:grid-cols-12 gap-8">
        <!-- Left Sidebar: Navigation & Tags -->
        <aside class="hidden md:block md:col-span-2 space-y-8" x-data="discover()"
            @discover-tab-changed.window="filterByTab($event.detail.tab)">
            <div class="space-y-4">
                <h3 class="font-ui-label text-ui-label uppercase tracking-widest text-secondary font-bold">Discover</h3>
                <ul class="space-y-2">
                    <template x-for="tab in tabs" :key="tab.id">
                        <li>
                            <a class="flex items-center gap-3 font-ui-label text-ui-label py-1 transition-colors"
                                :class="activeTab === tab.id ? 'text-primary font-bold' :
                                    'text-on-surface-variant hover:text-primary'"
                                href="#" @click.prevent="setActiveTab(tab.id)">
                                <span class="material-symbols-outlined"
                                    :style="activeTab === tab.id ? 'font-variation-settings: \'FILL\' 1;' : ''"
                                    x-text="tab.icon"></span>
                                <span x-text="tab.label"></span>
                            </a>
                        </li>
                    </template>
                </ul>
            </div>
            <div class="space-y-4" x-data='tags(@json($trending_tags))'>
                <h3 class="font-ui-label text-ui-label uppercase tracking-widest text-secondary font-bold">Your Tags</h3>
                <div class="flex flex-wrap gap-2">
                    <template x-for="tag in tags" :key="tag.id">
                        <a class="px-3 py-1 bg-surface-container border border-outline-variant rounded-full font-metadata text-metadata hover:bg-outline-variant transition-colors"
                            href="#" x-text="tag.name"></a>
                    </template>
                    <template x-if="tags.length === 0">
                        <p class="text-secondary font-metadata text-metadata">No tags available yet.</p>
                    </template>
                </div>
            </div>
        </aside>
        <!-- Center Feed -->
        <section class="col-span-1 md:col-span-7 space-y-12"
            x-data='posts(@json($articles->items()), @json($articles->toArray()))'>
            <template x-for="(article, index) in posts" :key="article.id">
                <template x-if="index === 0">
                    <!-- Featured Article (Bento Style) -->
                    <article
                        class="group border border-outline-variant rounded-xl overflow-hidden bg-white hover:border-primary transition-colors duration-300">
                        <div class="aspect-video overflow-hidden bg-surface-container flex items-center justify-center">
                            <img :src="article.cover_image_url" :alt="article.title" class="w-full h-full object-cover" />
                        </div>
                        <div class="p-8 space-y-4">
                            <div class="flex items-center gap-3 font-metadata text-metadata text-secondary">
                                <span
                                    class="bg-primary-container text-on-primary px-2 py-0.5 rounded font-bold uppercase tracking-wider">Featured</span>
                                <span>•</span>
                                <span
                                    x-text="new Date(article.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })"></span>
                                <span>•</span>
                                <span x-text="Math.ceil(article.content.split(' ').length / 200) + ' min read'"></span>
                            </div>
                            <h2
                                class="font-headline-md text-headline-md text-on-surface leading-tight group-hover:text-primary transition-colors">
                                <a :href="'/articles/' + article.slug" x-text="article.title"></a>
                            </h2>
                            <p class="text-on-surface-variant font-body-md text-body-md line-clamp-3"
                                x-text="article.excerpt ?? article.content.substring(0, 200) + '...'"></p>
                            <div class="flex items-center justify-between pt-4 border-t border-outline-variant">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-full bg-surface-container border border-outline-variant overflow-hidden flex items-center justify-center">
                                        <img :src="article.author?.avatar" :alt="article.author?.name || 'Author'"
                                            class="w-full h-full object-cover" />
                                    </div>
                                    <div>
                                        <p class="font-ui-label text-ui-label font-bold text-on-surface"
                                            x-text="article.author?.name || 'Author'"></p>
                                        <p class="font-metadata text-metadata text-secondary"
                                            x-text="article.category?.name || 'Uncategorized'"></p>
                                    </div>
                                </div>
                                <a :href="'/articles/' + article.slug"
                                    class="text-primary p-2 rounded-full hover:bg-primary-container/10 transition-colors">
                                    <span class="material-symbols-outlined">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </article>
                </template>
            </template>

            <template x-for="(article, index) in posts" :key="article.id + '_1'">
                <template x-if="index > 0">
                    <article class="flex flex-col md:flex-row gap-8 items-start group">

                        {{-- Cover Image --}}
                        <a :href="'/articles/' + article.slug"
                            class="w-full md:w-80 h-52 shrink-0 overflow-hidden rounded-lg border 
                      border-outline-variant dark:border-outline-variant-dark bg-surface-container-low dark:bg-surface-container-low-dark">
                            <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                :src="article.cover_url" :alt="article.excerpt">
                        </a>

                        {{-- Content --}}
                        <div class="flex-1 space-y-4">

                            {{-- Meta --}}
                            <div class="flex items-center gap-3">
                                <template x-if="article.category">
                                    <span
                                        class="bg-primary-fixed dark:bg-primary-fixed-dark text-on-primary-fixed dark:text-on-primary-fixed-dark 
                                     px-3 py-1 rounded-full font-metadata text-metadata uppercase tracking-widest"
                                        x-text="article.category.name">
                                    </span>
                                </template>
                                <span class="font-metadata text-metadata text-secondary dark:text-secondary-dark">
                                    <span x-text="article.published_at_formatted"></span>
                                    <span x-show="article.published_at_formatted"> · </span>
                                    <span x-text="article.reading_time + ' min read'"></span>
                                </span>
                            </div>

                            {{-- Title --}}
                            <h3
                                class="font-headline-md text-headline-md text-on-surface dark:text-on-surface-dark 
                           group-hover:text-primary dark:group-hover:text-primary-dark transition-colors">
                                <a :href="'/articles/' + article.slug" x-text="article.title"></a>
                            </h3>

                            {{-- Excerpt --}}
                            <p class="font-body-md text-body-md text-on-surface-variant dark:text-on-surface-variant-dark line-clamp-3"
                                x-text="article.excerpt">
                            </p>

                        </div>
                    </article>
                </template>
            </template>

            <template x-if="posts.length === 0">
                <div class="text-center py-12">
                    <span class="material-symbols-outlined text-6xl text-on-surface-variant mb-4">feed</span>
                    <p class="text-on-surface-variant font-body-md">No articles yet. Be the first to write something!</p>
                    <a href="{{ route('articles.create') }}"
                        class="inline-block mt-4 px-6 py-2 bg-primary-container text-on-primary rounded-lg font-ui-button hover:bg-primary transition-all">Write
                        a Article</a>
                </div>
            </template>

            <!-- Load More Button -->
            <div class="pt-8 flex justify-center" x-show="hasMore">
                <button @click="loadMore" :disabled="loading"
                    class="px-6 py-3 bg-surface-container border border-outline-variant rounded-lg font-ui-button text-ui-button hover:bg-primary-container hover:text-on-primary transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                    <span x-show="!loading">Load More</span>
                    <span x-show="loading" class="flex items-center gap-2">
                        <span class="material-symbols-outlined animate-spin">refresh</span>
                        Loading...
                    </span>
                </button>
            </div>
        </section>
        <!-- Right Sidebar: Trending & Who to Follow -->
        <aside class="hidden lg:block lg:col-span-3 space-y-12">
            <!-- Trending Section -->
            <div class="bg-white border border-outline-variant rounded-xl p-6 space-y-6">
                <h3 class="font-headline-md text-[20px] text-on-surface">Trending on Ink</h3>
                <div class="space-y-6">
                    @forelse($popular_articles as $index => $article)
                        <div class="flex gap-4">
                            <span
                                class="font-display-lg text-secondary opacity-30 leading-none">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <div class="space-y-1">
                                <h4
                                    class="font-ui-label text-ui-label font-bold text-on-surface leading-tight hover:text-primary cursor-pointer">
                                    <a href="{{ route('articles.show', $article->slug) }}">{{ $article->title }}</a>
                                </h4>
                                <p class="font-metadata text-metadata text-secondary">
                                    {{ $article->category ? $article->category->name : 'Uncategorized' }} •
                                    {{ \Illuminate\Support\Str::wordCount(strip_tags($article->content)) }} min read
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-secondary font-metadata text-metadata">No trending articles yet.</p>
                    @endforelse
                </div>
            </div>
            <!-- Who to Follow -->
            <div class="space-y-6" x-data="authors()">
                <h3 class="font-ui-label text-ui-label uppercase tracking-widest text-secondary font-bold">Recommended
                    Authors</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <img alt="User" class="w-10 h-10 rounded-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuB_bDNza0_XsizBBXy317LgL0ZlmEMBGHRNKyKJQEHUTZshyhzuRibQZzQeQZzBZYYQiReJ2d-IiJwtoIjp6M6rGrrwY37laL6K4BthiktNmgwhd0qebRtgpHmf8yFhbk-tHrPmUa7BNZsDbuhL6IgYwEAUf_kGkv_NiAdgkdMoXonaLJXpkAtuWiOU1uM4o9ZxZjLoB4P657GWFnuaJ4zwrnfXzPwxL1DmQ-hiP1T0i5Tr4yNY1JUGm0wgGbbwqoDe_zItDbBhPO9s" />
                            <div>
                                <p class="font-ui-label text-ui-label font-bold text-on-surface">Sarah Drasner</p>
                                <p class="font-metadata text-metadata text-secondary">Software Engineer</p>
                            </div>
                        </div>
                        <button
                            class="px-3 py-1 border border-on-surface text-on-surface rounded-full font-metadata text-metadata font-bold hover:bg-on-surface hover:text-white transition-all">Follow</button>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <img alt="User" class="w-10 h-10 rounded-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDEbvciYQ2X_kcFKWWe0O2L03yycemd88WyF_ooBIPwvG-WUezMyveSVstWiBM3XBuBVeVDzlceL-_gL4AgUIr6BEBpg3Euz2S2UzZN3b7J0xsam1LeGO1NhpU_0esyYJLMpFBq04g-yrbxML5Mh9hqxz5h5TIJ9P7mJfg6g-cWjvM7qDXLTdmFZBp2k_85lHK2C98M3j3TVo-8bN-Fxw0iZjBGwnUEnXJTIzcuZiKkPQIYxNt5ft8vlUeIg_jxv3WpCbfdLVr_BibE" />
                            <div>
                                <p class="font-ui-label text-ui-label font-bold text-on-surface">David Perell</p>
                                <p class="font-metadata text-metadata text-secondary">Writer &amp; Educator</p>
                            </div>
                        </div>
                        <button
                            class="px-3 py-1 border border-on-surface text-on-surface rounded-full font-metadata text-metadata font-bold hover:bg-on-surface hover:text-white transition-all">Follow</button>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <img alt="User" class="w-10 h-10 rounded-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBn451ZfbDr0Yg1IXraoXumBVLm-GRjvj1ID8YSBo0NiOHTR4h-nTwkze6WtbjRnNOOMDcBV7PVYIEX2ErQLZ5CS0pjQHCWUfvRmnxBdvz8-Vx2EBwEKvXbfHCqrNa1VTMg8U0jzBuUI677uzcLVYBXfX-MGBuqjb8F88PuUlDth4sZu3gUuA2PIYmrVS-QFLFolBrLmvCbiZ1MixmBXlkAL8-XnIM-WJuv7SMkmfwFvY9i6LBBcJEWfjZDfTG8AOPKgzwjZMRCMCdJ" />
                            <div>
                                <p class="font-ui-label text-ui-label font-bold text-on-surface">Alice Wong</p>
                                <p class="font-metadata text-metadata text-secondary">Ethics in Tech</p>
                            </div>
                        </div>
                        <button
                            class="px-3 py-1 border border-on-surface text-on-surface rounded-full font-metadata text-metadata font-bold hover:bg-on-surface hover:text-white transition-all">Follow</button>
                    </div>
                </div>
                <a class="block font-ui-label text-ui-label text-primary font-bold hover:underline" href="#">View
                    all recommendations</a>
            </div>
            <!-- Newsletter Sign Up -->
            <div class="p-6 bg-primary-container rounded-xl text-on-primary space-y-4" x-data="newsletter()">
                <h3 class="font-headline-md text-[20px]">The Sunday Edition</h3>
                <p class="font-metadata text-metadata text-on-primary-container">Join 40,000+ creators receiving our weekly
                    digest on design, code, and intentional living.</p>
                <div class="space-y-2">
                    <input x-model="email"
                        class="w-full px-4 py-2 rounded bg-white/10 border border-white/20 text-white placeholder:text-white/60 focus:ring-1 focus:ring-white focus:outline-none"
                        placeholder="email@example.com" type="email" />
                    <button @click="subscribe" :disabled="loading || success"
                        class="w-full py-2 bg-white text-primary font-ui-button text-ui-button rounded hover:bg-opacity-90 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-show="!loading && !success">Subscribe</span>
                        <span x-show="loading" class="flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined animate-spin">refresh</span>
                            Subscribing...
                        </span>
                        <span x-show="success">✓ Subscribed!</span>
                    </button>
                    <template x-if="error">
                        <p class="text-sm text-red-200" x-text="error"></p>
                    </template>
                </div>
            </div>
        </aside>
    </div>
@endsection
