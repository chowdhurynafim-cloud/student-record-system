<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include 'db_connect.php';

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    if ($method === 'GET') {
        switch ($action) {
            case 'getStudents':
                $result = $conn->query("
                    SELECT s.*, d.DepartmentName 
                    FROM Students s 
                    LEFT JOIN Departments d ON s.DepartmentID = d.DepartmentID
                    ORDER BY s.StudentID
                ");
                $students = [];
                while ($row = $result->fetch_assoc()) {
                    $students[] = $row;
                }
                echo json_encode($students);
                break;

            case 'getCourses':
                $result = $conn->query("
                    SELECT c.*, d.DepartmentName 
                    FROM Courses c 
                    LEFT JOIN Departments d ON c.DepartmentID = d.DepartmentID
                    ORDER BY c.CourseID
                ");
                $courses = [];
                while ($row = $result->fetch_assoc()) {
                    $courses[] = $row;
                }
                echo json_encode($courses);
                break;

            case 'getInstructors':
                $result = $conn->query("
                    SELECT i.*, d.DepartmentName 
                    FROM Instructors i 
                    LEFT JOIN Departments d ON i.DepartmentID = d.DepartmentID
                    ORDER BY i.InstructorID
                ");
                $instructors = [];
                while ($row = $result->fetch_assoc()) {
                    $instructors[] = $row;
                }
                echo json_encode($instructors);
                break;

            case 'getEnrollments':
                $result = $conn->query("
                    SELECT e.*, 
                           s.FirstName, s.LastName,
                           c.CourseName,
                           i.FirstName AS InstructorFirstName, i.LastName AS InstructorLastName
                    FROM Enrollments e
                    LEFT JOIN Students s ON e.StudentID = s.StudentID
                    LEFT JOIN Courses c ON e.CourseID = c.CourseID
                    LEFT JOIN Instructors i ON e.InstructorID = i.InstructorID
                    ORDER BY e.EnrollmentID
                ");
                $enrollments = [];
                while ($row = $result->fetch_assoc()) {
                    $enrollments[] = $row;
                }
                echo json_encode($enrollments);
                break;

            case 'getDepartments':
                $result = $conn->query("SELECT * FROM Departments ORDER BY DepartmentName");
                $departments = [];
                while ($row = $result->fetch_assoc()) {
                    $departments[] = $row;
                }
                echo json_encode($departments);
                break;

            default:
                echo json_encode(["success" => false, "message" => "Invalid action"]);
        }
    } 
    elseif ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

        switch ($action) {
            case 'addStudent':
                $firstName = $input['firstName'] ?? $input['FirstName'] ?? '';
                $lastName = $input['lastName'] ?? $input['LastName'] ?? '';
                $email = $input['email'] ?? $input['Email'] ?? '';
                $dob = $input['dob'] ?? $input['DateOfBirth'] ?? '';
                $address = $input['address'] ?? $input['Address'] ?? '';
                $departmentID = $input['departmentID'] ?? $input['DepartmentID'] ?? 1;

                $stmt = $conn->prepare("INSERT INTO Students (FirstName, LastName, Email, DateOfBirth, Address, DepartmentID) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssssi", $firstName, $lastName, $email, $dob, $address, $departmentID);
                
                if ($stmt->execute()) {
                    $newStudentId = $conn->insert_id;
                    echo json_encode([
                        "success" => true, 
                        "message" => "Student added successfully!",
                        "StudentID" => $newStudentId,
                        "FirstName" => $firstName,
                        "LastName" => $lastName,
                        "Email" => $email,
                        "DateOfBirth" => $dob
                    ]);
                } else {
                    echo json_encode(["success" => false, "message" => "Error adding student: " . $stmt->error]);
                }
                break;

            case 'addCourse':
                $courseID = $input['courseID'] ?? $input['CourseID'] ?? '';
                $courseName = $input['courseName'] ?? $input['CourseName'] ?? '';
                $credits = $input['courseCredits'] ?? $input['Credits'] ?? 3;
                $departmentID = $input['departmentID'] ?? $input['DepartmentID'] ?? 1;

                $stmt = $conn->prepare("INSERT INTO Courses (CourseID, CourseName, Credits, DepartmentID) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssii", $courseID, $courseName, $credits, $departmentID);
                
                if ($stmt->execute()) {
                    echo json_encode([
                        "success" => true, 
                        "message" => "Course added successfully!",
                        "CourseID" => $courseID,
                        "CourseName" => $courseName,
                        "Credits" => $credits
                    ]);
                } else {
                    echo json_encode(["success" => false, "message" => "Error adding course: " . $stmt->error]);
                }
                break;

            case 'addInstructor':
                $firstName = $input['instFirstName'] ?? $input['FirstName'] ?? '';
                $lastName = $input['instLastName'] ?? $input['LastName'] ?? '';
                $email = $input['instEmail'] ?? $input['Email'] ?? '';
                $departmentID = $input['departmentID'] ?? $input['DepartmentID'] ?? 1;

                $stmt = $conn->prepare("INSERT INTO Instructors (FirstName, LastName, Email, DepartmentID) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("sssi", $firstName, $lastName, $email, $departmentID);
                
                if ($stmt->execute()) {
                    $newInstructorId = $conn->insert_id;
                    echo json_encode([
                        "success" => true, 
                        "message" => "Instructor added successfully!",
                        "InstructorID" => $newInstructorId,
                        "FirstName" => $firstName,
                        "LastName" => $lastName,
                        "Email" => $email
                    ]);
                } else {
                    echo json_encode(["success" => false, "message" => "Error adding instructor: " . $stmt->error]);
                }
                break;

            case 'addEnrollment':
                $studentID = $input['enrollStudent'] ?? $input['StudentID'] ?? '';
                $courseID = $input['enrollCourse'] ?? $input['CourseID'] ?? '';
                $semester = $input['enrollSemester'] ?? $input['Semester'] ?? '';
                $instructorID = $input['instructorID'] ?? 1; // Default to first instructor

                $stmt = $conn->prepare("INSERT INTO Enrollments (StudentID, CourseID, InstructorID, Semester) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("isis", $studentID, $courseID, $instructorID, $semester);
                
                if ($stmt->execute()) {
                    // Get the enrollment details for response
                    $result = $conn->query("
                        SELECT e.*, s.FirstName, s.LastName, c.CourseName 
                        FROM Enrollments e
                        JOIN Students s ON e.StudentID = s.StudentID
                        JOIN Courses c ON e.CourseID = c.CourseID
                        WHERE e.EnrollmentID = " . $conn->insert_id
                    );
                    $enrollment = $result->fetch_assoc();
                    
                    echo json_encode([
                        "success" => true, 
                        "message" => "Student enrolled successfully!",
                        "enrollment" => [
                            "studentName" => $enrollment['FirstName'] . ' ' . $enrollment['LastName'],
                            "courseName" => $enrollment['CourseName'],
                            "semester" => $enrollment['Semester'],
                            "grade" => $enrollment['Grade'] ?? 'N/A'
                        ]
                    ]);
                } else {
                    echo json_encode(["success" => false, "message" => "Error adding enrollment: " . $stmt->error]);
                }
                break;

            default:
                echo json_encode(["success" => false, "message" => "Invalid action"]);
        }
    } 
    else {
        echo json_encode(["success" => false, "message" => "Method not allowed"]);
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Server error: " . $e->getMessage()]);
}

$conn->close();
