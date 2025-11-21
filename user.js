const startBtn= document.querySelectorAll('.start-btn');
const popupInfo= document.querySelector('.popup-info');
const exitBtn = document.querySelector('.info-btn');

startBtn.onclick= () => {
    popupInfo.classList.add('active');
}
exitBtn.onclick= () => {
    popupInfo.classList.remove('active');
    quizBox.classList.add('active');
}
