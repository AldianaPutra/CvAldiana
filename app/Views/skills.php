<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="max-w-5xl mx-auto">
    <h2 class="text-3xl font-bold text-white mb-2 flex items-center">
        <span class="text-neon mr-2">>></span> SKILL_MATRIX
    </h2>
    <p class="text-gray-500 text-sm mb-10 font-mono">LOADING DRIVERS... COMPLETE.</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <?php foreach($skills as $skill): ?>
        <div class="group">
            <div class="neon-box p-5 rounded-lg relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-neon/5 to-purple-500/5 opacity-0 group-hover:opacity-100 transition duration-500"></div>
                
                <div class="flex justify-between items-end mb-3 relative z-10">
                    <span class="font-bold text-white tracking-wider text-lg"><?= strtoupper($skill['skill_name']) ?></span>
                    <span class="text-4xl font-bold text-gray-800 group-hover:text-white/20 transition duration-300 absolute right-0 -top-2">
                        <?= $skill['level'] ?>%
                    </span>
                </div>
                
                <div class="w-full h-4 bg-black/50 rounded-sm overflow-hidden border border-gray-700 relative z-10">
                    <div class="h-full bg-gradient-to-r from-blue-600 via-cyan-500 to-neon shadow-[0_0_15px_#00f3ff] relative group-hover:animate-pulse" style="width: <?= $skill['level'] ?>%">
                        <div class="absolute top-0 left-0 w-full h-[1px] bg-white/50"></div>
                    </div>
                </div>

                <div class="flex justify-between mt-2 text-[10px] font-mono text-gray-500">
                    <span>SYNCED</span>
                    <span>VER.<?= rand(1,9) ?>.0</span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="mt-12 p-4 bg-black border border-gray-800 font-mono text-xs text-green-500 rounded">
        <p>> System check complete.</p>
        <p>> All modules functioning within normal parameters.</p>
        <p class="animate-pulse">> Ready for new deployment.</p>
    </div>
</div>

<?= $this->endSection() ?>