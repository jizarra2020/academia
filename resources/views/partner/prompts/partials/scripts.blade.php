
<script>
    const promptId = {{ $prompt->id ?? 'null' }};
    const csrfToken = '{{ csrf_token() }}';
    const updateCoverUrl = '{{ isset($prompt->id) ? route("partner.prompts.update-cover", $prompt->id) : "" }}';
    const updateUrl = '{{ isset($prompt->id) ? route("partner.prompts.update", $prompt->id) : "" }}';
    const imageUploadUrl = '{{ isset($prompt->id) ? route("partner.prompts.upload-image", $prompt->id) : "" }}';
    // Base URL for image operations (upload is base)
    const baseImageUrl = imageUploadUrl;
    // setCoverUrl = baseImageUrl + '/{id}/cover'
    // deleteImageUrl = baseImageUrl + '/{id}'

    // ============ STATUS DROPDOWN ============
    function toggleStatusDropdown() {
        const menu = document.getElementById('status-dropdown-menu');
        menu.classList.toggle('hidden');
    }

    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('status-dropdown');
        const menu = document.getElementById('status-dropdown-menu');
        if (dropdown && menu && !dropdown.contains(event.target)) {
            menu.classList.add('hidden');
        }
    });

    function publishNow() {
        if (!confirm('¿Publicar este prompt ahora? Estará visible para todos los usuarios.')) return;
        submitWithAction('publish_now');
    }

    function submitForReview() {
        if (!confirm('¿Enviar este prompt a revisión? Un administrador lo revisará antes de publicarlo.')) return;
        submitWithAction('submit_for_review');
    }

    function saveAsDraft() {
        submitWithAction('save_draft');
    }

    function changeStatus(newStatus) {
        if (!confirm('¿Cambiar el estado del prompt a borrador?')) return;
        submitWithAction('change_status', newStatus);
    }

    async function submitWithAction(action, status = null) {
        const btn = document.getElementById('save-btn');
        const originalContent = btn.innerHTML;
        btn.innerHTML = '<ion-icon name="sync" class="animate-spin"></ion-icon> Procesando...';
        btn.disabled = true;

        try {
            const priceType = document.querySelector('input[name="price_type"]:checked')?.value || 'free';
            const priceValue = priceType === 'paid' ? (parseFloat(document.getElementById('prompt-price')?.value) || 0) : 0;

            const formData = {
                title: document.getElementById('prompt-title')?.value || '',
                ai_model_id: document.getElementById('prompt-model')?.value || '',
                category_id: document.getElementById('prompt-category')?.value || '',
                description: document.getElementById('prompt-description')?.value || '',
                prompt_text: document.getElementById('prompt-text')?.value || '',
                instructions: document.getElementById('instruction-editor')?.innerHTML || '',
                parameters: collectParameters(),
                price: priceValue,
            };

            // Add action flags
            if (action === 'publish_now') {
                formData.publish_now = '1';
            } else if (action === 'submit_for_review') {
                formData.submit_for_review = '1';
            } else if (action === 'change_status' && status) {
                formData.status = status;
            }

            const response = await fetch(updateUrl, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            const data = await response.json();

            if (data.success) {
                const message = action === 'publish_now' ? '¡Prompt publicado exitosamente!' :
                               action === 'submit_for_review' ? 'Prompt enviado a revisión' :
                               'Cambios guardados';
                showToast(message);
                setTimeout(() => location.reload(), 1500);
            } else {
                showToast(data.error || 'Error al procesar', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('Error de conexión', 'error');
        } finally {
            btn.innerHTML = originalContent;
            btn.disabled = false;
        }
    }

    async function changeCover(input) {
        if(!input.files || !input.files[0]) return;

        const file = input.files[0];
        const formData = new FormData();
        formData.append('image', file);

        // Find the container - it's the sibling div with class 'relative'
        const container = input.previousElementSibling?.previousElementSibling || input.closest('.space-y-3')?.querySelector('.relative');
        if(!container) {
            console.error('Cover container not found');
            return;
        }

        // Use a simple overlay for feedback
        const overlay = document.createElement('div');
        overlay.className = 'absolute inset-0 bg-black/70 flex items-center justify-center z-10';
        overlay.innerHTML = '<ion-icon name="sync" class="animate-spin text-white text-3xl"></ion-icon>';
        container.appendChild(overlay);

        try {
            const response = await fetch(updateCoverUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await response.json();

            if(data.success) {
                // Update preview
                const preview = document.getElementById('cover-preview');
                const placeholder = document.getElementById('cover-placeholder');

                if(preview) {
                    preview.src = data.image_url;
                    preview.classList.remove('hidden');
                }
                if(placeholder) {
                    placeholder.classList.add('hidden');
                }

                showToast(data.message || 'Portada actualizada');
            } else {
                showToast(data.error || 'Error al actualizar portada', 'error');
            }
        } catch(error) {
            console.error(error);
            showToast('Error de conexión', 'error');
        } finally {
            // Remove overlay
            overlay.remove();
            // Reset input so change event can fire again for same file if needed (unlikely but good practice)
            input.value = '';
        }
    }

    function switchTab(tabName) {
        document.getElementById('view-general').classList.add('hidden');
        document.getElementById('view-prompt').classList.add('hidden');
        document.getElementById('view-pricing').classList.add('hidden');
        document.getElementById('view-' + tabName).classList.remove('hidden');
        document.querySelectorAll('.editor-tab').forEach(btn => {
            btn.classList.remove('bg-gold-400', 'text-black');
            btn.classList.add('text-gray-500');
            if(!btn.classList.contains('hover:bg-dark-hover')) btn.classList.add('hover:bg-dark-hover', 'hover:text-white');
        });
        const activeBtn = document.getElementById('tab-' + tabName);
        activeBtn.classList.remove('text-gray-500', 'hover:bg-dark-hover', 'hover:text-white');
        activeBtn.classList.add('bg-gold-400', 'text-black');
    }

    function formatDoc(cmd, value = null) {
        document.execCommand(cmd, false, value);
        document.getElementById('instruction-editor').focus();
    }

    function addLink() {
        const url = prompt('Ingresa la URL del enlace:');
        if (url) formatDoc('createLink', url);
    }

    function addParameterRow(name = '', value = '') {
        const container = document.getElementById('parameters-container');
        const rowId = 'param-' + Date.now();
        const html = `
        <div id="${rowId}" class="grid grid-cols-12 gap-4 animate-fade-in-up items-center">
            <div class="col-span-5 md:col-span-4">
                <input type="text" placeholder="Ej: --ar, Negative Prompt" value="${name}" class="param-name w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors">
            </div>
            <div class="col-span-6 md:col-span-7">
                <input type="text" placeholder="Ej: 16:9, blurry" value="${value}" class="param-value w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors">
            </div>
            <div class="col-span-1 flex justify-end">
                <button onclick="document.getElementById('${rowId}').remove()" class="text-gray-500 hover:text-red-500 p-2 transition-colors">
                    <ion-icon name="trash-outline"></ion-icon>
                </button>
            </div>
        </div>`;
        container.insertAdjacentHTML('beforeend', html);
    }

    // Load saved parameters or defaults on init
    window.addEventListener('DOMContentLoaded', () => {
        switchTab('general');
        loadParameters();
    });

    function loadParameters() {
        const savedParameters = @json($prompt->parameters ?? []);
        const container = document.getElementById('parameters-container');

        if(savedParameters && savedParameters.length > 0) {
            savedParameters.forEach(param => {
                addParameterRow(param.name || '', param.value || '');
            });
        }
        // No se añaden parámetros por defecto - son opcionales
    }

    function collectParameters() {
        const parameters = [];
        document.querySelectorAll('#parameters-container > div').forEach(row => {
            const name = row.querySelector('.param-name')?.value?.trim() || '';
            const value = row.querySelector('.param-value')?.value?.trim() || '';
            if(name) {
                parameters.push({ name, value });
            }
        });
        return parameters;
    }

    function togglePricing(type) {
        if(type === 'paid') {
            document.getElementById('pricing-paid').classList.remove('hidden');
        } else {
            document.getElementById('pricing-paid').classList.add('hidden');
        }
    }

    async function saveChanges() {
        if(!promptId) {
            showToast('Error: No se puede guardar', 'error');
            return;
        }

        const btn = document.getElementById('save-btn');
        const originalContent = btn.innerHTML;
        btn.innerHTML = '<ion-icon name="sync" class="animate-spin"></ion-icon> Guardando...';
        btn.disabled = true;

        try {
            const priceType = document.querySelector('input[name="price_type"]:checked')?.value || 'free';
            const priceValue = priceType === 'paid' ? (parseFloat(document.getElementById('prompt-price')?.value) || 0) : 0;

            const formData = {
                title: document.getElementById('prompt-title')?.value || '',
                ai_model_id: document.getElementById('prompt-model')?.value || '',
                category_id: document.getElementById('prompt-category')?.value || '',
                description: document.getElementById('prompt-description')?.value || '',
                prompt_text: document.getElementById('prompt-text')?.value || '',
                instructions: document.getElementById('instruction-editor')?.innerHTML || '',
                parameters: collectParameters(),
                // is_vip removed - VIP access is now automatic via plan type
                price: priceValue,
            };

            const response = await fetch(updateUrl, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            const data = await response.json();

            if(data.success) {
                showToast('Prompt guardado correctamente');
                document.getElementById('header-title').innerText = formData.title;
            } else {
                showToast(data.error || 'Error al guardar', 'error');
            }
        } catch(error) {
            console.error('Save error:', error);
            showToast('Error de conexión', 'error');
        } finally {
            btn.innerHTML = originalContent;
            btn.disabled = false;
        }
    }

    // Image upload
    // Image upload
    document.getElementById('prompt-image-input')?.addEventListener('change', async function(e) {
        if(!promptId) return;

        const files = Array.from(e.target.files);
        if(files.length === 0) return;

        // Show uploading feedback
        const btn = document.querySelector('[onclick="document.getElementById(\'prompt-image-input\').click()"]');
        const originalContent = btn.innerHTML;
        btn.innerHTML = '<ion-icon name="sync" class="animate-spin text-3xl mb-1"></ion-icon><span class="text-xs font-bold">Subiendo...</span>';

        let successCount = 0;

        for (const file of files) {
            const formData = new FormData();
            formData.append('image', file);

            try {
                const response = await fetch(imageUploadUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                    body: formData
                });

                const data = await response.json();

                if(data.success) {
                    addImageToGallery(data.image_id, data.image_url);
                    successCount++;
                } else {
                    showToast(data.error || 'Error al subir imagen', 'error');
                }
            } catch(error) {
                console.error(error);
                showToast('Error de conexión', 'error');
            }
        }

        if(successCount > 0) {
            showToast(`${successCount} imagen(es) subida(s)`);
        }

        // Reset input and button
        e.target.value = '';
        btn.innerHTML = originalContent;
    });

    function addImageToGallery(id, url) {
        const container = document.getElementById('gallery-container');
        // Insert before the add button (last element currently, or second to last if input is there)
        // Actually, the "Add Button" is a div inside the container.
        // We need to find the add button div to insert before it.
        const addButton = container.querySelector('[onclick="document.getElementById(\'prompt-image-input\').click()"]');

        const html = `
            <div class="relative aspect-square rounded-xl overflow-hidden group border border-gray-700 hover:border-gold-400 transition-colors animate-fade-in" id="image-${id}">
                <img src="${url}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center gap-2 transition-opacity">
                    <button onclick="deleteImage(${id})" class="p-2 bg-red-500 text-white rounded-lg hover:scale-110 transition-transform" title="Eliminar imagen">
                        <ion-icon name="trash"></ion-icon>
                    </button>
                </div>
            </div>
        `;

        // Create a temp container to turn string into node
        const temp = document.createElement('div');
        temp.innerHTML = html.trim();
        const newElement = temp.firstChild;

        container.insertBefore(newElement, addButton);
    }

    async function deleteImage(imageId) {
        if(!confirm('¿Estás seguro de eliminar esta imagen?')) return;

        try {
            // Route: DELETE /prompt/{prompt}/image/{image}
            const response = await fetch(`${baseImageUrl}/${imageId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if(data.success) {
                const element = document.getElementById(`image-${imageId}`);
                if(element) {
                    element.classList.add('opacity-0', 'scale-90');
                    setTimeout(() => element.remove(), 300);
                }
                showToast('Imagen eliminada');
            } else {
                showToast(data.error || 'Error al eliminar', 'error');
            }
        } catch(error) {
            showToast('Error al eliminar imagen', 'error');
        }
    }



    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        const icon = toast.querySelector('ion-icon');
        toast.querySelector('span').innerText = message;

        if(type === 'error') {
            toast.classList.remove('border-gold-400');
            toast.classList.add('border-red-500');
            icon.setAttribute('name', 'alert-circle');
            icon.classList.remove('text-gold-400');
            icon.classList.add('text-red-500');
        } else {
            toast.classList.remove('border-red-500');
            toast.classList.add('border-gold-400');
            icon.setAttribute('name', 'checkmark-circle');
            icon.classList.remove('text-red-500');
            icon.classList.add('text-gold-400');
        }

        toast.classList.remove('translate-y-20', 'opacity-0');
        setTimeout(() => {
            toast.classList.add('translate-y-20', 'opacity-0');
        }, 3000);
    }
</script>
