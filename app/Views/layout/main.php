<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> | <?= $profile['full_name'] ?></title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        neon: '#00f3ff',
                        void: '#050505',
                        glass: 'rgba(255, 255, 255, 0.05)'
                    },
                    animation: {
                        'grid-flow': 'gridMove 20s linear infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'spin-slow': 'spin 10s linear infinite',
                        'fade-in-up': 'fadeInUp 0.5s ease-out forwards'
                    },
                    keyframes: {
                        gridMove: {
                            '0%': { transform: 'translateY(0)' },
                            '100%': { transform: 'translateY(40px)' },
                        },
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #050505;
            color: #e2e8f0;
            font-family: 'Courier New', monospace; /* Font ala terminal */
            overflow-x: hidden;
        }
        /* Efek Grid Bergerak */
        .cyber-grid {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background-image: 
                linear-gradient(to right, rgba(0, 243, 255, 0.1) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(0, 243, 255, 0.1) 1px, transparent 1px);
            background-size: 40px 40px;
            transform: perspective(500px) rotateX(60deg);
            transform-origin: top center;
            opacity: 0.3;
            z-index: -1;
            animation: gridMove 20s linear infinite;
            pointer-events: none;
        }
        @keyframes gridMove {
            0% { background-position: 0 0; }
            100% { background-position: 0 40px; }
        }
        /* Neon Glow Class */
        .neon-box {
            background: rgba(10, 10, 20, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 243, 255, 0.2);
            box-shadow: 0 0 10px rgba(0, 243, 255, 0.05);
            transition: all 0.3s ease;
        }
        .neon-box:hover {
            border-color: #00f3ff;
            box-shadow: 0 0 20px rgba(0, 243, 255, 0.4), inset 0 0 10px rgba(0, 243, 255, 0.1);
            transform: translateY(-5px);
        }
        /* Active Link */
        .nav-active {
            color: #00f3ff;
            text-shadow: 0 0 10px #00f3ff;
            border-bottom: 2px solid #00f3ff;
            background: rgba(0, 243, 255, 0.05);
        }
        .blink { animation: pulse 1s infinite; }
    </style>
</head>
<body class="min-h-screen flex flex-col md:flex-row">

    <div class="cyber-grid"></div>

    <aside class="w-full md:w-64 bg-black/80 border-r border-cyan-900/30 flex flex-col z-50 sticky top-0 h-auto md:h-screen backdrop-blur-md">
        <div class="p-6 text-center border-b border-cyan-900/30">
            <div class="w-24 h-24 mx-auto rounded-full p-1 border-2 border-dashed border-neon animate-spin-slow mb-4 relative group cursor-pointer">
                <div class="w-full h-full rounded-full overflow-hidden relative z-10">
                   <img src="<?= $profile['photo_url'] ?>" class="w-full h-full object-cover" alt="Avatar">
                </div>
            </div>
            <h2 class="text-xl font-bold text-white tracking-widest uppercase"><?= explode(' ', $profile['full_name'])[0] ?>_SYSTEM</h2>
            <p class="text-xs text-neon mt-1 blink">● ONLINE</p>
        </div>

        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
            <a href="<?= base_url('/') ?>" class="block p-3 rounded hover:bg-cyan-900/20 transition <?= $page == 'home' ? 'nav-active' : 'text-gray-400' ?>">
                [01] :: DASHBOARD
            </a>
            <a href="<?= base_url('home/experience') ?>" class="block p-3 rounded hover:bg-cyan-900/20 transition <?= $page == 'experience' ? 'nav-active' : 'text-gray-400' ?>">
                [02] :: EXP_LOGS
            </a>
            <a href="<?= base_url('home/education') ?>" class="block p-3 rounded hover:bg-cyan-900/20 transition <?= $page == 'education' ? 'nav-active' : 'text-gray-400' ?>">
                [03] :: ACADEMY_DB
            </a>
            <a href="<?= base_url('home/skills') ?>" class="block p-3 rounded hover:bg-cyan-900/20 transition <?= $page == 'skills' ? 'nav-active' : 'text-gray-400' ?>">
                [04] :: SKILL_MATRIX
            </a>
            <a href="<?= base_url('home/portfolio') ?>" class="block p-3 rounded hover:bg-cyan-900/20 transition <?= $page == 'portfolio' ? 'nav-active' : 'text-gray-400' ?>">
                [05] :: PROJECT_ARCHIVES
            </a>
        </nav>
        
        <div class="p-4 text-xs text-gray-600 text-center border-t border-cyan-900/30">
            <p>SYS.VER.2.0.25</p>
            <p class="mt-1 opacity-50">SECURE CONNECTION</p>
        </div>
    </aside>

    <main class="flex-1 p-6 md:p-12 overflow-y-auto h-screen">
        <?= $this->renderSection('content') ?>
    </main>

</body>
</html>