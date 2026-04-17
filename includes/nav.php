<?php
$current_page = basename($_SERVER['PHP_SELF']);
function nav_link($href, $label, $current) {
    $file = basename($href);
    $active = ($current === $file) ? 'text-primary-700 font-semibold border-b-2 border-primary-700' : 'text-gray-700 hover:text-primary-700';
    return "<a href=\"{$href}\" class=\"{$active} transition-colors duration-200 text-sm font-medium pb-1\">{$label}</a>";
}
?>
<header class="sticky top-0 z-50 bg-white shadow-sm" role="banner">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <nav class="flex items-center justify-between h-16" role="navigation" aria-label="Navigasi utama">

            <!-- Logo -->
            <a href="/" class="flex items-center gap-2 flex-shrink-0" aria-label="Wicaksana Digital - Beranda">
                <img src="/assets/img/wicakanadigital.jpg"
                     alt="Wicaksana Digital - Toko IT Terpercaya"
                     class="h-10 w-auto object-contain rounded-lg"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div style="display:none;" class="items-center gap-2">
                    <div class="w-9 h-9 bg-primary-700 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-primary-700 font-bold text-lg leading-tight block">Wicaksana</span>
                        <span class="text-accent-500 font-semibold text-xs leading-tight block -mt-1">Digital</span>
                    </div>
                </div>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-7" role="list">
                <?= nav_link('/index.php', 'Beranda', $current_page) ?>
                <?= nav_link('/layanan.php', 'Layanan', $current_page) ?>
                <?= nav_link('/tentang.php', 'Tentang Kami', $current_page) ?>
                <?= nav_link('/kontak.php', 'Kontak', $current_page) ?>
            </div>

            <!-- Desktop CTA -->
            <a href="https://wa.me/62895361262940?text=Halo%20Wicaksana%20Digital%2C%20saya%20ingin%20bertanya%20tentang%20layanan%20Anda."
               target="_blank" rel="noopener noreferrer"
               class="hidden md:inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white text-sm font-semibold px-4 py-2 rounded-full transition-colors duration-200">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                Hubungi Kami
            </a>

            <!-- Mobile Hamburger -->
            <button id="menu-toggle" type="button"
                    class="md:hidden p-2 rounded-lg text-gray-600 hover:text-primary-700 hover:bg-gray-100 transition-colors duration-200"
                    aria-controls="mobile-menu" aria-expanded="false" aria-label="Buka menu navigasi">
                <svg id="icon-open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </nav>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-gray-100 py-4 space-y-1" role="menu">
            <a href="/index.php"   class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-700 rounded-lg transition-colors" role="menuitem">Beranda</a>
            <a href="/layanan.php" class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-700 rounded-lg transition-colors" role="menuitem">Layanan</a>
            <a href="/tentang.php" class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-700 rounded-lg transition-colors" role="menuitem">Tentang Kami</a>
            <a href="/kontak.php"  class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-700 rounded-lg transition-colors" role="menuitem">Kontak</a>
            <div class="px-4 pt-2">
                <a href="https://wa.me/62895361262940?text=Halo%20Wicaksana%20Digital%2C%20saya%20ingin%20bertanya%20tentang%20layanan%20Anda."
                   target="_blank" rel="noopener noreferrer"
                   class="flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white text-sm font-semibold px-4 py-2.5 rounded-full transition-colors duration-200 w-full">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </div>
</header>
