/* ==========================================================
   ALLOTTED TO
   Doctor Schedule Access Management
========================================================== */


/* ==========================================================
   API CONFIGURATIONa
========================================================== */
const ALLOTTED_TO_API = {

    hospitals:
        "/master/hospital-management/api/leave-records/get-medical-firms.php",

    schedules:
        "/master/hospital-management/api/weekly-timings/get-schedules.php",

    staff:
        "/master/hospital-management/api/weekly-timings/get-hospital-staff.php",

    allotments:
        "/master/hospital-management/api/allotted-to/get.php",

    save:
        "/master/hospital-management/api/allotted-to/save.php"

};

/* ==========================================================
   DEMO MODE
========================================================== */

const USE_ALLOTTED_DEMO_DATA =  false;
/* ==========================================================
   DEMO DATA
========================================================== */

const ALLOTTED_TO_DEMO_DATA = [

    {
        hospital_id: "HSP001",

        hospital_name: "City Care Hospital",

        hospital_code: "HSP001",

        weekly_schedule: [

            {
                day: "Monday",
                slot1: "09:00 - 12:00",
                slot2: "14:00 - 17:00",
                slot3: "",
                slot4: ""
            },

            {
                day: "Tuesday",
                slot1: "09:00 - 12:00",
                slot2: "",
                slot3: "",
                slot4: ""
            },

            {
                day: "Wednesday",
                slot1: "09:00 - 12:00",
                slot2: "14:00 - 17:00",
                slot3: "",
                slot4: ""
            },

            {
                day: "Thursday",
                slot1: "",
                slot2: "",
                slot3: "",
                slot4: ""
            },

            {
                day: "Friday",
                slot1: "09:00 - 12:00",
                slot2: "",
                slot3: "",
                slot4: ""
            },

            {
                day: "Saturday",
                slot1: "10:00 - 13:00",
                slot2: "",
                slot3: "",
                slot4: ""
            },

            {
                day: "Sunday",
                slot1: "",
                slot2: "",
                slot3: "",
                slot4: ""
            }

        ],

        staff: [

            {
                choice_id: "RCP1001",
                name: "Priya Sharma",
                role: "Receptionist",
                allotted: true
            },

            {
                choice_id: "RCP1002",
                name: "Rahul Patil",
                role: "Receptionist",
                allotted: true
            },

            {
                choice_id: "STF1008",
                name: "Amit Deshmukh",
                role: "Staff",
                allotted: false
            },

            {
                choice_id: "STF1012",
                name: "Neha Joshi",
                role: "Staff",
                allotted: false
            }

        ]

    },


    {
        hospital_id: "HSP002",

        hospital_name: "Shree Multispeciality Hospital",

        hospital_code: "HSP002",

        weekly_schedule: [

            {
                day: "Monday",
                slot1: "10:00 - 13:00",
                slot2: "",
                slot3: "",
                slot4: ""
            },

            {
                day: "Tuesday",
                slot1: "10:00 - 13:00",
                slot2: "16:00 - 18:00",
                slot3: "",
                slot4: ""
            },

            {
                day: "Wednesday",
                slot1: "",
                slot2: "",
                slot3: "",
                slot4: ""
            },

            {
                day: "Thursday",
                slot1: "10:00 - 13:00",
                slot2: "",
                slot3: "",
                slot4: ""
            },

            {
                day: "Friday",
                slot1: "10:00 - 13:00",
                slot2: "",
                slot3: "",
                slot4: ""
            },

            {
                day: "Saturday",
                slot1: "",
                slot2: "",
                slot3: "",
                slot4: ""
            },

            {
                day: "Sunday",
                slot1: "",
                slot2: "",
                slot3: "",
                slot4: ""
            }

        ],

        staff: [

            {
                choice_id: "RCP2001",
                name: "Sneha Kulkarni",
                role: "Receptionist",
                allotted: true
            },

            {
                choice_id: "RCP2002",
                name: "Vikas More",
                role: "Receptionist",
                allotted: false
            },

            {
                choice_id: "STF2010",
                name: "Pooja Wankhede",
                role: "Staff",
                allotted: false
            }

        ]

    },


    {
        hospital_id: "HSP003",

        hospital_name: "Amravati Medical Centre",

        hospital_code: "HSP003",

        weekly_schedule: [

            {
                day: "Monday",
                slot1: "08:30 - 11:30",
                slot2: "",
                slot3: "",
                slot4: ""
            },

            {
                day: "Tuesday",
                slot1: "",
                slot2: "",
                slot3: "",
                slot4: ""
            },

            {
                day: "Wednesday",
                slot1: "08:30 - 11:30",
                slot2: "",
                slot3: "",
                slot4: ""
            },

            {
                day: "Thursday",
                slot1: "15:00 - 18:00",
                slot2: "",
                slot3: "",
                slot4: ""
            },

            {
                day: "Friday",
                slot1: "",
                slot2: "",
                slot3: "",
                slot4: ""
            },

            {
                day: "Saturday",
                slot1: "09:00 - 12:00",
                slot2: "",
                slot3: "",
                slot4: ""
            },

            {
                day: "Sunday",
                slot1: "",
                slot2: "",
                slot3: "",
                slot4: ""
            }

        ],

        staff: [

            {
                choice_id: "RCP3001",
                name: "Kiran Thakare",
                role: "Receptionist",
                allotted: false
            },

            {
                choice_id: "RCP3002",
                name: "Meena Pawar",
                role: "Receptionist",
                allotted: true
            },

            {
                choice_id: "STF3007",
                name: "Sagar Shinde",
                role: "Staff",
                allotted: false
            },

            {
                choice_id: "STF3011",
                name: "Ritika Kale",
                role: "Staff",
                allotted: true
            }

        ]

    }

];


/* ==========================================================
   INITIALIZE
========================================================== */

function initializeAllottedTo(){

    console.log("Allotted To section initialized.");

    loadAllottedToData();

}


/* ==========================================================
   LOAD DATA
========================================================== */

async function loadAllottedToData(){

    const container =
        document.getElementById(
            "allottedHospitalsContainer"
        );

    const emptyState =
        document.getElementById(
            "allottedEmptyState"
        );

    const loadingState =
        document.getElementById(
            "allottedLoadingState"
        );


    if(!container){

        console.error(
            "Allotted To container not found."
        );

        return;

    }


    container.innerHTML = "";

    emptyState.style.display = "none";

    loadingState.style.display = "flex";


    try{

        let hospitals = [];


        /* ==================================================
           DEMO MODE
        ================================================== */

        if(USE_ALLOTTED_DEMO_DATA){

            hospitals =
                JSON.parse(
                    JSON.stringify(
                        ALLOTTED_TO_DEMO_DATA
                    )
                );

        }


        /* ==================================================
           BACKEND MODE
        ================================================== */
else {

    const hospitalResponse = await fetch(
        ALLOTTED_TO_API.hospitals,
        {
            method: "GET",
            credentials: "include",
            headers: {
                "Accept": "application/json"
            }
        }
    );

    if (!hospitalResponse.ok) {
        throw new Error("Failed to load hospitals.");
    }

    const hospitalResult = await hospitalResponse.json();

    if (!hospitalResult.success) {
        throw new Error(
            hospitalResult.message || "Unable to load hospitals."
        );
    }

    const scheduleResponse = await fetch(
        ALLOTTED_TO_API.schedules,
        {
            method: "GET",
            credentials: "include",
            headers: {
                "Accept": "application/json"
            }
        }
    );

    if (!scheduleResponse.ok) {
        throw new Error("Failed to load weekly schedules.");
    }

    const scheduleResult = await scheduleResponse.json();
    console.log("Full Schedule API Response:", scheduleResult);
console.log("Schedule Records:", scheduleResult.data);
console.log(
    "Expanded Schedule JSON:",
    JSON.stringify(scheduleResult.data, null, 2)
);
    if (!scheduleResult.success) {
        throw new Error(
            scheduleResult.message || "Unable to load weekly schedules."
        );
    }

    const schedules = Array.isArray(scheduleResult.data)
        ? scheduleResult.data
        : [];
        
        // LOAD STAFF FROM HEALTH HUB ADMIN

const staffResponse = await fetch(
    ALLOTTED_TO_API.staff + "?v=" + Date.now(),
    {
        method: "GET",
        credentials: "include",
        cache: "no-store",
        headers: {
            Accept: "application/json"
        }
    }
);

if (!staffResponse.ok) {
    throw new Error("Failed to load hospital staff.");
}

const staffResult = await staffResponse.json();

if (staffResult.success !== true) {
    throw new Error(
        staffResult.message || "Unable to load hospital staff."
    );
}

const allHospitalStaff = Array.isArray(staffResult.data)
    ? staffResult.data
    : [];

// LOAD PREVIOUSLY SAVED STAFF ALLOTMENTS

const allotmentResponse = await fetch(
    ALLOTTED_TO_API.allotments + "?v=" + Date.now(),
    {
        method: "GET",
        credentials: "include",
        cache: "no-store",
        headers: {
            Accept: "application/json"
        }
    }
);

if (!allotmentResponse.ok) {
    throw new Error("Failed to load saved staff allotments.");
}

const allotmentResult = await allotmentResponse.json();

if (!allotmentResult.success) {
    throw new Error(
        allotmentResult.message || "Unable to load saved allotments."
    );
}

// Store selected Choice IDs hospital-wise.

const savedAllotments = {};

(allotmentResult.data || []).forEach(function(record) {

    savedAllotments[String(record.hospital_id)] = new Set(
        (record.selected_staff || []).map(function(person) {
            return String(person.choice_id);
        })
    );

});

console.log("Previously saved allotments:", savedAllotments);    

console.log("Hospital Staff API Response:", allHospitalStaff);
        
     console.log("Hospital API Data:", JSON.stringify(hospitalResult.data, null, 2));
hospitals = (Array.isArray(hospitalResult.data)
    ? hospitalResult.data
    : []
).map(function (hospital) {

    const matchingSchedules = schedules.filter(function (schedule) {
        return String(schedule.hospital_id) === String(hospital.id);
    });

    const scheduleByDay = {};

    matchingSchedules.forEach(function (schedule) {
        const days = Array.isArray(schedule.days)
            ? schedule.days
            : [];

        days.forEach(function (dayData) {
            if (!dayData || !dayData.day) {
                return;
            }

            const slots = Array.isArray(dayData.slots)
                ? dayData.slots
                : [];
const slotValues = slots.map(function (slot) {
    if (typeof slot === "string") {
        return {
            slotNumber: 1,
            value: slot
        };
    }

    if (slot && typeof slot === "object") {
        const from = slot.start_time || slot.from || slot.start || "";
        const to = slot.end_time || slot.to || slot.end || "";

        const value = from && to
            ? from + " - " + to
            : from || to || slot.time || "";

        return {
            slotNumber: Number(slot.slot) || 1,
            value: value
        };
    }

    return null;
}).filter(function (slot) {
    return slot && slot.value;
});
            const dayKey = String(dayData.day).toLowerCase();

            if (!scheduleByDay[dayKey]) {
                scheduleByDay[dayKey] = {
                    day: dayData.day,
                    day_off: Boolean(dayData.day_off),
                    slots: []
                };
            }

            if (!dayData.day_off) {
                scheduleByDay[dayKey].day_off = false;
            }

           slotValues.forEach(function (slot) {
    scheduleByDay[dayKey].slots[slot.slotNumber - 1] = slot.value;
           });


        });
    });

    const dayNames = [
        "Monday",
        "Tuesday",
        "Wednesday",
        "Thursday",
        "Friday",
        "Saturday",
        "Sunday"
    ];

    const weeklySchedule = dayNames.map(function (day) {
        const item = scheduleByDay[day.toLowerCase()] || {};
        const slots = item.slots || [];

        return {
            day: day,
            day_off: Boolean(item.day_off),
            slot1: slots[0] || "",
            slot2: slots[1] || "",
            slot3: slots[2] || "",
            slot4: slots[3] || ""
        };
    });

    // GET STAFF BELONGING TO THIS HOSPITAL

const hospitalStaff = allHospitalStaff
    .filter(function(person) {

        return String(person.hospital_id) === String(hospital.id);

    })
    .map(function(person) {

       return {

    association_id: person.association_id,

    staff_id: person.staff_id,

    name: person.full_name,

    choice_id: person.choice_id,

    role: person.category || "Staff",

    category: person.category || "—",

    designation: person.designation || "—",

    department: person.department || "—",

    mobile: person.mobile || "—",

    allotted: (
        savedAllotments[String(hospital.id)] || new Set()
    ).has(String(person.choice_id))

};

    });

return {

    hospital_id: hospital.id,

    hospital_name: hospital.firm_name,

    hospital_code: hospital.id,

    weekly_schedule: weeklySchedule,

    staff: hospitalStaff,

    schedule_data: Object.values(scheduleByDay)

};
});
loadingState.style.display = "none";

if (!hospitals.length) {
    emptyState.style.display = "block";
    return;
}
console.log("Hospitals mapped for rendering:", hospitals);
console.table(
    hospitals.map(function (h) {
        return {
            hospital: h.hospital_name,
            mondaySlot1: h.weekly_schedule.find(d => d.day === "Monday")?.slot1,
            mondaySlot2: h.weekly_schedule.find(d => d.day === "Monday")?.slot2,
            mondaySlot3: h.weekly_schedule.find(d => d.day === "Monday")?.slot3,
            mondaySlot4: h.weekly_schedule.find(d => d.day === "Monday")?.slot4
        };
    })
);
console.log("Hospital container:", container);
renderHospitals(hospitals);
}

} catch (error) {
    console.error("Allotted To loading error:", error);
    loadingState.style.display = "none";

    container.innerHTML = `
        <div class="hm-allotted-empty">
            <h3>Unable to Load Data</h3>
            <p>${escapeAllottedHTML(
                error.message || "Something went wrong."
            )}</p>
        </div>
    `;
}
}


/* ==========================================================
   RENDER HOSPITALS
========================================================== */

function renderHospitals(hospitals){

    const container =
        document.getElementById(
            "allottedHospitalsContainer"
        );


    container.innerHTML = "";


    hospitals.forEach(
        function(hospital, index){

            const hospitalCard =
                createHospitalCard(
                    hospital,
                    index
                );

            container.appendChild(
                hospitalCard
            );

        }
    );

}


/* ==========================================================
   CREATE HOSPITAL CARD
========================================================== */

function createHospitalCard(
    hospital,
    index
){

    const card =
        document.createElement("div");

    card.className =
        "hm-allotted-hospital";


    const scheduleSummary =
        getOPDSummary(
            hospital.weekly_schedule
        );


    card.innerHTML = `

        <!-- ================================================
             HOSPITAL HEADER
        ================================================= -->

        <button
            type="button"
            class="hm-allotted-hospital-header"
            data-allotted-toggle="${index}"
        >

            <div class="hm-allotted-hospital-icon">

                <i class="bi bi-hospital"></i>

            </div>


            <div class="hm-allotted-hospital-main">

                <div class="hm-allotted-hospital-name-row">

                    <span class="hm-allotted-hospital-name">

                        ${escapeAllottedHTML(
                            hospital.hospital_name ||
                            "Hospital"
                        )}

                    </span>


                    <span class="hm-allotted-hospital-code">

                        ${escapeAllottedHTML(
                            hospital.hospital_code ||
                            hospital.hospital_id ||
                            "-"
                        )}

                    </span>

                </div>


                <div class="hm-allotted-opd-summary">

                    <strong>
                        OPD Timing:
                    </strong>

                    ${escapeAllottedHTML(
                        scheduleSummary
                    )}

                </div>

            </div>


            <div class="hm-allotted-chevron">

                <i class="bi bi-chevron-down"></i>

            </div>

        </button>


        <!-- ================================================
             EXPANDED CONTENT
        ================================================= -->

        <div class="hm-allotted-hospital-content">

            <!-- WEEKLY SCHEDULE -->

            <div class="hm-allotted-section-title">

                <i class="bi bi-calendar-week"></i>

                <span>
                    Weekly Schedule
                </span>

            </div>


            <div class="hm-allotted-schedule-wrapper">

                ${buildScheduleTable(
                    hospital.weekly_schedule
                )}

            </div>


            <!-- STAFF -->

            <div class="hm-allotted-staff-header">

                <div class="hm-allotted-section-title">

                    <i class="bi bi-people"></i>

                    <span>
                        Staff / Receptionist Access
                    </span>

                </div>


                <button
                    type="button"
                    class="hm-allotted-select-all"
                    data-select-all="${index}"
                >
                    Select All
                </button>

            </div>


            <div class="hm-allotted-staff-wrapper">

                ${buildStaffTable(
                    hospital.staff,
                    index
                )}

            </div>


            <!-- SAVE -->

            <div class="hm-allotted-save-area">

                <button
                    type="button"
                    class="hm-allotted-save-btn"
                    data-save-hospital="${index}"
                >

                    <i class="bi bi-check2-circle"></i>

                    Save Allotment

                </button>

            </div>

        </div>

    `;


    card
        .querySelector(
            "[data-allotted-toggle]"
        )
        .addEventListener(
            "click",
            function(){

                toggleHospitalCard(card);

            }
        );


    card
        .querySelector(
            "[data-select-all]"
        )
        .addEventListener(
            "click",
            function(){

                selectAllHospitalStaff(
                    card
                );

            }
        );


    card
        .querySelector(
            "[data-save-hospital]"
        )
        .addEventListener(
            "click",
            function(){

                saveHospitalAllotment(
                    hospital,
                    card
                );

            }
        );


    return card;

}


/* ==========================================================
   TOGGLE HOSPITAL
========================================================== */

function toggleHospitalCard(card){

    card.classList.toggle("open");

}


/* ==========================================================
   BUILD WEEKLY SCHEDULE TABLE
========================================================== */

function buildScheduleTable(
    schedule
){

    const days = [

        "Monday",
        "Tuesday",
        "Wednesday",
        "Thursday",
        "Friday",
        "Saturday",
        "Sunday"

    ];


    const scheduleMap = {};


    if(Array.isArray(schedule)){

        schedule.forEach(
            function(item){

                if(item && item.day){

                    scheduleMap[
                        String(item.day).toLowerCase()
                    ] = item;

                }

            }
        );

    }


    let rows = "";


    days.forEach(
        function(day){

            const item =
                scheduleMap[
                    day.toLowerCase()
                ] || {};


            rows += `

                <tr>

                    <td class="hm-allotted-day">

                        ${day}

                    </td>


                    <td class="${item.slot1 ? "hm-allotted-slot" : "hm-allotted-slot empty"}">

                        ${escapeAllottedHTML(
                            item.slot1 || "-"
                        )}

                    </td>


                    <td class="${item.slot2 ? "hm-allotted-slot" : "hm-allotted-slot empty"}">

                        ${escapeAllottedHTML(
                            item.slot2 || "-"
                        )}

                    </td>


                    <td class="${item.slot3 ? "hm-allotted-slot" : "hm-allotted-slot empty"}">

                        ${escapeAllottedHTML(
                            item.slot3 || "-"
                        )}

                    </td>


                    <td class="${item.slot4 ? "hm-allotted-slot" : "hm-allotted-slot empty"}">

                        ${escapeAllottedHTML(
                            item.slot4 || "-"
                        )}

                    </td>

                </tr>

            `;

        }
    );


    return `

        <table class="hm-allotted-schedule-table">

            <thead>

                <tr>

                    <th>
                        Day
                    </th>

                    <th>
                        Slot 1
                    </th>

                    <th>
                        Slot 2
                    </th>

                    <th>
                        Slot 3
                    </th>

                    <th>
                        Slot 4
                    </th>

                </tr>

            </thead>

            <tbody>

                ${rows}

            </tbody>

        </table>

    `;

}


/* ==========================================================
   BUILD STAFF TABLE
========================================================== */

function buildStaffTable(staff, hospitalIndex) {

    if (!Array.isArray(staff) || !staff.length) {

        return `
            <div class="hm-allotted-no-staff">
                No receptionist or staff found for this hospital.
            </div>
        `;

    }

    let rows = "";

    staff.forEach(function(person, staffIndex) {

        rows += `
            <tr>

                <td>
                    <input
                        type="checkbox"
                        class="hm-allotted-checkbox"
                        data-hospital-index="${hospitalIndex}"
                        data-staff-index="${staffIndex}"
                        ${person.allotted ? "checked" : ""}
                    >
                </td>

                <td>
                    ${escapeAllottedHTML(person.name || "—")}
                </td>

                <td>
                    ${escapeAllottedHTML(person.choice_id || "—")}
                </td>

                <td>
                    ${escapeAllottedHTML(person.category || "—")}
                </td>

                <td>
                    ${escapeAllottedHTML(person.designation || "—")}
                </td>

                <td>
                    ${escapeAllottedHTML(person.department || "—")}
                </td>

                <td>
                    ${escapeAllottedHTML(person.mobile || "—")}
                </td>

            </tr>
        `;

    });

    return `
        <table class="hm-allotted-staff-table">

            <thead>
                <tr>
                    <th>Select</th>
                    <th>Name</th>
                    <th>Choice ID</th>
                    <th>Category</th>
                    <th>Designation</th>
                    <th>Department</th>
                    <th>Mobile Number</th>
                </tr>
            </thead>

            <tbody>
                ${rows}
            </tbody>

        </table>
    `;

}
/* ==========================================================
   SELECT ALL
========================================================== */

function selectAllHospitalStaff(card){

    const checkboxes =
        card.querySelectorAll(
            ".hm-allotted-checkbox"
        );


    if(!checkboxes.length){

        return;

    }


    const allChecked =
        Array.from(
            checkboxes
        ).every(
            function(checkbox){

                return checkbox.checked;

            }
        );


    checkboxes.forEach(
        function(checkbox){

            checkbox.checked =
                !allChecked;

        }
    );

}


/* ==========================================================
   SAVE ALLOTMENT
========================================================== */


async function saveHospitalAllotment(hospital, card) {

    const checkboxes = card.querySelectorAll(
        ".hm-allotted-checkbox"
    );

    const selectedStaff = [];

    checkboxes.forEach(function(checkbox) {

        if (checkbox.checked) {

            const staffIndex = Number(
                checkbox.dataset.staffIndex
            );

            const person = hospital.staff[staffIndex];

            if (person && person.choice_id) {
                selectedStaff.push(person.choice_id);
            }

        }

    });

    const payload = {
        hospital_id: hospital.hospital_id,
        selected_staff: selectedStaff
    };

    console.log("Allotment Save Payload:", payload);

    const saveButton = card.querySelector(
        ".hm-allotted-save-btn"
    );

    if (!saveButton) return;

    const originalHTML = saveButton.innerHTML;

    saveButton.disabled = true;
    saveButton.innerHTML = `
        <i class="bi bi-arrow-repeat"></i>
        Saving...
    `;

    try {

        const response = await fetch(
            ALLOTTED_TO_API.save,
            {
                method: "POST",
                credentials: "include",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify(payload)
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Unable to save staff allotment."
            );
        }

        // Update current frontend state.
        const selectedSet = new Set(selectedStaff.map(String));

        hospital.staff.forEach(function(person) {
            person.allotted = selectedSet.has(
                String(person.choice_id)
            );
        });

        showAllottedMessage(
            result.message || "Staff allotment saved successfully.",
            "success"
        );

        console.log("Allotment saved successfully:", result);

    } catch (error) {

        console.error("Allotment save error:", error);

        showAllottedMessage(
            error.message || "Unable to save allotment.",
            "error"
        );

    } finally {

        saveButton.disabled = false;
        saveButton.innerHTML = originalHTML;

    }

}


/* ==========================================================
   OPD SUMMARY
========================================================== */

function getOPDSummary(schedule){

    if(
        !Array.isArray(schedule) ||
        !schedule.length
    ){

        return "No OPD timing available";

    }


    const timings = [];


    schedule.forEach(
        function(day){

            [
                day.slot1,
                day.slot2,
                day.slot3,
                day.slot4
            ].forEach(
                function(slot){

                    if(
                        slot &&
                        String(slot).trim()
                    ){

                        timings.push(
                            String(slot).trim()
                        );

                    }

                }
            );

        }
    );


    if(!timings.length){

        return "No OPD timing available";

    }


    /*
     * Remove duplicates from summary.
     */

    const uniqueTimings =
        [
            ...new Set(timings)
        ];


    /*
     * Keep the collapsed header compact.
     */

    if(uniqueTimings.length <= 3){

        return uniqueTimings.join(" | ");

    }


    return (

        uniqueTimings
            .slice(0, 3)
            .join(" | ") +
        " + more"

    );

}


/* ==========================================================
   PAGE MESSAGE
========================================================== */

function showAllottedMessage(
    message,
    type
){

    const messageBox =
        document.getElementById(
            "allottedPageMessage"
        );


    if(!messageBox){

        return;

    }


    messageBox.textContent =
        message;


    messageBox.className =
        "hm-allotted-message " +
        (
            type === "success"
                ? "success"
                : "error"
        );


    messageBox.style.display =
        "block";


    clearTimeout(
        window.allottedMessageTimer
    );


    window.allottedMessageTimer =
        setTimeout(
            function(){

                messageBox.style.display =
                    "none";

            },
            3500
        );

}


/* ==========================================================
   HTML ESCAPE
========================================================== */

function escapeAllottedHTML(value){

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



// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

// /* ==========================================================
//    ALLOTTED TO
//    Backend Ready
// ========================================================== */


// /* ==========================================================
//    API
// ========================================================== */

// const ALLOTTED_TO_API = {

//     /*
//      * Backend GET
//      *
//      * Returns:
//      * - hospitals
//      * - hospital code
//      * - existing weekly schedule
//      * - receptionist/staff
//      * - current allotment status
//      */

//     data: "/api/hospital-management/allotted-to",


//     /*
//      * Backend POST
//      *
//      * Saves selected staff/receptionist access.
//      */

//     save: "/api/hospital-management/allotted-to"

// };


// /* ==========================================================
//    INITIALIZE
// ========================================================== */

// function initializeAllottedTo(){

//     console.log(
//         "Allotted To section initialized."
//     );

//     loadAllottedToData();

// }


// /* ==========================================================
//    LOAD DATA
// ========================================================== */

// async function loadAllottedToData(){

//     const container =
//         document.getElementById(
//             "allottedHospitalsContainer"
//         );

//     const loadingState =
//         document.getElementById(
//             "allottedLoadingState"
//         );

//     const emptyState =
//         document.getElementById(
//             "allottedEmptyState"
//         );


//     if(!container){

//         console.error(
//             "Allotted To container not found."
//         );

//         return;

//     }


//     container.innerHTML = "";

//     loadingState.style.display = "flex";

//     emptyState.style.display = "none";


//     try{

//         /*
//          * =====================================================
//          * BACKEND GET REQUEST
//          * =====================================================
//          *
//          * Expected response:
//          *
//          * {
//          *     success: true,
//          *
//          *     data: [
//          *
//          *         {
//          *
//          *             hospital_id: "HSP001",
//          *
//          *             hospital_name:
//          *                 "City Care Hospital",
//          *
//          *             hospital_code:
//          *                 "HSP001",
//          *
//          *             weekly_schedule: [
//          *
//          *                 {
//          *                     day: "Monday",
//          *                     slot1: "09:00 - 12:00",
//          *                     slot2: "14:00 - 17:00",
//          *                     slot3: "",
//          *                     slot4: ""
//          *                 }
//          *
//          *             ],
//          *
//          *             staff: [
//          *
//          *                 {
//          *                     choice_id: "RCP1001",
//          *                     name: "Priya Sharma",
//          *                     role: "Receptionist",
//          *                     allotted: true
//          *                 }
//          *
//          *             ]
//          *
//          *         }
//          *
//          *     ]
//          * }
//          *
//          * =====================================================
//          */

//         const response =
//             await fetch(
//                 ALLOTTED_TO_API.data,
//                 {
//                     method:"GET",

//                     credentials:"include",

//                     headers:{
//                         "Accept":
//                             "application/json"
//                     }
//                 }
//             );


//         if(!response.ok){

//             throw new Error(
//                 "Unable to load hospital schedule data."
//             );

//         }


//         const result =
//             await response.json();


//         if(!result.success){

//             throw new Error(
//                 result.message ||
//                 "Unable to load hospital schedule data."
//             );

//         }


//         const hospitals =
//             Array.isArray(result.data)
//                 ? result.data
//                 : [];


//         loadingState.style.display = "none";


//         if(!hospitals.length){

//             emptyState.style.display = "block";

//             return;

//         }


//         renderHospitals(
//             hospitals
//         );

//     }


//     catch(error){

//         console.error(
//             "Allotted To loading error:",
//             error
//         );


//         loadingState.style.display = "none";


//         container.innerHTML = `

//             <div class="hm-allotted-empty">

//                 <div class="hm-allotted-empty-icon">

//                     <i class="bi bi-exclamation-circle"></i>

//                 </div>

//                 <h3>
//                     Unable to Load Data
//                 </h3>

//                 <p>
//                     ${escapeAllottedHTML(
//                         error.message ||
//                         "Something went wrong."
//                     )}
//                 </p>

//             </div>

//         `;

//     }

// }


// /* ==========================================================
//    RENDER HOSPITALS
// ========================================================== */

// function renderHospitals(
//     hospitals
// ){

//     const container =
//         document.getElementById(
//             "allottedHospitalsContainer"
//         );


//     container.innerHTML = "";


//     hospitals.forEach(
//         function(hospital, index){

//             const card =
//                 createHospitalCard(
//                     hospital,
//                     index
//                 );


//             container.appendChild(
//                 card
//             );

//         }
//     );

// }


// /* ==========================================================
//    CREATE HOSPITAL CARD
// ========================================================== */

// function createHospitalCard(
//     hospital,
//     hospitalIndex
// ){

//     const card =
//         document.createElement("div");


//     card.className =
//         "hm-allotted-hospital";


//     const schedule =
//         Array.isArray(
//             hospital.weekly_schedule
//         )
//             ? hospital.weekly_schedule
//             : [];


//     const staff =
//         Array.isArray(
//             hospital.staff
//         )
//             ? hospital.staff
//             : [];


//     /*
//      * Selected/allotted staff are displayed first.
//      */

//     const sortedStaff =
//         sortStaffByAllotment(
//             staff
//         );


//     const opdSummary =
//         getOPDSummary(
//             schedule
//         );


//     card.innerHTML = `

//         <!-- ================================================
//              HOSPITAL HEADER
//         ================================================= -->

//         <button
//             type="button"
//             class="hm-allotted-hospital-header"
//         >

//             <div class="hm-allotted-hospital-icon">

//                 <i class="bi bi-hospital"></i>

//             </div>


//             <div class="hm-allotted-hospital-main">

//                 <div class="hm-allotted-hospital-name-row">

//                     <span
//                         class="hm-allotted-hospital-name"
//                     >

//                         ${escapeAllottedHTML(
//                             hospital.hospital_name ||
//                             "Hospital"
//                         )}

//                     </span>


//                     <span
//                         class="hm-allotted-hospital-code"
//                     >

//                         ${escapeAllottedHTML(
//                             hospital.hospital_code ||
//                             hospital.hospital_id ||
//                             "-"
//                         )}

//                     </span>

//                 </div>


//                 <div class="hm-allotted-opd-summary">

//                     <strong>
//                         OPD Timing:
//                     </strong>

//                     ${escapeAllottedHTML(
//                         opdSummary
//                     )}

//                 </div>

//             </div>


//             <div class="hm-allotted-chevron">

//                 <i class="bi bi-chevron-down"></i>

//             </div>

//         </button>


//         <!-- ================================================
//              EXPANDED AREA
//         ================================================= -->

//         <div class="hm-allotted-hospital-content">


//             <!-- ============================================
//                  WEEKLY SCHEDULE
//             ============================================= -->

//             <div class="hm-allotted-section-title">

//                 <i class="bi bi-calendar-week"></i>

//                 <span>
//                     Weekly Schedule
//                 </span>

//             </div>


//             <div
//                 class="hm-allotted-schedule-wrapper"
//             >

//                 ${buildScheduleTable(
//                     schedule
//                 )}

//             </div>


//             <!-- ============================================
//                  STAFF
//             ============================================= -->

//             <div class="hm-allotted-staff-header">

//                 <div class="hm-allotted-section-title">

//                     <i class="bi bi-people"></i>

//                     <span>
//                         Staff / Receptionist Access
//                     </span>

//                 </div>


//                 <button
//                     type="button"
//                     class="hm-allotted-select-all"
//                 >
//                     Select All
//                 </button>

//             </div>


//             <div
//                 class="hm-allotted-staff-wrapper"
//             >

//                 ${buildStaffTable(
//                     sortedStaff,
//                     hospitalIndex
//                 )}

//             </div>


//             <!-- ============================================
//                  SAVE
//             ============================================= -->

//             <div class="hm-allotted-save-area">

//                 <button
//                     type="button"
//                     class="hm-allotted-save-btn"
//                 >

//                     <i class="bi bi-check2-circle"></i>

//                     Save Allotment

//                 </button>

//             </div>

//         </div>

//     `;


//     /* ======================================================
//        TOGGLE
//     ====================================================== */

//     const header =
//         card.querySelector(
//             ".hm-allotted-hospital-header"
//         );


//     header.addEventListener(
//         "click",
//         function(){

//             card.classList.toggle(
//                 "open"
//             );

//         }
//     );


//     /* ======================================================
//        SELECT ALL
//     ====================================================== */

//     const selectAllButton =
//         card.querySelector(
//             ".hm-allotted-select-all"
//         );


//     selectAllButton.addEventListener(
//         "click",
//         function(event){

//             event.stopPropagation();

//             selectAllHospitalStaff(
//                 card
//             );

//         }
//     );


//     /* ======================================================
//        SAVE
//     ====================================================== */

//     const saveButton =
//         card.querySelector(
//             ".hm-allotted-save-btn"
//         );


//     saveButton.addEventListener(
//         "click",
//         function(){

//             saveHospitalAllotment(
//                 hospital,
//                 card
//             );

//         }
//     );


//     return card;

// }


// /* ==========================================================
//    SORT STAFF
//    SELECTED / ALLOTTED FIRST
// ========================================================== */

// function sortStaffByAllotment(
//     staff
// ){

//     return [
//         ...staff
//     ].sort(
//         function(a,b){

//             const aSelected =
//                 Boolean(
//                     a.allotted
//                 );

//             const bSelected =
//                 Boolean(
//                     b.allotted
//                 );


//             if(
//                 aSelected ===
//                 bSelected
//             ){

//                 return 0;

//             }


//             return bSelected
//                 ? 1
//                 : -1;

//         }
//     );

// }


// /* ==========================================================
//    BUILD SCHEDULE TABLE
// ========================================================== */

// function buildScheduleTable(
//     schedule
// ){

//     const days = [

//         "Monday",
//         "Tuesday",
//         "Wednesday",
//         "Thursday",
//         "Friday",
//         "Saturday",
//         "Sunday"

//     ];


//     /*
//      * Backend may return schedule rows in any order.
//      *
//      * We map them by day so that the frontend always
//      * displays Monday -> Sunday.
//      */

//     const scheduleMap = {};


//     schedule.forEach(
//         function(item){

//             if(
//                 item &&
//                 item.day
//             ){

//                 scheduleMap[
//                     String(
//                         item.day
//                     ).toLowerCase()
//                 ] = item;

//             }

//         }
//     );


//     let rows = "";


//     days.forEach(
//         function(day){

//             const item =
//                 scheduleMap[
//                     day.toLowerCase()
//                 ] || {};


//             rows += `

//                 <tr>

//                     <td class="hm-allotted-day">

//                         ${day}

//                     </td>


//                     ${buildSlotCell(
//                         item.slot1
//                     )}


//                     ${buildSlotCell(
//                         item.slot2
//                     )}


//                     ${buildSlotCell(
//                         item.slot3
//                     )}


//                     ${buildSlotCell(
//                         item.slot4
//                     )}

//                 </tr>

//             `;

//         }
//     );


//     return `

//         <table
//             class="hm-allotted-schedule-table"
//         >

//             <thead>

//                 <tr>

//                     <th>
//                         Day
//                     </th>

//                     <th>
//                         Slot 1
//                     </th>

//                     <th>
//                         Slot 2
//                     </th>

//                     <th>
//                         Slot 3
//                     </th>

//                     <th>
//                         Slot 4
//                     </th>

//                 </tr>

//             </thead>


//             <tbody>

//                 ${rows}

//             </tbody>

//         </table>

//     `;

// }


// /* ==========================================================
//    BUILD SLOT CELL
// ========================================================== */

// function buildSlotCell(
//     value
// ){

//     if(
//         !value ||
//         !String(value).trim()
//     ){

//         return `

//             <td class="hm-allotted-slot empty">

//                 -

//             </td>

//         `;

//     }


//     return `

//         <td class="hm-allotted-slot">

//             ${escapeAllottedHTML(
//                 formatAllottedTime(
//                     value
//                 )
//             )}

//         </td>

//     `;

// }


// /* ==========================================================
//    BUILD STAFF TABLE
// ========================================================== */

// function buildStaffTable(
//     staff,
//     hospitalIndex
// ){

//     if(!staff.length){

//         return `

//             <div class="hm-allotted-no-staff">

//                 No receptionist or staff found
//                 for this hospital.

//             </div>

//         `;

//     }


//     let rows = "";


//     staff.forEach(
//         function(person, staffIndex){

//             const isAllotted =
//                 Boolean(
//                     person.allotted
//                 );


//             rows += `

//                 <tr
//                     class="${
//                         isAllotted
//                             ? "allotted-staff-row"
//                             : ""
//                     }"
//                 >

//                     <td style="width:60px;">

//                         <input
//                             type="checkbox"

//                             class="hm-allotted-checkbox"

//                             data-hospital-index="${hospitalIndex}"

//                             data-staff-index="${staffIndex}"

//                             data-choice-id="${
//                                 escapeAllottedHTML(
//                                     person.choice_id ||
//                                     ""
//                                 )
//                             }"

//                             ${
//                                 isAllotted
//                                     ? "checked"
//                                     : ""
//                             }
//                         >

//                     </td>


//                     <td>

//                         <span
//                             class="hm-allotted-staff-name"
//                         >

//                             ${escapeAllottedHTML(
//                                 person.name ||
//                                 "-"
//                             )}

//                         </span>

//                     </td>


//                     <td>

//                         <span
//                             class="hm-allotted-choice-id"
//                         >

//                             ${escapeAllottedHTML(
//                                 person.choice_id ||
//                                 "-"
//                             )}

//                         </span>

//                     </td>


//                     <td>

//                         <span
//                             class="hm-allotted-role"
//                         >

//                             ${escapeAllottedHTML(
//                                 person.role ||
//                                 "Staff"
//                             )}

//                         </span>

//                     </td>

//                 </tr>

//             `;

//         }
//     );


//     return `

//         <table
//             class="hm-allotted-staff-table"
//         >

//             <thead>

//                 <tr>

//                     <th>
//                         Select
//                     </th>

//                     <th>
//                         Name
//                     </th>

//                     <th>
//                         Choice ID
//                     </th>

//                     <th>
//                         Role
//                     </th>

//                 </tr>

//             </thead>


//             <tbody>

//                 ${rows}

//             </tbody>

//         </table>

//     `;

// }


// /* ==========================================================
//    CHECKBOX VISUAL UPDATE
// ========================================================== */

// document.addEventListener(
//     "change",
//     function(event){

//         const checkbox =
//             event.target.closest(
//                 ".hm-allotted-checkbox"
//             );


//         if(!checkbox){

//             return;

//         }


//         const row =
//             checkbox.closest(
//                 "tr"
//             );


//         if(!row){

//             return;

//         }


//         row.classList.toggle(
//             "allotted-staff-row",
//             checkbox.checked
//         );

//     }
// );


// /* ==========================================================
//    SELECT ALL
// ========================================================== */

// function selectAllHospitalStaff(
//     card
// ){

//     const checkboxes =
//         card.querySelectorAll(
//             ".hm-allotted-checkbox"
//         );


//     if(!checkboxes.length){

//         return;

//     }


//     /*
//      * If every staff member is selected,
//      * clicking Select All will unselect everyone.
//      *
//      * Otherwise it selects everyone.
//      */

//     const allSelected =
//         Array.from(
//             checkboxes
//         ).every(
//             function(checkbox){

//                 return checkbox.checked;

//             }
//         );


//     checkboxes.forEach(
//         function(checkbox){

//             checkbox.checked =
//                 !allSelected;


//             const row =
//                 checkbox.closest(
//                     "tr"
//                 );


//             if(row){

//                 row.classList.toggle(
//                     "allotted-staff-row",
//                     checkbox.checked
//                 );

//             }

//         }
//     );

// }


// /* ==========================================================
//    SAVE ALLOTMENT
// ========================================================== */

// async function saveHospitalAllotment(
//     hospital,
//     card
// ){

//     const checkboxes =
//         card.querySelectorAll(
//             ".hm-allotted-checkbox"
//         );


//     const allottedTo = [];


//     checkboxes.forEach(
//         function(checkbox){

//             if(
//                 checkbox.checked &&
//                 checkbox.dataset.choiceId
//             ){

//                 allottedTo.push(
//                     checkbox.dataset.choiceId
//                 );

//             }

//         }
//     );


//     /*
//      * =====================================================
//      * PAYLOAD SENT TO BACKEND
//      * =====================================================
//      *
//      * {
//      *     hospital_id: "HSP001",
//      *
//      *     allotted_to: [
//      *         "RCP1001",
//      *         "RCP1002"
//      *     ]
//      * }
//      *
//      * =====================================================
//      */

//     const payload = {

//         hospital_id:
//             hospital.hospital_id,

//         allotted_to:
//             allottedTo

//     };


//     console.log(
//         "Allotted To Save Payload:",
//         payload
//     );


//     const saveButton =
//         card.querySelector(
//             ".hm-allotted-save-btn"
//         );


//     if(!saveButton){

//         return;

//     }


//     const originalHTML =
//         saveButton.innerHTML;


//     saveButton.disabled = true;


//     saveButton.innerHTML = `

//         <i class="bi bi-arrow-repeat"></i>

//         Saving...

//     `;


//     try{

//         const response =
//             await fetch(
//                 ALLOTTED_TO_API.save,
//                 {
//                     method:"POST",

//                     credentials:"include",

//                     headers:{

//                         "Content-Type":
//                             "application/json",

//                         "Accept":
//                             "application/json"

//                     },

//                     body:
//                         JSON.stringify(
//                             payload
//                         )

//                 }
//             );


//         if(!response.ok){

//             throw new Error(
//                 "Unable to save schedule access."
//             );

//         }


//         const result =
//             await response.json();


//         if(!result.success){

//             throw new Error(
//                 result.message ||
//                 "Unable to save schedule access."
//             );

//         }


//         /*
//          * Update the local visual state after successful
//          * backend save.
//          */

//         showAllottedMessage(
//             result.message ||
//             "Schedule access updated successfully.",
//             "success"
//         );


//         /*
//          * Backend may return updated staff information.
//          * If available, it can be handled here later.
//          */

//     }


//     catch(error){

//         console.error(
//             "Allotted To save error:",
//             error
//         );


//         showAllottedMessage(
//             error.message ||
//             "Unable to save schedule access.",
//             "error"
//         );

//     }


//     finally{

//         saveButton.disabled = false;

//         saveButton.innerHTML =
//             originalHTML;

//     }

// }


// /* ==========================================================
//    OPD SUMMARY
// ========================================================== */

// function getOPDSummary(
//     schedule
// ){

//     if(
//         !Array.isArray(schedule) ||
//         !schedule.length
//     ){

//         return "No OPD timing available";

//     }


//     const timings = [];


//     schedule.forEach(
//         function(day){

//             [
//                 day.slot1,
//                 day.slot2,
//                 day.slot3,
//                 day.slot4

//             ].forEach(
//                 function(slot){

//                     if(
//                         slot &&
//                         String(slot).trim()
//                     ){

//                         timings.push(
//                             formatAllottedTime(
//                                 slot
//                             )
//                         );

//                     }

//                 }
//             );

//         }
//     );


//     const uniqueTimings =
//         [
//             ...new Set(
//                 timings
//             )
//         ];


//     if(!uniqueTimings.length){

//         return "No OPD timing available";

//     }


//     if(uniqueTimings.length <= 3){

//         return uniqueTimings.join(
//             " | "
//         );

//     }


//     return (

//         uniqueTimings
//             .slice(0,3)
//             .join(" | ") +

//         " + more"

//     );

// }


// /* ==========================================================
//    TIME FORMAT
// ========================================================== */

// function formatAllottedTime(
//     time
// ){

//     if(!time){

//         return "-";

//     }


//     /*
//      * Backend should preferably return:
//      *
//      * HH:MM
//      *
//      * or:
//      *
//      * HH:MM - HH:MM
//      */

//     const value =
//         String(
//             time
//         ).trim();


//     /*
//      * Already formatted range.
//      */

//     if(
//         value.includes("-")
//     ){

//         return value;

//     }


//     const parts =
//         value.split(":");


//     if(parts.length < 2){

//         return value;

//     }


//     const hours =
//         String(
//             parts[0]
//         ).padStart(
//             2,
//             "0"
//         );


//     const minutes =
//         String(
//             parts[1]
//         ).substring(
//             0,
//             2
//         ).padStart(
//             2,
//             "0"
//         );


//     return (
//         hours +
//         ":" +
//         minutes
//     );

// }


// /* ==========================================================
//    MESSAGE
// ========================================================== */

// function showAllottedMessage(
//     message,
//     type
// ){

//     const messageBox =
//         document.getElementById(
//             "allottedPageMessage"
//         );


//     if(!messageBox){

//         return;

//     }


//     messageBox.textContent =
//         message;


//     messageBox.className =
//         "hm-allotted-message " +
//         (
//             type === "success"
//                 ? "success"
//                 : "error"
//         );


//     messageBox.style.display =
//         "block";


//     clearTimeout(
//         window.allottedMessageTimer
//     );


//     window.allottedMessageTimer =
//         setTimeout(
//             function(){

//                 messageBox.style.display =
//                     "none";

//             },
//             3500
//         );

// }


// /* ==========================================================
//    HTML ESCAPE
// ========================================================== */

// function escapeAllottedHTML(
//     value
// ){

//     return String(
//         value ?? ""
//     )
//     .replace(
//         /&/g,
//         "&amp;"
//     )
//     .replace(
//         /</g,
//         "&lt;"
//     )
//     .replace(
//         />/g,
//         "&gt;"
//     )
//     .replace(
//         /"/g,
//         "&quot;"
//     )
//     .replace(
//         /'/g,
//         "&#039;"
//     );

// }