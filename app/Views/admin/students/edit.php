<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="card-title">Edit Student</h3>
        <form method="post" action="/admin/students/update/<?= $student['student_id'] ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" value="<?= esc($student['full_name']) ?>" class="form-control"
                    required>
            </div>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" value="<?= esc($student['username']) ?>" class="form-control"
                    required>
            </div>
            <div class="mb-3">
                <label class="form-label">NIM</label> 
                <input type="text" name="nim" value="<?= esc($student['nim']) ?>" class="form-control" required> 
            </div>
            <div class="mb-3">
                <label class="form-label">Entry Year</label>
                <input type="number" name="entry_year" value="<?= esc($student['entry_year']) ?>" class="form-control"
                    required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="/admin/students" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>