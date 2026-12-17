<nav class="bottom-nav" aria-label="Navigasi utama">
    <a href="<?php echo e(route('beranda')); ?>" class="bottom-nav-item <?php echo e(($active ?? '') === 'beranda' ? 'active' : ''); ?>">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="<?php echo e(($active ?? '') === 'beranda' ? 'currentColor' : 'none'); ?>" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5z"/>
        </svg>
        <span>Beranda</span>
    </a>
    <a href="<?php echo e(route('kalender')); ?>" class="bottom-nav-item <?php echo e(($active ?? '') === 'kalender' ? 'active' : ''); ?>">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="3"/>
            <line x1="16" y1="2" x2="16" y2="6"/>
            <line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
        </svg>
        <span>Kalender</span>
    </a>
</nav>
<?php /**PATH C:\laragon\www\Tugasku\resources\views/partials/bottom-nav.blade.php ENDPATH**/ ?>