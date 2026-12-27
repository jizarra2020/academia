<script>

    let currentCourseSlug = @json($course->slug);
    const courseCsrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const courseBaseUrlTemplate = '{{ url('panel-socios/curso/__COURSE__') }}';

    function buildCourseBaseUrl() {
        return courseBaseUrlTemplate.replace('__COURSE__', encodeURIComponent(currentCourseSlug));
    }
    function buildCourseThumbnailUploadUrl() {
        return `${buildCourseBaseUrl()}/thumbnail`;
    }
    function buildCoursePromoVideoCreateUrl() {
        return `${buildCourseBaseUrl()}/promo-video/create`;
    }
    function buildCoursePromoVideoSaveUrl() {
        return `${buildCourseBaseUrl()}/promo-video/save`;
    }
    function buildCourseUploadResourceUrl() {
        return `${buildCourseBaseUrl()}/resource`;
    }


    
    function toggleStatusDropdown() {

    }

    function showToast(message = 'Cambios guardados correctamente') {
        const toast = document.getElementById('toast');
        document.getElementById('toast-message').innerText = message;
        toast.classList.remove('translate-y-20', 'opacity-0');
        setTimeout(() => {
            toast.classList.add('translate-y-20', 'opacity-0');
        }, 3000);
    }

    @script
    <script>
        Alpine.data('richEditor', (initialContent = '', modelField = '') => ({
            init() {
                this.$refs.editor.innerHTML = initialContent;
                if (this.$wire) {
                    this.$wire.on('lessonModalOpened', (eventArgs) => {
                        // Livewire 3 often wraps arguments in an array
                        const args = Array.isArray(eventArgs) ? eventArgs : (eventArgs ? [eventArgs] : []);
                        let desc = args.length > 0 ? args[0] : undefined;
                        let content = args.length > 1 ? args[1] : undefined;
                        // Sometimes it's passed as individual arguments if called directly, so fallback:
                        if (arguments.length > 1 && typeof arguments[1] === 'string') {
                            desc = arguments[0];
                            content = arguments[1];
                        }

                        if (modelField === 'lessonDescription' && typeof desc !== 'undefined') {
                            this.$refs.editor.innerHTML = desc;
                        }
                        if (modelField === 'lessonContent' && typeof content !== 'undefined') {
                            this.$refs.editor.innerHTML = content;
                        }
                    });
                }
            },
            format(command, value = null) {
                document.execCommand(command, false, value);
                this.update();
            },
            addLink() {
                const url = prompt('Ingresa la URL del enlace:');
                if (url) this.format('createLink', url);
            },
            update() {
                if (modelField && this.$wire) {
                    this.$wire.set(modelField, this.$refs.editor.innerHTML);
                }
            }
        }));
    </script>
    @endscript

    function toggleVideoSource(type) {
        if(type === 'upload') {
            document.getElementById('video-source-upload').classList.remove('hidden');
            document.getElementById('video-source-url').classList.add('hidden');
            document.getElementById('btn-vid-upload').classList.add('text-gold-400', 'border-b-2', 'border-gold-400');
            document.getElementById('btn-vid-upload').classList.remove('text-gray-500');
            document.getElementById('btn-vid-url').classList.remove('text-gold-400', 'border-b-2', 'border-gold-400');
            document.getElementById('btn-vid-url').classList.add('text-gray-500');
        } else {
            document.getElementById('video-source-upload').classList.add('hidden');
            document.getElementById('video-source-url').classList.remove('hidden');
            document.getElementById('btn-vid-url').classList.add('text-gold-400', 'border-b-2', 'border-gold-400');
            document.getElementById('btn-vid-url').classList.remove('text-gray-500');
            document.getElementById('btn-vid-upload').classList.remove('text-gold-400', 'border-b-2', 'border-gold-400');
            document.getElementById('btn-vid-upload').classList.add('text-gray-500');
        }
    }

    document.addEventListener('livewire:initialized', () => {
        Livewire.hook('morph.added', ({ el }) => {
            if (el.tagName && el.tagName.toUpperCase() === 'ION-ICON') {
                el.classList.remove('hydrated');
            }
        });
        Livewire.hook('morph.updated', ({ el }) => {
            if (el.tagName && el.tagName.toUpperCase() === 'ION-ICON') {
                el.classList.remove('hydrated');
            }
        });
    });

    function openModal(modalId) {
        document.getElementById(modalId).classList.remove('hidden');
    }
    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
    }
    

    const thumbnailInput = document.getElementById('thumbnail-input');
    const thumbnailPreview = document.getElementById('thumbnail-preview');
    const thumbnailProgress = document.getElementById('thumbnail-progress');
    const thumbnailContent = document.getElementById('thumbnail-upload-content');
    if(thumbnailInput) {
        thumbnailInput.addEventListener('change', async function(e) {
            const file = e.target.files[0];
            if (!file) return;
            thumbnailProgress.classList.remove('hidden');
            thumbnailContent.classList.add('hidden');
            const formData = new FormData();
            formData.append('thumbnail', file);
            formData.append('_token', '{{ csrf_token() }}');
            try {
                const response = await fetch(buildCourseThumbnailUploadUrl(), {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                });
                const data = await response.json();
                if (data.success) {
                    thumbnailPreview.src = data.thumbnail_url;
                    thumbnailPreview.classList.remove('hidden');
                    if(thumbnailContent) thumbnailContent.classList.add('hidden');
                    thumbnailPreview.classList.remove('opacity-50');
                    showToast('Portada actualizada correctamente');
                } else {
                    alert('Error: ' + (data.error || 'Error al subir la imagen'));
                    thumbnailContent.classList.remove('hidden');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al subir la imagen');
                thumbnailContent.classList.remove('hidden');
            } finally {
                thumbnailProgress.classList.add('hidden');
            }
        });
    }

    const videoInput = document.getElementById('video-input');
    const videoProgressContainer = document.getElementById('video-progress-container');
    const videoProgressBar = document.getElementById('video-progress-bar');
    const videoProgressText = document.getElementById('video-progress-text');
    if(videoInput) {
        videoInput.addEventListener('change', async function(e) {
            const file = e.target.files[0];
            if (!file) return;
            videoProgressContainer.classList.remove('hidden');
            try {
                const createResponse = await fetch(buildCoursePromoVideoCreateUrl(), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ title: '{{ $title }} - Promo' })
                });
                if (!createResponse.ok) throw new Error('Failed to init upload');
                const data = await createResponse.json();
                const { video_id, authorization_signature, expiration_time, library_id } = data;
                const upload = new tus.Upload(file, {
                    endpoint: 'https://video.bunnycdn.com/tusupload',
                    retryDelays: [0, 3000, 5000, 10000, 20000],
                    headers: {
                        'AuthorizationSignature': authorization_signature,
                        'AuthorizationExpire': expiration_time,
                        'VideoId': video_id,
                        'LibraryId': '' + library_id,
                    },
                    metadata: {
                        filetype: file.type,
                        title: '{{ $title }} - Promo',
                        collection: ''
                    },
                    onError: function(error) {
                        console.error("Upload failed: " + error);
                        videoProgressContainer.classList.add('hidden');
                        alert('Error al subir el video: ' + error);
                    },
                    onProgress: function(bytesUploaded, bytesTotal) {
                        const percentage = ((bytesUploaded / bytesTotal) * 100).toFixed(0);
                        videoProgressBar.style.width = percentage + '%';
                        videoProgressText.innerText = percentage + '%';
                    },
                    onSuccess: async function() {
                        try {
                            const saveResponse = await fetch(buildCoursePromoVideoSaveUrl(), {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({ video_id: video_id, library_id: library_id })
                            });
                            const saveData = await saveResponse.json();
                            if (saveData.success) {
                                videoProgressContainer.classList.add('hidden');
                                showToast('Video subido correctamente');
                                setTimeout(() => location.reload(), 1000);
                            }
                        } catch (err) {
                            console.error('Save error:', err);
                        }
                    }
                });
                upload.findPreviousUploads().then(function(previousUploads) {
                    if (previousUploads.length) {
                        upload.resumeFromPreviousUpload(previousUploads[0]);
                    }
                    upload.start();
                });
            } catch (error) {
                console.error('Error:', error);
                videoProgressContainer.classList.add('hidden');
                alert('Error al iniciar la subida del video');
            }
        });
    }

    function deletePromoVideo() {
        if (!confirm('Â¿Eliminar el video promocional? (Para que el cambio persista, debes guardar el curso)')) return;
        const infoEl = document.getElementById('video-uploaded-info');
        if (infoEl) infoEl.remove();

        @this.set('promo_video_url', null);
        showToast('Video eliminado. Guarda los cambios para confirmar.');
    }

    document.addEventListener('livewire:initialized', () => {
        Livewire.on('course-saved', (event) => {
            const data = event[0] || event;
            if (typeof showToast === 'function') {
                showToast(data.message || 'Cambios guardados correctamente');
            } else {
                alert(data.message || 'Cambios guardados correctamente');
            }
            if (data.slug) {
                currentCourseSlug = data.slug;

                const previewLink = document.getElementById('course-preview-link');
                if (previewLink) {
                    const parts = previewLink.href.split('/');
                    parts[parts.length - 1] = data.slug;
                    previewLink.href = parts.join('/');
                }
            }
            if (data.editUrl) {
                window.history.replaceState(null, '', data.editUrl);
            }
        });
        
        Livewire.hook('morph.updated', ({ el, component }) => {

            document.querySelectorAll('ion-icon').forEach(icon => {
                if (!icon.classList.contains('md') && !icon.classList.contains('ios')) {

                    const clone = icon.cloneNode(true);
                    icon.parentNode.replaceChild(clone, icon);
                }
            });
        });
    });
</script>
