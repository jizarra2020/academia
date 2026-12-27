<div>
    @section('title', 'Editar Artículo')

    <form wire:submit="save" class="w-full max-w-7xl mx-auto">
        @include('livewire.partner.blog.edit.partials.header')

        <div class="flex flex-col lg:flex-row gap-6 items-start">
            <!-- Main Content Area (WordPress style left side) -->
            <div class="flex-1 space-y-6 w-full min-w-0">
                @include('livewire.partner.blog.edit.partials.main-info')
                <x-ui.rich-editor />
            </div>

            <!-- Sidebar (WordPress style right side) -->
            <div class="w-full lg:w-80 xl:w-96 space-y-6 shrink-0">
                @include('livewire.partner.blog.edit.partials.publish-status')
                @include('livewire.partner.blog.edit.partials.image-upload')
                @include('livewire.partner.blog.edit.partials.sidebar-meta')
            </div>
        </div>
    </form>

    @include('livewire.partner.blog.edit.partials.scripts')
</div>
