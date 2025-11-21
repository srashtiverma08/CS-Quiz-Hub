<?php
include 'connection.php';
$emailid=$_SESSION['Email'];
if(isset($emailid)) {?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin</title>
    <link rel="stylesheet" href="admin.css?v=1.1">
    <style>
    
</style>
</head>
<body>
    <header>
        <h2 class="logo">CS Quiz HUB
        <ul class="nav">
            <li><a href="#" class="">Home</a></li>
            <li><a href="logout.php">logout</a></li>
        </ul>
        </h2>
    </header>
    <main>
        <aside class="aside">
            <button onclick="showContent('home') " >Home</button>
            <button onclick="showContent('courses')">Courses</button>
            
        </aside>  
        <div id="home" class="content active">
        <?php 
        $query= "SELECT * FROM course";
        $query_run=mysqli_query($conn, $query);
        if(mysqli_num_rows($query_run)>0){
            foreach($query_run as $course){
            ?>
            <div class="container">
                <h1 class="course"><?php  echo $course['name']; ?> </h1>
                <p class="para">Upload quiz for various subjects like C, web dev, python, etc</p>
                <a href="manage.php?course=<?php echo urlencode($course['name']); ?>" class="manage" >Manage</a>
            </div>
            <?php
            } 
        } ?>
        </div>
        <div id="courses" class="content">
            <form action="course.php" class="form" method="post">
                <input type="text" placeholder="courseid" name="courseid">
                <input type="text" placeholder="course" name="coursename">
                <button type="submit">add course</button>
            </form>
        </div>
        
    </main>
    <script src="admin.js"></script>
</body>
</html>
<?php } 
else{
        header("Location:login.php");
 }?>
 