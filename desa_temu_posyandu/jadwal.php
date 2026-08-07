<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$dataJadwal = $pdo->query("SELECT * FROM jadwal_kegiatan ORDER BY tanggal ASC, waktu ASC")->fetchAll();

$pageTitle = 'Jadwal Kegiatan Posyandu';
$pageDesc  = 'Atur agenda kegiatan posyandu bulanan';
$pageIcon  = 'fa-calendar-days';
include __DIR__ . '/assets/header.php';
?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h3 class="text-xl font-extrabold text-slate-900">Jadwal Kegiatan</h3>
        <p class="text-xs text-slate-400">Total <?= count($dataJadwal) ?> kegiatan terjadwal</p>
    </div>
    <button onclick="openModal('modalJadwal')" class="btn-anim btn-gradient text-white font-bold px-5 py-2.5 rounded-xl flex items-center gap-2 text-sm">
        <i class="fa-solid fa-plus"></i> Tambah Kegiatan
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    <?php if (empty($dataJadwal)): ?>
        <div class="col-span-full bg-custom-card bg-white rounded-2xl border border-slate-200/80 shadow-sm text-center py-14 text-slate-400">
            Belum ada jadwal kegiatan. Klik "Tambah Kegiatan" untuk membuat agenda baru.
        </div>
    <?php else: foreach ($dataJadwal as $row):
        $isLewat = strtotime($row['tanggal']) < strtotime(date('Y-m-d'));
    ?>
    <div class="stat-card stagger-item bg-custom-card bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm <?= $isLewat ? 'opacity-60' : '' ?>">
        <div class="flex items-start gap-4 mb-3">
            <div class="w-14 h-14 rounded-2xl <?= $isLewat ? 'bg-slate-100 text-slate-400' : 'stat-icon-box text-white' ?> flex flex-col items-center justify-center shrink-0">
                <span class="text-[10px] font-bold uppercase"><?= esc(date('M', strtotime($row['tanggal']))) ?></span>
                <span class="text-lg font-black leading-none"><?= esc(date('d', strtotime($row['tanggal']))) ?></span>
            </div>
            <div class="flex-1 min-w-0">
                <h4 class="font-bold text-slate-800 text-sm leading-snug"><?= esc($row['nama_kegiatan']) ?></h4>
                <p class="text-xs text-slate-400 mt-1"><i class="fa-regular fa-clock mr-1"></i><?= esc(substr($row['waktu'], 0, 5)) ?> WIB</p>
            </div>
        </div>
        <p class="text-xs text-slate-500 flex items-center gap-1.5 mb-1"><i class="fa-solid fa-location-dot text-green-500"></i> <?= esc($row['lokasi']) ?></p>
        <?php if (!empty($row['keterangan'])): ?>
        <p class="text-xs text-slate-400 mt-2 border-t border-slate-100 pt-2"><?= esc($row['keterangan']) ?></p>
        <?php endif; ?>

        <div class="flex items-center justify-end gap-3 mt-3 pt-3 border-t border-slate-100">
            <?php if ($isLewat): ?>
                <span class="badge-status badge-slate text-[10px]">Sudah Lewat</span>
            <?php else: ?>
                <span class="badge-status badge-green text-[10px]">Mendatang</span>
            <?php endif; ?>
            <div class="flex-1"></div>
            <button title="Edit" onclick='openEditJadwal(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' class="text-slate-400 hover:text-green-600 transition"><i class="fa-solid fa-pen-to-square"></i></button>
            <form id="deleteJadwal<?= $row['id'] ?>" method="POST" action="jadwal_process.php" class="hidden">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
            </form>
            <button title="Hapus" type="button" onclick="confirmDelete('deleteJadwal<?= $row['id'] ?>', '<?= esc(addslashes($row['nama_kegiatan'])) ?>')" class="text-slate-400 hover:text-rose-600 transition"><i class="fa-solid fa-trash"></i></button>
        </div>
    </div>
    <?php endforeach; endif; ?>
</div>

<!-- Modal Tambah Jadwal -->
<div id="modalJadwal" class="modal-overlay">
    <div class="modal-box bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden">
        <div class="modal-header-grad text-white p-6 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center font-bold"><i class="fa-solid fa-calendar-plus"></i></div>
                <div>
                    <h3 class="font-bold text-base">Tambah Kegiatan Baru</h3>
                    <p class="text-[11px] text-slate-300">Buat agenda kegiatan posyandu</p>
                </div>
            </div>
            <button onclick="closeModal('modalJadwal')" class="text-slate-300 hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form method="POST" action="jadwal_process.php" class="p-6 space-y-4">
            <input type="hidden" name="action" value="add">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Kegiatan</label>
                <input type="text" name="nama_kegiatan" required placeholder="Contoh: Penimbangan Balita" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal</label>
                    <input type="date" name="tanggal" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Waktu</label>
                    <input type="time" name="waktu" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Lokasi</label>
                <input type="text" name="lokasi" required placeholder="Contoh: Balai Desa Sukamaju" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Keterangan (opsional)</label>
                <textarea name="keterangan" rows="2" placeholder="Catatan tambahan..." class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium resize-none"></textarea>
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeModal('modalJadwal')" class="btn-anim px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200">Batal</button>
                <button type="submit" class="btn-anim btn-gradient px-6 py-2.5 text-white rounded-xl text-xs font-bold">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Jadwal -->
<div id="modalEditJadwal" class="modal-overlay">
    <div class="modal-box bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden">
        <div class="modal-header-grad text-white p-6 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center font-bold"><i class="fa-solid fa-pen"></i></div>
                <div>
                    <h3 class="font-bold text-base">Edit Jadwal Kegiatan</h3>
                    <p class="text-[11px] text-slate-300">Perbarui informasi kegiatan</p>
                </div>
            </div>
            <button onclick="closeModal('modalEditJadwal')" class="text-slate-300 hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form method="POST" action="jadwal_process.php" class="p-6 space-y-4">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="editJadwalId">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Kegiatan</label>
                <input type="text" name="nama_kegiatan" id="editJadwalNama" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal</label>
                    <input type="date" name="tanggal" id="editJadwalTanggal" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Waktu</label>
                    <input type="time" name="waktu" id="editJadwalWaktu" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Lokasi</label>
                <input type="text" name="lokasi" id="editJadwalLokasi" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Keterangan (opsional)</label>
                <textarea name="keterangan" id="editJadwalKet" rows="2" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium resize-none"></textarea>
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeModal('modalEditJadwal')" class="btn-anim px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200">Batal</button>
                <button type="submit" class="btn-anim px-6 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-xs font-bold shadow-md shadow-orange-500/20">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php
$extraScript = "<script>
function openEditJadwal(data) {
    document.getElementById('editJadwalId').value = data.id;
    document.getElementById('editJadwalNama').value = data.nama_kegiatan;
    document.getElementById('editJadwalTanggal').value = data.tanggal;
    document.getElementById('editJadwalWaktu').value = data.waktu;
    document.getElementById('editJadwalLokasi').value = data.lokasi;
    document.getElementById('editJadwalKet').value = data.keterangan || '';
    openModal('modalEditJadwal');
}
</script>";
include __DIR__ . '/assets/footer.php';
?>
