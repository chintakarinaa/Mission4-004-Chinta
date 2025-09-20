<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="text-center mb-5">
    <h1 class="text-primary">
        <i class="fas fa-graduation-cap me-3"></i>Course Enrollment
    </h1>
    <p class="text-muted">Select your courses and build your academic path</p>
</div>

<!-- Alert Messages -->
<div id="alertContainer"></div>

<div class="row">
    <!-- Course Selection Section -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" id="searchCourse" class="form-control" placeholder="Search courses...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select id="filterSks" class="form-select">
                            <option value="">All SKS</option>
                            <option value="2">2 SKS</option>
                            <option value="3">3 SKS</option>
                            <option value="4">4 SKS</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button id="refreshCourses" class="btn btn-outline-primary w-100">
                            <i class="fas fa-sync-alt me-2"></i>Refresh
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <h3 class="text-primary mb-3">
            <i class="fas fa-book me-2"></i>Available Courses
        </h3>

        <div id="courseList" class="mb-4">
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Loading courses...</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <h5 class="card-title mb-1">Total SKS Selected</h5>
                        <h2 id="totalSks" class="mb-0">0</h2>
                        <small>Max: 24 SKS</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <button id="submitEnroll" class="btn btn-success w-100 h-100" disabled>
                    <i class="fas fa-check me-2"></i>Enroll Courses
                </button>
            </div>
        </div>
    </div>

    <!-- My Courses Section -->
    <div class="col-lg-4">
        <h3 class="text-primary mb-3">
            <i class="fas fa-user-graduate me-2"></i>My Enrolled Courses
        </h3>

        <div class="card" style="max-height: 400px; overflow-y: auto;">
            <div class="card-body">
                <div id="myCourses">
                    <div class="text-center py-3">
                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 mb-0 small">Loading your courses...</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card bg-info text-white mt-3">
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h5 id="enrolledCount">0</h5>
                        <small>Courses</small>
                    </div>
                    <div class="col-6">
                        <h5 id="enrolledSks">0</h5>
                        <small>Total SKS</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Global variables
        let availableCourses = [];
        let enrolledCourses = [];
        let selectedCourses = [];
        const currentUserId = <?= session()->get('user_id') ?? 1 ?>; // Get from session

        // Initialize localStorage with sample data if empty
        initializeData();

        // Initialize
        loadAvailableCourses();
        loadMyCourses();

        // Event listeners
        document.getElementById('searchCourse').addEventListener('input', filterCourses);
        document.getElementById('filterSks').addEventListener('change', filterCourses);
        document.getElementById('refreshCourses').addEventListener('click', refreshData);
        document.getElementById('submitEnroll').addEventListener('click', submitEnrollment);

        function initializeData() {
            if (!localStorage.getItem('enrollments')) {
                const sampleEnrollments = [
                    { userId: currentUserId, courseId: 7, courseName: 'Computer Networks', courseSks: 3 },
                    { userId: currentUserId, courseId: 8, courseName: 'Operating Systems', courseSks: 3 }
                ];
                localStorage.setItem('enrollments', JSON.stringify(sampleEnrollments));
            }
            // Add sample courses for enrolled ones if they don't exist
            const courses = JSON.parse(localStorage.getItem('courses'));

            localStorage.setItem('courses', JSON.stringify(courses));
        }

        // Load available courses from localStorage
        function loadAvailableCourses() {
            try {
                const courses = JSON.parse(localStorage.getItem('courses') || '[]');
                availableCourses = courses;
                displayCourses(availableCourses);
            } catch (error) {
                showAlert('Error loading courses', 'danger');
            }
        }

        // Load enrolled courses from localStorage
        function loadMyCourses() {
            try {
                const enrollments = JSON.parse(localStorage.getItem('enrollments') || '[]');
                const userEnrollments = enrollments.filter(e => e.userId === currentUserId);

                enrolledCourses = userEnrollments.map(e => ({
                    id: e.courseId,
                    name: e.courseName,
                    sks: e.courseSks
                }));

                displayMyCourses(enrolledCourses);
                updateEnrolledStats();
            } catch (error) {
                showAlert('Error loading your courses', 'danger');
            }
        }

        // Display available courses
        function displayCourses(courses) {
            const courseList = document.getElementById('courseList');

            if (courses.length === 0) {
                courseList.innerHTML = `
                <div class="text-center py-4">
                    <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No courses available</p>
                </div>
            `;
                return;
            }

            courseList.innerHTML = courses.map(course => {
                const isEnrolled = enrolledCourses.some(ec => ec.id === course.id);
                const isSelected = selectedCourses.includes(course.id);
                const isFull = course.enrolled >= course.capacity;

                let cardClass = 'card mb-3';
                let cardStyle = '';
                let status = '';
                let disabled = false;

                if (isEnrolled) {
                    cardClass += ' border-success';
                    cardStyle = 'background-color: #d4edda;';
                    status = '<span class="badge bg-success">Enrolled</span>';
                    disabled = true;
                } else if (isFull) {
                    cardClass += ' border-danger';
                    cardStyle = 'background-color: #f8d7da; opacity: 0.7;';
                    status = '<span class="badge bg-danger">Full</span>';
                    disabled = true;
                } else if (isSelected) {
                    cardClass += ' border-primary bg-primary text-white';
                    status = '<span class="badge bg-light text-primary">Selected</span>';
                }

                const capacityPercentage = (course.enrolled / course.capacity) * 100;
                const progressClass = capacityPercentage >= 80 ? 'bg-danger' : capacityPercentage >= 60 ? 'bg-warning' : 'bg-success';

                return `
                <div class="${cardClass}" style="${cardStyle} ${disabled ? 'cursor: not-allowed;' : 'cursor: pointer;'}" 
                     data-course-id="${course.id}" ${disabled ? '' : 'onclick="toggleCourseSelection(' + course.id + ')"'}>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="flex-grow-1">
                                <h5 class="card-title mb-1">${course.name}</h5>
                                <p class="card-text small mb-2">${course.description || 'No description available'}</p>
                                <div class="d-flex align-items-center">
                                    <span class="badge ${isSelected ? 'bg-light text-primary' : 'bg-light text-dark'} me-2">
                                        <i class="fas fa-clock me-1"></i>${course.sks} SKS
                                    </span>
                                    ${status}
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small><i class="fas fa-users me-1"></i>Capacity: ${course.enrolled}/${course.capacity}</small>
                                <small>${capacityPercentage.toFixed(0)}% full</small>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar ${progressClass}" role="progressbar" 
                                     style="width: ${capacityPercentage}%"
                                     aria-valuenow="${capacityPercentage}" aria-valuemin="0" aria-valuemax="100">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            }).join('');
        }

        // Display enrolled courses
        function displayMyCourses(courses) {
            const myCourses = document.getElementById('myCourses');

            if (courses.length === 0) {
                myCourses.innerHTML = `
                <div class="text-center py-3">
                    <i class="fas fa-graduation-cap fa-2x text-muted mb-3"></i>
                    <p class="text-muted mb-0 small">No courses enrolled yet</p>
                </div>
            `;
                return;
            }

            myCourses.innerHTML = courses.map(course => `
            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                <div>
                    <h6 class="mb-1">${course.name}</h6>
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>${course.sks} SKS
                    </small>
                </div>
                <button class="btn btn-outline-danger btn-sm" onclick="unenrollCourse(${course.id})" 
                        title="Unenroll from this course">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `).join('');
        }

        // Toggle course selection
        window.toggleCourseSelection = function (courseId) {
            const course = availableCourses.find(c => c.id === courseId);
            if (!course) return;

            const isSelected = selectedCourses.includes(courseId);
            const currentSks = calculateTotalSks();

            if (isSelected) {
                selectedCourses = selectedCourses.filter(id => id !== courseId);
            } else {
                if (currentSks + course.sks > 24) {
                    showAlert('Cannot exceed 24 SKS limit', 'warning');
                    return;
                }
                selectedCourses.push(courseId);
            }

            displayCourses(availableCourses);
            updateSksDisplay();
            updateSubmitButton();
        }

        // Calculate total SKS
        function calculateTotalSks() {
            return selectedCourses.reduce((total, courseId) => {
                const course = availableCourses.find(c => c.id === courseId);
                return total + (course ? course.sks : 0);
            }, 0);
        }

        // Update SKS display
        function updateSksDisplay() {
            const totalSks = calculateTotalSks();
            document.getElementById('totalSks').textContent = totalSks;

            const sksCard = document.querySelector('#totalSks').closest('.card');
            if (totalSks > 24) {
                sksCard.className = 'card bg-danger text-white';
            } else {
                sksCard.className = 'card bg-primary text-white';
            }
        }

        // Update enrolled stats
        function updateEnrolledStats() {
            const totalCourses = enrolledCourses.length;
            const totalSks = enrolledCourses.reduce((sum, course) => sum + course.sks, 0);

            document.getElementById('enrolledCount').textContent = totalCourses;
            document.getElementById('enrolledSks').textContent = totalSks;
        }

        // Update submit button
        function updateSubmitButton() {
            const submitBtn = document.getElementById('submitEnroll');
            submitBtn.disabled = selectedCourses.length === 0;

            if (selectedCourses.length > 0) {
                submitBtn.innerHTML = `<i class="fas fa-check me-2"></i>Enroll ${selectedCourses.length} Course(s)`;
            } else {
                submitBtn.innerHTML = `<i class="fas fa-check me-2"></i>Enroll Courses`;
            }
        }

        // Submit enrollment
        function submitEnrollment() {
            if (selectedCourses.length === 0) return;

            const submitBtn = document.getElementById('submitEnroll');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
            submitBtn.disabled = true;

            setTimeout(() => {
                try {
                    // Get current data
                    const courses = JSON.parse(localStorage.getItem('courses'));
                    const enrollments = JSON.parse(localStorage.getItem('enrollments') || '[]');

                    // Update enrollments
                    selectedCourses.forEach(courseId => {
                        const course = courses.find(c => c.id === courseId);
                        if (course) {
                            // Add enrollment
                            enrollments.push({
                                userId: currentUserId,
                                courseId: course.id,
                                courseName: course.name,
                                courseSks: course.sks
                            });

                            // Update course enrollment count
                            course.enrolled += 1;
                        }
                    });

                    // Save to localStorage
                    localStorage.setItem('courses', JSON.stringify(courses));
                    localStorage.setItem('enrollments', JSON.stringify(enrollments));

                    // Update UI
                    selectedCourses = [];
                    loadAvailableCourses();
                    loadMyCourses();
                    updateSksDisplay();

                    showAlert('Successfully enrolled in selected courses!', 'success');
                } catch (error) {
                    showAlert('Error enrolling in courses', 'danger');
                } finally {
                    submitBtn.innerHTML = originalText;
                    updateSubmitButton();
                }
            }, 1000);
        }

        // Unenroll from course
        window.unenrollCourse = function (courseId) {
            if (!confirm('Are you sure you want to unenroll from this course?')) return;

            try {
                // Get current data
                const courses = JSON.parse(localStorage.getItem('courses'));
                const enrollments = JSON.parse(localStorage.getItem('enrollments') || '[]');

                // Remove enrollment
                const filteredEnrollments = enrollments.filter(e =>
                    !(e.userId === currentUserId && e.courseId === courseId)
                );

                // Update course enrollment count
                const course = courses.find(c => c.id === courseId);
                if (course && course.enrolled > 0) {
                    course.enrolled -= 1;
                }

                // Save to localStorage
                localStorage.setItem('courses', JSON.stringify(courses));
                localStorage.setItem('enrollments', JSON.stringify(filteredEnrollments));

                // Update UI
                loadAvailableCourses();
                loadMyCourses();

                showAlert('Successfully unenrolled from course', 'success');
            } catch (error) {
                showAlert('Error unenrolling from course', 'danger');
            }
        }

        // Filter courses
        function filterCourses() {
            const searchTerm = document.getElementById('searchCourse').value.toLowerCase();
            const sksFilter = document.getElementById('filterSks').value;

            let filtered = availableCourses.filter(course => {
                const matchesSearch = course.name.toLowerCase().includes(searchTerm) ||
                    (course.description && course.description.toLowerCase().includes(searchTerm));
                const matchesSks = !sksFilter || course.sks.toString() === sksFilter;

                return matchesSearch && matchesSks;
            });

            displayCourses(filtered);
        }

        // Refresh data
        function refreshData() {
            const refreshBtn = document.getElementById('refreshCourses');
            refreshBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';
            refreshBtn.disabled = true;

            setTimeout(() => {
                try {
                    loadAvailableCourses();
                    loadMyCourses();
                    showAlert('Data refreshed successfully', 'info');
                } catch (error) {
                    showAlert('Error refreshing data', 'danger');
                } finally {
                    refreshBtn.innerHTML = '<i class="fas fa-sync-alt me-2"></i>Refresh';
                    refreshBtn.disabled = false;
                }
            }, 500);
        }

        // Show alert message
        function showAlert(message, type = 'info') {
            const alertContainer = document.getElementById('alertContainer');
            const alert = document.createElement('div');
            alert.className = `alert alert-${type} alert-dismissible fade show`;
            alert.innerHTML = `
            <i class="fas fa-${getAlertIcon(type)} me-2"></i>${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

            alertContainer.appendChild(alert);

            // Auto remove after 5 seconds
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.remove();
                }
            }, 5000);
        }

        // Get alert icon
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