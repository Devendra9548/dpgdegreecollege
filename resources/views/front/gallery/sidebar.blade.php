<aside class="co-side">
    <h2 class="co-side__title">Gallery</h2>
    <ul class="co-side__list">
        <li>
            <a href="{{ route('PhotoGallery') }}" class="{{ request()->routeIs('PhotoGallery') ? 'active' : '' }}">
                <i class="fa-solid fa-angles-right" aria-hidden="true"></i>
                <span>Photo Gallery</span>
            </a>
        </li>
        <li>
            <a href="{{ route('VideoGallery') }}" class="{{ request()->routeIs('VideoGallery') ? 'active' : '' }}">
                <i class="fa-solid fa-angles-right" aria-hidden="true"></i>
                <span>Video Gallery</span>
            </a>
        </li>
    </ul>
</aside>