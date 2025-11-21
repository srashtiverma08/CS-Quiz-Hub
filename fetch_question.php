<?php
header('Content-Type: application/json');
error_reporting(0); // Hides PHP warnings that break JSON
include 'connection.php';

$subject = isset($_GET['subject']) ? $_GET['subject'] : '';
$course = isset($_GET['course']) ? $_GET['course'] : '';
$courseid = isset($_GET['courseid']) ? intval($_GET['courseid']) : 0;

if (!$subject || !$course || !$courseid) {
    echo json_encode(["error" => "Missing required parameters"]);
    exit;
}

// Get level_id from course name
$stmtLevel = $conn->prepare("SELECT level_id FROM level WHERE level_name = ?");
$stmtLevel->bind_param("s", $course);
$stmtLevel->execute();
$resultLevel = $stmtLevel->get_result();
if ($resultLevel->num_rows === 0) {
    echo json_encode(["error" => "Level not found"]);
    exit;
}
$levelRow = $resultLevel->fetch_assoc();
$levelid = $levelRow['level_id'];

// Get subject_id from subject name and courseid
$stmtSub = $conn->prepare("SELECT sub_id FROM subject WHERE subject = ? AND courseId = ?");
$stmtSub->bind_param("si", $subject, $courseid);
$stmtSub->execute();
$resultSub = $stmtSub->get_result();
if ($resultSub->num_rows === 0) {
    echo json_encode(["error" => "Subject not found"]);
    exit;
}
$subRow = $resultSub->fetch_assoc();
$subjectid = $subRow['sub_id'];

// Now fetch questions
$stmt = $conn->prepare("SELECT ques_text, answer, option_A, option_B, option_C, option_D FROM question WHERE subjectid = ? AND levelId = ? LIMIT 5");
$stmt->bind_param("ii", $subjectid, $levelid);
$stmt->execute();
$result = $stmt->get_result();

$questions = [];
$numb = 1;
while ($row = $result->fetch_assoc()) {
    $questions[] = [
        "numb" => $numb++,
        "question" => $row['ques_text'],
        "answer" => $row['answer'],
        "options" => [
            "A. " . $row['option_A'],
            "B. " . $row['option_B'],
            "C. " . $row['option_C'],
            "D. " . $row['option_D']
        ]
    ];
}

echo json_encode($questions);
exit;
?>




