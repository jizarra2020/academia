<div>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .ad-pattern {
            background-image: radial-gradient(#334155 1px, transparent 1px);
            background-size: 16px 16px;
        }
    </style>

    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            @include('livewire.blog.details.partials.sidebar')
            
            <div class="lg:col-span-9 space-y-8">
                @include('livewire.blog.details.partials.article')
                
                @include('livewire.blog.details.partials.related')
                
                @include('livewire.blog.details.partials.comments')
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const progressBar = document.getElementById('progress-bar');
            window.addEventListener('scroll', () => {
                const scrollTop = window.scrollY || document.documentElement.scrollTop;
                const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                const scrolled = (scrollTop / scrollHeight) * 100;
                if(progressBar) progressBar.style.width = scrolled + "%";
            });
        });
    </script>
</div>
