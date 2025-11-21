<?php
include "connection.php";
$subject = htmlspecialchars($_GET['subject']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Quiz</title>
  <link rel="stylesheet" href="quiz.css" />
</head>
<body>
  <main>
    <div class="container">
      <section class="quiz-section">
        <div class="quiz-box">
          <h1>CS QUIZ HUB</h1>
          <div class="quiz-header">
            <span id="quiz-topic"><?php echo $subject; ?></span>
            <span class="header-score">Score: 0 / 0</span>
          </div>
          <h2 class="question-text"></h2>
          <div class="option-list"></div>
          <div class="quiz-footer">
            <span class="question-total">0 of 0 Questions</span>
            <button class="next-btn" disabled>Next</button>
          </div>
        </div>
        <div class="result-box">
          <h2>Quiz Result!</h2>
          <div class="percentage-container">
            <div class="circular-progress">
              <span class="progress-value">0%</span>
            </div>
            <span class="score-text">Your Score 0 out of 0</span>
          </div>
          <div class="buttons">
            <button class="goHome-btn">
              <a href="user.php">Go To Home</a>
            </button>
          </div>
        </div>
      </section>
    </div>
  </main>

  <script src="questionn.js"></script>
</body>
</html>
