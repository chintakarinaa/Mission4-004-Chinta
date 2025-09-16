<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="card-title">Manage Students</h3>
        <a href="/admin/students/create" class="btn btn-primary mb-3">+ Add Student</a>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>NIM</th>
                    <th>Entry Year</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $i => $s): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= esc($s['full_name']) ?></td>
                        <td><?= esc($s['username']) ?></td>
                        <td><?= esc($s['nim']) ?></td>
                        <td><?= esc($s['entry_year']) ?></td>
                        <td>
                            <a href="/admin/students/edit/<?= $s['student_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="/admin/students/delete/<?= $s['student_id'] ?>" class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete this student?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>