<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare("SELECT * FROM ibu_hamil WHERE nama LIKE ? OR alamat LIKE ? ORDER BY id ASC");
    $like = "%$search%";
    $stmt->execute([$like, $like]);
} else {
    $stmt = $pdo->query("SELECT * FROM ibu_hamil ORDER BY id ASC");
}
$dataIbu = $stmt->fetchAll();

$pageTitle = 'Data Ibu Hamil';
$pageDesc  = 'Monitoring kondisi dan kehamilan ibu';
$pageIcon  = 'fa-person-pregnant';
include __DIR__ . '/assets/header.php';
?>

<div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">
    <div>
        <h3 class="text-xl font-extrabold text-slate-900">Data Ibu Hamil</h3>
        <p class="text-xs text-slate-400 flex items-center gap-2">
            Total <?= count($dataIbu) ?> ibu hamil ditemukan
            <span class="inline-flex items-center gap-1 text-green-600 font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span> Auto-refresh aktif</span>
        </p>
    </div>
    <div class="flex gap-3">
        <form method="GET" class="relative">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input type="text" name="q" value="<?= esc($search) ?>" placeholder="Cari nama / alamat..."
                   class="pl-9 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-green-500 focus:outline-none w-56">
        </form>
        <button onclick="openModal('modalIbu')" class="btn-anim btn-gradient text-white font-bold px-5 py-2.5 rounded-xl flex items-center gap-2 text-sm">
            <i class="fa-solid fa-plus"></i> Tambah Ibu Hamil
        </button>
    </div>
</div>

<div class="bg-custom-card bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <table class="table table-hover align-middle mb-0">
        <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="py-4 px-6">No</th>
                <th>Nama Ibu</th>
                <th>Usia Kehamilan</th>
                <th>Alamat</th>
                <th>Status Risiko</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-sm font-medium">
            <?php if (empty($dataIbu)): ?>
            <tr><td colspan="6" class="text-center py-10 text-slate-400">Belum ada data ibu hamil.</td></tr>
            <?php else: $no = 1; foreach ($dataIbu as $row): ?>
            <tr class="row-anim">
                <td class="py-4 px-6 text-slate-400"><?= $no++ ?></td>
                <td class="font-bold text-slate-800"><?= esc($row['nama']) ?></td>
                <td><?= esc($row['usia_kehamilan']) ?></td>
                <td><?= esc($row['alamat']) ?></td>
                <td><?= badgeRisiko($row['status_risiko']) ?></td>
                <td class="text-center">
                    <div class="flex items-center justify-center gap-3">
                        <button title="Edit"
                            onclick='openEditIbu(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                            class="text-slate-400 hover:text-green-600 transition"><i class="fa-solid fa-pen-to-square"></i></button>

                        <form id="deleteIbu<?= $row['id'] ?>" method="POST" action="ibu_process.php" class="hidden">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        </form>
                        <button title="Hapus" type="button"
                            onclick="confirmDelete('deleteIbu<?= $row['id'] ?>', '<?= esc(addslashes($row['nama'])) ?>')"
                            class="text-slate-400 hover:text-rose-600 transition"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah Ibu Hamil -->
<div id="modalIbu" class="modal-overlay">
    <div class="modal-box bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden">
        <div class="modal-header-grad text-white p-6 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-green-500/20 text-green-400 flex items-center justify-center font-bold"><i class="fa-solid fa-person-pregnant"></i></div>
                <div>
                    <h3 class="font-bold text-base">Tambah Ibu Hamil Baru</h3>
                    <p class="text-[11px] text-slate-400">Pendaftaran pemeriksaan pasien baru</p>
                </div>
            </div>
            <button onclick="closeModal('modalIbu')" class="text-slate-400 hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form method="POST" action="ibu_process.php" class="p-6 space-y-4">
            <input type="hidden" name="action" value="add">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap Ibu</label>
                <input type="text" name="nama" required placeholder="Contoh: Ibu Ani Rahmawati" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Usia Kehamilan</label>
                    <input type="text" name="usia_kehamilan" required placeholder="Contoh: 4 Bulan" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Status Risiko</label>
                    <select name="status_risiko" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                        <option value="Normal">Normal</option>
                        <option value="Risiko Tinggi">Risiko Tinggi</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Domisili</label>
                <input type="text" name="alamat" required placeholder="Contoh: RT 02 / RW 05 Desa Mekar" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeModal('modalIbu')" class="btn-anim px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200">Batal</button>
                <button type="submit" class="btn-anim btn-gradient px-6 py-2.5 text-white rounded-xl text-xs font-bold">Simpan Data Ibu</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Ibu Hamil -->
<div id="modalEditIbu" class="modal-overlay">
    <div class="modal-box bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden">
        <div class="modal-header-grad text-white p-6 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-orange-500/20 text-orange-400 flex items-center justify-center font-bold"><i class="fa-solid fa-pen"></i></div>
                <div>
                    <h3 class="font-bold text-base">Edit Data Ibu Hamil</h3>
                    <p class="text-[11px] text-slate-400">Perbarui informasi kehamilan</p>
                </div>
            </div>
            <button onclick="closeModal('modalEditIbu')" class="text-slate-400 hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form method="POST" action="ibu_process.php" class="p-6 space-y-4">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="editIbuId">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap Ibu</label>
                <input type="text" name="nama" id="editIbuNama" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Usia Kehamilan</label>
                    <input type="text" name="usia_kehamilan" id="editIbuUsia" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Status Risiko</label>
                    <select name="status_risiko" id="editIbuRisiko" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                        <option value="Normal">Normal</option>
                        <option value="Risiko Tinggi">Risiko Tinggi</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Domisili</label>
                <input type="text" name="alamat" id="editIbuAlamat" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeModal('modalEditIbu')" class="btn-anim px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200">Batal</button>
                <button type="submit" class="btn-anim px-6 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-xs font-bold shadow-md shadow-orange-500/20">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php
$extraScript = "<script>
function openEditIbu(data) {
    document.getElementById('editIbuId').value = data.id;
    document.getElementById('editIbuNama').value = data.nama;
    document.getElementById('editIbuUsia').value = data.usia_kehamilan;
    document.getElementById('editIbuAlamat').value = data.alamat;
    document.getElementById('editIbuRisiko').value = data.status_risiko;
    openModal('modalEditIbu');
}

/* Auto-refresh data setiap 20 detik, jeda otomatis kalau ada modal terbuka atau user sedang mengetik */
setInterval(function () {
    const adaModalTerbuka = document.querySelector('.modal-overlay.open');
    const sedangMengetik = ['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName);
    if (!adaModalTerbuka && !sedangMengetik) {
        window.location.reload();
    }
}, 20000);
</script>";
include __DIR__ . '/assets/footer.php';
?>
