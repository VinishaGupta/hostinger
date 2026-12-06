/* ==========================================================
            HOSPITAL INSTRUCTIONS MODULE
========================================================== */


/* ==========================================================
                API URL
========================================================== */

const INSTRUCTIONS_SAVE_API =
    "https://superadmin.livtara.in/master/health-hub-admin/api/instructions/save.php";

const INSTRUCTIONS_GET_API =
    "https://superadmin.livtara.in/master/health-hub-admin/api/instructions/get.php";


/* ==========================================================
                INITIALIZE
========================================================== */

function initializeInstructions() {

    setupEditor("instructionEnglish");

    setupEditor("instructionHindi");

    setupEditor("instructionRegional");

    loadInstructions();

}


/* ==========================================================
                ADD NEW HEADING
========================================================== */

function addInstructionSection(editorId, language) {

    const editor = document.getElementById(editorId);

    if (!editor) {
        return;
    }

    let heading = "";
    let instruction = "";

    if (language === "en") {

        heading = "New Heading";

        instruction = "Write instruction here";

    }

    if (language === "hi") {

        heading = "नया शीर्षक";

        instruction = "यहाँ निर्देश लिखें";

    }

    if (language === "mr") {

        heading = "नवीन शीर्षक / ಹೊಸ ಶೀರ್ಷಿಕೆ / নতুন শিরোনাম";

        instruction =
            "येथे सूचना लिहा / ಇಲ್ಲಿ ಸೂಚನೆ ಬರೆಯಿರಿ / এখানে নির্দেশ লিখুন";

    }


    editor.focus();


    const html = `

        <h3>${heading}</h3>

        <ul>

            <li>${instruction}</li>

        </ul>

        <br>

    `;


    editor.insertAdjacentHTML(
        "beforeend",
        html
    );

}


/* ==========================================================
        AUTO BULLET WHEN ENTER INSIDE UL
========================================================== */

function setupEditor(id) {

    const editor = document.getElementById(id);

    if (!editor) {
        return;
    }


    /* Prevent duplicate event listeners */

    if (editor.dataset.instructionsInitialized === "true") {
        return;
    }

    editor.dataset.instructionsInitialized = "true";


    editor.addEventListener(
        "keydown",
        function (e) {

            if (e.key !== "Enter") {
                return;
            }


            const selection = window.getSelection();

            if (!selection || !selection.anchorNode) {
                return;
            }


            const node = selection.anchorNode;

            const parent =
                node.nodeType === 3
                    ? node.parentElement
                    : node;


            if (
                parent &&
                parent.tagName === "LI"
            ) {

                e.preventDefault();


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
                RESET
========================================================== */

document.addEventListener(
    "click",
    function (e) {

        if (!e.target.closest(".instruction-reset")) {
            return;
        }


        if (!confirm("Clear all instructions?")) {
            return;
        }


        const english =
            document.getElementById("instructionEnglish");

        const hindi =
            document.getElementById("instructionHindi");

        const regional =
            document.getElementById("instructionRegional");


        if (english) {
            english.innerHTML = "";
        }

        if (hindi) {
            hindi.innerHTML = "";
        }

        if (regional) {
            regional.innerHTML = "";
        }


        const englishData =
            document.getElementById("instructionEnglishData");

        const hindiData =
            document.getElementById("instructionHindiData");

        const regionalData =
            document.getElementById("instructionRegionalData");


        if (englishData) {
            englishData.value = "";
        }

        if (hindiData) {
            hindiData.value = "";
        }

        if (regionalData) {
            regionalData.value = "";
        }

    }
);


/* ==========================================================
                SAVE
========================================================== */

document.addEventListener(
    "click",
    async function (e) {

        if (!e.target.closest(".save-instructions")) {
            return;
        }


        /* ==========================================
                GET EDITOR HTML
        ========================================== */

        const english =
            document.getElementById(
                "instructionEnglish"
            )?.innerHTML || "";


        const hindi =
            document.getElementById(
                "instructionHindi"
            )?.innerHTML || "";


        const regional =
            document.getElementById(
                "instructionRegional"
            )?.innerHTML || "";


        /* ==========================================
                COPY HTML TO HIDDEN INPUTS
        ========================================== */

        const englishData =
            document.getElementById(
                "instructionEnglishData"
            );


        const hindiData =
            document.getElementById(
                "instructionHindiData"
            );


        const regionalData =
            document.getElementById(
                "instructionRegionalData"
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


        /* ==========================================
                PAYLOAD
        ========================================== */

        const data = {

            english: english,

            hindi: hindi,

            regional: regional

        };


        console.log(
            "Instructions Payload:",
            data
        );


        /* ==========================================
                VALIDATION
        ========================================== */

        if (
            english.trim() === "" &&
            hindi.trim() === "" &&
            regional.trim() === ""
        ) {

            alert(
                "Please enter at least one instruction."
            );

            return;
        }


        /* ==========================================
                DISABLE SAVE BUTTON
        ========================================== */

        const saveButton =
            e.target.closest(".save-instructions");


        const originalButtonText =
            saveButton
                ? saveButton.innerHTML
                : "";


        if (saveButton) {

            saveButton.disabled = true;

            saveButton.innerHTML = "Saving...";

        }


        /* ==========================================
                SAVE API
        ========================================== */

        try {

            const response = await fetch(
                INSTRUCTIONS_SAVE_API,
                {
                    method: "POST",

                    credentials: "include",

                    headers: {
                        "Content-Type":
                            "application/json"
                    },

                    body: JSON.stringify(data)
                }
            );


            console.log(
                "Instructions Save HTTP Status:",
                response.status
            );


            const responseText =
                await response.text();


            console.log(
                "Instructions Save Raw Response:",
                responseText
            );


            let result;


            try {

                result =
                    JSON.parse(responseText);

            } catch (jsonError) {

                console.error(
                    "Instructions Save JSON Error:",
                    jsonError
                );


                alert(
                    "Server returned invalid response."
                );


                return;

            }


            console.log(
                "Instructions Save Response:",
                result
            );
console.log(
    "Registration Number:",
    result.registration_number
);

console.log(
    "Affected Rows:",
    result.affected_rows
);

console.log(
    "Save Message:",
    result.message
);

            /* ==========================================
                    SAVE ERROR
            ========================================== */

            if (
                !response.ok ||
                !result.success
            ) {

                console.error(
                    "Instructions Save Error:",
                    result
                );


                alert(
                    result.message ||
                    "Unable to save instructions."
                );


                return;

            }


            /* ==========================================
                    SUCCESS
            ========================================== */

            if (
                typeof showSuccessModal === "function"
            ) {

                showSuccessModal([

                    "Hospital instructions saved successfully.",

                    "Instructions have been saved to database.",

                    "These instructions will appear in User Module."

                ]);

            } else {

                alert(
                    "Instructions saved successfully."
                );

            }

        } catch (error) {

            console.error(
                "Instructions Save Fetch Error:",
                error
            );


            alert(
                "Unable to connect to Instructions API."
            );

        } finally {

            /* ==========================================
                    ENABLE SAVE BUTTON
            ========================================== */

            if (saveButton) {

                saveButton.disabled = false;

                saveButton.innerHTML =
                    originalButtonText;

            }

        }

    }
);


/* ==========================================================
                LOAD SAVED INSTRUCTIONS
========================================================== */

async function loadInstructions() {

    console.log(
        "Loading Hospital Instructions..."
    );


    try {

        const response = await fetch(
            INSTRUCTIONS_GET_API,
            {
                method: "GET",

                credentials: "include"
            }
        );


        console.log(
            "Instructions GET HTTP Status:",
            response.status
        );


        const responseText =
            await response.text();


        console.log(
            "Instructions GET Raw Response:",
            responseText
        );


        let result;


        try {

            result =
                JSON.parse(responseText);

        } catch (jsonError) {

            console.error(
                "Instructions GET JSON Error:",
                jsonError
            );

            return;

        }


        console.log(
            "Instructions GET Response:",
            result
        );


        if (!result.success) {

            console.error(
                "Instructions GET Error:",
                result.message
            );

            return;

        }


        if (!result.data) {

            console.log(
                "No saved instructions found."
            );

            return;

        }


        /* ==========================================
                RESTORE ENGLISH
        ========================================== */

        const english =
            document.getElementById(
                "instructionEnglish"
            );


        if (english) {

            english.innerHTML =
                result.data.english || "";

        }


        /* ==========================================
                RESTORE HINDI
        ========================================== */

        const hindi =
            document.getElementById(
                "instructionHindi"
            );


        if (hindi) {

            hindi.innerHTML =
                result.data.hindi || "";

        }


        /* ==========================================
                RESTORE REGIONAL
        ========================================== */

        const regional =
            document.getElementById(
                "instructionRegional"
            );


        if (regional) {

            regional.innerHTML =
                result.data.regional || "";

        }


        /* ==========================================
                UPDATE HIDDEN INPUTS
        ========================================== */

        const englishData =
            document.getElementById(
                "instructionEnglishData"
            );


        const hindiData =
            document.getElementById(
                "instructionHindiData"
            );


        const regionalData =
            document.getElementById(
                "instructionRegionalData"
            );


        if (englishData) {

            englishData.value =
                result.data.english || "";

        }


        if (hindiData) {

            hindiData.value =
                result.data.hindi || "";

        }


        if (regionalData) {

            regionalData.value =
                result.data.regional || "";

        }


        console.log(
            "Hospital Instructions loaded successfully."
        );

    } catch (error) {

        console.error(
            "Instructions GET Fetch Error:",
            error
        );

    }

}


/* ==========================================================
                INITIALIZE ON PAGE LOAD
========================================================== */

document.addEventListener(
    "DOMContentLoaded",
    function () {

        initializeInstructions();

    }
);