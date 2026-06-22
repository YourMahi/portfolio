const nav = document.querySelector('.custom-nav');

window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
        nav.classList.add('nav-shadow');
    } else {
        nav.classList.remove('nav-shadow');
    }
});