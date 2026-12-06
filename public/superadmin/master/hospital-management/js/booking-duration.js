/* =========================================
   BOOKING DURATION
========================================= */

/*
 * FRONTEND DEMO:
 * Saves the selected booking duration in localStorage.
 *
 * BACKEND INTEGRATION:
 * GET  /api/hospital-management/booking-duration
 * POST /api/hospital-management/booking-duration
 *
 * Suggested payload for custom days:
 * {
 *   "duration_type": "days",
 *   "duration_value": 18
 * }
 *
 * Suggested payload for months:
 * {
 *   "duration_type": "months",
 *   "duration_value": 2
 * }
 *
 * BACKEND REQUIREMENT:
 * Enforce a maximum booking window of 3 calendar months.
 */

// const BOOKING_DURATION_STORAGE_KEY =
//     "hmDoctorBookingDuration";


function initializeBookingDuration() {

    const page = document.getElementById(
        "bookingDurationPage"
    );

    if (
        !page ||
        page.dataset.initialized === "true"
    ) {
        return;
    }

    page.dataset.initialized = "true";


    /* =========================================
       ELEMENTS
    ========================================= */

    const radios = page.querySelectorAll(
        'input[name="bookingDuration"]'
    );

    const customDaysInput =
        page.querySelector("#bdCustomDays");

    const customLimit =
        page.querySelector("#bdCustomLimit");

    const startDateElement =
        page.querySelector("#bdStartDate");

    const endDateElement =
        page.querySelector("#bdEndDate");

    const messageElement =
        page.querySelector("#bdMessage");

    const saveButton =
        page.querySelector("#bdSaveButton");


    /* =========================================
       DATE HELPERS
    ========================================= */

    function todayAtMidnight() {

        const today = new Date();

        today.setHours(0, 0, 0, 0);

        return today;
    }


    /*
     * Adds calendar months without allowing dates
     * such as January 31 to overflow into March.
     */
    function addCalendarMonths(date, months) {

        const result = new Date(date);

        const originalDay = result.getDate();

        result.setDate(1);

        result.setMonth(
            result.getMonth() + months
        );

        const lastDay = new Date(
            result.getFullYear(),
            result.getMonth() + 1,
            0
        ).getDate();

        result.setDate(
            Math.min(originalDay, lastDay)
        );

        return result;
    }


    function addDays(date, days) {

        const result = new Date(date);

        result.setDate(
            result.getDate() + days
        );

        return result;
    }


    function formatDate(date) {

        return new Intl.DateTimeFormat(
            "en-IN",
            {
                day: "2-digit",
                month: "short",
                year: "numeric"
            }
        ).format(date);
    }


    /*
     * Maximum custom duration is the number of
     * whole days between today and the date
     * exactly 3 calendar months from today.
     */
    function getMaximumCustomDays() {

        const today = todayAtMidnight();

        const maximumDate = addCalendarMonths(
            today,
            3
        );

        return Math.round(
            (
                maximumDate.getTime() -
                today.getTime()
            ) /
            (24 * 60 * 60 * 1000)
        );
    }


    /* =========================================
       SELECTED DURATION
    ========================================= */

    function getSelectedType() {

        const selected = page.querySelector(
            'input[name="bookingDuration"]:checked'
        );

        return selected
            ? selected.value
            : null;
    }


    function getDuration() {

        const type = getSelectedType();

        const today = todayAtMidnight();


        /* Custom days */

        if (type === "custom") {

            const inputValue =
                customDaysInput.value.trim();

            if (inputValue === "") {
                return null;
            }

            const days = Number(inputValue);

            const maximumDays =
                getMaximumCustomDays();

            if (
                !Number.isInteger(days) ||
                days < 1 ||
                days > maximumDays
            ) {
                return null;
            }

            return {
                duration_type: "days",
                duration_value: days,
                endDate: addDays(today, days)
            };
        }


        /* Preset month options */

        if (
            ["1", "2", "3"].includes(type)
        ) {

            const months = Number(type);

            return {
                duration_type: "months",
                duration_value: months,
                endDate: addCalendarMonths(
                    today,
                    months
                )
            };
        }


        return null;
    }


    /* =========================================
       SUCCESS / ERROR MESSAGES
    ========================================= */

    function showMessage(
        message,
        type = ""
    ) {

        if (!messageElement) {
            return;
        }

        messageElement.replaceChildren();

        messageElement.className = "bd-message";

        if (
            type !== "success" &&
            type !== "error"
        ) {
            messageElement.textContent = "";

            return;
        }


        const icon = document.createElement("i");

        icon.className =
            type === "success"
                ? "fa-solid fa-circle-check"
                : "fa-solid fa-circle-exclamation";

        icon.setAttribute(
            "aria-hidden",
            "true"
        );


        const text = document.createElement("span");

        text.textContent = message;


        messageElement.append(
            icon,
            text
        );

        messageElement.classList.add(
            "show",
            type
        );
    }


    /* =========================================
       UPDATE DATE PREVIEW
    ========================================= */

    function updatePreview() {

        const today = todayAtMidnight();

        const maximumDays =
            getMaximumCustomDays();


        /* Set custom input limits */

        customDaysInput.min = "1";

        customDaysInput.max =
            String(maximumDays);

        customLimit.textContent =
            `Enter 1–${maximumDays} days maximum.`;


        /* Start date */

        startDateElement.textContent =
            formatDate(today);


        /* End date */

        const duration = getDuration();

        endDateElement.textContent =
            duration
                ? formatDate(duration.endDate)
                : "--";
    }


    /* =========================================
       LOAD SAVED DURATION
    ========================================= */

async function loadSavedDuration() {
    try {
        const response = await fetch(
            "api/booking-duration/get.php",
            {
                method: "GET",
                credentials: "same-origin",
                cache: "no-store"
            }
        );

        const saved = await response.json();

        if (!response.ok || !saved.success) {
            throw new Error(
                saved.message || "Unable to load booking duration."
            );
        }

        if (Number(saved.is_active) === 0) {
            showMessage(
                "Booking duration is inactive. Please save a new duration.",
                "error"
            );
            return;
        }

        const type = saved.duration_type;

        if (
            ["1_month", "2_months", "3_months"].includes(type)
        ) {
            const months = {
                "1_month": "1",
                "2_months": "2",
                "3_months": "3"
            };

            const radio = page.querySelector(
                `input[name="bookingDuration"][value="${months[type]}"]`
            );

            if (radio) {
                radio.checked = true;
            }

            customDaysInput.value = "";
        } else if (type === "custom_days") {
            const days = Number(saved.custom_days);

            if (
                !Number.isInteger(days) ||
                days < 1 ||
                days > getMaximumCustomDays()
            ) {
                throw new Error(
                    "Saved custom duration is outside the allowed range."
                );
            }

            const customRadio = page.querySelector(
                'input[name="bookingDuration"][value="custom"]'
            );

            if (customRadio) {
                customRadio.checked = true;
            }

            customDaysInput.value = days;
        } else {
            throw new Error("Unknown saved booking duration.");
        }

        updatePreview();

    } catch (error) {
        console.error("Booking duration load error:", error);

        showMessage(
            "Unable to load the saved duration. Please refresh and try again.",
            "error"
        );
    }
}


    /* =========================================
       RADIO BUTTON EVENTS
    ========================================= */

    radios.forEach(function (radio) {

        radio.addEventListener(
            "change",
            function () {

                updatePreview();

                showMessage("");
            }
        );
    });


    /* =========================================
       CUSTOM DAYS INPUT EVENT
    ========================================= */

    customDaysInput.addEventListener(
        "input",
        function () {

            const customRadio = page.querySelector(
                'input[name="bookingDuration"][value="custom"]'
            );

            if (customRadio) {
                customRadio.checked = true;
            }

            updatePreview();

            showMessage("");
        }
    );


    /* =========================================
       SAVE BOOKING DURATION
    ========================================= */


saveButton.addEventListener("click", async function () {

    const duration = getDuration();

    // Validate selected duration
    if (!duration) {
        const maximumDays = getMaximumCustomDays();

        showMessage(
            `Please select a valid duration. Custom days must be between 1 and ${maximumDays}.`,
            "error"
        );

        return;
    }

    // Prevent multiple clicks while saving
    saveButton.disabled = true;

    try {
        const response = await fetch(
            "api/booking-duration/save.php",
            {
                method: "POST",
                credentials: "same-origin",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    duration_type: duration.duration_type,
                    duration_value: duration.duration_value
                })
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Unable to save booking duration."
            );
        }

        // Prepare success message
        const label = duration.duration_type === "days"
            ? `${duration.duration_value} ${
                duration.duration_value === 1 ? "day" : "days"
              }`
            : `${duration.duration_value} ${
                duration.duration_value === 1 ? "month" : "months"
              }`;

        showMessage(
            `Booking duration saved successfully: ${label}.`,
            "success"
        );

    } catch (error) {
        console.error("Booking duration save error:", error);

        showMessage(
            "Unable to save booking duration. Please try again.",
            "error"
        );

    } finally {
        saveButton.disabled = false;
    }
});



    /* =========================================
       INITIALIZE PAGE
    ========================================= */

    loadSavedDuration();
}