<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="card-title">Edit Course</h3>
        <form method="post" action="/admin/courses/update/<?= $course['course_id'] ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Course Name</label>
                <input type="text" name="course_name" value="<?= esc($course['course_name']) ?>" class="form-control"
                    required>
            </div>
            <div class="mb-3">
                <label class="form-label">Credits</label>
                <input type="number" name="credits" value="<?= esc($course['credits']) ?>" class="form-control"
                    required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="/admin/courses" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>