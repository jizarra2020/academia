// Lógica de pasarelas de pago del checkout (Izipay / PayPal).
// La configuración (rutas, CSRF, item del carrito) llega desde la vista en
// window.checkoutConfig — ver resources/views/livewire/checkout/partials/payment-scripts.blade.php

window.izipayInitialized = false;
window.paypalInitialized = false;

function waitForKR(callback, maxAttempts = 50) {
    let attempts = 0;
    const check = () => {
        if (window.KR) {
            callback();
        } else if (attempts < maxAttempts) {
            attempts++;
            setTimeout(check, 100);
        } else {
            console.error('Izipay KR library failed to load');
            const loader = document.getElementById('izipay-loader');
            if (loader) {
                loader.innerHTML = '<span class="text-red-500">Error cargando pasarela</span>';
            }
        }
    };
    check();
}

function initIzipay(config) {
    if (window.izipayInitialized) return;

    const container = document.getElementById('izipay-form-container');
    const loader = document.getElementById('izipay-loader');

    loader.classList.remove('hidden');
    loader.classList.add('flex');

    fetch(config.izipay.createUrl, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': config.csrf,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            item_type: config.item.type,
            item_id: config.item.id,
            plan_index: config.item.plan_index
        })
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(err => { throw err; });
        }
        return response.json();
    })
    .then(data => {
        loader.classList.remove('flex');
        loader.classList.add('hidden');

        if (data.formToken) {
            container.innerHTML = '<div class="kr-embedded" kr-form-token="' + data.formToken + '" kr-post-url-success="' + config.izipay.callbackUrl + '"></div>';

            waitForKR(() => {
                if (window.KR && window.KR.setFormConfig) {
                    window.KR.setFormConfig({
                        formToken: data.formToken,
                        'kr-post-url-success': config.izipay.callbackUrl
                    });
                }
                if (window.KR && window.KR.renderElements) {
                    window.KR.renderElements().then(() => {
                        window.izipayInitialized = true;
                    }).catch(err => {
                        console.error('Izipay render error:', err);
                        loader.innerHTML = '<span class="text-red-500">Error al cargar el formulario</span>';
                    });
                } else {
                    window.izipayInitialized = true;
                }
            });
        }
    })
    .catch(error => {
        console.error('Error inicializando Izipay:', error);
        loader.classList.remove('flex');
        loader.classList.add('hidden');
        container.innerHTML = `
            <div class="text-center p-4 bg-red-900/20 rounded-lg border border-red-500/50">
                <ion-icon name="alert-circle-outline" class="text-3xl text-red-500 mb-2"></ion-icon>
                <p class="text-red-400 font-medium">Error al cargar la pasarela de pago.</p>
                <p class="text-sm text-red-400/80 mt-1">${error.message || 'Por favor, intenta nuevamente.'}</p>
            </div>
        `;
    });
}

function initPayPal(config) {
    if (window.paypalInitialized) return;

    const script = document.createElement('script');
    script.src = config.paypal.sdkUrl;
    script.onload = () => {
        paypal.Buttons({
            createOrder: function(data, actions) {
                return fetch(config.paypal.createUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': config.csrf
                    },
                    body: JSON.stringify({
                        item_type: config.item.type,
                        item_id: config.item.id,
                        plan_index: config.item.plan_index,
                        payment_method: 'paypal'
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.error) throw new Error(data.error);
                    return data.id;
                });
            },
            onApprove: function(data, actions) {
                Swal.fire({
                    title: 'Procesando...',
                    text: 'Verificando tu pago...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                window.location.href = config.paypal.executeUrl + '?paymentId=' + data.orderID + '&PayerID=' + data.payerID;
            },
            onError: function(err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Hubo un error con el pago.',
                    background: '#1a1b26',
                    color: '#fff'
                });
            },
            style: {
                layout: 'vertical',
                color:  'gold',
                shape:  'rect',
                label:  'paypal'
            }
        }).render('#paypal-button-container');
        window.paypalInitialized = true;
    };
    document.body.appendChild(script);
}

// Llamado desde la vista (Alpine) al pulsar "Continuar con el pago"
window.checkoutInitGateway = function (method) {
    const config = window.checkoutConfig;
    if (!config) return;

    if (method === 'izipay' && config.izipay && !window.izipayInitialized) {
        initIzipay(config);
    } else if (method === 'paypal' && config.paypal && !window.paypalInitialized) {
        initPayPal(config);
    }
    // Mercado Pago no necesita inicialización: redirige al hacer clic en su botón.
};

// Llamado desde el botón "Continuar a Mercado Pago" (redirección a Checkout Pro)
window.checkoutPayWithMercadoPago = function (button) {
    const config = window.checkoutConfig;
    if (!config || !config.mercadopago) return;

    const errorBox = document.getElementById('mercadopago-error');
    if (errorBox) errorBox.classList.add('hidden');
    button.disabled = true;

    fetch(config.mercadopago.createUrl, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': config.csrf,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            item_type: config.item.type,
            item_id: config.item.id,
            plan_index: config.item.plan_index
        })
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(err => { throw err; });
        }
        return response.json();
    })
    .then(data => {
        if (!data.init_point) {
            throw new Error(data.error || 'No se pudo obtener el enlace de pago.');
        }
        window.location.href = data.init_point;
    })
    .catch(error => {
        console.error('Error inicializando Mercado Pago:', error);
        button.disabled = false;
        if (errorBox) {
            errorBox.textContent = error.message || error.error || 'Error al conectar con Mercado Pago. Intenta nuevamente.';
            errorBox.classList.remove('hidden');
        }
    });
};
