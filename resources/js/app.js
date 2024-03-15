import './bootstrap';

let toggles = document.querySelectorAll('.help-icn');
if (toggles) {
    toggles.forEach(function(toggle) {
        toggle.addEventListener('click', function() {
            console.log(' a' );
            let popup = document.querySelector('#popup');
            popup.classList.toggle('show');
        });
    })
}

document.querySelector('.nav-buttons > .dropdown-ls > button').addEventListener('click', function() {
    document.querySelector('.menu').classList.toggle('show');
});
