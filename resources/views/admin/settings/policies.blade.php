@extends('layouts.admin')

@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js" referrerpolicy="origin"></script>
<style>
    .tab-active { border-bottom: 2px solid #ffc800; color: #ffc800; }
    .tab-inactive { border-bottom: 2px solid transparent; color: #94a3b8; }
    .tab-inactive:hover { color: #e2e8f0; }
    /* Ajustes para que TinyMCE se vea perfecto en el contenedor */
    .tox-tinymce {
        border: 1px solid #334155 !important;
        border-radius: 0.5rem !important;
    }
</style>

<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 animate-fade-in">
    <div>
        <h1 class="text-2xl font-bold text-white font-display">Gestión de Políticas Legales</h1>
        <p class="text-sm text-gray-500">Edita el contenido de las páginas legales con formato avanzado</p>
    </div>
    <button onclick="savePolicies()" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-2 px-6 rounded-lg flex items-center gap-2 text-sm transition-all shadow-lg shadow-gold-400/20">
        <ion-icon name="save-outline" class="text-lg"></ion-icon> Guardar Cambios
    </button>
</div>
<div class="border-b border-dark-border mt-8">
    <nav class="flex gap-6 overflow-x-auto" id="tabs-nav">
        <button onclick="switchTab('terms')" id="tab-btn-terms" class="tab-active py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 whitespace-nowrap">
            <ion-icon name="document-text-outline" class="text-lg"></ion-icon> Términos de Servicio
        </button>
        <button onclick="switchTab('privacy')" id="tab-btn-privacy" class="tab-inactive py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 whitespace-nowrap">
            <ion-icon name="shield-checkmark-outline" class="text-lg"></ion-icon> Política de Privacidad
        </button>
        <button onclick="switchTab('refund')" id="tab-btn-refund" class="tab-inactive py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 whitespace-nowrap">
            <ion-icon name="cash-outline" class="text-lg"></ion-icon> Política de Reembolso
        </button>
        <button onclick="switchTab('partners')" id="tab-btn-partners" class="tab-inactive py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 whitespace-nowrap">
            <ion-icon name="briefcase-outline" class="text-lg"></ion-icon> Política de Socios
        </button>
    </nav>
</div>

<div class="mt-8 h-full">
    <div id="tab-terms" class="space-y-6 animate-fade-in h-full">
        <div class="bg-dark-card border border-dark-border p-6 rounded-xl flex flex-col h-[700px]">
            <div class="mb-4 flex justify-between items-center">
                <h3 class="text-lg font-bold text-white">Contenido de Términos de Servicio</h3>
                <a href="{{ route('legal.terms') }}" target="_blank" class="text-xs text-gold-400 hover:underline flex items-center gap-1">
                    Ver página actual <ion-icon name="open-outline"></ion-icon>
                </a>
            </div>
            <textarea id="editor-terms" class="h-full w-full">{{ $terms ?? '' }}</textarea>
        </div>
    </div>
    <div id="tab-privacy" class="space-y-6 hidden animate-fade-in h-full">
            <div class="bg-dark-card border border-dark-border p-6 rounded-xl flex flex-col h-[700px]">
            <div class="mb-4 flex justify-between items-center">
                <h3 class="text-lg font-bold text-white">Contenido de Política de Privacidad</h3>
                    <a href="{{ route('legal.privacy') }}" target="_blank" class="text-xs text-gold-400 hover:underline flex items-center gap-1">
                    Ver página actual <ion-icon name="open-outline"></ion-icon>
                </a>
            </div>
            <textarea id="editor-privacy" class="h-full w-full">{{ $privacy ?? '' }}</textarea>
        </div>
    </div>
    <div id="tab-refund" class="space-y-6 hidden animate-fade-in h-full">
            <div class="bg-dark-card border border-dark-border p-6 rounded-xl flex flex-col h-[700px]">
            <div class="mb-4 flex justify-between items-center">
                <h3 class="text-lg font-bold text-white">Contenido de Política de Reembolso</h3>
                    <a href="{{ route('legal.refund') }}" target="_blank" class="text-xs text-gold-400 hover:underline flex items-center gap-1">
                    Ver página actual <ion-icon name="open-outline"></ion-icon>
                </a>
            </div>
            <textarea id="editor-refund" class="h-full w-full">{{ $refund ?? '' }}</textarea>
        </div>
    </div>
    <div id="tab-partners" class="space-y-6 hidden animate-fade-in h-full">
            <div class="bg-dark-card border border-dark-border p-6 rounded-xl flex flex-col h-[700px]">
            <div class="mb-4 flex justify-between items-center">
                <h3 class="text-lg font-bold text-white">Contenido de Política de Socios</h3>
                    <a href="{{ route('legal.partners') }}" target="_blank" class="text-xs text-gold-400 hover:underline flex items-center gap-1">
                    Ver página actual <ion-icon name="open-outline"></ion-icon>
                </a>
            </div>
            <textarea id="editor-partners" class="h-full w-full">{{ $partners ?? '' }}</textarea>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        tinymce.init({
            selector: '#editor-terms, #editor-privacy, #editor-refund, #editor-partners',
            height: 500,
            menubar: true,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | ' +
                'bold italic backcolor | alignleft aligncenter ' +
                'alignright alignjustify | bullist numlist outdent indent | ' +
                'table | code | removeformat | help',
            skin: 'oxide-dark',
            content_css: 'dark',
            branding: false,   
            promotion: false,  
            content_style: 'body { font-family:Inter,sans-serif; font-size:14px; background-color: #1e293b; color: #cbd5e1; } a { color: #ffc800; }',
            setup: function (editor) {
                editor.on('change', function () {
                    editor.save(); 
                });
            }
        });
    });

    function switchTab(tabName) {
        ['terms', 'privacy', 'refund', 'partners'].forEach(t => {
            document.getElementById(`tab-${t}`).classList.add('hidden');
            const btn = document.getElementById(`tab-btn-${t}`);
            btn.classList.remove('tab-active');
            btn.classList.add('tab-inactive');
        });
        document.getElementById(`tab-${tabName}`).classList.remove('hidden');
        const activeBtn = document.getElementById(`tab-btn-${tabName}`);
        activeBtn.classList.remove('tab-inactive');
        activeBtn.classList.add('tab-active');
    }

    function savePolicies() {
        tinymce.triggerSave();
        const data = {
            terms: document.getElementById('editor-terms').value,
            privacy: document.getElementById('editor-privacy').value,
            refund: document.getElementById('editor-refund').value,
            partners: document.getElementById('editor-partners').value
        };
        
        const btn = document.querySelector('button[onclick="savePolicies()"]');
        const originalContent = btn.innerHTML;
        btn.innerHTML = '<ion-icon name="sync" class="text-lg animate-spin"></ion-icon> Guardando...';
        btn.classList.add('bg-blue-500', 'hover:bg-blue-600');
        btn.classList.remove('bg-gold-400', 'hover:bg-gold-500');

        fetch('{{ route("admin.legal.update") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                btn.innerHTML = '<ion-icon name="checkmark-circle" class="text-lg"></ion-icon> ¡Guardado!';
                btn.classList.remove('bg-blue-500', 'hover:bg-blue-600');
                btn.classList.add('bg-green-500', 'hover:bg-green-600');
                
                setTimeout(() => {
                    btn.innerHTML = originalContent;
                    btn.classList.remove('bg-green-500', 'hover:bg-green-600');
                    btn.classList.add('bg-gold-400', 'hover:bg-gold-500');
                }, 2000);
            } else {
                throw new Error(data.message || 'Error al guardar');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            btn.innerHTML = '<ion-icon name="alert-circle" class="text-lg"></ion-icon> Error';
            btn.classList.remove('bg-blue-500', 'hover:bg-blue-600');
            btn.classList.add('bg-red-500', 'hover:bg-red-600');
            
            setTimeout(() => {
                btn.innerHTML = originalContent;
                btn.classList.remove('bg-red-500', 'hover:bg-red-600');
                btn.classList.add('bg-gold-400', 'hover:bg-gold-500');
            }, 2000);
        });
    }
</script>
@endsection
