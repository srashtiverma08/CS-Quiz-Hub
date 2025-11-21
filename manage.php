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
  ?>  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>manage</title>
    <link rel="stylesheet" href="manage.css">
</head>
<body>
    <div class="container">
        <div class="card-header">
            <h2><?php echo $course; ?></h2>
            <a href="addquiz.php?course=<?php echo urlencode($course);?>">Add Quiz</a>
            <a href="addsub.php?course=<?php echo urlencode($course);?>">Add subject</a>
            <a href="admin.php" class="active">Go back</a>
        </div>
        <div class="card-body">
            <table class="table">
                <thead class="table-head">
                    <tr>
                        
                            <th>s.no</th>
                            <th>Subject</th>
                            <th>Action</th>

                    </tr>
                </thead>
                <tbody class="table-body">
                    <?php 
                        $query= "SELECT subject from subject where courseId='$courseid' ";
                        $query_run=mysqli_query($conn, $query);
                        if(mysqli_num_rows($query_run)>0){
                            $cnt = 1;
                            foreach($query_run as $subject){
                            ?>
                            <tr>
                            <td><?php echo $cnt; ?></td>
                            <td><?php echo $subject['subject']?></td>
                            <td>
                            <a href="view.php?subject=<?php echo urlencode($subject['subject']); ?>&course=<?php echo urlencode($course); ?>&courseid=<?php echo urldecode($courseid); ?>">view</a>
                            </td>
                        </tr>
                        <?php $cnt++;
                            }
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
<?php }
else{
    header("location: login.html");
}