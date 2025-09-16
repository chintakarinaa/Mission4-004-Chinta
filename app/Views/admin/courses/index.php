<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="card-title">Manage Courses</h3>
        <a href="/admin/courses/create" class="btn btn-primary mb-3">+ Add Course</a>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Course Name</th>
                    <th>Credits</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($courses as $i => $c): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= esc($c['course_name']) ?></td>
                        <td><?= esc($c['credits']) ?></td>
                        <td>
                            <a href="/admin/courses/edit/<?= $c['course_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="/admin/courses/delete/<?= $c['course_id'] ?>" class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete this course?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>