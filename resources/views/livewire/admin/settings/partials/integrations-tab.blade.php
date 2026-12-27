<div class="space-y-6 animate-fade-in max-w-4xl">
    <div class="bg-dark-card border border-dark-border p-6 rounded-xl space-y-6">
        <h3 class="text-lg font-bold text-white mb-4 border-b border-gray-700 pb-2">Integraciones de IA</h3>

        <div>
            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Proveedor de IA Activo</label>
            <select wire:model.live="ai_provider" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                <option value="gemini">Google Gemini</option>
                <option value="openai">OpenAI</option>
                <option value="deepseek">DeepSeek</option>
                <option value="cloudcode">CloudCode</option>
            </select>
        </div>

        @if($ai_provider === 'gemini')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">API Key</label>
                    <input type="password" wire:model="ai_gemini_api_key" placeholder="AIzaSy..." class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Modelo</label>
                    <input type="text" wire:model="ai_gemini_model" placeholder="gemini-2.5-flash" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                </div>
            </div>
        @elseif($ai_provider === 'openai')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">API Key</label>
                    <input type="password" wire:model="ai_openai_api_key" placeholder="sk-..." class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Modelo</label>
                    <input type="text" wire:model="ai_openai_model" placeholder="gpt-5.5" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                </div>
            </div>
        @elseif($ai_provider === 'deepseek')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">API Key</label>
                    <input type="password" wire:model="ai_deepseek_api_key" placeholder="sk-..." class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Modelo</label>
                    <input type="text" wire:model="ai_deepseek_model" placeholder="deepseek-chat" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                </div>
            </div>
        @elseif($ai_provider === 'cloudcode')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">API Key</label>
                    <input type="password" wire:model="ai_cloudcode_api_key" placeholder="Tu API Key" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Endpoint</label>
                    <input type="url" wire:model="ai_cloudcode_endpoint" placeholder="https://api.cloudcode.com/v1" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                </div>
            </div>
        @endif
    </div>

    <div class="bg-dark-card border border-dark-border p-6 rounded-xl space-y-6 mt-6">
        <h3 class="text-lg font-bold text-white mb-4 border-b border-gray-700 pb-2">Seguridad y CAPTCHA</h3>

        <div>
            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Proveedor de CAPTCHA</label>
            <select wire:model.live="captcha_provider" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                <option value="none">Ninguno (Desactivado)</option>
                <option value="cloudflare">Cloudflare Turnstile</option>
                <option value="google">Google reCAPTCHA v2/v3</option>
            </select>
            <p class="text-xs text-gray-400 mt-2">Activa la protección contra spam en formularios de registro, inicio de sesión y recuperación de contraseña.</p>
        </div>

        @if($captcha_provider === 'cloudflare')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Site Key</label>
                    <input type="text" wire:model="cloudflare_turnstile_site_key" placeholder="1x00000000000000000000AA" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Secret Key</label>
                    <input type="password" wire:model="cloudflare_turnstile_secret_key" placeholder="1x0000000000000000000000000000000AA" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                </div>
            </div>
            <div class="text-xs text-gray-400 bg-blue-900/20 border border-blue-500/20 rounded-lg p-3">
                <p><strong>Nota:</strong> Para configurar Cloudflare Turnstile, necesitas crear un sitio en <a href="https://dash.cloudflare.com/?to=/:account/turnstile" target="_blank" class="text-gold-400 hover:underline">Cloudflare</a>.</p>
            </div>
        @elseif($captcha_provider === 'google')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Site Key</label>
                    <input type="text" wire:model="google_recaptcha_site_key" placeholder="Tu Site Key" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Secret Key</label>
                    <input type="password" wire:model="google_recaptcha_secret_key" placeholder="Tu Secret Key" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                </div>
            </div>
            <div class="text-xs text-gray-400 bg-blue-900/20 border border-blue-500/20 rounded-lg p-3">
                <p><strong>Nota:</strong> Obtén tus credenciales de reCAPTCHA desde la <a href="https://www.google.com/recaptcha/admin" target="_blank" class="text-gold-400 hover:underline">consola de administración de Google</a>.</p>
            </div>
        @endif
    </div>
</div>
