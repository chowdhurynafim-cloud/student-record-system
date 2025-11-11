<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Record System</title>
    <!-- 1. Tailwind CSS (for styling) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- 2. Inter Font (for a clean look) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- 3. Icon Library (for UI icons) -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

    <style>
        /* Use the Inter font family */
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Style for the 'active' navigation link */
        .nav-link.active {
            background-color: #1d4ed8; /* A darker blue */
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        }
        /* Custom scrollbar for aesthetics */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }
    </style>
</head>
<body class="bg-gray-100 antialiased">

    <div class="flex h-screen overflow-hidden">
        <!-- STEP 1: NAVIGATION SIDEBAR -->
        <!-- This is the main navigation for the app. -->
        <nav class="w-64 bg-blue-700 text-white flex-shrink-0">
            <div class="p-6 flex items-center space-x-3">
                <ion-icon name="school" class="text-3xl"></ion-icon>
                <span class="text-xl font-bold">Student Records</span>
            </div>
            
            <ul class="flex flex-col space-y-2 p-4">
                <!-- Navigation links. The 'data-page' attribute is used by JavaScript to know which page to show. -->
                <li>
                    <a href="#" class="nav-link flex items-center space-x-3 p-3 rounded-lg hover:bg-blue-600 transition-colors" data-page="dashboard">
                        <ion-icon name="grid" class="text-xl"></ion-icon>
                        <span class="font-medium">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-link flex items-center space-x-3 p-3 rounded-lg hover:bg-blue-600 transition-colors" data-page="students">
                        <ion-icon name="people" class="text-xl"></ion-icon>
                        <span class="font-medium">Students</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-link flex items-center space-x-3 p-3 rounded-lg hover:bg-blue-600 transition-colors" data-page="courses">
                        <ion-icon name="book" class="text-xl"></ion-icon>
                        <span class="font-medium">Courses</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-link flex items-center space-x-3 p-3 rounded-lg hover:bg-blue-600 transition-colors" data-page="enrollments">
                        <ion-icon name="list" class="text-xl"></ion-icon>
                        <span class="font-medium">Enrollments</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-link flex items-center space-x-3 p-3 rounded-lg hover:bg-blue-600 transition-colors" data-page="instructors">
                        <ion-icon name="person" class="text-xl"></ion-icon>
                        <span class="font-medium">Instructors</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- STEP 2: MAIN CONTENT AREA -->
        <!-- This area holds all the different "pages". Only one is shown at a time. -->
        <main class="flex-1 overflow-y-auto p-8">
            <div class="max-w-7xl mx-auto">
                
                <!-- PAGE: Dashboard -->
                <section id="page-dashboard" class="page-content">
                    <h1 class="text-3xl font-bold text-gray-800 mb-6">Dashboard</h1>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Stat Card 1 -->
                        <div class="bg-white p-6 rounded-lg shadow-md flex items-center space-x-4">
                            <div class="p-3 bg-blue-100 rounded-full">
                                <ion-icon name="people" class="text-3xl text-blue-600"></ion-icon>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-500">Total Students</span>
                                <span id="stat-total-students" class="text-2xl font-bold text-gray-800 block">...</span>
                            </div>
                        </div>
                        <!-- Stat Card 2 -->
                        <div class="bg-white p-6 rounded-lg shadow-md flex items-center space-x-4">
                            <div class="p-3 bg-green-100 rounded-full">
                                <ion-icon name="book" class="text-3xl text-green-600"></ion-icon>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-500">Total Courses</span>
                                <span id="stat-total-courses" class="text-2xl font-bold text-gray-800 block">...</span>
                            </div>
                        </div>
                        <!-- Stat Card 3 -->
                        <div class="bg-white p-6 rounded-lg shadow-md flex items-center space-x-4">
                            <div class="p-3 bg-yellow-100 rounded-full">
                                <ion-icon name="person" class="text-3xl text-yellow-600"></ion-icon>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-500">Total Instructors</span>
                                <span id="stat-total-instructors" class="text-2xl font-bold text-gray-800 block">...</span>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Enrollments -->
                    <div class="mt-8 bg-white rounded-lg shadow-md overflow-hidden">
                        <h2 class="text-xl font-semibold p-6 border-b">Recent Enrollments</h2>
                        <div class="p-6">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semester</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                                    </tr>
                                </thead>
                                <tbody id="recentEnrollmentsBody" class="bg-white divide-y divide-gray-200">
                                    <tr><td colspan="4" class="px-6 py-4 text-center text-gray-500">Loading enrollments...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- PAGE: Students -->
                <section id="page-students" class="page-content hidden">
                    <h1 class="text-3xl font-bold text-gray-800 mb-6">Manage Students</h1>
                    
                    <!-- Add Student Form -->
                    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                        <h2 class="text-xl font-semibold mb-4">Add New Student</h2>
                        <form id="addStudentForm" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="firstName" class="block text-sm font-medium text-gray-700">First Name</label>
                                <input type="text" id="firstName" name="firstName" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>
                            <div>
                                <label for="lastName" class="block text-sm font-medium text-gray-700">Last Name</label>
                                <input type="text" id="lastName" name="lastName" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" id="email" name="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>
                            <div>
                                <label for="dob" class="block text-sm font-medium text-gray-700">Date of Birth</label>
                                <input type="date" id="dob" name="dob" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>
                            <div class="md:col-span-2">
                                <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                                <input type="text" id="address" name="address" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="department" class="block text-sm font-medium text-gray-700">Department</label>
                                <select id="department" name="departmentID" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="1">Computer Science</option>
                                    <option value="2">Electrical Engineering</option>
                                    <option value="3">Business Administration</option>
                                    <option value="4">Mathematics</option>
                                    <option value="5">Physics</option>
                                </select>
                            </div>
                            <div class="md:col-span-3 flex justify-end">
                                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Add Student
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Student List -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <h2 class="text-xl font-semibold p-6 border-b">Student List</h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student ID</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date of Birth</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="studentTableBody" class="bg-white divide-y divide-gray-200">
                                    <!-- Data will be loaded from the database by JavaScript -->
                                    <tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">Loading students...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- PAGE: Courses -->
                <section id="page-courses" class="page-content hidden">
                    <h1 class="text-3xl font-bold text-gray-800 mb-6">Manage Courses</h1>
                    
                    <!-- Add Course Form -->
                    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                        <h2 class="text-xl font-semibold mb-4">Add New Course</h2>
                        <form id="addCourseForm" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="courseID" class="block text-sm font-medium text-gray-700">Course ID (e.g., CS101)</label>
                                <input type="text" id="courseID" name="courseID" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>
                            <div>
                                <label for="courseName" class="block text-sm font-medium text-gray-700">Course Name</label>
                                <input type="text" id="courseName" name="courseName" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>
                            <div>
                                <label for="courseCredits" class="block text-sm font-medium text-gray-700">Credits</label>
                                <input type="number" id="courseCredits" name="courseCredits" min="1" max="6" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>
                            <div>
                                <label for="courseDepartment" class="block text-sm font-medium text-gray-700">Department</label>
                                <select id="courseDepartment" name="departmentID" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="1">Computer Science</option>
                                    <option value="2">Electrical Engineering</option>
                                    <option value="3">Business Administration</option>
                                    <option value="4">Mathematics</option>
                                    <option value="5">Physics</option>
                                </select>
                            </div>
                            <div class="md:col-span-3 flex justify-end">
                                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Add Course
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Course List -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <h2 class="text-xl font-semibold p-6 border-b">Course List</h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course ID</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Credits</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="courseTableBody" class="bg-white divide-y divide-gray-200">
                                    <!-- Data will be loaded from the database by JavaScript -->
                                    <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">Loading courses...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- PAGE: Enrollments -->
                <section id="page-enrollments" class="page-content hidden">
                    <h1 class="text-3xl font-bold text-gray-800 mb-6">Manage Enrollments</h1>

                    <!-- Enroll Student Form -->
                    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                        <h2 class="text-xl font-semibold mb-4">Enroll Student in Course</h2>
                        <form id="addEnrollmentForm" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="enrollStudent" class="block text-sm font-medium text-gray-700">Select Student</label>
                                <select id="enrollStudent" name="enrollStudent" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                    <option value="">Loading students...</option>
                                </select>
                            </div>
                            <div>
                                <label for="enrollCourse" class="block text-sm font-medium text-gray-700">Select Course</label>
                                <select id="enrollCourse" name="enrollCourse" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                    <option value="">Loading courses...</option>
                                </select>
                            </div>
                            <div>
                                <label for="enrollSemester" class="block text-sm font-medium text-gray-700">Semester</label>
                                <input type="text" id="enrollSemester" name="enrollSemester" placeholder="e.g., Fall 2024" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>
                            <div class="md:col-span-3 flex justify-end">
                                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Enroll Student
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Enrollment List -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <h2 class="text-xl font-semibold p-6 border-b">Current Enrollments</h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semester</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="enrollmentTableBody" class="bg-white divide-y divide-gray-200">
                                    <!-- Data will be loaded from the database by JavaScript -->
                                    <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">Loading enrollments...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- PAGE: Instructors -->
                <section id="page-instructors" class="page-content hidden">
                    <h1 class="text-3xl font-bold text-gray-800 mb-6">Manage Instructors</h1>
                    
                    <!-- Add Instructor Form -->
                    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                        <h2 class="text-xl font-semibold mb-4">Add New Instructor</h2>
                        <form id="addInstructorForm" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="instFirstName" class="block text-sm font-medium text-gray-700">First Name</label>
                                <input type="text" id="instFirstName" name="instFirstName" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>
                            <div>
                                <label for="instLastName" class="block text-sm font-medium text-gray-700">Last Name</label>
                                <input type="text" id="instLastName" name="instLastName" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>
                            <div>
                                <label for="instEmail" class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" id="instEmail" name="instEmail" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>
                            <div>
                                <label for="instDepartment" class="block text-sm font-medium text-gray-700">Department</label>
                                <select id="instDepartment" name="departmentID" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="1">Computer Science</option>
                                    <option value="2">Electrical Engineering</option>
                                    <option value="3">Business Administration</option>
                                    <option value="4">Mathematics</option>
                                    <option value="5">Physics</option>
                                </select>
                            </div>
                            <div class="md:col-span-3 flex justify-end">
                                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Add Instructor
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Instructor List -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <h2 class="text-xl font-semibold p-6 border-b">Instructor List</h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="instructorTableBody" class="bg-white divide-y divide-gray-200">
                                    <!-- Data will be loaded from the database by JavaScript -->
                                    <tr><td colspan="4" class="px-6 py-4 text-center text-gray-500">Loading instructors...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

            </div>
        </main>
    </div>

    <!-- STEP 3: JAVASCRIPT LOGIC -->
    <!-- This script handles the page navigation and form submissions. -->
    <script>
        // Define the API endpoint
        const API_URL = 'api.php';

        document.addEventListener('DOMContentLoaded', () => {
            const navLinks = document.querySelectorAll('.nav-link');
            const pageContents = document.querySelectorAll('.page-content');
            
            // --- Navigation Logic ---
            
            function showPage(pageId) {
                // Hide all pages
                pageContents.forEach(page => {
                    page.classList.add('hidden');
                });
                
                // Show the requested page
                const activePage = document.getElementById(`page-${pageId}`);
                if (activePage) {
                    activePage.classList.remove('hidden');
                }
                
                // Update the active state for nav links
                navLinks.forEach(link => {
                    if (link.dataset.page === pageId) {
                        link.classList.add('active');
                    } else {
                        link.classList.remove('active');
                    }
                });
            }
            
            // Add click event listeners to all nav links
            navLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault(); // Stop the link from changing the URL
                    const pageId = link.dataset.page;
                    showPage(pageId);
                });
            });
            
            // Show the dashboard page by default
            showPage('dashboard');

            // --- Data Loading Logic ---
            // Load all data from the database when the page loads
            loadAllData();

            
            // --- Form Handling Logic (Now connected to database) ---
            
            // 1. Add Student Form
            const addStudentForm = document.getElementById('addStudentForm');
            addStudentForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const formData = new FormData(addStudentForm);

                fetch(`${API_URL}?action=addStudent`, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        alert(data.message);
                        // Add the new student to the table
                        addStudentToTable(data);
                        // Update dropdowns
                        loadStudentsIntoSelect();
                        addStudentForm.reset();
                        // Update dashboard stat
                        updateDashboardStats();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => console.error('Network error:', error));
            });

            // 2. Add Course Form
            const addCourseForm = document.getElementById('addCourseForm');
            addCourseForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const formData = new FormData(addCourseForm);

                fetch(`${API_URL}?action=addCourse`, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        alert(data.message);
                        addCourseToTable(data);
                        // Update dropdowns
                        loadCoursesIntoSelect();
                        addCourseForm.reset();
                        // Update dashboard stat
                        updateDashboardStats();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => console.error('Network error:', error));
            });

            // 3. Add Enrollment Form
            const addEnrollmentForm = document.getElementById('addEnrollmentForm');
            addEnrollmentForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const formData = new FormData(addEnrollmentForm);

                fetch(`${API_URL}?action=addEnrollment`, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        alert(data.message);
                        addEnrollmentToTable(data.enrollment);
                        addEnrollmentForm.reset();
                        // Reload recent enrollments on dashboard
                        loadRecentEnrollments();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => console.error('Network error:', error));
            });

            // 4. Add Instructor Form
            const addInstructorForm = document.getElementById('addInstructorForm');
            addInstructorForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const formData = new FormData(addInstructorForm);

                fetch(`${API_URL}?action=addInstructor`, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        alert(data.message);
                        addInstructorToTable(data);
                        addInstructorForm.reset();
                        // Update dashboard stat
                        updateDashboardStats();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => console.error('Network error:', error));
            });

        }); // End of DOMContentLoaded

        // --- Helper Functions to Load Data ---

        function loadAllData() {
            loadStudents();
            loadCourses();
            loadInstructors();
            loadEnrollments();
            loadStudentsIntoSelect();
            loadCoursesIntoSelect();
            updateDashboardStats();
            loadRecentEnrollments();
        }

        function loadStudents() {
            const studentTableBody = document.getElementById('studentTableBody');
            fetch(`${API_URL}?action=getStudents`)
                .then(response => response.json())
                .then(data => {
                    studentTableBody.innerHTML = ''; // Clear loading message
                    data.forEach(student => {
                        addStudentToTable(student);
                    });
                })
                .catch(error => {
                    studentTableBody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-red-500">Error loading students</td></tr>';
                });
        }

        function loadCourses() {
            const courseTableBody = document.getElementById('courseTableBody');
            fetch(`${API_URL}?action=getCourses`)
                .then(response => response.json())
                .then(data => {
                    courseTableBody.innerHTML = ''; // Clear loading message
                    data.forEach(course => {
                        addCourseToTable(course);
                    });
                })
                .catch(error => {
                    courseTableBody.innerHTML = '<tr><td colspan="5" class="px-6 py-4 text-center text-red-500">Error loading courses</td></tr>';
                });
        }

        function loadInstructors() {
            const instructorTableBody = document.getElementById('instructorTableBody');
            fetch(`${API_URL}?action=getInstructors`)
                .then(response => response.json())
                .then(data => {
                    instructorTableBody.innerHTML = ''; // Clear loading message
                    data.forEach(instructor => {
                        addInstructorToTable(instructor);
                    });
                })
                .catch(error => {
                    instructorTableBody.innerHTML = '<tr><td colspan="4" class="px-6 py-4 text-center text-red-500">Error loading instructors</td></tr>';
                });
        }

        function loadEnrollments() {
            const enrollmentTableBody = document.getElementById('enrollmentTableBody');
            fetch(`${API_URL}?action=getEnrollments`)
                .then(response => response.json())
                .then(data => {
                    enrollmentTableBody.innerHTML = ''; // Clear loading message
                    data.forEach(enrollment => {
                        addEnrollmentToTable(enrollment);
                    });
                })
                .catch(error => {
                    enrollmentTableBody.innerHTML = '<tr><td colspan="5" class="px-6 py-4 text-center text-red-500">Error loading enrollments</td></tr>';
                });
        }

        function loadRecentEnrollments() {
            const recentEnrollmentsBody = document.getElementById('recentEnrollmentsBody');
            fetch(`${API_URL}?action=getEnrollments`)
                .then(response => response.json())
                .then(data => {
                    recentEnrollmentsBody.innerHTML = ''; // Clear loading message
                    // Show only last 5 enrollments
                    const recentEnrollments = data.slice(-5);
                    recentEnrollments.forEach(enrollment => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="px-6 py-4 whitespace-nowrap">${enrollment.FirstName} ${enrollment.LastName}</td>
                            <td class="px-6 py-4 whitespace-nowrap">${enrollment.CourseName}</td>
                            <td class="px-6 py-4 whitespace-nowrap">${enrollment.Semester}</td>
                            <td class="px-6 py-4 whitespace-nowrap">${enrollment.Grade || 'N/A'}</td>
                        `;
                        recentEnrollmentsBody.appendChild(row);
                    });
                });
        }

        // --- Helper Functions to Populate Dropdowns ---

        function loadStudentsIntoSelect() {
            const select = document.getElementById('enrollStudent');
            select.innerHTML = '<option value="">Choose a student...</option>'; // Reset
            fetch(`${API_URL}?action=getStudents`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(student => {
                        const option = document.createElement('option');
                        option.value = student.StudentID;
                        option.textContent = `${student.FirstName} ${student.LastName} (${student.StudentID})`;
                        select.appendChild(option);
                    });
                });
        }

        function loadCoursesIntoSelect() {
            const select = document.getElementById('enrollCourse');
            select.innerHTML = '<option value="">Choose a course...</option>'; // Reset
            fetch(`${API_URL}?action=getCourses`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(course => {
                        const option = document.createElement('option');
                        option.value = course.CourseID;
                        option.textContent = `${course.CourseName} (${course.CourseID})`;
                        select.appendChild(option);
                    });
                });
        }

        // --- Helper Functions to Add Rows to Tables ---

        function addStudentToTable(student) {
            const studentTableBody = document.getElementById('studentTableBody');
            const newRow = document.createElement('tr');
            newRow.id = `student-${student.StudentID}`;
            newRow.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap">${student.StudentID}</td>
                <td class="px-6 py-4 whitespace-nowrap">${student.FirstName} ${student.LastName}</td>
                <td class="px-6 py-4 whitespace-nowrap">${student.Email}</td>
                <td class="px-6 py-4 whitespace-nowrap">${student.DateOfBirth}</td>
                <td class="px-6 py-4 whitespace-nowrap">${student.DepartmentName || 'N/A'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button onclick="editStudent(${student.StudentID})" class="text-blue-600 hover:text-blue-900">Edit</button>
                    <button onclick="deleteStudent(${student.StudentID})" class="text-red-600 hover:text-red-900 ml-4">Delete</button>
                </td>
            `;
            studentTableBody.appendChild(newRow);
        }

        function addCourseToTable(course) {
            const courseTableBody = document.getElementById('courseTableBody');
            const newRow = document.createElement('tr');
            newRow.id = `course-${course.CourseID}`;
            newRow.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap">${course.CourseID}</td>
                <td class="px-6 py-4 whitespace-nowrap">${course.CourseName}</td>
                <td class="px-6 py-4 whitespace-nowrap">${course.Credits}</td>
                <td class="px-6 py-4 whitespace-nowrap">${course.DepartmentName || 'N/A'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button onclick="editCourse('${course.CourseID}')" class="text-blue-600 hover:text-blue-900">Edit</button>
                    <button onclick="deleteCourse('${course.CourseID}')" class="text-red-600 hover:text-red-900 ml-4">Delete</button>
                </td>
            `;
            courseTableBody.appendChild(newRow);
        }

        function addInstructorToTable(instructor) {
            const instructorTableBody = document.getElementById('instructorTableBody');
            const newRow = document.createElement('tr');
            newRow.id = `instructor-${instructor.InstructorID}`;
            newRow.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap">${instructor.FirstName} ${instructor.LastName}</td>
                <td class="px-6 py-4 whitespace-nowrap">${instructor.Email}</td>
                <td class="px-6 py-4 whitespace-nowrap">${instructor.DepartmentName || 'N/A'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button onclick="editInstructor(${instructor.InstructorID})" class="text-blue-600 hover:text-blue-900">Edit</button>
                    <button onclick="deleteInstructor(${instructor.InstructorID})" class="text-red-600 hover:text-red-900 ml-4">Delete</button>
                </td>
            `;
            instructorTableBody.appendChild(newRow);
        }

        function addEnrollmentToTable(enrollment) {
            const enrollmentTableBody = document.getElementById('enrollmentTableBody');
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap">${enrollment.FirstName} ${enrollment.LastName}</td>
                <td class="px-6 py-4 whitespace-nowrap">${enrollment.CourseName}</td>
                <td class="px-6 py-4 whitespace-nowrap">${enrollment.Semester}</td>
                <td class="px-6 py-4 whitespace-nowrap">${enrollment.Grade || 'N/A'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button onclick="editGrade(${enrollment.EnrollmentID})" class="text-blue-600 hover:text-blue-900">Edit Grade</button>
                </td>
            `;
            enrollmentTableBody.appendChild(newRow);
        }

        // --- Dashboard Stats ---
        function updateDashboardStats() {
            fetch(`${API_URL}?action=getStudents`)
                .then(res => res.json())
                .then(data => { 
                    document.getElementById('stat-total-students').textContent = data.length; 
                })
                .catch(error => {
                    document.getElementById('stat-total-students').textContent = 'Error';
                });
            
            fetch(`${API_URL}?action=getCourses`)
                .then(res => res.json())
                .then(data => { 
                    document.getElementById('stat-total-courses').textContent = data.length; 
                })
                .catch(error => {
                    document.getElementById('stat-total-courses').textContent = 'Error';
                });

            fetch(`${API_URL}?action=getInstructors`)
                .then(res => res.json())
                .then(data => { 
                    document.getElementById('stat-total-instructors').textContent = data.length; 
                })
                .catch(error => {
                    document.getElementById('stat-total-instructors').textContent = 'Error';
                });
        }

        // --- Placeholder functions for edit/delete operations ---
        function editStudent(studentId) {
            alert('Edit student ' + studentId + ' - This functionality can be implemented');
        }

        function deleteStudent(studentId) {
            if (confirm('Are you sure you want to delete this student?')) {
                alert('Delete student ' + studentId + ' - This functionality can be implemented');
            }
        }

        function editCourse(courseId) {
            alert('Edit course ' + courseId + ' - This functionality can be implemented');
        }

        function deleteCourse(courseId) {
            if (confirm('Are you sure you want to delete this course?')) {
                alert('Delete course ' + courseId + ' - This functionality can be implemented');
            }
        }

        function editInstructor(instructorId) {
            alert('Edit instructor ' + instructorId + ' - This functionality can be implemented');
        }

        function deleteInstructor(instructorId) {
            if (confirm('Are you sure you want to delete this instructor?')) {
                alert('Delete instructor ' + instructorId + ' - This functionality can be implemented');
            }
        }

        function editGrade(enrollmentId) {
            alert('Edit grade for enrollment ' + enrollmentId + ' - This functionality can be implemented');
        }

    </script>
</body>
</html>