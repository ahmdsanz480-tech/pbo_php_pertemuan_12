<h1>Daftar Data Siswa</h1>

<a href="/siswa/create">Tambah Siswa</a>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>NIS</th>
        <th>Nama</th>
        <th>Nilai</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($siswa as $i => $s): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($s->getNis()) ?></td>
            <td><?= htmlspecialchars($s->getNama()) ?></td>
            <td><?= htmlspecialchars((string) $s->getNilai()) ?></td>
            <td>
                <a href="/siswa/edit?id=<?= $s->getId() ?>">Ubah</a>

                <form action="/siswa/delete" method="POST"
                      style="display:inline">
                    <input type="hidden" name="id"
                           value="<?= $s->getId() ?>">

                    <button type="submit"
                            onclick="return confirm('Yakin ingin menghapus data?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
