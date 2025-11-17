<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="max-w-4xl mx-auto">
    <h2 class="text-3xl font-bold text-white mb-8 border-b-2 border-gray-800 pb-4">
        ACADEMIC_DATABASE
    </h2>

    <div class="grid gap-6">
        <?php foreach($educations as $edu): ?>
        <div class="neon-box group p-0 rounded-xl overflow-hidden flex flex-col md:flex-row">
            
            <div class="bg-gray-900 w-full md:w-32 flex flex-col items-center justify-center p-4 border-b md:border-b-0 md:border-r border-gray-800 group-hover:bg-purple-900/20 transition">
                <span class="text-2xl md:text-3xl font-bold text-white"><?= $edu['year_end'] ?></span>
                <span class="text-xs text-gray-500">MASIH STUDI</span>
            </div>

            <div class="p-6 flex-1 relative">
                <div class="absolute top-0 right-0 w-8 h-8 border-t-2 border-r-2 border-neon opacity-0 group-hover:opacity-100 transition"></div>

                <h3 class="text-2xl font-bold text-white group-hover:text-neon transition"><?= $edu['institution'] ?></h3>
                <div class="inline-block bg-purple-600/20 text-purple-300 text-xs px-2 py-1 rounded mt-2 mb-4 border border-purple-500/30">
                    <?= $edu['degree'] ?>
                </div>
                
                <p class="text-gray-400 text-sm border-l-2 border-gray-700 pl-4">
                    <?= $edu['description'] ?>
                </p>

                <div class="mt-4 text-xs text-gray-600 font-mono text-right">
                    ID_REF: EDU-<?= $edu['id'] ?> // <?= $edu['year_start'] ?>-<?= $edu['year_end'] ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?= $this->endSection() ?>