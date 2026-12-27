<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Página no encontrada - Elitmaster Academy">
    <title>404 - Página No Encontrada | Elitmaster Academy</title>
    <link href="{{ asset('assets/images/favicon.png') }}" rel="icon" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        gold: { 400: '#ffc800', 500: '#e6b400', 600: '#cca000' },
                        dark: { bg: '#0f172a', card: '#1e293b', hover: '#334155', border: '#334155' },
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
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
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-20px) rotate(2deg); }
            66% { transform: translateY(-10px) rotate(-2deg); }
        }

        .pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite;
        }

        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(255, 200, 0, 0.3); }
            50% { box-shadow: 0 0 40px rgba(255, 200, 0, 0.6); }
        }

        .stars {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
        }

        .star {
            position: absolute;
            width: 3px;
            height: 3px;
            background: white;
            border-radius: 50%;
            opacity: 0;
            animation: twinkle 4s infinite;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0; transform: scale(0.5); }
            50% { opacity: 0.8; transform: scale(1); }
        }

        .orbit {
            animation: orbit 20s linear infinite;
        }

        @keyframes orbit {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .glitch {
            position: relative;
        }

        .glitch::before,
        .glitch::after {
            content: '404';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .glitch::before {
            animation: glitch-1 2s infinite linear alternate-reverse;
            color: #ff00ff;
            z-index: -1;
        }

        .glitch::after {
            animation: glitch-2 3s infinite linear alternate-reverse;
            color: #00ffff;
            z-index: -2;
        }

        @keyframes glitch-1 {
            0%, 100% { clip-path: inset(0 0 95% 0); transform: translate(-2px, 2px); }
            20% { clip-path: inset(20% 0 60% 0); transform: translate(2px, -2px); }
            40% { clip-path: inset(40% 0 40% 0); transform: translate(-2px, 0); }
            60% { clip-path: inset(60% 0 20% 0); transform: translate(2px, 2px); }
            80% { clip-path: inset(80% 0 5% 0); transform: translate(0, -2px); }
        }

        @keyframes glitch-2 {
            0%, 100% { clip-path: inset(95% 0 0 0); transform: translate(2px, -2px); }
            20% { clip-path: inset(60% 0 20% 0); transform: translate(-2px, 2px); }
            40% { clip-path: inset(40% 0 40% 0); transform: translate(2px, 0); }
            60% { clip-path: inset(20% 0 60% 0); transform: translate(-2px, -2px); }
            80% { clip-path: inset(5% 0 80% 0); transform: translate(0, 2px); }
        }

        .card-3d {
            transform-style: preserve-3d;
            perspective: 1000px;
        }

        .card-3d:hover .card-inner {
            transform: rotateY(5deg) rotateX(5deg);
        }

        .card-inner {
            transition: transform 0.5s ease;
        }
    </style>
</head>
<body class="bg-dark-bg text-gray-300 font-sans antialiased min-h-screen flex flex-col selection:bg-gold-400 selection:text-black overflow-x-hidden">

    <div class="stars" id="stars"></div>

    
    <div class="fixed inset-0 flex items-center justify-center pointer-events-none overflow-hidden">
        <div class="w-[600px] h-[600px] border border-dark-border/20 rounded-full orbit opacity-30"></div>
        <div class="absolute w-[400px] h-[400px] border border-gold-400/10 rounded-full orbit" style="animation-duration: 15s; animation-direction: reverse;"></div>
        <div class="absolute w-[200px] h-[200px] border border-gold-400/20 rounded-full orbit" style="animation-duration: 10s;"></div>
    </div>


    <div class="fixed top-0 left-0 right-0 h-96 bg-gradient-to-b from-gold-400/5 to-transparent pointer-events-none"></div>


    <main class="flex-1 flex items-center justify-center px-4 py-12 relative z-10">
        <div class="text-center max-w-2xl mx-auto">

            <div class="mb-8 float-animation">
                <h1 class="text-[12rem] sm:text-[16rem] font-display font-extrabold leading-none gradient-text glitch select-none" aria-hidden="true">
                    404
                </h1>
            </div>


            <div class="relative mb-8">
                <div class="w-24 h-24 mx-auto bg-dark-card border border-dark-border rounded-2xl flex items-center justify-center pulse-glow">
                    <ion-icon name="planet-outline" class="text-5xl text-gold-400"></ion-icon>
                </div>

                <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-4">
                    <div class="w-2 h-2 bg-gold-400 rounded-full animate-ping"></div>
                </div>
            </div>


            <div class="space-y-4 mb-10">
                <h2 class="text-2xl sm:text-3xl font-display font-bold text-white">
                    ¡Oops! Página no encontrada
                </h2>
                <p class="text-gray-400 text-lg max-w-md mx-auto leading-relaxed">
                    La página que buscas no existe o se actualizo la url en nuestro espacio digital.
                </p>
            </div>


            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ url('/') }}" class="group inline-flex items-center gap-3 bg-gold-400 hover:bg-gold-500 text-black font-bold py-4 px-8 rounded-xl transition-all duration-300 hover:scale-105 hover:-translate-y-1 shadow-xl shadow-gold-400/25">
                    <ion-icon name="home" class="text-xl group-hover:animate-bounce"></ion-icon>
                    Volver al Inicio
                </a>
                <button id="back-btn" onclick="history.back()" class="hidden group inline-flex items-center gap-3 bg-dark-card hover:bg-dark-hover border border-dark-border text-white font-bold py-4 px-8 rounded-xl transition-all duration-300 hover:scale-105 hover:-translate-y-1">
                    <ion-icon name="arrow-back" class="text-xl group-hover:-translate-x-1 transition-transform"></ion-icon>
                    Página Anterior
                </button>
            </div>


            <div class="mt-16 pt-10 border-t border-dark-border/50">
                <p class="text-sm text-gray-500 mb-6">¿Buscabas algo de esto?</p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ url('/cursos') }}" class="group flex items-center gap-2 bg-dark-card/50 hover:bg-dark-card border border-dark-border px-4 py-2.5 rounded-lg text-sm text-gray-300 hover:text-white transition-all hover:border-gold-400/50">
                        <ion-icon name="school-outline" class="text-gold-400"></ion-icon>
                        Cursos
                    </a>
                    <a href="{{ url('/recursos') }}" class="group flex items-center gap-2 bg-dark-card/50 hover:bg-dark-card border border-dark-border px-4 py-2.5 rounded-lg text-sm text-gray-300 hover:text-white transition-all hover:border-gold-400/50">
                        <ion-icon name="library-outline" class="text-gold-400"></ion-icon>
                        Recursos
                    </a>
                    <a href="{{ url('/blog') }}" class="group flex items-center gap-2 bg-dark-card/50 hover:bg-dark-card border border-dark-border px-4 py-2.5 rounded-lg text-sm text-gray-300 hover:text-white transition-all hover:border-gold-400/50">
                        <ion-icon name="newspaper-outline" class="text-gold-400"></ion-icon>
                        Blog
                    </a>
                    <a href="{{ url('/mi-cuenta') }}" class="group flex items-center gap-2 bg-dark-card/50 hover:bg-dark-card border border-dark-border px-4 py-2.5 rounded-lg text-sm text-gray-300 hover:text-white transition-all hover:border-gold-400/50">
                        <ion-icon name="person-outline" class="text-gold-400"></ion-icon>
                        Mi Cuenta
                    </a>
                </div>
            </div>
        </div>
    </main>

    <script>

        function createStars() {
            const starsContainer = document.getElementById('stars');
            const numberOfStars = 80;

            for (let i = 0; i < numberOfStars; i++) {
                const star = document.createElement('div');
                star.className = 'star';
                star.style.left = Math.random() * 100 + '%';
                star.style.top = Math.random() * 100 + '%';
                star.style.animationDelay = Math.random() * 4 + 's';
                star.style.animationDuration = (Math.random() * 3 + 2) + 's';
                starsContainer.appendChild(star);
            }
        }

        createStars();


        const backBtn = document.getElementById('back-btn');
        if (backBtn && (document.referrer || window.history.length > 1)) {
            backBtn.classList.remove('hidden');
        }


        document.addEventListener('mousemove', (e) => {
            const moveX = (e.clientX - window.innerWidth / 2) * 0.01;
            const moveY = (e.clientY - window.innerHeight / 2) * 0.01;

            const glitch = document.querySelector('.glitch');
            if (glitch) {
                glitch.style.transform = `translate(${moveX}px, ${moveY}px)`;
            }
        });
    </script>
</body>
</html>
