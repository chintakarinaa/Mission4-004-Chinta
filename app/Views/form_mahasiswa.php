<!DOCTYPE html>
<html>

<head>
    <title>Form Mahasiswa</title>
</head>

<body>
    <h2><?= isset($student) ? 'Edit' : 'Tambah' ?> Mahasiswa</h2>

    <form method="post"
        action="<?= isset($student) ? base_url('mahasiswa/update/' . $student['id']) : base_url('mahasiswa/store'); ?>">
        <label>NIM</label><br>
        <input type="text" name="nim" value="<?= esc($student['nim'] ?? '') ?>"><br><br>

        <label>Nama</label><br>
        <input type="text" name="nama" value="<?= esc($student['nama'] ?? '') ?>"><br><br>

        <label>Umur</label><br>
        <input type="number" name="umur" value="<?= esc($student['umur'] ?? '') ?>"><br><br>

        <button type="submit">Simpan</button>
    </form>
</body>

</html>