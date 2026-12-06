/* ==========================================================
   WEEKLY TIMINGS
   Hospital Management
========================================================== */


/* ==========================================================
   CONFIGURATION
========================================================== */

/*
    BACKEND DEVELOPER:

    Replace these URLs with the real APIs.

    GET:
        /api/hospital-management/my-hospitals

    GET:
        /api/hospital-management/opd-schedules

    POST:
        /api/hospital-management/opd-schedules

    PUT:
        /api/hospital-management/opd-schedules/{id}

    DELETE:
        /api/hospital-management/opd-schedules/{id}
*/

const WEEKLY_TIMINGS_API = {

    hospitals:
        "/master/hospital-management/api/weekly-timings/get-medical-firms.php",

    schedules:
        "/master/hospital-management/api/weekly-timings/get-schedules.php",

    save:
        "/master/hospital-management/api/weekly-timings/save-schedule.php",

    delete:
        "/master/hospital-management/api/weekly-timings/delete-schedule.php"

};


/* ==========================================================
   DAYS
========================================================== */

const WT_DAYS = [

    "Monday",
    "Tuesday",
    "Wednesday",
    "Thursday",
    "Friday",
    "Saturday",
    "Sunday"

];


/* ==========================================================
   DESCRIPTION OPTIONS
========================================================== */

const WT_DESCRIPTIONS = [

    "Anyone Patient",
    "Fresher Patient",
    "Routine Patient",
    "Patient Test Report",
    "Informal Consultant"

];


/* ==========================================================
   SLOT OPTIONS
========================================================== */

const WT_SLOT_NUMBERS = [

    1,
    2,
    3,
    4

];


/* ==========================================================
   DEMO HOSPITALS
   REMOVE WHEN BACKEND IS CONNECTED
========================================================== */

const WT_DEMO_HOSPITALS = [

    {
        id: "H001",
        name: "City Care Hospital"
    },

    {
        id: "H002",
        name: "Shree Multispeciality Hospital"
    },

    {
        id: "H003",
        name: "Lifeline Medical Centre"
    },

    {
        id: "H004",
        name: "Sunrise Hospital"
    }

];


/* ==========================================================
   DEMO SAVED SCHEDULES
   REMOVE WHEN BACKEND IS CONNECTED
========================================================== */

let wtSavedSchedules = [

    /*
    {
        id: "SCH001",

        hospital_id: "H001",

        opd_booking_from: "09:00",

        opd_booking_to: "13:00",

        days: [

            {
                day: "Monday",

                day_off: false,

                slots: [

                    {
                        id: "SL001",
                        slot: 1,
                        from: "09:00",
                        to: "10:00",
                        description: "Anyone Patient"
                    },

                    {
                        id: "SL002",
                        slot: 2,
                        from: "10:30",
                        to: "11:30",
                        description: "Routine Patient"
                    }

                ]

            },

            {
                day: "Sunday",

                day_off: true,

                slots: []

            }

        ]

    }
    */

];


/* ==========================================================
   CURRENT STATE
========================================================== */

let wtCurrentSchedule = null;

let wtEditingScheduleId = null;

let wtEditingSlotId = null;

let wtEditingDay = null;

let wtInitialized = false;


/*
    OPD BOOKING SETTINGS

    opd_booking_mode:
        "timed"     = normal From / To timing
        "24_hours"  = OPD available for 24 hours

    patient_arrival_mode:
        "advance"   = patient should arrive X minutes before
        "right_time" = patient should arrive at the exact time
*/

let wtOpdBookingMode = "timed";

let wtPatientArrivalMode = "advance";

let wtPatientArrivalBeforeMinutes = 0;


/* ==========================================================
   INITIALIZE
========================================================== */

// function initWeeklyTimings() {

//     if (wtInitialized) {

//         renderSavedSchedules();

//         return;

//     }

//     wtInitialized = true;

//     populateDays();

//     populateSlots();

//     populateDescriptions();

//     loadHospitals();

//     bindWeeklyTimingEvents();

//     renderSavedSchedules();

// }
function initWeeklyTimings() {

    // dashboard.php injects section HTML dynamically. Do not mark the module
    // initialized until its hospital dropdown actually exists in the DOM.
    const hospitalSelect = document.getElementById("wtHospitalSelect");

    if (!hospitalSelect) {
        return;
    }

    console.log("WEEKLY TIMINGS INITIALIZED");

    if (wtInitialized) {
        // Retry hospital loading if an earlier request was missed.
        if (!hospitalSelect.options.length || hospitalSelect.options.length === 1) {
            loadWeeklyTimingHospitals();
        }
        renderSavedSchedules();
        return;
    }

    wtInitialized = true;

    populateDays();

    populateSlots();

    populateDescriptions();

    loadWeeklyTimingHospitals();

    bindWeeklyTimingEvents();

    renderSavedSchedules();

}

/* ==========================================================
   POPULATE DAYS
========================================================== */

function populateDays() {

    const select =
        document.getElementById(
            "wtDaySelect"
        );

    if (!select) {

        return;

    }

    select.innerHTML = `
        <option value="">
            Select Day
        </option>
    `;

    WT_DAYS.forEach(day => {

        const option =
            document.createElement("option");

        option.value = day;

        option.textContent = day;

        select.appendChild(option);

    });

}


/* ==========================================================
   POPULATE SLOTS
========================================================== */

function populateSlots() {

    const select =
        document.getElementById(
            "wtSlotSelect"
        );

    if (!select) {

        return;

    }

    select.innerHTML = `
        <option value="">
            Select Shift
        </option>
    `;

    WT_SLOT_NUMBERS.forEach(slotNumber => {

        const option =
            document.createElement("option");

        option.value =
            String(slotNumber);

        option.textContent =
            `Shift ${slotNumber}`;

        select.appendChild(option);

    });

}


/* ==========================================================
   POPULATE DESCRIPTIONS
========================================================== */

function populateDescriptions() {

    const select =
        document.getElementById(
            "wtDescriptionSelect"
        );

    if (!select) {

        return;

    }

    select.innerHTML = `
        <option value="">
            Select Description
        </option>
    `;

    WT_DESCRIPTIONS.forEach(description => {

        const option =
            document.createElement("option");

        option.value = description;

        option.textContent = description;

        select.appendChild(option);

    });

}


/* ==========================================================
   LOAD HOSPITALS
========================================================== */

// async function loadHospitals() {

//     const select =
//         document.getElementById(
//             "wtHospitalSelect"
//         );

//     if (!select) {

//         return;

//     }

//     /*
//         BACKEND READY:

//         Uncomment the API code when backend is available.
//     */

//     /*
//     try {

//         const response =
//             await fetch(
//                 WEEKLY_TIMINGS_API.hospitals
//             );

//         if (!response.ok) {

//             throw new Error(
//                 "Hospital API failed"
//             );

//         }

//         const result =
//             await response.json();

//         const hospitals =
//             result.data ||
//             result.hospitals ||
//             [];

//         renderHospitalOptions(
//             hospitals
//         );

//         return;

//     } catch (error) {

//         console.error(error);

//     }
//     */


//     // Temporary frontend demo data

//     renderHospitalOptions(
//         WT_DEMO_HOSPITALS
//     );

// }



/* ==========================================================
   LOAD HOSPITALS
========================================================== */

// async function loadHospitals() {

//     const select =
//         document.getElementById(
//             "wtHospitalSelect"
//         );

//     if (!select) {

//         return;

//     }


//     /* ======================================================
//        FRONTEND DEMO DATA
      
//        This is used while backend API is not connected.
//        Backend developer can enable API section later.
//     ====================================================== */

//     renderHospitalOptions(
//         WT_DEMO_HOSPITALS
//     );


//     /* ======================================================
//        BACKEND API
      
//        Uncomment this section when backend is ready.
//     ====================================================== */

//     /*
//     try {

//         const response =
//             await fetch(
//                 WEEKLY_TIMINGS_API.hospitals
//             );

//         if (!response.ok) {

//             throw new Error(
//                 "Hospital API failed"
//             );

//         }

//         const result =
//             await response.json();

//         const hospitals =
//             Array.isArray(result)
//                 ? result
//                 : (
//                     result.data ||
//                     result.hospitals ||
//                     []
//                 );

//         if (hospitals.length > 0) {

//             renderHospitalOptions(
//                 hospitals
//             );

//         }

//     } catch (error) {

//         console.error(
//             "Unable to load hospitals from backend:",
//             error
//         );

//         // Keep demo hospitals visible
//         renderHospitalOptions(
//             WT_DEMO_HOSPITALS
//         );

//     }
//     */

// }



/* ==========================================================
   LOAD HOSPITALS
========================================================== */
/* ==========================================================
   LOAD HOSPITALS
   WEEKLY TIMINGS ONLY
========================================================== */


async function loadWeeklyTimingHospitals() {
    const select = document.getElementById("wtHospitalSelect");

    if (!select) {
        console.error("Weekly Timings: hospital dropdown not found");
        return;
    }

    select.innerHTML = '<option value="">Loading hospitals...</option>';

    try {
        const response = await fetch(
            WEEKLY_TIMINGS_API.hospitals + "?v=" + Date.now(),
            {
                method: "GET",
                headers: { Accept: "application/json" },
                credentials: "same-origin"
            }
        );

        if (!response.ok) {
            throw new Error(`Hospital API failed: ${response.status}`);
        }

        const result = await response.json();

        if (!result || result.success !== true || !Array.isArray(result.data)) {
            throw new Error(result?.message || "Invalid hospital API response");
        }

        renderWeeklyTimingHospitalOptions(result.data);
    } catch (error) {
        console.error("Weekly Timings: unable to load hospitals:", error);
        select.innerHTML = '<option value="">Unable to load hospitals</option>';
    }

    await loadSavedSchedules();
}


/* ==========================================================
   RENDER HOSPITAL OPTIONS
========================================================== */

// function renderHospitalOptions(hospitals) {

//     const select =
//         document.getElementById(
//             "wtHospitalSelect"
//         );

//     if (!select) {

//         return;

//     }

//     select.innerHTML = `
//         <option value="">
//             Select Hospital
//         </option>
//     `;

//     hospitals.forEach(hospital => {

//         const option =
//             document.createElement("option");

//         option.value =
//             hospital.id ||
//             hospital.hospital_id;

//         option.textContent =
//             hospital.name ||
//             hospital.hospital_name;

//         select.appendChild(option);

//     });

// }


/* ==========================================================
   RENDER HOSPITAL OPTIONS
========================================================== */

/* ==========================================================
   RENDER HOSPITAL OPTIONS
========================================================== */

/* ==========================================================
   RENDER HOSPITAL OPTIONS
   WEEKLY TIMINGS ONLY
========================================================== */

function renderWeeklyTimingHospitalOptions(hospitals) {

    const select =
        document.getElementById("wtHospitalSelect");

    if (!select) {
        console.error(
            "WEEKLY TIMINGS: hospital dropdown not found"
        );
        return;
    }

    select.innerHTML =
        '<option value="">Select Hospital</option>';

    hospitals.forEach(firm => {

        const hospitalId = firm.id;
        const hospitalName = firm.firm_name;

        if (
            hospitalId === null ||
            hospitalId === undefined ||
            String(hospitalId).trim() === "" ||
            !hospitalName ||
            !String(hospitalName).trim()
        ) {
            return;
        }

        const option =
            document.createElement("option");

        option.value = String(hospitalId);
        option.textContent = String(hospitalName).trim();

        select.appendChild(option);

    });

    if (select.options.length === 1) {
        select.innerHTML =
            '<option value="">No hospitals found</option>';
    }

    console.log(
        "WEEKLY TIMINGS: hospitals loaded:",
        Math.max(0, select.options.length - 1)
    );

}

function handleAdvanceMinutesInput() {
    const input = document.getElementById("wtAdvanceMinutes");

    if (!input) return;

    const minutes = Number.parseInt(input.value, 10);

    wtPatientArrivalBeforeMinutes =
        Number.isFinite(minutes) && minutes >= 0
            ? minutes
            : 0;
}


/* ==========================================================
   EVENT BINDING
========================================================== */

function bindWeeklyTimingEvents() {

    const createButton =
        document.getElementById(
            "wtCreateScheduleButton"
        );

    const addButton =
        document.getElementById(
            "wtAddSlotButton"
        );

    const saveButton =
        document.getElementById(
            "wtSaveScheduleButton"
        );

    const backButton =
        document.getElementById(
            "wtBackToSetupButton"
        );

    const cancelButton =
        document.getElementById(
            "wtCancelBuilderButton"
        );

    const dayOff =
        document.getElementById(
            "wtDayOff"
        );

    const daySelect =
        document.getElementById(
            "wtDaySelect"
        );

    const modalClose =
        document.getElementById(
            "wtViewModalClose"
        );

    const hours24Button =
    document.getElementById(
        "wt24HoursButton"
    );

    const rightTimeButton =
    document.getElementById(
        "wtRightTimeButton"
    );

    const advanceMinutesInput =
    document.getElementById(
        "wtAdvanceMinutes"
    );

    const slotFromInput =
        document.getElementById(
            "wtSlotFrom"
        );

    const slotToInput =
        document.getElementById(
            "wtSlotTo"
        );
    const patientCountInput =
    document.getElementById(
        "wtPatientCount"
    );






    if (createButton) {

        createButton.addEventListener(
            "click",
            createSchedule
        );

    }


    if (addButton) {

        addButton.addEventListener(
            "click",
            handleAddSlotButton
        );

    }


    if (saveButton) {

        saveButton.addEventListener(
            "click",
            saveSchedule
        );

    }


    if (backButton) {

        backButton.addEventListener(
            "click",
            backToSetup
        );

    }


    if (cancelButton) {

        cancelButton.addEventListener(
            "click",
            cancelBuilder
        );

    }


    if (dayOff) {

        dayOff.addEventListener(
            "change",
            toggleDayOffMode
        );

    }


    if (daySelect) {

        daySelect.addEventListener(
            "change",
            updateSlotLimitMessage
        );

    }


    if (modalClose) {

        modalClose.addEventListener(
            "click",
            closeViewModal
        );

    }

    if (hours24Button) {

        hours24Button.addEventListener(
            "click",
            toggle24HoursMode
        );

    }


    if (rightTimeButton) {

        rightTimeButton.addEventListener(
            "click",
            toggleRightTimeMode
        );

    }


    if (advanceMinutesInput) {

        advanceMinutesInput.addEventListener(
            "input",
            handleAdvanceMinutesInput
        );

    }

    if (slotFromInput) {

        slotFromInput.addEventListener(
            "input",
            updatePatientDurationPreview
        );

    }


    if (slotToInput) {

        slotToInput.addEventListener(
            "input",
            updatePatientDurationPreview
        );

    }


    if (patientCountInput) {

        patientCountInput.addEventListener(
            "input",
            updatePatientDurationPreview
        );

    }

}


/* ==========================================================
   TOGGLE 24 HOURS MODE
========================================================== */

function toggle24HoursMode() {

    const button =
        document.getElementById(
            "wt24HoursButton"
        );

    const from =
        document.getElementById(
            "wtOpdFrom"
        );

    const to =
        document.getElementById(
            "wtOpdTo"
        );


    if (
        !button ||
        !from ||
        !to
    ) {

        return;

    }


    if (
        wtOpdBookingMode ===
        "24_hours"
    ) {

        /*
            Switch back to normal
            From / To timing.
        */

        wtOpdBookingMode =
            "timed";


        button.classList.remove(
            "active"
        );


        button.innerHTML = `
            <i class="fa-regular fa-clock"></i>
            24 Hrs
        `;


        from.disabled =
            false;

        to.disabled =
            false;


    } else {

        /*
            Enable 24-hour OPD.

            From / To are no longer
            required.
        */

        wtOpdBookingMode =
            "24_hours";


        from.value =
            "";

        to.value =
            "";


        from.disabled =
            true;

        to.disabled =
            true;


        button.classList.add(
            "active"
        );


        button.innerHTML = `
            <i class="fa-solid fa-check"></i>
            24 Hrs
        `;

    }

}


/* ==========================================================
   TOGGLE RIGHT TIME MODE
========================================================== */

function toggleRightTimeMode() {

    const button =
        document.getElementById(
            "wtRightTimeButton"
        );

    const input =
        document.getElementById(
            "wtAdvanceMinutes"
        );


    if (
        !button ||
        !input
    ) {

        return;

    }


    if (
        wtPatientArrivalMode ===
        "right_time"
    ) {

        /*
            Switch back to
            advance arrival mode.
        */

        wtPatientArrivalMode =
            "advance";


        input.disabled =
            false;


        button.classList.remove(
            "active"
        );


        button.innerHTML = `
            <i class="fa-solid fa-bullseye"></i>
            Right Time
        `;


    } else {

        /*
            Patient should arrive
            at the exact appointment time.
        */

        wtPatientArrivalMode =
            "right_time";


        wtPatientArrivalBeforeMinutes =
            0;


        input.value =
            "0";


        input.disabled =
            true;


        button.classList.add(
            "active"
        );


        button.innerHTML = `
            <i class="fa-solid fa-check"></i>
            Right Time
        `;

    }

}



/* ==========================================================
   WEEKLY TIMINGS BUILDER FUNCTIONS
   Schedule data is currently kept in browser memory.
   Connect save/load/delete to a schedules API before relying
   on persistence across page reloads.
========================================================== */

function wtShowMessage(elementId, message, type = "error") {
    const element = document.getElementById(elementId);
    if (!element) return;

    element.textContent = message;
    element.hidden = !message;
    element.classList.remove("success", "error", "info");
    element.classList.add(type);
}

function wtGetSelectedHospitalName() {
    const select = document.getElementById("wtHospitalSelect");
    if (!select || select.selectedIndex < 0) return "";
    return select.options[select.selectedIndex]?.textContent?.trim() || "";
}

function wtFindDay(dayName) {
    if (!wtCurrentSchedule) return null;

    let day = wtCurrentSchedule.days.find(item => item.day === dayName);
    if (!day) {
        day = { day: dayName, day_off: false, slots: [] };
        wtCurrentSchedule.days.push(day);
    }

    return day;
}

function wtCountSlots(schedule = wtCurrentSchedule) {
    if (!schedule || !Array.isArray(schedule.days)) return 0;
    return schedule.days.reduce(
        (total, day) => total + (Array.isArray(day.slots) ? day.slots.length : 0),
        0
    );
}

function createSchedule() {
    const hospitalSelect = document.getElementById("wtHospitalSelect");
    const opdFrom = document.getElementById("wtOpdFrom");
    const opdTo = document.getElementById("wtOpdTo");

    if (!hospitalSelect?.value) {
        wtShowMessage("wtSetupMessage", "Please select a hospital.");
        return;
    }

    if (wtOpdBookingMode !== "24_hours") {
        if (!opdFrom?.value || !opdTo?.value) {
            wtShowMessage("wtSetupMessage", "Please enter the OPD booking start and end times.");
            return;
        }
        if (opdFrom.value >= opdTo.value) {
            wtShowMessage("wtSetupMessage", "OPD end time must be later than start time.");
            return;
        }
    }

    wtShowMessage("wtSetupMessage", "");

    wtEditingScheduleId = null;
    wtCurrentSchedule = {
        id: `SCH-${Date.now()}`,
        hospital_id: String(hospitalSelect.value),
        hospital_name: wtGetSelectedHospitalName(),
        opd_booking_from: wtOpdBookingMode === "24_hours" ? "" : opdFrom.value,
        opd_booking_to: wtOpdBookingMode === "24_hours" ? "" : opdTo.value,
        opd_booking_mode: wtOpdBookingMode,
        patient_arrival_mode: wtPatientArrivalMode,
        patient_arrival_before_minutes: Number(
            document.getElementById("wtAdvanceMinutes")?.value || 0
        ),
        days: []
    };

    const builderHospital = document.getElementById("wtBuilderHospital");
    const builderTiming = document.getElementById("wtBuilderOpdTiming");
    if (builderHospital) builderHospital.textContent = wtCurrentSchedule.hospital_name;
    if (builderTiming) {
        builderTiming.textContent = wtCurrentSchedule.opd_booking_mode === "24_hours"
            ? "24 Hours"
            : `${wtCurrentSchedule.opd_booking_from} – ${wtCurrentSchedule.opd_booking_to}`;
    }

    const setup = document.getElementById("wtSetupCard");
    const builder = document.getElementById("wtBuilderCard");
    if (setup) setup.hidden = true;
    if (builder) builder.hidden = false;

    populateDays();
    populateSlots();
    populateDescriptions();
    wtShowMessage("wtEntryMessage", "");
    renderCurrentWeeklySchedule();
}

function handleAddSlotButton() {
    if (!wtCurrentSchedule) {
        wtShowMessage("wtEntryMessage", "Create a schedule first.");
        return;
    }

    const dayName = document.getElementById("wtDaySelect")?.value;
    const slotNumber = Number(document.getElementById("wtSlotSelect")?.value);
    const from = document.getElementById("wtSlotFrom")?.value;
    const to = document.getElementById("wtSlotTo")?.value;
    const patientCount = Number(document.getElementById("wtPatientCount")?.value);
    const description = document.getElementById("wtDescriptionSelect")?.value;
    const dayOff = Boolean(document.getElementById("wtDayOff")?.checked);

    if (!dayName) {
        wtShowMessage("wtEntryMessage", "Please select a day.");
        return;
    }

    const day = wtFindDay(dayName);

    // If Day Off switch is active
    if (dayOff) {
        if (day.slots && day.slots.length > 0) {
            wtShowMessage("wtEntryMessage", "Remove this day's shifts before marking it as a day off.");
            return;
        }
        day.day_off = true;
        day.slots = [];
        wtShowMessage("wtEntryMessage", `${dayName} marked as a day off.`, "success");
        renderCurrentWeeklySchedule();
        return;
    }

    // CRITICAL: Clear day_off flag when adding regular shifts
    day.day_off = false;

    if (!slotNumber || !from || !to || !patientCount || !description) {
        wtShowMessage("wtEntryMessage", "Complete the shift, time, patient count and description fields.");
        return;
    }

    if (from >= to) {
        wtShowMessage("wtEntryMessage", "Shift end time must be later than start time.");
        return;
    }

    if (!Array.isArray(day.slots)) {
        day.slots = [];
    }

    if (day.slots.length >= 4) {
        wtShowMessage("wtEntryMessage", "You can add up to 4 shifts per day.");
        return;
    }

    if (day.slots.some(slot => Number(slot.slot) === slotNumber)) {
        wtShowMessage("wtEntryMessage", `Shift ${slotNumber} already exists for ${dayName}.`);
        return;
    }

    const overlaps = day.slots.some(slot => from < slot.to && to > slot.from);
    if (overlaps) {
        wtShowMessage("wtEntryMessage", "This shift overlaps another shift on the selected day.");
        return;
    }

    day.slots.push({
        id: `SL-${Date.now()}-${Math.floor(Math.random() * 10000)}`,
        slot: slotNumber,
        from,
        to,
        patient_count: patientCount,
        description
    });

    day.slots.sort((a, b) => Number(a.slot) - Number(b.slot));

    // Reset input fields
    const slotSelect = document.getElementById("wtSlotSelect");
    const fromInput = document.getElementById("wtSlotFrom");
    const toInput = document.getElementById("wtSlotTo");
    const countInput = document.getElementById("wtPatientCount");
    const descSelect = document.getElementById("wtDescriptionSelect");

    if (fromInput) fromInput.value = "";
    if (toInput) toInput.value = "";
    if (countInput) countInput.value = "";
    if (descSelect) descSelect.value = "";

    // Automatically select the next shift number for convenience
    if (slotSelect) {
        const used = day.slots.map(s => Number(s.slot));
        const next = [1, 2, 3, 4].find(s => !used.includes(s));
        slotSelect.value = next ? String(next) : "";
    }

    wtShowMessage("wtEntryMessage", `${dayName} Shift ${slotNumber} added successfully.`, "success");
    renderCurrentWeeklySchedule();
}
function toggleDayOffMode() {
    const dayOff = document.getElementById("wtDayOff");
    const slotFields = [
        "wtSlotSelect", "wtSlotFrom", "wtSlotTo",
        "wtPatientCount", "wtDescriptionSelect"
    ];

    slotFields.forEach(id => {
        const field = document.getElementById(id);
        if (field) field.disabled = Boolean(dayOff?.checked);
    });
}

function updateSlotLimitMessage() {
    const dayName = document.getElementById("wtDaySelect")?.value;
    const day = wtCurrentSchedule?.days?.find(item => item.day === dayName);
    const badge = document.getElementById("wtTotalSlotsBadge");
    if (badge) {
        const count = wtCountSlots();
        badge.textContent = `${count} ${count === 1 ? "Shift" : "Shifts"}`;
    }

    if (day && day.slots.length >= 4) {
        wtShowMessage("wtEntryMessage", "This day already has the maximum of 4 shifts.");
    } else {
        wtShowMessage("wtEntryMessage", "");
    }
}

function updatePatientDurationPreview() {
    const from = document.getElementById("wtSlotFrom")?.value;
    const to = document.getElementById("wtSlotTo")?.value;
    const patientCount = Number(document.getElementById("wtPatientCount")?.value || 0);
    const preview = document.getElementById("wtPatientDurationPreview");

    if (!preview) return;

    if (!from || !to || from >= to || patientCount <= 0) {
        preview.textContent = "--";
        return;
    }

    const [fh, fm] = from.split(":").map(Number);
    const [th, tm] = to.split(":").map(Number);
    const totalMinutes = (th * 60 + tm) - (fh * 60 + fm);
    const minutesPerPatient = Math.floor(totalMinutes / patientCount);

    preview.textContent = minutesPerPatient > 0
        ? `${minutesPerPatient} min per patient`
        : "Duration too short for patient count";
}



// Map day names to week numbers (Monday = 1, Sunday = 7)
const WT_DAY_MAP = {
    "Monday": 1,
    "Tuesday": 2,
    "Wednesday": 3,
    "Thursday": 4,
    "Friday": 5,
    "Saturday": 6,
    "Sunday": 7
};

function renderCurrentWeeklySchedule() {
    const container = document.getElementById("wtDaysList");
    const emptyState = document.getElementById("wtScheduleEmpty");
    const badge = document.getElementById("wtTotalSlotsBadge");

    if (!container || !wtCurrentSchedule) {
        return;
    }

    const days = wtCurrentSchedule.days || [];
    const totalSlots = wtCountSlots(wtCurrentSchedule);

    if (badge) {
        badge.textContent = `${totalSlots} ${totalSlots === 1 ? "Slot" : "Slots"}`;
    }

    container.innerHTML = "";
    if (emptyState) {
        emptyState.hidden = days.length > 0;
    }

    // Sort days chronologically (Monday -> Sunday)
    days.sort((a, b) => (WT_DAY_MAP[a.day] || 99) - (WT_DAY_MAP[b.day] || 99));

    days.forEach((day, index) => {
        const slotCount = (day.slots || []).length;
        const dayNumber = WT_DAY_MAP[day.day] || (index + 1);

        const card = document.createElement("div");
        card.className = "wt-day-accordion wt-day-open"; // Open by default

        // Header Row
        const header = document.createElement("div");
        header.className = "wt-day-header";

        header.innerHTML = `
            <div class="wt-day-main">
                <div class="wt-day-number">${dayNumber}</div>
                <div class="wt-day-name-wrap">
                    <strong>${day.day}</strong>
                    <span>${day.day_off ? "No OPD available" : `${slotCount} / 4 shift added`}</span>
                </div>
            </div>
            <div class="wt-day-right">
                ${day.day_off
                    ? `<span class="wt-status-badge wt-off-badge"><i class="fa-solid fa-moon"></i> Day Off</span>`
                    : `<span class="wt-status-badge wt-active-badge"><i class="fa-solid fa-circle-check"></i> ${slotCount}${slotCount === 1 ? 'Slot' : 'Slots'}</span>`
                }
                <button type="button" class="wt-chevron-btn" aria-label="Toggle Day">
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
            </div>
        `;

        // Body Content
        const body = document.createElement("div");
        body.className = "wt-day-content";

        if (day.day_off) {
            body.innerHTML = `
                <div class="wt-day-off-banner">
                    <div class="wt-day-off-left">
                        <i class="fa-solid fa-mug-hot"></i>
                        <div>
                            <strong>${day.day} is a Day Off</strong>
                            <small>No OPD shifts are scheduled for this day.</small>
                        </div>
                    </div>
                    <button type="button" class="wt-remove-dayoff-btn">
                        <i class="fa-solid fa-rotate-left"></i> Remove Day Off
                    </button>
                </div>
            `;

            body.querySelector(".wt-remove-dayoff-btn").addEventListener("click", (e) => {
                e.stopPropagation();
                wtCurrentSchedule.days = wtCurrentSchedule.days.filter(item => item !== day);
                renderCurrentWeeklySchedule();
            });
        } else {
            const shiftListWrap = document.createElement("div");
            shiftListWrap.className = "wt-shift-list-wrap";

            (day.slots || []).forEach(slot => {
                const shiftCard = document.createElement("div");
                shiftCard.className = "wt-slot-row";

                const patientCount = slot.patient_count ?? "--";
                let durationText = "--";
                if (slot.from && slot.to && Number(patientCount) > 0) {
                    const [fh, fm] = slot.from.split(":").map(Number);
                    const [th, tm] = slot.to.split(":").map(Number);
                    const totalMins = (th * 60 + tm) - (fh * 60 + fm);
                    if (totalMins > 0) {
                        const calculated = totalMins / Number(patientCount);
                        durationText = Number.isInteger(calculated) ? `${calculated} min` : `${calculated.toFixed(2)} min`;
                    }
                }

                shiftCard.innerHTML = `
                    <div class="wt-slot-left" style="display: flex; align-items: center; gap: 24px;">
                        <!-- Number on top, Edit + Delete horizontally beneath it -->
                        <div style="display: flex; flex-direction: column; align-items: center; gap: 6px; flex-shrink: 0;">
                            <div class="wt-slot-number">${slot.slot}</div>
                            <div style="display: inline-flex; align-items: center; gap: 8px; padding: 3px 6px; border-radius: 12px; background: #f8fafc;">
                                <button type="button" class="wt-slot-action-btn wt-slot-edit" title="Edit Shift" style="background: none; border: none; cursor: pointer; padding: 2px; color: #3b82f6; font-size: 13px; display: flex; align-items: center;">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <button type="button" class="wt-slot-action-btn wt-slot-delete" title="Delete Shift" style="background: none; border: none; cursor: pointer; padding: 2px; color: #ef4444; font-size: 13px; display: flex; align-items: center;">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Timing -->
                        <div class="wt-slot-time">
                            ${slot.from} <i class="fa-solid fa-arrow-right"></i> ${slot.to}
                        </div>

                        <!-- Description Tag -->
                        ${slot.description ? `
                            <div class="wt-slot-description">
                                <i class="fa-solid fa-tag"></i> <span>${slot.description}</span>
                            </div>
                        ` : ''}
                    </div>

                    <!-- Right metadata: Patient count & duration -->
                    <div class="wt-slot-right-meta">
                        <div class="wt-slot-patients">
                            <i class="fa-solid fa-users"></i> Patients <strong>${patientCount}</strong>
                        </div>
                        <div class="wt-slot-duration">
                            <i class="fa-regular fa-clock"></i> Time / Patient <strong>${durationText}</strong>
                        </div>
                    </div>
                `;

                // Edit shift handler
                shiftCard.querySelector(".wt-slot-edit").addEventListener("click", (e) => {
                    e.stopPropagation();
                    const daySelect = document.getElementById("wtDaySelect");
                    const slotSelect = document.getElementById("wtSlotSelect");
                    const slotFrom = document.getElementById("wtSlotFrom");
                    const slotTo = document.getElementById("wtSlotTo");
                    const patientInput = document.getElementById("wtPatientCount");
                    const descSelect = document.getElementById("wtDescriptionSelect");

                    if (daySelect) daySelect.value = day.day;
                    if (slotSelect) slotSelect.value = String(slot.slot);
                    if (slotFrom) slotFrom.value = slot.from;
                    if (slotTo) slotTo.value = slot.to;
                    if (patientInput) patientInput.value = slot.patient_count;
                    if (descSelect) descSelect.value = slot.description;

                    updatePatientDurationPreview();

                    day.slots = day.slots.filter(item => item.id !== slot.id);
                    renderCurrentWeeklySchedule();
                    document.querySelector(".wt-entry-panel")?.scrollIntoView({ behavior: "smooth" });
                });

                // Delete shift handler
                shiftCard.querySelector(".wt-slot-delete").addEventListener("click", (e) => {
                    e.stopPropagation();
                    day.slots = day.slots.filter(item => item.id !== slot.id);
                    if (day.slots.length === 0) {
                        wtCurrentSchedule.days = wtCurrentSchedule.days.filter(item => item !== day);
                    }
                    renderCurrentWeeklySchedule();
                });

                shiftListWrap.appendChild(shiftCard);
            });

            body.appendChild(shiftListWrap);

            // Add Shift Bar
            const addBar = document.createElement("div");
            addBar.className = "wt-inline-add-slot";
            addBar.innerHTML = `
                <span><i class="fa-solid fa-plus"></i> Add Shift</span>
                <span class="divider">|</span>
                <span>${slotCount} / 4</span>
            `;

            addBar.addEventListener("click", (e) => {
                e.stopPropagation();
                const daySelect = document.getElementById("wtDaySelect");
                const slotSelect = document.getElementById("wtSlotSelect");
                if (daySelect) daySelect.value = day.day;
                if (slotSelect) {
                    const used = day.slots.map(s => Number(s.slot));
                    const next = [1, 2, 3, 4].find(s => !used.includes(s));
                    if (next) slotSelect.value = String(next);
                }
                document.querySelector(".wt-entry-panel")?.scrollIntoView({ behavior: "smooth" });
            });

            body.appendChild(addBar);
        }

        card.appendChild(header);
        card.appendChild(body);

        // Click on header toggles accordion open/closed
        header.addEventListener("click", () => {
            card.classList.toggle("wt-day-open");
        });

        container.appendChild(card);
    });
}
async function saveSchedule() {
    if (!wtCurrentSchedule) {
        wtShowMessage("wtEntryMessage", "Create a schedule first.");
        return;
    }

    if (!wtCurrentSchedule.days.length) {
        wtShowMessage("wtEntryMessage", "Add at least one shift or day off before saving.");
        return;
    }

    const saveButton = document.getElementById("wtSaveScheduleButton");
    if (saveButton) {
        saveButton.disabled = true;
        saveButton.dataset.originalText = saveButton.textContent;
        saveButton.textContent = "Saving...";
    }

    try {
        const payload = { ...wtCurrentSchedule, id: wtEditingScheduleId || null };
        const response = await fetch(WEEKLY_TIMINGS_API.save, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            credentials: "same-origin",
            body: JSON.stringify(payload)
        });

        const result = await response.json();
        if (!response.ok || result.success !== true) {
            throw new Error(result.message || `Save failed (${response.status})`);
        }

        wtCurrentSchedule = null;
        wtEditingScheduleId = null;

        const setup = document.getElementById("wtSetupCard");
        const builder = document.getElementById("wtBuilderCard");
        if (setup) setup.hidden = false;
        if (builder) builder.hidden = true;

        await loadSavedSchedules();
        wtShowMessage("wtSetupMessage", result.message || "Schedule saved successfully.", "success");
    } catch (error) {
        console.error("WEEKLY TIMINGS: save failed:", error);
        wtShowMessage("wtEntryMessage", error.message || "Unable to save schedule.");
    } finally {
        if (saveButton) {
            saveButton.disabled = false;
            saveButton.textContent = saveButton.dataset.originalText || "Save Schedule";
            delete saveButton.dataset.originalText;
        }
    }
}

async function loadSavedSchedules() {
    const container = document.getElementById("wtSavedSchedulesContainer");
    if (container) {
        container.innerHTML = '<p class="wt-saved-empty">Loading saved schedules...</p>';
    }

    try {
        const response = await fetch(WEEKLY_TIMINGS_API.schedules, {
            method: "GET",
            headers: { "Accept": "application/json" },
            credentials: "same-origin"
        });
        const result = await response.json();

        if (!response.ok || result.success !== true || !Array.isArray(result.data)) {
            throw new Error(result.message || `Unable to load schedules (${response.status})`);
        }

        wtSavedSchedules = result.data.map(schedule => ({
            ...schedule,
            id: String(schedule.id),
            hospital_id: String(schedule.hospital_id),
            days: Array.isArray(schedule.days) ? schedule.days : []
        }));
        renderSavedSchedules();
    } catch (error) {
        console.error("WEEKLY TIMINGS: unable to load saved schedules:", error);
        wtSavedSchedules = [];
        renderSavedSchedules();
        if (container) {
            const message = document.createElement("p");
            message.className = "wt-saved-empty";
            message.textContent = "Unable to load saved schedules. Please refresh and try again.";
            container.replaceChildren(message);
        }
    }
}

function backToSetup() {
    const setup = document.getElementById("wtSetupCard");
    const builder = document.getElementById("wtBuilderCard");
    if (setup) setup.hidden = false;
    if (builder) builder.hidden = true;
}

function cancelBuilder() {
    wtCurrentSchedule = null;
    wtEditingScheduleId = null;
    wtShowMessage("wtEntryMessage", "");
    const setup = document.getElementById("wtSetupCard");
    const builder = document.getElementById("wtBuilderCard");
    if (setup) setup.hidden = false;
    if (builder) builder.hidden = true;
}

function renderSavedSchedules() {
    const container = document.getElementById("wtSavedSchedulesContainer");
    if (!container) return;

    container.innerHTML = "";

    if (!Array.isArray(wtSavedSchedules) || wtSavedSchedules.length === 0) {
        const empty = document.createElement("p");
        empty.className = "wt-saved-empty";
        empty.textContent = "No schedules saved yet.";
        container.appendChild(empty);
        return;
    }

    wtSavedSchedules.forEach(schedule => {
        const card = document.createElement("article");
        card.className = "wt-saved-card";

        const heading = document.createElement("h3");
        heading.textContent = schedule.hospital_name || wtHospitalNameById(schedule.hospital_id);
        const timing = document.createElement("p");
        timing.textContent = schedule.opd_booking_mode === "24_hours"
            ? "OPD: 24 Hours"
            : `OPD: ${schedule.opd_booking_from || "--"} – ${schedule.opd_booking_to || "--"}`;
        const summary = document.createElement("p");
        summary.textContent = `${schedule.days?.length || 0} day(s) · ${wtCountSlots(schedule)} shift(s)`;

        const actions = document.createElement("div");
        actions.className = "wt-saved-actions";

        const view = document.createElement("button");
        view.type = "button";
        view.className = "wt-outline-btn";
        view.textContent = "View";
        view.addEventListener("click", () => openScheduleView(schedule));

        const edit = document.createElement("button");
        edit.type = "button";
        edit.className = "wt-outline-btn";
        edit.textContent = "Edit";
        edit.addEventListener("click", () => editSchedule(schedule.id));

        const remove = document.createElement("button");
        remove.type = "button";
        remove.className = "wt-cancel-btn";
        remove.textContent = "Delete";
        remove.addEventListener("click", async () => {
            if (!window.confirm("Delete this schedule?")) return;

            remove.disabled = true;
            remove.textContent = "Deleting...";

            try {
                const response = await fetch(
                    `${WEEKLY_TIMINGS_API.delete}?id=${encodeURIComponent(schedule.id)}`,
                    {
                        method: "DELETE",
                        headers: { "Accept": "application/json" },
                        credentials: "same-origin"
                    }
                );
                const result = await response.json();

                if (!response.ok || result.success !== true) {
                    throw new Error(result.message || `Delete failed (${response.status})`);
                }
                await loadSavedSchedules();
            } catch (error) {
                console.error("WEEKLY TIMINGS: delete failed:", error);
                alert(error.message || "Unable to delete schedule.");
                remove.disabled = false;
                remove.textContent = "Delete";
            }
        });

        actions.append(view, edit, remove);
        card.append(heading, timing, summary, actions);
        container.appendChild(card);
    });
}

function wtHospitalNameById(id) {
    const select = document.getElementById("wtHospitalSelect");
    const option = select
        ? Array.from(select.options).find(item => String(item.value) === String(id))
        : null;
    return option?.textContent?.trim() || "Hospital";
}

function openScheduleView(schedule) {
    const modal = document.getElementById("wtViewModal");
    const hospital = document.getElementById("wtModalHospital");
    const opd = document.getElementById("wtModalOpd");
    const content = document.getElementById("wtModalContent");
    if (!modal || !content) return;

    if (hospital) hospital.textContent = schedule.hospital_name || wtHospitalNameById(schedule.hospital_id);
    if (opd) {
        opd.textContent = schedule.opd_booking_mode === "24_hours"
            ? "OPD: 24 Hours"
            : `OPD: ${schedule.opd_booking_from || "--"} – ${schedule.opd_booking_to || "--"}`;
    }

    content.innerHTML = "";
    (schedule.days || []).forEach(day => {
        const section = document.createElement("section");
        section.style.marginBottom = "16px";

        const title = document.createElement("h4");
        title.textContent = day.day;
        title.style.marginBottom = "8px";
        section.appendChild(title);

        if (day.day_off) {
            const p = document.createElement("p");
            p.textContent = "Day Off";
            section.appendChild(p);
        } else {
            (day.slots || []).forEach(slot => {
                const patientCount = Number(slot.patient_count || 0);
                let minsPerPatientText = "-- mins per patient";

                if (slot.from && slot.to && patientCount > 0) {
                    const [fh, fm] = slot.from.split(":").map(Number);
                    const [th, tm] = slot.to.split(":").map(Number);
                    const totalMins = (th * 60 + tm) - (fh * 60 + fm);
                    if (totalMins > 0) {
                        const calc = totalMins / patientCount;
                        const formattedMins = Number.isInteger(calc) ? calc : calc.toFixed(1);
                        minsPerPatientText = `${formattedMins} ${calc === 1 ? "min" : "mins"} per patient`;
                    }
                }

                const dotSeparator = `<span style="display: inline-block; font-size: 13px; margin: 0 10px; color: #2563eb; vertical-align: middle;">●</span>`;

                const parts = [
                    `Shift ${slot.slot}`,
                    `${slot.from || "--"}–${slot.to || "--"}`,
                    `${patientCount > 0 ? patientCount : "--"} patients`,
                    minsPerPatientText
                ];

                if (slot.description && String(slot.description).trim() !== "") {
                    parts.push(String(slot.description).trim());
                }

                const p = document.createElement("p");
                p.style.margin = "6px 0";
                p.style.lineHeight = "1.6";
                p.style.fontWeight = "500";
                p.style.color = "#1e293b";
                p.innerHTML = parts.join(dotSeparator);
                section.appendChild(p);
            });
        }
        content.appendChild(section);
    });

    modal.hidden = false;
}
function closeViewModal() {
    const modal = document.getElementById("wtViewModal");
    if (modal) modal.hidden = true;
}

function editSchedule(scheduleId) {
    const schedule = wtSavedSchedules.find(item => String(item.id) === String(scheduleId));
    if (!schedule) return;

    wtCurrentSchedule = JSON.parse(JSON.stringify(schedule));
    wtEditingScheduleId = schedule.id;

    const hospitalSelect = document.getElementById("wtHospitalSelect");
    if (hospitalSelect) hospitalSelect.value = String(schedule.hospital_id);

    const opdFrom = document.getElementById("wtOpdFrom");
    const opdTo = document.getElementById("wtOpdTo");
    if (opdFrom) opdFrom.value = schedule.opd_booking_from || "";
    if (opdTo) opdTo.value = schedule.opd_booking_to || "";

    wtOpdBookingMode = schedule.opd_booking_mode || "timed";
    wtPatientArrivalMode = schedule.patient_arrival_mode || "advance";
    wtPatientArrivalBeforeMinutes = Number(schedule.patient_arrival_before_minutes || 0);

    const advance = document.getElementById("wtAdvanceMinutes");
    if (advance) advance.value = String(wtPatientArrivalBeforeMinutes);

    const builderHospital = document.getElementById("wtBuilderHospital");
    const builderTiming = document.getElementById("wtBuilderOpdTiming");
    if (builderHospital) builderHospital.textContent = schedule.hospital_name || wtHospitalNameById(schedule.hospital_id);
    if (builderTiming) builderTiming.textContent = wtOpdBookingMode === "24_hours"
        ? "24 Hours"
        : `${schedule.opd_booking_from || "--"} – ${schedule.opd_booking_to || "--"}`;

    const setup = document.getElementById("wtSetupCard");
    const builder = document.getElementById("wtBuilderCard");
    if (setup) setup.hidden = true;
    if (builder) builder.hidden = false;
    renderCurrentWeeklySchedule();
}



/*
* dashboard.php loads Weekly Timings as a dynamic section. Wait for its
* markup before initializing, instead of running too early on page load.
*/
(function waitForWeeklyTimingsSection() {
    const tryInit = () => {
        if (document.getElementById("wtHospitalSelect")) {
            initWeeklyTimings();
            return true;
        }
        return false;
    };

    if (tryInit()) return;

    const observer = new MutationObserver(() => {
        if (tryInit()) {
            observer.disconnect();
        }
    });

    observer.observe(document.documentElement, {
        childList: true,
        subtree: true
    });
})();