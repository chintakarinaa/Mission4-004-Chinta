<!DOCTYPE html>
<html>

<head>
    <title>Detail Mahasiswa</title>
</head>

<body>
    <h2>Detail Mahasiswa</h2>
    <p><strong>ID:</strong> <?= esc($student['id']); ?></p>
    <p><strong>NIM:</strong> <?= esc($student['nim']); ?></p>
    <p><strong>Nama:</strong> <?= esc($student['nama']); ?></p>
    <p><strong>Umur:</strong> <?= esc($student['umur']); ?></p>

    <a href="<?= base_url('mahasiswa'); ?>">Kembali</a>
</body>

</html>