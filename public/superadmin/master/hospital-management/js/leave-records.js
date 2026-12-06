/* ==========================================================
                    LEAVE RECORDS
========================================================== */

/*
    Backend-ready API endpoints.

    GET
    /api/hospital-management/my-hospitals

    GET
    /api/hospital-management/leave-records?range=current_previous

    GET
    /api/hospital-management/leave-records?range=last_6_months

    POST
    /api/hospital-management/leave-records

    PUT
    /api/hospital-management/leave-records/{id}

    DELETE
    /api/hospital-management/leave-records/{id}

    IMPORTANT:
    DELETE must be a SOFT DELETE on backend.

    Backend should NOT physically remove the record.

    Instead:

        is_deleted = 1
        deleted_by_choice_id = logged-in Choice ID
        deleted_at = current timestamp

    This keeps the audit history.
*/


/* ==========================================================
                    CONFIGURATION
========================================================== */

console.log("LEAVE RECORDS FILE EXECUTED");
const USE_LEAVE_DEMO_DATA = false;
const LEAVE_API = {
    hospitals:"/master/hospital-management/api/leave-records/get-medical-firms.php",
    records: "/master/hospital-management/api/leave-records/get.php",
    save: "/master/hospital-management/api/leave-records/save.php",
   delete: "/master/hospital-management/api/leave-records/delete.php"
};



/* ==========================================================
                    DEMO HOSPITALS
========================================================== */

const LEAVE_DEMO_HOSPITALS = [

    {
        id: "1",
        name: "City Care Hospital"
    },

    {
        id: "2",
        name: "Shree Multispeciality Hospital"
    },

    {
        id: "3",
        name: "Amravati Medical Centre"
    }

];


/* ==========================================================
                    DEMO RECORDS
========================================================== */

const LEAVE_DEMO_RECORDS = [

    {
        id: "LEAVE001",
        hospital_id: "1",
        hospital_name: "City Care Hospital",
        date: "2026-09-16",
        reason: "Personal appointment",

        slot1_off: true,
        slot2_off: false,
        slot3_off: false,
        slot4_off: false,

        whole_day_off: false,

        created_by_choice_id: "DR1001",
        created_by_role: "Doctor",
        created_at: "2026-09-10 10:30:00",

        deleted_by_choice_id: "",
        deleted_by_role: "",
        deleted_at: "",

        is_deleted: false,
        status: "active"
    },


    {
        id: "LEAVE002",
        hospital_id: "2",
        hospital_name: "Shree Multispeciality Hospital",
        date: "2026-09-20",
        reason: "Medical conference",

        slot1_off: false,
        slot2_off: true,
        slot3_off: true,
        slot4_off: false,

        whole_day_off: false,

        created_by_choice_id: "DR1001",
        created_by_role: "Doctor",
        created_at: "2026-09-10 11:00:00",

        deleted_by_choice_id: "",
        deleted_by_role: "",
        deleted_at: "",

        is_deleted: false,
        status: "active"
    },


    {
        id: "LEAVE003",
        hospital_id: "1",
        hospital_name: "City Care Hospital",
        date: "2026-09-25",
        reason: "Personal work",

        slot1_off: false,
        slot2_off: false,
        slot3_off: false,
        slot4_off: false,

        whole_day_off: true,

        created_by_choice_id: "REC2002",
        created_by_role: "Receptionist",
        created_at: "2026-09-11 09:15:00",

        deleted_by_choice_id: "",
        deleted_by_role: "",
        deleted_at: "",

        is_deleted: false,
        status: "active"
    },


    /* Older demo record */

    {
        id: "LEAVE004",
        hospital_id: "3",
        hospital_name: "Amravati Medical Centre",
        date: "2026-08-12",
        reason: "Family function",

        slot1_off: false,
        slot2_off: false,
        slot3_off: false,
        slot4_off: false,

        whole_day_off: true,

        created_by_choice_id: "DR1001",
        created_by_role: "Doctor",
        created_at: "2026-08-05 10:00:00",

        deleted_by_choice_id: "",
        deleted_by_role: "",
        deleted_at: "",

        is_deleted: false,
        status: "active"
    },


    /* Deleted demo record */

    {
        id: "LEAVE005",
        hospital_id: "1",
        hospital_name: "City Care Hospital",
        date: "2026-07-18",
        reason: "Personal leave",

        slot1_off: false,
        slot2_off: false,
        slot3_off: false,
        slot4_off: false,

        whole_day_off: true,

        created_by_choice_id: "DR1001",
        created_by_role: "Doctor",
        created_at: "2026-07-10 09:00:00",

        deleted_by_choice_id: "REC2002",
        deleted_by_role: "Receptionist",
        deleted_at: "2026-07-12 14:20:00",

        is_deleted: true,
        status: "deleted"
    },


    {
        id: "LEAVE006",
        hospital_id: "2",
        hospital_name: "Shree Multispeciality Hospital",
        date: "2026-06-09",
        reason: "Training program",

        slot1_off: true,
        slot2_off: true,
        slot3_off: false,
        slot4_off: false,

        whole_day_off: false,

        created_by_choice_id: "REC2002",
        created_by_role: "Receptionist",
        created_at: "2026-06-01 10:00:00",

        deleted_by_choice_id: "",
        deleted_by_role: "",
        deleted_at: "",

        is_deleted: false,
        status: "active"
    }

];


/* ==========================================================
                    STATE
========================================================== */

let leaveHospitals = [];

let leaveRecords = [];

let currentRecentRecords = [];

let currentSixMonthRecords = [];

let editingLeaveId = null;


/* ==========================================================
                    INITIALIZATION
========================================================== */

function initializeLeaveRecords() {

    console.log("=================================");
    console.log("Leave Records section initialized");
    console.log("=================================");

    setupLeaveEvents();

    setMinimumLeaveDate();

    loadLeaveHospitals();

}


/* ==========================================================
                    LOAD HOSPITALS
========================================================== */

async function loadLeaveHospitals() {
    try {
        const response = await fetch(LEAVE_API.hospitals, {
            cache: "no-store"
        });

        if (!response.ok) {
            throw new Error("Unable to load hospitals.");
        }

        const result = await response.json();

        if (result.success === false) {
            throw new Error(result.message || "Unable to load hospitals.");
        }

        const hospitals = Array.isArray(result)
            ? result
            : (result.data || result.hospitals || []);

        const uniqueHospitals = new Map();

        hospitals.forEach(function(hospital) {
            const name = String(
                hospital.firm_name ||
                hospital.name ||
                hospital.hospital_name ||
                ""
            ).trim();

            if (!name) {
                return;
            }

            const key = name.toLowerCase();

            if (!uniqueHospitals.has(key)) {
                uniqueHospitals.set(key, {
                    ...hospital,
                    id: hospital.id || hospital.hospital_id,
                    firm_name: name
                });
            }
        });

        leaveHospitals = Array.from(uniqueHospitals.values());

        console.log("Unique Hospital List:", leaveHospitals);

        renderLeaveHospitalOptions();
        loadLeaveRecords();

    } catch (error) {
        console.error("Hospital loading error:", error);

        leaveHospitals = [];
        renderLeaveHospitalOptions();
    }
}

/* ==========================================================
                    HOSPITAL OPTIONS
========================================================== */

function renderLeaveHospitalOptions() {

    const select = document.getElementById("leaveHospital");

    if (!select) {
        console.error("leaveHospital dropdown not found.");
        return;
    }

    select.innerHTML = '<option value="">Select Hospital</option>';

    leaveHospitals.forEach(function(hospital) {

        const option = document.createElement("option");

        option.value =
            hospital.id || hospital.hospital_id || "";

        option.textContent =
            hospital.firm_name ||
            hospital.name ||
            hospital.hospital_name ||
            "";

        select.appendChild(option);

    });
}

function getHospitalName(hospitalId) {

    const hospital = leaveHospitals.find(item =>
        String(item.id || item.hospital_id) === String(hospitalId)
    );

    return hospital
        ? (
            hospital.firm_name ||
            hospital.name ||
            hospital.hospital_name ||
            ""
        )
        : "";
}


/* ==========================================================
                    LOAD LEAVE RECORDS
========================================================== */

async function loadLeaveRecords() {

    if (USE_LEAVE_DEMO_DATA) {

        leaveRecords =
            LEAVE_DEMO_RECORDS.map(normalizeLeaveRecord);

        renderRecentLeaveRecords();

        return;
    }


    try {

        const response =
            await fetch(
                LEAVE_API.records +
                "?range=current_previous"
            );

        if (!response.ok) {

            throw new Error(
                "Unable to load leave records."
            );

        }

        const result =
            await response.json();

        const records =
            Array.isArray(result)
                ? result
                : (result.data || result.records || []);

        leaveRecords =
            records.map(normalizeLeaveRecord);

        renderRecentLeaveRecords();

    } catch (error) {

        console.error(
            "Leave records loading error:",
            error
        );

        leaveRecords = [];

        renderRecentLeaveRecords();

    }

}


/* ==========================================================
                    NORMALIZE RECORD
========================================================== */

function normalizeLeaveRecord(record) {

    return {

        id:
            record.id ||
            record.leave_id,

        hospital_id:
            String(
                record.hospital_id ||
                ""
            ),

        hospital_name:
            record.hospital_name ||
            getHospitalName(record.hospital_id) ||
            "Unknown Hospital",

        date:
            record.date ||
            record.leave_date,

        reason:
            record.reason ||
            "",

        slot1_off:
            Boolean(
                record.slot1_off
            ),

        slot2_off:
            Boolean(
                record.slot2_off
            ),

        slot3_off:
            Boolean(
                record.slot3_off
            ),

        slot4_off:
            Boolean(
                record.slot4_off
            ),

        whole_day_off:
            Boolean(
                record.whole_day_off
            ),

        created_by_choice_id:
            record.created_by_choice_id ||
            record.added_by_choice_id ||
            record.created_by ||
            "-",

        created_by_role:
            record.created_by_role ||
            record.added_by_role ||
            "",

        created_at:
            record.created_at ||
            "",

        deleted_by_choice_id:
            record.deleted_by_choice_id ||
            record.deleted_by ||
            "",

        deleted_by_role:
            record.deleted_by_role ||
            "",

        deleted_at:
            record.deleted_at ||
            "",

        is_deleted:
            Boolean(
                record.is_deleted ||
                record.status === "deleted"
            ),

        status:
            record.status ||
            (
                record.is_deleted
                    ? "deleted"
                    : "active"
            )

    };

}


/* ==========================================================
                    RENDER RECENT RECORDS
========================================================== */

function renderRecentLeaveRecords() {

    const table =
        document.getElementById(
            "leaveRecordsTable"
        );

    const count =
        document.getElementById(
            "leaveRecordCount"
        );

    if (!table) return;


    const filteredRecords =
        getCurrentAndFutureLeaveRecords();


    currentRecentRecords =
        filteredRecords;


    if (count) {

        count.textContent =
            filteredRecords.length;

    }


    if (!filteredRecords.length) {

        table.innerHTML = `

            <tr>

                <td
                    colspan="8"
                    class="hm-leave-empty-cell"
                >

                    <div class="hm-leave-empty-state">

                        <div class="hm-leave-empty-icon">

                            <i class="fa-regular fa-calendar"></i>

                        </div>

                        <strong>
                            No leave records found
                        </strong>

                        <span>
                            No current or upcoming leave records found.
                        </span>

                    </div>

                </td>

            </tr>

        `;

        return;

    }


    table.innerHTML =
        filteredRecords
            .map(createLeaveTableRow)
            .join("");


    bindLeaveTableActions();

}


/* ==========================================================
            CURRENT + PREVIOUS MONTH FILTER
========================================================== */

function getCurrentAndFutureLeaveRecords() {

    const now = new Date();

    const currentYear = now.getFullYear();
    const currentMonth = now.getMonth();

    return leaveRecords
        .filter(function(record) {

            if (!record.date) {
                return false;
            }

            const recordDate =
                new Date(record.date + "T00:00:00");

            const recordYear = recordDate.getFullYear();
            const recordMonth = recordDate.getMonth();

            return (
                recordYear > currentYear ||
                (
                    recordYear === currentYear &&
                    recordMonth >= currentMonth
                )
            );
        })
        .sort(function(a, b) {

            return new Date(a.date + "T00:00:00") -
                   new Date(b.date + "T00:00:00");

        });
}


/* ==========================================================
                    CREATE TABLE ROW
========================================================== */

function createLeaveTableRow(record) {

    const deletedClass =
        record.is_deleted
            ? "hm-leave-row-deleted"
            : "";


    const statusClass =
        record.is_deleted
            ? "deleted"
            : "active";


    const statusText =
        record.is_deleted
            ? "Deleted"
            : "Active";


    const deletedBy =
        record.is_deleted
            ? escapeHtml(
                record.deleted_by_choice_id ||
                "-"
            )
            : `<span class="hm-leave-not-applicable">—</span>`;


    return `

        <tr
            class="${deletedClass}"
            data-leave-id="${escapeHtml(record.id)}"
        >

            <td>

                <div class="hm-leave-date-cell">

                    <strong>
                        ${formatLeaveDate(record.date)}
                    </strong>

                    <small>
                        ${formatDayName(record.date)}
                    </small>

                </div>

            </td>


            <td>

                <div class="hm-leave-hospital-cell">

                    <i class="fa-solid fa-hospital"></i>

                    <span>
                        ${escapeHtml(record.hospital_name)}
                    </span>

                </div>

            </td>


            <td>

                <div class="hm-leave-choice-cell">

                    <strong>
                        ${escapeHtml(
                            record.created_by_choice_id || "-"
                        )}
                    </strong>

                    ${
                        record.created_by_role
                            ? `
                                <small>
                                    ${escapeHtml(
                                        record.created_by_role
                                    )}
                                </small>
                              `
                            : ""
                    }

                </div>

            </td>


            <td>

                <div class="hm-leave-reason-cell">

                    ${escapeHtml(
                        record.reason || "-"
                    )}

                </div>

            </td>


            <td>

                <div class="hm-leave-type-list">

                    ${getLeaveTypeHTML(record)}

                </div>

            </td>


            <td>

                <span
                    class="hm-leave-status hm-leave-status-${statusClass}"
                >

                    <span class="hm-leave-status-dot"></span>

                    ${statusText}

                </span>

            </td>


            <td>

                <div class="hm-leave-choice-cell">

                    ${
                        record.is_deleted
                            ? `
                                <strong class="hm-leave-deleted-choice">
                                    ${deletedBy}
                                </strong>

                                ${
                                    record.deleted_at
                                        ? `
                                            <small>
                                                ${formatDateTime(
                                                    record.deleted_at
                                                )}
                                            </small>
                                          `
                                        : ""
                                }
                              `
                            : `
                                <span class="hm-leave-not-applicable">
                                    —
                                </span>
                              `
                    }

                </div>

            </td>


            <td>

                <div class="hm-leave-row-actions">

                    <button
                        type="button"
                        class="hm-leave-action hm-leave-view-btn"
                        data-action="view"
                        data-id="${escapeHtml(record.id)}"
                        data-tooltip="View"
                    >

                        <i class="fa-solid fa-eye"></i>

                    </button>


                    ${
                        !record.is_deleted
                            ? `
                                <button
                                    type="button"
                                    class="hm-leave-action hm-leave-edit-btn"
                                    data-action="edit"
                                    data-id="${escapeHtml(record.id)}"
                                    data-tooltip="Edit"
                                >

                                    <i class="fa-solid fa-pen"></i>

                                </button>


                                <button
                                    type="button"
                                    class="hm-leave-action hm-leave-delete-btn"
                                    data-action="delete"
                                    data-id="${escapeHtml(record.id)}"
                                    data-tooltip="Delete"
                                >

                                    <i class="fa-solid fa-trash"></i>

                                </button>
                              `
                            : ""
                    }

                </div>

            </td>

        </tr>

    `;

}


/* ==========================================================
                    LEAVE TYPE HTML
========================================================== */

function getLeaveTypeHTML(record) {

    if (record.whole_day_off) {

        return `
            <span class="hm-leave-type-badge whole-day">
                Whole Day
            </span>
        `;

    }


    const shifts = [];


    if (record.slot1_off)
        shifts.push("Shift 1");

    if (record.slot2_off)
        shifts.push("Shift 2");

    if (record.slot3_off)
        shifts.push("Shift 3");

    if (record.slot4_off)
        shifts.push("Shift 4");


    if (!shifts.length) {

        return `
            <span class="hm-leave-type-badge">
                Not Specified
            </span>
        `;

    }


    return shifts
        .map(
            shift => `
                <span class="hm-leave-type-badge">
                    ${shift}
                </span>
            `
        )
        .join("");

}


/* ==========================================================
                    BIND TABLE ACTIONS
========================================================== */

function bindLeaveTableActions() {

    document
        .querySelectorAll(
            ".hm-leave-action"
        )
        .forEach(button => {

            button.addEventListener(
                "click",
                function() {

                    const action =
                        this.dataset.action;

                    const id =
                        this.dataset.id;


                    if (action === "view") {

                        viewLeaveRecord(id);

                    }


                    if (action === "edit") {

                        editLeaveRecord(id);

                    }


                    if (action === "delete") {

                        deleteLeaveRecord(id);

                    }

                }
            );

        });

}


/* ==========================================================
                    EVENTS
========================================================== */

/* ==========================================================
                    EVENTS
========================================================== */

function setupLeaveEvents() {

    console.log("Setting up Leave Records events...");


    /* ======================================================
                        WHOLE DAY
    ====================================================== */

    const wholeDay =
        document.getElementById("leaveWholeDay");

    if (wholeDay) {

        wholeDay.addEventListener(
            "change",
            handleWholeDayChange
        );

    }


    /* ======================================================
                        SHIFTS
    ====================================================== */

    document
        .querySelectorAll(
            "#leaveSlot1, #leaveSlot2, #leaveSlot3, #leaveSlot4"
        )
        .forEach(function(checkbox) {

            checkbox.addEventListener(
                "change",
                handleShiftChange
            );

        });


    /* ======================================================
                        SAVE BUTTON
    ====================================================== */

    const saveButton =
        document.getElementById("saveLeaveButton");

    if (saveButton) {

        console.log("Save Leave button found.");

        saveButton.addEventListener(
            "click",
            function(event) {

                event.preventDefault();

                console.log("SAVE LEAVE BUTTON CLICKED");

                saveLeaveRecord();

            }
        );

    } else {

        console.error(
            "ERROR: saveLeaveButton was not found."
        );

    }


    /* ======================================================
                        CLEAR BUTTON
    ====================================================== */

    const clearButton =
        document.getElementById("clearLeaveButton");

    if (clearButton) {

        clearButton.addEventListener(
            "click",
            function(event) {

                event.preventDefault();

                clearLeaveForm();

            }
        );

    }


    /* ======================================================
                    SIX MONTH BUTTON
    ====================================================== */

    const sixMonthButton =
        document.getElementById("viewSixMonthsButton");

    if (sixMonthButton) {

        sixMonthButton.addEventListener(
            "click",
            showSixMonthHistory
        );

    }


    /* ======================================================
                HIDE SIX MONTH BUTTON
    ====================================================== */

    const hideSixMonthButton =
        document.getElementById("hideSixMonthsButton");

    if (hideSixMonthButton) {

        hideSixMonthButton.addEventListener(
            "click",
            hideSixMonthHistory
        );

    }


    /* ======================================================
                    MONTH FILTER
    ====================================================== */

    const monthFilter =
        document.getElementById("leaveMonthFilter");

    if (monthFilter) {

        monthFilter.addEventListener(
            "change",
            renderSixMonthRecords
        );

    }


    /* ======================================================
                        MODAL CLOSE
    ====================================================== */

    const modalClose =
        document.getElementById("leaveModalClose");

    if (modalClose) {

        modalClose.addEventListener(
            "click",
            closeLeaveModal
        );

    }


    const modalOverlay =
        document.getElementById("leaveModalOverlay");

    if (modalOverlay) {

        modalOverlay.addEventListener(
            "click",
            closeLeaveModal
        );

    }

}


/* ==========================================================
                    WHOLE DAY
========================================================== */

function handleWholeDayChange(event) {

    const checked =
        event.target.checked;


    document
        .querySelectorAll(
            "#leaveSlot1, #leaveSlot2, #leaveSlot3, #leaveSlot4"
        )
        .forEach(checkbox => {

            checkbox.disabled =
                checked;

            if (checked) {

                checkbox.checked =
                    false;

            }

        });

}


/* ==========================================================
                    SHIFT CHANGE
========================================================== */

function handleShiftChange() {

    const wholeDay =
        document.getElementById(
            "leaveWholeDay"
        );

    if (!wholeDay) return;


    const anyShiftSelected =
        Array.from(
            document.querySelectorAll(
                "#leaveSlot1, #leaveSlot2, #leaveSlot3, #leaveSlot4"
            )
        )
        .some(
            checkbox =>
                checkbox.checked
        );


    if (anyShiftSelected) {

        wholeDay.checked = false;

    }

}


/* ==========================================================
                    SAVE LEAVE
========================================================== */

async function saveLeaveRecord() {

    clearLeaveMessage();


    const hospital =
        document.getElementById(
            "leaveHospital"
        );


    const fromDate =
        document.getElementById(
            "leaveFromDate"
        );


    const toDate =
        document.getElementById(
            "leaveToDate"
        );

        


    const reason =
        document.getElementById(
            "leaveReason"
        );


    const wholeDay =
        document.getElementById(
            "leaveWholeDay"
        );


    if (!hospital || !fromDate || !toDate || !reason) {

        return;

    }


    const hospitalId =
        hospital.value.trim();

    const from =
        fromDate.value;

    const to =
        toDate.value;

    const reasonValue =
        reason.value.trim();


    if (!hospitalId) {

        showLeaveMessage(
            "Please select a hospital.",
            "error"
        );

        hospital.focus();

        return;

    }


    if (!from) {

        showLeaveMessage(
            "Please select the From Date.",
            "error"
        );

        fromDate.focus();

        return;

    }


    if (!to) {

        showLeaveMessage(
            "Please select the To Date.",
            "error"
        );

        toDate.focus();

        return;

    }

/* ==========================================================
        PREVENT PAST LEAVE DATES
========================================================== */

const today = new Date();

today.setHours(0, 0, 0, 0);


/* Convert selected values into Date objects */

const selectedFromDate =
    parseDate(from);

const selectedToDate =
    parseDate(to);


/* Validate dates */

if (!selectedFromDate || !selectedToDate) {

    showLeaveMessage(
        "Please select valid leave dates.",
        "error"
    );

    return;

}


/* From Date cannot be before today */

if (selectedFromDate < today) {

    showLeaveMessage(
        "Leave cannot be added for a previous date. Please select today or a future date.",
        "error"
    );

    fromDate.focus();

    return;

}


/* To Date cannot be before today */

if (selectedToDate < today) {

    showLeaveMessage(
        "Leave cannot be added for a previous date. Please select today or a future date.",
        "error"
    );

    toDate.focus();

    return;

}


/* To Date cannot be before From Date */

if (selectedToDate < selectedFromDate) {

    showLeaveMessage(
        "To Date cannot be earlier than From Date.",
        "error"
    );

    toDate.focus();

    return;

}


    if (to < from) {

        showLeaveMessage(
            "To Date cannot be earlier than From Date.",
            "error"
        );

        toDate.focus();

        return;

    }


    if (!reasonValue) {

        showLeaveMessage(
            "Please enter the reason for leave.",
            "error"
        );

        reason.focus();

        return;

    }


    const shifts = {

        slot1_off:
            document.getElementById(
                "leaveSlot1"
            )?.checked || false,

        slot2_off:
            document.getElementById(
                "leaveSlot2"
            )?.checked || false,

        slot3_off:
            document.getElementById(
                "leaveSlot3"
            )?.checked || false,

        slot4_off:
            document.getElementById(
                "leaveSlot4"
            )?.checked || false,

        whole_day_off:
            wholeDay?.checked || false

    };


    if (
        !shifts.whole_day_off &&
        !shifts.slot1_off &&
        !shifts.slot2_off &&
        !shifts.slot3_off &&
        !shifts.slot4_off
    ) {

        showLeaveMessage(
            "Please select Whole Day or at least one shift.",
            "error"
        );

        return;

    }


    const dates =
        getDateRange(
            from,
            to
        );


    if (!dates.length) {

        showLeaveMessage(
            "Unable to create the selected date range.",
            "error"
        );

        return;

    }


    /* ======================================================
       EDIT MODE
    ======================================================= */

    if (editingLeaveId) {

        await updateExistingLeave(
            editingLeaveId,
            hospitalId,
            from,
            reasonValue,
            shifts
        );

        return;

    }


    /* ======================================================
       BULK ADD
    ======================================================= */

    const duplicateDates = [];

    const datesToCreate = [];


    dates.forEach(date => {

        const duplicate =
            findDuplicateLeave(
                hospitalId,
                date
            );

        if (duplicate) {

            duplicateDates.push(date);

        } else {

            datesToCreate.push(date);

        }

    });


    if (!datesToCreate.length) {

        showLeaveMessage(
            "Leave already exists for all selected dates.",
            "error"
        );

        return;

    }


    const saveButton =
        document.getElementById(
            "saveLeaveButton"
        );


    setLeaveButtonLoading(
        saveButton,
        true
    );


    try {

        let createdCount = 0;


        for (
            const date of datesToCreate
        ) {

            const payload = {

    hospital_id:
        hospitalId,

    leave_date:
        date,
        start_date: from,
end_date: to,

    reason:
        reasonValue,

    slot1_off:
        shifts.slot1_off ? 1 : 0,

    slot2_off:
        shifts.slot2_off ? 1 : 0,

    slot3_off:
        shifts.slot3_off ? 1 : 0,

    slot4_off:
        shifts.slot4_off ? 1 : 0,

    whole_day_off:
        shifts.whole_day_off ? 1 : 0

};


if (USE_LEAVE_DEMO_DATA) {

    console.log(
        "Adding demo leave record for:",
        date
    );


    const newRecord = {

        id:
            generateLeaveId(),

        hospital_id:
            hospitalId,

        hospital_name:
            getHospitalName(hospitalId),

        date:
            date,

        reason:
            reasonValue,

        slot1_off:
            shifts.slot1_off,

        slot2_off:
            shifts.slot2_off,

        slot3_off:
            shifts.slot3_off,

        slot4_off:
            shifts.slot4_off,

        whole_day_off:
            shifts.whole_day_off,

        created_by_choice_id:
            "CURRENT-CHOICE-ID",

        created_by_role:
            "Doctor",

        created_at:
            getCurrentDateTime(),

        deleted_by_choice_id:
            "",

        deleted_by_role:
            "",

        deleted_at:
            "",

        is_deleted:
            false,

        status:
            "active"

    };


    const normalizedRecord =
        normalizeLeaveRecord(newRecord);


    leaveRecords.push(
        normalizedRecord
    );


    console.log(
        "New leave added:",
        normalizedRecord
    );


    console.log(
        "Total leave records:",
        leaveRecords.length
    );


    createdCount++;

    continue;

}


            /*
                BACKEND:

                POST /api/hospital-management/leave-records

                One request is sent per date so that every
                date remains an individual leave record.
            */

            
                const response = await fetch(LEAVE_API.save, {

    method: "POST",

    credentials: "include",

    headers: {
        "Content-Type": "application/json"
    },

    body: JSON.stringify(payload)

});

const result = await response.json();

console.log("Leave Save HTTP Status:", response.status);
console.log("Leave Save API Response:", result);

if (!response.ok || result.success !== true) {

    throw new Error(
        result.message || "Unable to save leave for " + date
    );

}

createdCount++;
        }


       await loadLeaveRecords();

console.log(
    "Leave records reloaded from database:",
    leaveRecords
);

        const skipped =
            duplicateDates.length;


        let message =
            `${createdCount} leave record`;

        if (createdCount !== 1) {

            message += "s";

        }

        message +=
            " added successfully.";


        if (skipped > 0) {

            message +=
                ` ${skipped} date`;

            if (skipped !== 1) {

                message += "s";

            }

            message +=
                " skipped because leave already exists.";

        }


        showLeaveMessage(
            message,
            "success"
        );


        clearLeaveFormFieldsOnly();


    } catch (error) {

        console.error(
            "Save leave error:",
            error
        );


        showLeaveMessage(
            "Unable to save the leave record. Please try again.",
            "error"
        );

    } finally {

        setLeaveButtonLoading(
            saveButton,
            false
        );

    }

}


/* ==========================================================
                    UPDATE EXISTING LEAVE
========================================================== */

async function updateExistingLeave(
    id,
    hospitalId,
    date,
    reason,
    shifts
) {

    const record =
        leaveRecords.find(
            item =>
                String(item.id) ===
                String(id)
        );


    if (!record) {

        showLeaveMessage(
            "Leave record not found.",
            "error"
        );

        return;

    }


    const payload = {

        hospital_id:
            hospitalId,

        date:
            date,

        reason:
            reason,

        slot1_off:
            shifts.slot1_off,

        slot2_off:
            shifts.slot2_off,

        slot3_off:
            shifts.slot3_off,

        slot4_off:
            shifts.slot4_off,

        whole_day_off:
            shifts.whole_day_off

    };

    try {

        if (USE_LEAVE_DEMO_DATA) {

            Object.assign(record, payload);

            record.hospital_name =
                getHospitalName(hospitalId);

        } else {

            showLeaveMessage(
                "Update API is not configured yet. No changes were saved.",
                "error"
            );

            return;

        }


        editingLeaveId = null;

        renderRecentLeaveRecords();

        showLeaveMessage(
            "Leave record updated successfully.",
            "success"
        );

        clearLeaveFormFieldsOnly();


    } catch (error) {

        console.error(
            "Update leave error:",
            error
        );

        showLeaveMessage(
            "Unable to update the leave record.",
            "error"
        );

    }

}


/* ==========================================================
                    DUPLICATE CHECK
========================================================== */

function findDuplicateLeave(
    hospitalId,
    date,
    ignoreId = null
) {

    return leaveRecords.find(record => {

        if (record.is_deleted) {

            return false;

        }


        if (
            ignoreId &&
            String(record.id) ===
            String(ignoreId)
        ) {

            return false;

        }


        return (

            String(record.hospital_id) ===
            String(hospitalId)

            &&

            record.date ===
            date

        );

    });

}


/* ==========================================================
                    EDIT LEAVE
========================================================== */

function editLeaveRecord(id) {

    const record =
        leaveRecords.find(
            item =>
                String(item.id) ===
                String(id)
        );


    if (!record || record.is_deleted) {

        return;

    }


    editingLeaveId =
        record.id;


    const hospital =
        document.getElementById(
            "leaveHospital"
        );


    const from =
        document.getElementById(
            "leaveFromDate"
        );


    const to =
        document.getElementById(
            "leaveToDate"
        );


    const reason =
        document.getElementById(
            "leaveReason"
        );


    if (hospital) {

        hospital.value =
            record.hospital_id;

    }


    if (from) {

        from.value =
            record.date;

    }


    if (to) {

        to.value =
            record.date;

    }


    if (reason) {

        reason.value =
            record.reason;

    }


    const wholeDay =
        document.getElementById(
            "leaveWholeDay"
        );


    if (wholeDay) {

        wholeDay.checked =
            record.whole_day_off;

    }


    const slot1 =
        document.getElementById(
            "leaveSlot1"
        );

    const slot2 =
        document.getElementById(
            "leaveSlot2"
        );

    const slot3 =
        document.getElementById(
            "leaveSlot3"
        );

    const slot4 =
        document.getElementById(
            "leaveSlot4"
        );


    if (slot1)
        slot1.checked =
            record.slot1_off;

    if (slot2)
        slot2.checked =
            record.slot2_off;

    if (slot3)
        slot3.checked =
            record.slot3_off;

    if (slot4)
        slot4.checked =
            record.slot4_off;


    handleWholeDayChange({
        target: wholeDay
    });


    const saveButton =
        document.getElementById(
            "saveLeaveButton"
        );


    if (saveButton) {

        saveButton.innerHTML = `
            <i class="fa-solid fa-floppy-disk"></i>
            Update Leave
        `;

    }


    showLeaveMessage(
        "You are editing this leave record.",
        "success"
    );


    document
        .getElementById(
            "leaveRecordsPage"
        )
        ?.scrollIntoView({
            behavior: "smooth",
            block: "start"
        });

}


/* ==========================================================
                    DELETE LEAVE
========================================================== */

async function deleteLeaveRecord(id) {

    const record =
        leaveRecords.find(
            item =>
                String(item.id) ===
                String(id)
        );


    if (!record || record.is_deleted) {

        return;

    }


    const confirmed =
        confirm(
            "Are you sure you want to delete this leave record?\n\n" +
            "The record will remain in history as a deleted record."
        );


    if (!confirmed) {

        return;

    }


    try {

        if (USE_LEAVE_DEMO_DATA) {

            record.is_deleted =
                true;

            record.status =
                "deleted";

            record.deleted_by_choice_id =
                "CURRENT-CHOICE-ID";

            record.deleted_by_role =
                "Doctor";

            record.deleted_at =
                getCurrentDateTime();

        } else {

            /*
                IMPORTANT:

                Backend DELETE must perform SOFT DELETE.

                Do NOT physically delete the database row.

                Backend should save:

                    is_deleted = 1
                    deleted_by_choice_id
                    deleted_at
            */

            const response = await fetch(LEAVE_API.delete, {
                method: "POST",
                credentials: "include",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ id: id })
            });

            console.log("Deleting Leave Record ID:", id);

            const result = await response.json();

            console.log("Delete HTTP Status:", response.status);
            console.log("Delete API Response:", result);

            if (!response.ok || result.success !== true) {
                throw new Error(
                    result.message || "Unable to delete leave."
                );
            }

            
await loadLeaveRecords();


        }


        renderRecentLeaveRecords();


               const historySection = document.getElementById(
            "sixMonthHistorySection"
        );

        if (historySection && !historySection.hidden) {
            renderSixMonthRecords();
        }

        showLeaveMessage(
            "Leave record deleted successfully. The record remains available in history.",
            "success"
        );


    } catch (error) {

        console.error(
            "Delete leave error:",
            error
        );

        showLeaveMessage(
            "Unable to delete the leave record.",
            "error"
        );

    }

}


/* ==========================================================
                    VIEW LEAVE
========================================================== */

function viewLeaveRecord(id) {

    const record =
        leaveRecords.find(
            item =>
                String(item.id) ===
                String(id)
        );


    if (!record) return;


    const modal =
        document.getElementById(
            "leaveDetailsModal"
        );


    const title =
        document.getElementById(
            "leaveModalTitle"
        );


    const content =
        document.getElementById(
            "leaveModalContent"
        );


    if (!modal || !content) return;


    if (title) {

        title.textContent =
            record.is_deleted
                ? "Deleted Leave Record"
                : "Leave Record";

    }


    content.innerHTML = `

        <div class="hm-leave-detail-grid">

            <div class="hm-leave-detail-item">

                <span>
                    Hospital
                </span>

                <strong>
                    ${escapeHtml(
                        record.hospital_name
                    )}
                </strong>

            </div>


            <div class="hm-leave-detail-item">

                <span>
                    Date
                </span>

                <strong>
                    ${formatLeaveDate(
                        record.date
                    )}
                </strong>

            </div>


            <div class="hm-leave-detail-item">

                <span>
                    Reason
                </span>

                <strong>
                    ${escapeHtml(
                        record.reason || "-"
                    )}
                </strong>

            </div>


            <div class="hm-leave-detail-item">

                <span>
                    Leave Type
                </span>

                <strong>
                    ${getLeaveTypeLabel(
                        record
                    )}
                </strong>

            </div>


            <div class="hm-leave-detail-item">

                <span>
                    Added By Choice ID
                </span>

                <strong>
                    ${escapeHtml(
                        record.created_by_choice_id || "-"
                    )}
                </strong>

            </div>


            <div class="hm-leave-detail-item">

                <span>
                    Added By Role
                </span>

                <strong>
                    ${escapeHtml(
                        record.created_by_role || "-"
                    )}
                </strong>

            </div>


            ${
                record.is_deleted
                    ? `

                        <div class="hm-leave-detail-item hm-leave-detail-deleted">

                            <span>
                                Deleted By Choice ID
                            </span>

                            <strong>
                                ${escapeHtml(
                                    record.deleted_by_choice_id || "-"
                                )}
                            </strong>

                        </div>


                        <div class="hm-leave-detail-item hm-leave-detail-deleted">

                            <span>
                                Deleted On
                            </span>

                            <strong>
                                ${formatDateTime(
                                    record.deleted_at
                                )}
                            </strong>

                        </div>

                      `
                    : ""
            }

        </div>

    `;


    modal.classList.add("show");

    modal.setAttribute(
        "aria-hidden",
        "false"
    );

}


/* ==========================================================
                    CLOSE MODAL
========================================================== */

function closeLeaveModal() {

    const modal =
        document.getElementById(
            "leaveDetailsModal"
        );


    if (!modal) return;


    modal.classList.remove("show");

    modal.setAttribute(
        "aria-hidden",
        "true"
    );

}


/* ==========================================================
                    SIX MONTH HISTORY
========================================================== */

async function showSixMonthHistory() {

    const section =
        document.getElementById(
            "sixMonthHistorySection"
        );


    if (!section) return;


    section.hidden = false;


    if (!USE_LEAVE_DEMO_DATA) {

        try {

            const response =
                await fetch(
                    LEAVE_API.records +
                    "?range=last_6_months"
                );


            if (!response.ok) {

                throw new Error(
                    "Unable to load six month history."
                );

            }


            const result =
                await response.json();


            const records =
                Array.isArray(result)
                    ? result
                    : (
                        result.data ||
                        result.records ||
                        []
                    );


            currentSixMonthRecords =
                records.map(
                    normalizeLeaveRecord
                );


        } catch (error) {

            console.error(
                "Six month history error:",
                error
            );

            currentSixMonthRecords = [];

        }

    } else {

        currentSixMonthRecords =
            getLastSixMonthsRecords();

    }


    populateSixMonthFilter();

    renderSixMonthRecords();


    section.scrollIntoView({
        behavior: "smooth",
        block: "start"
    });

}


/* ==========================================================
                    HIDE SIX MONTH HISTORY
========================================================== */

function hideSixMonthHistory() {

    const section =
        document.getElementById(
            "sixMonthHistorySection"
        );


    if (!section) return;


    section.hidden = true;

}


/* ==========================================================
                    LAST 6 MONTH FILTER
========================================================== */

function getLastSixMonthsRecords() {

    const now =
        new Date();


    const start =
        new Date(
            now.getFullYear(),
            now.getMonth() - 5,
            1
        );


    return leaveRecords
        .filter(record => {

            const date =
                parseDate(record.date);

            if (!date) return false;

            return date >= start &&
                date <= endOfMonth(
                    now.getFullYear(),
                    now.getMonth()
                );

        })
        .sort(
            (a, b) =>
                parseDate(b.date) -
                parseDate(a.date)
        );

}


/* ==========================================================
                    POPULATE MONTH FILTER
========================================================== */

function populateSixMonthFilter() {

    const select =
        document.getElementById(
            "leaveMonthFilter"
        );


    if (!select) return;


    const existingValue =
        select.value || "all";


    const months =
        new Map();


    currentSixMonthRecords.forEach(
        record => {

            const date =
                parseDate(record.date);

            if (!date) return;


            const key =
                `${date.getFullYear()}-${String(
                    date.getMonth() + 1
                ).padStart(2, "0")}`;


            const label =
                date.toLocaleDateString(
                    "en-IN",
                    {
                        month: "long",
                        year: "numeric"
                    }
                );


            months.set(
                key,
                label
            );

        }
    );


    select.innerHTML = `

        <option value="all">
            All Months
        </option>

    `;


    Array.from(months.entries())
        .sort()
        .reverse()
        .forEach(
            ([value, label]) => {

                select.innerHTML += `

                    <option value="${value}">
                        ${escapeHtml(label)}
                    </option>

                `;

            }
        );


    if (
        Array.from(
            select.options
        )
        .some(
            option =>
                option.value ===
                existingValue
        )
    ) {

        select.value =
            existingValue;

    }

}


/* ==========================================================
                    RENDER SIX MONTH
========================================================== */

function renderSixMonthRecords() {

    const table =
        document.getElementById(
            "sixMonthLeaveRecordsTable"
        );


    const filter =
        document.getElementById(
            "leaveMonthFilter"
        );


    if (!table) return;


    const selectedMonth =
        filter
            ? filter.value
            : "all";


    let records =
        [...currentSixMonthRecords];


    if (
        selectedMonth &&
        selectedMonth !== "all"
    ) {

        records =
            records.filter(record => {

                const date =
                    parseDate(record.date);

                if (!date) return false;


                const key =
                    `${date.getFullYear()}-${String(
                        date.getMonth() + 1
                    ).padStart(2, "0")}`;


                return key ===
                    selectedMonth;

            });

    }


    /*
        Main table already contains current
        and previous month.

        Therefore the extended history
        displays records older than previous month.
    */

    const recentKeys =
        new Set(
            getCurrentAndFutureLeaveRecords()
                .map(
                    record =>
                        record.id
                )
        );


    records =
        records.filter(
            record =>
                !recentKeys.has(
                    record.id
                )
        );


    if (!records.length) {

        table.innerHTML = `

            <tr>

                <td
                    colspan="8"
                    class="hm-leave-empty-cell"
                >

                    <div class="hm-leave-empty-state">

                        <div class="hm-leave-empty-icon">

                            <i class="fa-regular fa-folder-open"></i>

                        </div>

                        <strong>
                            No older records found
                        </strong>

                        <span>
                            There are no records for the selected month.
                        </span>

                    </div>

                </td>

            </tr>

        `;

        return;

    }


    table.innerHTML =
        records
            .map(createLeaveTableRow)
            .join("");


    bindLeaveTableActions();

}


/* ==========================================================
                    CLEAR FORM
========================================================== */

function clearLeaveForm() {

    editingLeaveId =
        null;


    clearLeaveFormFieldsOnly();

    clearLeaveMessage();

}


/* ==========================================================
                    CLEAR FIELDS
========================================================== */

function clearLeaveFormFieldsOnly() {

    const hospital =
        document.getElementById(
            "leaveHospital"
        );


    const from =
        document.getElementById(
            "leaveFromDate"
        );


    const to =
        document.getElementById(
            "leaveToDate"
        );


    const reason =
        document.getElementById(
            "leaveReason"
        );


    if (hospital)
        hospital.value = "";


    if (from)
        from.value = "";


    if (to)
        to.value = "";


    if (reason)
        reason.value = "";


    document
        .querySelectorAll(
            "#leaveSlot1, #leaveSlot2, #leaveSlot3, #leaveSlot4"
        )
        .forEach(
            checkbox => {

                checkbox.checked =
                    false;

                checkbox.disabled =
                    false;

            }
        );


    const wholeDay =
        document.getElementById(
            "leaveWholeDay"
        );


    if (wholeDay) {

        wholeDay.checked =
            false;

    }


    const saveButton =
        document.getElementById(
            "saveLeaveButton"
        );


    if (saveButton) {

        saveButton.innerHTML = `
            <i class="fa-solid fa-calendar-plus"></i>
            Save Leave
        `;

    }


    editingLeaveId =
        null;

}


/* ==========================================================
                    MINIMUM DATE
========================================================== */

function setMinimumLeaveDate() {

    const today = new Date();

    const year = today.getFullYear();
    const month = String(today.getMonth() + 1).padStart(2, "0");
    const day = String(today.getDate()).padStart(2, "0");

    const todayString = `${year}-${month}-${day}`;

    const fromDate = document.getElementById("leaveFromDate");
    const toDate = document.getElementById("leaveToDate");

    if (fromDate) {
        fromDate.min = todayString;
    }

    if (toDate) {
        toDate.min = todayString;
    }
}

/* ==========================================================
                    MESSAGE
========================================================== */

function showLeaveMessage(
    message,
    type = "success"
) {

    const element =
        document.getElementById(
            "leaveFormMessage"
        );


    if (!element) return;


    element.textContent =
        message;


    element.className =
        "hm-leave-form-message";


    if (type === "success") {

        element.classList.add(
            "success"
        );

    } else {

        element.classList.add(
            "error"
        );

    }


    element.style.display =
        "flex";


    element.scrollIntoView({
        behavior: "smooth",
        block: "nearest"
    });

}


function clearLeaveMessage() {

    const element =
        document.getElementById(
            "leaveFormMessage"
        );


    if (!element) return;


    element.textContent =
        "";

    element.className =
        "hm-leave-form-message";

    element.style.display =
        "none";

}


/* ==========================================================
                    BUTTON LOADING
========================================================== */

function setLeaveButtonLoading(
    button,
    loading
) {

    if (!button) return;


    button.disabled =
        loading;


    if (loading) {

        button.innerHTML = `
            <i class="fa-solid fa-spinner fa-spin"></i>
            Saving...
        `;

    } else {

        button.innerHTML = `
            <i class="fa-solid fa-calendar-plus"></i>
            Save Leave
        `;

    }

}


/* ==========================================================
                    HELPERS
========================================================== */

function getDateRange(
    from,
    to
) {

    const dates = [];

    const start =
        parseDate(from);

    const end =
        parseDate(to);


    if (!start || !end) {

        return dates;

    }


    let current =
        new Date(start);


    while (
        current <= end
    ) {

        dates.push(
            formatDateForInput(
                current
            )
        );


        current.setDate(
            current.getDate() + 1
        );

    }


    return dates;

}


function parseDate(value) {

    if (!value) return null;


    const parts =
        String(value)
            .split("-")
            .map(Number);


    if (parts.length !== 3) {

        return null;

    }


    return new Date(
        parts[0],
        parts[1] - 1,
        parts[2]
    );

}


function formatDateForInput(
    date
) {

    const year =
        date.getFullYear();


    const month =
        String(
            date.getMonth() + 1
        ).padStart(2, "0");


    const day =
        String(
            date.getDate()
        ).padStart(2, "0");


    return `${year}-${month}-${day}`;

}


function formatLeaveDate(
    value
) {

    const date =
        parseDate(value);


    if (!date) {

        return "-";

    }


    return date.toLocaleDateString(
        "en-IN",
        {
            day: "2-digit",
            month: "short",
            year: "numeric"
        }
    );

}


function formatDayName(
    value
) {

    const date =
        parseDate(value);


    if (!date) {

        return "";

    }


    return date.toLocaleDateString(
        "en-IN",
        {
            weekday: "long"
        }
    );

}


function formatDateTime(
    value
) {

    if (!value) {

        return "-";

    }


    const parts =
        String(value)
            .split(" ");


    if (parts.length < 2) {

        return formatLeaveDate(
            value
        );

    }


    return (
        formatLeaveDate(parts[0]) +
        " • " +
        parts[1]
    );

}


function getLeaveTypeLabel(
    record
) {

    if (record.whole_day_off) {

        return "Whole Day";

    }


    const shifts = [];


    if (record.slot1_off)
        shifts.push("Shift 1");

    if (record.slot2_off)
        shifts.push("Shift 2");

    if (record.slot3_off)
        shifts.push("Shift 3");

    if (record.slot4_off)
        shifts.push("Shift 4");


    return shifts.length
        ? shifts.join(", ")
        : "Not Specified";

}




function generateLeaveId() {

    return (
        "LEAVE" +
        Date.now() +
        Math.floor(
            Math.random() * 1000
        )
    );

}


function getCurrentDateTime() {

    const now =
        new Date();


    const date =
        formatDateForInput(
            now
        );


    const time =
        now.toTimeString()
            .slice(0, 8);


    return (
        date +
        " " +
        time
    );

}


function endOfMonth(
    year,
    month
) {

    return new Date(
        year,
        month + 1,
        0
    );

}


function escapeHtml(
    value
) {

    return String(
        value ?? ""
    )
    .replace(
        /&/g,
        "&amp;"
    )
    .replace(
        /</g,
        "&lt;"
    )
    .replace(
        />/g,
        "&gt;"
    )
    .replace(
        /"/g,
        "&quot;"
    )
    .replace(
        /'/g,
        "&#039;"
    );

}


/* ==========================================================
                    GLOBAL EXPORT
========================================================== */

window.initializeLeaveRecords =
    initializeLeaveRecords;
    console.log("Leave Records JS loaded successfully");