@php
    use App\Support\CurrencyManager;
@endphp

<div>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <div class="max-w-7xl mx-auto w-full" x-data="{
        activeTab: $wire.entangle('activeTab'),
        showVideoModal: false,
        showPreviewModal: false,
        currentPreviewLesson: null,
        previewLessons: [],
        openPreview(lesson) {
            this.currentPreviewLesson = lesson;
            this.showPreviewModal = true;
        },
        playLesson(lesson) {
            this.currentPreviewLesson = lesson;
        }
    }">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2 space-y-8">

                @include('livewire.cursos.detalles.partials.header')



                @include('livewire.cursos.detalles.partials.tabs-nav')



                <div class="space-y-12 pb-10">

                    @include('livewire.cursos.detalles.partials.tab-overview')

                    @include('livewire.cursos.detalles.partials.tab-curriculum')

                    @include('livewire.cursos.detalles.partials.tab-faq')

                    @include('livewire.cursos.detalles.partials.tab-announcements')

                    @include('livewire.cursos.detalles.partials.tab-reviews')
                </div>
            </div>


            @include('livewire.cursos.detalles.partials.sidebar')
        @include('livewire.cursos.detalles.partials.modals')
    </div>
</div>
