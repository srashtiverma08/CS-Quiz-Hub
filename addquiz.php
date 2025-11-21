<?php
include 'connection.php';

if (isset($_GET['course'])) {
    $course = htmlspecialchars($_GET['course']);

    // Get courseid from coursename
    $courseQuery = mysqli_query($conn, "SELECT course_id FROM course WHERE name = '$course'");
    $courseRow = mysqli_fetch_assoc($courseQuery);
    $courseid = $courseRow['course_id'];
    $levelQuery = mysqli_query($conn, "SELECT level_id FROM level WHERE level_name = '$course'");
    $levelRow = mysqli_fetch_assoc($levelQuery);

    if ($levelRow) {
        $levelid = $levelRow['level_id'];
    } else {
    die("Level ID not found for course: $course");
    }


    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $subjectid = $_POST['sub'];
        $questext = $_POST['ques'];
        $optionA = $_POST['optionA'];
        $optionB = $_POST['optionB'];
        $optionC = $_POST['optionC'];
        $optionD = $_POST['optionD'];
        $answer = $_POST['answer'];
        //$levelid = $_POST['$levelid']; // Comes from dropdown

        // Prepare and execute insert query
        $stmt = $conn->prepare("INSERT INTO question (ques_text, option_A, option_B, option_C, option_D, answer, subjectId, levelId) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssii", $questext, $optionA, $optionB, $optionC, $optionD, $answer, $subjectid, $levelid);

        if ($stmt->execute()) {
            echo "<script>alert('Question added successfully!');</script>";
        } else {
            echo "Error: " . $stmt->error;
        }
    }

    // Get subjects for this course
    $subjectQuery = mysqli_query($conn, "SELECT sub_id, subject FROM subject WHERE courseId = '$courseid'");
} else {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>addquiz</title>
    <link rel="stylesheet" href="addquiz.css">
</head>
<body>
    <div class="container">
        <div class="card-header">
            <h2><?php echo $course;?></h2>
            <a href="manage.php?course=<?php echo urlencode($course);?>" class="active">Go back</a>
        </div>
        <div class="card-body">
            <form action="" method="POST">
                <div class="card">
                    <label for="sub">subject</label>
                    <select name="sub" id="sub">
                        <option value="" class="sub" disabled selected hidden required ></option>
                        <?php
                        while ($row = mysqli_fetch_assoc($subjectQuery)) { ?>
                            <option value="<?php echo $row['sub_id']; ?>"><?php echo $row['subject']; ?></option>
                            <?php } ?>
                    </select>
                </div>
                <div class="card">
                    <label for="question">Question</label>
                    <input type="text" name="ques" required>
                </div>
                <div class="card">
                    <label for="optionA">option A</label>
                    <input type="text" name="optionA"  required>
                </div>
                <div class="card">
                    <label for="optionB">option B</label>
                    <input type="text" name="optionB" required>
                </div>
                <div class="card">
                    <label for="optionC">option C</label>
                    <input type="text" name="optionC" required>
                </div>
                <div class="card">
                    <label for="optionD">option D</label>
                    <input type="text" name="optionD" required>
                </div>
                <div class="card">
                    <label for="answer">Answer</label>
                    <input type="text" name="answer" required>
                </div>
                <div class="card">
                    <button type="submit" class="add">Add</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
