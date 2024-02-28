import './bootstrap';

let toggle = document.querySelector('#help-icn');
if (toggle) {
    toggle.addEventListener('click', function() {
        let popup = document.querySelector('#popup');
        popup.classList.toggle('show');
    });
}

document.querySelector('.nav-buttons > .dropdown-ls > button').addEventListener('click', function() {
    document.querySelector('.menu').classList.toggle('show');
});
