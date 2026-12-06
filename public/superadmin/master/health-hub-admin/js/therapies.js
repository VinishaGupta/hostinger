/* ==========================================================
                    THERAPIES
========================================================== */

let therapies = [];
let savedSelectedTherapies = [];


/* ==========================================================
                    INITIALIZE
========================================================== */

async function initializeTherapies() {

    await loadTherapies();

    searchTherapies();

    therapyButtons();

}


/* ==========================================================
                    LOAD THERAPIES FROM DATABASE
========================================================== */

async function loadTherapies() {

    try {

        /* ==================================================
           LOAD ALL THERAPIES FROM PROJECT ADMIN
        ================================================== */

        const response = await fetch(
            "https://livtara.in/multiadmin/Hospital-Admin_Backend/api/list-of-therapies/get.php"
        );

        if (!response.ok) {

            throw new Error(
                "Failed to fetch therapies"
            );

        }

        therapies = await response.json();


        /* ==================================================
           LOAD SAVED THERAPIES FOR CURRENT HOSPITAL
        ================================================== */

        const savedResponse = await fetch(
            "api/therapies/get.php",
            {
                method: "GET",
                credentials: "include"
            }
        );

        if (!savedResponse.ok) {

            throw new Error(
                "Failed to fetch saved therapies"
            );

        }


        const savedData =
            await savedResponse.json();


        savedSelectedTherapies = [];


        if (
            savedData.success &&
            Array.isArray(
                savedData.selected_therapies
            )
        ) {

            savedSelectedTherapies =
                savedData.selected_therapies;

        }


        console.log(
            "Saved Therapy Names:",
            savedSelectedTherapies
        );


        /* ==================================================
           CREATE THERAPY CARDS
        ================================================== */

        createTherapyCards(
            therapies,
             savedSelectedTherapies
        );

        updateTherapyCount();

    }

    catch (error) {

        console.error(
            "Error loading therapies:",
            error
        );

        const list =
            document.getElementById(
                "therapyList"
            );

        if (list) {

            list.innerHTML = `
                <div class="therapy-error">
                    Unable to load therapies.
                    Please try again.
                </div>
            `;

        }

    }

}

/* ==========================================================
                    CREATE CARDS
========================================================== */

function createTherapyCards(
    data,
    selectedTherapies = []
) {

const list =
    document.getElementById("therapyList");

if (!list) {
    console.warn("therapyList element not found.");
    return;
}

list.innerHTML = "";


    if (!data.length) {

        list.innerHTML = `
            <div class="therapy-empty">
                No therapies found.
            </div>
        `;

        return;

    }


    data.forEach(item => {
        const isSelected =
            selectedTherapies.includes(item.name);

        const first =
            item.name.charAt(0).toUpperCase();


        list.innerHTML += `

            <div class="therapy-item">

                <input
    type="checkbox"
    id="therapy${item.id}"
    data-therapy-name="${item.name}"
    ${isSelected ? "checked" : ""}
>

                <label
                    class="therapy-card"
                    for="therapy${item.id}"
                >

                    <div class="therapy-left">

                        <div class="therapy-badge">

                            ${first}

                        </div>

                        <div>

                            <h4>

                                ${item.name}

                            </h4>

                            <p>

                                Therapy

                            </p>

                        </div>

                    </div>


                    <div class="therapy-check">

                        <i class="fa-solid fa-check"></i>

                    </div>

                </label>

            </div>

        `;

    });


    therapyEvents();
    updateTherapyCount();
}


/* ==========================================================
                    EVENTS
========================================================== */

function therapyEvents() {

    document
        .querySelectorAll("#therapyList input")
        .forEach(check => {

            check.addEventListener(
                "change",
                updateTherapyCount
            );

        });

}


/* ==========================================================
                    COUNT
========================================================== */

function updateTherapyCount() {

    const count =
        document.querySelectorAll(
            "#therapyList input:checked"
        ).length;


    const countElement =
        document.getElementById(
            "therapySelectedCount"
        );


    if (countElement) {

        countElement.innerText = count;

    }

}


/* ==========================================================
                    SEARCH
========================================================== */

function searchTherapies() {

    const search =
        document.getElementById(
            "therapySearch"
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
                therapies.filter(item =>
                    item.name
                        .toLowerCase()
                        .includes(value)
                );


            createTherapyCards(
            filtered,
            savedSelectedTherapies
);

        }
    );

}


/* ==========================================================
                    BUTTONS
========================================================== */

function therapyButtons() {


    /* ---------------- RESET ---------------- */

    const resetButton =
        document.querySelector(
            ".therapy-reset"
        );


    if (resetButton) {

        resetButton.addEventListener(
            "click",
            () => {

                document
                    .querySelectorAll(
                        "#therapyList input"
                    )
                    .forEach(box => {

                        box.checked = false;

                    });


                updateTherapyCount();

            }
        );

    }


    /* ---------------- SAVE ---------------- */

    const saveButton =
    document.querySelector(".therapy-save");

if (saveButton) {

    saveButton.addEventListener(
        "click",
        async () => {

            const selected =
                Array.from(
                    document.querySelectorAll(
                        "#therapyList input:checked"
                    )
                ).map(
                    checkbox => checkbox.dataset.therapyName
                );

            console.log(
                "Selected Therapy Names",
                selected
            );

            const formData = new FormData();

            formData.append(
                "selected",
                JSON.stringify(selected)
            );

            try {

                const response = await fetch(
                    "api/therapies/save.php",
                    {
                        method: "POST",
                        body: formData
                    }
                );

                const result =
                    await response.json();

                console.log(
                    "Save Response:",
                    result
                );

                if (result.success) {

                    showSuccessModal([
                        "Therapies saved successfully."
                    ]);

                } else {

                    alert(
                        result.message ||
                        "Failed to save therapies."
                    );

                }

            } catch (error) {

                console.error(
                    "Therapy Save Error:",
                    error
                );

                alert(
                    "Something went wrong while saving."
                );

            }

        }
    );

}
}
/* ==========================================================
                    START
========================================================== */

document.addEventListener(
    "DOMContentLoaded",
    initializeTherapies
);