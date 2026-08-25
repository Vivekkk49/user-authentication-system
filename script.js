const wrapper = document.querySelector('.wrapper');
const loginLink = document.querySelector('.login-link');
const registerLink = document.querySelector('.register-link');
const btnPopup = document.querySelector('.btnLogin-popup');
const iconClose = document.querySelector('.icon-close');

if (registerLink) {
    registerLink.addEventListener('click', ()=> {
        wrapper.classList.add('active');
    });
}

if (loginLink) {
    loginLink.addEventListener('click', ()=> {
        wrapper.classList.remove('active');
    });
}

if (btnPopup) {
    btnPopup.addEventListener('click', ()=> {
        wrapper.classList.add('active-popup');
    });
}

if (iconClose) {
    iconClose.addEventListener('click', ()=> {
        wrapper.classList.remove('active-popup');
    });
}

document.addEventListener("DOMContentLoaded", function () {

    const homeBtn = document.getElementById("homeBtn");
    const profileBtn = document.getElementById("profileBtn");
    const settingsBtn = document.getElementById("settingsBtn");

    const homeSection = document.getElementById("homeSection");
    const profileSection = document.getElementById("profileSection");
    const settingsSection = document.getElementById("settingsSection");

    const title = document.getElementById("title");

    if (homeBtn && profileBtn && settingsBtn) {

        homeBtn.onclick = (e) => {
            e.preventDefault();

            homeSection.style.display = "block";
            profileSection.style.display = "none";
            settingsSection.style.display = "none";

            title.innerText = "Home";
        };

        profileBtn.onclick = (e) => {
            e.preventDefault();

            homeSection.style.display = "none";
            profileSection.style.display = "block";
            settingsSection.style.display = "none";

            title.innerText = "Profile";
        };

        settingsBtn.onclick = (e) => {
            e.preventDefault();

            homeSection.style.display = "none";
            profileSection.style.display = "none";
            settingsSection.style.display = "block";

            title.innerText = "Settings";
        };
    }

});