<?php
include "connection.php";

if (!isset($_SESSION['Email'])) {
    echo "User not logged in.";
    exit;
}

$email = $_SESSION['Email'];
echo $email;
$score = isset($_POST['score']) ? intval($_POST['score']) : 0;
$total = isset($_POST['total']) ? intval($_POST['total']) : 0;
$subject = $_POST['subject'] ?? '';
$courseid = $_POST['courseid'] ?? '';

// Basic validation
if ($score < 0 || $total <= 0 || empty($subject) || empty($courseid)) {
    echo "Invalid input data.";
    exit;
}

// Get subject id from subject name
$stmt = $conn->prepare("SELECT sub_id FROM subject WHERE subject = ? and courseId= ? ");
$stmt->bind_param("si", $subject, $courseid);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Subject not found.";
    exit;
}

$row = $result->fetch_assoc();
$subid = $row['sub_id'];

// Insert score
$stmt = $conn->prepare("INSERT INTO score (courseId, total, score, email, sub_id) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("siisi", $courseid, $total, $score, $email, $subid);

if ($stmt->execute()) {
    echo "Score saved successfully.";
} else {
    echo "Failed to save score: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

