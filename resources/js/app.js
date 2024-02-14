import './bootstrap';

let toggle = document.querySelector('#help-icn');
if (toggle) {
    toggle.addEventListener('click', function() {
        let popup = document.querySelector('#popup');
        popup.classList.toggle('show');
    });
}

function toggleMenu() {
    const menu = document.querySelector('.menu');
    menu.classList.toggle('active');
}
