<?php
$barang       = $barang ?? (object)[];
$namaBarang   = $barang->nama_barang ?? '-';
$ratingAvg    = (float) ($rating_avg ?? 0);
$ratingCount  = (int) ($rating_count ?? 0);
$ulasanList   = $ulasan_list ?? [];
$katalogUrl   = base_url('user_ticket/permintaan_persediaan');
$detailBase   = base_url('user_ticket/detail_barang/');
$ulasanUrl    = base_url('user_ticket/ulasan_barang/' . (int) ($barang->id ?? 0));
$adaGambar    = !empty($barang->gambar) && file_exists(FCPATH . 'uploads/persediaan/' . $barang->gambar);
$kategoriNama = $barang->kategori_nama ?? ($barang->kategori_kode ?? '');
$satuan          = $barang->satuan ?? null;
$totalDisetujui  = (int) ($total_disetujui ?? ($total_diminta ?? 0));

// Bintang statis (n dari 5)
$renderStars = static function (int $n, string $class = 'text-base'): string {
    $out = '<span class="inline-flex gap-0.5 ' . $class . '" role="img" aria-label="' . $n . ' dari 5 bintang">';
    for ($i = 1; $i <= 5; $i++) {
        $out .= '<span aria-hidden="true" class="' . ($i <= $n ? 'text-amber-400' : 'text-slate-200') . '">★</span>';
    }
    return $out . '</span>';
};

// Info barang
$infoItems = [
    ['label' => 'Kode barang', 'value' => $barang->kode_barang ?? '-',
     'icon'  => 'M7 7h.01M7 3h5a2 2 0 011.41.59l7 7a2 2 0 010 2.82l-5 5a2 2 0 01-2.82 0l-7-7A2 2 0 015 10V5a2 2 0 012-2z'],
    ['label' => 'Kategori', 'value' => $kategoriNama !== '' ? $kategoriNama : '-',
     'icon'  => 'M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z'],
];
if (!empty($satuan)) {
    $infoItems[] = ['label' => 'Satuan', 'value' => $satuan,
     'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10L4 17V7'];
}
$infoItems[] = [
    'label' => 'Total diminta',
    'value' => ($totalDisetujui > 0 ? number_format($totalDisetujui, 0, ',', '.') . ' ' . ($satuan ?? 'item') : '0 ' . ($satuan ?? 'item')),
    'icon'  => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'
];
?>

<div class="sp-detail max-w-6xl mx-auto mt-6 mb-24 px-4 space-y-16" style="--brand:#0B2E6B">

    <!-- ================= BREADCRUMB ================= -->
    <nav aria-label="Breadcrumb">
        <div class="flex items-center gap-2 text-sm text-slate-400 font-normal min-w-0">
            <a href="<?= base_url('user/dashboard') ?>" onclick="clearKatalogState()"
               class="text-slate-400 hover:text-slate-700 transition whitespace-nowrap">
                Dashboard
            </a>
            <span class="text-slate-400 select-none flex-shrink-0 text-base leading-none">&rsaquo;</span>
            <a href="<?= base_url('user_ticket/create_persediaan') ?>" onclick="clearKatalogState()"
               class="text-slate-400 hover:text-slate-700 transition whitespace-nowrap">
                Pilih Layanan Lain
            </a>
            <span class="text-slate-400 select-none flex-shrink-0 text-base leading-none">&rsaquo;</span>
            <a id="katalogBreadcrumb" href="<?= $katalogUrl ?>"
               class="text-slate-400 hover:text-slate-700 transition whitespace-nowrap">
                Katalog
            </a>
            <span class="text-slate-400 select-none flex-shrink-0 text-base leading-none">&rsaquo;</span>
            <span class="text-slate-700 font-semibold truncate"><?= htmlspecialchars($namaBarang) ?></span>
        </div>
    </nav>

    <!-- ================= SKELETON LOADING DETAIL BARANG (ALA MARKETPLACE LAZADA) ================= -->
    <div id="detailSkeleton" class="space-y-16 pointer-events-none select-none">
        <section class="grid gap-8 lg:grid-cols-2 lg:gap-10 items-start">
            <!-- Gambar Skeleton Kiri -->
            <div class="rounded-[28px] bg-slate-100 overflow-hidden aspect-square lg:aspect-[4/4.2] flex items-center justify-center skeleton-shimmer">
                <span class="text-3xl lg:text-4xl font-black tracking-widest text-slate-300/60 uppercase font-sans select-none">SIPASTI</span>
            </div>

            <!-- Info Skeleton Kanan -->
            <div class="space-y-5">
                <div class="w-28 h-7 rounded-full skeleton-shimmer"></div>
                <div class="space-y-2.5">
                    <div class="h-8 md:h-10 w-4/5 rounded-xl skeleton-shimmer"></div>
                    <div class="h-8 md:h-10 w-1/2 rounded-xl skeleton-shimmer"></div>
                    <div class="h-4 w-2/5 rounded-md skeleton-shimmer mt-2"></div>
                </div>
                <div class="pt-2">
                    <div class="h-14 w-full rounded-full skeleton-shimmer"></div>
                </div>
                <div class="space-y-3 pt-2">
                    <div class="h-14 w-full rounded-2xl skeleton-shimmer"></div>
                    <div class="h-28 w-full rounded-2xl skeleton-shimmer"></div>
                </div>
            </div>
        </section>

        <!-- Barang Terkait Skeleton -->
        <section class="space-y-6">
            <div class="text-center space-y-2">
                <div class="w-10 h-0.5 bg-slate-200 mx-auto rounded"></div>
                <div class="w-40 h-6 rounded-md skeleton-shimmer mx-auto"></div>
                <div class="w-56 h-4 rounded-md skeleton-shimmer mx-auto"></div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
                <?php for ($sk = 0; $sk < 4; $sk++): ?>
                <div class="skeleton-card flex flex-col p-2.5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                    <div class="relative aspect-square rounded-xl bg-slate-100 overflow-hidden flex items-center justify-center skeleton-shimmer">
                        <span class="text-xl font-black tracking-widest text-slate-300/60 uppercase font-sans">SIPASTI</span>
                    </div>
                    <div class="pt-3 flex flex-col gap-2 flex-1">
                        <div class="h-3.5 w-full rounded-md skeleton-shimmer"></div>
                        <div class="h-3.5 w-3/5 rounded-md skeleton-shimmer"></div>
                        <div class="h-3 w-1/3 rounded-md skeleton-shimmer mt-0.5"></div>
                        <div class="h-3 w-1/2 rounded-md skeleton-shimmer"></div>
                        <div class="mt-auto pt-2.5 w-full">
                            <div class="h-[38px] w-full rounded-xl skeleton-shimmer"></div>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        </section>
    </div>

    <!-- ================= KONTEN ASLI DETAIL BARANG ================= -->
    <div id="detailContent" style="display:none" class="space-y-16">

    <!-- ================= DETAIL: GAMBAR KIRI, INFO KANAN ================= -->
    <section class="grid gap-8 lg:grid-cols-2 lg:gap-10 items-start">

        <!-- Gambar -->
        <div class="rounded-[28px] bg-slate-100 overflow-hidden aspect-square lg:aspect-[4/4.2] flex items-center justify-center">
            <?php if ($adaGambar): ?>
                <img src="<?= base_url('uploads/persediaan/' . $barang->gambar) ?>"
                     alt="<?= htmlspecialchars($namaBarang) ?>"
                     class="w-full h-full object-contain p-8 md:p-12 mix-blend-multiply">
            <?php else: ?>
                <div class="flex flex-col items-center gap-3 text-slate-400">
                    <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10L4 17V7"/>
                    </svg>
                    <span class="text-sm">Foto belum tersedia</span>
                </div>
            <?php endif; ?>
        </div>

        <!-- Info -->
        <div class="space-y-5">
            <?php if ($kategoriNama !== ''): ?>
                <span class="inline-flex items-center px-4 py-1.5 rounded-full border border-slate-200 text-xs text-slate-700">
                    <?= htmlspecialchars($kategoriNama) ?>
                </span>
            <?php endif; ?>

            <div class="space-y-2">
                <h1 class="text-3xl md:text-4xl font-semibold tracking-tight text-slate-900 leading-tight">
                    <?= htmlspecialchars($namaBarang) ?>
                </h1>
                <div class="flex flex-wrap items-center gap-3 text-sm text-slate-600">
                    <span class="font-mono text-xs px-2.5 py-1 rounded-full bg-slate-100 text-slate-700">
                        <?= htmlspecialchars($barang->kode_barang ?? '-') ?>
                    </span>
                    <?php if ($ratingCount > 0): ?>
                        <a href="<?= $ulasanUrl ?>" class="inline-flex items-center gap-1.5 hover:text-slate-900 transition" title="Lihat semua ulasan pengguna">
                            <span class="text-amber-400" aria-hidden="true">★</span>
                            <span class="font-semibold text-slate-800"><?= number_format($ratingAvg, 1, ',', '.') ?></span>
                            <span class="text-slate-500">(<?= $ratingCount ?> penilaian)</span>
                        </a>
                    <?php else: ?>
                        <span class="text-slate-400">Belum ada penilaian</span>
                    <?php endif; ?>
                    <?php if ($totalDisetujui > 0): ?>
                        <span class="text-slate-300" aria-hidden="true">·</span>
                        <span class="inline-flex items-center gap-1 text-slate-600 font-medium" title="Total unit yang pernah diminta">
                            <span>Diminta <?= number_format($totalDisetujui, 0, ',', '.') ?>×</span>
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tombol aksi -->
            <div id="detailCartControl">
                <button type="button" id="detailAddButton" onclick="cartAddFirst(<?= (int) ($barang->id ?? 0) ?>)"
                        class="flex items-center justify-center gap-2 w-full h-14 rounded-full border-2 border-[var(--brand)] bg-[var(--brand)] text-white text-sm font-bold hover:bg-white hover:text-[var(--brand)] active:scale-[.99] transition shadow-md hover:shadow-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--brand)] cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H5l1-8h12"/>
                    </svg>
                    <span>+ Keranjang</span>
                </button>
                <div id="detailStepper" class="detail-stepper" style="display:none">
                    <button type="button" onclick="detailStep(-1)" aria-label="Kurangi jumlah">−</button>
                    <input id="detailQty" type="number" value="1" min="1" onchange="detailInput(this.value)" aria-label="Jumlah barang">
                    <button type="button" onclick="detailStep(1)" aria-label="Tambah jumlah">+</button>
                </div>
            </div>

            <!-- Deskripsi -->
            <details open class="group rounded-2xl border border-slate-200 bg-white">
                <summary class="flex items-center justify-between cursor-pointer list-none px-5 py-4 text-base font-medium text-slate-900">
                    Deskripsi
                    <svg class="w-4 h-4 text-slate-500 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </summary>
                <div class="px-5 pb-5 -mt-1 text-sm text-slate-600 leading-relaxed">
                    <?php if (!empty($barang->kategori_deskripsi)): ?>
                        <?= htmlspecialchars($barang->kategori_deskripsi) ?>
                    <?php else: ?>
                        <span class="text-slate-400">Belum ada deskripsi untuk barang ini.</span>
                    <?php endif; ?>
                </div>
            </details>

            <!-- Informasi barang -->
            <details open class="group rounded-2xl border border-slate-200 bg-white">
                <summary class="flex items-center justify-between cursor-pointer list-none px-5 py-4 text-base font-medium text-slate-900">
                    Informasi barang
                    <svg class="w-4 h-4 text-slate-500 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </summary>
                <dl class="grid sm:grid-cols-2 gap-x-6 gap-y-5 px-5 pb-5">
                    <?php foreach ($infoItems as $it): ?>
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="<?= $it['icon'] ?>"/>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <dt class="text-[11px] text-slate-400"><?= $it['label'] ?></dt>
                                <dd class="text-sm font-medium text-slate-800 truncate"><?= htmlspecialchars((string) $it['value']) ?></dd>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </details>
        </div>
    </section>

    <!-- ================= RATING & ULASAN ================= -->
    <section id="ulasan" class="scroll-mt-24 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <h2 class="text-2xl md:text-3xl font-semibold tracking-tight text-slate-900">Rating &amp; Ulasan</h2>
                <p class="text-xs text-slate-500 mt-1">Ulasan dari pengguna yang telah menerima barang</p>
            </div>
            <a href="<?= $ulasanUrl ?>"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl border border-slate-300 bg-white hover:bg-slate-50 hover:border-slate-400 text-xs sm:text-sm font-bold text-slate-800 shadow-sm transition">
                <span>Lihat semua ulasan pengguna</span>
                <span class="text-slate-400 font-bold">&rarr;</span>
            </a>
        </div>

        <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)] items-center">

            <!-- Skor + distribusi -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-6 sm:gap-8">
                <div class="flex-shrink-0">
                    <div class="flex items-end gap-2">
                        <span class="text-7xl md:text-8xl font-medium tracking-tighter text-slate-900 leading-none">
                            <?= number_format($ratingAvg, 1, ',', '.') ?>
                        </span>
                        <span class="text-xl text-slate-400 pb-2">/ 5</span>
                    </div>
                    <p class="mt-2 text-sm text-slate-500">
                        <?= $ratingCount ?> penilaian<?php if (!empty($ulasan_count)): ?> · <?= (int) $ulasan_count ?> ulasan<?php endif; ?>
                    </p>
                    <div class="mt-4">
                        <a href="<?= $ulasanUrl ?>"
                           class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-900 hover:text-blue-950 underline transition">
                            Buka halaman ulasan lengkap &rarr;
                        </a>
                    </div>
                </div>

                <div class="flex-1 space-y-2.5">
                    <?php
                    $tot = max(1, $ratingCount);
                    for ($s = 5; $s >= 1; $s--):
                        $c   = (int) ($star_counts[$s] ?? 0);
                        $pct = round(($c / $tot) * 100);
                    ?>
                        <div class="flex items-center gap-3 text-sm">
                            <span class="w-9 flex items-center gap-1 font-medium text-slate-700">
                                <span class="text-amber-400" aria-hidden="true">★</span><?= $s ?>
                            </span>
                            <div class="flex-1 h-2 rounded-full bg-slate-100 overflow-hidden"
                                 role="img" aria-label="<?= $c ?> penilaian bintang <?= $s ?>">
                                <div class="h-full rounded-full <?= $c > 0 ? 'bg-[var(--brand)]' : 'bg-slate-300' ?>"
                                     style="width: <?= $pct ?>%; min-width: 8px"></div>
                            </div>
                            <span class="w-6 text-right text-slate-500 tabular-nums"><?= $c ?></span>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Ulasan (carousel geser) -->
            <div class="relative">
                <?php if (empty($ulasanList)): ?>
                    <div class="rounded-2xl border border-slate-200 bg-white px-6 py-10 text-center space-y-2">
                        <p class="text-base font-semibold text-slate-800">Belum ada ulasan untuk barang ini</p>
                        <p class="text-sm text-slate-500 max-w-md mx-auto leading-relaxed">
                            Pengguna yang telah menerima barang ini dapat memberi penilaian di detail barang dalam 24 jam setelah tiket selesai.
                        </p>
                    </div>
                <?php else: ?>
                    <div id="ulasan-track"
                         class="flex gap-4 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                        <?php foreach ($ulasanList as $u): ?>
                            <?php
                            $rStar        = (int) ($u['rating'] ?? 0);
                            $namaPengulas = !empty($u['pelapor']) ? $u['pelapor'] : (!empty($u['user_name']) ? $u['user_name'] : 'Pengguna');
                            $initial      = strtoupper(substr($namaPengulas, 0, 1));
                            $komentar     = trim((string) ($u['komentar_item'] ?? ''));
                            ?>
                            <article class="snap-start flex-shrink-0 w-full rounded-2xl border border-slate-200 bg-white p-5 md:p-6 space-y-3 min-h-[11rem]">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="w-10 h-10 rounded-full bg-[var(--brand)] text-white text-sm font-bold flex items-center justify-center flex-shrink-0">
                                            <?= $initial ?>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-slate-900 truncate"><?= htmlspecialchars($namaPengulas) ?></p>
                                            <?= $renderStars($rStar, 'text-sm') ?>
                                        </div>
                                    </div>
                                    <span class="text-xs text-slate-400 whitespace-nowrap">
                                        <?= !empty($u['created_at']) ? date('d M Y', strtotime($u['created_at'])) : '-' ?>
                                    </span>
                                </div>

                                <?php if ($komentar !== ''): ?>
                                    <p class="text-sm text-slate-600 leading-relaxed"><?= nl2br(htmlspecialchars($komentar)) ?></p>
                                <?php else: ?>
                                    <p class="text-sm text-slate-400">Hanya memberi penilaian, tanpa catatan ulasan.</p>
                                <?php endif; ?>

                                <?php if (!empty($u['kode_tiket'])): ?>
                                    <p class="font-mono text-[11px] text-slate-400"><?= htmlspecialchars($u['kode_tiket']) ?></p>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <?php if (count($ulasanList) > 1): ?>
                        <div class="flex items-center justify-between mt-3">
                            <span class="text-xs text-slate-400"><?= count($ulasanList) ?> ulasan</span>
                            <div class="flex items-center gap-2">
                                <a href="<?= $ulasanUrl ?>" class="text-xs font-bold text-blue-900 hover:underline">
                                    Lihat semua &rarr;
                                </a>
                                <button type="button" id="ulasan-next" aria-label="Ulasan berikutnya"
                                        class="w-9 h-9 rounded-full border border-slate-200 bg-white text-slate-700 flex items-center justify-center hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--brand)] transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ================= BARANG TERKAIT (satu kategori) ================= -->
    <?php if (!empty($barang_terkait)): ?>
    <section class="space-y-8" aria-labelledby="judul-terkait">
        <div class="text-center space-y-3">
            <span class="block w-10 h-px bg-slate-300 mx-auto" aria-hidden="true"></span>
            <h2 id="judul-terkait" class="text-2xl md:text-3xl font-semibold tracking-tight text-slate-900">Barang terkait</h2>
            <?php if ($kategoriNama !== ''): ?>
                <p class="text-sm text-slate-500">Barang lain di kategori <?= htmlspecialchars($kategoriNama) ?></p>
            <?php endif; ?>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
            <?php foreach ($barang_terkait as $b): ?>
                <?php
                $bId        = (int) ($b->id ?? 0);
                $bNama      = $b->nama_barang ?? '-';
                $bGambar    = !empty($b->gambar) && file_exists(FCPATH . 'uploads/persediaan/' . $b->gambar);
                $bRating    = (float) ($b->rating_avg ?? 0);
                $bCount     = (int) ($b->rating_count ?? 0);
                $bDisetujui = (int) ($b->total_disetujui ?? ($b->total_diminta ?? 0));
                $bInisial   = strtoupper(mb_substr(trim($bNama), 0, 2));
                $bAvg       = $bCount > 0 ? rtrim(rtrim(number_format($bRating, 1, ',', '.'), '0'), ',') : '0';
                ?>
                <div class="barang-card group flex flex-col cursor-pointer"
                     onclick="openDetailBarang(<?= $bId ?>, event)">

                    <div class="barang-thumb tone-<?= $bId % 6 ?> relative aspect-square rounded-2xl overflow-hidden flex items-center justify-center">
                        <?php if ($bGambar): ?>
                            <img src="<?= base_url('uploads/persediaan/' . $b->gambar) ?>"
                                 alt="<?= htmlspecialchars($bNama) ?>" loading="lazy"
                                 class="w-full h-full object-contain p-6 mix-blend-multiply transition-transform duration-300 group-hover:scale-105">
                        <?php else: ?>
                            <span class="text-4xl font-extrabold tracking-wide text-slate-400/50 select-none" aria-hidden="true">
                                <?= htmlspecialchars($bInisial) ?>
                            </span>
                        <?php endif; ?>
                        <div class="absolute bottom-2.5 right-2.5" onclick="event.stopPropagation()">
                            <div id="stepper-<?= $bId ?>" class="qty-stepper" style="display:none" onclick="event.stopPropagation()">
                                <button type="button" onclick="event.stopPropagation();cardStep(<?= $bId ?>, -1)"
                                    class="qty-stepper-button" aria-label="Kurangi jumlah">−</button>
                                <input id="qty-<?= $bId ?>" type="number" value="1" min="1" onclick="event.stopPropagation()" onchange="cardInput(<?= $bId ?>, this.value)"
                                    class="qty-stepper-input" aria-label="Jumlah barang">
                                <button type="button" onclick="event.stopPropagation();cardStep(<?= $bId ?>, 1)"
                                    class="qty-stepper-button" aria-label="Tambah jumlah">+</button>
                            </div>
                            <button id="add-<?= $bId ?>" type="button" onclick="event.stopPropagation();cartAddFirst(<?= $bId ?>)"
                                class="add-circle" aria-label="Tambah ke keranjang" title="Tambah ke keranjang">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="pt-3 px-0.5">
                        <h3 class="text-[15px] font-semibold leading-snug text-slate-900 line-clamp-2 min-h-[2.5rem]">
                            <?= htmlspecialchars($bNama) ?>
                        </h3>

                        <a href="<?= base_url('user_ticket/ulasan_barang/' . $bId) ?>" onclick="event.stopPropagation()"
                           title="Lihat ulasan barang"
                           class="mt-1 flex w-full items-center text-[12px] text-slate-500 hover:text-[#0B2E6B] transition-colors">
                            <span class="inline-flex items-center gap-1">
                                <span class="text-amber-400" aria-hidden="true">★</span>
                                <span class="font-semibold text-slate-700"><?= $bAvg ?></span>
                            </span>
                            <span class="ml-auto">Diminta <?= $bDisetujui ?>×</span>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    </div><!-- end #detailContent -->

</div>

<?php if (!empty($pending_rating_barang)): ?>
<?php
$pendingBarangId = (int) $pending_rating_barang['barang_id'];
$pendingTicketId = (int) $pending_rating_barang['ticket_id'];
?>
<div id="ratingPersediaanModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-950/50 px-4 py-6">
    <div class="w-full max-w-md rounded-2xl border border-orange-200 bg-white p-6 shadow-2xl">
        <div class="mb-5">
            <p class="text-xs font-bold uppercase tracking-wider text-orange-600">Permintaan selesai</p>
            <h2 class="mt-1 text-xl font-bold text-slate-900">Bagaimana barang ini?</h2>
            <p class="mt-1 text-sm text-slate-500">
                <?= htmlspecialchars($namaBarang) ?>
                <?php if (!empty($pending_rating_barang['kode_tiket'])): ?>
                    · Tiket <?= htmlspecialchars($pending_rating_barang['kode_tiket']) ?>
                <?php endif; ?>
            </p>
        </div>
        <form id="ratingPersediaanForm" method="post" action="<?= base_url('user_ticket/rating_barang/' . $pendingTicketId) ?>">
            <input type="hidden" name="return_barang_id" value="<?= $pendingBarangId ?>">
            <input type="hidden" name="rating[<?= $pendingBarangId ?>]" id="ratingPersediaanValue">
            <div class="mb-4">
                <p class="mb-2 text-sm font-semibold text-slate-700">Rating barang</p>
                <div class="flex gap-2 text-3xl" role="group" aria-label="Pilih rating barang">
                    <?php for ($star = 1; $star <= 5; $star++): ?>
                    <button type="button" class="rating-persediaan-star text-slate-300 transition hover:text-amber-400"
                            data-rating="<?= $star ?>" aria-label="<?= $star ?> dari 5 bintang" aria-pressed="false">★</button>
                    <?php endfor; ?>
                </div>
            </div>
            <label for="ulasanPersediaan" class="mb-2 block text-sm font-semibold text-slate-700">Ulasan barang (opsional)</label>
            <textarea id="ulasanPersediaan" name="ulasan_barang[<?= $pendingBarangId ?>]" rows="3"
                      class="mb-5 w-full resize-none rounded-xl border border-slate-300 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400/30"
                      placeholder="Bagikan pengalaman Anda tentang barang ini"></textarea>
            <p class="mb-5 text-xs text-slate-500">Beri rating dalam 24 jam setelah tiket selesai. Setelah itu, sistem memberi rating otomatis.</p>
            <div class="flex justify-end gap-3">
                <button type="button" id="closeRatingPersediaan"
                        class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Nanti
                </button>
                <button type="submit"
                        class="rounded-xl bg-gradient-to-r from-orange-400 to-orange-500 px-5 py-2 text-sm font-semibold text-white shadow hover:brightness-110">
                    Kirim Rating
                </button>
            </div>
        </form>
    </div>
</div>
<script>
(function () {
    var modal = document.getElementById('ratingPersediaanModal');
    var form = document.getElementById('ratingPersediaanForm');
    var value = document.getElementById('ratingPersediaanValue');
    var stars = modal.querySelectorAll('.rating-persediaan-star');
    var close = document.getElementById('closeRatingPersediaan');

    function setRating(rating) {
        value.value = rating;
        stars.forEach(function (star) {
            var selected = Number(star.getAttribute('data-rating')) <= rating;
            star.classList.toggle('text-amber-400', selected);
            star.classList.toggle('text-slate-300', !selected);
            star.setAttribute('aria-pressed', Number(star.getAttribute('data-rating')) === rating ? 'true' : 'false');
        });
    }

    stars.forEach(function (star) {
        star.addEventListener('click', function () {
            setRating(Number(star.getAttribute('data-rating')));
        });
    });
    close.addEventListener('click', function () {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });
    form.addEventListener('submit', function (event) {
        if (!value.value) {
            event.preventDefault();
            alert('Pilih rating terlebih dahulu.');
        }
    });

    modal.classList.remove('hidden');
    modal.classList.add('flex');
})();
</script>
<?php endif; ?>

<!-- ================= FLOATING CART ================= -->
<div class="fixed bottom-6 right-6 z-40">
    <button id="cartBtn" type="button" onclick="toggleCart(true)" title="Buka Keranjang Permintaan" aria-label="Buka Keranjang Permintaan"
            class="relative flex h-14 w-14 items-center justify-center rounded-full border-2 border-white bg-gradient-to-tr from-[#0B2E6B] to-[#1d4ed8] text-white shadow-[0_10px_25px_rgba(11,46,107,0.4)] transition hover:scale-105 active:scale-95">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-2.3 4.6a1 1 0 00.9 1.4H19M9 22a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
        </svg>
        <span id="cartBadge" class="absolute -right-1 -top-1 hidden min-w-[1.4rem] h-5 items-center justify-center rounded-full border-2 border-white bg-amber-400 px-1.5 text-[10px] font-black text-blue-950">0</span>
    </button>
</div>
<div id="cartOverlay" class="fixed inset-0 z-40 hidden bg-slate-900/50 backdrop-blur-sm" onclick="toggleCart(false)"></div>
<aside id="cartDrawer" class="fixed right-0 top-0 z-50 hidden h-full w-full max-w-md flex-col bg-white shadow-2xl">
    <div class="flex items-center justify-between border-b border-gray-100 bg-gradient-to-r from-blue-950 to-blue-800 px-6 py-4">
        <div><h2 class="text-lg font-extrabold text-white">Keranjang Kebutuhan</h2><p class="text-xs text-blue-100">Tanpa bayar — hanya menandai barang diminta</p></div>
        <button type="button" onclick="toggleCart(false)" class="h-9 w-9 rounded-full bg-white/20 font-bold text-white">✕</button>
    </div>
    <div class="flex items-center justify-between border-b border-gray-100 px-6 py-3">
        <span id="cartTotalLabel" class="text-sm font-bold text-gray-700">0 jenis • 0 item</span>
        <button type="button" onclick="cartClear()" class="text-xs font-bold text-red-600">Kosongkan</button>
    </div>
    <div id="cartItems" class="flex-1 space-y-3 overflow-y-auto px-6 py-4"></div>
    <form method="post" action="<?= base_url('user_ticket/checkout_persediaan') ?>" onsubmit="return validCheckout()" class="space-y-3 border-t border-gray-100 bg-slate-50 px-6 py-4">
        <div>
            <label class="text-xs font-bold text-gray-700">Keperluan <span class="text-red-500">*</span></label>
            <input name="keperluan" id="fKeperluan" type="text" placeholder="cth: Kebutuhan ATK bagian umum" class="mt-1 h-12 w-full rounded-xl border-2 border-gray-200 px-4 text-sm font-medium text-gray-800">
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="text-xs font-bold text-gray-700">Unit kerja</label>
                <select name="unit_kerja"
                    class="mt-1 h-12 w-full rounded-xl border-2 border-gray-200 bg-white px-4 text-sm text-gray-800 font-medium transition-all">
                    <option value="">-- Pilih unit kerja --</option>
                    <?php foreach (($unit_kerja_list ?? []) as $uk): ?>
                        <option value="<?= htmlspecialchars($uk) ?>" <?= (string) ($unit_kerja_default ?? '') === (string) $uk ? 'selected' : '' ?>><?= htmlspecialchars($uk) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="text-xs font-bold text-gray-700">Tanggal permintaan</label>
                <input name="tanggal_permintaan" id="fTanggalButuh" type="date" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" readonly class="mt-1 h-12 w-full rounded-xl border-2 border-gray-200 px-4 text-sm text-gray-800">
            </div>
        </div>
        <div class="pt-2 pb-1 flex items-baseline justify-between border-t border-slate-200/80">
            <span class="text-sm font-bold text-slate-700">Total</span>
            <span id="cartDrawerTotal" class="text-base font-black text-slate-900">0 Item</span>
        </div>
        <button type="submit" class="w-full h-14 rounded-2xl bg-[#0B2E6B] hover:bg-blue-950 text-white font-extrabold text-sm tracking-wider uppercase transition-all shadow-lg shadow-blue-900/25 active:scale-[.99] flex items-center justify-center gap-2 cursor-pointer">
            CHECKOUT NOW
        </button>
    </form>
</aside>

<style>
#cartDrawer.open { display: flex; }
#cartOverlay.open { display: block; }
.detail-stepper {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    width: 100%;
    height: 56px;
}
.detail-stepper button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    flex: 0 0 44px;
    border-radius: 9999px;
    border: 0;
    background: #f1f5f9;
    color: #1e293b;
    font-size: 22px;
    font-weight: 700;
    cursor: pointer;
    transition: background-color .15s ease, transform .12s ease;
}
.detail-stepper button:hover {
    background: #e2e8f0;
    color: #0f172a;
}
.detail-stepper button:active {
    transform: scale(.88);
}
.detail-stepper input {
    width: 48px;
    min-width: 0;
    height: 44px;
    border: 0;
    background: transparent;
    color: #0f172a;
    font-size: 20px;
    font-weight: 800;
    text-align: center;
    padding: 0;
}
.detail-stepper input:focus {
    outline: none;
}
.detail-stepper input::-webkit-outer-spin-button,
.detail-stepper input::-webkit-inner-spin-button {
    appearance: none;
    margin: 0;
}
.detail-stepper input[type=number] {
    appearance: textfield;
}

.barang-thumb {
    transition: box-shadow .25s ease;
}
.barang-card:hover .barang-thumb {
    box-shadow: 0 8px 24px rgba(15, 23, 42, .08);
}
.tone-0 { background: #eef4ff; }
.tone-1 { background: #edf6f1; }
.tone-2 { background: #fdf1ee; }
.tone-3 { background: #f1effc; }
.tone-4 { background: #fdf6e7; }
.tone-5 { background: #eaf6f8; }
.add-circle {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9999px;
    background: #fff;
    color: #0B2E6B;
    border: none;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(15, 23, 42, .15);
    transition: background-color .15s ease, color .15s ease, transform .12s ease;
}
.add-circle:hover {
    background: #0B2E6B;
    color: #fff;
}
.add-circle:active {
    transform: scale(.9);
}

.qty-stepper {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    width: 100%;
    height: 38px;
}
.qty-stepper-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 9999px;
    background: #f1f5f9;
    color: #1e293b;
    border: none;
    font-size: 18px;
    font-weight: 700;
    line-height: 1;
    cursor: pointer;
    transition: background-color .15s ease, transform .12s ease;
}
.qty-stepper-button:hover {
    background: #e2e8f0;
    color: #0f172a;
}
.qty-stepper-button:active {
    transform: scale(.88);
}
.qty-stepper-button:focus-visible {
    outline: 2px solid #0B2E6B;
    outline-offset: 2px;
}
.qty-stepper-input {
    width: 38px;
    height: 32px;
    min-width: 0;
    border: none;
    background: transparent;
    color: #0f172a;
    font-size: 16px;
    font-weight: 800;
    line-height: 1;
    text-align: center;
    padding: 0;
}
.qty-stepper-input:focus {
    outline: none;
}
.qty-stepper-input::-webkit-outer-spin-button,
.qty-stepper-input::-webkit-inner-spin-button {
    margin: 0;
    appearance: none;
}
.qty-stepper-input[type=number] {
    appearance: textfield;
}
.barang-thumb .qty-stepper {
    width: auto;
    height: 36px;
    gap: 2px;
    padding: 0 4px;
    background: #fff;
    border-radius: 9999px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, .15);
}
.barang-thumb .qty-stepper-button {
    width: 28px;
    height: 28px;
    font-size: 16px;
    background: transparent;
}
.barang-thumb .qty-stepper-button:hover {
    background: #f1f5f9;
}
.barang-thumb .qty-stepper-input {
    width: 30px;
    font-size: 14px;
}

@keyframes cartShake {
    0%   { transform: scale(1) rotate(0deg); }
    15%  { transform: scale(1.15) rotate(-14deg); }
    30%  { transform: scale(1.15) rotate(14deg); }
    45%  { transform: scale(1.1) rotate(-10deg); }
    60%  { transform: scale(1.1) rotate(10deg); }
    75%  { transform: scale(1.05) rotate(-4deg); }
    90%  { transform: scale(1.02) rotate(4deg); }
    100% { transform: scale(1) rotate(0deg); }
}
.cart-shake {
    animation: cartShake 0.6s cubic-bezier(0.36, 0.07, 0.19, 0.97) both !important;
}

/* Skeleton Loading Shimmer (Gaya Marketplace Lazada) */
@keyframes skeletonShimmer {
    0%   { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}
.skeleton-shimmer {
    background: linear-gradient(90deg, #f1f5f9 0%, #e2e8f0 35%, #ffffff 50%, #e2e8f0 65%, #f1f5f9 100%);
    background-size: 200% 100%;
    animation: skeletonShimmer 1.5s ease-in-out infinite;
}
</style>

<script>
(function () {
    var track = document.getElementById('ulasan-track');
    var next  = document.getElementById('ulasan-next');
    if (!track || !next) return;
    next.addEventListener('click', function () {
        var atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
        track.scrollTo({ left: atEnd ? 0 : track.scrollLeft + track.clientWidth + 16, behavior: 'smooth' });
    });
})();

var cartData = { count: 0, total_qty: 0, items: [] };
var detailBarangId = <?= (int) ($barang->id ?? 0) ?>;

function postJSON(url, body) {
    var formData = new FormData();
    Object.keys(body).forEach(function (key) { formData.append(key, body[key]); });
    return fetch(url, { method: 'POST', body: formData }).then(function (response) { return response.json(); });
}

function escapeHtml(value) {
    return String(value || '').replace(/[&<>"']/g, function (char) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char];
    });
}

function refreshCart() {
    fetch("<?= base_url('user_ticket/cart_count') ?>")
        .then(function (response) { return response.json(); })
        .then(function (data) {
            cartData = data;
            var badge = document.getElementById('cartBadge');
            var total = data.total_qty || 0;
            badge.textContent = total;
            badge.classList.toggle('hidden', total < 1);
            badge.classList.toggle('flex', total > 0);
            document.getElementById('cartTotalLabel').textContent = (data.count || 0) + ' jenis • ' + total + ' item';
            var drawerTotal = document.getElementById('cartDrawerTotal');
            if (drawerTotal) {
                drawerTotal.textContent = total + ' Item';
            }
            renderCartItems(data.items || []);
            syncDetailStepper(data.items || []);
            syncCards(data.items || []);
        });
}

function triggerCartShake() {
    var btn = document.getElementById('cartBtn');
    if (!btn) return;
    btn.classList.remove('cart-shake');
    void btn.offsetWidth;
    btn.classList.add('cart-shake');
    setTimeout(function () {
        if (btn) btn.classList.remove('cart-shake');
    }, 650);
}

function openDetailBarang(id, e) {
    if (e) {
        if (e.target.closest('#stepper-' + id) || e.target.closest('#add-' + id) || e.target.closest('button') || e.target.closest('input') || e.target.closest('a')) {
            return;
        }
    }
    var p = (new URLSearchParams(window.location.search)).get('page') || sessionStorage.getItem('katalog_page') || 1;
    var kat = (new URLSearchParams(window.location.search)).get('kat') || sessionStorage.getItem('katalog_kat') || 'all';
    var target = '<?= base_url("user_ticket/detail_barang/") ?>' + id;
    var qp = [];
    if (parseInt(p, 10) > 1) qp.push('page=' + p);
    if (kat && kat !== 'all') qp.push('kat=' + encodeURIComponent(kat));
    if (qp.length) target += '?' + qp.join('&');
    window.location.href = target;
}

(function syncBreadcrumb() {
    try {
        var katLink = document.getElementById('katalogBreadcrumb');
        if (!katLink) return;
        var sPage = sessionStorage.getItem('katalog_page');
        var sKat  = sessionStorage.getItem('katalog_kat');
        var u = new URL(katLink.href, window.location.origin);
        if (!u.searchParams.get('page') && sPage && parseInt(sPage, 10) > 1) {
            u.searchParams.set('page', sPage);
        }
        if (!u.searchParams.get('kat') && sKat && sKat !== 'all') {
            u.searchParams.set('kat', sKat);
        }
        katLink.href = u.toString();
    } catch (e) {}
})();

function cardStep(id, d) {
    var inp = document.getElementById('qty-' + id);
    var current = parseInt(inp ? inp.value : '1', 10) || 1;
    var next = current + d;

    triggerCartShake();

    if (next <= 0) {
        if (inp) inp.value = 1;
        var stepper = document.getElementById('stepper-' + id);
        var addBtn = document.getElementById('add-' + id);
        if (stepper) stepper.style.display = 'none';
        if (addBtn) addBtn.style.display = 'flex';
        cartRemove(id);
        return;
    }

    if (inp) inp.value = next;
    cartSetQty(id, next);
}

function cardInput(id, v) {
    var n = parseInt(v, 10);
    var inp = document.getElementById('qty-' + id);
    triggerCartShake();
    if (isNaN(n) || n <= 0) {
        if (inp) inp.value = 1;
        var stepper = document.getElementById('stepper-' + id);
        var addBtn = document.getElementById('add-' + id);
        if (stepper) stepper.style.display = 'none';
        if (addBtn) addBtn.style.display = 'flex';
        cartRemove(id);
    } else {
        if (inp) inp.value = n;
        cartSetQty(id, n);
    }
}

function syncCards(items) {
    var map = {};
    (items || []).forEach(function (it) { map[String(it.barang_id)] = it.qty; });
    document.querySelectorAll('[id^="stepper-"]').forEach(function (el) {
        var id = el.id.replace('stepper-', '');
        var qty = map[id] || 0;
        var has = qty >= 1;
        el.style.display = has ? 'flex' : 'none';
        var addBtn = document.getElementById('add-' + id);
        if (addBtn) {
            addBtn.style.display = has ? 'none' : 'flex';
        }
        var inp = document.getElementById('qty-' + id);
        if (inp) inp.value = has ? qty : 1;
    });
}

function renderCartItems(items) {
    var container = document.getElementById('cartItems');
    if (!container) return;
    if (!items.length) {
        container.innerHTML = '<div class="py-10 text-center"><div class="mb-3 text-5xl">🛒</div><p class="font-bold text-gray-700">Keranjang masih kosong</p><p class="text-sm text-gray-500">Pilih barang lalu tekan + Keranjang.</p></div>';
        return;
    }
    container.innerHTML = items.map(function (item) {
        var bid = Number(item.barang_id);
        var q = Number(item.qty) || 1;
        var initial = (item.nama || 'B').trim().substring(0, 2).toUpperCase();
        var imgHtml = item.gambar_url
            ? '<img src="' + escapeHtml(item.gambar_url) + '" alt="' + escapeHtml(item.nama || '') + '" class="w-full h-full object-contain p-1 mix-blend-multiply">'
            : '<span class="text-xs font-black tracking-wider text-slate-300 select-none">' + escapeHtml(initial) + '</span>';

        return '<div class="flex items-center gap-3.5 p-3 rounded-2xl bg-white border border-slate-200/80 shadow-sm hover:border-slate-300 transition">'
            + '<div class="w-16 h-16 rounded-xl bg-slate-100 overflow-hidden flex items-center justify-center flex-shrink-0">'
            + imgHtml
            + '</div>'
            + '<div class="flex-1 min-w-0 flex flex-col justify-between h-16 py-0.5">'
            + '<div>'
            + '<p class="font-bold text-sm text-slate-900 leading-tight truncate" title="' + escapeHtml(item.nama || '') + '">' + escapeHtml(item.nama || '') + '</p>'
            + '<p class="text-[11px] font-medium text-slate-500 mt-0.5 truncate">' + escapeHtml(item.kode || '-') + (item.satuan ? ' &bull; per ' + escapeHtml(item.satuan) : '') + '</p>'
            + '</div>'
            + '<div class="flex items-center justify-between gap-2 mt-auto">'
            + '<div class="flex items-center gap-2">'
            + '<button type="button" onclick="cartSetQty(' + bid + ',' + (q - 1) + ')" class="w-6 h-6 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold flex items-center justify-center text-xs transition cursor-pointer" aria-label="Kurangi">&minus;</button>'
            + '<span class="min-w-[1.25rem] text-center text-xs font-black text-slate-900">' + q + '</span>'
            + '<button type="button" onclick="cartSetQty(' + bid + ',' + (q + 1) + ')" class="w-6 h-6 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold flex items-center justify-center text-xs transition cursor-pointer" aria-label="Tambah">+</button>'
            + '</div>'
            + '<button type="button" onclick="cartRemove(' + bid + ')" class="text-[11px] font-bold text-red-500 hover:text-red-700 uppercase tracking-wider transition cursor-pointer">'
            + 'REMOVE'
            + '</button>'
            + '</div>'
            + '</div>'
            + '</div>';
    }).join('');
}

function syncDetailStepper(items) {
    var quantity = 0;
    (items || []).forEach(function (item) {
        if (String(item.barang_id) === String(detailBarangId)) quantity = parseInt(item.qty, 10) || 0;
    });
    document.getElementById('detailAddButton').style.display = quantity > 0 ? 'none' : 'flex';
    document.getElementById('detailStepper').style.display = quantity > 0 ? 'flex' : 'none';
    document.getElementById('detailQty').value = quantity > 0 ? quantity : 1;
}

function cartAddFirst(id) {
    triggerCartShake();
    var inp = document.getElementById('qty-' + id);
    if (inp) inp.value = 1;
    var stepper = document.getElementById('stepper-' + id);
    var addBtn = document.getElementById('add-' + id);
    if (stepper) stepper.style.display = 'flex';
    if (addBtn) addBtn.style.display = 'none';

    postJSON("<?= base_url('user_ticket/cart_add') ?>", { barang_id: id, jumlah: 1 })
        .then(function (response) {
            if (!response.success) throw new Error(response.message || 'Barang tidak dapat ditambahkan.');
            refreshCart();
            Swal.fire({ icon: 'success', title: 'Masuk keranjang', text: response.message, timer: 1400, showConfirmButton: false });
        })
        .catch(function (error) {
            refreshCart();
            Swal.fire({ icon: 'warning', title: 'Tidak bisa ditambah', text: error.message || 'Terjadi kesalahan.' });
        });
}

function detailStep(delta) {
    triggerCartShake();
    var current = parseInt(document.getElementById('detailQty').value, 10) || 1;
    detailSetQty(current + delta);
}

function detailInput(value) {
    triggerCartShake();
    var quantity = parseInt(value, 10);
    detailSetQty(isNaN(quantity) ? 0 : quantity);
}

function detailSetQty(quantity) {
    if (quantity <= 0) {
        cartRemove(detailBarangId);
        return;
    }
    postJSON("<?= base_url('user_ticket/cart_update') ?>", { barang_id: detailBarangId, jumlah: quantity })
        .then(function (response) {
            if (!response.success) throw new Error(response.message || 'Jumlah tidak dapat diubah.');
            refreshCart();
        })
        .catch(function (error) {
            refreshCart();
            Swal.fire({ icon: 'warning', title: 'Tidak bisa diubah', text: error.message || 'Terjadi kesalahan.' });
        });
}

function cartSetQty(id, quantity) {
    triggerCartShake();
    if (quantity <= 0) return cartRemove(id);
    postJSON("<?= base_url('user_ticket/cart_update') ?>", { barang_id: id, jumlah: quantity }).then(function () { refreshCart(); });
}

function cartRemove(id) {
    postJSON("<?= base_url('user_ticket/cart_remove') ?>", { barang_id: id }).then(function () { refreshCart(); });
}

function cartClear() {
    if (!cartData.count) return;
    Swal.fire({ title: 'Kosongkan keranjang?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444', confirmButtonText: 'Ya', cancelButtonText: 'Batal' })
        .then(function (result) {
            if (result.isConfirmed) postJSON("<?= base_url('user_ticket/cart_clear') ?>", {}).then(function () { refreshCart(); });
        });
}

function toggleCart(open) {
    document.getElementById('cartDrawer').classList.toggle('open', !!open);
    document.getElementById('cartOverlay').classList.toggle('open', !!open);
    document.body.style.overflow = open ? 'hidden' : '';
    if (open) refreshCart();
}

function validCheckout() {
    if (!cartData.count) {
        Swal.fire({ icon: 'warning', title: 'Keranjang kosong', text: 'Pilih dulu barang yang diminta.' });
        return false;
    }
    if (!document.getElementById('fKeperluan').value.trim()) {
        Swal.fire({ icon: 'warning', title: 'Keperluan wajib diisi', text: 'Tulis keperluan permintaan barang.' });
        return false;
    }
    var dateElement = document.getElementById('fTanggalButuh');
    if (dateElement && dateElement.value) {
        var now = new Date();
        var today = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
        if (dateElement.value < today) {
            Swal.fire({ icon: 'warning', title: 'Tanggal tidak valid', text: 'Tanggal permintaan tidak boleh mundur.' });
            return false;
        }
    }
    return true;
}

refreshCart();

(function initDetailSkeleton() {
    var sk = document.getElementById('detailSkeleton');
    var ct = document.getElementById('detailContent');
    setTimeout(function () {
        if (sk) sk.style.display = 'none';
        if (ct) ct.style.display = '';
    }, 280);

    window.addEventListener('pageshow', function () {
        if (sk) sk.style.display = 'none';
        if (ct) ct.style.display = '';
    });
})();
</script>
