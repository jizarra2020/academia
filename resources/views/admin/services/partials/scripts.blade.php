<script>
    function showAlert(message, type = 'success') {
        const container = document.getElementById('alert-container');
        const alertClass = type === 'success' ? 'bg-green-500/10 border-green-500/20 text-green-400' : 'bg-red-500/10 border-red-500/20 text-red-400';
        const icon = type === 'success' ? 'checkmark-circle' : 'alert-circle';
        
        container.innerHTML = `
            <div class="${alertClass} border p-4 rounded-lg flex items-center gap-2 animate-fade-in mb-6">
                <ion-icon name="${icon}" class="text-xl"></ion-icon>
                ${message}
            </div>
        `;
        setTimeout(() => {
            container.innerHTML = '';
        }, 3000);
    }

    function switchTab(tabName) {
        ['services', 'categories'].forEach(t => {
            document.getElementById(`tab-${t}`).classList.add('hidden');
            const btn = document.getElementById(`tab-btn-${t}`);
            btn.classList.remove('border-gold-400', 'text-gold-400');
            btn.classList.add('border-transparent', 'text-gray-500');
        });
        document.getElementById(`tab-${tabName}`).classList.remove('hidden');
        const activeBtn = document.getElementById(`tab-btn-${tabName}`);
        activeBtn.classList.remove('border-transparent', 'text-gray-500');
        activeBtn.classList.add('border-gold-400', 'text-gold-400');
    }
    
    function toggleModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal.classList.contains('hidden')) {
            modal.classList.remove('hidden');
        } else {
            modal.classList.add('hidden');
        }
    }

    function openCategoryModal() {
        document.getElementById('modal-category-title').textContent = 'Nueva Categoría de Servicio';
        document.getElementById('form-category').reset();
        document.getElementById('method-category').innerHTML = '';
        document.getElementById('form-category').action = "{{ route('admin.services.categories.store') }}";
        toggleModal('modal-category');
    }

    function editCategory(category) {
        openCategoryModal();
        document.getElementById('modal-category-title').textContent = 'Editar Categoría';
        document.getElementById('method-category').innerHTML = '@method("PUT")';
        document.getElementById('form-category').action = `/admin/servicios/categories/${category.id}`;
        
        document.getElementById('cat-name').value = category.name;
        document.getElementById('cat-parent').value = category.parent_id || '';
    }

    function editService(service) {
        document.getElementById('form-service').action = `/admin/servicios/${service.id}`;
        document.getElementById('service-category').value = service.category_id || '';
        document.getElementById('service-slug').value = service.slug || '';
        toggleModal('modal-service');
    }

    document.getElementById('form-service')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        // We have to parse _token, _method and other fields
        const data = Object.fromEntries(formData.entries());

        fetch(this.action, {
            method: 'POST', // The _method=PUT is in the data, but we can just send POST and Laravel will parse _method
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(res => res.json().then(d => ({status: res.status, body: d})))
        .then(res => {
            if(res.status === 200 && res.body.success) {
                showAlert(res.body.message, 'success');
                toggleModal('modal-service');
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert(res.body.message || 'Error al actualizar', 'error');
            }
        })
        .catch(err => showAlert('Ocurrió un error', 'error'));
    });

    function updateServiceStatus(id, status) {
        if(status === 'suspended' && !confirm('¿Seguro que deseas suspender este servicio?')) return;
        
        fetch(`/admin/servicios/${id}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ status })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                showAlert(data.message);
                location.reload();
            }
        });
    }

    function deleteService(id) {
        if(!confirm('¿Eliminar servicio permanentemente?')) return;
        fetch(`/admin/servicios/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                showAlert(data.message);
                location.reload();
            }
        });
    }

    function toggleCategoryStatus(id, btnElement) {
        fetch(`/admin/servicios/categories/${id}/toggle-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json().then(data => ({status: res.status, body: data})))
        .then(res => {
            if(res.status === 200 && res.body.success) {
                showAlert(res.body.message, 'success');
                const row = document.getElementById(`row-cat-${id}`);
                const badge = document.getElementById(`badge-cat-${id}`);
                const icon = btnElement.querySelector('ion-icon');

                if (res.body.is_active) {
                    row.classList.remove('opacity-50');
                    badge.className = 'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500/10 text-green-500 border border-green-500/20';
                    badge.innerText = 'Activo';
                    icon.name = 'eye-outline';
                    btnElement.title = 'Desactivar';
                } else {
                    row.classList.add('opacity-50');
                    badge.className = 'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/10 text-red-500 border border-red-500/20';
                    badge.innerText = 'Inactivo';
                    icon.name = 'eye-off-outline';
                    btnElement.title = 'Activar';
                }
            } else {
                showAlert(res.body.message || 'Error al actualizar el estado', 'error');
            }
        })
        .catch(err => {
            showAlert('Ocurrió un error en el servidor.', 'error');
        });
    }
</script>
