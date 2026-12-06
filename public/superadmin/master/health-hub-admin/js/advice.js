/* ==========================================================
                HOSPITAL ADVICE MODULE
========================================================== */


/* ==========================================================
                INITIALIZE ADVICE
========================================================== */

async function initializeAdvice() {

    setupAdviceEditor("adviceEnglish");
    setupAdviceEditor("adviceHindi");
    setupAdviceEditor("adviceRegional");

    await loadSavedAdvice();
}

async function loadSavedAdvice() {

    const englishEditor =
        document.getElementById("adviceEnglish");

    const hindiEditor =
        document.getElementById("adviceHindi");

    const regionalEditor =
        document.getElementById("adviceRegional");

    if (!englishEditor || !hindiEditor || !regionalEditor) {
        return;
    }

    try {

        const response = await fetch(
            "https://superadmin.livtara.in/master/health-hub-admin/api/advice/get.php",
            {
                method: "GET",
                credentials: "include",
                cache: "no-store"
            }
        );

        const result = await response.json();

        if (!response.ok || result.success !== true) {
            console.error("Failed to load advice:", result);
            return;
        }

        // No database record: retain the default editor content.
        if (!result.data) {
            return;
        }

        // Restore the saved HTML for each language.
        englishEditor.innerHTML =
            result.data.english ?? "";

        hindiEditor.innerHTML =
            result.data.hindi ?? "";

        regionalEditor.innerHTML =
            result.data.regional ?? "";

        console.log(
            "Advice loaded for registration number:",
            result.registration_number
        );

    } catch (error) {

        console.error("Error loading saved advice:", error);

    }
}


/* ==========================================================
                ADD ADVICE SECTION
========================================================== */

function addAdviceSection(editorId, language) {

    const editor =
        document.getElementById(editorId);

    if (!editor) {

        console.error(
            "Advice editor not found:",
            editorId
        );

        return;
    }


    let heading = "";

    let advice = "";


    if (language === "en") {

        heading = "New Heading";

        advice = "Write advice here";

    }


    if (language === "hi") {

        heading = "नया शीर्षक";

        advice = "यहाँ सलाह लिखें";

    }


    if (language === "mr") {

        heading = `
            नवीन शीर्षक
            /
            ಹೊಸ ಶೀರ್ಷಿಕೆ
            /
            নতুন শিরোনাম
        `;

        advice = `
            येथे सल्ला लिहा
            /
            ಇಲ್ಲಿ ಸಲಹೆ ಬರೆಯಿರಿ
            /
            এখানে পরামর্শ লিখুন
        `;

    }


    editor.focus();


    const html = `
        <h3>${heading}</h3>

        <ul>
            <li>${advice}</li>
        </ul>

        <br>
    `;


    editor.insertAdjacentHTML(
        "beforeend",
        html
    );

}


/* ==========================================================
                EDITOR SETUP
========================================================== */

function setupAdviceEditor(id) {

    const editor =
        document.getElementById(id);

    if (!editor) {

        return;

    }


    editor.addEventListener(
        "keydown",
        function (e) {

            if (e.key !== "Enter") {

                return;

            }


            const selection =
                window.getSelection();

            if (!selection) {

                return;

            }


            const node =
                selection.anchorNode;

            if (!node) {

                return;

            }


            const parent =
                node.parentElement;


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
                RESET ADVICE
========================================================== */

document.addEventListener(
    "click",
    function (e) {

        const resetButton =
            e.target.closest(".advice-reset");


        if (!resetButton) {

            return;

        }


        if (!confirm("Clear all advice?")) {

            return;

        }


        const english =
            document.getElementById(
                "adviceEnglish"
            );

        const hindi =
            document.getElementById(
                "adviceHindi"
            );

        const regional =
            document.getElementById(
                "adviceRegional"
            );


        if (english) {

            english.innerHTML = "";

        }


        if (hindi) {

            hindi.innerHTML = "";

        }


        if (regional) {

            regional.innerHTML = "";

        }

    }
);


/* ==========================================================
                SAVE ADVICE
========================================================== */

document.addEventListener(
    "click",
    async function (e) {

        const btn =
            e.target.closest(".save-advice");


        if (!btn) {

            return;

        }


        console.log(
            "SAVE ADVICE BUTTON CLICKED"
        );


        /* --------------------------------------------------
                GET EDITORS
        -------------------------------------------------- */

        const englishEditor =
            document.getElementById(
                "adviceEnglish"
            );

        const hindiEditor =
            document.getElementById(
                "adviceHindi"
            );

        const regionalEditor =
            document.getElementById(
                "adviceRegional"
            );


        if (
            !englishEditor ||
            !hindiEditor ||
            !regionalEditor
        ) {

            console.error(
                "Advice editor not found."
            );

            alert(
                "Advice editor not found."
            );

            return;

        }


        /* --------------------------------------------------
                GET NEW DATA
        -------------------------------------------------- */

        const english =
            englishEditor.innerHTML.trim();

        const hindi =
            hindiEditor.innerHTML.trim();

        const regional =
            regionalEditor.innerHTML.trim();


        /* --------------------------------------------------
                PAYLOAD
        -------------------------------------------------- */

        const data = {

            english: english,

            hindi: hindi,

            regional: regional

        };


        console.log(
            "NEW ADVICE DATA BEING SENT:",
            data
        );


        /* --------------------------------------------------
                SAVE API
        -------------------------------------------------- */

        try {

            const response =
                await fetch(
                    "https://superadmin.livtara.in/master/health-hub-admin/api/advice/save.php",
                    {
                        method: "POST",

                        credentials: "include",

                        headers: {
                            "Content-Type":
                                "application/json"
                        },

                        body:
                            JSON.stringify(data)
                    }
                );


            /* --------------------------------------------------
                    READ RESPONSE
            -------------------------------------------------- */

            const responseText =
                await response.text();


            console.log(
                "Advice API Raw Response:",
                responseText
            );


            let result;


            try {

                result =
                    JSON.parse(responseText);

            } catch (jsonError) {

                console.error(
                    "Invalid JSON response:",
                    responseText
                );

                alert(
                    "Server returned invalid response."
                );

                return;

            }


            console.log(
                "ADVICE SAVE API RESPONSE:",
                result
            );


            /* --------------------------------------------------
                    SUCCESS
            -------------------------------------------------- */

            if (
                result.success === true ||
                result.status === "success"
            ) {

                console.log(
                    "DATABASE SAVED DATA:",
                    result.data
                );


                if (
                    typeof showSuccessModal ===
                    "function"
                ) {

                    showSuccessModal([
                        "Hospital advice saved successfully.",
                        "Advice has been sent to backend.",
                        "This advice will appear in User Module."
                    ]);

                } else {

                    alert(
                        "Hospital advice saved successfully."
                    );

                }


                return;

            }


            /* --------------------------------------------------
                    ERROR
            -------------------------------------------------- */

            console.error(
                "Advice Save Error:",
                result
            );


            alert(
                "Failed to save advice: " +
                (
                    result.message ||
                    "Unknown server error."
                )
            );

        } catch (error) {

            console.error(
                "Advice API Error:",
                error
            );


            alert(
                "Server error. Please check save.php."
            );

        }

    }
);


/* ==========================================================
                JS LOADED
========================================================== */

console.log(
    "ADVICE JS LOADED"
);