var buttons = new Array();
var inputs = new Array();
var imagesPath = "images/btn/";
var imageDir = "button_right.gif";
var imageEsq = "button_left.gif";
var imageDirOn = "button_left_xon.gif";
var imageEsqOn = "button_right_xon.gif";
var isMac = new RegExp('(^|)'+'Apple'+'(|$)');
function init() {
	inputs = document.getElementsByTagName("input");
	separateElements();
	if(!isMac.test(navigator.vendor)) {
		buttonHovers();
	}
}
function separateElements() {
	var b = 0;
	for (var q = 0; q < inputs.length; q++) {
		if((inputs[q].type == "submit") || (inputs[q].type == "button")) {buttons[b] = inputs[q]; ++b;}
	}
}
function buttonHovers() {
	for (var i = 0; i < buttons.length; i++) {
		buttons[i].className = "buttonSubmit";
		var buttonLeft = document.createElement('img');
		buttonLeft.src = imagesPath + imageEsq;
		buttonLeft.className = "buttonImg";
		buttons[i].parentNode.insertBefore(buttonLeft, buttons[i]);
		var buttonRight = document.createElement('img');
		buttonRight.src = imagesPath + imageDir;
		buttonRight.className = "buttonImg";
		if(buttons[i].nextSibling) {buttons[i].parentNode.insertBefore(buttonRight, buttons[i].nextSibling);}
		else {buttons[i].parentNode.appendChild(buttonRight);}
		buttons[i].onmouseover = function() {
			this.className += "Hovered";
			this.previousSibling.src = imagesPath + imageDirOn;
			this.nextSibling.src = imagesPath + imageEsqOn;
		}
		buttons[i].onmouseout = function() {
			this.className = this.className.replace(/Hovered/g, "");
			this.previousSibling.src = imagesPath + imageEsq;
			this.nextSibling.src = imagesPath + imageDir;
		}
	}
}
window.onload = init;