<div class="space-y-6 animate-fade-in max-w-4xl">
    <div class="bg-dark-card border border-dark-border p-6 rounded-xl relative overflow-hidden">
        <div class="absolute top-0 right-0 p-4">
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" wire:model="paypal_active" class="sr-only peer">
                <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
            </label>
        </div>
        <div class="flex items-center gap-3 mb-6">
            <ion-icon name="logo-paypal" class="text-blue-500 text-3xl"></ion-icon>
            <h3 class="text-xl font-bold text-white">PayPal</h3>
        </div>
        <div class="space-y-4 {{ !$paypal_active ? 'opacity-50 pointer-events-none' : '' }}">
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Client ID</label>
                <input type="text" wire:model="paypal_client_id" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-blue-500 font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Secret Key</label>
                <input type="password" wire:model="paypal_secret" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-blue-500 font-mono">
            </div>
            <div class="flex items-center gap-2 mt-2">
                <input type="checkbox" wire:model="paypal_sandbox" id="sandbox" class="accent-blue-500">
                <label for="sandbox" class="text-sm text-gray-400">Modo Sandbox (Pruebas)</label>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Monedas Aceptadas</label>
                <input type="text" wire:model="paypal_supported_currencies" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-blue-500 font-mono" placeholder="USD,EUR">
                <p class="text-[10px] text-gray-500 mt-1">Separadas por coma. La pasarela solo aparecerá si la moneda activa del checkout está en esta lista.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Comisión Extra</label>
                    <select wire:model="paypal_commission_type" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-blue-500">
                        <option value="none">Sin comisión</option>
                        <option value="percentage">Porcentaje (%)</option>
                        <option value="fixed">Monto fijo</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Valor de la Comisión</label>
                    <input type="number" step="0.01" min="0" wire:model="paypal_commission_value" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-blue-500 font-mono" placeholder="Ej: 5">
                    <p class="text-[10px] text-gray-500 mt-1">Si es porcentaje: 5 = +5% del total. Si es monto fijo: se expresa en la moneda base de la tienda y se convierte al cobrar.</p>
                </div>
            </div>
            <p class="text-[10px] text-gray-500">La comisión se suma al total solo cuando el cliente elige PayPal y se muestra en la tarjeta de PayPal del checkout.</p>
        </div>
        <div class="mt-4 pt-4 border-t border-dark-border/50" x-data="{ copied: false }">
            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">URL de Webhook (opcional, recomendada)</label>
            <div class="flex gap-2">
                <input type="text" readonly value="{{ route('webhooks.paypal') }}" class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-gray-300 focus:outline-none font-mono text-sm select-all">
                <button type="button"
                        @click="navigator.clipboard.writeText('{{ route('webhooks.paypal') }}').then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
                        class="px-4 py-2 rounded-lg border border-dark-border bg-dark-bg text-sm font-bold text-white hover:border-blue-500 transition-colors flex items-center gap-1.5">
                    <ion-icon :name="copied ? 'checkmark-outline' : 'copy-outline'"></ion-icon>
                    <span x-text="copied ? '¡Copiado!' : 'Copiar'"></span>
                </button>
            </div>
            <p class="text-[10px] text-gray-500 mt-1">El cobro se confirma sin webhook, pero configúralo para procesar reembolsos y contracargos automáticamente. En <span class="text-gray-300">developer.paypal.com &gt; Apps &amp; Credentials &gt; tu app &gt; Webhooks</span>, suscríbete a los eventos <span class="font-mono">PAYMENT.CAPTURE.COMPLETED</span>, <span class="font-mono">DENIED</span> y <span class="font-mono">REFUNDED</span>.</p>
        </div>
    </div>

    <div class="bg-dark-card border border-dark-border p-6 rounded-xl relative overflow-hidden">
        <div class="absolute top-0 right-0 p-4">
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" wire:model="mercadopago_active" class="sr-only peer">
                <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-sky-500"></div>
            </label>
        </div>
        <div class="flex items-center gap-3 mb-6">
            <ion-icon name="wallet" class="text-sky-400 text-3xl"></ion-icon>
            <h3 class="text-xl font-bold text-white">Mercado Pago</h3>
        </div>
        <div class="space-y-4 {{ !$mercadopago_active ? 'opacity-50 pointer-events-none' : '' }}">
            <div class="rounded-lg border border-sky-500/20 bg-sky-500/5 p-3">
                <p class="text-xs text-gray-300">
                    Las credenciales se obtienen en <span class="text-white font-semibold">Mercado Pago Developers &gt; Tus integraciones &gt; (tu aplicación) &gt; Credenciales de producción</span>.
                </p>
                <p class="text-[10px] text-gray-500 mt-1">Para pruebas usa las "Credenciales de prueba" (empiezan con <span class="font-mono">TEST-</span>). El checkout usa la modalidad Checkout Pro (redirección segura a Mercado Pago).</p>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Access Token</label>
                <input type="password" wire:model="mercadopago_access_token" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-sky-500 font-mono" placeholder="APP_USR-... o TEST-...">
                <p class="text-[10px] text-gray-500 mt-1">Credencial privada del servidor. Es la única obligatoria para cobrar.</p>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Public Key (opcional)</label>
                <input type="text" wire:model="mercadopago_public_key" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-sky-500 font-mono" placeholder="APP_USR-... o TEST-...">
                <p class="text-[10px] text-gray-500 mt-1">Solo se necesita si más adelante se integra el formulario embebido (Bricks). Con Checkout Pro no es obligatoria.</p>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Monedas Aceptadas</label>
                <input type="text" wire:model="mercadopago_supported_currencies" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-sky-500 font-mono" placeholder="PEN">
                <p class="text-[10px] text-gray-500 mt-1">Debe coincidir con la moneda del país de tu cuenta de Mercado Pago (Perú = PEN, Argentina = ARS, México = MXN...). Una cuenta solo cobra en la moneda de su país; los compradores extranjeros pagan con tarjeta internacional y su banco hace la conversión.</p>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-dark-border/50" x-data="{ copied: false }">
            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">URL de Webhook</label>
            <div class="flex gap-2">
                <input type="text" readonly value="{{ route('webhooks.mercadopago') }}" class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-gray-300 focus:outline-none font-mono text-sm select-all">
                <button type="button"
                        @click="navigator.clipboard.writeText('{{ route('webhooks.mercadopago') }}').then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
                        class="px-4 py-2 rounded-lg border border-dark-border bg-dark-bg text-sm font-bold text-white hover:border-sky-500 transition-colors flex items-center gap-1.5">
                    <ion-icon :name="copied ? 'checkmark-outline' : 'copy-outline'"></ion-icon>
                    <span x-text="copied ? '¡Copiado!' : 'Copiar'"></span>
                </button>
            </div>
            <p class="text-[10px] text-gray-500 mt-1">Se envía automáticamente con cada pago, pero regístrala también en <span class="text-gray-300">Mercado Pago Developers &gt; Tus integraciones &gt; tu aplicación &gt; Webhooks</span> (evento "Pagos") como respaldo.</p>
        </div>
    </div>

    <div class="bg-dark-card border border-dark-border p-6 rounded-xl relative overflow-hidden">
        <div class="absolute top-0 right-0 p-4">
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" wire:model="izipay_active" class="sr-only peer">
                <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-500"></div>
            </label>
        </div>
        <div class="flex items-center gap-3 mb-6">
            <ion-icon name="card" class="text-red-500 text-3xl"></ion-icon>
            <h3 class="text-xl font-bold text-white">Izipay (Perú)</h3>
        </div>
        <div class="space-y-4 {{ !$izipay_active ? 'opacity-50 pointer-events-none' : '' }}">
            <div class="rounded-lg border border-red-500/20 bg-red-500/5 p-3">
                <p class="text-xs text-gray-300">
                    Las 4 claves se obtienen en el Back Office Vendedor:
                    <span class="text-white font-semibold">Configuración &gt; Tienda &gt; pestaña "Claves de la API REST"</span>.
                </p>
                <p class="text-[10px] text-gray-500 mt-1">
                    Ignora la sección "Claves de API de formulario" (B1, B2 y WS SOAP): esas son de la integración antigua por redirección y esta plataforma no las usa.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" wire:model="izipay_test" id="izipay-test" class="accent-red-500">
                <label for="izipay-test" class="text-sm text-gray-400">Modo Test (Sandbox)</label>
            </div>
            <p class="text-[10px] text-gray-500 -mt-2">
                En modo Test usa la contraseña, clave pública y clave HMAC de <span class="text-gray-300 font-semibold">test</span>; en producción, las 3 de <span class="text-gray-300 font-semibold">producción</span>. El usuario es el mismo en ambos modos.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">1. Usuario (ID de Tienda)</label>
                    <input type="text" wire:model="izipay_merchant_code" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-red-500 font-mono" placeholder="Ej: 89289758">
                    <p class="text-[10px] text-gray-500 mt-1">Campo "Usuario" de la pestaña Claves de la API REST (número de tu tienda). Se usa para las llamadas al Web Service REST.</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">2. Contraseña de API REST</label>
                    <input type="password" wire:model="izipay_password" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-red-500 font-mono" placeholder="testpassword_... o prodpassword_...">
                    <p class="text-[10px] text-gray-500 mt-1">Campo "Contraseña" (empieza con <span class="font-mono">testpassword_</span> o <span class="font-mono">prodpassword_</span>). NO es la clave de test/producción de los formularios B1/B2.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">3. Clave Pública JavaScript</label>
                    <input type="text" wire:model="izipay_public_key" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-red-500 font-mono" placeholder="Ej: 89289758:testpublickey_...">
                    <p class="text-[10px] text-gray-500 mt-1">Campo "Clave pública". Pégala completa, incluyendo el usuario y los dos puntos: <span class="font-mono">usuario:testpublickey_...</span> (test) o <span class="font-mono">usuario:publickey_...</span> (producción).</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">4. Clave HMAC-SHA-256</label>
                    <input type="password" wire:model="izipay_hash" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-red-500 font-mono">
                    <p class="text-[10px] text-gray-500 mt-1">Campo "Clave HMAC-SHA-256". Verifica la autenticidad de los datos cuando el cliente vuelve a la tienda tras pagar.</p>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Monedas Aceptadas</label>
                <input type="text" wire:model="izipay_supported_currencies" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-red-500 font-mono" placeholder="PEN,USD">
                <p class="text-[10px] text-gray-500 mt-1">Ejemplo recomendado para Perú: PEN,USD.</p>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-dark-border/50" x-data="{ copied: false }">
            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">URL de Notificación (IPN)</label>
            <div class="flex gap-2">
                <input type="text" readonly value="{{ route('webhooks.izipay') }}" class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-gray-300 focus:outline-none font-mono text-sm select-all">
                <button type="button"
                        @click="navigator.clipboard.writeText('{{ route('webhooks.izipay') }}').then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
                        class="px-4 py-2 rounded-lg border border-dark-border bg-dark-bg text-sm font-bold text-white hover:border-red-500 transition-colors flex items-center gap-1.5">
                    <ion-icon :name="copied ? 'checkmark-outline' : 'copy-outline'"></ion-icon>
                    <span x-text="copied ? '¡Copiado!' : 'Copiar'"></span>
                </button>
            </div>
            <p class="text-[10px] text-gray-500 mt-1">Pégala en el Back Office Vendedor: <span class="text-gray-300">Configuración &gt; Reglas de notificaciones</span>. Reemplaza la URL antigua en cada regla activa (al final del pago, al abandonar, etc.), tanto en la columna de modo Test como en la de Producción.</p>
        </div>
    </div>

    <div class="bg-dark-card border border-dark-border p-6 rounded-xl relative overflow-hidden">
        <div class="absolute top-0 right-0 p-4">
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" wire:model="crypto_active" class="sr-only peer">
                <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
            </label>
        </div>
        <div class="flex items-center gap-3 mb-6">
            <ion-icon name="logo-bitcoin" class="text-green-500 text-3xl"></ion-icon>
            <h3 class="text-xl font-bold text-white">Cripto (USDT TRC20)</h3>
        </div>
        <div class="space-y-4 {{ !$crypto_active ? 'opacity-50 pointer-events-none' : '' }}">
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Dirección de Billetera</label>
                <input type="text" wire:model="crypto_wallet" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-green-500 font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Monedas Aceptadas</label>
                <input type="text" wire:model="crypto_supported_currencies" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-green-500 font-mono" placeholder="USD,PEN,EUR,BOB">
                <p class="text-[10px] text-gray-500 mt-1">Queda guardado desde ahora para cuando habilitemos la opción cripto en checkout.</p>
            </div>
        </div>
    </div>
</div>
