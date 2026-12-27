<script>
    // Edit resource modal toggle
    document.getElementById('edit-resource-notify').addEventListener('change', function() {
        document.getElementById('edit-resource-notes-container').classList.toggle('hidden', !this.checked);
    });
    function openEditModal(id, title, price, slug, typeId, categoryId) {
        document.getElementById('edit-resource-id').value = id;
        document.getElementById('edit-resource-title').value = title;
        document.getElementById('edit-resource-price').value = price;
        document.getElementById('edit-resource-slug').value = slug || '';
        document.getElementById('edit-resource-type').value = typeId || '';
        document.getElementById('edit-resource-category').value = categoryId || '';
        document.getElementById('edit-resource-notify').checked = false;
        document.getElementById('edit-resource-notes').value = '';
        document.getElementById('edit-resource-notes-container').classList.add('hidden');
        toggleModal('modal-edit-resource');
    }
    document.getElementById('edit-resource-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        const id = document.getElementById('edit-resource-id').value;
        const notifyUser = document.getElementById('edit-resource-notify').checked;
        const payload = {
            title: document.getElementById('edit-resource-title').value,
            price: parseFloat(document.getElementById('edit-resource-price').value),
            slug: document.getElementById('edit-resource-slug').value,
            resource_type_id: document.getElementById('edit-resource-type').value,
            resource_category_id: document.getElementById('edit-resource-category').value,
            notify_user: notifyUser,
            admin_notes: notifyUser ? document.getElementById('edit-resource-notes').value : null
        };
        try {
            const res = await fetch(`/admin/recursos/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if(data.success) {
                toggleModal('modal-edit-resource');
                // Show success and reload
                alert(data.message);
                location.reload();
            } else {
                alert(data.message || 'Error al guardar');
            }
        } catch(e) {
            console.error(e);
            alert('Error al guardar los cambios');
        }
    });
</script>
<script>
    function switchTab(tabName) {
        const tabs = ['resources', 'types', 'categories', 'usages', 'licenses'];
        tabs.forEach(t => {
            const tabEl = document.getElementById(`tab-${t}`);
            const btnEl = document.getElementById(`tab-btn-${t}`);
            if(tabEl && btnEl) {
                tabEl.classList.add('hidden');
                btnEl.classList.remove('tab-active');
                btnEl.classList.add('tab-inactive');
            }
        });
        document.getElementById(`tab-${tabName}`).classList.remove('hidden');
        const activeBtn = document.getElementById(`tab-btn-${tabName}`);
        activeBtn.classList.remove('tab-inactive');
        activeBtn.classList.add('tab-active');
    }
    function toggleModal(modalId, title = '', typeId = null) {
        const modal = document.getElementById(modalId);
        if (modal.classList.contains('hidden')) {
            modal.classList.remove('hidden');
            if(title && modalId === 'modal-specs') {
                document.getElementById('modal-specs-title').textContent = title;
            }
            if(typeId && modalId === 'modal-specs') {
                document.getElementById('current_type_id').value = typeId;
                loadSpecs(typeId);
            }
        } else {
            modal.classList.add('hidden');
        }
    }
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.remove('hidden');
        // Reset form to CREATE mode
        const formTypes = {
            'modal-type': { title: 'Nuevo Tipo de Recurso', action: '{{ route("admin.resources.types.store") }}', fields: ['type-name', 'type-slug', 'type-icon'], methodDiv: 'method-type' },
            'modal-category': { title: 'Nueva Categoría', action: '{{ route("admin.resources.categories.store") }}', fields: ['category-name', 'category-slug', 'category-parent'], methodDiv: 'method-category' },
            'modal-usage': { title: 'Nuevo Tipo de Uso', action: '{{ route("admin.resources.usages.store") }}', fields: ['usage-name', 'usage-description'], methodDiv: 'method-usage' },
            'modal-license': { title: 'Nueva Licencia', action: '{{ route("admin.resources.licenses.store") }}', fields: ['license-name', 'license-url'], methodDiv: 'method-license' }
        };
        if(formTypes[modalId]) {
            const config = formTypes[modalId];
            document.getElementById(modalId + '-title').textContent = config.title;
            const form = document.querySelector(`#${modalId} form`);
            form.action = config.action;
            document.getElementById(config.methodDiv).innerHTML = ''; // Remove PUT method
            config.fields.forEach(field => {
                const el = document.getElementById(field);
                if(el) el.value = '';
            });
        }
    }
    // Edit Helpers
    function editType(data) {
        openModal('modal-type');
        document.getElementById('modal-type-title').textContent = 'Editar Tipo de Recurso';
        document.getElementById('form-type').action = `/admin/recursos/types/${data.id}`;
        document.getElementById('method-type').innerHTML = '@method("PUT")';
        document.getElementById('type-name').value = data.name;
        document.getElementById('type-slug').value = data.slug;
        document.getElementById('type-icon').value = data.icon;
    }
    function editCategory(data) {
        openModal('modal-category');
        document.getElementById('modal-category-title').textContent = 'Editar Categoría';
        document.getElementById('form-category').action = `/admin/recursos/categories/${data.id}`;
        document.getElementById('method-category').innerHTML = '@method("PUT")';
        document.getElementById('category-name').value = data.name;
        document.getElementById('category-slug').value = data.slug;
        document.getElementById('category-parent').value = data.parent_id || '';
    }
    function editUsage(data) {
        openModal('modal-usage');
        document.getElementById('modal-usage-title').textContent = 'Editar Tipo de Uso';
        document.getElementById('form-usage').action = `/admin/recursos/usages/${data.id}`;
        document.getElementById('method-usage').innerHTML = '@method("PUT")';
        document.getElementById('usage-name').value = data.name;
        document.getElementById('usage-description').value = data.description || '';
    }
    function editLicense(data) {
        openModal('modal-license');
        document.getElementById('modal-license-title').textContent = 'Editar Licencia';
        document.getElementById('form-license').action = `/admin/recursos/licenses/${data.id}`;
        document.getElementById('method-license').innerHTML = '@method("PUT")';
        document.getElementById('license-name').value = data.name;
        document.getElementById('license-url').value = data.reference_url || '';
    }
    async function loadSpecs(typeId) {
         const tbody = document.getElementById('specs_table_body');
         tbody.innerHTML = '<tr><td colspan="6" class="p-3 text-center text-gray-500">Cargando...</td></tr>';
         try {
             const res = await fetch(`/admin/recursos/types/${typeId}/specs`);
             const specs = await res.json();
             tbody.innerHTML = '';
             if(specs.length === 0) {
                 tbody.innerHTML = '<tr><td colspan="6" class="p-3 text-center text-gray-500">No hay especificaciones definidas.</td></tr>';
                 return;
             }
             specs.forEach((spec, index) => {
                 const iconHtml = spec.icon ? `<ion-icon name="${spec.icon}" class="text-gold-400"></ion-icon> ${spec.icon}` : '<span class="text-gray-500">-</span>';
                 const linkBadge = spec.is_link_button ? '<span class="bg-gold-400/10 text-gold-400 px-1.5 py-0.5 rounded text-[10px] border border-gold-400/20">Sí</span>' : '<span class="text-gray-500">-</span>';
                 const row = `
                    <tr data-id="${spec.id}" class="group">
                        <td class="p-2 text-center">
                            <div class="flex flex-col gap-0.5">
                                <button onclick="moveSpec(${spec.id}, 'up')" class="text-gray-500 hover:text-white text-xs ${index === 0 ? 'invisible' : ''}"><ion-icon name="chevron-up"></ion-icon></button>
                                <button onclick="moveSpec(${spec.id}, 'down')" class="text-gray-500 hover:text-white text-xs ${index === specs.length - 1 ? 'invisible' : ''}"><ion-icon name="chevron-down"></ion-icon></button>
                            </div>
                        </td>
                        <td class="p-3">${spec.label}</td>
                        <td class="p-3"><span class="bg-blue-500/10 text-blue-400 px-2 py-0.5 rounded text-xs border border-blue-500/20">${spec.type}</span></td>
                        <td class="p-3 text-sm">${iconHtml}</td>
                        <td class="p-3 text-center">${linkBadge}</td>
                        <td class="p-3 text-center">
                            <button onclick='editSpec(${JSON.stringify(spec)})' class="text-blue-400 hover:text-blue-300 mr-2"><ion-icon name="create-outline"></ion-icon></button>
                            <button onclick="deleteSpec(${spec.id})" class="text-red-500 hover:text-red-400"><ion-icon name="trash-outline"></ion-icon></button>
                        </td>
                    </tr>
                 `;
                 tbody.innerHTML += row;
             });
         } catch(e) {
             console.error(e);
             tbody.innerHTML = '<tr><td colspan="6" class="p-3 text-center text-red-500">Error al cargar datos.</td></tr>';
         }
    }
    function editSpec(spec) {
        document.getElementById('edit_spec_id').value = spec.id;
        document.getElementById('new_spec_label').value = spec.label;
        document.getElementById('new_spec_type').value = spec.type;
        document.getElementById('new_spec_icon').value = spec.icon || '';
        document.getElementById('new_spec_link_button').checked = spec.is_link_button;
        document.getElementById('spec-form-title').innerHTML = '<ion-icon name="create"></ion-icon> Editar Especificación';
        document.getElementById('save-spec-btn').textContent = 'Guardar Cambios';
        document.getElementById('cancel-edit-btn').classList.remove('hidden');
    }
    function cancelEditSpec() {
        document.getElementById('edit_spec_id').value = '';
        document.getElementById('new_spec_label').value = '';
        document.getElementById('new_spec_type').value = 'text';
        document.getElementById('new_spec_icon').value = '';
        document.getElementById('new_spec_link_button').checked = false;
        document.getElementById('spec-form-title').innerHTML = '<ion-icon name="add"></ion-icon> Agregar Nueva Especificación';
        document.getElementById('save-spec-btn').textContent = 'Agregar Campo';
        document.getElementById('cancel-edit-btn').classList.add('hidden');
    }
    async function saveSpec() {
        const editId = document.getElementById('edit_spec_id').value;
        const typeId = document.getElementById('current_type_id').value;
        const label = document.getElementById('new_spec_label').value;
        const type = document.getElementById('new_spec_type').value;
        const icon = document.getElementById('new_spec_icon').value;
        const isLinkButton = document.getElementById('new_spec_link_button').checked;
        if(!label) return alert("El nombre del campo es obligatorio");
        const url = editId ? `/admin/recursos/specs/${editId}` : '/admin/recursos/specs';
        const method = editId ? 'PUT' : 'POST';
        try {
            const res = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    resource_type_id: typeId,
                    label: label,
                    type: type,
                    icon: icon || null,
                    is_link_button: isLinkButton
                })
            });
            const data = await res.json();
            if(data.success) {
                cancelEditSpec(); // Reset form
                loadSpecs(typeId); // Reload list
            } else {
                alert('Error al guardar');
            }
        } catch(e) {
            console.error(e);
            alert('Error de conexión');
        }
    }
    async function moveSpec(specId, direction) {
        const typeId = document.getElementById('current_type_id').value;
        const tbody = document.getElementById('specs_table_body');
        const rows = Array.from(tbody.querySelectorAll('tr[data-id]'));
        const currentIndex = rows.findIndex(r => r.dataset.id == specId);
        if(currentIndex === -1) return;
        const targetIndex = direction === 'up' ? currentIndex - 1 : currentIndex + 1;
        if(targetIndex < 0 || targetIndex >= rows.length) return;
        // Build new order
        const specs = rows.map((r, i) => ({
            id: parseInt(r.dataset.id),
            sort_order: i
        }));
        // Swap
        [specs[currentIndex].sort_order, specs[targetIndex].sort_order] = [specs[targetIndex].sort_order, specs[currentIndex].sort_order];
        try {
            const res = await fetch('/admin/recursos/specs/reorder', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ specs })
            });
            const data = await res.json();
            if(data.success) {
                loadSpecs(typeId);
            }
        } catch(e) {
            console.error(e);
        }
    }
    async function deleteSpec(id) {
        if(!confirm('¿Eliminar esta especificación?')) return;
        try {
             const res = await fetch(`/admin/recursos/specs/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
             const data = await res.json();
             if(data.success) {
                 const typeId = document.getElementById('current_type_id').value;
                 loadSpecs(typeId);
             } else {
                 alert('Error al eliminar');
             }
        } catch(e) {
             console.error(e);
             alert('Error de conexión');
        }
    }
    // ===== Resource Management Functions =====
    let currentResourceId = null;
    function showAlert(message, type = 'success') {
        const container = document.getElementById('alert-container');
        const alertClass = type === 'success' ? 'bg-green-500/10 border-green-500/20 text-green-400' : 'bg-red-500/10 border-red-500/20 text-red-400';
        const icon = type === 'success' ? 'checkmark-circle' : 'alert-circle';
        container.innerHTML = `
            <div class="${alertClass} border p-4 rounded-lg flex items-center gap-2 animate-fade-in mb-4">
                <ion-icon name="${icon}" class="text-xl"></ion-icon>
                ${message}
            </div>
        `;
        setTimeout(() => {
            container.innerHTML = '';
        }, 3000);
    }
    function viewNotes(id, notes) {
        document.getElementById('partner-notes-content').textContent = notes || 'Sin comentarios';
        toggleModal('modal-resource-view');
    }
    function openStatusModal(id, status) {
        currentResourceId = id;
        document.getElementById('status-resource-id').value = id;
        document.getElementById('status-new-value').value = status;
        document.getElementById('admin-notes').value = '';
        const titles = {
            'active': 'Aprobar Recurso',
            'rejected': 'Rechazar Recurso',
            'hidden': 'Ocultar Recurso'
        };
        const subtitles = {
            'active': 'El recurso será publicado y visible para todos',
            'rejected': 'El partner recibirá un email con el motivo',
            'hidden': 'El recurso no será visible públicamente'
        };
        document.getElementById('status-modal-title').textContent = titles[status] || 'Cambiar Estado';
        document.getElementById('status-modal-subtitle').textContent = subtitles[status] || 'Proporciona un motivo opcional';
        toggleModal('modal-status');
    }
    // Status form submit handler
    document.getElementById('status-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        const id = document.getElementById('status-resource-id').value;
        const status = document.getElementById('status-new-value').value;
        const adminNotes = document.getElementById('admin-notes').value;
        const btn = document.getElementById('status-submit-btn');
        const originalHTML = btn.innerHTML;
        btn.innerHTML = '<ion-icon name="sync" class="animate-spin"></ion-icon> Procesando...';
        btn.disabled = true;
        try {
            const res = await fetch(`/admin/recursos/${id}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status, admin_notes: adminNotes })
            });
            const data = await res.json();
            if(data.success) {
                toggleModal('modal-status');
                showAlert(data.message);
                setTimeout(() => location.reload(), 1500);
            } else {
                showAlert('Error al actualizar estado', 'error');
            }
        } catch(e) {
            console.error(e);
            showAlert('Error de conexión', 'error');
        } finally {
            btn.innerHTML = originalHTML;
            btn.disabled = false;
        }
    });
    async function deleteResource(id) {
        if(!confirm('¿Eliminar este recurso permanentemente?')) return;
        try {
            const res = await fetch(`/admin/recursos/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();
            if(data.success) {
                showAlert('Recurso eliminado correctamente');
                location.reload();
            } else {
                showAlert('Error al eliminar recurso', 'error');
            }
        } catch(e) {
            console.error(e);
            showAlert('Error de conexión', 'error');
        }
    }
    async function toggleTypeStatus(id, btnElement) {
        try {
            if (btnElement) btnElement.disabled = true;
            const res = await fetch(`/admin/recursos/types/${id}/toggle-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const data = await res.json();
            if(data.success) {
                showAlert(data.message, 'success');
                
                if (btnElement) {
                    const card = document.getElementById(`type-card-${id}`);
                    const iconContainer = document.getElementById(`type-icon-container-${id}`);
                    const icon = btnElement.querySelector('ion-icon');
                    
                    if (data.is_active) {
                        if(card) card.classList.remove('opacity-60', 'grayscale');
                        btnElement.className = 'p-1.5 text-green-500 hover:text-green-400';
                        btnElement.title = 'Desactivar';
                        if(icon) icon.setAttribute('name', 'eye-outline');
                        
                        if (iconContainer) {
                            const badge = iconContainer.querySelector('.type-inactive-badge');
                            if (badge) badge.remove();
                        }
                    } else {
                        if(card) card.classList.add('opacity-60', 'grayscale');
                        btnElement.className = 'p-1.5 text-gray-500 hover:text-gray-400';
                        btnElement.title = 'Activar';
                        if(icon) icon.setAttribute('name', 'eye-off-outline');
                        
                        if (iconContainer && !iconContainer.querySelector('.type-inactive-badge')) {
                            iconContainer.insertAdjacentHTML('beforeend', '<div class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full border-2 border-dark-card type-inactive-badge" title="Inactivo"></div>');
                        }
                    }
                }
            } else {
                showAlert(data.message || 'Error al cambiar estado', 'error');
            }
        } catch(e) {
            console.error(e);
            showAlert('Error de conexión', 'error');
        } finally {
            if (btnElement) btnElement.disabled = false;
        }
    }

    async function toggleCategoryStatus(id, btnElement) {
        try {
            if (btnElement) btnElement.disabled = true;
            const res = await fetch(`/admin/recursos/categories/${id}/toggle-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const data = await res.json();
            if(data.success) {
                showAlert(data.message, 'success');
                
                if (btnElement) {
                    const row = document.getElementById(`category-row-${id}`);
                    const nameCell = document.getElementById(`category-name-cell-${id}`);
                    const icon = btnElement.querySelector('ion-icon');
                    
                    if (data.is_active) {
                        if(row) row.classList.remove('opacity-60', 'grayscale');
                        btnElement.className = 'text-green-500 hover:text-green-400';
                        btnElement.title = 'Desactivar';
                        if(icon) icon.setAttribute('name', 'eye-outline');
                        
                        if (nameCell) {
                            const badge = nameCell.querySelector('.category-inactive-badge');
                            if (badge) badge.remove();
                        }
                    } else {
                        if(row) row.classList.add('opacity-60', 'grayscale');
                        btnElement.className = 'text-gray-500 hover:text-gray-400';
                        btnElement.title = 'Activar';
                        if(icon) icon.setAttribute('name', 'eye-off-outline');
                        
                        if (nameCell && !nameCell.querySelector('.category-inactive-badge')) {
                            const referenceElement = nameCell.querySelector('span') || nameCell.lastElementChild;
                            if(referenceElement) {
                                referenceElement.insertAdjacentHTML('beforebegin', '<div class="w-2 h-2 bg-red-500 rounded-full category-inactive-badge" title="Inactivo"></div> ');
                            } else {
                                nameCell.insertAdjacentHTML('afterbegin', '<div class="w-2 h-2 bg-red-500 rounded-full category-inactive-badge" title="Inactivo"></div> ');
                            }
                        }
                    }
                }
            } else {
                showAlert(data.message || 'Error al cambiar estado', 'error');
            }
        } catch(e) {
            console.error(e);
            showAlert('Error de conexión', 'error');
        } finally {
            if (btnElement) btnElement.disabled = false;
        }
    }
</script>
