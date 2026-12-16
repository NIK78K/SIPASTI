<div class="mx-auto max-w-6xl px-4 py-8">
    <header class="mb-10 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h1 class="text-3xl font-extrabold header-title tracking-tight">Master Tim Kerja</h1>
            <p class="mt-1 text-sm header-subtitle">Daftar Tim Kerja persediaan untuk tahun <?= (int) $tahun ?></p>
        </div>

        <form method="post" action="<?= base_url('master_tim_kerja/tambah') ?>" class="flex w-full gap-2 sm:max-w-lg">
            <input type="hidden" name="tahun" value="<?= (int) $tahun ?>">
            <label for="namaTimKerja" class="sr-only">Nama Tim Kerja</label>
            <input id="namaTimKerja" name="nama_tim_kerja" required maxlength="150"
                   class="min-w-0 flex-1 rounded-xl border border-slate-700/50 bg-slate-800/80 px-4 py-3 text-sm text-white placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                   placeholder="Nama Tim Kerja">
            <button type="submit"
                    class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg transition-all hover:scale-105 hover:bg-blue-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-400 focus-visible:ring-offset-2 active:scale-95">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/>
                </svg>
                Tambah Tim Kerja
            </button>
        </form>
    </header>

    <?php if (!empty($success)): ?>
        <div role="status" class="mb-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-600"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div role="alert" class="mb-4 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-600"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <section class="mb-6 flex flex-col gap-4 rounded-2xl border theme-card p-5 shadow-sm sm:flex-row sm:items-end sm:justify-between">
        <form method="get" action="<?= base_url('master_tim_kerja') ?>" class="flex items-end gap-3">
            <div>
                <label for="tahunMasterTim" class="mb-1 block text-xs font-bold header-subtitle">Tahun daftar</label>
                <input id="tahunMasterTim" name="tahun" type="number" min="2000" max="9999" required value="<?= (int) $tahun ?>"
                       class="w-36 rounded-xl border border-slate-700/50 bg-slate-800/80 px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <button type="submit" class="rounded-xl border border-slate-500/40 px-5 py-3 text-sm font-semibold header-title transition-colors hover:bg-slate-500/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">Tampilkan</button>
        </form>

        <form method="post" action="<?= base_url('master_tim_kerja/salin_tahun') ?>">
            <input type="hidden" name="tahun" value="<?= (int) $tahun ?>">
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl border border-blue-500/30 bg-blue-500/10 px-4 py-3 text-sm font-semibold text-blue-400 transition-colors hover:bg-blue-500/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-3M8 7V5a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-3M8 7h8a2 2 0 0 1 2 2v7"/>
                </svg>
                Salin daftar tahun <?= (int) $tahun - 1 ?>
            </button>
        </form>
    </section>

    <section class="overflow-hidden rounded-2xl border theme-card shadow-xl">
        <div class="flex flex-col gap-1 border-b border-slate-800/50 bg-slate-900/90 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-sm font-semibold text-white">Daftar Tim Kerja</h2>
            <span class="text-xs header-subtitle"><?= count($tim_kerja) ?> tim · Tahun <?= (int) $tahun ?></span>
        </div>

        <div class="overflow-x-auto focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-blue-500" role="region" aria-label="Daftar Tim Kerja tahun <?= (int) $tahun ?>" tabindex="0">
            <table class="w-full min-w-[720px]">
                <thead class="bg-slate-900/90 text-left text-sm header-subtitle">
                    <tr>
                        <th scope="col" class="w-20 px-6 py-4 font-medium">No.</th>
                        <th scope="col" class="px-6 py-4 font-medium">Nama Tim Kerja</th>
                        <th scope="col" class="w-40 px-6 py-4 font-medium">Status</th>
                        <th scope="col" class="w-48 px-6 py-4 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/50">
                    <?php if (empty($tim_kerja)): ?>
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center header-subtitle">
                                Belum ada Tim Kerja untuk tahun <?= (int) $tahun ?>. Tambahkan nama atau salin daftar tahun sebelumnya.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($tim_kerja as $index => $tim): ?>
                            <tr class="transition-colors hover:bg-slate-800/50">
                                <td class="px-6 py-4 text-sm header-subtitle"><?= $index + 1 ?></td>
                                <td class="px-6 py-3">
                                    <form method="post" action="<?= base_url('master_tim_kerja/update/' . (int) $tim->id) ?>" class="flex min-w-0 gap-2">
                                        <input type="hidden" name="tahun" value="<?= (int) $tahun ?>">
                                        <label for="timKerja<?= (int) $tim->id ?>" class="sr-only">Nama Tim Kerja</label>
                                        <input id="timKerja<?= (int) $tim->id ?>" name="nama_tim_kerja" required maxlength="150" value="<?= htmlspecialchars($tim->nama_tim_kerja) ?>"
                                               class="min-w-0 flex-1 rounded-lg border border-slate-700/50 bg-slate-800/80 px-3 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <button type="submit" class="rounded-lg bg-amber-500/15 px-3 py-2 text-xs font-semibold text-amber-400 transition-colors hover:bg-amber-500/25 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">Simpan</button>
                                    </form>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-2 rounded-full border px-3 py-1 text-xs font-medium <?= $tim->status === 'Aktif' ? 'border-emerald-500/25 bg-emerald-500/15 header-title' : 'border-slate-500/25 bg-slate-500/15 header-subtitle' ?>">
                                        <span class="h-1.5 w-1.5 rounded-full <?= $tim->status === 'Aktif' ? 'bg-emerald-400' : 'bg-slate-400' ?>" aria-hidden="true"></span>
                                        <?= htmlspecialchars($tim->status) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form method="post" action="<?= base_url('master_tim_kerja/ubah_status/' . (int) $tim->id) ?>">
                                        <input type="hidden" name="tahun" value="<?= (int) $tahun ?>">
                                        <input type="hidden" name="status" value="<?= $tim->status === 'Aktif' ? 'Nonaktif' : 'Aktif' ?>">
                                        <button type="submit" class="rounded-lg border border-slate-500/40 px-3 py-2 text-xs font-semibold header-title transition-colors hover:bg-slate-500/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                                            <?= $tim->status === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
