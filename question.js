const main= document.querySelector('.main');
const quizSection= document.querySelector('.quiz-section');
const quizBox = document.querySelector('.quiz-box');
const resultBox = document.querySelector('.result-box');
const tryAgainBtn = document.querySelector('.tryAgain-btn');
//const goHomeBtn = document.querySelector('.goHome-btn');

quizBox.classList.add('active');

let questions =[
    {
        numb: 1,
        question: "what does HTML stand for?",
        answer: "C. Hyper Text Markup Language",
        options:[
            "A. Hyper Type Multi Language",
            "B. Hyper Text Multiple Language",
            "C. Hyper Text Markup Language",
            "D. Home Text Multi Language"
        ]
    },
    {
        numb: 2,
        question: "What does CSS stand for?",
        answer: "A. Cascading Style Sheet",
        options:[
            "A. Cascading Style Sheet",
            "B. Cute Style Sheet",
            "C. Computer Style Sheet",
            "D. Compact Style Sheet"

        ]
    },
    {
        numb: 3,
        question: "Which CSS property is used to set the background color of an element? ",
        answer: "B. background-color",
        options:[
            "A. background-image",
            "B. background-color",
            "C. color",
            "D. border-color"
        ]
    },
    {
        numb: 4,
        question: "How do you link to an external stylesheet in HTML?",
        answer: "A. Using the &lt;link&gt tag",
        options:[
            "A. Using the &lt;link&gt tag",
            "B. Using the &lt;style&gt tag",
            "C. Using the &lt;script&gt tag",
            "D. Using the &lt;a&gt tag"
        ]
    },
    {
        numb: 5,
        question: "What is the purpose of <DOCTYPE> declaration in HTML?",
        answer: "A. To define the document type",
        options:[
            "A. To define the document type",
            "B. To specify the character encoding",
            "C. To link to an external stylesheet",
            "D. To include a javascript file"

        ]
    }
];
tryAgainBtn.onclick = () =>{
    quizBox.classList.add('active');
    nextBtn.classList.remove('active');
    resultBox.classList.remove('active');
    questionCount = [0];
    questionNumb = 1;
    userScore=0;
    showQuestions(questionCount);
    questionCounter(questionNumb);
    headerScore();
}
/*goHomeBtn.onclick = () =>{
    quizSection.classList.remove('active');
    nextBtn.classList.remove('active');
    resultBox.classList.remove('active');
    questionCount = [0];
    questionNumb = 1;
    userScore=0;
    showQuestions(questionCount);
    questionCounter(questionNumb);
    headerScore();
}*/

let questionCount = 0;
let questionNumb = 1;
let userScore=0;
const nextBtn = document.querySelector('.next-btn');
const questionText = document.querySelector('.question-text');
const optionList = document.querySelector('.option-list');
questionText.textContent= `${questions[questionCount].numb}. ${questions[questionCount].question}`;
let optionTag = `<div class="option"><span>${questions[questionCount].options[0]}</span></div>
        <div class="option"><span>${questions[questionCount].options[1]}</span></div>
        <div class="option"><span>${questions[questionCount].options[2]}</span></div>
        <div class="option"><span>${questions[questionCount].options[3]}</span></div>`;

    optionList.innerHTML = optionTag;
    const option = document.querySelectorAll('.option');
    for(let i=0;i<option.length; i++){
        option[i].setAttribute('onclick', 'optionSelected(this)');
    }
nextBtn.onclick = () => {
    if(questionCount < questions.length - 1){
        questionCount++;
        showQuestions(questionCount);
        questionNumb++;
        questionCounter(questionNumb);
        nextBtn.classList.remove('active');    }
    else{
        showResultBox();
    }
    
}
//const optionList = document.querySelector('.option-list');
function showQuestions(index){
    const questionText = document.querySelector('.question-text');
    questionText.textContent= `${questions[index].numb}. ${questions[index].question}`;
    let optionTag = `<div class="option"><span>${questions[index].options[0]}</span></div>
        <div class="option"><span>${questions[index].options[1]}</span></div>
        <div class="option"><span>${questions[index].options[2]}</span></div>
        <div class="option"><span>${questions[index].options[3]}</span></div>`;

    optionList.innerHTML = optionTag;
    const option = document.querySelectorAll('.option');
    for(let i=0;i<option.length; i++){
        option[i].setAttribute('onclick', 'optionSelected(this)');
    }
}
function optionSelected(answer){
    let userAnswer = answer.textContent;
    let correctAnswer = questions[questionCount].answer;
    let allOptions = optionList.children.length;
    
    if(userAnswer == correctAnswer){
        answer.classList.add('correct');
        userScore += 1;
        headerScore();
    }
    else{
        answer.classList.add('incorrect');
        for(let i=0; i<allOptions; i++){
            if(optionList.children[i].textContent==correctAnswer){
                optionList.children[i].setAttribute('class', 'option correct');
            }
        }
    }
    for(let i=0; i< allOptions; i++){
        optionList.children[i].classList.add('disabled');
    }
    nextBtn.classList.add('active');
}
function questionCounter(index){
    const questionTotal = document.querySelector('.question-total');
    questionTotal.textContent = `${index} of ${questions.length} Questions`;
}
function headerScore(){
    const headerScoreText = document.querySelector('.header-score');
    headerScoreText.textContent = `Score: ${userScore}/ ${questions.length}`;
}
function showResultBox(){
    quizBox.classList.remove('active');
    resultBox.classList.add('active');
    const scoreText = document.querySelector('.score-text');
    scoreText.textContent = `your Score ${userScore} out of ${questions.length}`;
    const circularProgress = document.querySelector('.circular-progress');
    const progressValue = document.querySelector('.progress-value');
    let progressStartValue = -1;
    let progressEndValue = (userScore / questions.length) * 100;
    let speed = 20;

    let progress = setInterval(() => {
        progressStartValue++;
        progressValue.textContent = `${progressStartValue}%` ;
        circularProgress.style.background = ` conic-gradient(#c40094 ${progressStartValue * 3.6 }deg, rgba(255, 255, 255,.1) 0deg)`;
        if(progressStartValue == progressEndValue){
            clearInterval(progress);
        }
    }, speed) ;
    

}