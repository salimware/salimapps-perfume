"use strict";

function showNotify(title, message, icon) {
  $.toast({
    heading: title,
    text: message,
    position: 'bottom-center',
    stack: false,
    showHideTransition: 'slide',
    icon: icon
  });
}

function beep() {
  var audio = new Audio('view/assets/sound/beep.mp3');
  audio.play();
}

function button() {
  var audio = new Audio('view/assets/sound/button.mp3');
  audio.play();
}

function sword() {
  var audio = new Audio('view/assets/sound/sword.mp3');
  audio.play();
}

function treasure() {
  var audio = new Audio('view/assets/sound/treasure.mp3');
  audio.play();
}

function formatDate(date, format = 0) {
  if (format == 1) {
    var day = date.substring(8, 10);
    var month = date.substring(5, 7);
    var year = date.substring(0, 4);
    var result = new Date([month, day, year].join('/'));
  } else {
    var day = date.substring(0, 2);
    var month = date.substring(3, 5);
    var year = date.substring(6, 10);
    var result = new Date([month, day, year].join('/'));
  }

  return result;
}