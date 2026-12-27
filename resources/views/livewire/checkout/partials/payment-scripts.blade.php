{{--
    Configuración que resources/js/checkout.js necesita del servidor.
    La lógica de las pasarelas vive en resources/js/checkout.js.
--}}
<script>
    window.checkoutConfig = @js([
        'csrf' => csrf_token(),
        'item' => [
            'type' => $items[0]['type'],
            'id' => $items[0]['id'],
            'plan_index' => $items[0]['plan_index'] ?? null,
        ],
        'izipay' => $izipayAvailable ? [
            'createUrl' => route('payment.izipay.create'),
            'callbackUrl' => route('payment.izipay.callback'),
        ] : null,
        'paypal' => $paypalAvailable ? [
            'sdkUrl' => 'https://www.paypal.com/sdk/js?client-id='.urlencode($paypalClientId).'&currency='.strtoupper($activeCurrency),
            'createUrl' => route('payment.create'),
            'executeUrl' => url('/payment/execute'),
        ] : null,
        'mercadopago' => $mercadopagoAvailable ? [
            'createUrl' => route('payment.mercadopago.create'),
        ] : null,
    ]);
</script>

@vite('resources/js/checkout.js')

@if($izipayAvailable)
    {{-- SDK externo de Izipay: debe cargarse como <script> con el atributo kr-public-key --}}
    <link rel="stylesheet" href="https://static.micuentaweb.pe/static/js/krypton-client/V4.0/ext/classic-reset.css">
    <script src="https://static.micuentaweb.pe/static/js/krypton-client/V4.0/stable/kr-payment-form.min.js"
            kr-public-key="{{ $izipayPublicKey }}"
            kr-language="es-ES">
    </script>
    <script src="https://static.micuentaweb.pe/static/js/krypton-client/V4.0/ext/classic.js"></script>
@endif
