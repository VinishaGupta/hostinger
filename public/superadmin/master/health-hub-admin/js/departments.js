/* ==========================================================
                    DEPARTMENTS
========================================================== */

let departments = [];
let savedSelectedDepartments = [];


/* ==========================================================
                NORMALIZE DEPARTMENT NAME
========================================================== */

function normalizeDepartmentName(name) {

    return String(name ?? "")
        .trim()
        .replace(/\s+/g, " ")
        .toLowerCase();

}


/* ==========================================================
                    API URLS
========================================================== */

const DEPARTMENT_MASTER_API =
    "https://livtara.in/multiadmin/Hospital-Admin_Backend/api/department/get-selected.php";

const DEPARTMENT_GET_API =
    "api/departments/get.php";

const DEPARTMENT_SAVE_API =
    "api/departments/save.php";


/* ==========================================================
                    INITIALIZE
========================================================== */

async function initializeDepartments() {

    await loadDepartments();

    searchDepartments();

    departmentButtons();

}


/* ==========================================================
                    LOAD DEPARTMENTS
========================================================== */

async function loadDepartments() {

    try {

        /* --------------------------------------------------
                    LOAD MASTER DEPARTMENTS
        -------------------------------------------------- */

        const response =
            await fetch(
                DEPARTMENT_MASTER_API
            );


        if (!response.ok) {

            throw new Error(
                "Failed to fetch departments"
            );

        }


        departments =
            await response.json();


        /* --------------------------------------------------
                    LOAD SAVED DEPARTMENTS
        -------------------------------------------------- */

        const savedResponse =
            await fetch(
                DEPARTMENT_GET_API,
                {
                    method: "GET",
                    credentials: "include"
                }
            );


        if (!savedResponse.ok) {

            throw new Error(
                "Failed to fetch saved departments"
            );

        }


       const savedData =
    await savedResponse.json();
    
    // Restore saved department descriptions.
Object.keys(departmentDescriptions).forEach(key => {
    delete departmentDescriptions[key];
});

if (
    savedData &&
    savedData.department_descriptions &&
    typeof savedData.department_descriptions === "object"
) {
    Object.assign(
        departmentDescriptions,
        savedData.department_descriptions
    );
}


/* --------------------------------------------------
                    RESTORE SAVED SELECTION
-------------------------------------------------- */

savedSelectedDepartments = [];

if (
    savedData &&
    Array.isArray(savedData.selected_departments)
) {

    savedSelectedDepartments =
        savedData.selected_departments
            .map(name => normalizeDepartmentName(name))
            .filter(name => name.length > 0);

}

        console.log(
            "Selected Departments Loaded:",
            savedSelectedDepartments
        );


        /* --------------------------------------------------
                    CREATE CARDS
        -------------------------------------------------- */

        createDepartmentCards(
            departments,
            savedSelectedDepartments
        );


        /* --------------------------------------------------
                    UPDATE COUNT
        -------------------------------------------------- */

        updateDepartmentCount();

    }
    catch (error) {

        console.error(
            "Error loading departments:",
            error
        );


        const list =
            document.getElementById(
                "departmentContainer"
            );


        if (list) {

            list.innerHTML = `
                <div class="department-error">
                    Unable to load departments.
                    Please try again.
                </div>
            `;

        }

    }

}


/* ==========================================================
                CREATE DEPARTMENT CARDS
========================================================== */

function createDepartmentCards(
    data,
    selectedDepartments = []
) {

    const list =
        document.getElementById("departmentContainer");


    if (!list) {

        console.error("departmentContainer not found");

        return;
    }


    /* ==========================================================
                       EMPTY DATA
    ========================================================== */

    if (!Array.isArray(data) || data.length === 0) {

        list.innerHTML = `
            <div class="department-empty">
                No departments found.
            </div>
        `;

        updateDepartmentCount();

        return;
    }


    /* ==========================================================
                    CREATE ALL CARDS
    ========================================================== */

    let cardsHTML = "";


    data.forEach(item => {

        const departmentId =
            String(
                item.id ??
                item.department_id ??
                ""
            ).trim();


        const departmentName =
            String(
                item.name ??
                item.department_name ??
                ""
            ).trim();


        if (!departmentName) {
            return;
        }


        const normalizedDepartmentName =
            normalizeDepartmentName(departmentName);


        /* ======================================================
                    CHECK SAVED DEPARTMENT
        ====================================================== */

        const isSelected =
            selectedDepartments.some(
                savedName =>
                    normalizeDepartmentName(savedName) ===
                    normalizedDepartmentName
            );


        const first =
            departmentName
                .charAt(0)
                .toUpperCase();


        /* ======================================================
                         CARD HTML
        ====================================================== */

        
        /* ======================================================
                         CARD HTML
        ====================================================== */

        cardsHTML += `
            <div class="department-card">

                <input
                    type="checkbox"
                    class="department-checkbox"
                    id="department${departmentId}"
                    value="${departmentId}"
                    data-department-id="${departmentId}"
                    data-department-name="${departmentName}"
                    ${isSelected ? "checked" : ""}
                    hidden
                >

                <label
                    class="department-label"
                    for="department${departmentId}"
                >
                    <div class="department-image">
                        <img
                            src="${
                                item.image
                                    ? `https://livtara.in/multiadmin/Hospital-Admin_Backend/uploads/departments/${item.image}`
                                    : "assets/images/no-image.png"
                            }"
                            alt="${departmentName}"
                        >
                    </div>

                    <h3>${departmentName}</h3>

                    <p>Hospital Department</p>

                    <div class="department-tick">
                        <i class="fa-solid fa-check"></i>
                    </div>
                </label>

                <div
                    class="department-description-box"
                    data-id="${departmentId}"
                >
                    <span class="description-text">
                        Click here to add description...
                    </span>
                </div>

            </div>
        `;

    });


    /* ==========================================================
                    INSERT ALL CARDS
    ========================================================== */

    list.innerHTML = cardsHTML;
    
    // Restore descriptions after cards are rendered.
list.querySelectorAll(".department-description-box").forEach(box => {

    const id = box.dataset.id;

    const textElement = box.querySelector(".description-text");

    if (textElement) {

        textElement.textContent =
            departmentDescriptions[id] ||
            "Click here to add description...";

    }

});


/* EVENTS */

// Attach checkbox events.
departmentEvents();

// Attach description events after rendering the cards.
initializeDepartmentDescriptionClicks();

    /* ==========================================================
                          COUNT
    ========================================================== */

    updateDepartmentCount();

}

/* ==========================================================
                    CHECKBOX EVENTS
========================================================== */

function departmentEvents() {

    const checkboxes =
        document.querySelectorAll(
            "#departmentContainer .department-checkbox"
        );


    checkboxes.forEach(check => {

        const card =
            check.closest(".department-card");


        /* Restore selected card appearance */

        if (check.checked && card) {

            card.classList.add("selected");

        }


        check.addEventListener(
            "change",
            function () {

                if (!card) {
                    return;
                }


                if (this.checked) {

                    card.classList.add("selected");

                } else {

                    card.classList.remove("selected");

                }


                updateDepartmentCount();

            }
        );

    });

}


/* ==========================================================
              DEPARTMENT DESCRIPTION EDITOR
========================================================== */

// Store descriptions by department ID.
const departmentDescriptions = {};

let currentEditingDepartmentId = null;


/* ==========================================================
              OPEN DESCRIPTION MODAL
========================================================== */
function openDepartmentDescriptionModal(departmentId, departmentName) {

    const modal = document.getElementById("departmentDescriptionModal");
    const nameElement = document.getElementById("departmentModalName");
    const textarea = document.getElementById("departmentDescriptionInput");
    const countElement = document.getElementById("departmentDescriptionCount");

    if (!modal || !nameElement || !textarea || !countElement) {
        console.error("Department description modal elements are missing.");
        return;
    }

    currentEditingDepartmentId = String(departmentId);

    nameElement.textContent = departmentName;

    textarea.value = departmentDescriptions[currentEditingDepartmentId] || "";

    countElement.textContent = textarea.value.length;

    // Remove any old inline display styles
    modal.style.removeProperty("display");
    modal.style.removeProperty("visibility");
    modal.style.removeProperty("opacity");
    modal.style.removeProperty("pointer-events");

    // Open modal
    modal.classList.add("active");

    textarea.focus();
}


/* ==========================================================
              CLOSE DESCRIPTION MODAL
/* ==========================================================
              CLOSE DESCRIPTION MODAL
========================================================== */
function closeDepartmentDescriptionModal() {

    const modal = document.getElementById("departmentDescriptionModal");

    if (!modal) {
        console.error("Department description modal not found.");
        return;
    }

    // Remove active class
    modal.classList.remove("active");

    // Clear previously applied inline styles
    modal.style.removeProperty("display");
    modal.style.removeProperty("visibility");
    modal.style.removeProperty("opacity");
    modal.style.removeProperty("pointer-events");

    currentEditingDepartmentId = null;

    console.log("Department description modal closed.");

}


/* ==========================================================
              DESCRIPTION CHARACTER LIMIT
========================================================== */


function initializeDepartmentDescriptionEditor() {

    // Prevent duplicate event listeners
    if (document.documentElement.dataset.departmentEditorBound === "true") {
        return;
    }

    document.documentElement.dataset.departmentEditorBound = "true";

    // Character counter
    document.addEventListener("input", function (event) {

        if (event.target.id === "departmentDescriptionInput") {

            const countElement = document.getElementById(
                "departmentDescriptionCount"
            );

            if (countElement) {
                countElement.textContent = event.target.value.length;
            }
        }
    });

    // Handle all modal buttons using event delegation
    document.addEventListener("click", function (event) {

        // SAVE DESCRIPTION
        const saveButton = event.target.closest(
            "#saveDepartmentDescription"
        );

        if (saveButton) {

            event.preventDefault();
            event.stopPropagation();

            if (currentEditingDepartmentId === null) {
                alert("Please select a department first.");
                return;
            }

            const textarea = document.getElementById(
                "departmentDescriptionInput"
            );

            if (!textarea) return;

            const description = textarea.value.trim();

            if (description.length > 50) {
                alert("Maximum 50 characters allowed.");
                return;
            }

            const departmentId = String(
                currentEditingDepartmentId
            );

            // Store description
            departmentDescriptions[departmentId] = description;

            // Update department card
            const boxes = document.querySelectorAll(
                "#departmentContainer .department-description-box"
            );

            boxes.forEach(function (box) {

                if (String(box.dataset.id) === departmentId) {

                    const textElement = box.querySelector(
                        ".description-text"
                    );

                    if (textElement) {
                        textElement.textContent =
                            description || "Click here to add description...";
                    }
                }
            });

            console.log(
                "Department description saved locally:",
                departmentId,
                description
            );

            closeDepartmentDescriptionModal();
            return;
        }

        // CANCEL BUTTON
        if (event.target.closest("#cancelDepartmentDescription")) {

            event.preventDefault();
            closeDepartmentDescriptionModal();
            return;
        }

        // CLOSE BUTTON
        if (event.target.closest("#closeDepartmentDescription")) {

            event.preventDefault();
            closeDepartmentDescriptionModal();
            return;
        }

        // CLICK OUTSIDE MODAL
        const modal = document.getElementById(
            "departmentDescriptionModal"
        );

        if (modal && event.target === modal) {
            closeDepartmentDescriptionModal();
        }

    }, true);

}

/* ==========================================================
              DESCRIPTION BOX CLICK EVENTS
========================================================== */


function initializeDepartmentDescriptionClicks() {
    const container = document.getElementById("departmentContainer");

    if (!container) {
        console.error("Department container not found.");
        return;
    }

    const descriptionBoxes = container.querySelectorAll(
        ".department-description-box"
    );

    console.log("Description boxes found:", descriptionBoxes.length);

    descriptionBoxes.forEach(function (box) {
        // Prevent duplicate listeners when cards are rendered again.
        if (box.dataset.clickHandlerAttached === "true") {
            return;
        }

        box.dataset.clickHandlerAttached = "true";

        box.addEventListener("click", function (event) {
            // Stop the click from selecting the department card.
            event.preventDefault();
            event.stopPropagation();
            event.stopImmediatePropagation();

            const departmentId = box.dataset.id;
            const card = box.closest(".department-card");

            const checkbox = card
                ? card.querySelector(".department-checkbox")
                : null;

            const departmentName =
                checkbox?.dataset.departmentName ||
                card?.querySelector("h3")?.textContent.trim() ||
                "Department";

            console.log("Description clicked:", departmentName, departmentId);

            openDepartmentDescriptionModal(
                departmentId,
                departmentName
            );
        }, true);
    });
}

/* ==========================================================
                    UPDATE COUNT
========================================================== */

function updateDepartmentCount() {

    const count =
        document.querySelectorAll(
            "#departmentContainer input[type='checkbox']:checked"
        ).length;


    const countElement =
        document.getElementById(
            "selectedDepartmentCount"
        );


    if (countElement) {

        countElement.innerText =
            count;

    }

}


/* ==========================================================
                    SEARCH
========================================================== */

function searchDepartments() {

    const search =
        document.getElementById(
            "departmentSearch"
        );


    if (!search) return;


    search.addEventListener(
        "input",
        function () {

            const value =
                this.value
                    .toLowerCase()
                    .trim();


            const filtered =
                departments.filter(
                    item => {

                        const name =
                            String(
                                item.name ??
                                item.department_name ??
                                ""
                            )
                            .toLowerCase()
                            .trim();


                        return name.includes(
                            value
                        );

                    }
                );


            createDepartmentCards(
                filtered,
                savedSelectedDepartments
            );

        }
    );

}


/* ==========================================================
                    BUTTONS
========================================================== */

function departmentButtons() {

    /* --------------------------------------------------
                        RESET
    -------------------------------------------------- */

    const resetButton =
        document.querySelector(
            ".department-reset"
        );


    if (resetButton) {

        resetButton.addEventListener(
            "click",
            () => {

                document
                    .querySelectorAll(
                        "#departmentContainer input[type='checkbox']"
                    )
                    .forEach(box => {

                        box.checked = false;

                    });


                updateDepartmentCount();

            }
        );

    }


    /* --------------------------------------------------
                        SAVE
    -------------------------------------------------- */

    const saveButton =
        document.querySelector(
            ".department-save"
        );


    if (saveButton) {

        saveButton.addEventListener(
            "click",
            async () => {

                /* ------------------------------------------
                    GET CURRENTLY CHECKED DEPARTMENTS
                ------------------------------------------ */

                const selectedCheckboxes =
                    Array.from(
                        document.querySelectorAll(
                            "#departmentContainer input[type='checkbox']:checked"
                        )
                    );


                /* ------------------------------------------
                    GET SELECTED NAMES
                ------------------------------------------ */

                const selectedNames =
                    selectedCheckboxes.map(
                        checkbox =>
                            String(
                                checkbox.dataset.departmentName
                            ).trim()
                    );


                console.log(
                    "Selected Department Names:",
                    selectedNames
                );


                /* ------------------------------------------
                    CREATE SAVE PAYLOAD
                ------------------------------------------ */

                const departmentsPayload =
                    departments.map(
                        item => {

                            const id =
                                String(
                                    item.id ??
                                    item.department_id ??
                                    ""
                                ).trim();


                            const name =
                                String(
                                    item.name ??
                                    item.department_name ??
                                    ""
                                ).trim();


                            const normalizedName =
                                normalizeDepartmentName(
                                    name
                                );


                            return {

                                department_id:
                                    id,

                                department_name:
                                    name,

                                selected:
                                    selectedNames.some(
                                        selectedName =>
                                            normalizeDepartmentName(
                                                selectedName
                                            ) ===
                                            normalizedName
                                    )
                                        ? 1
                                        : 0

                            };

                        }
                    );


                console.log(
                    "Department Payload:",
                    departmentsPayload
                );


                /* ------------------------------------------
                    SAVE TO BACKEND
                ------------------------------------------ */

                try {

                    const response =
                        await fetch(
                            DEPARTMENT_SAVE_API,
                            {
                                method: "POST",

                                headers: {
                                    "Content-Type":
                                        "application/json"
                                },

                                credentials:
                                    "include",

                              body: JSON.stringify({
                                    departments: departmentsPayload,
                                
                                    department_descriptions: departmentDescriptions
                                })

                            }
                        );


                    const result =
                        await response.json();


                    console.log(
                        "Department Save Result:",
                        result
                    );


                    /* --------------------------------------
                            SAVE SUCCESS
                    -------------------------------------- */

                    if (
                        result.status ===
                        "success"
                    ) {

                        savedSelectedDepartments =
                            selectedNames.map(
                                name =>
                                    normalizeDepartmentName(
                                        name
                                    )
                            );


                        updateDepartmentCount();


                        showSuccessModal([
                            "Departments saved successfully."
                        ]);

                    }


                    /* --------------------------------------
                            SAVE ERROR
                    -------------------------------------- */

                    else {

                        alert(
                            result.message ||
                            "Unable to save departments."
                        );

                    }

                }
                catch (error) {

                    console.error(
                        "Department Save Error:",
                        error
                    );


                    alert(
                        "Something went wrong while saving departments."
                    );

                }

            }
        );

    }

}


/* ==========================================================
                    START MODULE
========================================================== */

document.addEventListener("DOMContentLoaded", function () {

    initializeDepartmentDescriptionEditor();

    initializeDepartmentDescriptionClicks();

    initializeDepartments();

});