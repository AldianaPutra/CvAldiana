<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $profile['full_name'] ?> - CV</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .smooth-scroll { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 smooth-scroll">

    <nav class="fixed w-full bg-white/90 backdrop-blur-sm shadow-sm z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="text-xl font-bold text-blue-600">MyCV</a>
            <div class="hidden md:flex space-x-8 text-sm font-medium text-slate-600">
                <a href="#about" class="hover:text-blue-600 transition">Tentang</a>
                <a href="#experience" class="hover:text-blue-600 transition">Pengalaman</a>
                <a href="#education" class="hover:text-blue-600 transition">Pendidikan</a>
                <a href="#skills" class="hover:text-blue-600 transition">Keahlian</a>
            </div>
        </div>
    </nav>

    <header id="about" class="pt-32 pb-16 md:pt-48 md:pb-32 bg-white">
        <div class="container mx-auto px-6 text-center md:text-left">
            <div class="flex flex-col md:flex-row items-center gap-10">
                <div class="relative shrink-0">
                    
                    <img src="<?= $profile['photo_url'] ?>" alt="Profile Photo" class="w-40 h-40 md:w-56 md:h-56 rounded-full object-cover border-4 border-blue-100 shadow-xl">
                </div>
                
                <div class="space-y-4">
                    <h1 class="text-4xl md:text-5xl font-bold text-slate-900"><?= $profile['full_name'] ?></h1>
                    <p class="text-xl text-blue-600 font-medium"><?= $profile['job_title'] ?></p>
                    <p class="text-slate-600 max-w-2xl leading-relaxed"><?= $profile['summary'] ?></p>
                    
                    <div class="flex flex-wrap justify-center md:justify-start gap-4 pt-4 text-sm text-slate-500">
                        <span class="flex items-center gap-1">📧 <?= $profile['email'] ?></span>
                        <span class="flex items-center gap-1">📞 <?= $profile['phone'] ?></span>
                        <span class="flex items-center gap-1">📍 <?= $profile['address'] ?></span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-6 py-12 space-y-16">

        <section id="experience">
            <h2 class="text-2xl font-bold text-slate-800 mb-8 border-l-4 border-blue-600 pl-4">Riwayat Pengalaman</h2>
            <div class="grid gap-6">
                <?php foreach($experiences as $exp): ?>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <div class="flex flex-col md:flex-row justify-between md:items-start mb-2">
                        <div>
                            <h3 class="text-xl font-bold text-slate-900"><?= $exp['position'] ?></h3>
                            <span class="text-blue-600 font-medium"><?= $exp['company'] ?></span>
                             <span class="ml-2 px-2 py-0.5 text-xs rounded-full bg-slate-100 text-slate-600 border border-slate-200 capitalize">
                                <?= $exp['type'] ?>
                            </span>
                        </div>
                        <span class="text-sm font-mono text-slate-500 bg-slate-50 px-3 py-1 rounded mt-2 md:mt-0 inline-block">
                            <?= $exp['year_start'] ?> - <?= $exp['year_end'] ?>
                        </span>
                    </div>
                    <p class="text-slate-600 mt-3 leading-relaxed"><?= $exp['description'] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            
            <section id="education">
                <h2 class="text-2xl font-bold text-slate-800 mb-8 border-l-4 border-blue-600 pl-4">Pendidikan</h2>
                <div class="space-y-6">
                    <?php foreach($educations as $edu): ?>
                    <div class="relative pl-8 border-l-2 border-slate-200 pb-8 last:pb-0">
                        <div class="absolute -left-[9px] top-0 w-4 h-4 bg-blue-600 rounded-full border-4 border-white shadow"></div>
                        <h3 class="text-lg font-bold text-slate-900"><?= $edu['institution'] ?></h3>
                        <p class="text-slate-700 font-medium"><?= $edu['degree'] ?></p>
                        <span class="text-sm text-slate-500 block mb-2"><?= $edu['year_start'] ?> - <?= $edu['year_end'] ?></span>
                        <p class="text-slate-600 text-sm"><?= $edu['description'] ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="skills">
                <h2 class="text-2xl font-bold text-slate-800 mb-8 border-l-4 border-blue-600 pl-4">Keahlian</h2>
                <div class="grid grid-cols-1 gap-4">
                    <?php foreach($skills as $skill): ?>
                    <div class="bg-white p-4 rounded-lg border border-slate-100 shadow-sm">
                        <div class="flex justify-between mb-1">
                            <span class="font-medium text-slate-700"><?= $skill['skill_name'] ?></span>
                            <span class="text-sm text-slate-500"><?= $skill['level'] ?>%</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-2.5">
                            <div class="bg-blue-600 h-2.5 rounded-full transition-all duration-1000" style="width: <?= $skill['level'] ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>

    </main>

    <footer class="bg-slate-900 text-white py-8 mt-12">
        <div class="container mx-auto px-6 text-center">
            <p class="opacity-75">&copy; <?= date('Y') ?> <?= $profile['full_name'] ?>. Dibuat dengan CodeIgniter 4 & Tailwind.</p>
        </div>
    </footer>

</body>
</html>