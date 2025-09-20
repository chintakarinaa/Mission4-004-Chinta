<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="text-primary mb-0">
            <i class=""></i>Course Management
        </h1>
        <p class="text-muted">Manage courses and view enrollment statistics</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCourseModal">
        <i class="fas fa-plus me-2"></i>Add New Course
    </button>
</div>

<!-- Alert Messages -->
<div id="alertContainer"></div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <i class="fas fa-book fa-2x mb-2"></i>
                <h4 id="totalCourses">0</h4>
                <small>Total Courses</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <i class="fas fa-users fa-2x mb-2"></i>
                <h4 id="totalEnrollments">0</h4>
                <small>Total Enrollments</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <i class="fas fa-percentage fa-2x mb-2"></i>
                <h4 id="averageCapacity">0%</h4>
                <small>Avg. Capacity Used</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                <h4 id="fullCourses">0</h4>
                <small>Full Courses</small>
            </div>
        </div>
    </div>
</div>

<!-- Courses Table -->
<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>All Courses
                </h5>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" id="searchTable" class="form-control" placeholder="Search courses...">
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Course Name</th>
                        <th>SKS</th>
                        <th>Capacity</th>
                        <th>Enrolled</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="coursesTableBody">
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2 mb-0">Loading courses...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Course Modal -->
<div class="modal fade" id="addCourseModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i>Add New Course
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addCourseForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="courseName" class="form-label">
                                    <i class="fas fa-book me-2"></i>Course Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="courseName" class="form-control" placeholder="Enter course name"
                                    required>
                                <div class="invalid-feedback">Course name is required.</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="courseSks" class="form-label">
                                    <i class="fas fa-calculator me-2"></i>SKS <span class="text-danger">*</span>
                                </label>
                                <select id="courseSks" class="form-select" required>
                                    <option value="">Select SKS</option>
                                    <option value="1">1 SKS</option>
                                    <option value="2">2 SKS</option>
                                    <option value="3">3 SKS</option>
                                    <option value="4">4 SKS</option>
                                    <option value="5">5 SKS</option>
                                    <option value="6">6 SKS</option>
                                </select>
                                <div class="invalid-feedback">SKS is required.</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="courseCapacity" class="form-label">
                                    <i class="fas fa-users me-2"></i>Capacity <span class="text-danger">*</span>
                                </label>
                                <input type="number" id="courseCapacity" class="form-control" min="1" max="200"
                                    placeholder="Maximum students" required>
                                <div class="invalid-feedback">Capacity is required (1-200).</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="courseEnrolled" class="form-label">
                                    <i class="fas fa-user-check me-2"></i>Currently Enrolled
                                </label>
                                <input type="number" id="courseEnrolled" class="form-control" min="0" placeholder="0"
                                    value="0">
                                <small class="text-muted">Leave as 0 for new courses</small>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="courseDescription" class="form-label">
                            <i class="fas fa-align-left me-2"></i>Description
                        </label>
                        <textarea id="courseDescription" class="form-control" rows="3"
                            placeholder="Course description (optional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Save Course
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Course Modal -->
<div class="modal fade" id="editCourseModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>Edit Course
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editCourseForm">
                <input type="hidden" id="editCourseId">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="editCourseName" class="form-label">
                                    <i class="fas fa-book me-2"></i>Course Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="editCourseName" class="form-control"
                                    placeholder="Enter course name" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="editCourseSks" class="form-label">
                                    <i class="fas fa-calculator me-2"></i>SKS <span class="text-danger">*</span>
                                </label>
                                <select id="editCourseSks" class="form-select" required>
                                    <option value="">Select SKS</option>
                                    <option value="1">1 SKS</option>
                                    <option value="2">2 SKS</option>
                                    <option value="3">3 SKS</option>
                                    <option value="4">4 SKS</option>
                                    <option value="5">5 SKS</option>
                                    <option value="6">6 SKS</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editCourseCapacity" class="form-label">
                                    <i class="fas fa-users me-2"></i>Capacity <span class="text-danger">*</span>
                                </label>
                                <input type="number" id="editCourseCapacity" class="form-control" min="1" max="200"
                                    required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editCourseEnrolled" class="form-label">
                                    <i class="fas fa-user-check me-2"></i>Currently Enrolled
                                </label>
                                <input type="number" id="editCourseEnrolled" class="form-control" min="0">
                                <small class="text-muted">Cannot exceed capacity</small>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="editCourseDescription" class="form-label">
                            <i class="fas fa-align-left me-2"></i>Description
                        </label>
                        <textarea id="editCourseDescription" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Update Course
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Course Details Modal -->
<div class="modal fade" id="courseDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle me-2"></i>Course Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="courseDetailsContent">
                    <!-- Content will be loaded dynamically -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Global variables
        let courses = [];
        let enrollments = [];

        // Initialize
        loadCourses();
        updateStatistics();

        // Event listeners
        document.getElementById('searchTable').addEventListener('input', filterTable);
        document.getElementById('addCourseForm').addEventListener('submit', addCourse);
        document.getElementById('editCourseForm').addEventListener('submit', updateCourse);

        // Load courses from localStorage
        function loadCourses() {
            try {
                courses = JSON.parse(localStorage.getItem('courses') || '[]');
                enrollments = JSON.parse(localStorage.getItem('enrollments') || '[]');
                displayCoursesTable();
                updateStatistics();
            } catch (error) {
                showAlert('Error loading courses', 'danger');
            }
        }

        // Display courses in table
        function displayCoursesTable() {
            const tbody = document.getElementById('coursesTableBody');

            if (courses.length === 0) {
                tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No courses available</p>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCourseModal">
                            <i class="fas fa-plus me-2"></i>Add First Course
                        </button>
                    </td>
                </tr>
            `;
                return;
            }

            tbody.innerHTML = courses.map(course => {
                const capacityPercentage = (course.enrolled / course.capacity) * 100;
                const statusClass = capacityPercentage >= 100 ? 'danger' : capacityPercentage >= 80 ? 'warning' : 'success';
                const statusText = capacityPercentage >= 100 ? 'Full' : capacityPercentage >= 80 ? 'Almost Full' : 'Available';

                return `
                <tr>
                    <td><strong>#${course.id}</strong></td>
                    <td>
                        <div>
                            <strong>${course.name}</strong>
                            ${course.description ? `<br><small class="text-muted">${course.description.substring(0, 50)}${course.description.length > 50 ? '...' : ''}</small>` : ''}
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-info">${course.sks} SKS</span>
                    </td>
                    <td>${course.capacity}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <span class="me-2">${course.enrolled}</span>
                            <div class="progress" style="width: 60px; height: 6px;">
                                <div class="progress-bar bg-${statusClass}" style="width: ${Math.min(capacityPercentage, 100)}%"></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-${statusClass}">${statusText}</span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-info" onclick="viewCourseDetails(${course.id})" 
                                    title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-outline-primary" onclick="editCourse(${course.id})" 
                                    title="Edit Course">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-outline-danger" onclick="deleteCourse(${course.id})" 
                                    title="Delete Course">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
            }).join('');
        }

        // Update statistics
        function updateStatistics() {
            const totalCourses = courses.length;
            const totalEnrollments = enrollments.length;
            const averageCapacity = courses.length > 0
                ? (courses.reduce((sum, course) => sum + (course.enrolled / course.capacity * 100), 0) / courses.length).toFixed(0)
                : 0;
            const fullCourses = courses.filter(course => course.enrolled >= course.capacity).length;

            document.getElementById('totalCourses').textContent = totalCourses;
            document.getElementById('totalEnrollments').textContent = totalEnrollments;
            document.getElementById('averageCapacity').textContent = averageCapacity + '%';
            document.getElementById('fullCourses').textContent = fullCourses;
        }

        // Add new course
        function addCourse(e) {
            e.preventDefault();

            const formData = {
                id: Date.now(), // Simple ID generation
                name: document.getElementById('courseName').value.trim(),
                sks: parseInt(document.getElementById('courseSks').value),
                capacity: parseInt(document.getElementById('courseCapacity').value),
                enrolled: parseInt(document.getElementById('courseEnrolled').value) || 0,
                description: document.getElementById('courseDescription').value.trim(),
                created_by: 'admin',
                created_at: new Date().toISOString()
            };

            // Validation
            if (formData.enrolled > formData.capacity) {
                showAlert('Enrolled count cannot exceed capacity', 'warning');
                return;
            }

            const submitBtn = e.target.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
            submitBtn.disabled = true;

            setTimeout(() => {
                try {
                    courses.push(formData);
                    localStorage.setItem('courses', JSON.stringify(courses));

                    // Close modal and reset form
                    const modal = bootstrap.Modal.getInstance(document.getElementById('addCourseModal'));
                    modal.hide();
                    document.getElementById('addCourseForm').reset();

                    loadCourses();
                    showAlert('Course added successfully!', 'success');
                } catch (error) {
                    showAlert('Error adding course', 'danger');
                } finally {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            }, 1000);
        }

        // Edit course
        window.editCourse = function (courseId) {
            const course = courses.find(c => c.id === courseId);
            if (!course) return;

            // Populate edit form
            document.getElementById('editCourseId').value = course.id;
            document.getElementById('editCourseName').value = course.name;
            document.getElementById('editCourseSks').value = course.sks;
            document.getElementById('editCourseCapacity').value = course.capacity;
            document.getElementById('editCourseEnrolled').value = course.enrolled;
            document.getElementById('editCourseDescription').value = course.description || '';

            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('editCourseModal'));
            modal.show();
        }

        // Update course
        function updateCourse(e) {
            e.preventDefault();

            const courseId = parseInt(document.getElementById('editCourseId').value);
            const courseIndex = courses.findIndex(c => c.id === courseId);

            if (courseIndex === -1) return;

            const formData = {
                name: document.getElementById('editCourseName').value.trim(),
                sks: parseInt(document.getElementById('editCourseSks').value),
                capacity: parseInt(document.getElementById('editCourseCapacity').value),
                enrolled: parseInt(document.getElementById('editCourseEnrolled').value),
                description: document.getElementById('editCourseDescription').value.trim()
            };

            // Validation
            if (formData.enrolled > formData.capacity) {
                showAlert('Enrolled count cannot exceed capacity', 'warning');
                return;
            }

            const submitBtn = e.target.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Updating...';
            submitBtn.disabled = true;

            setTimeout(() => {
                try {
                    // Update course
                    courses[courseIndex] = { ...courses[courseIndex], ...formData };

                    // Update enrollments if SKS changed
                    if (courses[courseIndex].sks !== formData.sks) {
                        enrollments.forEach(enrollment => {
                            if (enrollment.courseId === courseId) {
                                enrollment.courseSks = formData.sks;
                            }
                        });
                        localStorage.setItem('enrollments', JSON.stringify(enrollments));
                    }

                    localStorage.setItem('courses', JSON.stringify(courses));

                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editCourseModal'));
                    modal.hide();

                    loadCourses();
                    showAlert('Course updated successfully!', 'success');
                } catch (error) {
                    showAlert('Error updating course', 'danger');
                } finally {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            }, 1000);
        }

        // Delete course
        window.deleteCourse = function (courseId) {
            const course = courses.find(c => c.id === courseId);
            if (!course) return;

            // Check if course has enrolled students
            const enrolledStudents = enrollments.filter(e => e.courseId === courseId).length;

            let confirmMessage = `Are you sure you want to delete "${course.name}"?`;
            if (enrolledStudents > 0) {
                confirmMessage += `\n\nWarning: This course has ${enrolledStudents} enrolled student(s). All enrollments will be removed.`;
            }

            if (!confirm(confirmMessage)) return;

            try {
                // Remove course
                courses = courses.filter(c => c.id !== courseId);

                // Remove all enrollments for this course
                enrollments = enrollments.filter(e => e.courseId !== courseId);

                // Save to localStorage
                localStorage.setItem('courses', JSON.stringify(courses));
                localStorage.setItem('enrollments', JSON.stringify(enrollments));

                loadCourses();
                showAlert('Course deleted successfully!', 'success');
            } catch (error) {
                showAlert('Error deleting course', 'danger');
            }
        }

        window.viewCourseDetails = function (courseId) {
            const course = courses.find(c => c.id === courseId);
            if (!course) return;

            const courseEnrollments = enrollments.filter(e => e.courseId === courseId);
            const enrolledStudents = courseEnrollments.length;
            const capacityPercentage = (course.enrolled / course.capacity * 100).toFixed(1);

            const detailsContent = `
            <div class="row">
                <div class="col-md-6">
                    <h5 class="text-primary">${course.name}</h5>
                    <p class="text-muted mb-3">${course.description || 'No description available'}</p>
                    
                    <table class="table table-sm">
                        <tr>
                            <th width="40%">Course ID:</th>
                            <td>#${course.id}</td>
                        </tr>
                        <tr>
                            <th>SKS:</th>
                            <td><span class="badge bg-info">${course.sks} SKS</span></td>
                        </tr>
                        <tr>
                            <th>Capacity:</th>
                            <td>${course.capacity} students</td>
                        </tr>
                        <tr>
                            <th>Enrolled:</th>
                            <td>${course.enrolled} students</td>
                        </tr>
                        <tr>
                            <th>Capacity Used:</th>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="progress me-2" style="width: 100px; height: 6px;">
                                        <div class="progress-bar ${capacityPercentage >= 100 ? 'bg-danger' : capacityPercentage >= 80 ? 'bg-warning' : 'bg-success'}" 
                                             style="width: ${Math.min(capacityPercentage, 100)}%"></div>
                                    </div>
                                    <small>${capacityPercentage}%</small>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6 class="text-secondary">Enrollment Statistics</h6>
                    <div class="card bg-light">
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6">
                                    <h4 class="text-primary">${enrolledStudents}</h4>
                                    <small>Enrolled Students</small>
                                </div>
                                <div class="col-6">
                                    <h4 class="text-success">${course.capacity - course.enrolled}</h4>
                                    <small>Available Spots</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    ${course.created_at ? `
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                Created: ${new Date(course.created_at).toLocaleDateString()}
                            </small>
                        </div>
                    ` : ''}
                </div>
            </div>
        `;

            document.getElementById('courseDetailsContent').innerHTML = detailsContent;

            const modal = new bootstrap.Modal(document.getElementById('courseDetailsModal'));
            modal.show();
        }

        function filterTable() {
            const searchTerm = document.getElementById('searchTable').value.toLowerCase();
            const tbody = document.getElementById('coursesTableBody');
            const rows = tbody.getElementsByTagName('tr');

            Array.from(rows).forEach(row => {
                const courseNameCell = row.cells[1];
                if (courseNameCell) {
                    const courseName = courseNameCell.textContent.toLowerCase();
                    row.style.display = courseName.includes(searchTerm) ? '' : 'none';
                }
            });
        }

        function showAlert(message, type = 'info') {
            const alertContainer = document.getElementById('alertContainer');
            const alert = document.createElement('div');
            alert.className = `alert alert-${type} alert-dismissible fade show`;
            alert.innerHTML = `
            <i class="fas fa-${getAlertIcon(type)} me-2"></i>${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

            alertContainer.appendChild(alert);

            setTimeout(() => {
                if (alert.parentNode) {
                    alert.remove();
                }
            }, 5000);
        }

        function getAlertIcon(type) {
            const icons = {
                success: 'check-circle',
                danger: 'exclamation-triangle',
                warning: 'exclamation-circle',
                info: 'info-circle'
            };
            return icons[type] || 'info-circle';
        }
    });
</script>

<?= $this->endSection() ?>