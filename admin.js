function showContent(id) {
  // Hide all contents
  var contents = document.getElementsByClassName('content');
  for (var i = 0; i < contents.length; i++) {
    contents[i].classList.remove('active');
  }
  
  // Show the selected one
  document.getElementById(id).classList.add('active');
}