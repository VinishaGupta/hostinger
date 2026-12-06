
// /* ==========================================================
//         DOCTOR SPECIALIZATION MANAGEMENT

//         FRONTEND + BACKEND INTEGRATION

//         GET:
//         ../api/doctor/specializations.php

//         POST:
//         ../api/doctor/specializations.php

//         English specialization:
//         Backend controlled / READ ONLY.

//         Hindi and Regional Language:
//         Doctor editable.

//         No demo data is used.
// ========================================================== */


// /* ==========================================================
//                     API CONFIGURATION
// ========================================================== */

// // Backend developer can change this endpoint if required.

// const SPECIALIZATION_API_URL =
//     "../api/doctor/specializations.php";


// /* ==========================================================
//                     INITIALIZE SECTION
// ========================================================== */

// async function initializeSpecialization() {

//     const section =
//         document.getElementById("specializationSection");

//     if (!section) return;


//     const list =
//         section.querySelector("#specializationList");

//     const saveButton =
//         section.querySelector("#saveSpecializationBtn");


//     if (!list || !saveButton) return;


//     // Prevent duplicate event listeners.

//     if (saveButton.dataset.initialized === "true") {
//         return;
//     }

//     saveButton.dataset.initialized = "true";


//     // Save button event.

//     saveButton.addEventListener(
//         "click",
//         saveSpecializationTranslations
//     );


//     // Load backend specializations.

//     await loadSpecializations();

// }


// /* ==========================================================
//                     LOAD SPECIALIZATIONS
// ========================================================== */

// async function loadSpecializations() {

//     const list =
//         document.getElementById("specializationList");

//     const saveButton =
//         document.getElementById("saveSpecializationBtn");

//     const count =
//         document.getElementById("specializationCount");


//     if (!list) return;


//     list.innerHTML = `

//         <div class="specialization-loading">

//             <div class="specialization-spinner"></div>

//             <span>
//                 Loading specializations...
//             </span>

//         </div>

//     `;


//     if (saveButton) {
//         saveButton.disabled = true;
//     }


//     try {

//         const response = await fetch(
//             SPECIALIZATION_API_URL,
//             {
//                 method: "GET",

//                 credentials: "same-origin",

//                 headers: {
//                     "Accept": "application/json"
//                 }
//             }
//         );


//         if (!response.ok) {

//             throw new Error(
//                 "Unable to retrieve specializations."
//             );

//         }


//         const result =
//             await response.json();


//         if (result.success === false) {

//             throw new Error(
//                 result.message ||
//                 "Unable to load specializations."
//             );

//         }


//         /*
//         EXPECTED BACKEND RESPONSE:

//         {
//             "success": true,

//             "data": [
//                 {
//                     "specialization_id": 1,
//                     "specialization_name": "Cardiology",
//                     "hindi_name": "हृदय रोग",
//                     "regional_name": ""
//                 },

//                 {
//                     "specialization_id": 2,
//                     "specialization_name": "Neurology",
//                     "hindi_name": "",
//                     "regional_name": ""
//                 }
//             ]
//         }

//         */


//         let specializations = [];

//         if (Array.isArray(result.data)) {

//             specializations = result.data;

//         }

//         else if (
//             result.data &&
//             Array.isArray(result.data.specializations)
//         ) {

//             specializations =
//                 result.data.specializations;

//         }

//         else if (
//             Array.isArray(result.specializations)
//         ) {

//             specializations =
//                 result.specializations;

//         }


//         renderSpecializations(specializations);


//         if (count) {

//             count.innerText =
//                 specializations.length +
//                 (
//                     specializations.length === 1
//                         ? " Specialization"
//                         : " Specializations"
//                 );

//         }


//         if (saveButton) {

//             saveButton.disabled =
//                 specializations.length === 0;

//         }


//     }

//     catch (error) {

//         console.error(
//             "Specialization loading error:",
//             error
//         );


//         list.innerHTML = `

//             <div class="specialization-error">

//                 <i class="fa-solid fa-triangle-exclamation"></i>

//                 <h3>Unable to Load Specializations</h3>

//                 <p>
//                     ${escapeSpecializationText(error.message)}
//                 </p>

//                 <button
//                     type="button"
//                     class="specialization-retry-button"
//                     onclick="loadSpecializations()"
//                 >
//                     Try Again
//                 </button>

//             </div>

//         `;

//     }

// }


// /* ==========================================================
//                     RENDER SPECIALIZATIONS
// ========================================================== */

// function renderSpecializations(specializations) {

//     const list =
//         document.getElementById("specializationList");


//     const saveButton =
//         document.getElementById("saveSpecializationBtn");


//     if (!list) return;


//     list.innerHTML = "";


//     /*
//     EMPTY STATE
//     */

//     if (!specializations.length) {

//         list.innerHTML = `

//             <div class="specialization-empty">

//                 <i class="fa-solid fa-stethoscope"></i>

//                 <h3>No Specializations Available</h3>

//                 <p>
//                     Your specializations have not been
//                     assigned yet. Please contact
//                     hospital administration.
//                 </p>

//             </div>

//         `;


//         if (saveButton) {
//             saveButton.disabled = true;
//         }

//         return;

//     }


//     /*
//     DYNAMIC ROW GENERATION

//     The number of rows depends entirely on
//     the backend response.

//     No fixed specialization limit.
//     */


//     specializations.forEach(specialization => {

//         const row =
//             document.createElement("div");


//         row.className =
//             "specialization-row";


//         row.dataset.specializationId =
//             specialization.specialization_id;


//         /*
//         ENGLISH SPECIALIZATION
//         READ ONLY
//         */

//         const englishField =
//             createSpecializationField(
//                 "English Specialization",
//                 specialization.specialization_name || "",
//                 "locked"
//             );


//         /*
//         HINDI SPECIALIZATION
//         EDITABLE
//         */

//         const hindiField =
//             createSpecializationField(
//                 "Hindi",
//                 specialization.hindi_name || "",
//                 "hindi"
//             );


//         /*
//         REGIONAL LANGUAGE SPECIALIZATION
//         EDITABLE
//         */

//         const regionalField =
//             createSpecializationField(
//                 "Regional Language",
//                 specialization.regional_name || "",
//                 "regional"
//             );


//         row.appendChild(englishField);

//         row.appendChild(hindiField);

//         row.appendChild(regionalField);


//         list.appendChild(row);

//     });


//     if (saveButton) {

//         saveButton.disabled = false;

//     }

// }


// /* ==========================================================
//                     CREATE INPUT FIELD
// ========================================================== */

// function createSpecializationField(
//     labelText,
//     value,
//     fieldType
// ) {

//     const field =
//         document.createElement("div");


//     field.className =
//         "specialization-field";


//     const label =
//         document.createElement("label");


//     label.textContent =
//         labelText;


//     const input =
//         document.createElement("input");


//     input.type = "text";

//     input.value = value;

//     input.autocomplete = "off";


//     /*
//     ENGLISH FIELD
//     */

//     if (fieldType === "locked") {

//         input.readOnly = true;

//         input.classList.add(
//             "specialization-locked"
//         );

//         input.setAttribute(
//             "aria-readonly",
//             "true"
//         );


//         const wrapper =
//             document.createElement("div");


//         wrapper.className =
//             "specialization-english-wrapper";


//         const lockIcon =
//             document.createElement("i");


//         lockIcon.className =
//             "fa-solid fa-lock specialization-lock-icon";


//         wrapper.appendChild(input);

//         wrapper.appendChild(lockIcon);


//         field.appendChild(label);

//         field.appendChild(wrapper);


//         return field;

//     }


//     /*
//     HINDI / REGIONAL INPUTS
//     */

//     input.dataset.field =
//         fieldType;


//     input.placeholder =
//         fieldType === "hindi"
//             ? "Enter Hindi name"
//             : "Enter regional language name";


//     field.appendChild(label);

//     field.appendChild(input);


//     return field;

// }


// /* ==========================================================
//                 SAVE SPECIALIZATION TRANSLATIONS
// ========================================================== */

// async function saveSpecializationTranslations() {

//     const section =
//         document.getElementById("specializationSection");


//     if (!section) return;


//     const saveButton =
//         section.querySelector("#saveSpecializationBtn");


//     const rows =
//         section.querySelectorAll(
//             ".specialization-row"
//         );


//     if (!rows.length) return;


//     if (saveButton.disabled) return;


//     /*
//     COLLECT TRANSLATIONS

//     English specialization names are NOT sent
//     as editable data.

//     Backend identifies each specialization
//     using specialization_id.
//     */


//     const specializations = [];


//     rows.forEach(row => {

//         const specializationId =
//             row.dataset.specializationId;


//         const hindiInput =
//             row.querySelector(
//                 '[data-field="hindi"]'
//             );


//         const regionalInput =
//             row.querySelector(
//                 '[data-field="regional"]'
//             );


//         specializations.push({

//             specialization_id:
//                 specializationId,

//             hindi_name:
//                 hindiInput.value.trim(),

//             regional_name:
//                 regionalInput.value.trim()

//         });

//     });


//     /*
//     SAVE BUTTON LOADING STATE
//     */

//     const originalButtonHTML =
//         saveButton.innerHTML;


//     saveButton.disabled = true;

//     saveButton.classList.add("saving");


//     saveButton.innerHTML = `

//         <i class="fa-solid fa-spinner fa-spin"></i>

//         <span>Saving...</span>

//     `;


//     try {

//         const response = await fetch(
//             SPECIALIZATION_API_URL,
//             {

//                 method: "POST",

//                 credentials: "same-origin",

//                 headers: {

//                     "Content-Type": "application/json",

//                     "Accept": "application/json"

//                 },

//                 body: JSON.stringify({

//                     specializations: specializations

//                 })

//             }
//         );


//         const result =
//             await response.json();


//         if (
//             !response.ok ||
//             result.success !== true
//         ) {

//             throw new Error(
//                 result.message ||
//                 "Unable to save specialization translations."
//             );

//         }


//         /*
//         SUCCESS

//         Backend has confirmed that translations
//         have been saved.
//         */


//         showSpecializationToast(
//             result.message ||
//             "Specialization translations saved successfully.",
//             "success"
//         );


//     }

//     catch (error) {

//         console.error(
//             "Specialization saving error:",
//             error
//         );


//         showSpecializationToast(
//             error.message ||
//             "Something went wrong while saving.",
//             "error"
//         );

//     }

//     finally {

//         saveButton.disabled = false;

//         saveButton.classList.remove("saving");

//         saveButton.innerHTML =
//             originalButtonHTML;

//     }

// }


// /* ==========================================================
//                     TOAST NOTIFICATION
// ========================================================== */

// let specializationToastTimer = null;


// function showSpecializationToast(
//     message,
//     type = "success"
// ) {

//     const toast =
//         document.getElementById(
//             "specializationToast"
//         );


//     const toastMessage =
//         document.getElementById(
//             "specializationToastMessage"
//         );


//     const toastIcon =
//         document.getElementById(
//             "specializationToastIcon"
//         );


//     if (!toast || !toastMessage || !toastIcon) {
//         return;
//     }


//     clearTimeout(
//         specializationToastTimer
//     );


//     toastMessage.textContent =
//         message;


//     toast.classList.remove(
//         "error",
//         "show"
//     );


//     if (type === "success") {

//         toastIcon.className =
//             "fa-solid fa-circle-check";

//     }

//     else {

//         toast.classList.add("error");

//         toastIcon.className =
//             "fa-solid fa-circle-exclamation";

//     }


//     // Display notification.

//     requestAnimationFrame(() => {

//         toast.classList.add("show");

//     });


//     // Automatically hide notification.

//     specializationToastTimer =
//         setTimeout(() => {

//             toast.classList.remove("show");

//         }, 3000);

// }


// /* ==========================================================
//                 ESCAPE BACKEND TEXT
// ========================================================== */

// function escapeSpecializationText(value) {

//     const div =
//         document.createElement("div");


//     div.textContent =
//         String(value);


//     return div.innerHTML;

// }


//////////////////////////////////////////////////////////
// above code is with the api response and below code is with the demo data
///////////////////////////////////////////////////////////


/* ==========================================================
        DOCTOR SPECIALIZATION MANAGEMENT

        FRONTEND DEMO MODE

        DEMO MODE:
        - Uses frontend sample specialization data.
        - English names are read-only.
        - Hindi and regional names are editable.
        - Saves translations in localStorage.
        - No backend API calls are made.

        BACKEND INTEGRATION:
        Backend developer will replace the demo
        data loading and saving functions with APIs.
========================================================== */


const SPECIALIZATION_DEMO_MODE = false;

const SPECIALIZATION_API_URL =
    "api/doctor/specializations.php";


/* ==========================================================
                    STORAGE CONFIGURATION
========================================================== */

const SPECIALIZATION_STORAGE_KEY =
    "doctorSpecializationTranslations";



    // Frontend-only description storage.
    // These descriptions are NOT connected to any backend API.
    const SPECIALIZATION_DESCRIPTION_STORAGE_KEY =
        "doctorSpecializationDescriptions";


/* ==========================================================
                    DEMO SPECIALIZATION DATA

        Backend developer will replace this with
        the actual logged-in doctor's specializations.
========================================================== */

const SPECIALIZATION_DEMO_DATA = [

    {
        specialization_id: 1,
        specialization_name: "Cardiology",
        hindi_name: "",
        regional_name: ""
    },

    {
        specialization_id: 2,
        specialization_name: "Neurology",
        hindi_name: "",
        regional_name: ""
    },

    {
        specialization_id: 3,
        specialization_name: "Orthopedics",
        hindi_name: "",
        regional_name: ""
    },

    {
        specialization_id: 4,
        specialization_name: "Dermatology",
        hindi_name: "",
        regional_name: ""
    },

    {
        specialization_id: 5,
        specialization_name: "Pediatrics",
        hindi_name: "",
        regional_name: ""
    }

];


let specializationData = [];


/* ==========================================================
                    INITIALIZE SECTION
========================================================== */

function initializeSpecialization() {

    const section =
        document.getElementById("specializationSection");

    if (!section) return;


    const saveButton =
        section.querySelector("#saveSpecializationBtn");


    if (!saveButton) return;


    if (saveButton.dataset.initialized === "true") {
        renderSpecializations(specializationData);
        return;
    }


    saveButton.dataset.initialized = "true";


    saveButton.addEventListener(
        "click",
        saveSpecializationTranslations
    );
    
    initializeSpecializationDescriptions();

    loadSpecializations();

}


/* ==========================================================
                    LOAD SPECIALIZATIONS
========================================================== */


async function loadSpecializations() {

    const list = document.getElementById(
        "specializationList"
    );

    const count = document.getElementById(
        "specializationCount"
    );

    const saveButton = document.getElementById(
        "saveSpecializationBtn"
    );

    if (!list) return;

    list.innerHTML = `
        <div class="specialization-loading">
            <div class="specialization-spinner"></div>
            <span>Loading specializations...</span>
        </div>
    `;

    if (saveButton) {
        saveButton.disabled = true;
    }

    try {

        const response = await fetch(
            SPECIALIZATION_API_URL,
            {
                method: "GET",
                credentials: "same-origin",
                headers: {
                    "Accept": "application/json"
                }
            }
        );
const responseText = await response.text();

let result;

try {
    result = JSON.parse(responseText);
} catch (error) {
    console.error("Invalid API response:", responseText);

    throw new Error(
        "Server returned invalid response. Check PHP error."
    );
}

if (!response.ok || result.success !== true) {
    console.error("Specialization API response:", result);

    throw new Error(
        result.message || `Server error: HTTP ${response.status}`
    );
}

        if (!result.success) {
            throw new Error(
                result.message || "Unable to load specializations."
            );
        }

const specializations =
    result.data?.specializations || [];

specializationData = specializations;

// renderSpecializations(specializationData);

// Load descriptions returned by database
const descriptions = result.data?.descriptions || [];

for (let i = 1; i <= 5; i++) {

    const textarea = document.getElementById(
        `specializationDescription${i}`
    );

    if (textarea) {
        textarea.value = descriptions[i - 1] || "";
        updateSpecializationDescriptionCounter(i);
    }
}
        renderSpecializations(specializationData);

        if (count) {
            count.innerText =
                specializationData.length +
                (specializationData.length === 1
                    ? " Specialization"
                    : " Specializations");
        }

    } catch (error) {

        console.error(
            "Specialization API Error:",
            error
        );

        list.innerHTML = `
            <div class="specialization-error">
                <h3>Unable to Load Specializations</h3>
                <p>${escapeSpecializationText(error.message)}</p>
                <button
                    type="button"
                    class="specialization-retry-button"
                    onclick="loadSpecializations()"
                >
                    Try Again
                </button>
            </div>
        `;

    }
}

    /*
    BACKEND INTEGRATION:

    Replace this demo loading logic with:

    GET ../api/doctor/specializations.php

    The API should return the logged-in doctor's
    assigned specialization records.
    */




/* ==========================================================
                    RENDER SPECIALIZATIONS
========================================================== */

function renderSpecializations(specializations) {

    const list =
        document.getElementById("specializationList");


    const saveButton =
        document.getElementById("saveSpecializationBtn");


    if (!list) return;


    list.innerHTML = "";


    if (!specializations.length) {

        list.innerHTML = `

            <div class="specialization-empty">

                <i class="fa-solid fa-stethoscope"></i>

                <h3>No Specializations Available</h3>

                <p>
                    Your specializations have not been
                    assigned yet. Please contact
                    hospital administration.
                </p>

            </div>

        `;


        if (saveButton) {
            saveButton.disabled = true;
        }

        return;

    }


    specializations.forEach(specialization => {

        const row =
            document.createElement("div");


        row.className =
            "specialization-row";


        row.dataset.specializationId =
            specialization.specialization_id;


        const englishField =
            createSpecializationField(
                "English Specialization",
                specialization.specialization_name || "",
                "locked"
            );


        const hindiField =
            createSpecializationField(
                "Hindi",
                specialization.hindi_name || "",
                "hindi"
            );


        const regionalField =
            createSpecializationField(
                "Regional Language",
                specialization.regional_name || "",
                "regional"
            );


        row.appendChild(englishField);

        row.appendChild(hindiField);

        row.appendChild(regionalField);


        list.appendChild(row);

    });


    if (saveButton) {
        saveButton.disabled = false;
    }

}


/* ==========================================================
                    CREATE INPUT FIELD
========================================================== */

function createSpecializationField(
    labelText,
    value,
    fieldType
) {

    const field =
        document.createElement("div");


    field.className =
        "specialization-field";


    const label =
        document.createElement("label");


    label.textContent =
        labelText;


    const input =
        document.createElement("input");


    input.type = "text";

    input.value = value;

    input.autocomplete = "off";


    if (fieldType === "locked") {

        input.readOnly = true;

        input.classList.add(
            "specialization-locked"
        );

        input.setAttribute(
            "aria-readonly",
            "true"
        );


        const wrapper =
            document.createElement("div");


        wrapper.className =
            "specialization-english-wrapper";


        const lockIcon =
            document.createElement("i");


        lockIcon.className =
            "fa-solid fa-lock specialization-lock-icon";


        wrapper.appendChild(input);

        wrapper.appendChild(lockIcon);


        field.appendChild(label);

        field.appendChild(wrapper);


        return field;

    }


    input.dataset.field =
        fieldType;


    input.placeholder =
        fieldType === "hindi"
            ? "Enter Hindi name"
            : "Enter regional language name";


    field.appendChild(label);

    field.appendChild(input);


    return field;

}


/* ==========================================================
                    SAVE TRANSLATIONS
========================================================== */


async function saveSpecializationTranslations() {

    const section = document.getElementById(
        "specializationSection"
    );

    if (!section) return;

    const saveButton = section.querySelector(
        "#saveSpecializationBtn"
    );

    const rows = section.querySelectorAll(
        ".specialization-row"
    );

    if (!rows.length || saveButton.disabled) return;

    const specializations = [];

    rows.forEach(row => {

        const specializationId =
            row.dataset.specializationId;

        const hindiInput = row.querySelector(
            '[data-field="hindi"]'
        );

        const regionalInput = row.querySelector(
            '[data-field="regional"]'
        );

        specializations.push({
            specialization_id: specializationId,

            hindi_name: hindiInput
                ? hindiInput.value.trim()
                : "",

            regional_name: regionalInput
                ? regionalInput.value.trim()
                : ""
        });

    });

    // Collect all five descriptions
    const descriptions = [];

    for (let i = 1; i <= 5; i++) {

        const textarea = document.getElementById(
            `specializationDescription${i}`
        );

        descriptions.push(
            textarea ? textarea.value.trim() : ""
        );
    }

    const originalButtonHTML = saveButton.innerHTML;

    saveButton.disabled = true;
    saveButton.classList.add("saving");

    saveButton.innerHTML = `
        <i class="fa-solid fa-spinner fa-spin"></i>
        <span>Saving...</span>
    `;

    try {

        const response = await fetch(
            SPECIALIZATION_API_URL,
            {
                method: "POST",
                credentials: "same-origin",

                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },

                body: JSON.stringify({
                    specializations: specializations,
                    descriptions: descriptions
                })
            }
        );

        const result = await response.json();

        if (!response.ok || result.success !== true) {
            throw new Error(
                result.message || "Unable to save specialization details."
            );
        }

        showSpecializationToast(
            result.message || "Specialization details saved successfully.",
            "success"
        );

        // Reload saved values from database
        await loadSpecializations();

    } catch (error) {

        console.error("Specialization saving error:", error);

        showSpecializationToast(
            error.message || "Unable to save changes.",
            "error"
        );

    } finally {

        saveButton.disabled = specializationData.length === 0;
        saveButton.classList.remove("saving");
        saveButton.innerHTML = originalButtonHTML;

    }
}


/* ==========================================================
                    TOAST NOTIFICATION
========================================================== */

let specializationToastTimer = null;


function showSpecializationToast(
    message,
    type = "success"
) {

    const toast =
        document.getElementById(
            "specializationToast"
        );


    const toastMessage =
        document.getElementById(
            "specializationToastMessage"
        );


    const toastIcon =
        document.getElementById(
            "specializationToastIcon"
        );


    if (!toast || !toastMessage || !toastIcon) return;


    clearTimeout(
        specializationToastTimer
    );


    toastMessage.textContent =
        message;


    toast.classList.remove(
        "error",
        "show"
    );


    if (type === "success") {

        toastIcon.className =
            "fa-solid fa-circle-check";

    }

    else {

        toast.classList.add("error");

        toastIcon.className =
            "fa-solid fa-circle-exclamation";

    }


    requestAnimationFrame(() => {

        toast.classList.add("show");

    });


    specializationToastTimer =
        setTimeout(() => {

            toast.classList.remove("show");

        }, 3000);

}

/* ======================================================
   ADDITIONAL DESCRIPTIONS - FRONTEND ONLY
====================================================== */

function initializeSpecializationDescriptions() {

    // Load previously saved descriptions.
    // loadSpecializationDescriptions();

    // Attach live character counters.
    for (let i = 1; i <= 5; i++) {

        const textarea = document.getElementById(
            `specializationDescription${i}`
        );

        if (!textarea) continue;

        // Avoid duplicate event listeners when section reloads.
        if (textarea.dataset.initialized === "true") continue;

        textarea.dataset.initialized = "true";

        textarea.addEventListener("input", function () {

            updateSpecializationDescriptionCounter(i);

        });

        updateSpecializationDescriptionCounter(i);
    }
}


/* ======================================================
   CHARACTER COUNTER
====================================================== */

function updateSpecializationDescriptionCounter(index) {

    const textarea = document.getElementById(
        `specializationDescription${index}`
    );

    const counter = document.getElementById(
        `specializationDescriptionCount${index}`
    );

    if (!textarea || !counter) return;

    counter.textContent = `${textarea.value.length} / 100`;
}


/* ======================================================
   LOAD SAVED DESCRIPTIONS
====================================================== */

function loadSpecializationDescriptions() {

    let savedDescriptions = [];

    try {

        savedDescriptions = JSON.parse(
            localStorage.getItem(
                SPECIALIZATION_DESCRIPTION_STORAGE_KEY
            ) || "[]"
        );

    } catch (error) {

        console.error("Unable to load descriptions:", error);

    }

    for (let i = 1; i <= 5; i++) {

        const textarea = document.getElementById(
            `specializationDescription${i}`
        );

        if (!textarea) continue;

        textarea.value = savedDescriptions[i - 1] || "";

        updateSpecializationDescriptionCounter(i);
    }
}


/* ======================================================
   SAVE DESCRIPTIONS
====================================================== */

function saveSpecializationDescriptions() {

    const descriptions = [];

    for (let i = 1; i <= 5; i++) {

        const textarea = document.getElementById(
            `specializationDescription${i}`
        );

        descriptions.push(
            textarea ? textarea.value.slice(0, 100) : ""
        );
    }

    try {

        localStorage.setItem(
            SPECIALIZATION_DESCRIPTION_STORAGE_KEY,
            JSON.stringify(descriptions)
        );

        return true;

    } catch (error) {

        console.error("Unable to save descriptions:", error);

        return false;
    }
}

function escapeSpecializationText(value) {
    const div = document.createElement("div");
    div.textContent = String(value ?? "");
    return div.innerHTML;
}
