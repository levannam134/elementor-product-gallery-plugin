const mainNavigation = () => {
    console.log('Navigation script loaded.');

    const hamburger = document.querySelector('.site-hamburger');
    const mainNav = document.querySelector('.main-nav');

    hamburger && hamburger.addEventListener('click', () => {
        mainNav && mainNav.classList.toggle('main-nav-active');
        hamburger && hamburger.classList.toggle('hamburger-active');
    });
}

export default mainNavigation;
