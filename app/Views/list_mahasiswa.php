<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Daftar Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

  <div class="container">
    <h2 class="mb-4">Daftar Mahasiswa</h2>

    <!-- Form Pencarian -->
    <form method="get" action="<?= base_url('mahasiswa'); ?>" class="row g-2 mb-3">
      <div class="col-auto">
        <input type="text" name="keyword" class="form-control" placeholder="Cari NIM atau Nama" 
               value="<?= esc($keyword ?? '') ?>">
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="<?= base_url('mahasiswa'); ?>" class="btn btn-secondary">Reset</a>
      </div>
    </form>

    <!-- Tombol Tambah Data -->
    <div class="mb-3">
      <a href="<?= base_url('mahasiswa/create'); ?>" class="btn btn-success">+ Tambah Mahasiswa</a>
    </div>

    <!-- Tabel Data -->
    <table class="table table-hover table-bordered">
      <thead class="table-dark">
        <tr>
          <th scope="col">ID</th>
          <th scope="col">NIM</th>
          <th scope="col">Nama</th>
          <th scope="col">Umur</th>
          <th scope="col">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($mahasiswa)): ?>
          <?php foreach ($mahasiswa as $m): ?>
            <tr>
              <td><?= esc($m['id']); ?></td>
              <td><?= esc($m['nim']); ?></td>
              <td><?= esc($m['nama']); ?></td>
              <td><?= esc($m['umur']); ?></td>
              <td>
                <a href="<?= base_url('mahasiswa/show/' . $m['id']); ?>" class="btn btn-info btn-sm">Detail</a>
                <a href="<?= base_url('mahasiswa/edit/' . $m['id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="<?= base_url('mahasiswa/delete/' . $m['id']); ?>" 
                   onclick="return confirm('Yakin hapus?')" 
                   class="btn btn-danger btn-sm">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-center">Data tidak ditemukan</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
