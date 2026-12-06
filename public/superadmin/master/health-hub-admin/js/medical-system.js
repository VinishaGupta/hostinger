/* ==========================================================
                    MEDICAL SYSTEMS
========================================================== */

let medicalSystems = [];
let savedSelectedMedicalSystems = [];

/* ==========================================================
                    INITIALIZE
========================================================== */

async function initializeMedicalSystem() {
    await loadMedicalSystems();
    searchMedicalSystems();
    medicalSystemButtons();
}

/* ==========================================================
   LOAD MASTER SYSTEMS FROM PROJECT ADMIN (WITH RETRY URLS)
========================================================== */

async function fetchMasterMedicalSystems() {
    const candidateEndpoints = [
        "https://livtara.in/multiadmin/Hospital-Admin_Backend/api/medical-system/get.php",
        "https://livtara.in/multiadmin/Hospital-Admin_Backend/api/medical-systems/get.php",
        "https://livtara.in/multiadmin/Hospital-Admin_Backend/api/types-of-medical-and-health-systems/get.php",
        "https://livtara.in/multiadmin/Hospital-Admin_Backend/api/list-of-medical-systems/get.php"
    ];

    for (const url of candidateEndpoints) {
        try {
            const res = await fetch(url);
            if (res.ok) {
                const json = await res.json();
                if (Array.isArray(json) && json.length > 0) {
                    console.log("Master medical systems loaded from:", url);
                    return json;
                }
            }
        } catch (e) {
            // try next endpoint
        }
    }

    throw new Error("Unable to locate master medical systems API endpoint.");
}

/* ==========================================================
             LOAD MEDICAL SYSTEMS FROM DATABASE
========================================================== */

async function loadMedicalSystems() {
    try {
        /* ==================================================
          LOAD ALL MASTER MEDICAL SYSTEMS FROM PROJECT ADMIN
        ================================================== */
        medicalSystems = await fetchMasterMedicalSystems();

        /* ==================================================
          LOAD SAVED SYSTEMS FOR CURRENT HOSPITAL
        ================================================== */
        const savedResponse = await fetch("api/medical-systems/get.php", {
            method: "GET",
            credentials: "include"
        });

        if (!savedResponse.ok) {
            throw new Error("Failed to fetch saved medical systems");
        }

        const savedData = await savedResponse.json();
        savedSelectedMedicalSystems = [];

        if (savedData.success && Array.isArray(savedData.selected_medical_systems)) {
            savedSelectedMedicalSystems = savedData.selected_medical_systems;
        }

        console.log("Saved Medical System Names:", savedSelectedMedicalSystems);

        /* ==================================================
          CREATE MEDICAL SYSTEM CARDS
        ================================================== */
        createMedicalCards(medicalSystems, savedSelectedMedicalSystems);
        updateMedicalCount();

    } catch (error) {
        console.error("Error loading medical systems:", error);

        const list = document.getElementById("medicalGrid");
        if (list) {
            list.innerHTML = `
                <div class="medical-error">
                    Unable to load medical systems.
                    Please try again.
                </div>
            `;
        }
    }
}

/* ==========================================================
                    CREATE CARDS
========================================================== */

function createMedicalCards(data, selectedSystems = []) {
    const list = document.getElementById("medicalGrid");

    if (!list) {
        console.warn("medicalGrid element not found.");
        return;
    }

    list.innerHTML = "";

    if (!data.length) {
        list.innerHTML = `
            <div class="medical-empty">
                No medical systems found.
            </div>
        `;
        return;
    }

    data.forEach(item => {
        const isSelected = selectedSystems.includes(item.name);
        const first = item.name ? item.name.charAt(0).toUpperCase() : "";

        list.innerHTML += `
            <div class="medical-card">
                <input
                    type="checkbox"
                    id="medicalSystem${item.id}"
                    data-medical-system-name="${item.name}"
                    ${isSelected ? "checked" : ""}
                    hidden
                >
                <label
                    class="medical-label"
                    for="medicalSystem${item.id}"
                >
                    <div class="badge">
                        ${first}
                    </div>
                    <h3>${item.name}</h3>
                    <p>Health System</p>
                    <div class="tick">
                        <i class="fa-solid fa-check"></i>
                    </div>
                </label>
            </div>
        `;
    });

    medicalEvents();
    updateMedicalCount();
}

/* ==========================================================
                    EVENTS
========================================================== */

function medicalEvents() {
    document
        .querySelectorAll("#medicalGrid input")
        .forEach(check => {
            check.addEventListener("change", updateMedicalCount);
        });
}

/* ==========================================================
                    COUNT
========================================================== */

function updateMedicalCount() {
    const count = document.querySelectorAll(
        "#medicalGrid input:checked"
    ).length;

    const countElement = document.getElementById("selectedCount");

    if (countElement) {
        countElement.innerText = count;
    }
}

/* ==========================================================
                    SEARCH
========================================================== */

function searchMedicalSystems() {
    const search = document.getElementById("medicalSearch");

    if (!search) return;

    search.addEventListener("input", function () {
        const value = this.value.toLowerCase().trim();

        const filtered = medicalSystems.filter(item =>
            item.name.toLowerCase().includes(value)
        );

        createMedicalCards(filtered, savedSelectedMedicalSystems);
    });
}

/* ==========================================================
                    BUTTONS
========================================================== */

function medicalSystemButtons() {
    /* ---------------- RESET ---------------- */
    const resetButton = document.querySelector(".medical-reset");

    if (resetButton) {
        resetButton.addEventListener("click", () => {
            document
                .querySelectorAll("#medicalGrid input")
                .forEach(box => {
                    box.checked = false;
                });

            updateMedicalCount();
        });
    }

    /* ---------------- SAVE ---------------- */
    const saveButton = document.querySelector(".save-medical-system");

    if (saveButton) {
        saveButton.addEventListener("click", async () => {
            const selected = Array.from(
                document.querySelectorAll("#medicalGrid input:checked")
            ).map(checkbox => checkbox.dataset.medicalSystemName);

            console.log("Selected Medical Systems:", selected);

            const formData = new FormData();
            formData.append("selected", JSON.stringify(selected));

            try {
                const response = await fetch("api/medical-systems/save.php", {
                    method: "POST",
                    body: formData
                });

                const result = await response.json();
                console.log("Save Response:", result);

                if (result.success) {
                    showSuccessModal([
                        "Medical systems saved successfully."
                    ]);
                } else {
                    alert(result.message || "Failed to save medical systems.");
                }

            } catch (error) {
                console.error("Medical System Save Error:", error);
                alert("Something went wrong while saving.");
            }
        });
    }
}

/* ==========================================================
                    START
========================================================== */

document.addEventListener("DOMContentLoaded", initializeMedicalSystem);