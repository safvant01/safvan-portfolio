// const navLinks = document.querySelectorAll('.navlink')

// navLinks.forEach(navLink => {
//     navLink.addEventListener('click',function() {
//         document.querySelector('.active')?.classList.remove('active');
//         this.classList.add('active');
    

//     });


const navLinks = document.querySelectorAll('.navlink');

navLinks.forEach(navLink =>{
 navLink.addEventListener('click',function(){
    document.querySelector('.active')?.classList.remove('active');
    this.classList.add('active');

 });
});