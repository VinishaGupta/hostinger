
/* ==========================================================
                    SERVICES JS
========================================================== */


/* ==========================================================
              HOSPITAL NAME ROTATION
========================================================== */

document.addEventListener("DOMContentLoaded", function () {

    const hospitalNameElement =
        document.getElementById("hospitalName");

    if (!hospitalNameElement) {
        return;
    }

    const hospitalNames = (
        window.servicesData &&
        Array.isArray(window.servicesData.hospitalNames)
    )
        ? window.servicesData.hospitalNames.filter(
            name =>
                typeof name === "string" &&
                name.trim() !== ""
        )
        : [];

    // Do not rotate when there is only one name.
    if (hospitalNames.length <= 1) {
        return;
    }

    let hospitalNameIndex = 0;

    setInterval(function () {

        hospitalNameElement.style.opacity = "0";

        setTimeout(function () {

            hospitalNameIndex =
                (hospitalNameIndex + 1) % hospitalNames.length;

            hospitalNameElement.textContent =
                hospitalNames[hospitalNameIndex];

            hospitalNameElement.style.opacity = "1";

        }, 400);

    }, 2500);

});


/* ==========================================================
              BUTTON MICRO-INTERACTIONS
========================================================== */

document
    .querySelectorAll("button")
    .forEach((button) => {

        button.addEventListener(
            "mousedown",
            () => {
                button.classList.add("scale-95");
            }
        );

        button.addEventListener(
            "mouseup",
            () => {
                button.classList.remove("scale-95");
            }
        );

        button.addEventListener(
            "mouseleave",
            () => {
                button.classList.remove("scale-95");
            }
        );

    });


/* ==========================================================
              NAVIGATION SCROLL EFFECT
========================================================== */

window.addEventListener(
    "scroll",
    () => {

        const nav = document.querySelector("nav");

        if (!nav) {
            return;
        }

        if (window.scrollY > 20) {
            nav.classList.add("shadow-md");
        } else {
            nav.classList.remove("shadow-md");
        }

    }
);


/* ==========================================================
                    SERVICE CARD DATA
========================================================== */

const serviceCards =
    document.querySelectorAll(".service-card");


/*
|--------------------------------------------------------------------------
| Service card click handler
|--------------------------------------------------------------------------
| Front-end logging only.
| Database/API integration can be added later.
|--------------------------------------------------------------------------
*/

serviceCards.forEach((card) => {

    card.addEventListener("click", () => {

        const serviceId = card.dataset.serviceId;

        console.log("Selected Service ID:", serviceId);

    });

});
