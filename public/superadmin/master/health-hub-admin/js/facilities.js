
/* ==========================================================
   HOSPITAL FACILITIES MODULE
   Supports dynamically loaded dashboard sections
========================================================== */

(function () {

    "use strict";

    // Prevent duplicate initialization
    if (window.__FACILITIES_MODULE_INITIALIZED__) return;
    window.__FACILITIES_MODULE_INITIALIZED__ = true;

    let facilities = [];
    let selectedFacilityNames = [];

    const FACILITIES_API =
        "https://superadmin.livtara.in/master/health-hub-admin/api/facilities/";

    const MASTER_API =
        "https://livtara.in/multiadmin/Hospital-Admin_Backend/api/facilities/get.php";


    /* ======================================================
       HELPERS
    ====================================================== */

    function normalizeName(name) {
        return String(name || "")
            .trim()
            .replace(/\s+/g, " ")
            .toLowerCase();
    }


    function getImageUrl(image) {

        if (!image) return "";

        image = String(image).trim();

        if (/^https?:\/\//i.test(image)) {
            return image;
        }

        image = image.replace(/^\/+/, "");

        if (!image.includes("/")) {
            image = "uploads/facilities/" + image;
        }

        return (
            "https://livtara.in/multiadmin/Hospital-Admin_Backend/" +
            image
        );
    }


    async function fetchJSON(url, options = {}) {

        const response = await fetch(url, {
            cache: "no-store",
            ...options
        });

        const text = await response.text();

        let result;

        try {
            result = JSON.parse(text);
        } catch (error) {
            throw new Error(
                "Invalid API response from " + url
            );
        }

        if (!response.ok) {
            throw new Error(
                result.message || "HTTP error " + response.status
            );
        }

        if (result.status !== "success") {
            throw new Error(
                result.message || "API request failed."
            );
        }

        return result;
    }


    /* ======================================================
       LOAD FACILITIES
    ====================================================== */

    async function loadFacilities(container) {

        if (!container) return;

        container.innerHTML = "<p>Loading facilities...</p>";

        try {

            /* ==============================================
               1. MASTER ADMIN BACKEND FACILITIES

               Only approved facilities are displayed.
               Health Hub Admin does not update this table.
            ============================================== */

            const masterResult = await fetchJSON(
                MASTER_API,
                {
                    method: "GET",
                    mode: "cors",
                    credentials: "omit"
                }
            );

            const masterData = Array.isArray(masterResult.data)
                ? masterResult.data
                : [];

            facilities = masterData.filter(item =>
                Number(item.is_selected) === 1
            );

            console.log(
                "Admin Backend Approved Facilities:",
                facilities
            );


            /* ==============================================
               2. HOSPITAL-SPECIFIC SAVED SELECTIONS
            ============================================== */

            const savedResult = await fetchJSON(
                FACILITIES_API + "get.php",
                {
                    method: "GET",
                    credentials: "include"
                }
            );

            selectedFacilityNames = Array.isArray(
                savedResult.selected_facilities
            )
                ? savedResult.selected_facilities
                    .map(normalizeName)
                    .filter(Boolean)
                : [];


            /* ==============================================
               3. RENDER ALL APPROVED FACILITIES

               Selected and unselected facilities
               must both be rendered.
            ============================================== */

            renderFacilities(container);

            console.log("Facilities rendered successfully.");

        } catch (error) {

            console.error("Facilities Loading Error:", error);

            container.innerHTML = `
                <p class="facility-error">
                    Unable to load facilities.
                    ${error.message}
                </p>
            `;

        }
    }


    /* ======================================================
       RENDER FACILITY CARDS
    ====================================================== */

    function renderFacilities(container) {

        container.innerHTML = "";

        if (!facilities.length) {

            container.innerHTML = `
                <p class="facility-empty">
                    No facilities have been approved by Admin Backend yet.
                </p>
            `;

            return;
        }

        const fragment = document.createDocumentFragment();

        facilities.forEach(item => {

            const facilityId = item.id ?? item.facility_id;

            const facilityName = String(
                item.name ??
                item.facility_name ??
                ""
            ).trim();

            const description = String(
                item.description ??
                item.facility_description ??
                ""
            ).trim();

            if (!facilityName) return;

            const isSelected = selectedFacilityNames.includes(
                normalizeName(facilityName)
            );

            const imageUrl = getImageUrl(
                item.image ??
                item.facility_image
            );


            /* ==============================================
               CARD
            ============================================== */

            const card = document.createElement("div");

            card.className = "facility-card";

            card.dataset.id = facilityId ?? "";
            card.dataset.name = facilityName;

            card.classList.toggle("selected", isSelected);


            /* ==============================================
               IMAGE
            ============================================== */

            if (imageUrl) {

                const image = document.createElement("img");

                image.src = imageUrl;
                image.alt = facilityName;
                image.className = "facility-image";

                image.style.cssText = `
                    width: 100%;
                    height: 200px;
                    object-fit: cover;
                    display: block;
                `;

                image.onerror = function () {
                    console.error(
                        "Image not found:",
                        imageUrl
                    );

                    this.style.display = "none";
                };

                card.appendChild(image);
            }


            /* ==============================================
               SELECTION TICK
            ============================================== */

            const tick = document.createElement("div");

            tick.className = "facility-tick";
            tick.textContent = isSelected ? "✓" : "";

            tick.style.cssText = `
                display: ${isSelected ? "flex" : "none"};
                position: absolute;
                top: 15px;
                right: 15px;
                width: 38px;
                height: 38px;
                border-radius: 50%;
                background: #10b981;
                color: white;
                font-size: 24px;
                font-weight: bold;
                align-items: center;
                justify-content: center;
                z-index: 10;
                pointer-events: none;
            `;

            card.style.position = "relative";

            card.appendChild(tick);


            /* ==============================================
               CONTENT
            ============================================== */

            const content = document.createElement("div");

            content.className = "facility-content";

            const heading = document.createElement("h3");

            heading.textContent = facilityName;

            content.appendChild(heading);

            if (description) {

                const descriptionElement =
                    document.createElement("p");

                descriptionElement.textContent = description;

                content.appendChild(descriptionElement);
            }

            const available = document.createElement("div");

            available.className = "facility-available";

            available.innerHTML = `
                <i class="fa-solid fa-circle-check"></i>
                Available
            `;

            content.appendChild(available);

            card.appendChild(content);

            fragment.appendChild(card);

        });

        container.appendChild(fragment);
    }


    /* ======================================================
       SELECT / UNSELECT FACILITY
    ====================================================== */

    function toggleFacility(card) {

        const selected = card.classList.toggle("selected");

        const tick = card.querySelector(".facility-tick");

        if (tick) {

            tick.style.display = selected ? "flex" : "none";

            tick.textContent = selected ? "✓" : "";

        }
    }


    /* ======================================================
       SAVE HOSPITAL FACILITIES
    ====================================================== */

    async function saveFacilities(button) {

        const container = document.getElementById("facilityGrid");

        if (!container) {
            alert("Facilities section not found.");
            return;
        }

        const selectedFacilities = [];

        container.querySelectorAll(
            ".facility-card.selected"
        ).forEach(card => {

            const name = card.dataset.name;

            if (name) {
                selectedFacilities.push(name);
            }

        });

        button.disabled = true;

        try {

            const result = await fetchJSON(
                FACILITIES_API + "save.php",
                {
                    method: "POST",

                    credentials: "include",

                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json"
                    },

                    body: JSON.stringify({
                        selected_facilities: selectedFacilities
                    })
                }
            );

            selectedFacilityNames = selectedFacilities.map(
                normalizeName
            );

            console.log(
                "Hospital Facilities Saved:",
                selectedFacilities
            );

            if (typeof window.showSuccessModal === "function") {

                window.showSuccessModal([
                    "Facilities saved successfully."
                ]);

            } else {

                alert("Facilities saved successfully.");

            }

            // Reload only hospital selections and approved facilities
            await loadFacilities(container);

        } catch (error) {

            console.error("Facilities Save Error:", error);

            alert(error.message || "Unable to save facilities.");

        } finally {

            button.disabled = false;

        }
    }


    /* ======================================================
       EVENT DELEGATION

       Works with dynamically generated facility cards.
    ====================================================== */

    document.addEventListener("click", function (event) {

        const card = event.target.closest(".facility-card");

        if (card) {

            // Ignore clicks on nested interactive elements
            if (event.target.closest("button, a, input")) {
                return;
            }

            toggleFacility(card);
            return;
        }

        const saveButton = event.target.closest("#saveFacilities");

        if (saveButton) {
            saveFacilities(saveButton);
        }

    });


    /* ======================================================
       INITIALIZE DYNAMICALLY LOADED SECTION

       Wait until facilityGrid actually exists.
    ====================================================== */

    function initializeFacilities() {

        const container = document.getElementById("facilityGrid");

        if (!container) return;

        // Prevent duplicate API calls for the same container
        if (container.dataset.facilitiesInitialized === "true") {
            return;
        }

        container.dataset.facilitiesInitialized = "true";

        loadFacilities(container);
    }


    /* ======================================================
       WATCH DASHBOARD FOR DYNAMIC SECTION INSERTION
    ====================================================== */

    function startFacilitiesObserver() {

        // Check immediately
        initializeFacilities();

        const observer = new MutationObserver(function () {

            initializeFacilities();

        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });

    }


    if (document.readyState === "loading") {

        document.addEventListener(
            "DOMContentLoaded",
            startFacilitiesObserver,
            { once: true }
        );

    } else {

        startFacilitiesObserver();

    }


    // Optional manual reload function
    window.reloadHospitalFacilities = function () {

        const container = document.getElementById("facilityGrid");

        if (container) {
            container.dataset.facilitiesInitialized = "false";
            initializeFacilities();
        }

    };

})();
