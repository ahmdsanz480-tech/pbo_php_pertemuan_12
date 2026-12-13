<h1><?= isset($data) ? 'Ubah Data Siswa' : 'Tambah Data Siswa' ?></h1>

<form
    action="<?= isset($data) ? '/siswa/update' : '/siswa/store' ?>"
    method="POST"
>
    <?php if (isset($data)): ?>
        <input type="hidden" name="id"
               value="<?= $data->getId() ?>">
    <?php endif; ?>

    <label>NIS:</label><br>
    <input
        type="text"
        name="nis"
        value="<?= htmlspecialchars($data?->getNis() ?? '') ?>"
        required
    >
    <br><br>

    <label>Nama:</label><br>
    <input
        type="text"
        name="nama"
        value="<?= htmlspecialchars($data?->getNama() ?? '') ?>"
        required
    >
    <br><br>

    <label>Nilai:</label><br>
    <input
        type="number"
        name="nilai"
        min="0"
        max="100"
        value="<?= htmlspecialchars((string) ($data?->getNilai() ?? '')) ?>"
        required
    >
    <br><br>

    <button type="submit">Simpan</button>
    <a href="/siswa">Kembali</a>
</form>
