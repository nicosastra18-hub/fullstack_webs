<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$filter = $_GET['status'] ?? '';
$sql = "SELECT imunisasi.*, balita.nama AS nama_balita FROM imunisasi
        JOIN balita ON balita.id = imunisasi.balita_id";
$params = [];
if (in_array($filter, ['Sudah', 'Belum', 'Ditunda'])) {
    $sql .= " WHERE imunisasi.status = ?";
    $params[] = $filter;
}
$sql .= " ORDER BY imunisasi.tanggal DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$dataImunisasi = $stmt->fetchAll();

$listBalita = $pdo->query("SELECT id, nama FROM balita ORDER BY nama ASC")->fetchAll();

$jenisImunisasi = ['BCG', 'Polio 1', 'Polio 2', 'Polio 3', 'Polio 4', 'DPT-HB-Hib 1', 'DPT-HB-Hib 2', 'DPT-HB-Hib 3', 'Campak/MR', 'IPV', 'Booster DPT-HB-Hib', 'Booster Campak/MR', 'Vitamin A'];

$pageTitle = 'Imunisasi Balita';
$pageDesc  = 'Riwayat dan jadwal imunisasi balita';
$pageIcon  = 'fa-syringe';
include __DIR__ . '/assets/header.php';
?>

<div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">
    <div>
        <h3 class="text-xl font-extrabold text-slate-900">Data Imunisasi</h3>
        <p class="text-xs text-slate-400">Total <?= count($dataImunisasi) ?> catatan imunisasi</p>
    </div>
    <div class="flex flex-wrap gap-3">
        <div class="flex gap-2 bg-white border border-slate-200 rounded-xl p-1">
            <a href="imunisasi.php" class="px-3 py-1.5 rounded-lg text-xs font-bold transition <?= $filter === '' ? 'bg-green-600 text-white' : 'text-slate-500 hover:bg-slate-50' ?>">Semua</a>
            <a href="imunisasi.php?status=Sudah" class="px-3 py-1.5 rounded-lg text-xs font-bold transition <?= $filter === 'Sudah' ? 'bg-green-600 text-white' : 'text-slate-500 hover:bg-slate-50' ?>">Sudah</a>
            <a href="imunisasi.php?status=Belum" class="px-3 py-1.5 rounded-lg text-xs font-bold transition <?= $filter === 'Belum' ? 'bg-green-600 text-white' : 'text-slate-500 hover:bg-slate-50' ?>">Belum</a>
            <a href="imunisasi.php?status=Ditunda" class="px-3 py-1.5 rounded-lg text-xs font-bold transition <?= $filter === 'Ditunda' ? 'bg-green-600 text-white' : 'text-slate-500 hover:bg-slate-50' ?>">Ditunda</a>
        </div>
        <button onclick="openModal('modalImunisasi')" class="btn-anim btn-gradient text-white font-bold px-5 py-2.5 rounded-xl flex items-center gap-2 text-sm">
            <i class="fa-solid fa-plus"></i> Catat Imunisasi
        </button>
    </div>
</div>

<div class="bg-custom-card bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <table class="table table-hover align-middle mb-0">
        <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="py-4 px-6">No</th>
                <th>Nama Balita</th>
                <th>Jenis Imunisasi</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-sm font-medium">
            <?php if (empty($dataImunisasi)): ?>
            <tr><td colspan="6" class="text-center py-10 text-slate-400">Belum ada catatan imunisasi.</td></tr>
            <?php else: $no = 1; foreach ($dataImunisasi as $row):
                $badgeMap = ['Sudah' => 'emerald', 'Belum' => 'amber', 'Ditunda' => 'rose'];
                $badgeColor = $badgeMap[$row['status']] ?? 'slate';
            ?>
            <tr class="row-anim">
                <td class="py-4 px-6 text-slate-400"><?= $no++ ?></td>
                <td class="font-bold text-slate-800"><?= esc($row['nama_balita']) ?></td>
                <td><?= esc($row['jenis_imunisasi']) ?></td>
                <td><?= esc(date('d M Y', strtotime($row['tanggal']))) ?></td>
                <td><span class="badge-status badge-<?= $badgeColor ?>"><?= esc($row['status']) ?></span></td>
                <td class="text-center">
                    <div class="flex items-center justify-center gap-3">
                        <button title="Edit"
                            onclick='openEditImunisasi(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                            class="text-slate-400 hover:text-green-600 transition"><i class="fa-solid fa-pen-to-square"></i></button>

                        <form id="deleteImunisasi<?= $row['id'] ?>" method="POST" action="imunisasi_process.php" class="hidden">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        </form>
                        <button title="Hapus" type="button"
                            onclick="confirmDelete('deleteImunisasi<?= $row['id'] ?>', '<?= esc(addslashes($row['jenis_imunisasi'] . ' - ' . $row['nama_balita'])) ?>')"
                            class="text-slate-400 hover:text-rose-600 transition"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah Imunisasi -->
<div id="modalImunisasi" class="modal-overlay">
    <div class="modal-box bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden">
        <div class="modal-header-grad text-white p-6 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center font-bold"><i class="fa-solid fa-syringe"></i></div>
                <div>
                    <h3 class="font-bold text-base">Catat Imunisasi Baru</h3>
                    <p class="text-[11px] text-slate-300">Rekam riwayat / jadwal imunisasi balita</p>
                </div>
            </div>
            <button onclick="closeModal('modalImunisasi')" class="text-slate-300 hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form method="POST" action="imunisasi_process.php" class="p-6 space-y-4">
            <input type="hidden" name="action" value="add">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Balita</label>
                <select name="balita_id" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                    <option value="">-- Pilih Balita --</option>
                    <?php foreach ($listBalita as $b): ?>
                    <option value="<?= $b['id'] ?>"><?= esc($b['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Jenis Imunisasi</label>
                <select name="jenis_imunisasi" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                    <?php foreach ($jenisImunisasi as $j): ?>
                    <option value="<?= esc($j) ?>"><?= esc($j) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal</label>
                    <input type="date" name="tanggal" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Status</label>
                    <select name="status" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                        <option value="Sudah">Sudah</option>
                        <option value="Belum">Belum</option>
                        <option value="Ditunda">Ditunda</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Catatan (opsional)</label>
                <input type="text" name="catatan" placeholder="Contoh: Ada demam ringan setelah imunisasi" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeModal('modalImunisasi')" class="btn-anim px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200">Batal</button>
                <button type="submit" class="btn-anim btn-gradient px-6 py-2.5 text-white rounded-xl text-xs font-bold">Simpan Catatan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Imunisasi -->
<div id="modalEditImunisasi" class="modal-overlay">
    <div class="modal-box bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden">
        <div class="modal-header-grad text-white p-6 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center font-bold"><i class="fa-solid fa-pen"></i></div>
                <div>
                    <h3 class="font-bold text-base">Edit Catatan Imunisasi</h3>
                    <p class="text-[11px] text-slate-300">Perbarui status imunisasi balita</p>
                </div>
            </div>
            <button onclick="closeModal('modalEditImunisasi')" class="text-slate-300 hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form method="POST" action="imunisasi_process.php" class="p-6 space-y-4">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="editImunisasiId">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Balita</label>
                <select name="balita_id" id="editImunisasiBalita" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                    <?php foreach ($listBalita as $b): ?>
                    <option value="<?= $b['id'] ?>"><?= esc($b['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Jenis Imunisasi</label>
                <select name="jenis_imunisasi" id="editImunisasiJenis" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                    <?php foreach ($jenisImunisasi as $j): ?>
                    <option value="<?= esc($j) ?>"><?= esc($j) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal</label>
                    <input type="date" name="tanggal" id="editImunisasiTanggal" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Status</label>
                    <select name="status" id="editImunisasiStatus" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                        <option value="Sudah">Sudah</option>
                        <option value="Belum">Belum</option>
                        <option value="Ditunda">Ditunda</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Catatan (opsional)</label>
                <input type="text" name="catatan" id="editImunisasiCatatan" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeModal('modalEditImunisasi')" class="btn-anim px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200">Batal</button>
                <button type="submit" class="btn-anim px-6 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-xs font-bold shadow-md shadow-orange-500/20">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php
$extraScript = "<script>
function openEditImunisasi(data) {
    document.getElementById('editImunisasiId').value = data.id;
    document.getElementById('editImunisasiBalita').value = data.balita_id;
    document.getElementById('editImunisasiJenis').value = data.jenis_imunisasi;
    document.getElementById('editImunisasiTanggal').value = data.tanggal;
    document.getElementById('editImunisasiStatus').value = data.status;
    document.getElementById('editImunisasiCatatan').value = data.catatan || '';
    openModal('modalEditImunisasi');
}
</script>";
include __DIR__ . '/assets/footer.php';
?>
