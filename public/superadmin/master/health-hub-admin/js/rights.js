/* ==========================================================
                            RIGHTS
========================================================== */

let rightsData = {
    english: "",
    hindi: "",
    regional: ""
};

let savedRightsData = {};

let rightsButtonsInitialized = false;


/* ==========================================================
                        API URLS
========================================================== */

const RIGHTS_GET_API =
    "api/rights/get.php";

const RIGHTS_SAVE_API =
    "api/rights/save.php";


/* ==========================================================
                    REGISTRATION NUMBER
========================================================== */

function getRightsRegistrationNumber() {

    if (typeof getRegistrationNumber === "function") {

        const registrationNumber =
            getRegistrationNumber();

        if (registrationNumber) {
            return String(registrationNumber).trim();
        }
    }

    const keys = [
        "registration_number",
        "registrationNumber"
    ];

    for (const key of keys) {

        const value =
            sessionStorage.getItem(key) ||
            localStorage.getItem(key);

        if (value) {
            return String(value).trim();
        }
    }

    return "";
}


/* ==========================================================
                        INITIALIZE
========================================================== */

async function initializeRights() {

    console.log("====================================");
    console.log("RIGHTS INITIALIZATION");
    console.log("====================================");


    setupRightsEditor("rightsEnglish");
    setupRightsEditor("rightsHindi");
    setupRightsEditor("rightsRegional");

setupRightsButtons();

await loadRights();
}


/* ==========================================================
                        LOAD RIGHTS
========================================================== */

async function loadRights() {

    try {

        console.log(
            "Loading saved Rights..."
        );


        const response =
            await fetch(
                RIGHTS_GET_API,
                {
                    method: "GET",
                    credentials: "include"
                }
            );


        console.log(
            "Rights GET HTTP Status:",
            response.status
        );


        const responseText =
            await response.text();


        console.log(
            "Rights GET Raw Response:",
            responseText
        );


        let result;

        try {

            result =
                JSON.parse(responseText);

        }
        catch (jsonError) {

            console.error(
                "Rights GET Invalid JSON:",
                responseText
            );

            return;
        }


        console.log(
            "Rights GET Result:",
            result
        );


        if (
            result &&
            result.success === true
        ) {

            savedRightsData =
                result.data || {};


            const englishEditor =
                document.getElementById(
                    "rightsEnglish"
                );

            const hindiEditor =
                document.getElementById(
                    "rightsHindi"
                );

            const regionalEditor =
                document.getElementById(
                    "rightsRegional"
                );


            if (
                englishEditor &&
                savedRightsData.english !== undefined
            ) {

                englishEditor.innerHTML =
                    savedRightsData.english;

            }


            if (
                hindiEditor &&
                savedRightsData.hindi !== undefined
            ) {

                hindiEditor.innerHTML =
                    savedRightsData.hindi;

            }


            if (
                regionalEditor &&
                savedRightsData.regional !== undefined
            ) {

                regionalEditor.innerHTML =
                    savedRightsData.regional;

            }


            console.log(
                "Saved Rights Restored:",
                savedRightsData
            );

        }

    }
    catch (error) {

        console.error(
            "Error loading rights:",
            error
        );

    }

}


/* ==========================================================
                    EDITOR SETUP
========================================================== */

function setupRightsEditor(id) {

    const editor =
        document.getElementById(id);


    if (
        !editor ||
        editor.dataset.rightsEditorInitialized === "true"
    ) {

        return;
    }


    editor.dataset.rightsEditorInitialized =
        "true";


    editor.addEventListener(
        "keydown",
        function (event) {

            if (event.key !== "Enter") {
                return;
            }


            const selection =
                window.getSelection();


            const node =
                selection &&
                selection.anchorNode;


            const listItem =
                node &&
                (
                    node.nodeType === Node.ELEMENT_NODE
                        ? node
                        : node.parentElement
                )?.closest("li");


            if (
                listItem &&
                editor.contains(listItem)
            ) {

                event.preventDefault();


                document.execCommand(
                    "insertHTML",
                    false,
                    "</li><li>"
                );

            }

        }
    );

}


/* ==========================================================
                        ADD SECTION
========================================================== */

function addRightsSection(
    editorId,
    language
) {

    const editor =
        document.getElementById(editorId);


    if (!editor) {

        console.error(
            "Rights editor not found:",
            editorId
        );

        return;
    }


    const content = {

        en: {
            heading: "New Heading",
            right: "Write right here"
        },

        hi: {
            heading: "नया शीर्षक",
            right: "यहाँ अधिकार लिखें"
        },

        mr: {
            heading:
                "नवीन शीर्षक / ಹೊಸ ಶೀರ್ಷಿಕೆ / নতুন শিরোনাম",

            right:
                "येथे अधिकार लिहा / ಇಲ್ಲಿ ಹಕ್ಕು ಬರೆಯಿರಿ / এখানে অধিকার লিখুন"
        }

    }[language];


    if (!content) {
        return;
    }


    editor.focus();


    editor.insertAdjacentHTML(
        "beforeend",

        `
        <h3>${content.heading}</h3>

        <ul>

            <li>
                ${content.right}
            </li>

        </ul>

        <br>
        `
    );

}


/* ==========================================================
                    BUTTON SETUP
========================================================== */

function setupRightsButtons() {

    console.log(
        "Setting up Rights buttons..."
    );


    if (rightsButtonsInitialized) {

        console.log(
            "Rights buttons already initialized."
        );

        return;

    }


    const saveButton =
        document.querySelector(
            ".save-rights"
        );


    const resetButton =
        document.querySelector(
            ".rights-reset"
        );


    console.log(
        "Rights Save Button:",
        saveButton
    );


    console.log(
        "Rights Reset Button:",
        resetButton
    );


    /* ======================================================
                            RESET
    ====================================================== */

    if (resetButton) {

        resetButton.addEventListener(
            "click",
            function () {

                console.log(
                    "RIGHTS RESET CLICKED"
                );


                if (
                    !confirm(
                        "Clear all rights?"
                    )
                ) {

                    return;

                }


                [
                    "rightsEnglish",
                    "rightsHindi",
                    "rightsRegional"
                ].forEach(
                    function (id) {

                        const editor =
                            document.getElementById(id);


                        if (editor) {

                            editor.innerHTML = "";

                        }

                    }
                );


                console.log(
                    "Rights reset completed."
                );

            }
        );

    }


    /* ======================================================
                            SAVE
    ====================================================== */

    if (!saveButton) {

        console.error(
            "RIGHTS SAVE BUTTON NOT FOUND"
        );

        return;

    }


    saveButton.addEventListener(
        "click",
        saveRights
    );


    rightsButtonsInitialized =
        true;


    console.log(
        "RIGHTS SAVE BUTTON EVENT ATTACHED"
    );

}


/* ==========================================================
                        SAVE RIGHTS
========================================================== */

async function saveRights(event) {

    event.preventDefault();


    console.log(
        "===================================="
    );

    console.log(
        "RIGHTS SAVE BUTTON CLICKED"
    );

    console.log(
        "===================================="
    );


    const saveButton =
        event.currentTarget;


    /* ======================================================
                    PREVENT DOUBLE CLICK
    ====================================================== */

    if (
        saveButton.dataset.saving === "1"
    ) {

        return;

    }


    saveButton.dataset.saving = "1";


    const oldButtonHTML =
        saveButton.innerHTML;


    try {


        /* ==================================================
                    REGISTRATION NUMBER
        ================================================== */

      
        // Registration number will be resolved by the PHP session.
        console.log("Saving Rights for the logged-in hospital.");



        /* ==================================================
                            EDITORS
        ================================================== */

        const englishEditor =
            document.getElementById(
                "rightsEnglish"
            );


        const hindiEditor =
            document.getElementById(
                "rightsHindi"
            );


        const regionalEditor =
            document.getElementById(
                "rightsRegional"
            );


        if (
            !englishEditor ||
            !hindiEditor ||
            !regionalEditor
        ) {

            console.error(
                "Rights editors not found."
            );


            alert(
                "Rights editor not found."
            );

            return;

        }


        /* ==================================================
                        GET HTML
        ================================================== */

        const english =
            englishEditor.innerHTML.trim();


        const hindi =
            hindiEditor.innerHTML.trim();


        const regional =
            regionalEditor.innerHTML.trim();


        /* ==================================================
                    HIDDEN INPUTS
        ================================================== */

        const englishData =
            document.getElementById(
                "rightsEnglishData"
            );


        const hindiData =
            document.getElementById(
                "rightsHindiData"
            );


        const regionalData =
            document.getElementById(
                "rightsRegionalData"
            );


        if (englishData) {
            englishData.value = english;
        }


        if (hindiData) {
            hindiData.value = hindi;
        }


        if (regionalData) {
            regionalData.value = regional;
        }


        /* ==================================================
                            PAYLOAD
        ================================================== */

     
        const payload = {
            english: english,
            hindi: hindi,
            regional: regional
        };



        console.log(
            "Rights Payload:",
            payload
        );


        /* ==================================================
                            SEND
        ================================================== */

        saveButton.disabled =
            true;


        saveButton.innerHTML =
            '<i class="fa-solid fa-spinner fa-spin"></i> Saving...';


        const response =
            await fetch(
                RIGHTS_SAVE_API,
                {

                    method: "POST",

                    headers: {
                        "Content-Type":
                            "application/json"
                    },

                    credentials: "include",

                    body:
                        JSON.stringify(payload)

                }
            );


        console.log(
            "Rights HTTP Status:",
            response.status
        );


        /* ==================================================
                        RAW RESPONSE
        ================================================== */

        const responseText =
            await response.text();


        console.log(
            "Rights Raw Response:",
            responseText
        );


        let result;


        try {

            result =
                JSON.parse(responseText);

        }
        catch (jsonError) {

            console.error(
                "Rights Invalid JSON:",
                responseText
            );


            alert(
                "Server response JSON format madhe nahi."
            );


            return;

        }


        console.log(
            "Rights Save Result:",
            result
        );


        /* ==================================================
                            SUCCESS
        ================================================== */

        if (
            result.success === true ||
            result.status === "success"
        ) {

            savedRightsData = {

                english:
                    english,

                hindi:
                    hindi,

                regional:
                    regional

            };


            console.log(
                "Rights saved successfully."
            );


            if (
                typeof showSuccessModal ===
                "function"
            ) {

                showSuccessModal(
                    [
                        "Rights saved successfully."
                    ]
                );

            }
            else {

                alert(
                    "Rights saved successfully."
                );

            }

        }
        else {

            console.error(
                "Rights Save Failed:",
                result
            );


            alert(
                result.message ||
                "Unable to save rights."
            );

        }


    }
    catch (error) {

        console.error(
            "Rights Save Error:",
            error
        );


        alert(
            "Something went wrong while saving rights."
        );

    }
    finally {

        saveButton.disabled =
            false;


        saveButton.dataset.saving =
            "0";


        saveButton.innerHTML =
            oldButtonHTML;

    }

}