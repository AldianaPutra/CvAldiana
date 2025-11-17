<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-10">
    <h2 class="text-3xl font-bold text-white flex items-center">
        <span class="w-2 h-8 bg-neon mr-4 shadow-[0_0_10px_#00f3ff]"></span>
        EXPERIENCE_LOGS
    </h2>
    <span class="text-xs font-mono text-gray-500 border border-gray-700 px-2 py-1 rounded">CHRONOLOGICAL_ORDER</span>
</div>

<div class="relative space-y-0 pb-12">
    <div class="absolute left-4 md:left-1/2 top-0 h-full w-0.5 bg-gradient-to-b from-neon via-purple-600 to-gray-900 opacity-40"></div>

    <?php foreach($experiences as $index => $exp): ?>
    <?php $isRight = $index % 2 !== 0; ?>
    
    <div class="relative flex flex-col md:flex-row items-center w-full mb-12 group">
        
        <div class="hidden md:block w-1/2 <?= $isRight ? 'order-1' : 'order-3' ?>"></div>

        <div class="absolute left-[11px] md:left-1/2 md:-ml-[6px] w-3 h-3 rounded-full bg-black border-2 border-neon z-10 shadow-[0_0_10px_#00f3ff] group-hover:scale-150 transition duration-300 order-2"></div>

        <div class="w-full md:w-1/2 pl-12 md:pl-0 <?= $isRight ? 'md:pl-12 order-3' : 'md:pr-12 order-1 md:text-right' ?>">
            
            <div class="neon-box p-6 rounded-xl border-l-4 <?= $isRight ? 'border-l-purple-500' : 'border-l-neon md:border-l-0 md:border-r-4 md:border-r-neon' ?> relative hover:-translate-y-2 transition duration-300">
                
                <span class="absolute -top-3 <?= $isRight ? 'right-4' : 'right-4 md:right-auto md:left-4' ?> bg-gray-900 text-neon text-xs font-mono border border-neon px-2 py-1 rounded shadow-lg">
                    [<?= $exp['year_start'] ?> - <?= $exp['year_end'] ?>]
                </span>

                <h3 class="text-xl font-bold text-white mt-2 group-hover:text-neon transition"><?= $exp['position'] ?></h3>
                <div class="text-sm text-purple-400 mb-3 font-medium uppercase tracking-wider">
                    <?= $exp['company'] ?>
                </div>
                
                <p class="text-gray-400 text-sm leading-relaxed">
                    <?= $exp['description'] ?>
                </p>
                
                <div class="mt-4 pt-3 border-t border-gray-800 flex <?= $isRight ? 'justify-start' : 'justify-start md:justify-end' ?>">
                    <span class="text-[10px] uppercase text-gray-500 bg-gray-900 px-2 py-0.5 rounded border border-gray-800">
                        TYPE: <?= $exp['type'] ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>