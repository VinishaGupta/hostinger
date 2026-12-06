
/* ==========================================================
   MEDICAL FIRM TYPES - HEALTH HUB ADMIN
========================================================== */

const medicalFirmMasterAPI =
    "https://livtara.in/multiadmin/Hospital-Admin_Backend/api/types-of-medical-firm/get.php";

let medicalFirmCategories = [];
let medicalFirmTypes = [];
let savedSelectedFirmTypes = {};
let activeMedicalFirmCategory = "";

/* ==========================================================
   INITIALIZE
========================================================== */

async function initializeMedicalFirmType() {
    const main = document.getElementById("medicalFirmMain");
    const details = document.getElementById("medicalFirmDetails");

    if (!main || !details) {
        console.error("Medical Firm section HTML not found.");
        return;
    }

    main.style.display = "block";
    details.style.display = "none";

    document.getElementById("firmBack")?.addEventListener("click", showMedicalFirmCategories);
    document.getElementById("medicalResetButton")?.addEventListener("click", resetMedicalFirmTypes);
    document.getElementById("firmSave")?.addEventListener("click", saveMedicalFirmTypes);

    document.getElementById("medicalSearch")?.addEventListener("input", renderMedicalFirmTypes);

    await loadMedicalFirmData();
}

/* ==========================================================
   LOAD MASTER LIST AND SAVED SELECTIONS
========================================================== */

async function loadMedicalFirmData() {
    const main = document.getElementById("medicalFirmMain");

    try {
        main.innerHTML = "<p>Loading medical firm categories...</p>";

        // Load saved selections for this Health Hub Admin account.
        const savedResponse = await fetch("api/medical-firm-types/get.php", {
            method: "GET",
            credentials: "include"
        });

        if (!savedResponse.ok) {
            throw new Error("Could not load saved selections.");
        }

        const savedData = await savedResponse.json();

        savedSelectedFirmTypes =
        savedData.selected_medical_firm_types &&
        typeof savedData.selected_medical_firm_types === "object" &&
        !Array.isArray(savedData.selected_medical_firm_types)
            ? savedData.selected_medical_firm_types
            : {};

        // Load master categories and types from Project Admin.
        const masterResponse = await fetch(medicalFirmMasterAPI);

        if (!masterResponse.ok) {
            throw new Error("Could not load Project Admin data.");
        }

        const masterData = await masterResponse.json();

        if (!Array.isArray(masterData.data)) {
            throw new Error("Project Admin response has no data array.");
        }

        const categoryMap = new Map();
        const typeNames = new Set();

        masterData.data.forEach((item, index) => {
            const category = String(item.category_name || "").trim();
            const name = String(item.medical_firm_name || "").trim();

            if (!category) return;

            if (!categoryMap.has(category)) {
                categoryMap.set(category, []);
            }

            // Ignore empty type names, but retain the category.
            if (name && !typeNames.has(category + "|" + name)) {
                categoryMap.get(category).push({
                    id: item.id || (index + 1),
                    name: name,
                    category: category
                });

                typeNames.add(category + "|" + name);
            }
        });

        medicalFirmCategories = Array.from(categoryMap.entries())
            .map(([name, types]) => ({ name, types }))
            .sort((a, b) => a.name.localeCompare(b.name));

        medicalFirmTypes = medicalFirmCategories.flatMap(category => category.types);

        console.log("Project Admin categories:", medicalFirmCategories);
        console.log("Saved medical firm types:", savedSelectedFirmTypes);

        showMedicalFirmCategories();

    } catch (error) {
        console.error("Medical Firm loading error:", error);

        main.innerHTML = `
            <p class="medical-error">
                Unable to load medical firm categories.
                Please check the browser console.
            </p>
        `;
    }
}

/* ==========================================================
   SHOW CATEGORY CARDS
========================================================== */


function showMedicalFirmCategories() {
    const main = document.getElementById("medicalFirmMain");
    const details = document.getElementById("medicalFirmDetails");

    if (!main) return;

    if (details) details.style.display = "none";
    main.style.display = "grid";

    main.style.gridTemplateColumns = "repeat(3, minmax(0, 1fr))";
    main.style.gap = "24px";

    main.innerHTML = "";

    const colors = ["#2860e8", "#16a052", "#dc2626"];

    medicalFirmCategories.forEach((category, index) => {
        const color = colors[index % colors.length];
        const letter = category.name.charAt(0).toUpperCase();

        const card = document.createElement("div");

        card.style.cssText = `
            position: relative;
            min-height: 210px;
            padding: 28px;
            background: #ffffff;
            border: 1px solid #e3eaf2;
            border-top: 5px solid ${color};
            border-radius: 20px;
            box-sizing: border-box;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        `;

        card.innerHTML = `
            <div style="
                width: 80px;
                height: 80px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 22px;
                background: ${color};
                color: white;
                font-size: 34px;
                font-weight: 700;
                margin-bottom: 24px;
            ">${escapeMedicalFirmText(letter)}</div>

            <h3 style="
                color: #164e79;
                font-size: 22px;
                font-weight: 700;
                margin: 0 0 12px;
            ">${escapeMedicalFirmText(category.name)}</h3>

            <p style="
                color: #718096;
                font-size: 14px;
                margin: 0;
            ">Click to configure all Medical Firm Types</p>

            <div style="
                position: absolute;
                right: 20px;
                bottom: 20px;
                width: 44px;
                height: 44px;
                border-radius: 50%;
                background: #155681;
                color: white;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 24px;
            ">➜</div>
        `;

        card.addEventListener("mouseenter", () => {
            card.style.transform = "translateY(-4px)";
            card.style.boxShadow = "0 10px 24px rgba(0,0,0,0.08)";
        });

        card.addEventListener("mouseleave", () => {
            card.style.transform = "translateY(0)";
            card.style.boxShadow = "none";
        });

        card.addEventListener("click", () => {
            openMedicalFirmCategory(category.name);
        });

        main.appendChild(card);
    });
}

/* ==========================================================
   OPEN ONE CATEGORY
========================================================== */

function openMedicalFirmCategory(categoryName) {
    activeMedicalFirmCategory = categoryName;

    const main = document.getElementById("medicalFirmMain");
    const details = document.getElementById("medicalFirmDetails");
    const title = document.getElementById("firmTitle");
    const search = document.getElementById("medicalSearch");

    if (main) main.style.display = "none";
    if (details) details.style.display = "block";
    if (title) title.textContent = categoryName;
    if (search) search.value = "";

    renderMedicalFirmTypes();
}


/* ==========================================================
   SHOW TYPES INSIDE SELECTED CATEGORY
========================================================== */

function renderMedicalFirmTypes() {
    const list = document.getElementById("firmSubtypeList");
    if (!list) return;

    const searchText = (
        document.getElementById("medicalSearch")?.value || ""
    ).toLowerCase().trim();

    const category = medicalFirmCategories.find(
        item => item.name === activeMedicalFirmCategory
    );

    if (!category) {
        list.innerHTML = "<p>No category selected.</p>";
        return;
    }

    const filteredTypes = category.types.filter(item =>
        item.name.toLowerCase().includes(searchText)
    );

    if (!filteredTypes.length) {
        list.innerHTML = "<p>No medical firm types found in this category.</p>";
        updateMedicalFirmCount();
        return;
    }

    list.innerHTML = filteredTypes.map((item, index) => {
        const isSelected =
        Array.isArray(savedSelectedFirmTypes[activeMedicalFirmCategory]) &&
        savedSelectedFirmTypes[activeMedicalFirmCategory].includes(item.name);
        const first = item.name.charAt(0).toUpperCase();
        const checkboxId = `firmType_${index}`;

        return `
            <div class="medical-card">
                <input
                    type="checkbox"
                    id="${checkboxId}"
                    data-firm-name="${escapeMedicalFirmText(item.name)}"
                    ${isSelected ? "checked" : ""}
                    hidden
                >
                <label class="medical-label" for="${checkboxId}">
                    <div class="badge">${escapeMedicalFirmText(first)}</div>
                    <h3>${escapeMedicalFirmText(item.name)}</h3>
                    <p>${escapeMedicalFirmText(item.category)}</p>
                    <div class="tick">
                        <i class="fa-solid fa-check"></i>
                    </div>
                </label>
            </div>
        `;
    }).join("");

    list.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
    checkbox.addEventListener("change", function () {
        const category = activeMedicalFirmCategory;

        if (!Array.isArray(savedSelectedFirmTypes[category])) {
            savedSelectedFirmTypes[category] = [];
        }

        const selectedNames = Array.from(
            list.querySelectorAll('input[type="checkbox"]:checked')
        ).map(input => input.dataset.firmName);

        savedSelectedFirmTypes[category] = selectedNames;

        updateMedicalFirmCount();
    });
});

    updateMedicalFirmCount();
}

/* ==========================================================
   COUNT SELECTED TYPES IN CURRENT CATEGORY
========================================================== */

function updateMedicalFirmCount() {
    const list = document.getElementById("firmSubtypeList");
    const count = list
        ? list.querySelectorAll('input[type="checkbox"]:checked').length
        : 0;

    const countElement = document.getElementById("medicalSelectedCount");

    if (countElement) {
        countElement.textContent = count;
    }
}

/* ==========================================================
   RESET CURRENT CATEGORY
========================================================== */

function resetMedicalFirmTypes() {
    const list = document.getElementById("firmSubtypeList");
    if (!list) return;

    list.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
        checkbox.checked = false;
    });

    updateMedicalFirmCount();
}

/* ==========================================================
   SAVE SELECTED TYPES
========================================================== */


async function saveMedicalFirmTypes() {
    const saveButton = document.getElementById("firmSave");

    if (!saveButton) return;

    // Capture the current category's latest selections.
    const list = document.getElementById("firmSubtypeList");

    if (list) {
        savedSelectedFirmTypes[activeMedicalFirmCategory] =
            Array.from(
                list.querySelectorAll('input[type="checkbox"]:checked')
            ).map(input => input.dataset.firmName);
    }

    // Send every category together.
    const formData = new FormData();
    formData.append(
        "selected",
        JSON.stringify(savedSelectedFirmTypes)
    );

    try {
        saveButton.disabled = true;

        const response = await fetch(
            "api/medical-firm-types/save.php",
            {
                method: "POST",
                credentials: "include",
                body: formData
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Failed to save medical firm types."
            );
        }

        alert("All category selections saved successfully.");

    } catch (error) {
        console.error("Medical Firm Save Error:", error);
        alert(error.message || "Unable to save medical firm types.");
    } finally {
        saveButton.disabled = false;
    }
}

/* ==========================================================
   SAFE TEXT FOR HTML
========================================================== */

function escapeMedicalFirmText(value) {
    return String(value).replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
    })[character]);
}

/* ==========================================================
   START
========================================================== */

document.addEventListener("DOMContentLoaded", initializeMedicalFirmType);
