console.log("HOSPITAL LANGUAGE JS FILE LOADED");

/* ==========================================================
                HOSPITAL LANGUAGE
========================================================== */

let hospitalLanguageData = {
    hospital_code: "",
    registration_number: "",
    english_name: "",
    hindi_name: "",
    regional_name: ""
};

/* ==========================================================
                INITIALIZE
========================================================== */

function initializeHospitalLanguage() {
    loadHospitalLanguage();
}

/* ==========================================================
                LOAD DATA
========================================================== */

async function loadHospitalLanguage() {
    try {
        const response = await fetch("api/hospital-language/save.php", {
            credentials: "include"
        });
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Unable to load hospital language names.");
        }

        if (result.data) {
            hospitalLanguageData = result.data;
        }

        // If a registration number element exists on page, populate it
        const regField = document.getElementById("hospitalRegistrationNumber");
        if (regField) {
            regField.value = hospitalLanguageData.registration_number || "";
        }

    } catch (error) {
        console.error("Hospital Language Load Error:", error);
    }

    document.getElementById("hospitalEnglishName").value =
        hospitalLanguageData.english_name || "";

    document.getElementById("hospitalHindiName").value =
        hospitalLanguageData.hindi_name || "";

    document.getElementById("hospitalRegionalName").value =
        hospitalLanguageData.regional_name || "";
}

/* ==========================================================
                SAVE
========================================================== */

document.addEventListener("click", function(event) {
    const button = event.target.closest("#saveHospitalLanguage");
    if (!button) {
        return;
    }

    const english = document.getElementById("hospitalEnglishName").value.trim();
    const hindi = document.getElementById("hospitalHindiName").value.trim();
    const regional = document.getElementById("hospitalRegionalName").value.trim();

    /* ==========================================
                    VALIDATION
    ========================================== */
    if (english === "" || hindi === "" || regional === "") {
        alert("Please fill all language fields.");
        return;
    }

    const formData = new FormData();
    formData.append("english_name", english);
    formData.append("hindi_name", hindi);
    formData.append("regional_name", regional);

    if (hospitalLanguageData.registration_number) {
        formData.append("registration_number", hospitalLanguageData.registration_number);
    }

    button.disabled = true;

    fetch("api/hospital-language/save.php", {
        method: "POST",
        credentials: "include",
        body: formData
    })
    .then(response => response.json().then(result => ({
        ok: response.ok,
        result: result
    })))
    .then(function(response) {
        if (!response.ok || !response.result.success) {
            throw new Error(
                response.result.message || "Unable to save hospital names."
            );
        }

        showSuccessModal([
            "Hospital names saved successfully.",
            "The hospital name has been stored in all selected languages."
        ]);
    })
    .catch(function(error) {
        console.error("Hospital Language Save Error:", error);
        alert(error.message);
    })
    .finally(function() {
        button.disabled = false;
    });
});

document.addEventListener("DOMContentLoaded", initializeHospitalLanguage);