<?php
include "connection.php";
if (isset($_GET['subject']) && isset($_GET['course'])){
    $subject = htmlspecialchars($_GET['subject']);
    $course = htmlspecialchars($_GET['course']);
    $courseid= htmlspecialchars($_GET['courseid']);
    $levelid= "SELECT level_id from level where level_name='$course' ";
    $result= $conn->query($levelid);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $levelid = $row['level_id'];
    }
    $subjectid= "SELECT sub_id from subject where subject='$subject' AND courseId='$courseid' ";
    $result= $conn->query($subjectid);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $subjectid = $row['sub_id'];
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>view</title>
    <link rel="stylesheet" href="view.css">
</head>
<body>
<div class="container">
        <div class="card-header">
            <h2><?php echo $subject; ?></h2>
            <a href="manage.php?course=<?php echo urlencode($course);?>" class="active">Go back</a>
        </div>
        <div class="card-body">
            <table class="table">
                <thead class="table-head">
                    <tr>
                        
                            <th>s.no</th>
                            <th>Question</th>
                            <th>Option A</th>
                            <th>Option B</th>
                            <th>Option C</th>
                            <th>Option D</th>
                            <th>Answer</th>

                    </tr>
                </thead>
                <tbody class="table-body">
                    <?php 
                        $query= "SELECT ques_text, option_A, option_B, option_C, option_D, answer from question where subjectId='$subjectid' AND levelId='$levelid' ";
                        $query_run=mysqli_query($conn, $query);
                        if(mysqli_num_rows($query_run)>0){
                            $cnt = 1;
                            foreach($query_run as $question){
                            ?>
                            <tr>
                            <td><?php echo $cnt; ?></td>
                            <td><?php echo $question['ques_text']?></td>
                            <td><?php echo $question['option_A']?></td>
                            <td><?php echo $question['option_B']?></td>
                            <td><?php echo $question['option_C']?></td>
                            <td><?php echo $question['option_D']?></td>
                            <td><?php echo $question['answer']?></td>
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
    header(location: "login.html");
}