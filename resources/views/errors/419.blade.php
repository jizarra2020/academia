<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sesión expirada - Elitmaster Academy">
    <title>419 - Sesión Expirada | Elitmaster Academy</title>
    <link href="{{ asset('assets/images/favicon.png') }}" rel="icon" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #ffc800; }

        .gradient-text {
            background: linear-gradient(135deg, #ffc800 0%, #ff8c00 50%, #ffc800 100%);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradient-shift 3s ease infinite;
        }

        @keyframes gradient-shift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .float-animation {
            animation: float 5s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }

        .pulse-ring {
            animation: pulse-ring 2s ease-out infinite;
        }

        @keyframes pulse-ring {
            0% { transform: scale(1); opacity: 0.8; }
            100% { transform: scale(1.5); opacity: 0; }
        }

        .hourglass-rotate {
            animation: hourglass 4s ease-in-out infinite;
        }

        @keyframes hourglass {
            0% { transform: rotate(0deg); }
            25% { transform: rotate(180deg); }
            50% { transform: rotate(180deg); }
            75% { transform: rotate(360deg); }
            100% { transform: rotate(360deg); }
        }

        .sand-fall {
            animation: sand 2s linear infinite;
        }

        @keyframes sand {
            0% { transform: translateY(-100%); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(100%); opacity: 0; }
        }

        .clock-pulse {
            animation: clock-pulse 1s ease-in-out infinite;
        }

        @keyframes clock-pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: linear-gradient(135deg, #ffc800, #ff8c00);
            border-radius: 50%;
            opacity: 0;
            animation: particle-rise 6s infinite;
        }

        @keyframes particle-rise {
            0% { transform: translateY(100vh) scale(0); opacity: 0; }
            10% { opacity: 0.8; }
            90% { opacity: 0.3; }
            100% { transform: translateY(-100vh) scale(1); opacity: 0; }
        }

        .glow-border {
            position: relative;
        }

        .glow-border::before {
            content: '';
            position: absolute;
            inset: -2px;
            background: linear-gradient(45deg, #ffc800, #ff8c00, #ffc800, #ff8c00);
            background-size: 400% 400%;
            border-radius: inherit;
            z-index: -1;
            animation: glow-rotate 3s linear infinite;
            opacity: 0.6;
        }

        @keyframes glow-rotate {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .shimmer {
            background: linear-gradient(
                90deg,
                transparent 0%,
                rgba(255, 200, 0, 0.1) 50%,
                transparent 100%
            );
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        .timer-ring {
            stroke-dasharray: 283;
            stroke-dashoffset: 0;
            animation: timer-drain 10s linear forwards;
        }

        @keyframes timer-drain {
            to { stroke-dashoffset: 283; }
        }

        .countdown-number {
            animation: countdown-pulse 1s ease-in-out infinite;
        }

        @keyframes countdown-pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .geometric-bg {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
        }

        .hex {
            position: absolute;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, rgba(255, 200, 0, 0.05), rgba(255, 140, 0, 0.02));
            clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
            animation: hex-float 8s ease-in-out infinite;
        }

        @keyframes hex-float {
            0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0.3; }
            50% { transform: translateY(-30px) rotate(60deg); opacity: 0.6; }
        }

        .circle-dashed {
            stroke-dasharray: 8, 8;
            animation: dash-rotate 20s linear infinite;
        }

        @keyframes dash-rotate {
            to { stroke-dashoffset: -100; }
        }

        .font-display {
            font-family: 'Poppins', sans-serif;
        }

        /* Colors */
        .bg-dark-bg { background-color: #0f172a; }
        .bg-dark-card { background-color: #1e293b; }
        .bg-dark-hover { background-color: #334155; }
        .border-dark-border { border-color: #334155; }
        .bg-gold-400 { background-color: #ffc800; }
        .bg-gold-500 { background-color: #e6b400; }
        .text-gold-400 { color: #ffc800; }
        .text-gold-500 { color: #e6b400; }
        .shadow-gold-400\/25 { box-shadow: 0 10px 40px rgba(255, 200, 0, 0.25); }
        .border-gold-400\/50 { border-color: rgba(255, 200, 0, 0.5); }
    </style>
</head>
<body class="bg-dark-bg text-gray-300 font-sans antialiased fixed inset-0 z-50 flex flex-col selection:bg-gold-400 selection:text-black overflow-x-hidden overflow-y-auto">

    <div class="particles" id="particles"></div>


    <div class="geometric-bg" id="geometric-bg"></div>

    
    <div class="fixed top-0 left-0 right-0 h-96 bg-gradient-to-b from-amber-500/5 to-transparent pointer-events-none"></div>


    <div class="fixed bottom-0 left-0 right-0 h-64 bg-gradient-to-t from-orange-500/5 to-transparent pointer-events-none"></div>


    <div class="fixed inset-0 flex items-center justify-center pointer-events-none overflow-hidden">
        <svg class="absolute w-[500px] h-[500px] opacity-20" viewBox="0 0 200 200">
            <circle cx="100" cy="100" r="90" fill="none" stroke="#ffc800" stroke-width="0.5" class="circle-dashed"/>
            <circle cx="100" cy="100" r="70" fill="none" stroke="#ff8c00" stroke-width="0.3" class="circle-dashed" style="animation-direction: reverse;"/>
            <circle cx="100" cy="100" r="50" fill="none" stroke="#ffc800" stroke-width="0.5" class="circle-dashed"/>
        </svg>
    </div>


    <main class="flex-1 flex items-center justify-center px-4 py-12 relative z-10">
        <div class="text-center max-w-2xl mx-auto">

            <div class="mb-6 float-animation">
                <h1 class="text-[10rem] sm:text-[14rem] font-display font-extrabold leading-none gradient-text select-none" aria-hidden="true">
                    419
                </h1>
            </div>


            <div class="relative mb-10">
                <div class="w-32 h-32 mx-auto relative">

                    <div class="absolute inset-0 rounded-full border-2 border-gold-400/30 pulse-ring"></div>
                    <div class="absolute inset-2 rounded-full border border-gold-400/20 pulse-ring" style="animation-delay: 0.5s;"></div>


                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-24 h-24 bg-dark-card border border-dark-border rounded-2xl flex items-center justify-center glow-border overflow-hidden">
                            <div class="relative">
                                <ion-icon name="time-outline" class="text-5xl text-gold-400 clock-pulse"></ion-icon>

                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="w-1 h-6 bg-gradient-to-b from-gold-400/0 to-gold-400/50 origin-bottom sand-fall"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="absolute -top-2 left-1/2 -translate-x-1/2">
                    <div class="w-2 h-2 bg-gold-400 rounded-full animate-ping"></div>
                </div>
                <div class="absolute top-1/2 -left-4 -translate-y-1/2">
                    <div class="w-1.5 h-1.5 bg-orange-400 rounded-full animate-ping" style="animation-delay: 0.3s;"></div>
                </div>
                <div class="absolute top-1/2 -right-4 -translate-y-1/2">
                    <div class="w-1.5 h-1.5 bg-orange-400 rounded-full animate-ping" style="animation-delay: 0.6s;"></div>
                </div>
            </div>


            <div class="space-y-4 mb-10">
                <h2 class="text-3xl sm:text-4xl font-display font-bold text-white">
                    ¡Tu sesión ha expirado!
                </h2>
                <p class="text-gray-400 text-lg max-w-lg mx-auto leading-relaxed">
                    Por motivos de seguridad, la página ha caducado. No te preocupes, simplemente recarga la página o vuelve a intentarlo.
                </p>
            </div>


            <div class="mb-10 max-w-md mx-auto">
                <div class="bg-dark-card/60 backdrop-blur-sm border border-dark-border rounded-2xl p-6 shimmer relative overflow-hidden">
                    <div class="flex items-start gap-4 text-left">
                        <div class="flex-shrink-0 w-12 h-12 bg-gold-400/10 rounded-xl flex items-center justify-center border border-gold-400/20">
                            <ion-icon name="shield-checkmark-outline" class="text-2xl text-gold-400"></ion-icon>
                        </div>
                        <div>
                            <h3 class="text-white font-semibold mb-1">Protección de Seguridad</h3>
                            <p class="text-gray-400 text-sm leading-relaxed">
                                Los tokens de sesión expiran automáticamente para proteger tu cuenta. Esto es completamente normal.
                            </p>
                        </div>
                    </div>
                </div>
            </div>


            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <button onclick="location.reload()" class="group inline-flex items-center gap-3 bg-gold-400 hover:bg-gold-500 text-black font-bold py-4 px-8 rounded-xl transition-all duration-300 hover:scale-105 hover:-translate-y-1 shadow-xl shadow-gold-400/25">
                    <ion-icon name="refresh" class="text-xl group-hover:rotate-180 transition-transform duration-500"></ion-icon>
                    Recargar Página
                </button>
                <a href="{{ url('/') }}" class="group inline-flex items-center gap-3 bg-dark-card hover:bg-dark-hover border border-dark-border text-white font-bold py-4 px-8 rounded-xl transition-all duration-300 hover:scale-105 hover:-translate-y-1">
                    <ion-icon name="home-outline" class="text-xl group-hover:scale-110 transition-transform"></ion-icon>
                    Ir al Inicio
                </a>
            </div>


            <div class="mt-16 pt-10 border-t border-dark-border/50">
                <p class="text-sm text-gray-500 mb-6">¿Necesitas ayuda adicional?</p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ url('/register') }}" class="group flex items-center gap-2 bg-dark-card/50 hover:bg-dark-card border border-dark-border px-4 py-2.5 rounded-lg text-sm text-gray-300 hover:text-white transition-all hover:border-gold-400/50">
                        <ion-icon name="person-add-outline" class="text-gold-400"></ion-icon>
                        Crear Cuenta
                    </a>
                    <a href="{{ url('/login') }}" class="group flex items-center gap-2 bg-dark-card/50 hover:bg-dark-card border border-dark-border px-4 py-2.5 rounded-lg text-sm text-gray-300 hover:text-white transition-all hover:border-gold-400/50">
                        <ion-icon name="log-in-outline" class="text-gold-400"></ion-icon>
                        Iniciar Sesión
                    </a>
                    <a href="{{ url('/cursos') }}" class="group flex items-center gap-2 bg-dark-card/50 hover:bg-dark-card border border-dark-border px-4 py-2.5 rounded-lg text-sm text-gray-300 hover:text-white transition-all hover:border-gold-400/50">
                        <ion-icon name="school-outline" class="text-gold-400"></ion-icon>
                        Explorar Cursos
                    </a>
                    <button onclick="history.back()" class="group flex items-center gap-2 bg-dark-card/50 hover:bg-dark-card border border-dark-border px-4 py-2.5 rounded-lg text-sm text-gray-300 hover:text-white transition-all hover:border-gold-400/50">
                        <ion-icon name="arrow-back-outline" class="text-gold-400"></ion-icon>
                        Página Anterior
                    </button>
                </div>
            </div>


            <div class="mt-10" id="auto-reload-container">
                <p class="text-xs text-gray-500">
                    <span class="inline-flex items-center gap-2">
                        <span class="inline-block w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                        La página se recargará automáticamente en <span id="countdown" class="text-gold-400 font-semibold countdown-number">30</span> segundos
                    </span>
                </p>
            </div>
        </div>
    </main>

    <script>
        // Crear partículas flotantes
        function createParticles() {
            const container = document.getElementById('particles');
            const numberOfParticles = 25;

            for (let i = 0; i < numberOfParticles; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 6 + 's';
                particle.style.animationDuration = (Math.random() * 4 + 4) + 's';
                particle.style.width = (Math.random() * 4 + 2) + 'px';
                particle.style.height = particle.style.width;
                container.appendChild(particle);
            }
        }

        // Crear formas geométricas de fondo
        function createGeometricShapes() {
            const container = document.getElementById('geometric-bg');
            const numberOfShapes = 8;

            for (let i = 0; i < numberOfShapes; i++) {
                const hex = document.createElement('div');
                hex.className = 'hex';
                hex.style.left = Math.random() * 100 + '%';
                hex.style.top = Math.random() * 100 + '%';
                hex.style.animationDelay = Math.random() * 8 + 's';
                hex.style.transform = `scale(${Math.random() * 0.5 + 0.5})`;
                container.appendChild(hex);
            }
        }

        // Temporizador de recarga automática
        let countdown = 30;
        const countdownEl = document.getElementById('countdown');

        const timer = setInterval(() => {
            countdown--;
            if (countdownEl) {
                countdownEl.textContent = countdown;
            }

            if (countdown <= 0) {
                clearInterval(timer);
                location.reload();
            }
        }, 1000);

        // Inicializar efectos
        createParticles();
        createGeometricShapes();

        // Efecto parallax sutil con el mouse
        document.addEventListener('mousemove', (e) => {
            const moveX = (e.clientX - window.innerWidth / 2) * 0.005;
            const moveY = (e.clientY - window.innerHeight / 2) * 0.005;

            const title = document.querySelector('h1');
            if (title) {
                title.style.transform = `translate(${moveX}px, ${moveY}px)`;
            }
        });
    </script>
</body>
</html>
