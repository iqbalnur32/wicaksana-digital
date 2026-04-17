<?php
$page_title       = 'Kontak Kami - Wicaksana Digital | Hubungi via WhatsApp, Telepon & Email';
$page_canonical   = 'https://wicaksanadigital.com/kontak.php';
$page_description = 'Hubungi Wicaksana Digital untuk konsultasi gratis. Tersedia via WhatsApp, telepon, dan email. Buka Senin–Sabtu 08.00–17.00.';
$page_keywords    = 'kontak wicaksana digital, service laptop terdekat, hubungi toko IT, WhatsApp wicaksana digital';
require_once 'includes/header.php';
require_once 'includes/nav.php';

$contact_items = [
    [
        'icon'    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>',
        'label'   => 'Alamat Toko',
        'value'   => 'Graha Harapan Regency, Blok G3 No 3<br>Babelan Kota, Kec. Babelan<br>Kab. Bekasi, Jawa Barat 17610',
        'link'    => null,
        'bg'      => 'bg-blue-100 text-blue-700',
    ],
    [
        'icon'    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>',
        'label'   => 'Telepon / WhatsApp',
        'value'   => '0895-3612-6294-0',
        'link'    => 'tel:+62895361262940',
        'bg'      => 'bg-green-100 text-green-700',
    ],
    [
        'icon'    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
        'label'   => 'Email',
        'value'   => 'wicaksanadigital@gmail.com',
        'link'    => 'mailto:wicaksanadigital@gmail.com',
        'bg'      => 'bg-amber-100 text-amber-700',
    ],
    [
        'icon'    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'label'   => 'Jam Operasional',
        'value'   => 'Senin – Sabtu: 08.00 – 17.00<br>Minggu & Libur Nasional: Tutup',
        'link'    => null,
        'bg'      => 'bg-purple-100 text-purple-700',
    ],
];

$marketplace = [
    ['label' => 'Tokopedia', 'url' => 'https://www.tokopedia.com/wicaksana-digital', 'color' => 'bg-green-500', 'letter' => 'T'],
    ['label' => 'Shopee',    'url' => 'https://shopee.co.id/iqbalnur322',            'color' => 'bg-orange-500', 'letter' => 'S'],
];

$wa_topics = [
    ['label' => 'Service Laptop/Komputer',    'msg' => 'Halo%20Wicaksana%20Digital%2C%20saya%20ingin%20servis%20laptop%2Fkomputer.'],
    ['label' => 'Tanya Stok Laptop',          'msg' => 'Halo%20Wicaksana%20Digital%2C%20saya%20ingin%20tanya%20stok%20laptop.'],
    ['label' => 'Pasang Jaringan WiFi/LAN',   'msg' => 'Halo%20Wicaksana%20Digital%2C%20saya%20ingin%20konsultasi%20instalasi%20jaringan.'],
    ['label' => 'Pemasangan CCTV',            'msg' => 'Halo%20Wicaksana%20Digital%2C%20saya%20ingin%20pasang%20CCTV.'],
    ['label' => 'IT Borongan / Kontrak',      'msg' => 'Halo%20Wicaksana%20Digital%2C%20saya%20tertarik%20dengan%20paket%20IT%20borongan.'],
    ['label' => 'Pembuatan Website',          'msg' => 'Halo%20Wicaksana%20Digital%2C%20saya%20ingin%20konsultasi%20pembuatan%20website.'],
];
?>

<main id="main-content">

    <!-- ====== PAGE HEADER ====== -->
    <section class="hero-gradient pt-12 pb-16 relative overflow-hidden" aria-labelledby="page-heading">
        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 text-center">
            <nav aria-label="Breadcrumb" class="mb-4">
                <ol class="inline-flex items-center gap-2 text-blue-200 text-xs">
                    <li><a href="/" class="hover:text-white transition-colors">Beranda</a></li>
                    <li aria-hidden="true"><span class="mx-1">/</span></li>
                    <li class="text-white font-medium" aria-current="page">Kontak</li>
                </ol>
            </nav>
            <h1 id="page-heading" class="text-3xl sm:text-4xl font-extrabold text-white mb-4">
                Hubungi Kami
            </h1>
            <p class="text-blue-100 max-w-lg mx-auto text-sm sm:text-base">
                Ada pertanyaan atau butuh layanan? Kami siap membantu. Konsultasi gratis, tanpa syarat.
            </p>
        </div>
        <div class="wave-bottom" aria-hidden="true">
            <svg viewBox="0 0 1440 48" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M0,32 C360,0 1080,64 1440,32 L1440,48 L0,48 Z" fill="#ffffff"/>
            </svg>
        </div>
    </section>

    <!-- ====== CONTACT CARDS ====== -->
    <section class="py-12 bg-white" aria-label="Informasi kontak">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <?php foreach ($contact_items as $i => $item): ?>
                <div class="flex flex-col items-start gap-3 p-5 bg-gray-50 rounded-2xl border border-gray-100" data-reveal data-delay="<?= $i * 80 ?>">
                    <div class="w-11 h-11 <?= $item['bg'] ?> rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <?= $item['icon'] ?>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1"><?= $item['label'] ?></div>
                        <?php if ($item['link']): ?>
                        <a href="<?= $item['link'] ?>" class="text-sm font-semibold text-gray-900 hover:text-primary-700 transition-colors">
                            <?= $item['value'] ?>
                        </a>
                        <?php else: ?>
                        <div class="text-sm font-semibold text-gray-900 leading-relaxed"><?= $item['value'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ====== MAIN CONTENT: Form + WA ====== -->
    <section class="py-8 pb-16 bg-white" aria-label="Formulir kontak dan WhatsApp">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="grid lg:grid-cols-5 gap-8">

                <!-- LEFT: Contact Form -->
                <div class="lg:col-span-3" data-reveal>
                    <div class="bg-gray-50 rounded-2xl border border-gray-100 p-7">
                        <h2 class="text-xl font-extrabold text-gray-900 mb-1">Kirim Pesan</h2>
                        <p class="text-gray-500 text-sm mb-6">Isi formulir di bawah dan kami akan segera merespons. Atau gunakan WhatsApp untuk respon lebih cepat.</p>

                        <form id="contact-form" method="post" novalidate aria-label="Formulir kontak">
                            <div class="space-y-4">
                                <div class="grid sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="nama" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                            Nama Lengkap <span class="text-red-500" aria-hidden="true">*</span>
                                        </label>
                                        <input type="text" id="nama" name="nama" required autocomplete="name"
                                               placeholder="Nama Anda"
                                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-white focus:border-primary-500 transition-colors">
                                    </div>
                                    <div>
                                        <label for="telepon" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                            No. Telepon / WA
                                        </label>
                                        <input type="tel" id="telepon" name="telepon" autocomplete="tel"
                                               placeholder="08xx-xxxx-xxxx"
                                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-white focus:border-primary-500 transition-colors">
                                    </div>
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                        Email <span class="text-red-500" aria-hidden="true">*</span>
                                    </label>
                                    <input type="email" id="email" name="email" required autocomplete="email"
                                           placeholder="email@anda.com"
                                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-white focus:border-primary-500 transition-colors">
                                </div>

                                <div>
                                    <label for="layanan" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                        Layanan yang Diminati
                                    </label>
                                    <select id="layanan" name="layanan"
                                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-white focus:border-primary-500 transition-colors appearance-none">
                                        <option value="">— Pilih Layanan —</option>
                                        <option value="service">Service Laptop &amp; Komputer</option>
                                        <option value="jualbeli">Jual Beli Laptop Kantor</option>
                                        <option value="borongan">IT Borongan</option>
                                        <option value="jaringan">Instalasi Jaringan</option>
                                        <option value="cctv">Pemasangan CCTV</option>
                                        <option value="website">Pembuatan Website</option>
                                        <option value="lainnya">Lainnya</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="pesan" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                        Pesan <span class="text-red-500" aria-hidden="true">*</span>
                                    </label>
                                    <textarea id="pesan" name="pesan" rows="5" required
                                              placeholder="Ceritakan kebutuhan atau masalah Anda secara singkat..."
                                              class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-white focus:border-primary-500 transition-colors resize-none"></textarea>
                                </div>

                                <button type="submit"
                                        class="w-full flex items-center justify-center gap-2 bg-primary-700 hover:bg-primary-800 text-white font-bold py-3 rounded-xl transition-colors duration-200 text-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                    </svg>
                                    Kirim Pesan via WhatsApp
                                </button>

                                <p class="text-xs text-gray-400 text-center">
                                    * Pesan akan diteruskan via WhatsApp untuk respon lebih cepat.
                                </p>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- RIGHT: WhatsApp + Quick topics -->
                <div class="lg:col-span-2 space-y-5" data-reveal>
                    <!-- WhatsApp CTA Card -->
                    <div class="bg-green-500 rounded-2xl p-6 text-white">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="font-bold text-base leading-tight">Chat Langsung via WhatsApp</h2>
                                <p class="text-green-100 text-xs">Respon cepat, konsultasi gratis</p>
                            </div>
                        </div>
                        <p class="text-green-100 text-sm mb-4 leading-relaxed">
                            Untuk respon paling cepat, hubungi kami langsung via WhatsApp. Kami biasanya merespon dalam waktu &lt; 1 jam.
                        </p>
                        <a href="https://wa.me/62895361262940?text=Halo%20Wicaksana%20Digital%2C%20saya%20ingin%20konsultasi."
                           target="_blank" rel="noopener noreferrer"
                           class="flex items-center justify-center gap-2 bg-white text-green-600 font-bold py-3 rounded-xl text-sm hover:bg-green-50 transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            Buka WhatsApp Sekarang
                        </a>
                    </div>

                    <!-- Marketplace Links -->
                    <div class="bg-gray-50 rounded-2xl border border-gray-100 p-5">
                        <h3 class="text-sm font-bold text-gray-700 mb-3">Beli di Marketplace</h3>
                        <div class="flex gap-3">
                            <?php foreach ($marketplace as $mp): ?>
                            <a href="<?= $mp['url'] ?>" target="_blank" rel="noopener noreferrer"
                               class="flex-1 flex items-center justify-center gap-2 <?= $mp['color'] ?> hover:opacity-90 text-white text-sm font-semibold py-2.5 rounded-xl transition-opacity duration-150">
                                <span class="font-black text-base"><?= $mp['letter'] ?></span>
                                <?= $mp['label'] ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Quick Topic Buttons -->
                    <div class="bg-gray-50 rounded-2xl border border-gray-100 p-5">
                        <h3 class="text-sm font-bold text-gray-700 mb-3">Tanya Cepat Topik Tertentu</h3>
                        <div class="grid grid-cols-1 gap-2">
                            <?php foreach ($wa_topics as $t): ?>
                            <a href="https://wa.me/62895361262940?text=<?= $t['msg'] ?>"
                               target="_blank" rel="noopener noreferrer"
                               class="flex items-center gap-2 text-xs font-medium text-gray-700 bg-white border border-gray-200 hover:border-green-400 hover:text-green-700 px-3 py-2.5 rounded-lg transition-all duration-150">
                                <svg class="w-3.5 h-3.5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                </svg>
                                <?= $t['label'] ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ====== GOOGLE MAPS ====== -->
    <section class="bg-gray-100 py-8" aria-label="Lokasi toko di peta">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-5" data-reveal>
                <h2 class="text-xl font-extrabold text-gray-900">Lokasi Toko Kami</h2>
                <p class="text-gray-500 text-sm mt-1">Kunjungi kami langsung di toko untuk servis on-site.</p>
            </div>
            <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm" data-reveal>
                <!-- GANTI src iframe di bawah dengan Google Maps Embed URL toko Anda -->
                <iframe
                    src="https://www.google.com/maps?q=Graha+Harapan+Regency+Blok+G3+No+3+Babelan+Kota+Kec+Babelan+Kabupaten+Bekasi+Jawa+Barat+17610&output=embed"
                    width="100%"
                    height="380"
                    style="border:0; display:block;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Lokasi Wicaksana Digital di Google Maps"
                    aria-label="Peta lokasi Wicaksana Digital">
                </iframe>
            </div>
            <p class="text-center text-xs text-gray-400 mt-3">
                Graha Harapan Regency, Blok G3 No 3, Babelan Kota, Kec. Babelan, Kab. Bekasi, Jawa Barat 17610
            </p>
        </div>
    </section>

</main>

<?php require_once 'includes/footer.php'; ?>
