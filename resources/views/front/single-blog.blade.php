@extends('templates.front.main')
@foreach ($blog as $post)
@section('metainfo')
    <title>{{ $post->title }} | DPG Degree College</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($post->shortdesc ?? $post->description), 155) }}">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/singleblog.css">
@endsection

@section('body')
    @php
        $others = $allblog
            ->filter(fn($b) => $b->slug != $post->slug && ($b->status ?? 1) == 1)
            ->take(5);
        $readTime = max(1, (int) ceil(str_word_count(strip_tags($post->description)) / 200));
        $shareUrl = urlencode(url()->current());
        $shareText = urlencode($post->title);
    @endphp

    <main class="sb-page">
        <section class="sb-main">
            <div class="container">
                <div class="row g-4 g-xl-5">

                    {{-- Article --}}
                    <div class="col-12 col-lg-8">
                        <article class="sb-article">

                            <figure class="sb-article__img">
                                <img src="/blogs/{{ $post->file }}" alt="{{ $post->title }}">
                            </figure>

                            <div class="sb-article__meta">
                                <span>
                                    <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                                    {{ \Carbon\Carbon::parse($post->created_at)->format('d F Y') }}
                                </span>
                                <span>
                                    <i class="fa-regular fa-clock" aria-hidden="true"></i>
                                    {{ $readTime }} min read
                                </span>
                            </div>

                            <h1 class="sb-article__title">{{ $post->title }}</h1>

                            <div class="sb-content">
                                {!! $post->description !!}
                            </div>

                            <div class="sb-share">
                                <strong>Share this article</strong>
                                <div class="sb-share__links">
                                    <a href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank"
                                        rel="noopener" aria-label="Share on WhatsApp">
                                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                                    </a>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank"
                                        rel="noopener" aria-label="Share on Facebook">
                                        <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                                    </a>
                                    <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}"
                                        target="_blank" rel="noopener" aria-label="Share on X">
                                        <i class="fa-brands fa-x-twitter" aria-hidden="true"></i>
                                    </a>
                                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}"
                                        target="_blank" rel="noopener" aria-label="Share on LinkedIn">
                                        <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>

                            <a href="/blog" class="sb-back">
                                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to all blogs
                            </a>
                        </article>
                    </div>

                    {{-- Sidebar --}}
                    <div class="col-12 col-lg-4">
                        <aside class="sb-side">

                            {{-- Live search (bina page refresh) --}}
                            <div class="sb-side__box">
                                <h2 class="sb-side__head"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Search Blogs</h2>
                                <form id="sbSearchForm" action="/blog" method="GET" role="search" class="sb-side__search">
                                    <input id="sbSearchInput" type="search" name="search" placeholder="Search..."
                                        aria-label="Search blogs" autocomplete="off">
                                    <button type="submit" aria-label="Search"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
                                </form>
                            </div>

                            {{-- Other Blogs / Search results --}}
                            <div class="sb-side__box" id="sbRecentBox">
                                <h2 class="sb-side__head">
                                    <i class="fa-regular fa-newspaper" aria-hidden="true"></i>
                                    <span id="sbRecentTitle">Other Blogs</span>
                                </h2>

                                <ul class="sb-recent" id="sbRecentList">
                                    @foreach ($others as $other)
                                        <li>
                                            <a href="/blog/{{ $other->slug }}">
                                                <img src="/blogs/{{ $other->file }}" alt="{{ $other->title }}" loading="lazy">
                                                <div class="sb-recent__text">
                                                    <h3>{{ $other->title }}</h3>
                                                    <small>
                                                        <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                                                        {{ \Carbon\Carbon::parse($other->created_at)->format('d M Y') }}
                                                    </small>
                                                </div>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>

                                <a href="/blog" class="sb-side__all" id="sbRecentAll">
                                    <span>View all blogs</span> <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>

                        </aside>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <script>
        (function () {
            var input   = document.getElementById('sbSearchInput');
            var listEl  = document.getElementById('sbRecentList');
            var titleEl = document.getElementById('sbRecentTitle');
            var allLink = document.getElementById('sbRecentAll');
            var allText = allLink.querySelector('span');
            var box     = document.getElementById('sbRecentBox');

            var originalList = listEl.innerHTML;   // server wali "Other Blogs" list
            var currentPath  = window.location.pathname;
            var timer, controller;

            function restore() {
                listEl.innerHTML = originalList;
                titleEl.textContent = 'Other Blogs';
                allText.textContent = 'View all blogs';
                allLink.setAttribute('href', '/blog');
            }

            function buildItem(card) {
                var link = card.querySelector('.bl-card__title a');
                var img  = card.querySelector('.bl-card__img img');
                var date = card.querySelector('.bl-card__date');
                var href = link.getAttribute('href');
                if (href === currentPath) return null;   // current blog skip

                var li = document.createElement('li');
                var a  = document.createElement('a');
                a.setAttribute('href', href);

                var im = document.createElement('img');
                im.setAttribute('src', img ? img.getAttribute('src') : '');
                im.setAttribute('alt', link.textContent.trim());
                a.appendChild(im);

                var wrap = document.createElement('div');
                wrap.className = 'sb-recent__text';

                var h3 = document.createElement('h3');
                h3.textContent = link.textContent.trim();
                wrap.appendChild(h3);

                var small = document.createElement('small');
                small.textContent = date ? date.textContent.trim() : '';
                wrap.appendChild(small);

                a.appendChild(wrap);
                li.appendChild(a);
                return li;
            }

            function search() {
                var q = input.value.trim();
                if (q === '') { restore(); return; }

                if (controller) controller.abort();
                controller = new AbortController();
                box.classList.add('is-loading');

                fetch('/blog?search=' + encodeURIComponent(q), { signal: controller.signal })
                    .then(function (r) { return r.text(); })
                    .then(function (html) {
                        var doc   = new DOMParser().parseFromString(html, 'text/html');
                        var cards = doc.querySelectorAll('#blogList .bl-card');
                        var count = 0;

                        listEl.innerHTML = '';
                        cards.forEach(function (card) {
                            var li = buildItem(card);
                            if (li) { listEl.appendChild(li); count++; }
                        });

                        if (count === 0) {
                            var empty = document.createElement('li');
                            empty.className = 'sb-recent__empty';
                            empty.textContent = 'No blogs found';
                            listEl.appendChild(empty);
                        }

                        titleEl.textContent = 'Search Results';
                        allText.textContent = 'View all results';
                        allLink.setAttribute('href', '/blog?search=' + encodeURIComponent(q));
                        box.classList.remove('is-loading');
                    })
                    .catch(function (e) {
                        if (e.name !== 'AbortError') box.classList.remove('is-loading');
                    });
            }

            // type karte hi results (350ms ruk kar)
            input.addEventListener('input', function () {
                clearTimeout(timer);
                timer = setTimeout(search, 350);
            });
            // Enter / button dabane par form normal /blog?search=... pe le jaata hai
        })();
    </script>
@endsection
@endforeach