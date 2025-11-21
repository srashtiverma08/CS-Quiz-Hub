<?php
include 'connection.php';

if (!isset($_SESSION['Email'])) {
    header("Location: login.php");
    exit;
}

$emailid = $_SESSION['Email'];
$course = $_SESSION['user'] ?? '';

// Get course id from course name
$courseid = '';
$sql_course = "SELECT course_id FROM course WHERE name = ?";
$stmt_course = $conn->prepare($sql_course);
$stmt_course->bind_param("s", $course);
$stmt_course->execute();
$stmt_course->bind_result($courseid);
$stmt_course->fetch();
$stmt_course->close();

if (!$courseid) {
    echo "Course not found.";
    exit;
}

// Fetch subjects with score and total from score table
$query = "
    SELECT 
        s.sub_id, 
        s.subject, 
        sc.score,
        sc.total
    FROM subject s
    LEFT JOIN score sc
      ON sc.sub_id = s.sub_id
     AND sc.courseId = ?
     AND sc.email = ?
    WHERE s.courseId = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("sss", $courseid, $emailid, $courseid);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>User Dashboard</title>
    <link rel="stylesheet" href="user.css?v=1.1" />
</head>
<body>
<header>
    <h2 class="logo"><?php echo htmlspecialchars($_SESSION['name']) . ' ' . htmlspecialchars($course); ?></h2>
    <ul class="nav">
        <li><a href="#">Home</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</header>

<main class="main">
    <div class="container">
        <table>
            <thead>
                <tr class="tablehead">
                    <th>No</th>
                    <th>Subject name</th>
                    <th>Start</th>
                    <th>Score</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $cnt = 1;
                while ($row = $result->fetch_assoc()) {
                    $subject = $row['subject'];
                    $score = $row['score'];
                    $total = $row['total'];
                    $subid = $row['sub_id'];
                    ?>
                    <tr>
                        <td><?php echo $cnt; ?></td>
                        <td><?php echo htmlspecialchars($subject); ?></td>
                        <td>
                            <?php if ($score !== null): ?>
                                <button class="start-btnn" disabled >Attempted</button>
                            <?php else: ?>
                                <a href="#"
                                   class="start-btn"
                                   data-subject="<?php echo htmlspecialchars($subject); ?>"
                                   data-course="<?php echo htmlspecialchars($course); ?>"
                                   data-courseid="<?php echo htmlspecialchars($courseid); ?>"
                                   data-subid="<?php echo htmlspecialchars($subid); ?>">
                                   Start Quiz
                                </a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php 
                            if ($score !== null && $total !== null && $total > 0) {
                                echo "{$score} / {$total}";
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                    </tr>
                    <?php
                    $cnt++;
                }
                $stmt->close();
                ?>
            </tbody>
        </table>
    </div>

    <div class="popup-info">
        <h2>Quiz Guide</h2> 
        <span class="info">1. Read each question carefully.   </span>
        <span class="info">2. Choose the best answer.</span>
        <span class="info">3. Complete all questions to finish the quiz.</span>
        <span class="info">4. Your score will be saved after completion.</span>
        <div class="btn-group">
            <button class="info-btn">Exit quiz</button>
            <a href="#" class="info-btn continue-btn">Continue</a>
        </div>
    </div>
</main>

<script>
    const startBtns = document.querySelectorAll('.start-btn');
    const popupInfo = document.querySelector('.popup-info');
    const exitBtn = document.querySelector('.info-btn');
    const continueBtn = document.querySelector('.continue-btn');

    startBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();

            if (btn.tagName.toLowerCase() !== 'a') return;

            const subject = btn.getAttribute('data-subject');
            const course = btn.getAttribute('data-course');
            const courseid = btn.getAttribute('data-courseid');
            const subid = btn.getAttribute('data-subid');

            continueBtn.href = `quiz.php?subject=${encodeURIComponent(subject)}&course=${encodeURIComponent(course)}&courseid=${encodeURIComponent(courseid)}&subid=${encodeURIComponent(subid)}`;

            popupInfo.classList.add('active');
        });
    });

    exitBtn.onclick = () => {
        popupInfo.classList.remove('active');
    }
</script>
</body>
</html>
