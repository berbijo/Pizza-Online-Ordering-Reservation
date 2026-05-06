let navbar = document.querySelector('.header .flex .navbar');
let body = document.querySelector('body');

document.querySelector('#menu-btn').onclick = () =>{
   navbar.classList.toggle('active');
}

let account = document.querySelector('.user-account');
let changePanel = document.querySelector('#cPass');

document.querySelector('#user-btn').onclick = () =>{
   account.classList.add('active');
   body.classList.add('noScroll')
}

document.getElementById('close-account').onclick = () =>{
   account.classList.remove('active');
   body.classList.remove('noScroll');
}

document.querySelector('#changePass').onclick = () => {
   changePanel.classList.add('active');
}


document.querySelector('#closeChange').onclick = () => {
   changePanel.classList.remove('active');
}




let myOrders = document.querySelector('.my-orders');
let backdrop = document.querySelector('.backdrop');
let backdrop2 = document.querySelector('.backdrop2');

document.querySelector('#order-btn').onclick = () =>{
   myOrders.classList.add('active');
   backdrop.classList.add('active');
   body.classList.add('noScroll');
}

document.querySelector('#close-orders').onclick = () =>{
   myOrders.classList.remove('active');
   backdrop.classList.remove('active');
   body.classList.remove('noScroll');
}

let cart = document.querySelector('.shopping-cart');

document.querySelector('#cart-btn').onclick = () =>{
   cart.classList.add('active');
   backdrop2.classList.add('active');
   body.classList.add('noScroll');
}

document.querySelector('#close-cart').onclick = () =>{
   cart.classList.remove('active');
   backdrop2.classList.remove('active');
   body.classList.remove('noScroll');
}


let slides = document.querySelectorAll('.home-bg .home .slide-container .slide');
let index = 0;

function next(){
   slides[index].classList.remove('active');
   index = (index + 1) % slides.length;
   slides[index].classList.add('active');
}

function prev(){
   slides[index].classList.remove('active');
   index = (index - 1 + slides.length) % slides.length;
   slides[index].classList.add('active');
}



