<?php
include "connection.php";
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $courseid = $_POST['courseid'];        // entered manually
    $coursename = strtoupper($_POST['coursename']);   // Convert to uppercase for consistency

    // Map coursename to levelid
    $course_map = [
        'BCA' => 1,
        'BTECH' => 2,
        'MCA' => 3,
    ];

    if (array_key_exists($coursename, $course_map)) {
        $levelid = $course_map[$coursename];
    } else {
        die('Invalid coursename.');
    }

    // Prepared statement to insert into database (prevents SQL injection)
    $stmt = $conn->prepare("INSERT INTO course(course_id, name) 
                            VALUES (?, ?)");
    $stmt->bind_param("is", $courseid, $coursename);

    $stmt1 = $conn->prepare("INSERT INTO level(level_id, level_name) VALUES (?, ?)");
    $stmt1->bind_param("is", $levelid, $coursename);
    if ($stmt1->execute()) {
        echo "Level inserted successfully.<br>";
    } 
    if ($stmt->execute()) {
        echo "New course inserted successfully!";
        header("location:admin.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement and connection
    $stmt->close();
    mysqli_close($conn);
}
?>