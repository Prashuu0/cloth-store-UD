let slides=[
"images/slide1.jpg",
"images/slide2.jpg",
"images/slide3.jpg"
];

let i=0;

function slider(){

i++;

if(i>=slides.length){
i=0;
}

document.getElementById("slider").src=slides[i];

}

setInterval(slider,3000);
function quickView(name,price,image){

document.getElementById("popup").style.display="flex";

document.getElementById("popup-name").innerText=name;

document.getElementById("popup-price").innerText="₹"+price;

document.getElementById("popup-img").src="images/"+image;

}

function closePopup(){

document.getElementById("popup").style.display="none";

}

let slides = document.querySelectorAll(".slide");

let index = 0;

function changeSlide(){

slides[index].classList.remove("active");

index = (index + 1) % slides.length;

slides[index].classList.add("active");

}

setInterval(changeSlide,3000);
const toggle = document.getElementById("themeToggle");

if(localStorage.getItem("theme") === "light"){
document.body.classList.add("light-mode");
toggle.innerHTML="";
}

toggle.onclick = function(){

document.body.classList.toggle("light-mode");

if(document.body.classList.contains("light-mode")){

localStorage.setItem("theme","light");
toggle.innerHTML="";

}else{

localStorage.setItem("theme","dark");
toggle.innerHTML="";

}

}
function reveal(){

var reveals=document.querySelectorAll(".reveal");

for(var i=0;i<reveals.length;i++){

var windowHeight=window.innerHeight;

var elementTop=reveals[i].getBoundingClientRect().top;

var elementVisible=100;

if(elementTop < windowHeight - elementVisible){

reveals[i].classList.add("active");

}

}

}

window.addEventListener("scroll",reveal);