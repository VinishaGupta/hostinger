/* ==========================================================
                 CONTROLLED BY MODULE
========================================================== */

let publicItems = [];
let privateItems = [];
let activeSelection = "";

/* ==========================================================
                 INITIALIZE
========================================================== */

async function initializeControlledBy() {
    await loadControlledByData();
    setupSearch();
    setupButtons();
}

/* ==========================================================
            FETCH DATA FROM BACKEND & SAVED DB
========================================================== */

async function loadControlledByData() {
    try {
        const publicRes = await fetch("https://livtara.in/multiadmin/Hospital-Admin_Backend/api/public-healthcare/get.php");
        if (publicRes.ok) {
            publicItems = await publicRes.json();
            if (!Array.isArray(publicItems)) publicItems = [];
        }

        const privateRes = await fetch("https://livtara.in/multiadmin/Hospital-Admin_Backend/api/private-healthcare/get.php");
        if (privateRes.ok) {
            privateItems = await privateRes.json();
            if (!Array.isArray(privateItems)) privateItems = [];
        }

        // Fetch saved record from DB
        const savedRes = await fetch("api/controlled-by/get.php", { credentials: "include" });
        if (savedRes.ok) {
            const savedData = await savedRes.json();
            if (savedData.success && savedData.selected) {
                activeSelection = String(savedData.selected).trim();
            }
        }

        renderCards();

    } catch (error) {
        console.error("Controlled By Load Error:", error);
    }
}

function cleanString(str) {
    return String(str || "").replace(/\s+/g, " ").trim().toLowerCase();
}

/* ==========================================================
                 RENDER CARDS
========================================================== */

function renderCards() {
    const publicContainer = document.getElementById("publicGrid");
    const privateContainer = document.getElementById("privateGrid");

    const targetNorm = cleanString(activeSelection);

    if (publicContainer) {
        publicContainer.innerHTML = publicItems.map(item => {
            const isChecked = targetNorm !== "" && cleanString(item.name) === targetNorm;
            const letter = item.name ? item.name.charAt(0).toUpperCase() : "P";
            return `
                <div class="medical-card ${isChecked ? "selected active" : ""}">
                    <input 
                        type="radio" 
                        name="controlledByOption" 
                        id="pub_${item.id}" 
                        value="${item.name}" 
                        ${isChecked ? "checked" : ""} 
                        hidden
                    >
                    <label class="medical-label" for="pub_${item.id}">
                        <div class="badge">${letter}</div>
                        <h3>${item.name}</h3>
                        <p>Healthcare Authority</p>
                        <div class="tick"><i class="fa-solid fa-check"></i></div>
                    </label>
                </div>
            `;
        }).join("");
    }

    if (privateContainer) {
        privateContainer.innerHTML = privateItems.map(item => {
            const isChecked = targetNorm !== "" && cleanString(item.name) === targetNorm;
            const letter = item.name ? item.name.charAt(0).toUpperCase() : "P";
            return `
                <div class="medical-card ${isChecked ? "selected active" : ""}">
                    <input 
                        type="radio" 
                        name="controlledByOption" 
                        id="priv_${item.id}" 
                        value="${item.name}" 
                        ${isChecked ? "checked" : ""} 
                        hidden
                    >
                    <label class="medical-label" for="priv_${item.id}">
                        <div class="badge">${letter}</div>
                        <h3>${item.name}</h3>
                        <p>Healthcare Authority</p>
                        <div class="tick"><i class="fa-solid fa-check"></i></div>
                    </label>
                </div>
            `;
        }).join("");
    }

    attachRadioEvents();
    updateSelectedLabel();
}

/* ==========================================================
                 RADIO EVENTS & EXCLUSIVE TOGGLE
========================================================== */

function attachRadioEvents() {
    document.querySelectorAll("input[name='controlledByOption']").forEach(radio => {
        radio.addEventListener("change", function () {
            if (this.checked) {
                activeSelection = this.value;

                // Sync card active/selected classes
                document.querySelectorAll(".medical-card").forEach(card => {
                    const r = card.querySelector("input[name='controlledByOption']");
                    if (r && r.checked) {
                        card.classList.add("selected", "active");
                    } else {
                        card.classList.remove("selected", "active");
                    }
                });

                updateSelectedLabel();
            }
        });
    });
}

function updateSelectedLabel() {
    const label = document.getElementById("controlledSelectedName");
    if (label) {
        label.innerText = activeSelection || "None";
    }
}

/* ==========================================================
                 SEARCH FILTER
========================================================== */

function setupSearch() {
    const searchInput = document.getElementById("controlledSearch");
    if (!searchInput) return;

    searchInput.addEventListener("input", function () {
        const query = this.value.toLowerCase().trim();

        document.querySelectorAll("#publicGrid .medical-card, #privateGrid .medical-card").forEach(card => {
            const title = card.querySelector("h3")?.innerText.toLowerCase() || "";
            card.style.display = title.includes(query) ? "" : "none";
        });
    });
}

/* ==========================================================
                 BUTTONS (RESET & SAVE)
========================================================== */

function setupButtons() {
    const resetBtn = document.querySelector(".controlled-reset");
    if (resetBtn) {
        resetBtn.addEventListener("click", () => {
            document.querySelectorAll("input[name='controlledByOption']").forEach(r => r.checked = false);
            document.querySelectorAll(".medical-card").forEach(c => c.classList.remove("selected", "active"));
            activeSelection = "";
            updateSelectedLabel();
        });
    }

    const saveBtn = document.querySelector(".save-controlled");
    if (saveBtn) {
        const cleanSaveBtn = saveBtn.cloneNode(true);
        saveBtn.parentNode.replaceChild(cleanSaveBtn, saveBtn);

        cleanSaveBtn.addEventListener("click", async () => {
            if (!activeSelection) {
                alert("Please select a healthcare authority option.");
                return;
            }

            const formData = new FormData();
            formData.append("selected", activeSelection);

            cleanSaveBtn.disabled = true;

            try {
                const response = await fetch("api/controlled-by/save.php", {
                    method: "POST",
                    credentials: "include",
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    if (typeof showSuccessModal === "function") {
                        showSuccessModal(["Controlled By saved successfully."]);
                    } else {
                        alert("Controlled By saved successfully.");
                    }
                } else {
                    alert(result.message || "Unable to save Controlled By.");
                }

            } catch (err) {
                console.error("Save Error:", err);
                alert("Unable to save Controlled By.");
            } finally {
                cleanSaveBtn.disabled = false;
            }
        });
    }
}

document.addEventListener("DOMContentLoaded", initializeControlledBy);