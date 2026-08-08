<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$dataPetugas = $pdo->query("SELECT * FROM petugas ORDER BY id ASC")->fetchAll();

$pageTitle = 'Kelola Petugas';
$pageDesc  = 'Daftar kader dan pengurus aktif';
$pageIcon  = 'fa-user-gear';
include __DIR__ . '/assets/header.php';
?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h3 class="text-xl font-extrabold text-slate-900">Kelola Petugas Posyandu</h3>
        <p class="text-xs text-slate-400">Total <?= count($dataPetugas) ?> petugas aktif</p>
    </div>
    <button onclick="openModal('modalPetugas')" class="btn-anim btn-gradient text-white font-bold px-5 py-2.5 rounded-xl flex items-center gap-2 text-sm">
        <i class="fa-solid fa-plus"></i> Tambah Petugas
    </button>
</div>

<div class="bg-custom-card bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <table class="table table-hover align-middle mb-0">
        <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="py-4 px-6">No</th>
                <th>Nama Petugas</th>
                <th>Jabatan</th>
                <th>Kontak</th>
                <th>Alamat</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-sm font-medium">
            <?php if (empty($dataPetugas)): ?>
            <tr><td colspan="6" class="text-center py-10 text-slate-400">Belum ada data petugas.</td></tr>
            <?php else: $no = 1; foreach ($dataPetugas as $row): ?>
            <tr class="row-anim">
                <td class="py-4 px-6 text-slate-400"><?= $no++ ?></td>
                <td class="font-bold text-slate-800"><?= esc($row['nama']) ?></td>
                <td><?= esc($row['jabatan']) ?></td>
                <td>
                    <div class="text-slate-700"><?= esc($row['telepon']) ?></div>
                    <?php if (!empty($row['email'])): ?>
                    <div class="text-xs text-slate-400"><?= esc($row['email']) ?></div>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if (!empty($row['dusun']) || !empty($row['desa'])): ?>
                        <div class="text-slate-700"><?= esc($row['dusun'] ?? '-') ?></div>
                        <div class="text-xs text-slate-400">Desa <?= esc($row['desa'] ?? '-') ?></div>
                    <?php else: ?>
                        <span class="text-slate-300">-</span>
                    <?php endif; ?>
                </td>
                <td class="text-center">
                    <div class="flex items-center justify-center gap-3">
                        <button title="Edit"
                            onclick='openEditPetugas(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                            class="text-slate-400 hover:text-green-600 transition"><i class="fa-solid fa-pen-to-square"></i></button>

                        <form id="deletePetugas<?= $row['id'] ?>" method="POST" action="petugas_process.php" class="hidden">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        </form>
                        <button title="Hapus" type="button"
                            onclick="confirmDelete('deletePetugas<?= $row['id'] ?>', '<?= esc(addslashes($row['nama'])) ?>')"
                            class="text-slate-400 hover:text-rose-600 transition"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah Petugas -->
<div id="modalPetugas" class="modal-overlay">
    <div class="modal-box bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden max-h-[90vh] overflow-y-auto">
        <div class="modal-header-grad text-white p-6 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center font-bold"><i class="fa-solid fa-user-gear"></i></div>
                <div>
                    <h3 class="font-bold text-base">Tambah Petugas / Kader</h3>
                    <p class="text-[11px] text-slate-300">Pendaftaran kader posyandu baru</p>
                </div>
            </div>
            <button onclick="closeModal('modalPetugas')" class="text-slate-300 hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form method="POST" action="petugas_process.php" class="p-6 space-y-4">
            <input type="hidden" name="action" value="add">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap Petugas</label>
                <input type="text" name="nama" required placeholder="Contoh: Rina Melati, Amd.Keb" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Jabatan</label>
                    <input type="text" name="jabatan" required placeholder="Kader Pendamping" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">No. Telepon</label>
                    <input type="text" name="telepon" required placeholder="0812-3456-7890" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Email (opsional)</label>
                <input type="email" name="email" placeholder="nama@email.com" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Dusun</label>
                    <input type="text" name="dusun" placeholder="Contoh: Dusun Krajan" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Desa</label>
                    <input type="text" name="desa" value="Temu" placeholder="Contoh: Temu" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeModal('modalPetugas')" class="btn-anim px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200">Batal</button>
                <button type="submit" class="btn-anim btn-gradient px-6 py-2.5 text-white rounded-xl text-xs font-bold">Simpan Petugas</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Petugas -->
<div id="modalEditPetugas" class="modal-overlay">
    <div class="modal-box bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden max-h-[90vh] overflow-y-auto">
        <div class="modal-header-grad text-white p-6 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center font-bold"><i class="fa-solid fa-pen"></i></div>
                <div>
                    <h3 class="font-bold text-base">Edit Data Petugas</h3>
                    <p class="text-[11px] text-slate-300">Perbarui informasi petugas</p>
                </div>
            </div>
            <button onclick="closeModal('modalEditPetugas')" class="text-slate-300 hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form method="POST" action="petugas_process.php" class="p-6 space-y-4">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="editPetugasId">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap Petugas</label>
                <input type="text" name="nama" id="editPetugasNama" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Jabatan</label>
                    <input type="text" name="jabatan" id="editPetugasJabatan" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">No. Telepon</label>
                    <input type="text" name="telepon" id="editPetugasTelp" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Email (opsional)</label>
                <input type="email" name="email" id="editPetugasEmail" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Dusun</label>
                    <input type="text" name="dusun" id="editPetugasDusun" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Desa</label>
                    <input type="text" name="desa" id="editPetugasDesa" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeModal('modalEditPetugas')" class="btn-anim px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200">Batal</button>
                <button type="submit" class="btn-anim px-6 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-xs font-bold shadow-md shadow-orange-500/20">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php
$extraScript = "<script>
function openEditPetugas(data) {
    document.getElementById('editPetugasId').value = data.id;
    document.getElementById('editPetugasNama').value = data.nama;
    document.getElementById('editPetugasJabatan').value = data.jabatan;
    document.getElementById('editPetugasTelp').value = data.telepon;
    document.getElementById('editPetugasEmail').value = data.email || '';
    document.getElementById('editPetugasDusun').value = data.dusun || '';
    document.getElementById('editPetugasDesa').value = data.desa || '';
    openModal('modalEditPetugas');
}
</script>";
include __DIR__ . '/assets/footer.php';
?>
