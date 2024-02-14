import './bootstrap';

let toggle = document.querySelector('#help-icn');
if (toggle) {
    toggle.addEventListener('click', function() {
        let popup = document.querySelector('#popup');
        popup.classList.toggle('show');
    });
}

let toggle = document.querySelector('.hamburger');
if (toggle) {
    toggle.addEventListener('click', function() {
        let popup = document.querySelector('.hamburger');
        popup.classList.toggle('show');
    });
}
