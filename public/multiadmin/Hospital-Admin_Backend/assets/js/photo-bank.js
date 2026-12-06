/* =========================================================
   PHOTO BANK JS
========================================================= */


/* =========================================================
   ELEMENTS
========================================================= */


/* =========================================
   1. HOSPITAL REGISTRATION
========================================= */

const registrationFees =
    document.getElementById("registrationFees");

const registrationGstPercentage =
    document.getElementById(
        "registrationGstPercentage"
    );

const registrationTotal =
    document.getElementById(
        "registrationTotal"
    );

const registrationFrom =
    document.getElementById(
        "registrationFrom"
    );

const registrationTo =
    document.getElementById(
        "registrationTo"
    );

const registrationDuration =
    document.getElementById(
        "registrationDuration"
    );


/* =========================================
   1. HOSPITAL RENEWAL
========================================= */

const renewalFees =
    document.getElementById("renewalFees");

const renewalGstPercentage =
    document.getElementById(
        "renewalGstPercentage"
    );

const renewalTotal =
    document.getElementById(
        "renewalTotal"
    );

const renewalFrom =
    document.getElementById(
        "renewalFrom"
    );

const renewalTo =
    document.getElementById(
        "renewalTo"
    );

const renewalDuration =
    document.getElementById(
        "renewalDuration"
    );


/* =========================================
   1B. DOCTOR / HOSPITAL MANAGEMENT ADMIN
========================================= */

const docRegistrationFees =
    document.getElementById("docRegistrationFees");

const docRegistrationGstPercentage =
    document.getElementById(
        "docRegistrationGstPercentage"
    );

const docRegistrationTotal =
    document.getElementById(
        "docRegistrationTotal"
    );

const docRegistrationDuration =
    document.getElementById(
        "docRegistrationDuration"
    );

const docRenewalFees =
    document.getElementById("docRenewalFees");

const docRenewalGstPercentage =
    document.getElementById(
        "docRenewalGstPercentage"
    );

const docRenewalTotal =
    document.getElementById(
        "docRenewalTotal"
    );

const docRenewalDuration =
    document.getElementById(
        "docRenewalDuration"
    );


/* =========================================
   PHOTO CHARGING
========================================= */

const freeRegPhotos =
    document.getElementById(
        "freeRegPhotos"
    );

const photoRegistrationDuration =
    document.getElementById(
        "regMonthsDuration"
    );

const photoRenewalDuration =
    document.getElementById(
        "renewalMonthsDuration"
    );

const photoPurchasing =
    document.getElementById(
        "chargedPhotoRate"
    );

const gstPercentage =
    document.getElementById(
        "gstPercentage"
    );

const gstAmount =
    document.getElementById(
        "gstAmount"
    );

const photoTotal =
    document.getElementById(
        "photoTotal"
    );

const chargedPhotoFrom =
    document.getElementById(
        "chargedPhotoFrom"
    );

const chargedPhotoTo =
    document.getElementById(
        "chargedPhotoTo"
    );

const chargedPhotoDuration =
    document.getElementById(
        "chargedPhotoDuration"
    );


/* =========================================
   OPD
========================================= */

const opdServingCharges =
    document.getElementById(
        "opdServingCharges"
    );

const opdGstPercentage =
    document.getElementById(
        "opdGstPercentage"
    );

const opdTotal =
    document.getElementById(
        "opdTotal"
    );


/* =========================================================
   FORMAT AMOUNT
========================================================= */

function formatAmount(value) {

    return Number(
        value || 0
    ).toFixed(2);

}


/* Safely update optional summary/calculation elements. */
function setText(elementId, value) {
    const element = document.getElementById(elementId);

    if (element) {
        element.textContent = value;
    }
}


/* =========================================================
   REGISTRATION / RENEWAL / OPD TOTAL CALCULATIONS
========================================================= */

function updateRegistrationTotals() {


    /* =====================================
       1. HOSPITAL REGISTRATION
    ====================================== */

    const registrationFee =
        parseFloat(
            registrationFees ? registrationFees.value : 0
        ) || 0;


    const registrationGst =
        parseFloat(
            registrationGstPercentage ? registrationGstPercentage.value : 0
        ) || 0;


    const registrationGstAmount =
        (
            registrationFee *
            registrationGst
        ) / 100;


    const registrationFinalTotal =
        registrationFee +
        registrationGstAmount;


    if (registrationTotal) {
        registrationTotal.value =
            formatAmount(
                registrationFinalTotal
            );
    }


    /* =====================================
       1. HOSPITAL RENEWAL
    ====================================== */

    const renewalFee =
        parseFloat(
            renewalFees ? renewalFees.value : 0
        ) || 0;


    const renewalGst =
        parseFloat(
            renewalGstPercentage ? renewalGstPercentage.value : 0
        ) || 0;


    const renewalGstAmount =
        (
            renewalFee *
            renewalGst
        ) / 100;


    const renewalFinalTotal =
        renewalFee +
        renewalGstAmount;


    if (renewalTotal) {
        renewalTotal.value =
            formatAmount(
                renewalFinalTotal
            );
    }


    /* =====================================
       1B. DOCTOR / ADMIN REGISTRATION
    ====================================== */

    const docRegFee =
        parseFloat(
            docRegistrationFees ? docRegistrationFees.value : 0
        ) || 0;


    const docRegGst =
        parseFloat(
            docRegistrationGstPercentage ? docRegistrationGstPercentage.value : 0
        ) || 0;


    const docRegGstAmount =
        (
            docRegFee *
            docRegGst
        ) / 100;


    const docRegFinalTotal =
        docRegFee +
        docRegGstAmount;


    if (docRegistrationTotal) {
        docRegistrationTotal.value =
            formatAmount(
                docRegFinalTotal
            );
    }


    /* =====================================
       1B. DOCTOR / ADMIN RENEWAL
    ====================================== */

    const docRenFee =
        parseFloat(
            docRenewalFees ? docRenewalFees.value : 0
        ) || 0;


    const docRenGst =
        parseFloat(
            docRenewalGstPercentage ? docRenewalGstPercentage.value : 0
        ) || 0;


    const docRenGstAmount =
        (
            docRenFee *
            docRenGst
        ) / 100;


    const docRenFinalTotal =
        docRenFee +
        docRenGstAmount;


    if (docRenewalTotal) {
        docRenewalTotal.value =
            formatAmount(
                docRenFinalTotal
            );
    }


    /* =====================================
       OPD
    ====================================== */

    const opdFee =
        parseFloat(
            opdServingCharges ? opdServingCharges.value : 0
        ) || 0;


    const opdGst =
        parseFloat(
            opdGstPercentage ? opdGstPercentage.value : 0
        ) || 0;


    const opdGstAmount =
        (
            opdFee *
            opdGst
        ) / 100;


    const opdFinalTotal =
        opdFee +
        opdGstAmount;


    if (opdTotal) {

        opdTotal.value =
            formatAmount(
                opdFinalTotal
            );

    }

}


/* =========================================================
   PHOTO CHARGING CALCULATION
========================================================= */

function updatePhotoCharging() {


    const photoPrice =
        parseFloat(
            photoPurchasing ? photoPurchasing.value : 0
        ) || 0;


    const gstPercent =
        parseFloat(
            gstPercentage ? gstPercentage.value : 0
        ) || 0;


    const calculatedGst =
        (
            photoPrice *
            gstPercent
        ) / 100;


    const total =
        photoPrice +
        calculatedGst;


    /* =====================================
       GST TOTAL AMOUNT PER PHOTO
    ====================================== */

    if (gstAmount) {
        gstAmount.value = formatAmount(total);
    }


    /* =====================================
       PHOTO TOTAL
    ====================================== */

    if (photoTotal) {
        photoTotal.value = formatAmount(total);
    }


    /* =====================================
       CALCULATION BOX
    ====================================== */

    setText("calcPhotoPrice", formatAmount(photoPrice));


    setText("calcGstPercent", gstPercent);


    setText("calcGstAmount", formatAmount(calculatedGst));


    setText("calcTotal", formatAmount(total));


    /* =====================================
       PHOTO SUMMARY
    ====================================== */

    setText("summaryPhoto", formatAmount(photoPrice));


    setText("summaryGstPercent", gstPercent);


    setText("summaryGst", formatAmount(calculatedGst));


    setText("summaryTotal", formatAmount(total));

}


/* =========================================================
   UPDATE SUMMARY
========================================================= */

function updateSummary() {


    /* =====================================
       UPDATE CALCULATIONS
    ====================================== */

    updateRegistrationTotals();

    updatePhotoCharging();


    /* =====================================
       REGISTRATION SUMMARY
    ====================================== */

    if (registrationTotal) {
        setText("summaryRegistration", formatAmount(
            registrationTotal.value
        ));
    }


    const registrationMonths =
        parseInt(
            registrationDuration ? registrationDuration.value : 0
        ) || 0;


    if (registrationMonths > 0) {

        setText("summaryRegistrationDuration", registrationMonths);


        setText("registrationMonthText", registrationMonths === 1
                ? " month"
                : " months");

    } else {

        setText("summaryRegistrationDuration", "—");


        setText("registrationMonthText", "");

    }


    /* =====================================
       RENEWAL SUMMARY
    ====================================== */

    if (renewalTotal) {
        setText("summaryRenewal", formatAmount(
            renewalTotal.value
        ));
    }


    const renewalMonths =
        parseInt(
            renewalDuration ? renewalDuration.value : 0
        ) || 0;


    if (renewalMonths > 0) {

        setText("summaryRenewalDuration", renewalMonths);


        setText("renewalMonthText", renewalMonths === 1
                ? " month"
                : " months");

    } else {

        setText("summaryRenewalDuration", "—");


        setText("renewalMonthText", "");

    }


    /* =====================================
       PHOTO REGISTRATION DURATION
    ====================================== */

    const photoRegistrationMonths =
        parseInt(
            photoRegistrationDuration ? photoRegistrationDuration.value : 0
        ) || 0;


    if (photoRegistrationMonths > 0) {

        setText("summaryPhotoRegistrationDuration", photoRegistrationMonths);


        setText("photoRegistrationMonthText", photoRegistrationMonths === 1
                ? " month"
                : " months");

    } else {

        setText("summaryPhotoRegistrationDuration", "—");


        setText("photoRegistrationMonthText", "");

    }


    /* =====================================
       PHOTO RENEWAL DURATION
    ====================================== */

    const photoRenewalMonths =
        parseInt(
            photoRenewalDuration ? photoRenewalDuration.value : 0
        ) || 0;


    if (photoRenewalMonths > 0) {

        setText("summaryPhotoRenewalDuration", photoRenewalMonths);


        setText("photoRenewalMonthText", photoRenewalMonths === 1
                ? " month"
                : " months");

    } else {

        setText("summaryPhotoRenewalDuration", "—");


        setText("photoRenewalMonthText", "");

    }


    /* =====================================
       OPD TOTAL SUMMARY
    ====================================== */

    if (opdTotal) {
        setText("summaryOpd", formatAmount(
            opdTotal.value
        ));
    }

}


/* =========================================================
   POPULATE INPUTS FROM DATA OBJECT
========================================================= */

function populatePhotoBankInputs(data) {

    if (!data) {
        return;
    }

    // 1. Hospital Registration
    if (registrationFees && data.registration_fees !== undefined) {
        registrationFees.value = parseFloat(data.registration_fees) || "";
    }

    if (registrationGstPercentage && data.registration_gst_percentage !== undefined) {
        registrationGstPercentage.value = parseFloat(data.registration_gst_percentage) || "";
    }

    if (registrationFrom && data.registration_from) {
        registrationFrom.value = data.registration_from;
    }

    if (registrationTo && data.registration_to) {
        registrationTo.value = data.registration_to;
    }

    if (registrationDuration && data.registration_duration) {
        registrationDuration.value = data.registration_duration + " Months";
    }

    // 1. Hospital Renewal
    if (renewalFees && data.renewal_fees !== undefined) {
        renewalFees.value = parseFloat(data.renewal_fees) || "";
    }

    if (renewalGstPercentage && data.renewal_gst_percentage !== undefined) {
        renewalGstPercentage.value = parseFloat(data.renewal_gst_percentage) || "";
    }

    if (renewalFrom && data.renewal_from) {
        renewalFrom.value = data.renewal_from;
    }

    if (renewalTo && data.renewal_to) {
        renewalTo.value = data.renewal_to;
    }

    if (renewalDuration && data.renewal_duration) {
        renewalDuration.value = data.renewal_duration + " Months";
    }

    // 1B. Doctor / Hospital Management Admin
    if (docRegistrationFees && data.doc_registration_fees !== undefined) {
        docRegistrationFees.value = parseFloat(data.doc_registration_fees) || "";
    }

    if (docRegistrationGstPercentage && data.doc_registration_gst_percentage !== undefined) {
        docRegistrationGstPercentage.value = parseFloat(data.doc_registration_gst_percentage) || "";
    }

    if (docRegistrationDuration && data.doc_registration_duration !== undefined) {
        docRegistrationDuration.value = parseInt(data.doc_registration_duration) || "";
    }

    if (docRenewalFees && data.doc_renewal_fees !== undefined) {
        docRenewalFees.value = parseFloat(data.doc_renewal_fees) || "";
    }

    if (docRenewalGstPercentage && data.doc_renewal_gst_percentage !== undefined) {
        docRenewalGstPercentage.value = parseFloat(data.doc_renewal_gst_percentage) || "";
    }

    if (docRenewalDuration && data.doc_renewal_duration !== undefined) {
        docRenewalDuration.value = parseInt(data.doc_renewal_duration) || "";
    }

    // 2. OPD
    if (opdServingCharges && data.opd_serving_charges !== undefined) {
        opdServingCharges.value = parseFloat(data.opd_serving_charges) || "";
    }

    if (opdGstPercentage && data.opd_gst_percentage !== undefined) {
        opdGstPercentage.value = parseFloat(data.opd_gst_percentage) || "";
    }

    // 3. Photo Charging
    if (freeRegPhotos && data.free_reg_photos !== undefined) {
        freeRegPhotos.value = parseInt(data.free_reg_photos) || "";
    }

    if (photoRegistrationDuration && data.photo_registration_duration !== undefined) {
        photoRegistrationDuration.value = data.photo_registration_duration;
    }

    if (photoRenewalDuration && data.photo_renewal_duration !== undefined) {
        photoRenewalDuration.value = data.photo_renewal_duration;
    }

    if (photoPurchasing && data.photo_purchasing !== undefined) {
        photoPurchasing.value = parseFloat(data.photo_purchasing) || "";
    }

    if (gstPercentage && data.gst_percentage !== undefined) {
        gstPercentage.value = parseFloat(data.gst_percentage) || "";
    }

    if (chargedPhotoFrom && data.charged_photo_from) {
        chargedPhotoFrom.value = data.charged_photo_from;
    }

    if (chargedPhotoTo && data.charged_photo_to) {
        chargedPhotoTo.value = data.charged_photo_to;
    }

    if (chargedPhotoDuration && data.charged_photo_duration) {
        chargedPhotoDuration.value = data.charged_photo_duration;
    }

    updateSummary();

}


/* =========================================================
   LOAD SAVED DATA ON PAGE RELOAD
========================================================= */

async function loadSavedPhotoBank() {
    try {
        const response = await fetch(
            "api/photo-bank/get.php?ts=" + Date.now(),
            {
                method: "GET",
                cache: "no-store",
                headers: { "Accept": "application/json" }
            }
        );

        if (!response.ok) {
            throw new Error("HTTP error: " + response.status);
        }

        const result = await response.json();

        if (!result.success || !result.data) {
            throw new Error(result.message || "No saved Photo Bank record found.");
        }

        populatePhotoBankInputs(result.data);
        console.info("Photo Bank values loaded from MySQL.");
        return true;

    } catch (error) {
        console.error("Photo Bank Load Error:", error);
        return false;
    }
}


/* =========================================================
   SAVE ONLY THE SECTION WHOSE BUTTON WAS CLICKED
========================================================= */

async function savePhotoBank(section) {
    const sectionConfig = {
        registration: {
            buttonId: "saveRegistrationButton",
            messageId: "registrationSaveMessage",
            buttonText: "Save Registration",
            successText: "Registration details saved successfully."
        },
        doctor: {
            buttonId: "saveDocRegistrationButton",
            messageId: "docRegistrationSaveMessage",
            buttonText: "Save Registration",
            successText: "Doctor / Admin Registration details saved successfully."
        },
        opd: {
            buttonId: "saveOpdButton",
            messageId: "opdSaveMessage",
            buttonText: "Save OPD",
            successText: "OPD details saved successfully."
        },
        photo: {
            buttonId: "savePhotoChargingButton",
            messageId: "photoChargingSaveMessage",
            buttonText: "Save Photo Charging",
            successText: "Photo Charging details saved successfully."
        }
    };

    const config = sectionConfig[section];
    if (!config) {
        console.error("Unknown Photo Bank section:", section);
        return;
    }

    // Hide old messages so only the currently saved section can show a message.
    Object.values(sectionConfig).forEach(item => {
        const message = document.getElementById(item.messageId);
        if (message) {
            message.classList.remove("show", "error");
            message.textContent = "";
        }
    });

    const button = document.getElementById(config.buttonId);
    if (button) {
        button.disabled = true;
        button.textContent = "Saving...";
    }

    // Recalculate the totals before sending the selected section.
    updateSummary();

    const formData = new FormData();
    formData.append("section", section);

    const value = (element, fallback = "0") =>
        element && element.value !== "" ? element.value : fallback;

    if (section === "registration") {
        formData.append("registrationFees", value(registrationFees));
        formData.append("registrationGstPercentage", value(registrationGstPercentage));
        formData.append("registrationTotal", value(registrationTotal, "0.00"));
        formData.append("registrationDuration", String(parseInt(value(registrationDuration, "12"), 10) || 12));
        formData.append("registrationFrom", value(registrationFrom, "1 Jan"));
        formData.append("registrationTo", value(registrationTo, "31 Dec"));
        formData.append("renewalFees", value(renewalFees));
        formData.append("renewalGstPercentage", value(renewalGstPercentage));
        formData.append("renewalTotal", value(renewalTotal, "0.00"));
        formData.append("renewalDuration", String(parseInt(value(renewalDuration, "12"), 10) || 12));
        formData.append("renewalFrom", value(renewalFrom, "1 Jan"));
        formData.append("renewalTo", value(renewalTo, "31 Dec"));
    }

    if (section === "doctor") {
        formData.append("docRegistrationFees", value(docRegistrationFees));
        formData.append("docRegistrationGstPercentage", value(docRegistrationGstPercentage));
        formData.append("docRegistrationTotal", value(docRegistrationTotal, "0.00"));
        formData.append("docRegistrationDuration", value(docRegistrationDuration));
        formData.append("docRenewalFees", value(docRenewalFees));
        formData.append("docRenewalGstPercentage", value(docRenewalGstPercentage));
        formData.append("docRenewalTotal", value(docRenewalTotal, "0.00"));
        formData.append("docRenewalDuration", value(docRenewalDuration));
    }

    if (section === "opd") {
        formData.append("opdServingCharges", value(opdServingCharges));
        formData.append("opdGstPercentage", value(opdGstPercentage));
        formData.append("opdTotal", value(opdTotal, "0.00"));
    }

    if (section === "photo") {
        formData.append("freeRegPhotos", value(freeRegPhotos));
        formData.append("photoRegistrationDuration", value(photoRegistrationDuration));
        formData.append("photoRenewalDuration", value(photoRenewalDuration));
        formData.append("photoPurchasing", value(photoPurchasing));
        formData.append("gstPercentage", value(gstPercentage));
        formData.append("chargedPhotoFrom", value(chargedPhotoFrom, "1 Jan"));
        formData.append("chargedPhotoTo", value(chargedPhotoTo, "31 Dec"));
        formData.append("chargedPhotoDuration", value(chargedPhotoDuration, "12 Months"));
    }

    try {
        const response = await fetch(
            "api/photo-bank/save.php?v=4",
            {
                method: "POST",
                body: formData,
                cache: "no-store",
                headers: { "Accept": "application/json" }
            }
        );

        const result = await response.json();
        if (!response.ok || !result.success) {
            throw new Error(result.message || ("HTTP error: " + response.status));
        }

        // Show a success message ONLY for the section whose button was clicked.
        showSaveMessage(config.messageId, result.message || config.successText, true);

        // Re-read the saved row from MySQL; never use localStorage as the data source.
        await loadSavedPhotoBank();
        updateSummary();

    } catch (error) {
        console.error("Photo Bank Save Error:", error);
        showSaveMessage(config.messageId, error.message || "Unable to save details.", false);

    } finally {
        if (button) {
            button.disabled = false;
            button.textContent = config.buttonText;
        }
    }
}


function showSaveMessage(
    elementId,
    message,
    success
) {


    const element =
        document.getElementById(
            elementId
        );


    if (!element) {

        return;

    }


    element.textContent =
        message;


    element.classList.add(
        "show"
    );


    if (success) {

        element.classList.remove(
            "error"
        );

    } else {

        element.classList.add(
            "error"
        );

    }


    setTimeout(
        function () {

            element.classList.remove(
                "show"
            );

        },
        3000
    );

}


/* =========================================================
   INPUT EVENTS
========================================================= */

function addInputListener(element, callback) {
    if (element) {
        element.addEventListener("input", callback);
    }
}


/* =====================================
   1. HOSPITAL REGISTRATION & RENEWAL
===================================== */

addInputListener(registrationFees, updateSummary);

addInputListener(registrationGstPercentage, updateSummary);

addInputListener(registrationDuration, updateSummary);

addInputListener(renewalFees, updateSummary);

addInputListener(renewalGstPercentage, updateSummary);

addInputListener(renewalDuration, updateSummary);


/* =====================================
   1B. DOCTOR / ADMIN REGISTRATION & RENEWAL
===================================== */

addInputListener(docRegistrationFees, updateSummary);

addInputListener(docRegistrationGstPercentage, updateSummary);

addInputListener(docRegistrationDuration, updateSummary);

addInputListener(docRenewalFees, updateSummary);

addInputListener(docRenewalGstPercentage, updateSummary);

addInputListener(docRenewalDuration, updateSummary);


/* =====================================
   2. OPD
===================================== */

addInputListener(opdServingCharges, updateSummary);

addInputListener(opdGstPercentage, updateSummary);


/* =====================================
   3. PHOTO CHARGING
===================================== */

addInputListener(freeRegPhotos, updateSummary);

addInputListener(photoRegistrationDuration, updateSummary);

addInputListener(photoRenewalDuration, updateSummary);

addInputListener(photoPurchasing, updateSummary);

addInputListener(gstPercentage, updateSummary);


/* =========================================================
   BUTTON EVENTS
========================================================= */

const saveRegistrationButton = document.getElementById("saveRegistrationButton");

if (saveRegistrationButton) {
    saveRegistrationButton.addEventListener("click", () => savePhotoBank("registration"));
}


const saveDocRegistrationButton = document.getElementById("saveDocRegistrationButton");

if (saveDocRegistrationButton) {
    saveDocRegistrationButton.addEventListener("click", () => savePhotoBank("doctor"));
}


const saveOpdButton = document.getElementById("saveOpdButton");

if (saveOpdButton) {
    saveOpdButton.addEventListener("click", () => savePhotoBank("opd"));
}


const savePhotoChargingButton = document.getElementById("savePhotoChargingButton");

if (savePhotoChargingButton) {
    savePhotoChargingButton.addEventListener("click", () => savePhotoBank("photo"));
}


/* =========================================================
   CHARGED PHOTO MONTH DURATION (SAFE OPTIONAL LISTENER)
========================================================= */

const chargedPhotoFromMonth =
    document.getElementById("chargedPhotoFromMonth");

const chargedPhotoToMonth =
    document.getElementById("chargedPhotoToMonth");


function calculateChargedPhotoDuration() {

    if (!chargedPhotoFromMonth || !chargedPhotoToMonth || !chargedPhotoDuration) {
        return;
    }

    const fromMonth = parseInt(chargedPhotoFromMonth.value);
    const toMonth = parseInt(chargedPhotoToMonth.value);

    if (!fromMonth || !toMonth) {
        chargedPhotoDuration.value = "";
        return;
    }

    let duration = toMonth - fromMonth + 1;

    if (duration <= 0) {
        duration += 12;
    }

    chargedPhotoDuration.value = duration;
}


if (chargedPhotoFromMonth) {
    chargedPhotoFromMonth.addEventListener(
        "change",
        calculateChargedPhotoDuration
    );
}

if (chargedPhotoToMonth) {
    chargedPhotoToMonth.addEventListener(
        "change",
        calculateChargedPhotoDuration
    );
}


/* =========================================================
   INITIALIZE
========================================================= */

updateSummary();
loadSavedPhotoBank();