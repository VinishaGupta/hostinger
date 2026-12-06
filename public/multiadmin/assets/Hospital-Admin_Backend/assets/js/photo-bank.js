/* =========================================================
   PHOTO BANK JS
========================================================= */


/* =========================================================
   ELEMENTS
========================================================= */


/* =========================================
   REGISTRATION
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

const registrationDuration =
    document.getElementById(
        "registrationDuration"
    );


/* =========================================
   RENEWAL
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

const renewalDuration =
    document.getElementById(
        "renewalDuration"
    );


/* =========================================
   PHOTO CHARGING
========================================= */

const photoRegistrationDuration =
    document.getElementById(
        "photoRegistrationDuration"
    );

const photoRenewalDuration =
    document.getElementById(
        "photoRenewalDuration"
    );

const photoPurchasing =
    document.getElementById(
        "photoPurchasing"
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


/* =========================================================
   REGISTRATION / RENEWAL / OPD TOTAL CALCULATIONS
========================================================= */

function updateRegistrationTotals() {


    /* =====================================
       REGISTRATION
    ====================================== */

    const registrationFee =
        parseFloat(
            registrationFees.value
        ) || 0;


    const registrationGst =
        parseFloat(
            registrationGstPercentage.value
        ) || 0;


    const registrationGstAmount =
        (
            registrationFee *
            registrationGst
        ) / 100;


    const registrationFinalTotal =
        registrationFee +
        registrationGstAmount;


    registrationTotal.value =
        formatAmount(
            registrationFinalTotal
        );


    /* =====================================
       RENEWAL
    ====================================== */

    const renewalFee =
        parseFloat(
            renewalFees.value
        ) || 0;


    const renewalGst =
        parseFloat(
            renewalGstPercentage.value
        ) || 0;


    const renewalGstAmount =
        (
            renewalFee *
            renewalGst
        ) / 100;


    const renewalFinalTotal =
        renewalFee +
        renewalGstAmount;


    renewalTotal.value =
        formatAmount(
            renewalFinalTotal
        );


    /* =====================================
       OPD
    ====================================== */

    const opdFee =
        parseFloat(
            opdServingCharges.value
        ) || 0;


    const opdGst =
        parseFloat(
            opdGstPercentage.value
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
            photoPurchasing.value
        ) || 0;


    const gstPercent =
        parseFloat(
            gstPercentage.value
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
       GST AMOUNT
    ====================================== */

    gstAmount.value =
        formatAmount(
            calculatedGst
        );


    /* =====================================
       PHOTO TOTAL
    ====================================== */

    photoTotal.value =
        formatAmount(
            total
        );


    /* =====================================
       CALCULATION BOX
    ====================================== */

    document
        .getElementById(
            "calcPhotoPrice"
        )
        .textContent =
        formatAmount(
            photoPrice
        );


    document
        .getElementById(
            "calcGstPercent"
        )
        .textContent =
        gstPercent;


    document
        .getElementById(
            "calcGstAmount"
        )
        .textContent =
        formatAmount(
            calculatedGst
        );


    document
        .getElementById(
            "calcTotal"
        )
        .textContent =
        formatAmount(
            total
        );


    /* =====================================
       PHOTO SUMMARY
    ====================================== */

    document
        .getElementById(
            "summaryPhoto"
        )
        .textContent =
        formatAmount(
            photoPrice
        );


    document
        .getElementById(
            "summaryGstPercent"
        )
        .textContent =
        gstPercent;


    document
        .getElementById(
            "summaryGst"
        )
        .textContent =
        formatAmount(
            calculatedGst
        );


    document
        .getElementById(
            "summaryTotal"
        )
        .textContent =
        formatAmount(
            total
        );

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

    document
        .getElementById(
            "summaryRegistration"
        )
        .textContent =
        formatAmount(
            registrationTotal.value
        );


    const registrationMonths =
        parseInt(
            registrationDuration.value
        ) || 0;


    if (registrationMonths > 0) {

        document
            .getElementById(
                "summaryRegistrationDuration"
            )
            .textContent =
            registrationMonths;


        document
            .getElementById(
                "registrationMonthText"
            )
            .textContent =
            registrationMonths === 1
                ? " month"
                : " months";

    } else {

        document
            .getElementById(
                "summaryRegistrationDuration"
            )
            .textContent =
            "—";


        document
            .getElementById(
                "registrationMonthText"
            )
            .textContent =
            "";

    }


    /* =====================================
       RENEWAL SUMMARY
    ====================================== */

    document
        .getElementById(
            "summaryRenewal"
        )
        .textContent =
        formatAmount(
            renewalTotal.value
        );


    const renewalMonths =
        parseInt(
            renewalDuration.value
        ) || 0;


    if (renewalMonths > 0) {

        document
            .getElementById(
                "summaryRenewalDuration"
            )
            .textContent =
            renewalMonths;


        document
            .getElementById(
                "renewalMonthText"
            )
            .textContent =
            renewalMonths === 1
                ? " month"
                : " months";

    } else {

        document
            .getElementById(
                "summaryRenewalDuration"
            )
            .textContent =
            "—";


        document
            .getElementById(
                "renewalMonthText"
            )
            .textContent =
            "";

    }


    /* =====================================
       PHOTO REGISTRATION DURATION
    ====================================== */

    const photoRegistrationMonths =
        parseInt(
            photoRegistrationDuration.value
        ) || 0;


    if (photoRegistrationMonths > 0) {

        document
            .getElementById(
                "summaryPhotoRegistrationDuration"
            )
            .textContent =
            photoRegistrationMonths;


        document
            .getElementById(
                "photoRegistrationMonthText"
            )
            .textContent =
            photoRegistrationMonths === 1
                ? " month"
                : " months";

    } else {

        document
            .getElementById(
                "summaryPhotoRegistrationDuration"
            )
            .textContent =
            "—";


        document
            .getElementById(
                "photoRegistrationMonthText"
            )
            .textContent =
            "";

    }


    /* =====================================
       PHOTO RENEWAL DURATION
    ====================================== */

    const photoRenewalMonths =
        parseInt(
            photoRenewalDuration.value
        ) || 0;


    if (photoRenewalMonths > 0) {

        document
            .getElementById(
                "summaryPhotoRenewalDuration"
            )
            .textContent =
            photoRenewalMonths;


        document
            .getElementById(
                "photoRenewalMonthText"
            )
            .textContent =
            photoRenewalMonths === 1
                ? " month"
                : " months";

    } else {

        document
            .getElementById(
                "summaryPhotoRenewalDuration"
            )
            .textContent =
            "—";


        document
            .getElementById(
                "photoRenewalMonthText"
            )
            .textContent =
            "";

    }


    /* =====================================
       OPD TOTAL SUMMARY
    ====================================== */

    const opdFee =
        parseFloat(
            opdServingCharges.value
        ) || 0;


    const opdGst =
        parseFloat(
            opdGstPercentage.value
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


    document
        .getElementById(
            "summaryOpd"
        )
        .textContent =
        formatAmount(
            opdFinalTotal
        );

}


/* =========================================================
   SAVE ALL PHOTO BANK DATA
========================================================= */

async function savePhotoBank() {


    /* =====================================
       BUTTONS
    ====================================== */

    const registrationButton =
        document.getElementById(
            "saveRegistrationButton"
        );

    const opdButton =
        document.getElementById(
            "saveOpdButton"
        );

    const photoButton =
        document.getElementById(
            "savePhotoChargingButton"
        );


    /* =====================================
       DISABLE ALL BUTTONS
    ====================================== */

    if (registrationButton) {

        registrationButton.disabled = true;

        registrationButton.textContent =
            "Saving...";

    }


    if (opdButton) {

        opdButton.disabled = true;

        opdButton.textContent =
            "Saving...";

    }


    if (photoButton) {

        photoButton.disabled = true;

        photoButton.textContent =
            "Saving...";

    }


    /* =====================================
       CALCULATE TOTALS BEFORE SAVE
    ====================================== */

    updateSummary();


    /* =====================================
       FORM DATA
    ====================================== */

    const formData =
        new FormData();


    /* =====================================
       REGISTRATION
    ====================================== */

    formData.append(
        "registrationFees",
        registrationFees.value
    );


    formData.append(
        "registrationGstPercentage",
        registrationGstPercentage.value
    );


    formData.append(
        "registrationDuration",
        registrationDuration.value
    );


    /* =====================================
       RENEWAL
    ====================================== */

    formData.append(
        "renewalFees",
        renewalFees.value
    );


    formData.append(
        "renewalGstPercentage",
        renewalGstPercentage.value
    );


    formData.append(
        "renewalDuration",
        renewalDuration.value
    );


    /* =====================================
       OPD
    ====================================== */

    formData.append(
        "opdServingCharges",
        opdServingCharges.value
    );


    formData.append(
        "opdGstPercentage",
        opdGstPercentage
            ? opdGstPercentage.value
            : ""
    );


    /* =====================================
       PHOTO CHARGING
    ====================================== */

    formData.append(
        "photoRegistrationDuration",
        photoRegistrationDuration.value
    );


    formData.append(
        "photoRenewalDuration",
        photoRenewalDuration.value
    );


    formData.append(
        "photoPurchasing",
        photoPurchasing.value
    );


    formData.append(
        "gstPercentage",
        gstPercentage.value
    );


    /* =====================================
       SAVE
    ====================================== */

    try {

        const response =
            await fetch(
                "api/photo-bank/save.php?v=1",
                {
                    method: "POST",
                    body: formData
                }
            );


        if (!response.ok) {

            throw new Error(
                "HTTP error: " +
                response.status
            );

        }


        const result =
            await response.json();


        /* =====================================
           SUCCESS
        ====================================== */

        if (result.success) {


            showSaveMessage(
                "registrationSaveMessage",
                result.message ||
                "Photo Bank details saved successfully.",
                true
            );


            showSaveMessage(
                "opdSaveMessage",
                "OPD details saved successfully.",
                true
            );


            showSaveMessage(
                "photoChargingSaveMessage",
                "Photo Charging details saved successfully.",
                true
            );


            /* =================================
               USE SERVER CALCULATED TOTALS
            ================================= */

            if (result.data) {


                if (
                    result.data.registration_total !==
                    undefined
                ) {

                    registrationTotal.value =
                        formatAmount(
                            result.data.registration_total
                        );

                }


                if (
                    result.data.renewal_total !==
                    undefined
                ) {

                    renewalTotal.value =
                        formatAmount(
                            result.data.renewal_total
                        );

                }


                if (
                    result.data.opd_total !==
                    undefined &&
                    opdTotal
                ) {

                    opdTotal.value =
                        formatAmount(
                            result.data.opd_total
                        );

                }


                if (
                    result.data.gst_amount !==
                    undefined
                ) {

                    gstAmount.value =
                        formatAmount(
                            result.data.gst_amount
                        );

                }


                if (
                    result.data.photo_total !==
                    undefined
                ) {

                    photoTotal.value =
                        formatAmount(
                            result.data.photo_total
                        );

                }

            }


            /* =================================
               REFRESH SUMMARY
            ================================= */

            updateSummary();


        } else {


            showSaveMessage(
                "registrationSaveMessage",
                result.message ||
                "Unable to save Photo Bank details.",
                false
            );

        }


    } catch (error) {


        console.error(
            "Photo Bank Save Error:",
            error
        );


        showSaveMessage(
            "registrationSaveMessage",
            "Unable to connect to the server.",
            false
        );

    }


    /* =====================================
       ENABLE BUTTONS
    ====================================== */

    if (registrationButton) {

        registrationButton.disabled = false;

        registrationButton.textContent =
            "Save Registration";

    }


    if (opdButton) {

        opdButton.disabled = false;

        opdButton.textContent =
            "Save OPD";

    }


    if (photoButton) {

        photoButton.disabled = false;

        photoButton.textContent =
            "Save Photo Charging";

    }

}


/* =========================================================
   SAVE MESSAGE
========================================================= */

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


/* =====================================
   REGISTRATION
===================================== */

registrationFees.addEventListener(
    "input",
    updateSummary
);


registrationGstPercentage.addEventListener(
    "input",
    updateSummary
);


registrationDuration.addEventListener(
    "input",
    updateSummary
);


/* =====================================
   RENEWAL
===================================== */

renewalFees.addEventListener(
    "input",
    updateSummary
);


renewalGstPercentage.addEventListener(
    "input",
    updateSummary
);


renewalDuration.addEventListener(
    "input",
    updateSummary
);


/* =====================================
   PHOTO
===================================== */

photoRegistrationDuration.addEventListener(
    "input",
    updateSummary
);


photoRenewalDuration.addEventListener(
    "input",
    updateSummary
);


photoPurchasing.addEventListener(
    "input",
    updateSummary
);


gstPercentage.addEventListener(
    "input",
    updateSummary
);


/* =====================================
   OPD
===================================== */

opdServingCharges.addEventListener(
    "input",
    updateSummary
);


if (opdGstPercentage) {

    opdGstPercentage.addEventListener(
        "input",
        updateSummary
    );

}


/* =========================================================
   BUTTON EVENTS
========================================================= */

/*
   All three buttons use the same save.php.
   Each click saves the complete Photo Bank data.
*/


document
    .getElementById(
        "saveRegistrationButton"
    )
    .addEventListener(
        "click",
        savePhotoBank
    );


document
    .getElementById(
        "saveOpdButton"
    )
    .addEventListener(
        "click",
        savePhotoBank
    );


document
    .getElementById(
        "savePhotoChargingButton"
    )
    .addEventListener(
        "click",
        savePhotoBank
    );


/* =========================================================
   INITIALIZE
========================================================= */

updateSummary();