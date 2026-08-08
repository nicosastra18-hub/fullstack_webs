<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare("SELECT * FROM balita WHERE nama LIKE ? OR nama_ortu LIKE ? ORDER BY id ASC");
    $like = "%$search%";
    $stmt->execute([$like, $like]);
} else {
    $stmt = $pdo->query("SELECT * FROM balita ORDER BY id ASC");
}
$dataBalita = $stmt->fetchAll();

$pageTitle = 'Data Balita';
$pageDesc  = 'Kelola informasi dan status gizi balita';
$pageIcon  = 'fa-child';
include __DIR__ . '/assets/header.php';
?>

<div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">
    <div>
        <h3 class="text-xl font-extrabold text-slate-900">Data Balita Terdaftar</h3>
        <p class="text-xs text-slate-400 flex items-center gap-2">
            Total <?= count($dataBalita) ?> balita ditemukan
            <span class="inline-flex items-center gap-1 text-green-600 font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span> Auto-refresh aktif</span>
        </p>
    </div>
    <div class="flex gap-3">
        <form method="GET" class="relative">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input type="text" name="q" value="<?= esc($search) ?>" placeholder="Cari nama balita / ortu..."
                   class="pl-9 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-green-500 focus:outline-none w-56">
        </form>
        <button onclick="openModal('modalBalita')" class="btn-anim btn-gradient text-white font-bold px-5 py-2.5 rounded-xl flex items-center gap-2 text-sm">
            <i class="fa-solid fa-plus"></i> Tambah Balita
        </button>
    </div>
</div>

<div class="bg-custom-card bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <table class="table table-hover align-middle mb-0">
        <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="py-4 px-6">No</th>
                <th>Nama Balita</th>
                <th>Usia</th>
                <th>Orang Tua</th>
                <th>Status Gizi</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-sm font-medium">
            <?php if (empty($dataBalita)): ?>
            <tr><td colspan="6" class="text-center py-10 text-slate-400">Belum ada data balita.</td></tr>
            <?php else: $no = 1; foreach ($dataBalita as $row): ?>
            <tr class="row-anim">
                <td class="py-4 px-6 text-slate-400"><?= $no++ ?></td>
                <td class="font-bold text-slate-800"><?= esc($row['nama']) ?></td>
                <td><?= (int)$row['usia_bulan'] ?> Bulan</td>
                <td><?= esc($row['nama_ortu']) ?></td>
                <td><?= badgeGizi($row['status_gizi']) ?></td>
                <td class="text-center">
                    <div class="flex items-center justify-center gap-3">
                        <button title="Edit"
                            onclick='openEditBalita(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                            class="text-slate-400 hover:text-green-600 transition"><i class="fa-solid fa-pen-to-square"></i></button>

                        <form id="deleteBalita<?= $row['id'] ?>" method="POST" action="balita_process.php" class="hidden">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        </form>
                        <button title="Hapus" type="button"
                            onclick="confirmDelete('deleteBalita<?= $row['id'] ?>', '<?= esc(addslashes($row['nama'])) ?>')"
                            class="text-slate-400 hover:text-rose-600 transition"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah Balita -->
<div id="modalBalita" class="modal-overlay">
    <div class="modal-box bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden">
        <div class="modal-header-grad text-white p-6 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-green-500/20 text-green-400 flex items-center justify-center font-bold"><i class="fa-solid fa-child"></i></div>
                <div>
                    <h3 class="font-bold text-base">Tambah Data Balita Baru</h3>
                    <p class="text-[11px] text-slate-400">Isi data identitas balita secara lengkap</p>
                </div>
            </div>
            <button onclick="closeModal('modalBalita')" class="text-slate-400 hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form method="POST" action="balita_process.php" class="p-6 space-y-4">
            <input type="hidden" name="action" value="add">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap Balita</label>
                <input type="text" name="nama" required placeholder="Contoh: Muhammad Bintang" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Usia (Bulan)</label>
                    <input type="number" name="usia_bulan" min="0" max="60" required placeholder="12" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Status Gizi</label>
                    <select name="status_gizi" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                        <option value="Gizi Baik">Gizi Baik</option>
                        <option value="Gizi Kurang">Gizi Kurang</option>
                        <option value="Gizi Buruk">Gizi Buruk</option>
                        <option value="Belum Diperiksa">Belum Diperiksa</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Orang Tua (Ayah / Ibu)</label>
                <input type="text" name="nama_ortu" required placeholder="Contoh: Bpk. Hendra" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeModal('modalBalita')" class="btn-anim px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200">Batal</button>
                <button type="submit" class="btn-anim btn-gradient px-6 py-2.5 text-white rounded-xl text-xs font-bold">Simpan Data Balita</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Balita -->
<div id="modalEditBalita" class="modal-overlay">
    <div class="modal-box bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden">
        <div class="modal-header-grad text-white p-6 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-orange-500/20 text-orange-400 flex items-center justify-center font-bold"><i class="fa-solid fa-pen"></i></div>
                <div>
                    <h3 class="font-bold text-base">Edit Data Balita</h3>
                    <p class="text-[11px] text-slate-400">Perbarui informasi balita</p>
                </div>
            </div>
            <button onclick="closeModal('modalEditBalita')" class="text-slate-400 hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form method="POST" action="balita_process.php" class="p-6 space-y-4">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="editBalitaId">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap Balita</label>
                <input type="text" name="nama" id="editBalitaNama" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Usia (Bulan)</label>
                    <input type="number" name="usia_bulan" id="editBalitaUsia" min="0" max="60" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Status Gizi</label>
                    <select name="status_gizi" id="editBalitaGizi" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                        <option value="Gizi Baik">Gizi Baik</option>
                        <option value="Gizi Kurang">Gizi Kurang</option>
                        <option value="Gizi Buruk">Gizi Buruk</option>
                        <option value="Belum Diperiksa">Belum Diperiksa</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Orang Tua (Ayah / Ibu)</label>
                <input type="text" name="nama_ortu" id="editBalitaOrtu" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeModal('modalEditBalita')" class="btn-anim px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200">Batal</button>
                <button type="submit" class="btn-anim px-6 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-xs font-bold shadow-md shadow-orange-500/20">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php
$extraScript = "<script>
function openEditBalita(data) {
    document.getElementById('editBalitaId').value = data.id;
    document.getElementById('editBalitaNama').value = data.nama;
    document.getElementById('editBalitaUsia').value = data.usia_bulan;
    document.getElementById('editBalitaOrtu').value = data.nama_ortu;
    document.getElementById('editBalitaGizi').value = data.status_gizi;
    openModal('modalEditBalita');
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
