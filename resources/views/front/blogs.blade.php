@extends('templates.front.main')
@section('metainfo')
    <title>Blogs | DPG Degree College</title>
    <meta name="description"
        content="Read the latest blogs, articles and updates from DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/blog-listing.css">
@endsection

@section('body')
    @php
        $search = trim(request('search', ''));
    @endphp

    <main class="banner-page vm-page blog-page">
        <x-mainbanner
            pagename="Blogs"
            pagedesc="Latest articles, updates and insights from DPG Degree College, Gurugram."
            pointOneText="Approved by"
            pointOneHighlightText="UGC"
            pointTwoText="Affiliated to"
            pointTwoHighlightText="MDU (Rohtak)"
            pointThreeText="Accredited with"
            pointThreeHighlightText="Grade 'A' by NAAC"
            imgurl="/assets/front/imgs/about-us/about-us.jpg"
            imgpoints="15000+"
            imgheading="Alumni building careers across India"
        />

        <section class="co-section py-5">
            <div class="container">

                {{-- Search (bina page refresh) --}}
                <div class="bl-search">
                    <form id="blogSearchForm" action="{{ url()->current() }}" method="GET" role="search">
                        <i class="fa-solid fa-magnifying-glass bl-search__ico" aria-hidden="true"></i>
                        <input id="blogSearchInput" type="search" name="search" value="{{ $search }}"
                            placeholder="Search blogs by title or keyword..." aria-label="Search blogs"
                            autocomplete="off">
                        <a id="blogSearchClear" href="{{ url()->current() }}" class="bl-search__clear"
                            aria-label="Clear search" @if ($search === '') hidden @endif>
                            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                        </a>
                        <button type="submit">Search</button>
                    </form>

                    <p id="blogSearchResult" class="bl-search__result" @if ($search === '') hidden @endif>
                        Showing results for <strong id="blogSearchTerm">{{ $search }}</strong>
                    </p>
                </div>

                {{-- Cards + Pagination (search pe yahi hissa badalta hai) --}}
                <div id="blogList" class="bl-list">

                    {{-- Blog cards: 3 per row on desktop --}}
                    <div class="row g-4">
                        @forelse ($blog as $item)
                            @if ($item->status == 1)
                                <div class="col-12 col-md-6 col-lg-4">
                                    <article class="bl-card">
                                        <a href="/blog/{{ $item->slug }}" class="bl-card__img" tabindex="-1"
                                            aria-hidden="true">
                                            <img src="/blogs/{{ $item->file }}" alt="{{ $item->title }}" loading="lazy">
                                            <span class="bl-card__date">
                                                <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                                                {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                                            </span>
                                        </a>

                                        <div class="bl-card__body">
                                            <h2 class="bl-card__title">
                                                <a href="/blog/{{ $item->slug }}">{{ $item->title }}</a>
                                            </h2>

                                            <p class="bl-card__desc">{{ substr($item->shortdesc, 0, 550) }}</p>

                                            <a href="/blog/{{ $item->slug }}" class="bl-card__more">
                                                Read More <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                    </article>
                                </div>
                            @endif
                        @empty
                            <div class="col-12">
                                <div class="bl-empty">
                                    <i class="fa-regular fa-newspaper" aria-hidden="true"></i>
                                    <h3>No blogs found</h3>
                                    <p>Try a different keyword or clear the search to view all blogs.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    {{-- Pagination --}}
                    @if ($blog->hasPages())
                        <div class="bl-pagination">
                            {{ $blog->links() }}
                        </div>
                    @endif

                </div>

            </div>
        </section>
    </main>

    <script>
        (function () {
            var form   = document.getElementById('blogSearchForm');
            var input  = document.getElementById('blogSearchInput');
            var clear  = document.getElementById('blogSearchClear');
            var list   = document.getElementById('blogList');
            var result = document.getElementById('blogSearchResult');
            var term   = document.getElementById('blogSearchTerm');
            var base   = new URL(form.action, window.location.origin).pathname;
            var timer, controller;

            function setUI(q) {
                clear.hidden = result.hidden = (q === '');
                term.textContent = q;
            }

            // Page ko background me fetch karke sirf #blogList nikalta hai
            function load(url, push) {
                if (controller) controller.abort();
                controller = new AbortController();
                list.classList.add('is-loading');

                fetch(url, { signal: controller.signal })
                    .then(function (r) { return r.text(); })
                    .then(function (html) {
                        var doc   = new DOMParser().parseFromString(html, 'text/html');
                        var fresh = doc.getElementById('blogList');
                        if (fresh) list.innerHTML = fresh.innerHTML;
                        list.classList.remove('is-loading');
                        if (push) history.pushState({}, '', url);
                    })
                    .catch(function (e) {
                        if (e.name !== 'AbortError') list.classList.remove('is-loading');
                    });
            }

            function doSearch() {
                var q = input.value.trim();
                setUI(q);
                load(q ? base + '?search=' + encodeURIComponent(q) : base, true);
            }

            // type karte hi search (350ms ruk kar)
            input.addEventListener('input', function () {
                clearTimeout(timer);
                timer = setTimeout(doSearch, 350);
            });

            // Enter / Search button
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                clearTimeout(timer);
                doSearch();
            });

            // Clear (X) button
            clear.addEventListener('click', function (e) {
                e.preventDefault();
                input.value = '';
                doSearch();
                input.focus();
            });

            // Pagination bhi bina refresh
            list.addEventListener('click', function (e) {
                var a = e.target.closest('.pagination a');
                if (!a) return;
                e.preventDefault();
                load(a.href, true);
                form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });

            // Browser back / forward
            window.addEventListener('popstate', function () {
                var q = new URLSearchParams(window.location.search).get('search') || '';
                input.value = q;
                setUI(q);
                load(window.location.href, false);
            });
        })();
    </script>
@endsection