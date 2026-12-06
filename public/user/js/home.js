/* ==========================================================
                        HOME PAGE JS
========================================================== */

/* ==========================================================
                    HEADER SCROLL EFFECT
========================================================== */

document.addEventListener("DOMContentLoaded", () => {
    const header = document.querySelector("nav");
    if (!header) return;

    window.addEventListener("scroll", () => {
        if (window.scrollY > 20) {
            header.classList.add("shadow-md");
            header.classList.remove("shadow-sm");
        } else {
            header.classList.remove("shadow-md");
            header.classList.add("shadow-sm");
        }
    });
});

/* ==========================================================
                    HOSPITAL IMAGE SLIDER
========================================================== */

let currentSlide = 0;

window.addEventListener("load", () => {
    const slider = document.getElementById("hospitalImages");
    if (!slider) return;

    const totalSlides = slider.children.length;
    if (totalSlides === 0) return;

    function showSlide() {
        slider.style.transform = `translateX(-${currentSlide * 100}%)`;
    }

    window.nextSlide = function () {
        currentSlide++;
        if (currentSlide >= totalSlides) {
            currentSlide = 0;
        }
        showSlide();
    };

    window.prevSlide = function () {
        currentSlide--;
        if (currentSlide < 0) {
            currentSlide = totalSlides - 1;
        }
        showSlide();
    };

    setInterval(() => {
        window.nextSlide();
    }, 3000);
});

/* ==========================================================
              HOSPITAL NAME ROTATION (DYNAMIC)
========================================================== */

let languageIndex = 0;

document.addEventListener("DOMContentLoaded", () => {
    const hospitalNameElement = document.getElementById("hospitalName");
    if (!hospitalNameElement) return;

    // Read real dynamic names passed from home.php
    const dynamicNames = (window.homeData && Array.isArray(window.homeData.hospitalNames))
        ? window.homeData.hospitalNames.filter(name => typeof name === "string" && name.trim() !== "")
        : [];

    // If there is only 1 name or no names, do not rotate
    if (dynamicNames.length <= 1) return;

    setInterval(() => {
        hospitalNameElement.style.opacity = "0";

        setTimeout(() => {
            languageIndex = (languageIndex + 1) % dynamicNames.length;
            hospitalNameElement.innerText = dynamicNames[languageIndex];
            hospitalNameElement.style.opacity = "1";
        }, 400);
    }, 2500);
});