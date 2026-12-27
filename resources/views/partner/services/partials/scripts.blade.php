
<script>
    const serviceId = {{ $service->id ?? 'null' }};
    let currentServiceSlug = '{{ $service->slug ?? '' }}';
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const bunnyStreamActive = @json((bool) \App\Models\Setting::get('bunny_active', false));
    const serviceUpdateUrlTemplate = '{{ route('partner.services.update', ['service' => '__SERVICE__']) }}';
    const serviceCheckSlugUrlTemplate = '{{ route('partner.services.check-slug', ['service' => '__SERVICE__']) }}';
    const serviceUploadImageUrlTemplate = '{{ route('partner.services.upload-image', ['service' => '__SERVICE__']) }}';
    const serviceGalleryDeleteUrlTemplate = '{{ route('partner.services.delete-image', ['service' => '__SERVICE__', 'image' => '__IMAGE__']) }}';
    const serviceCreatePromoVideoUrlTemplate = '{{ route('partner.services.create-promo-video', ['service' => '__SERVICE__']) }}';
    let serviceSlugLocked = @json(filled($service->slug_locked_at ?? null));
    let serviceSlugTouched = false;
    let serviceSlugValidationTimer = null;
    function buildServiceUpdateUrl() {
        return serviceUpdateUrlTemplate.replace('__SERVICE__', currentServiceSlug);
    }
    function buildServiceCheckSlugUrl(slug) {
        const url = serviceCheckSlugUrlTemplate.replace('__SERVICE__', currentServiceSlug);
        return `${url}?slug=${encodeURIComponent(slug)}`;
    }
    function buildServiceUploadImageUrl() {
        return serviceUploadImageUrlTemplate.replace('__SERVICE__', currentServiceSlug);
    }
    function buildServiceDeleteImageUrl(imageId) {
        return serviceGalleryDeleteUrlTemplate
            .replace('__SERVICE__', currentServiceSlug)
            .replace('__IMAGE__', imageId);
    }
    function buildServiceCreatePromoVideoUrl() {
        return serviceCreatePromoVideoUrlTemplate.replace('__SERVICE__', currentServiceSlug);
    }
    function slugifyServiceValue(value) {
        return String(value || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '')
            .replace(/-{2,}/g, '-');
    }
    function initializeServiceSlugField() {
        const titleInput = document.getElementById('service-title');
        const slugInput = document.getElementById('service-slug');

        if (!titleInput || !slugInput) {
            return;
        }

        if (serviceSlugLocked) {
            slugInput.disabled = true;
            slugInput.classList.add('cursor-not-allowed', 'opacity-60');
            renderServiceSlugStatus('locked', 'Si deseas forzar el cambio, comunicate con el administrador.');
            return;
        }

        serviceSlugTouched = slugInput.value.trim() !== '' && slugInput.value !== slugifyServiceValue(titleInput.value);

        slugInput.addEventListener('input', function() {
            serviceSlugTouched = true;
            this.value = slugifyServiceValue(this.value);
            scheduleServiceSlugValidation(this.value);
        });

        titleInput.addEventListener('input', function() {
            if (!serviceSlugTouched) {
                slugInput.value = slugifyServiceValue(this.value);
                scheduleServiceSlugValidation(slugInput.value);
            }
        });

        scheduleServiceSlugValidation(slugInput.value);
    }
    function renderServiceSlugStatus(state, message = '') {
        const container = document.getElementById('service-slug-status');
        const dot = document.getElementById('service-slug-status-dot');
        const text = document.getElementById('service-slug-status-text');

        if (!container || !dot || !text) {
            return;
        }

        const states = {
            idle: ['hidden', 'bg-gray-500', 'text-gray-500'],
            checking: ['flex', 'bg-yellow-400', 'text-yellow-400'],
            available: ['flex', 'bg-green-500', 'text-green-400'],
            unavailable: ['flex', 'bg-red-500', 'text-red-400'],
            locked: ['flex', 'bg-blue-500', 'text-blue-400'],
        };

        const [displayClass, dotClass, textClass] = states[state] || states.idle;

        container.classList.toggle('hidden', displayClass === 'hidden');
        container.classList.toggle('flex', displayClass === 'flex');
        dot.className = `w-2 h-2 rounded-full ${dotClass}`;
        text.className = textClass;
        text.textContent = message;
    }
    function scheduleServiceSlugValidation(value) {
        clearTimeout(serviceSlugValidationTimer);

        if (serviceSlugLocked) {
            renderServiceSlugStatus('locked', 'Si deseas forzar el cambio, comunicate con el administrador.');
            return;
        }

        const normalizedValue = slugifyServiceValue(value);

        if (!normalizedValue) {
            renderServiceSlugStatus('idle');
            return;
        }

        renderServiceSlugStatus('checking', 'Comprobando disponibilidad...');

        serviceSlugValidationTimer = setTimeout(() => {
            validateServiceSlugAvailability(normalizedValue);
        }, 350);
    }
    async function validateServiceSlugAvailability(value) {
        try {
            const response = await fetch(buildServiceCheckSlugUrl(value), {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                renderServiceSlugStatus('unavailable', result.error || 'No se pudo validar la URL.');
                return;
            }

            const slugInput = document.getElementById('service-slug');

            if (slugInput && result.slug && slugInput.value !== result.slug) {
                slugInput.value = result.slug;
            }

            renderServiceSlugStatus(result.available ? 'available' : 'unavailable', result.message);
        } catch (error) {
            renderServiceSlugStatus('unavailable', 'No se pudo validar la URL.');
        }
    }
    function updateServiceSlugAfterSave(result) {
        const newSlug = result?.service?.slug;
        const editUrl = result?.edit_url;
        const slugInput = document.getElementById('service-slug');

        if (!newSlug) {
            return;
        }

        currentServiceSlug = newSlug;
        serviceSlugLocked = Boolean(result?.service?.slug_locked_at || serviceSlugLocked);

        if (slugInput) {
            slugInput.value = newSlug;
            slugInput.disabled = serviceSlugLocked;
            slugInput.classList.toggle('cursor-not-allowed', serviceSlugLocked);
            slugInput.classList.toggle('opacity-60', serviceSlugLocked);
        }

        if (editUrl) {
            window.history.replaceState({}, '', editUrl);
        }

        if (serviceSlugLocked) {
            renderServiceSlugStatus('locked', 'Si deseas forzar el cambio, comunicate con el administrador.');
        }
    }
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
        if (!confirm('¿Publicar este servicio ahora? Estará visible para todos los usuarios.')) return;
        submitWithAction('publish_now');
    }
    function submitForReview() {
        if (!confirm('¿Enviar este servicio a revisión? Un administrador lo revisará antes de publicarlo.')) return;
        submitWithAction('submit_for_review');
    }
    function saveAsDraft() {
        submitWithAction('save_draft');
    }
    function changeStatus(newStatus) {
        if (!confirm('¿Cambiar el estado del servicio?')) return;
        submitWithAction('change_status', newStatus);
    }
    async function submitWithAction(action, status = null) {
        const btn = document.getElementById('save-btn');
        const originalContent = btn.innerHTML;
        btn.innerHTML = '<ion-icon name="sync" class="animate-spin"></ion-icon> Procesando...';
        btn.disabled = true;
        try {
            const data = {
                title: document.getElementById('service-title').value,
                slug: document.getElementById('service-slug')?.value || '',
                related_course_id: document.getElementById('service-related-course')?.value || null,
                category_id: document.getElementById('service-category').value,
                languages: document.getElementById('service-languages').value,
                description: document.getElementById('description-editor').innerHTML,
                includes: getIncludes(),
                packages: getPackages(),
                faqs: getFaqs(),
                ...getServiceMediaPayload(),
            };
            if (action === 'publish_now') {
                data.publish_now = '1';
            } else if (action === 'submit_for_review') {
                data.submit_for_review = '1';
            } else if (action === 'change_status' && status) {
                data.status = status;
            }
            const response = await fetch(buildServiceUpdateUrl(), {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(data)
            });
            const result = await response.json();
            if (result.success) {
                updateServiceSlugAfterSave(result);
                const message = action === 'publish_now' ? '¡Servicio publicado exitosamente!' :
                               action === 'submit_for_review' ? 'Servicio enviado a revisión' :
                               'Cambios guardados';
                showToast(message);
                if (action === 'publish_now' || action === 'submit_for_review' || action === 'change_status') {
                    setTimeout(() => location.reload(), 1500);
                }
            } else {
                showToast(result.error || 'Error al procesar', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('Error de conexión', 'error');
        } finally {
            btn.innerHTML = originalContent;
            btn.disabled = false;
        }
    }
    const initialIncludes = {!! json_encode($service->includes ?? []) !!};
    const initialFaqs = {!! json_encode($service->faqs->map(fn($f) => ['q' => $f->question, 'a' => $f->answer])->toArray() ?? []) !!};
    const dbPackages = {!! json_encode($service->packages->map(fn($p) => [
        'name' => $p->name,
        'description' => $p->description,
        'price' => $p->price,
        'delivery_days' => $p->delivery_days,
        'revisions' => $p->revisions,
        'billing_type' => $p->billing_type,
        'billing_interval_unit' => $p->billing_interval_unit,
        'billing_interval_count' => $p->billing_interval_count,
        'features' => $p->features ?? [],
        'is_featured' => $p->is_featured,
    ])->toArray() ?? []) !!};
    const defaultPackagesTable = {
        plans: ['BÁSICO', 'ESTÁNDAR', 'PREMIUM'],
        rows: [
            { type: 'text', attr: 'Descripción Corta', values: ['Plan básico', 'Plan estándar', 'Plan completo'], isFixed: true },
            { type: 'text', attr: 'Precio ($ USD)', values: ['80', '150', '300'], isBold: true, isFixed: true },
            { type: 'check', attr: 'Característica 1', values: [true, true, true] },
            { type: 'check', attr: 'Característica 2', values: [false, true, true] },
        ]
    };
    const defaultPackageBillingConfig = {
        billing_type: 'one_time',
        billing_interval_unit: 'month',
        billing_interval_count: 1,
    };
    const billingUnitLabels = {
        day: 'Días',
        month: 'Meses',
        year: 'Años',
    };
    function normalizePackageBillingConfig(config = {}) {
        const billingType = config?.billing_type === 'recurring' ? 'recurring' : 'one_time';
        const intervalUnit = ['day', 'month', 'year'].includes(config?.billing_interval_unit)
            ? config.billing_interval_unit
            : defaultPackageBillingConfig.billing_interval_unit;
        const parsedCount = Number.parseInt(config?.billing_interval_count, 10);
        const intervalCount = Number.isFinite(parsedCount) && parsedCount > 0
            ? parsedCount
            : defaultPackageBillingConfig.billing_interval_count;

        return {
            billing_type: billingType,
            billing_interval_unit: billingType === 'recurring' ? intervalUnit : null,
            billing_interval_count: billingType === 'recurring' ? intervalCount : null,
        };
    }
    function getPackagePlanNames() {
        return Array.from(document.querySelectorAll('#header-row .plan-name')).map((input, index) => input.value.trim() || `PLAN ${index + 1}`);
    }
    function getPackageBillingConfigsFromDom() {
        return Array.from(document.querySelectorAll('.package-billing-card')).map((card) => {
            const billingType = card.querySelector('.package-billing-type')?.value;
            const billingIntervalUnit = card.querySelector('.package-billing-unit')?.value;
            const billingIntervalCount = card.querySelector('.package-billing-count')?.value;

            return normalizePackageBillingConfig({
                billing_type: billingType,
                billing_interval_unit: billingIntervalUnit,
                billing_interval_count: billingIntervalCount,
            });
        });
    }
    function updatePackageBillingCardState(card) {
        if (!card) {
            return;
        }

        const billingType = card.querySelector('.package-billing-type')?.value;
        const recurringFields = card.querySelector('.package-billing-recurring-fields');
        const intervalUnit = card.querySelector('.package-billing-unit');
        const intervalCount = card.querySelector('.package-billing-count');
        const summary = card.querySelector('.package-billing-summary');
        const isRecurring = billingType === 'recurring';

        recurringFields?.classList.toggle('hidden', !isRecurring);

        if (intervalUnit) {
            intervalUnit.disabled = !isRecurring;
        }

        if (intervalCount) {
            intervalCount.disabled = !isRecurring;
        }

        if (!summary) {
            return;
        }

        if (!isRecurring) {
            summary.textContent = 'Pago único sin renovación.';
            return;
        }

        const normalizedConfig = normalizePackageBillingConfig({
            billing_type: billingType,
            billing_interval_unit: intervalUnit?.value,
            billing_interval_count: intervalCount?.value,
        });

        summary.textContent = `Se cobrará cada ${normalizedConfig.billing_interval_count} ${billingUnitLabels[normalizedConfig.billing_interval_unit].toLowerCase()}.`;
    }
    function renderPackageBillingConfigs(packageConfigs = null) {
        const container = document.getElementById('package-billing-configs');

        if (!container) {
            return;
        }

        const planNames = getPackagePlanNames();
        const normalizedConfigs = (packageConfigs ?? getPackageBillingConfigsFromDom()).map((config) => normalizePackageBillingConfig(config));

        if (planNames.length === 0) {
            container.innerHTML = '';
            return;
        }

        container.innerHTML = planNames.map((planName, index) => {
            const config = normalizedConfigs[index] ?? normalizePackageBillingConfig();
            const isRecurring = config.billing_type === 'recurring';

            return `
                <div class="package-billing-card rounded-2xl border border-dark-border bg-dark-input/70 p-4 space-y-4" data-package-index="${index}">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-500">Plan ${index + 1}</p>
                            <h4 class="package-billing-plan-name text-sm font-bold text-white">${planName}</h4>
                        </div>
                        <span class="rounded-full border border-dark-border bg-dark-card px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-gray-400">Cobro</span>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-gray-300">Tipo de pago</label>
                        <select class="package-billing-type w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-gold-400 transition-colors">
                            <option value="one_time" ${config.billing_type === 'one_time' ? 'selected' : ''}>Pago único</option>
                            <option value="recurring" ${config.billing_type === 'recurring' ? 'selected' : ''}>Renovable</option>
                        </select>
                    </div>
                    <div class="package-billing-recurring-fields grid grid-cols-1 sm:grid-cols-[minmax(0,120px)_1fr] gap-3 ${isRecurring ? '' : 'hidden'}">
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-gray-300">Cantidad</label>
                            <input type="number" min="1" max="3650" value="${config.billing_interval_count ?? defaultPackageBillingConfig.billing_interval_count}" class="package-billing-count w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-gold-400 transition-colors" ${isRecurring ? '' : 'disabled'}>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-gray-300">Unidad</label>
                            <select class="package-billing-unit w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-gold-400 transition-colors" ${isRecurring ? '' : 'disabled'}>
                                <option value="day" ${config.billing_interval_unit === 'day' ? 'selected' : ''}>Días</option>
                                <option value="month" ${config.billing_interval_unit === 'month' ? 'selected' : ''}>Meses</option>
                                <option value="year" ${config.billing_interval_unit === 'year' ? 'selected' : ''}>Años</option>
                            </select>
                        </div>
                    </div>
                    <p class="package-billing-summary text-xs text-gray-500">${isRecurring ? `Se cobrará cada ${config.billing_interval_count} ${billingUnitLabels[config.billing_interval_unit].toLowerCase()}.` : 'Pago único sin renovación.'}</p>
                </div>
            `;
        }).join('');

        container.querySelectorAll('.package-billing-card').forEach((card) => updatePackageBillingCardState(card));
    }
    function dbToTableFormat(packages) {
        if (!packages || packages.length === 0) return null;
        const plans = packages.map(p => p.name);
        const rows = [
            { type: 'text', attr: 'Descripción Corta', values: packages.map(p => p.description || ''), isFixed: true },
            { type: 'text', attr: 'Precio ($ USD)', values: packages.map(p => String(p.price || 0)), isBold: true, isFixed: true },
        ];
        if (packages[0] && packages[0].features) {
            packages[0].features.forEach(feat => {
                const isCheckRow = packages.every(p => {
                    const f = (p.features || []).find(x => x.name === feat.name);
                    return f ? typeof f.included === 'boolean' : true;
                });
                if (isCheckRow) {
                    rows.push({
                        type: 'check',
                        attr: feat.name,
                        values: packages.map(p => {
                            const f = (p.features || []).find(x => x.name === feat.name);
                            return f ? f.included : false;
                        })
                    });
                } else {
                    rows.push({
                        type: 'text',
                        attr: feat.name,
                        values: packages.map(p => {
                            const f = (p.features || []).find(x => x.name === feat.name);
                            return f ? f.included : '';
                        })
                    });
                }
            });
        }
        return { plans, rows };
    }
    function switchTab(tabName) {
        ['general', 'details', 'packages', 'faq'].forEach(t => {
            document.getElementById('view-' + t).classList.add('hidden');
            const btn = document.getElementById('tab-' + t);
            btn.classList.remove('bg-gold-400', 'text-black');
            btn.classList.add('text-gray-500');
            if(!btn.classList.contains('hover:bg-dark-hover')) btn.classList.add('hover:bg-dark-hover', 'hover:text-white');
        });
        document.getElementById('view-' + tabName).classList.remove('hidden');
        const activeBtn = document.getElementById('tab-' + tabName);
        activeBtn.classList.remove('text-gray-500', 'hover:bg-dark-hover', 'hover:text-white');
        activeBtn.classList.add('bg-gold-400', 'text-black');
    }
    function formatDoc(cmd, value = null) {
        document.execCommand(cmd, false, value);
        document.getElementById('description-editor').focus();
    }
    function addIncludeRow(value = '') {
        const container = document.getElementById('includes-container');
        const rowId = 'inc-' + Date.now();
        const escapedValue = value.replace(/"/g, '&quot;');
        const html = `
            <div id="${rowId}" class="flex gap-2 items-center animate-fade-in-up">
                <ion-icon name="checkmark-circle" class="text-gold-400 text-lg flex-shrink-0"></ion-icon>
                <input type="text" value="${escapedValue}" placeholder="Ej. Soporte 24/7" class="include-input flex-1 bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors">
                <button type="button" onclick="document.getElementById('${rowId}').remove()" class="text-gray-500 hover:text-red-500 p-2"><ion-icon name="trash-outline"></ion-icon></button>
            </div>`;
        container.insertAdjacentHTML('beforeend', html);
    }
    function getIncludes() {
        const inputs = document.querySelectorAll('.include-input');
        return Array.from(inputs).map(input => input.value.trim()).filter(v => v !== '');
    }
    function addFaqRow(q = '', a = '') {
         const container = document.getElementById('faq-container');
         const emptyState = document.getElementById('faq-empty-state');
         if (emptyState) emptyState.style.display = 'none';
         const rowId = 'faq-' + Date.now();
         const escapedQ = q.replace(/"/g, '&quot;');
         const escapedA = a.replace(/"/g, '&quot;');
         const html = `
            <div id="${rowId}" class="faq-item bg-dark-input border border-dark-border rounded-lg p-4 animate-fade-in-up relative group">
                <button type="button" onclick="removeFaqRow('${rowId}')" class="absolute top-2 right-2 text-gray-600 hover:text-red-500 opacity-0 group-hover:opacity-100 transition-all p-1"><ion-icon name="trash"></ion-icon></button>
                <input type="text" value="${escapedQ}" placeholder="Pregunta (Ej. ¿Cuánto tardas?)" class="faq-question w-full bg-transparent border-0 border-b border-gray-700 focus:border-gold-400 px-0 py-2 text-white font-bold mb-2 focus:ring-0 placeholder-gray-600">
                <textarea rows="2" placeholder="Respuesta..." class="faq-answer w-full bg-transparent border-0 px-0 text-sm text-gray-400 focus:ring-0 resize-none placeholder-gray-700">${escapedA}</textarea>
            </div>`;
         container.insertAdjacentHTML('beforeend', html);
    }
    function removeFaqRow(rowId) {
        document.getElementById(rowId).remove();
        const items = document.querySelectorAll('.faq-item');
        if (items.length === 0) {
            const emptyState = document.getElementById('faq-empty-state');
            if (emptyState) emptyState.style.display = 'block';
        }
    }
    function getFaqs() {
        const items = document.querySelectorAll('.faq-item');
        return Array.from(items).map(item => ({
            question: item.querySelector('.faq-question').value.trim(),
            answer: item.querySelector('.faq-answer').value.trim()
        })).filter(f => f.question !== '' && f.answer !== '');
    }
    function getColumnCount() {
        const headers = document.querySelectorAll('#header-row th');
        return Math.max(0, headers.length - 2);
    }
    function addPackageColumn(name = 'NUEVO PLAN') {
        const existingBillingConfigs = getPackageBillingConfigsFromDom();
        const headerRow = document.getElementById('header-row');
        const insertIndex = headerRow.children.length - 1;
        const newTh = document.createElement('th');
        newTh.className = 'px-4 py-3 min-w-[150px] text-center relative group animate-fade-in';
        newTh.innerHTML = `
            <div class="relative">
                <input type="text" value="${name}" class="table-header-input plan-name" placeholder="Nombre Plan">
                <button type="button" onclick="deleteColumn(this)" class="absolute -right-3 -top-1 text-gray-600 hover:text-red-500 opacity-0 group-hover:opacity-100 transition-all p-1" title="Eliminar Columna"><ion-icon name="trash"></ion-icon></button>
            </div>
        `;
        headerRow.insertBefore(newTh, headerRow.children[insertIndex]);
        const rows = document.querySelectorAll('#packages-body tr');
        rows.forEach(row => {
            const isCheckRow = row.getAttribute('data-type') === 'check';
            const newTd = document.createElement('td');
            newTd.className = 'px-4 py-3 text-center animate-fade-in';
            if(isCheckRow) {
                newTd.innerHTML = `<input type="checkbox" class="package-value w-4 h-4 rounded bg-dark-bg border-gray-600 text-gold-400 focus:ring-gold-400">`;
            } else {
                newTd.innerHTML = `<input type="text" class="table-input package-value" placeholder="-">`;
            }
            row.insertBefore(newTd, row.lastElementChild);
        });

        renderPackageBillingConfigs([...existingBillingConfigs, normalizePackageBillingConfig()]);
    }
    function deleteColumn(btn) {
        const existingBillingConfigs = getPackageBillingConfigsFromDom();
        const th = btn.closest('th');
        const headerRow = document.getElementById('header-row');
        const allHeaders = Array.from(headerRow.children);
        const index = allHeaders.indexOf(th);
        th.remove();
        const rows = document.querySelectorAll('#packages-body tr');
        rows.forEach(row => {
            if(row.children[index]) {
                row.children[index].remove();
            }
        });

        const normalizedIndex = Math.max(0, index - 1);
        existingBillingConfigs.splice(normalizedIndex, 1);
        renderPackageBillingConfigs(existingBillingConfigs);
    }
    function addPackageRow(type = 'text', data = null) {
        const container = document.getElementById('packages-body');
        const rowId = 'pkg-' + Date.now() + Math.random().toString(36).substr(2, 9);
        let attrVal = data ? data.attr : '';
        let extraClass = (data && data.isBold) ? 'font-bold text-gold-400' : '';
        const isBold = data && data.isBold ? 'true' : 'false';
        const isFixed = data && data.isFixed ? true : false;
        const colCount = getColumnCount();
        let cellsHtml = '';
        for(let i = 0; i < colCount; i++) {
            let val = '';
            if(data && data.values && data.values[i] !== undefined) {
                val = data.values[i];
            }
            if(type === 'check') {
                const checked = val === true ? 'checked' : '';
                cellsHtml += `<td class="px-4 py-3 text-center"><input type="checkbox" ${checked} class="package-value w-4 h-4 rounded bg-dark-bg border-gray-600 text-gold-400 focus:ring-gold-400"></td>`;
            } else {
                cellsHtml += `<td class="px-4 py-3"><input type="text" value="${val}" class="table-input package-value ${extraClass}" placeholder="-"></td>`;
            }
        }
        const attrHtml = isFixed
            ? `<span class="package-attr text-gray-400 text-sm py-1" data-value="${attrVal}">${attrVal}</span>`
            : `<input type="text" value="${attrVal}" class="package-attr bg-transparent border-b border-transparent hover:border-gray-700 focus:border-gold-400 w-full text-white text-sm py-1 outline-none transition-colors" placeholder="Nombre Atributo">`;
        const deleteBtn = isFixed
            ? ''
            : `<button type="button" onclick="document.getElementById('${rowId}').remove()" class="text-gray-600 hover:text-red-500 opacity-0 group-hover:opacity-100 transition-opacity"><ion-icon name="trash"></ion-icon></button>`;
        const html = `
            <tr id="${rowId}" data-type="${type}" data-bold="${isBold}" data-fixed="${isFixed}" class="package-row group hover:bg-dark-hover/30 transition-colors">
                <td class="px-4 py-3 sticky left-0 bg-dark-bg z-10 md:bg-transparent">
                     ${attrHtml}
                </td>
                ${cellsHtml}
                <td class="px-2 text-center">
                    ${deleteBtn}
                </td>
            </tr>
        `;
        container.insertAdjacentHTML('beforeend', html);
    }
    function getPackages() {
        const planInputs = document.querySelectorAll('#header-row .plan-name');
        const plans = Array.from(planInputs).map(input => input.value.trim());
        const billingConfigs = getPackageBillingConfigsFromDom();
        if (plans.length === 0) return [];
        const packages = plans.map((name, i) => ({
            name: name,
            description: '',
            price: 0,
            features: [],
            is_featured: i === 1,
            ...normalizePackageBillingConfig(billingConfigs[i] ?? defaultPackageBillingConfig),
        }));
        document.querySelectorAll('.package-row').forEach(row => {
            const type = row.getAttribute('data-type');
            const attrEl = row.querySelector('.package-attr');
            const attr = (attrEl.value || attrEl.getAttribute('data-value') || '').trim().toLowerCase();
            const attrName = (attrEl.value || attrEl.getAttribute('data-value') || '').trim();
            const values = [];
            row.querySelectorAll('.package-value').forEach((input, colIndex) => {
                if (type === 'check') {
                    values.push(input.checked);
                } else {
                    values.push(input.value.trim());
                }
            });
            values.forEach((val, i) => {
                if (i >= packages.length) return;
                if (attr.includes('descripción') || attr.includes('descripcion')) {
                    packages[i].description = val;
                } else if (attr.includes('precio')) {
                    packages[i].price = parseFloat(val) || 0;
                } else {
                    packages[i].features.push({ name: attrName, included: val });
                }
            });
        });
        return packages;
    }
    function loadPackagesTable(data) {
        const tableData = data || defaultPackagesTable;
        tableData.plans.forEach(plan => addPackageColumn(plan));
        tableData.rows.forEach(row => addPackageRow(row.type, row));
        renderPackageBillingConfigs(dbPackages);
    }
    function updateStatusBadge(status) {
        const badge = document.getElementById('status-badge');
        if(status === 'public') {
            badge.className = 'px-2 py-0.5 rounded text-[10px] bg-green-500/20 text-green-500 font-bold border border-green-500/30 uppercase';
            badge.innerText = 'Público';
        } else if (status === 'draft') {
            badge.className = 'px-2 py-0.5 rounded text-[10px] bg-gray-500/20 text-gray-400 font-bold border border-gray-500/30 uppercase';
            badge.innerText = 'Borrador';
        } else if (status === 'hidden') {
            badge.className = 'px-2 py-0.5 rounded text-[10px] bg-yellow-500/20 text-yellow-400 font-bold border border-yellow-500/30 uppercase';
            badge.innerText = 'Oculto';
        }
    }
    function uploadCoverImage(input) {
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];
        const preview = document.getElementById('cover-image-preview');
        const formData = new FormData();
        formData.append('image', file);
        preview.style.opacity = '0.5';
        fetch(buildServiceUploadImageUrl(), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            preview.style.opacity = '1';
            if (data.success) {
                preview.src = data.image_url;
                showToast('Imagen actualizada correctamente');
            } else {
                showToast(data.error || 'Error al subir la imagen', 'error');
            }
        })
        .catch(error => {
            preview.style.opacity = '1';
            showToast('Error de conexión', 'error');
        });
    }
    document.getElementById('gallery-upload')?.addEventListener('change', async function(event) {
        const files = Array.from(event.target.files || []);
        const addTile = document.getElementById('service-gallery-add-tile');
        const originalContent = addTile ? addTile.innerHTML : '';

        if (files.length === 0) {
            return;
        }

        if (addTile) {
            addTile.innerHTML = `
                <div class="flex flex-col items-center">
                    <ion-icon name="sync" class="text-3xl mb-1 animate-spin"></ion-icon>
                    <span class="text-xs font-bold">Subiendo...</span>
                </div>
            `;
        }

        let uploadedCount = 0;

        for (const file of files) {
            const formData = new FormData();
            formData.append('image', file);
            formData.append('type', 'gallery');

            try {
                const response = await fetch(buildServiceUploadImageUrl(), {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                const data = await response.json();

                if (data.success) {
                    addServiceGalleryImage(data.image_id, data.image_url);
                    uploadedCount++;
                } else {
                    showToast(data.error || 'Error al subir imagen de galería', 'error');
                }
            } catch (error) {
                showToast('Error de conexión al subir imagen de galería', 'error');
            }
        }

        if (uploadedCount > 0) {
            showToast(`${uploadedCount} imagen(es) añadida(s) a la galería`);
        }

        event.target.value = '';

        if (addTile) {
            addTile.innerHTML = originalContent;
        }
    });
    function addServiceGalleryImage(id, imageUrl) {
        const container = document.getElementById('service-gallery-container');
        const addTile = document.getElementById('service-gallery-add-tile');

        if (!container || !addTile) {
            return;
        }

        const temp = document.createElement('div');
        temp.innerHTML = `
            <div class="relative aspect-video rounded-xl overflow-hidden group border border-dark-border hover:border-gold-400 transition-colors animate-fade-in" id="service-gallery-image-${id}">
                <img src="${imageUrl}" class="w-full h-full object-cover" alt="Galería del servicio">
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center gap-2 transition-opacity">
                    <button type="button" onclick="deleteServiceGalleryImage(${id})" class="p-2 bg-red-500 text-white rounded-lg hover:scale-110 transition-transform" title="Eliminar imagen">
                        <ion-icon name="trash"></ion-icon>
                    </button>
                </div>
            </div>
        `.trim();

        container.insertBefore(temp.firstChild, addTile);
    }
    async function deleteServiceGalleryImage(imageId) {
        if (!confirm('¿Eliminar esta imagen de la galería?')) {
            return;
        }

        try {
            const response = await fetch(buildServiceDeleteImageUrl(imageId), {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            });

            const data = await response.json();

            if (data.success) {
                document.getElementById(`service-gallery-image-${imageId}`)?.remove();
                showToast(data.message || 'Imagen eliminada');
            } else {
                showToast(data.error || 'Error al eliminar imagen', 'error');
            }
        } catch (error) {
            showToast('Error de conexión al eliminar imagen', 'error');
        }
    }
    function getServiceMediaPayload() {
        const externalVideoUrl = document.getElementById('service-video-external-url')?.value.trim() || '';
        const uploadedVideoUrl = document.getElementById('service-video-url')?.value.trim() || '';
        const uploadedVideoPath = document.getElementById('service-video-path')?.value.trim() || '';
        const demoUrl = document.getElementById('service-demo-url')?.value.trim() || '';

        if (externalVideoUrl !== '') {
            return {
                promo_video_url: externalVideoUrl,
                promo_video_path: null,
                demo_url: demoUrl || null,
            };
        }

        return {
            promo_video_url: uploadedVideoUrl || null,
            promo_video_path: uploadedVideoPath || null,
            demo_url: demoUrl || null,
        };
    }
    function toggleServiceVideoSource(type) {
        const uploadSection = document.getElementById('service-video-upload-section');
        const urlSection = document.getElementById('service-video-url-section');
        const uploadTab = document.getElementById('service-video-tab-upload');
        const urlTab = document.getElementById('service-video-tab-url');

        if (!uploadSection || !urlSection || !uploadTab || !urlTab) return;

        if (type === 'upload') {
            uploadSection.classList.remove('hidden');
            urlSection.classList.add('hidden');
            uploadTab.classList.add('text-gold-400', 'border-b-2', 'border-gold-400');
            uploadTab.classList.remove('text-gray-500');
            urlTab.classList.remove('text-gold-400', 'border-b-2', 'border-gold-400');
            urlTab.classList.add('text-gray-500');
            return;
        }

        uploadSection.classList.add('hidden');
        urlSection.classList.remove('hidden');
        urlTab.classList.add('text-gold-400', 'border-b-2', 'border-gold-400');
        urlTab.classList.remove('text-gray-500');
        uploadTab.classList.remove('text-gold-400', 'border-b-2', 'border-gold-400');
        uploadTab.classList.add('text-gray-500');
    }
    function updateServiceVideoInfo(message = '', visible = false) {
        const infoBox = document.getElementById('service-video-info');
        const infoText = document.getElementById('service-video-info-text');

        if (!infoBox || !infoText) return;

        infoText.textContent = message;
        infoBox.classList.toggle('hidden', !visible);
    }
    function clearStoredServiceVideoState() {
        const uploadedVideoUrl = document.getElementById('service-video-url');
        const uploadedVideoPath = document.getElementById('service-video-path');

        if (uploadedVideoUrl) uploadedVideoUrl.value = '';
        if (uploadedVideoPath) uploadedVideoPath.value = '';
        updateServiceVideoInfo('', false);
    }
    async function persistServiceMedia(payload, successMessage = 'Video actualizado correctamente') {
        const response = await fetch(buildServiceUpdateUrl(), {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify(payload),
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.error || 'No se pudo actualizar el video del servicio.');
        }

        showToast(successMessage);

        return result;
    }
    async function uploadServiceVideoToBunny(file) {
        const progressContainer = document.getElementById('service-video-progress');
        const progressBar = document.getElementById('service-video-progress-bar');
        const progressText = document.getElementById('service-video-progress-text');

        progressContainer?.classList.remove('hidden');
        if (progressBar) progressBar.style.width = '0%';
        if (progressText) progressText.textContent = '0%';

        const createResponse = await fetch(buildServiceCreatePromoVideoUrl(), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                title: `${document.getElementById('service-title')?.value || 'Servicio'} - Video Promocional`,
            }),
        });

        if (!createResponse.ok) {
            throw new Error('No se pudo iniciar la subida a Bunny Stream.');
        }

        const data = await createResponse.json();
        const { video_id: videoId, authorization_signature: authorizationSignature, expiration_time: expirationTime, library_id: libraryId } = data;

        await new Promise((resolve, reject) => {
            const upload = new tus.Upload(file, {
                endpoint: 'https://video.bunnycdn.com/tusupload',
                retryDelays: [0, 3000, 5000, 10000, 20000],
                headers: {
                    'AuthorizationSignature': authorizationSignature,
                    'AuthorizationExpire': expirationTime,
                    'VideoId': videoId,
                    'LibraryId': '' + libraryId,
                },
                metadata: {
                    filetype: file.type,
                    title: `${document.getElementById('service-title')?.value || 'Servicio'} - Video Promocional`,
                    collection: '',
                },
                onError(error) {
                    reject(error);
                },
                onProgress(bytesUploaded, bytesTotal) {
                    const percentage = ((bytesUploaded / bytesTotal) * 100).toFixed(0);

                    if (progressBar) progressBar.style.width = percentage + '%';
                    if (progressText) progressText.textContent = percentage + '%';
                },
                onSuccess() {
                    resolve();
                },
            });

            upload.findPreviousUploads().then((previousUploads) => {
                if (previousUploads.length) {
                    upload.resumeFromPreviousUpload(previousUploads[0]);
                }

                upload.start();
            });
        });

        const uploadedVideoUrl = document.getElementById('service-video-url');
        const uploadedVideoPath = document.getElementById('service-video-path');
        const externalUrlInput = document.getElementById('service-video-external-url');
        const embedUrl = `https://iframe.mediadelivery.net/embed/${libraryId}/${videoId}`;

        if (externalUrlInput) externalUrlInput.value = '';
        if (uploadedVideoUrl) uploadedVideoUrl.value = embedUrl;
        if (uploadedVideoPath) uploadedVideoPath.value = videoId;

        await persistServiceMedia({
            promo_video_url: embedUrl,
            promo_video_path: videoId,
        }, 'Video subido a Bunny Stream correctamente');

        updateServiceVideoInfo('Video subido a Bunny Stream', true);
        progressContainer?.classList.add('hidden');
    }
    async function uploadServiceVideoLocally(file) {
        const progressContainer = document.getElementById('service-video-progress');
        const progressBar = document.getElementById('service-video-progress-bar');
        const progressText = document.getElementById('service-video-progress-text');
        const formData = new FormData();

        progressContainer?.classList.remove('hidden');
        if (progressBar) progressBar.style.width = '10%';
        if (progressText) progressText.textContent = '10%';

        formData.append('promo_video_file', file);
        formData.append('_method', 'PUT');

        const response = await fetch(buildServiceUpdateUrl(), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: formData,
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.error || 'No se pudo subir el video localmente.');
        }

        const uploadedVideoUrl = document.getElementById('service-video-url');
        const uploadedVideoPath = document.getElementById('service-video-path');
        const externalUrlInput = document.getElementById('service-video-external-url');

        if (externalUrlInput) externalUrlInput.value = '';
        if (uploadedVideoUrl) uploadedVideoUrl.value = '';
        if (uploadedVideoPath) uploadedVideoPath.value = result.service?.promo_video_path || '';

        if (progressBar) progressBar.style.width = '100%';
        if (progressText) progressText.textContent = '100%';

        updateServiceVideoInfo('Video subido al almacenamiento local', true);
        progressContainer?.classList.add('hidden');
        showToast('Video local subido correctamente');
    }
    async function removeServiceVideo() {
        const externalUrlInput = document.getElementById('service-video-external-url');
        const hasUploadedVideo = (document.getElementById('service-video-path')?.value || '') !== '';
        const hasExternalVideo = (externalUrlInput?.value || '').trim() !== '';

        if (!hasUploadedVideo && !hasExternalVideo) {
            clearStoredServiceVideoState();
            if (externalUrlInput) externalUrlInput.value = '';
            return;
        }

        if (!confirm('¿Eliminar el video del servicio?')) {
            return;
        }

        clearStoredServiceVideoState();
        if (externalUrlInput) externalUrlInput.value = '';

        try {
            await persistServiceMedia({
                promo_video_url: null,
                promo_video_path: null,
                remove_promo_video: true,
            }, 'Video eliminado correctamente');
        } catch (error) {
            showToast(error.message, 'error');
        }
    }
    function saveChanges() {
        const btn = document.querySelector('button[onclick="saveChanges()"]');
        const originalContent = btn.innerHTML;
        btn.innerHTML = '<ion-icon name="sync" class="animate-spin"></ion-icon> Guardando...';
        btn.disabled = true;
        const data = {
            title: document.getElementById('service-title').value,
            slug: document.getElementById('service-slug')?.value || '',
            related_course_id: document.getElementById('service-related-course')?.value || null,
            category_id: document.getElementById('service-category').value,
            languages: document.getElementById('service-languages').value,
            description: document.getElementById('description-editor').innerHTML,
            includes: getIncludes(),
            packages: getPackages(),
            faqs: getFaqs(),
            ...getServiceMediaPayload(),
        };
        fetch(buildServiceUpdateUrl(), {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(result => {
            btn.innerHTML = originalContent;
            btn.disabled = false;
            if (result.success) {
                updateServiceSlugAfterSave(result);
                showToast('Servicio guardado correctamente');
                document.getElementById('header-title').textContent = data.title;
                const timeText = document.querySelector('header p.text-gray-500');
                if (timeText) {
                    timeText.textContent = 'Último guardado: Ahora mismo';
                }
            } else {
                showToast(result.error || 'Error al guardar', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            btn.innerHTML = originalContent;
            btn.disabled = false;
            showToast('Error al guardar el servicio', 'error');
        });
    }
    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        const icon = toast.querySelector('ion-icon');
        const text = toast.querySelector('span');
        text.textContent = message;
        if (type === 'error') {
            toast.classList.remove('border-gold-400');
            toast.classList.add('border-red-500');
            icon.setAttribute('name', 'close-circle');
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
    window.addEventListener('DOMContentLoaded', () => {
        initializeServiceSlugField();
        switchTab('general');
        if (initialIncludes && initialIncludes.length > 0) {
            initialIncludes.forEach(inc => addIncludeRow(inc));
        } else {
            addIncludeRow('');
        }
        if (initialFaqs && initialFaqs.length > 0) {
            initialFaqs.forEach(faq => addFaqRow(faq.q, faq.a));
        }
        const tableData = dbPackages.length > 0 ? dbToTableFormat(dbPackages) : defaultPackagesTable;
        loadPackagesTable(tableData);
        document.getElementById('header-row')?.addEventListener('input', function(event) {
            if (event.target.classList.contains('plan-name')) {
                renderPackageBillingConfigs();
            }
        });
        document.getElementById('package-billing-configs')?.addEventListener('change', function(event) {
            const card = event.target.closest('.package-billing-card');
            if (!card) {
                return;
            }

            updatePackageBillingCardState(card);
        });
        document.getElementById('package-billing-configs')?.addEventListener('input', function(event) {
            const card = event.target.closest('.package-billing-card');
            if (!card) {
                return;
            }

            updatePackageBillingCardState(card);
        });
        toggleServiceVideoSource((document.getElementById('service-video-path')?.value || '') !== '' ? 'upload' : 'url');
        document.getElementById('service-video-file')?.addEventListener('change', async function (event) {
            const file = event.target.files?.[0];

            if (!file) {
                return;
            }

            try {
                if (bunnyStreamActive) {
                    await uploadServiceVideoToBunny(file);
                } else {
                    await uploadServiceVideoLocally(file);
                }
            } catch (error) {
                document.getElementById('service-video-progress')?.classList.add('hidden');
                showToast(error.message || 'No se pudo subir el video.', 'error');
            } finally {
                event.target.value = '';
            }
        });
        document.getElementById('service-video-external-url')?.addEventListener('input', function () {
            if (this.value.trim() === '') {
                return;
            }

            clearStoredServiceVideoState();
            toggleServiceVideoSource('url');
        });
    });
</script>
