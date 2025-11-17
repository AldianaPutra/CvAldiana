<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="max-w-5xl mx-auto space-y-8 animate-fade-in-up">
    
    <div class="neon-box p-8 md:p-10 rounded-xl relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-4 opacity-10 text-9xl font-bold text-neon select-none pointer-events-none">ID</div>
        <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-neon to-transparent opacity-50"></div>
        
        <div class="relative z-10">
            <div class="flex items-center space-x-2 mb-2">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-ping"></span>
                <span class="text-xs text-neon font-mono tracking-widest">SYSTEM_ONLINE</span>
            </div>
            
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-2 tracking-tight">
                HELLO, <span class="text-transparent bg-clip-text bg-gradient-to-r from-neon to-purple-500">WORLD.</span>
            </h1>
            
            <p class="text-cyan-300 text-lg md:text-xl font-mono mb-6">
                > Initializing user: <?= $profile['full_name'] ?> <span class="animate-pulse">_</span>
            </p>
            
            <div class="bg-black/40 p-4 border-l-4 border-neon rounded-r-lg backdrop-blur-sm">
                <p class="text-gray-300 leading-relaxed font-light text-lg">
                    <?= $profile['summary'] ?>
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <div class="neon-box p-6 rounded-lg h-full flex flex-col justify-between">
            <div>
                <h3 class="text-neon font-bold mb-4 border-b border-gray-700 pb-2 flex justify-between">
                    <span>:: UPLINK_DATA</span>
                    <span class="text-xs text-gray-500">[SECURE]</span>
                </h3>
                <ul class="space-y-4 font-mono text-sm">
                    <li class="flex items-center group cursor-pointer">
                        <span class="w-8 text-gray-600">[@]</span>
                        <span class="text-white group-hover:text-neon transition ml-2"><?= $profile['email'] ?></span>
                    </li>
                    <li class="flex items-center group cursor-pointer">
                        <span class="w-8 text-gray-600">[#]</span>
                        <span class="text-white group-hover:text-neon transition ml-2"><?= $profile['phone'] ?></span>
                    </li>
                    <li class="flex items-center group cursor-pointer">
                        <span class="w-8 text-gray-600">[L]</span>
                        <span class="text-white group-hover:text-neon transition ml-2"><?= $profile['address'] ?></span>
                    </li>
                </ul>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-800 text-center">
                <a href="mailto:<?= $profile['email'] ?>" class="inline-block w-full py-2 bg-neon/10 hover:bg-neon/20 text-neon border border-neon rounded transition text-sm tracking-widest">
                    INITIATE_COMMUNICATION
                </a>
            </div>
        </div>

        <div class="neon-box p-6 rounded-lg relative overflow-hidden">
            <h3 class="text-neon font-bold mb-4 border-b border-gray-700 pb-2">:: SYSTEM_STATUS</h3>
            
            <div class="space-y-3 mb-6">
                <p class="text-xs text-gray-500 uppercase tracking-widest mb-2">Top Capabilities</p>
                <?php if(!empty($top_skills)): ?>
                    <?php foreach($top_skills as $skill): ?>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-300"><?= $skill['skill_name'] ?></span>
                        <div class="w-24 h-1.5 bg-gray-800 rounded-full">
                            <div class="h-full bg-purple-500 rounded-full" style="width: <?= $skill['level'] ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="bg-gray-900/50 p-3 rounded border border-gray-700">
                <p class="text-xs text-gray-500 uppercase mb-1">Current Mission</p>
                <?php if($latest_exp): ?>
                    <div class="text-white font-bold truncate"><?= $latest_exp['position'] ?></div>
                    <div class="text-neon text-xs">@ <?= $latest_exp['company'] ?></div>
                <?php else: ?>
                    <div class="text-gray-500 text-xs">No active mission.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>