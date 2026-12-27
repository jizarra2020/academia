<div x-data="{ mobileFiltersOpen: false }">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .hide-scroll::-webkit-scrollbar {
            display: none;
        }
        .hide-scroll {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .mobile-filter-panel {
            transition: transform 0.3s ease-in-out;
        }
        /* Scrollbar sutil para desktop en categorías */
        .category-scroll::-webkit-scrollbar {
            height: 4px;
        }
        .category-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .category-scroll::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 2px;
        }
        .category-scroll::-webkit-scrollbar-thumb:hover {
            background: #ffc800;
        }
    </style>

    @include('livewire.blog.partials.mobile-filters')

    @include('livewire.blog.partials.featured-post')

    @include('livewire.blog.partials.categories-nav')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        @include('livewire.blog.partials.posts-grid')

        @include('livewire.blog.partials.sidebar')
    </div>
</div>
