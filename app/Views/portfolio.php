<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-end mb-8">
    <h2 class="text-3xl font-bold text-white">PROJECT_ARCHIVES</h2>
    <div class="flex space-x-2">
        <span class="w-3 h-3 bg-red-500 rounded-full"></span>
        <span class="w-3 h-3 bg-yellow-500 rounded-full"></span>
        <span class="w-3 h-3 bg-green-500 rounded-full"></span>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php if(!empty($portfolio)): ?>
        <?php foreach($portfolio as $item): ?>
        <div class="group relative h-64 rounded-lg overflow-hidden border border-gray-800 bg-black cursor-pointer">
            
            <img src="<?= $item['image_url'] ?? 'https://placehold.co/600x400/101010/00f3ff?text=PROJECT' ?>" 
                 alt="<?= $item['title'] ?>" 
                 class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:opacity-40 group-hover:scale-110 transition duration-700 grayscale group-hover:grayscale-0">
            
            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent"></div>

            <div class="absolute bottom-0 left-0 w-full p-6 translate-y-2 group-hover:translate-y-0 transition duration-300">
                <div class="text-neon text-xs font-mono mb-1 opacity-0 group-hover:opacity-100 transition delay-100">
                    CATEGORY: <?= strtoupper($item['category'] ?? 'DEV') ?>
                </div>
                <h3 class="text-xl font-bold text-white mb-2"><?= $item['title'] ?></h3>
                <p class="text-gray-400 text-sm line-clamp-2 group-hover:text-gray-200 transition">
                    <?= $item['description'] ?>
                </p>
                
                <div class="mt-4 h-0 group-hover:h-auto overflow-hidden transition-all">
                    <?php if(!empty($item['link'])): ?>
                    <a href="<?= $item['link'] ?>" target="_blank" class="inline-flex items-center text-neon text-sm hover:underline">
                        ACCESS_TERMINAL <span class="ml-1">→</span>
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="absolute inset-0 border-2 border-transparent group-hover:border-neon/50 rounded-lg transition duration-300 pointer-events-none"></div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-span-full text-center py-12 border border-dashed border-gray-700 rounded">
            <p class="text-gray-500 font-mono">NO_DATA_FOUND // ARCHIVES EMPTY</p>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>