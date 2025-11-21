const quizBox = document.querySelector(".quiz-box");
const resultBox = document.querySelector(".result-box");
const tryAgainBtn = document.querySelector(".tryAgain-btn");
const nextBtn = document.querySelector(".next-btn");
const questionText = document.querySelector(".question-text");
const optionList = document.querySelector(".option-list");
const questionTotal = document.querySelector(".question-total");
const headerScoreText = document.querySelector(".header-score");
const quizTopic = document.getElementById("quiz-topic");

let questions = [];
let questionCount = 0;
let questionNumb = 1;
let userScore = 0;

// Get parameters from URL (example: quiz.html?subject=WebTech&course=BTech&courseid=1)
const params = new URLSearchParams(window.location.search);
const subject = params.get("subject");
const course = params.get("course");
const courseid = params.get("courseid");

if (!subject || !course || !courseid) {
  alert("Missing subjectid or levelid in URL");
  throw new Error("Missing subjectid or levelid in URL");
}

fetch(`fetch_question.php?subject=${encodeURIComponent(subject)}&course=${encodeURIComponent(course)}&courseid=${encodeURIComponent(courseid)}`)
  .then(res => res.text())
  .then(text => {
    try {
      const data = JSON.parse(text);
      if (data.error) {
        alert(data.error);
        return;
      }
      if (!Array.isArray(data) || data.length === 0) {
        alert("No questions found for the selected criteria.");
        return;
      }
      questions = data;
      initQuiz();
      quizBox.classList.add("active");
    } catch (err) {
      console.error("Invalid JSON:", err);
      console.error("Server said:", text);
      alert("Server returned invalid response. Check console.");
    }
  })
  .catch((err) => {
    console.error("Fetch error:", err);
    alert("Network error. Check connection or PHP errors.");
  });



function initQuiz() {
  questionCount = 0;
  questionNumb = 1;
  userScore = 0;
  headerScore();
  questionCounter(questionNumb);
  showQuestions(questionCount);
  nextBtn.disabled = true;
  resultBox.classList.remove("active");
  quizBox.classList.add("active");
}

function showQuestions(index) {
  const current = questions[index];
  questionText.textContent = `${current.numb}. ${current.question}`;
  optionList.innerHTML = "";

  current.options.forEach((opt) => {
    const div = document.createElement("div");
    div.classList.add("option");
    div.innerHTML = `<span>${opt}</span>`;
    div.onclick = () => optionSelected(div);
    optionList.appendChild(div);
  });
}

function cleanOptionText(text) {
  // Remove leading letter + dot + optional space, e.g. "A. ", "B. ", etc.
  return text.replace(/^[A-Z]\.\s*/, '').trim();
}

function optionSelected(selectedOption) {
  const rawUserAnswer = selectedOption.textContent.trim();
  const userAnswer = cleanOptionText(rawUserAnswer);

  let correctAnswer = questions[questionCount].answer;

  // If correctAnswer is index (like 1, 2), get text from options list
  if (!isNaN(correctAnswer)) {
    correctAnswer = optionList.children[parseInt(correctAnswer) - 1].textContent;
  }
  correctAnswer = cleanOptionText(correctAnswer);

  const allOptions = optionList.children;

  console.log("User clicked:", userAnswer);
  console.log("Correct answer:", correctAnswer);

  if (userAnswer.toLowerCase() === correctAnswer.toLowerCase()) {
    selectedOption.classList.add("correct");
    userScore++;
    headerScore();
  } else {
    selectedOption.classList.add("incorrect");

    for (const option of allOptions) {
      const optionText = cleanOptionText(option.textContent);
      if (optionText.toLowerCase() === correctAnswer.toLowerCase()) {
        option.classList.add("correct");
      }
    }
  }

  for (const option of allOptions) {
    option.classList.add("disabled");
  }

  nextBtn.disabled = false;
  nextBtn.classList.add("active");
}



nextBtn.onclick = () => {
  if (questionCount < questions.length - 1) {
    questionCount++;
    questionNumb++;
    showQuestions(questionCount);
    questionCounter(questionNumb);
    nextBtn.disabled = true;
    nextBtn.classList.remove("active");
  } else {
    showResultBox();
  }
};

function questionCounter(index) {
  const questionTotal = document.querySelector('.question-total');
  questionTotal.textContent = `${index} of ${questions.length} Questions`;
}

function headerScore() {
  const headerScoreText = document.querySelector('.header-score');
  headerScoreText.textContent = `Score: ${userScore} / ${questions.length}`;
}

function showResultBox() {
  quizBox.classList.remove("active");
  resultBox.classList.add("active");

  const scoreText = document.querySelector(".score-text");
  const circularProgress = document.querySelector(".circular-progress");
  const progressValue = document.querySelector(".progress-value");

  scoreText.textContent = `Your Score ${userScore} out of ${questions.length}`;

  let progressStart = -1;
  const progressEnd = Math.round((userScore / questions.length) * 100);
  const speed = 20;

  const progress = setInterval(() => {
    progressStart++;
    progressValue.textContent = `${progressStart}%`;
    circularProgress.style.background = `conic-gradient(#2b468f ${progressStart * 3.6}deg, rgba(177, 168, 168, 0.13) 0deg)`;
    if (progressStart >= progressEnd) clearInterval(progress);
  }, speed);

saveScoreToServer(userScore, questions.length, subject, course, courseid);
}

function saveScoreToServer(score, total, subject, course, courseid) {
  const data = new FormData();
  data.append("score", score);
  data.append("total", total);
  data.append("subject", subject);
  data.append("course", course);
  data.append("courseid", courseid);

  fetch("save_score.php", {
    method: "POST",
    body: data,
    credentials: "include" // include cookies for session
  })
  .then(response => response.text())
  .then(text => {
    console.log("Server response:", text);
  })
  .catch(err => {
    console.error("Error sending score:", err);
  });
}

