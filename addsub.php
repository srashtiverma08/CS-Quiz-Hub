<?php
include 'connection.php';
if (isset($_GET['course'])) {
    $course = htmlspecialchars($_GET['course']); // basic security
    $courseid= "SELECT course_id from course where name='$course' ";
    $result= $conn->query($courseid);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $courseid = $row['course_id'];
    }
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $subject = $_POST['subject'];

        // Prepare and execute insert query
        $stmt = $conn->prepare("INSERT INTO subject (subject, courseId ) VALUES (?, ?)");
        $stmt->bind_param("si", $subject, $courseid);

        if ($stmt->execute()) { 
            header("Location: manage.php?course=" . urlencode($course));
            exit();
            echo "<script>alert('subject added successfully');</script>";
        } else {
            echo "Error: " . $stmt->error;
        }
    }

} ?>  
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="addsub.css">
</head>
<body>
    <div class="container">
    <div class="card-header">
            <h2><?php echo $course;?></h2>
            <a href="manage.php?course=<?php echo urlencode($course);?>" class="active">Go back</a>
        </div>
        <div class="card-body">
            <form action="#" method="POST">
                <div class="card">
                    <label for="subject">Add suject</label>
                    <input type="text" name="subject">
                </div>
                <div class="card">
                    <button type="submit" class="add">Add</button>
                </div>
            </form>
        </div>
    </div>
    </div>
</body>
</html>