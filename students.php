<?php
header('Content-Type: application/json');
require 'config.php';

// Helper: make user input safe for SQL
function clean($conn, $key) {
    return $conn->real_escape_string(trim($_POST[$key] ?? ''));
}

// CREATE
function createStudent($conn) {
    $fullname       = clean($conn, 'fullname');
    $email          = clean($conn, 'email');
    $place_of_birth = clean($conn, 'place_of_birth');
    $gender         = clean($conn, 'gender');
    $faculty        = clean($conn, 'faculty');
    $comment        = clean($conn, 'comment');

    if ($fullname == '' || $email == '') {
        return ['status' => false, 'message' => 'Fullname and email are required'];
    }

    $check = $conn->query("SELECT id FROM students WHERE email = '$email'");
    if ($check->num_rows > 0) {
        return ['status' => false, 'message' => 'Email already exists'];
    }

    $sql = "INSERT INTO students
            (fullname, email, place_of_birth, gender, faculty, comment)
            VALUES ('$fullname', '$email', '$place_of_birth',
                    '$gender', '$faculty', '$comment')";

    if ($conn->query($sql)) {
        return ['status' => true, 'message' => 'Student registered successfully',
                'data' => ['id' => $conn->insert_id]];
    }
    return ['status' => false, 'message' => 'Registration failed'];
}

// READ ALL
function readAll($conn) {
    $sql = "SELECT id, fullname, email, place_of_birth, gender, faculty, comment
            FROM students ORDER BY id DESC";
    $result = $conn->query($sql);

    $students = [];
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
    return ['status'  => true,
            'message' => $result->num_rows . ' students found',
            'data'    => $students];
}

// READ ONE
function readOne($conn) {
    $id = (int) ($_POST['id'] ?? 0);

    $sql = "SELECT id, fullname, email, place_of_birth, gender, faculty, comment
            FROM students WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows == 0) {
        return ['status' => false, 'message' => 'Student not found'];
    }
    return ['status'  => true,
            'message' => 'Student found',
            'data'    => $result->fetch_assoc()];
}

// UPDATE
function updateStudent($conn) {
    $id             = (int) ($_POST['id'] ?? 0);
    $fullname       = clean($conn, 'fullname');
    $email          = clean($conn, 'email');
    $place_of_birth = clean($conn, 'place_of_birth');
    $gender         = clean($conn, 'gender');
    $faculty        = clean($conn, 'faculty');
    $comment        = clean($conn, 'comment');

    if ($id == 0 || $fullname == '' || $email == '') {
        return ['status' => false, 'message' => 'ID, fullname and email are required'];
    }

    $check = $conn->query("SELECT id FROM students
                           WHERE email = '$email' AND id != $id");
    if ($check->num_rows > 0) {
        return ['status' => false, 'message' => 'Email already used by another student'];
    }

    $sql = "UPDATE students SET fullname = '$fullname', email = '$email',
            place_of_birth = '$place_of_birth', gender = '$gender',
            faculty = '$faculty', comment = '$comment' WHERE id = $id";

    if ($conn->query($sql)) {
        return ['status' => true, 'message' => 'Student updated successfully'];
    }
    return ['status' => false, 'message' => 'Update failed'];
}

// DELETE
function deleteStudent($conn) {
    $id = (int) ($_POST['id'] ?? 0);

    $result = $conn->query("SELECT id FROM students WHERE id = $id");
    if ($result->num_rows == 0) {
        return ['status' => false, 'message' => 'Student not found'];
    }

    $sql = "DELETE FROM students WHERE id = $id";
    if ($conn->query($sql)) {
        return ['status' => true, 'message' => 'Student deleted successfully'];
    }
    return ['status' => false, 'message' => 'Delete failed'];
}

// Call the requested function
$action  = $_POST['action'] ?? '';
$allowed = ['createStudent', 'readAll', 'readOne',
            'updateStudent', 'deleteStudent'];

if (in_array($action, $allowed)) {
    $response = $action($conn);
} else {
    $response = ['status' => false, 'message' => 'Invalid action'];
}

echo json_encode($response);
$conn->close();