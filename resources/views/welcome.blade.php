<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OptiStok — Fuzzy Intelligence Engine</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #0a0a0f;
            color: #e2e8f0;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Animated gradient background */
        .hero-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            background: radial-gradient(ellipse 80% 60% at 50% -20%, rgba(120, 40, 200, 0.4), transparent),
                radial-gradient(ellipse 60% 50% at 80% 50%, rgba(29, 78, 216, 0.3), transparent),
                radial-gradient(ellipse 50% 40% at 20% 80%, rgba(219, 39, 119, 0.25), transparent),
                #0a0a0f;
        }

        /* Floating particles */
        .particles {
            position: fixed;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            width: 3px;
            height: 3px;
            background: rgba(168, 85, 247, 0.6);
            border-radius: 50%;
            animation: floatUp var(--dur) linear infinite;
            left: var(--x);
            bottom: -10px;
            animation-delay: var(--delay);
        }

        @keyframes floatUp {
            0% {
                transform: translateY(0) scale(1);
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                transform: translateY(-110vh) scale(0);
                opacity: 0;
            }
        }

        /* 3D Scene */
        .scene-3d {
            perspective: 800px;
            width: 320px;
            height: 320px;
            position: relative;
            margin: 0 auto;
        }

        .cube {
            width: 100%;
            height: 100%;
            position: relative;
            transform-style: preserve-3d;
            animation: cubeRotate 20s linear infinite;
        }

        .cube .face {
            position: absolute;
            width: 160px;
            height: 160px;
            top: 50%;
            left: 50%;
            margin: -80px 0 0 -80px;
            border: 2px solid rgba(168, 85, 247, 0.5);
            background: rgba(168, 85, 247, 0.08);
            backdrop-filter: blur(4px);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 30px rgba(168, 85, 247, 0.15), inset 0 0 30px rgba(168, 85, 247, 0.05);
            transition: border-color 0.5s, box-shadow 0.5s;
        }

        .cube .face svg {
            width: 48px;
            height: 48px;
            color: rgba(168, 85, 247, 0.6);
        }

        .cube .face:nth-child(1) {
            transform: rotateY(0deg) translateZ(80px);
        }

        .cube .face:nth-child(2) {
            transform: rotateY(90deg) translateZ(80px);
        }

        .cube .face:nth-child(3) {
            transform: rotateY(180deg) translateZ(80px);
        }

        .cube .face:nth-child(4) {
            transform: rotateY(-90deg) translateZ(80px);
        }

        .cube .face:nth-child(5) {
            transform: rotateX(90deg) translateZ(80px);
        }

        .cube .face:nth-child(6) {
            transform: rotateX(-90deg) translateZ(80px);
        }

        @keyframes cubeRotate {
            0% {
                transform: rotateX(-15deg) rotateY(0deg);
            }

            100% {
                transform: rotateX(-15deg) rotateY(360deg);
            }
        }

        /* Glow ring behind cube */
        .glow-ring {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 300px;
            height: 300px;
            margin: -150px 0 0 -150px;
            border-radius: 50%;
            border: 1px solid rgba(168, 85, 247, 0.2);
            box-shadow: 0 0 60px rgba(168, 85, 247, 0.15), 0 0 120px rgba(168, 85, 247, 0.05);
            animation: pulseRing 4s ease-in-out infinite;
        }

        @keyframes pulseRing {

            0%,
            100% {
                transform: scale(1);
                opacity: 0.6;
            }

            50% {
                transform: scale(1.1);
                opacity: 1;
            }
        }

        /* CTA Button */
        .btn-cta {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            background: linear-gradient(135deg, #7c3aed, #2563eb);
            color: #fff;
            padding: 1rem 2.5rem;
            border-radius: 9999px;
            font-weight: 700;
            font-size: 1.1rem;
            text-decoration: none;
            position: relative;
            overflow: hidden;
            box-shadow: 0 0 30px rgba(124, 58, 237, 0.4), 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .btn-cta:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 0 50px rgba(124, 58, 237, 0.6), 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .btn-cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.6s;
        }

        .btn-cta:hover::before {
            left: 100%;
        }

        /* Feature pills */
        .feature-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.8rem;
            font-weight: 500;
            color: #a5b4fc;
            backdrop-filter: blur(8px);
            transition: all 0.3s;
        }

        .feature-pill:hover {
            background: rgba(124, 58, 237, 0.15);
            border-color: rgba(124, 58, 237, 0.4);
            color: #c4b5fd;
        }

        /* Grid pattern */
        .grid-pattern {
            position: fixed;
            inset: 0;
            z-index: 0;
            opacity: 0.04;
            background-image: linear-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 60px 60px;
        }
    </style>
</head>

<body>
    <div class="hero-bg"></div>
    <div class="grid-pattern"></div>

    <!-- Particles -->
    <div class="particles">
        @for($i = 0; $i < 30; $i++)
            <div class="particle"
                style="--x:{{rand(0, 100)}}%;--dur:{{rand(8, 20)}}s;--delay:{{$i * 0.5}}s;width:{{rand(2, 5)}}px;height:{{rand(2, 5)}}px;background:rgba({{rand(120, 200)}},{{rand(50, 120)}},{{rand(200, 255)}},{{rand(3, 8) / 10}});">
            </div>
        @endfor
    </div>

    <div style="position: relative; z-index: 10; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 48px 24px; gap: 0;">

        <!-- 3D Cube Scene -->
        <div class="scene-3d" id="scene3d" style="margin-bottom: 48px;">
            <div class="glow-ring"></div>
            <div class="cube" id="cube3d">
                <div class="face">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <div class="face">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <div class="face">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <div class="face">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                    </svg>
                </div>
                <div class="face">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </div>
                <div class="face">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Title -->
        <h1 style="font-size: clamp(3.5rem, 8vw, 6rem); font-weight: 900; letter-spacing: -0.05em; line-height: 0.9; text-align: center; margin-bottom: 24px;">
            <span
                style="background: linear-gradient(to right, #a78bfa, #e879f9, #60a5fa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">OptiStok</span>
        </h1>

        <p style="font-size: clamp(1.05rem, 2vw, 1.35rem); text-align: center; color: #9ca3af; max-width: 42rem; margin: 0 auto 32px auto; font-weight: 500; line-height: 1.8; padding: 0 16px;">
            Sistem pendukung keputusan bertenaga <span style="color: #a78bfa; font-weight: 600;">Logika Fuzzy
                Tsukamoto</span>. Optimalkan inventaris dengan kecerdasan mesin yang elegan.
        </p>

        <!-- Feature Pills -->
        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin-bottom: 40px;">
            <span class="feature-pill"><span style="width:8px;height:8px;border-radius:50%;background:#8b5cf6;display:inline-block;"></span>Mesin Fuzzy
                Tsukamoto</span>
            <span class="feature-pill"><span style="width:8px;height:8px;border-radius:50%;background:#3b82f6;display:inline-block;"></span>Analisis Real-time</span>
            <span class="feature-pill"><span style="width:8px;height:8px;border-radius:50%;background:#ec4899;display:inline-block;"></span>Prediksi Cerdas</span>
            <span class="feature-pill"><span style="width:8px;height:8px;border-radius:50%;background:#10b981;display:inline-block;"></span>Rekomendasi
                Restock</span>
        </div>

        <!-- CTA -->
        <a href="{{ route('login') }}" class="btn-cta" style="margin-bottom: 32px;">
            Masuk Ruang Kerja
            <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
            </svg>
        </a>

        <p style="margin-top: 16px; font-size: 12px; color: #4b5563;">&copy; {{ date('Y') }} OptiStok Intelligence &mdash; Proyek Penelitian
            Logika Fuzzy</p>
    </div>

    <script>
        // Mouse-reactive 3D cube
        const scene = document.getElementById('scene3d');
        const cube = document.getElementById('cube3d');
        let mouseX = 0, mouseY = 0, currentX = 0, currentY = 0;

        document.addEventListener('mousemove', (e) => {
            mouseX = (e.clientX / window.innerWidth - 0.5) * 30;
            mouseY = (e.clientY / window.innerHeight - 0.5) * 30;
        });

        // Scroll reaction
        window.addEventListener('scroll', () => {
            const scrollY = window.scrollY;
            scene.style.transform = `translateY(${scrollY * 0.3}px) scale(${1 - scrollY * 0.001})`;
        });

        function animate() {
            currentX += (mouseX - currentX) * 0.05;
            currentY += (mouseY - currentY) * 0.05;
            cube.style.animationName = 'none';
            const time = Date.now() * 0.001;
            const autoRotateY = time * 18; // degrees per second
            cube.style.transform = `rotateX(${-15 + currentY}deg) rotateY(${autoRotateY + currentX}deg)`;
            requestAnimationFrame(animate);
        }
        animate();
    </script>
</body>

</html>