/* ==========================================================
                AVAILABLE FACILITIES
                USER MODULE
========================================================== */



/* ==========================================================
   DYNAMIC HOSPITAL NAME ROTATION
========================================================== */

document.addEventListener("DOMContentLoaded", function () {
    const hospitalNameElement =
        document.getElementById("hospitalName");

    if (!hospitalNameElement) return;

    const hospitalNames = (
        window.facilitiesData &&
        Array.isArray(window.facilitiesData.hospitalNames)
    )
        ? window.facilitiesData.hospitalNames.filter(
            name => typeof name === "string" && name.trim() !== ""
        )
        : [];

    // One name: display it without rotation.
    if (hospitalNames.length <= 1) return;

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
   AVAILABLE FACILITIES - USER MODULE
========================================================== */

document.addEventListener("DOMContentLoaded", function () {
    initializeFacilities();
});


function initializeFacilities() {
    const cards = document.querySelectorAll(".facility-card");

    cards.forEach(function (card) {
        card.addEventListener("click", function () {
            openFacility(card);
        });
    });
}


function openFacility(card) {
    const nameElement = card.querySelector("h3");
    const descriptionElement = card.querySelector("p");

    const name = nameElement
        ? nameElement.textContent.trim()
        : "";

    const description = descriptionElement
        ? descriptionElement.textContent.trim()
        : "";

    console.log("Facility selected:", name);
    console.log("Description:", description);
}


/* ==========================================================
                INITIALIZE
========================================================== */

document.addEventListener("DOMContentLoaded", function () {

    initializeFacilities();

});



/* ==========================================================
                INITIALIZE FACILITIES
========================================================== */

function initializeFacilities() {

    const cards = document.querySelectorAll(".facility-card");


    cards.forEach(function (card) {

        card.addEventListener("click", function () {

            openFacility(card);

        });

    });

}



/* ==========================================================
                OPEN FACILITY
========================================================== */

function openFacility(card) {

    const name =
        card.querySelector("h3").textContent.trim();


    const description =
        card.querySelector("p").textContent.trim();


    console.log("Facility selected:", name);

    console.log("Description:", description);


    /*
    ----------------------------------------------------------
    FUTURE BACKEND
    ----------------------------------------------------------

    Later this can open a facility details page:

    window.location.href =
        "facility-details.php?id=" + card.dataset.id;

    ----------------------------------------------------------
    */

}