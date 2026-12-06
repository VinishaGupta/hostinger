/* ==========================================================
                    APPOINTMENTS MODULE
========================================================== */


/* ==========================================================
                    API ENDPOINTS
========================================================== */


const APPOINTMENTS_API = {
    // Use the same doctor-specific medical firm list as Weekly Timings.
    hospitals:
        "/master/hospital-management/api/weekly-timings/get-medical-firms.php",

    appointments:
        "/master/hospital-management/api/appointments/list-appointments.php",

    markVisited:
        "/master/hospital-management/api/appointments/mark-visited.php"
};



/* ==========================================================
                    DEMO HOSPITALS
========================================================== */

const APPOINTMENTS_DEMO_HOSPITALS = [

    {
        id: "hospital_1",
        name: "City Care Hospital"
    },

    {
        id: "hospital_2",
        name: "Shree Multispeciality Hospital"
    }

];


/* ==========================================================
                    DEMO APPOINTMENT DATA
========================================================== */

const APPOINTMENTS_DEMO_DATA = {

    hospital_1: [

        {
            id: "apt_001",

            hospital_id: "hospital_1",

            appointment_date:
                getDemoDateOffset(0),

            patient_full_name:
                "Aarav Rajendra Kulkarni",

            booked_by:
                "own",

            booked_by_choice_id:
                "",

            shift:
                "Shift 1",

            appointment_time:
                "22:00 - 22:10",

            visited:
                false,

            visited_at:
                null

        },


        {
            id: "apt_002",

            hospital_id: "hospital_1",

            appointment_date:
                getDemoDateOffset(0),

            patient_full_name:
                "Priyanka Mahesh Deshmukh",

            booked_by:
                "hospital_staff",

            booked_by_choice_id:
                "STAFF-CH-10452",

            shift:
                "Shift 1",

            appointment_time:
                "22:10 - 22:20",

            visited:
                true,

            /*
            Demo value.

            Backend will provide this timestamp.
            */

            visited_at:
                getDemoVisitedTime(2)

        },


        {
            id: "apt_003",

            hospital_id:
                "hospital_1",

            appointment_date:
                getDemoDateOffset(0),

            patient_full_name:
                "Mohammed Abdul Rahman Shaikh",

            booked_by:
                "own",

            booked_by_choice_id:
                "",

            shift:
                "Shift 2",

            appointment_time:
                "22:20 - 22:30",

            visited:
                false,

            visited_at:
                null

        },


        {
            id: "apt_004",

            hospital_id:
                "hospital_1",

            appointment_date:
                getDemoDateOffset(0),

            patient_full_name:
                "Ananya Prakash Choudhary",

            booked_by:
                "hospital_staff",

            booked_by_choice_id:
                "STAFF-CH-10781",

            shift:
                "Shift 2",

            appointment_time:
                "22:30 - 22:40",

            visited:
                false,

            visited_at:
                null

        },


        {
            id:
                "apt_005",

            hospital_id:
                "hospital_1",

            appointment_date:
                getDemoDateOffset(0),

            patient_full_name:
                "Siddharth Vinodrao Patil with a Very Long Patient Name",

            booked_by:
                "hospital_staff",

            booked_by_choice_id:
                "STAFF-CH-11028",

            shift:
                "Shift 3",

            appointment_time:
                "22:40 - 22:50",

            visited:
                false,

            visited_at:
                null

        },


        {
            id:
                "apt_006",

            hospital_id:
                "hospital_1",

            appointment_date:
                getDemoDateOffset(-1),

            patient_full_name:
                "Snehal Sanjay Waghmare",

            booked_by:
                "own",

            booked_by_choice_id:
                "",

            shift:
                "Shift 1",

            appointment_time:
                "11:00 - 11:10",

            visited:
                true,

            visited_at:
                getDemoVisitedTime(10)

        },


        {
            id:
                "apt_007",

            hospital_id:
                "hospital_1",

            appointment_date:
                getDemoDateOffset(-3),

            patient_full_name:
                "Rohit Prakashrao Borkar",

            booked_by:
                "hospital_staff",

            booked_by_choice_id:
                "STAFF-CH-10045",

            shift:
                "Shift 2",

            appointment_time:
                "12:00 - 12:10",

            visited:
                true,

            visited_at:
                getDemoVisitedTime(20)

        },


        {
            id:
                "apt_008",

            hospital_id:
                "hospital_1",

            appointment_date:
                getDemoDateOffset(-7),

            patient_full_name:
                "Kavita Rameshwarrao Deshmukh",

            booked_by:
                "own",

            booked_by_choice_id:
                "",

            shift:
                "Shift 3",

            appointment_time:
                "14:20 - 14:30",

            visited:
                false,

            visited_at:
                null

        },


        {
            id:
                "apt_009",

            hospital_id:
                "hospital_1",

            appointment_date:
                getDemoDateOffset(1),

            patient_full_name:
                "Neha Amitabh Joshi",

            booked_by:
                "own",

            booked_by_choice_id:
                "",

            shift:
                "Shift 1",

            appointment_time:
                "09:30 - 09:40",

            visited:
                false,

            visited_at:
                null

        },


        {
            id:
                "apt_010",

            hospital_id:
                "hospital_1",

            appointment_date:
                getDemoDateOffset(3),

            patient_full_name:
                "Rajesh Kumar Sharma",

            booked_by:
                "hospital_staff",

            booked_by_choice_id:
                "STAFF-CH-11890",

            shift:
                "Shift 4",

            appointment_time:
                "11:10 - 11:20",

            visited:
                false,

            visited_at:
                null

        },


        {
            id:
                "apt_011",

            hospital_id:
                "hospital_1",

            appointment_date:
                getDemoDateOffset(8),

            patient_full_name:
                "Meenal Nitinrao Mahajan",

            booked_by:
                "own",

            booked_by_choice_id:
                "",

            shift:
                "Shift 2",

            appointment_time:
                "15:05 - 15:15",

            visited:
                false,

            visited_at:
                null

        },


        {
            id:
                "apt_012",

            hospital_id:
                "hospital_1",

            appointment_date:
                getDemoDateOffset(15),

            patient_full_name:
                "Vishal Dattatrayrao Deshpande",

            booked_by:
                "hospital_staff",

            booked_by_choice_id:
                "STAFF-CH-12220",

            shift:
                "Shift 4",

            appointment_time:
                "16:20 - 16:30",

            visited:
                false,

            visited_at:
                null

        }

    ],


    hospital_2: [

        {
            id:
                "apt_101",

            hospital_id:
                "hospital_2",

            appointment_date:
                getDemoDateOffset(0),

            patient_full_name:
                "Rahul Sunil Pawar",

            booked_by:
                "own",

            booked_by_choice_id:
                "",

            shift:
                "Shift 1",

            appointment_time:
                "09:10 - 09:20",

            visited:
                false,

            visited_at:
                null

        },


        {
            id:
                "apt_102",

            hospital_id:
                "hospital_2",

            appointment_date:
                getDemoDateOffset(0),

            patient_full_name:
                "Shweta Ashokrao Jadhav",

            booked_by:
                "hospital_staff",

            booked_by_choice_id:
                "STAFF-CH-20882",

            shift:
                "Shift 2",

            appointment_time:
                "10:35 - 10:45",

            visited:
                true,

            visited_at:
                getDemoVisitedTime(2)

        },


        {
            id:
                "apt_103",

            hospital_id:
                "hospital_2",

            appointment_date:
                getDemoDateOffset(2),

            patient_full_name:
                "Abhishek Nandkishor Chavan",

            booked_by:
                "own",

            booked_by_choice_id:
                "",

            shift:
                "Shift 3",

            appointment_time:
                "12:30 - 12:40",

            visited:
                false,

            visited_at:
                null

        },


        {
            id:
                "apt_104",

            hospital_id:
                "hospital_2",

            appointment_date:
                getDemoDateOffset(-4),

            patient_full_name:
                "Pooja Pravinrao Shinde",

            booked_by:
                "hospital_staff",

            booked_by_choice_id:
                "STAFF-CH-20442",

            shift:
                "Shift 4",

            appointment_time:
                "13:15 - 13:25",

            visited:
                true,

            visited_at:
                getDemoVisitedTime(20)

        }

    ]

};


/* ==========================================================
                    MODULE STATE
========================================================== */

let selectedAppointmentHospitalId = "";

let appointmentData = [];


/*
5 minute correction window.

Milliseconds:
5 × 60 × 1000
*/

/*
 * OPD VISITED STATUS — 5 MINUTE CHANGE WINDOW
 *
 * After the doctor marks an appointment as "Visited",
 * the status can be changed back for only 5 minutes.
 *
 * IMPORTANT:
 * - The 5-minute window starts from `visited_at`,
 *   i.e. the exact time when the doctor clicked "Mark Visited".
 * - It does NOT start from the appointment time.
 * - After 5 minutes, the button becomes locked in the UI.
 * - Backend must enforce the same 5-minute rule because
 *   frontend validation can be bypassed.
 */


const VISITED_CHANGE_WINDOW =
    5 * 60 * 1000;


/* ==========================================================
                    INITIALIZATION
========================================================== */

function initializeAppointments(){

    console.log(
        "Appointments section initialized."
    );


    const hospitalSelect =
        document.getElementById(
            "appointmentsHospitalSelect"
        );


    if(!hospitalSelect){

        console.error(
            "Appointments hospital dropdown not found."
        );

        return;

    }


    /*
    Prevent duplicate event listeners
    when the section is loaded again.
    */

    if(
        hospitalSelect.dataset.initialized === "true"
    ){

        return;

    }


    hospitalSelect.dataset.initialized =
        "true";


    hospitalSelect.addEventListener(
        "change",
        handleAppointmentHospitalChange
    );


    const historyButton =
        document.getElementById(
            "viewHistoryFutureButton"
        );


    if(historyButton){

        historyButton.addEventListener(
            "click",
            showHistoryFutureAppointments
        );

    }


    const backButton =
        document.getElementById(
            "backToTodayButton"
        );


    if(backButton){

        backButton.addEventListener(
            "click",
            showTodayAppointments
        );

    }


    setTodayDate();


    /*
    Initial state:
    no hospital selected.
    */

    resetAppointmentView();


    loadAppointmentHospitals();

}


/* ==========================================================
                    LOAD HOSPITALS
========================================================== */


async function loadAppointmentHospitals() {
    const select = document.getElementById("appointmentsHospitalSelect");

    if (!select) return;

    select.innerHTML = '<option value="">Loading hospitals...</option>';

    try {
        const response = await fetch(APPOINTMENTS_API.hospitals, {
            method: "GET",
            cache: "no-store"
        });

        if (!response.ok) {
            throw new Error("Failed to fetch medical firms.");
        }

        const result = await response.json();

        if (!result.success || !Array.isArray(result.data)) {
            throw new Error(result.message || "Invalid API response.");
        }

        populateAppointmentHospitals(result.data);

        updateHospitalStatus(
            "Select a hospital to view appointments."
        );
    } catch (error) {
        console.error("Hospital loading error:", error);

        select.innerHTML =
            '<option value="">Unable to load hospitals</option>';

        updateHospitalStatus("Unable to load hospitals.");
    }
}

/* ==========================================================
                    POPULATE HOSPITALS
========================================================== */

function populateAppointmentHospitals(
    hospitals
){

    const select =
        document.getElementById(
            "appointmentsHospitalSelect"
        );


    if(!select){

        return;

    }


    select.innerHTML = `
        <option value="">
            Select Medical Firm
        </option>
    `;


    hospitals.forEach(
        function(hospital){

            const id =
                hospital.id ||
                hospital.hospital_id;


            const name =
                hospital.firm_name ||
                hospital.name ||
                hospital.hospital_name ||
                "Hospital";


            if(!id){

                return;

            }


            const option =
                document.createElement(
                    "option"
                );


            option.value =
                id;


            option.textContent =
                name;


            select.appendChild(
                option
            );

        }
    );

}


/* ==========================================================
                    HOSPITAL CHANGE
========================================================== */

function handleAppointmentHospitalChange(
    event
){

    selectedAppointmentHospitalId =
        event.target.value;


    if(!selectedAppointmentHospitalId){

        resetAppointmentView();

        updateHospitalStatus(
            "Select a hospital to view appointments."
        );

        return;

    }


    updateHospitalStatus(
        "Loading appointments..."
    );


    loadAppointments(
        selectedAppointmentHospitalId
    );

}


/* ==========================================================
                    LOAD APPOINTMENTS
========================================================== */


async function loadAppointments(hospitalId) {
    showTodayLoader();

    try {
        const response = await fetch(
            APPOINTMENTS_API.appointments +
            "?hospital_id=" +
            encodeURIComponent(hospitalId),
            {
                method: "GET",
                cache: "no-store"
            }
        );

        const result = await response.json();

        if (!response.ok || result.success !== true) {
            throw new Error(
                result.message || "Unable to load appointments."
            );
        }

        const data = Array.isArray(result.data)
            ? result.data
            : [];

        appointmentData = normalizeAppointments(data);

        updateHospitalStatus(
            "Appointments loaded successfully."
        );

        renderTodayAppointments();

    } catch (error) {
        console.error("Appointment loading error:", error);

        appointmentData = [];

        hideTodayLoader();

        showTodayEmpty(
            "Unable to load appointments",
            error.message || "Please try again."
        );

        updateHospitalStatus(
            "Unable to load appointments."
        );
    }
}


/* ==========================================================
                    NORMALIZE APPOINTMENTS
========================================================== */

function normalizeAppointments(
    data
){

    return data.map(
        function(appointment){

            return {

                id:
                    appointment.id ||
                    appointment.appointment_id ||
                    "",


                hospital_id:
                    appointment.hospital_id ||
                    appointment.hospitalId ||
                    "",


                appointment_date:
                    appointment.appointment_date ||
                    appointment.date ||
                    "",


                patient_full_name:
                    appointment.patient_full_name ||
                    appointment.patient_name ||
                    "",
                    
                age:
                    appointment.age ||
                    appointment.patient_age ||
                    "",
                    
                gender:
                    normalizeAppointmentGender(
                        appointment.gender ||
                        appointment.patient_gender ||
                        appointment.sex ||
                        ""
                    ),


                booked_by:
                    normalizeBookedBy(
                        appointment.booked_by
                    ),


                booked_by_choice_id:
                    appointment.booked_by_choice_id ||
                    appointment.choice_id ||
                    appointment.staff_choice_id ||
                    "",


                shift:
                    appointment.shift ||
                    appointment.shift_name ||
                    appointment.shift_number ||
                    "",


                appointment_time:
                    appointment.appointment_time ||
                    appointment.slot_time ||
                    appointment.time_slot ||
                    "",


                visited:
                    appointment.visited === true ||
                    appointment.visited === 1 ||
                    appointment.visited === "1" ||
                    appointment.opd_visited === true ||
                    appointment.opd_visited === 1 ||
                    appointment.opd_visited === "1",


                visited_at:
                    appointment.visited_at ||
                    appointment.opd_status_changed_at ||
                    null

            };

        }
    );

}


/* ==========================================================
                    GENDER NORMALIZER
========================================================== */

function normalizeAppointmentGender(value) {
    const gender = String(value || "")
        .trim()
        .toLowerCase();

    if (gender === "m" || gender === "male") {
        return "M";
    }

    if (gender === "f" || gender === "female") {
        return "F";
    }

    // Do not guess when the API has no valid gender.
    return "—";
}

/* ==========================================================
                    BOOKED BY NORMALIZER
========================================================== */

function normalizeBookedBy(
    value
){

    const normalized =
        String(
            value || ""
        ).toLowerCase();


    if(
        normalized === "hospital_staff" ||
        normalized === "staff" ||
        normalized === "hospital staff"
    ){

        return "hospital_staff";

    }


    return "own";

}


/* ==========================================================
                    TODAY RENDER
========================================================== */

function renderTodayAppointments(){

    const today =
        getLocalDateString();


    const todayAppointments =
        appointmentData
            .filter(
                function(appointment){

                    return (
                        appointment.appointment_date ===
                        today
                    );

                }
            )
            .sort(
                sortByAppointmentTime
            );


    const count =
        document.getElementById(
            "todayAppointmentCount"
        );


    if(count){

        count.textContent =
            todayAppointments.length +
            (
                todayAppointments.length === 1
                    ? " Appointment"
                    : " Appointments"
            );

    }


    hideTodayLoader();


    if(todayAppointments.length === 0){

        showTodayEmpty(
            "No appointments for today",
            "There are no patients booked for this hospital today."
        );

        return;

    }


    hideTodayEmpty();


    const wrapper =
        document.getElementById(
            "todayAppointmentsTableWrapper"
        );


    const body =
        document.getElementById(
            "todayAppointmentsTableBody"
        );


    if(!wrapper || !body){

        return;

    }


    body.innerHTML = "";


    todayAppointments.forEach(
        function(appointment, index){

            body.insertAdjacentHTML(
                "beforeend",
                createTodayAppointmentRow(
                    appointment,
                    index + 1
                )
            );

        }
    );


    wrapper.style.display =
        "block";


    attachVisitedButtonEvents();

}


/* ==========================================================
                CREATE TODAY APPOINTMENT ROW
========================================================== */

/* ==========================================================
                CREATE TODAY APPOINTMENT ROW
========================================================== */

function createTodayAppointmentRow(appointment, index) {

    const bookedBy =
        appointment.booked_by === "hospital_staff"
            ? "Hospital Staff"
            : "Own";

    const shift =
        appointment.shift || "—";

    const appointmentTime =
        appointment.appointment_time || "—";

    return `
        <tr>

            <td>${index}</td>

            <!-- Patient Full Name -->
            <td>
                <div class="appointment-patient">
                    <div class="appointment-patient-name">
                        ${escapeAppointmentHtml(
                            appointment.patient_full_name
                        )}
                    </div>
                </div>
            </td>

            <!-- Age -->
            <td>
                <span class="appointments-age">
                    ${escapeAppointmentHtml(appointment.age || "—")}
                </span>
            </td>

            <!-- Gender -->
            <td>
                <span class="appointments-gender">
                    ${escapeAppointmentHtml(appointment.gender || "—")}
                </span>
            </td>

            <!-- Booked By -->
            <td>
                <span class="
                    appointments-booked-by
                    ${appointment.booked_by === "hospital_staff"
                        ? "appointments-booked-staff"
                        : "appointments-booked-own"
                    }
                ">
                    ${bookedBy}
                </span>
            </td>

            <!-- Shift -->
            <td>
                <span class="appointments-shift-badge">
                    <i class="fa-solid fa-layer-group"></i>
                    ${escapeAppointmentHtml(shift)}
                </span>
            </td>

            <!-- Appointment Time -->
            <td>
                <span class="appointments-time">
                    <i class="fa-regular fa-clock"></i>
                    ${escapeAppointmentHtml(appointmentTime)}
                </span>
            </td>

            <!-- Visited Time -->
            <td class="appointments-visited-column">
                ${createVisitedTime(appointment)}
            </td>

        </tr>
    `;
}
/* ==========================================================
                VISITED TIME DISPLAY
========================================================== */

function createVisitedTime(appointment){

    if(!appointment.visited_at){

        return `
            <span class="appointments-visited-time appointments-visited-time-pending">
                —
            </span>
        `;
    }

    return `
        <span class="appointments-visited-time appointments-visited-time-done">
            <i class="fa-solid fa-clock"></i>
            ${formatVisitedTime(appointment.visited_at)}
        </span>
    `;
}
function formatVisitedTime(dateTime){

    if(!dateTime){
        return "—";
    }

    let date;

    /*
     * Backend timestamp:
     * YYYY-MM-DD HH:mm:ss
     */

    if(dateTime.includes("T")){

        date = new Date(dateTime);

    }else{

        date = new Date(
            dateTime.replace(" ", "T")
        );
    }

    if(Number.isNaN(date.getTime())){

        return "—";
    }

    return date.toLocaleTimeString("en-IN", {
        hour: "2-digit",
        minute: "2-digit",
        hour12: false
    });
}
/*
 * Checks whether the doctor is still within the 5-minute
 * window for changing the OPD visited status.
 *
 * Backend remains the final authority for this rule.
 */
/* ==========================================================
                    VISITED BUTTON
========================================================== */

function createVisitedButton(
    appointment
){

    const isVisited =
        appointment.visited;


    const canChange =
        canChangeVisitedStatus(
            appointment
        );


    const locked =
        isVisited && !canChange;


    if(isVisited){

        return `

            <button
                type="button"
                class="
                    appointments-visited-button
                    appointments-visited-active
                    ${locked
                        ? "appointments-visited-locked"
                        : ""
                    }
                "
                data-appointment-id="${escapeAppointmentHtml(
                    appointment.id
                )}"
                ${locked ? "disabled" : ""}
                title="${
                    locked
                        ? "Visited status is locked after 5 minutes."
                        : "Click within 5 minutes to mark as not visited."
                }"
            >

                <i class="fa-solid fa-check"></i>

                Visited

            </button>

        `;

    }


    return `

        <button
            type="button"
            class="
                appointments-visited-button
                appointments-visited-inactive
            "
            data-appointment-id="${escapeAppointmentHtml(
                appointment.id
            )}"
        >

            Mark Visited

        </button>

    `;

}


/* ==========================================================
                ATTACH VISITED BUTTON EVENTS
========================================================== */

function attachVisitedButtonEvents(){

    document
        .querySelectorAll(
            ".appointments-visited-button:not(:disabled)"
        )
        .forEach(
            function(button){

                button.addEventListener(
                    "click",
                    handleVisitedButtonClick
                );

            }
        );

}


/* ==========================================================
                    VISITED BUTTON CLICK
========================================================== */

async function handleVisitedButtonClick(
    event
){

    const button =
        event.currentTarget;


    const appointmentId =
        button.dataset.appointmentId;


    const appointment =
        appointmentData.find(
            function(item){

                return item.id ===
                    appointmentId;

            }
        );


    if(!appointment){

        return;

    }


    /*
    If already visited, check whether
    the five-minute correction period
    is still active.
    */

    if(appointment.visited){

        if(
            !canChangeVisitedStatus(
                appointment
            )
        ){

            showAppointmentToast(
                "This status can no longer be changed.",
                "error"
            );

            renderTodayAppointments();

            return;

        }


        await updateVisitedStatus(
            appointment,
            false
        );

        return;

    }


    /*
    Mark as visited.
    */

    await updateVisitedStatus(
        appointment,
        true
    );

}


/* ==========================================================
                UPDATE VISITED STATUS
========================================================== */

async function updateVisitedStatus(
    appointment,
    visited
){

    const previousVisited =
        appointment.visited;


    const previousVisitedAt =
        appointment.visited_at;


    /*
    Optimistic frontend update.
    */

    appointment.visited =
        visited;


    appointment.visited_at =
        visited
            ? new Date().toISOString()
            : null;


    renderTodayAppointments();


    try{

        /*
        ======================================================
                        BACKEND REQUEST
        ======================================================

        Backend must validate the 5-minute rule.

        ======================================================
        */


        /*
        FRONTEND DEMO MODE

        Simulate successful request.
        */

        await new Promise(
            function(resolve){

                setTimeout(
                    resolve,
                    250
                );

            }
        );


        showAppointmentToast(
            visited
                ? "Patient marked as visited."
                : "Patient marked as not visited.",
            "success"
        );


        /*
        Backend version:

        const response = await fetch(
            APPOINTMENTS_API.markVisited,
            {
                method: "POST",

                headers: {
                    "Content-Type":
                        "application/json"
                },

                body: JSON.stringify({

                    appointment_id:
                        appointment.id,

                    hospital_id:
                        selectedAppointmentHospitalId,

                    visited:
                        visited

                })

            }
        );


        const result =
            await response.json();


        if(!response.ok || !result.success){

            throw new Error(
                result.message ||
                "Unable to update status."
            );

        }


        appointment.visited =
            Boolean(result.visited);

        appointment.visited_at =
            result.visited_at || null;

        */

    }
    catch(error){

        console.error(
            "Visited status update error:",
            error
        );


        appointment.visited =
            previousVisited;


        appointment.visited_at =
            previousVisitedAt;


        renderTodayAppointments();


        showAppointmentToast(
            "Unable to update OPD status.",
            "error"
        );

    }

}


/* ==========================================================
                FIVE MINUTE VALIDATION
========================================================== */

function canChangeVisitedStatus(
    appointment
){

    if(!appointment.visited){

        return true;

    }


    if(!appointment.visited_at){

        /*
        If backend says visited but does not
        provide timestamp, lock it for safety.
        */

        return false;

    }


    const visitedTime =
        new Date(
            appointment.visited_at
        ).getTime();


    if(
        Number.isNaN(
            visitedTime
        )
    ){

        return false;

    }


    const currentTime =
        Date.now();


    return (
        currentTime -
        visitedTime
    ) < VISITED_CHANGE_WINDOW;

}


/* ==========================================================
                HISTORY + FUTURE VIEW
========================================================== */

function showHistoryFutureAppointments(){

    if(!selectedAppointmentHospitalId){

        showAppointmentToast(
            "Please select a hospital first.",
            "error"
        );

        return;

    }


    const todaySection =
        document.getElementById(
            "todayAppointmentsSection"
        );


    const historySection =
        document.getElementById(
            "historyFutureAppointmentsSection"
        );


    if(todaySection){

        todaySection.style.display =
            "none";

    }


    if(historySection){

        historySection.style.display =
            "block";

    }


    showHistoryFutureLoader();


    setTimeout(
        function(){

            renderHistoryFutureAppointments();

        },
        300
    );

}


/* ==========================================================
                RENDER HISTORY + FUTURE
========================================================== */

function renderHistoryFutureAppointments(){

    const today =
        parseLocalDate(
            getLocalDateString()
        );


    const previousLimit =
        new Date(
            today
        );


    previousLimit.setDate(
        previousLimit.getDate() - 7
    );


    const historyFutureAppointments =
        appointmentData
            .filter(
                function(appointment){

                    const appointmentDate =
                        parseLocalDate(
                            appointment.appointment_date
                        );


                    return (
                        appointmentDate >=
                        previousLimit
                    );

                }
            )
            .sort(
                sortByAppointmentDate
            );


    const count =
        document.getElementById(
            "historyFutureAppointmentCount"
        );


    if(count){

        count.textContent =
            historyFutureAppointments.length +
            (
                historyFutureAppointments.length === 1
                    ? " Appointment"
                    : " Appointments"
            );

    }


    hideHistoryFutureLoader();


    if(
        historyFutureAppointments.length ===
        0
    ){

        showHistoryFutureEmpty();

        return;

    }


    hideHistoryFutureEmpty();


    const wrapper =
        document.getElementById(
            "historyFutureAppointmentsTableWrapper"
        );


    const body =
        document.getElementById(
            "historyFutureAppointmentsTableBody"
        );


    if(!wrapper || !body){

        return;

    }


    body.innerHTML = "";


    historyFutureAppointments.forEach(
        function(
            appointment,
            index
        ){

            body.insertAdjacentHTML(
                "beforeend",
                createHistoryFutureRow(
                    appointment,
                    index + 1
                )
            );

        }
    );


    wrapper.style.display =
        "block";


    attachVisitedButtonEvents();

}


/* ==========================================================
                HISTORY ROW
========================================================== */

/* ==========================================================
                HISTORY ROW
========================================================== */

function createHistoryFutureRow(appointment, index) {

    const bookedBy =
        appointment.booked_by === "hospital_staff"
            ? "Hospital Staff"
            : "Own";

    const dateStatus =
        getAppointmentDateStatus(
            appointment.appointment_date
        );

    return `
        <tr class="appointment-history-row ${dateStatus.className}">

            <!-- Serial Number -->
            <td>
                ${index}
            </td>

            <!-- Appointment Date -->
            <td>
                <div class="appointment-date-cell">

                    <span class="appointment-date-main">
                        ${formatAppointmentDate(
                            appointment.appointment_date
                        )}
                    </span>

                    <span class="
                        appointment-date-status
                        ${dateStatus.className}
                    ">
                        <i class="fa-solid ${dateStatus.icon}"></i>
                        ${dateStatus.label}
                    </span>

                </div>
            </td>

            <!-- Patient Full Name -->
            <td>
                <div class="appointment-patient">
                    <div class="appointment-patient-name">
                        ${escapeAppointmentHtml(
                            appointment.patient_full_name
                        )}
                    </div>
                </div>
            </td>

            <!-- Age -->
            <td>
                <span class="appointments-age">
                    ${escapeAppointmentHtml(appointment.age || "—")}
                </span>
            </td>

            <!-- Gender -->
            <td>
                <span class="appointments-gender">
                    ${escapeAppointmentHtml(appointment.gender || "—")}
                </span>
            </td>

            <!-- Booked By -->
            <td>
                <span class="
                    appointments-booked-by
                    ${appointment.booked_by === "hospital_staff"
                        ? "appointments-booked-staff"
                        : "appointments-booked-own"
                    }
                ">
                    ${bookedBy}
                </span>
            </td>

            <!-- Shift -->
            <td>
                <span class="appointments-shift-badge">
                    <i class="fa-solid fa-layer-group"></i>
                    ${escapeAppointmentHtml(
                        appointment.shift || "—"
                    )}
                </span>
            </td>

            <!-- Appointment Time -->
            <td>
                <span class="appointments-time">
                    <i class="fa-regular fa-clock"></i>
                    ${escapeAppointmentHtml(
                        appointment.appointment_time || "—"
                    )}
                </span>
            </td>

            <!-- Visited Time -->
            <td>
                ${createVisitedTime(appointment)}
            </td>

        </tr>
    `;
}


/* ==========================================================
                BACK TO TODAY
========================================================== */

function showTodayAppointments(){

    const todaySection =
        document.getElementById(
            "todayAppointmentsSection"
        );


    const historySection =
        document.getElementById(
            "historyFutureAppointmentsSection"
        );


    if(historySection){

        historySection.style.display =
            "none";

    }


    if(todaySection){

        todaySection.style.display =
            "block";

    }


    renderTodayAppointments();

}


/* ==========================================================
                    INITIAL STATE
========================================================== */

function resetAppointmentView(){

    const loader =
        document.getElementById(
            "todayAppointmentsLoader"
        );


    const empty =
        document.getElementById(
            "todayAppointmentsEmpty"
        );


    const table =
        document.getElementById(
            "todayAppointmentsTableWrapper"
        );


    const historySection =
        document.getElementById(
            "historyFutureAppointmentsSection"
        );


    const todaySection =
        document.getElementById(
            "todayAppointmentsSection"
        );


    if(loader){

        loader.style.display =
            "none";

    }


    if(empty){

        empty.style.display =
            "flex";


        const heading =
            empty.querySelector("h3");


        const paragraph =
            empty.querySelector("p");


        if(heading){

            heading.textContent =
                "Select a hospital first";

        }


        if(paragraph){

            paragraph.textContent =
                "Please select a hospital above to view today's appointments.";

        }

    }


    if(table){

        table.style.display =
            "none";

    }


    if(historySection){

        historySection.style.display =
            "none";

    }


    if(todaySection){

        todaySection.style.display =
            "block";

    }


    const count =
        document.getElementById(
            "todayAppointmentCount"
        );


    if(count){

        count.textContent =
            "0 Appointments";

    }

}


/* ==========================================================
                    LOADER FUNCTIONS
========================================================== */

function showTodayLoader(){

    const loader =
        document.getElementById(
            "todayAppointmentsLoader"
        );


    const empty =
        document.getElementById(
            "todayAppointmentsEmpty"
        );


    const table =
        document.getElementById(
            "todayAppointmentsTableWrapper"
        );


    if(loader){

        loader.style.display =
            "flex";

    }


    if(empty){

        empty.style.display =
            "none";

    }


    if(table){

        table.style.display =
            "none";

    }

}


function hideTodayLoader(){

    const loader =
        document.getElementById(
            "todayAppointmentsLoader"
        );


    if(loader){

        loader.style.display =
            "none";

    }

}


function showHistoryFutureLoader(){

    const loader =
        document.getElementById(
            "historyFutureAppointmentsLoader"
        );


    const empty =
        document.getElementById(
            "historyFutureAppointmentsEmpty"
        );


    const table =
        document.getElementById(
            "historyFutureAppointmentsTableWrapper"
        );


    if(loader){

        loader.style.display =
            "flex";

    }


    if(empty){

        empty.style.display =
            "none";

    }


    if(table){

        table.style.display =
            "none";

    }

}


function hideHistoryFutureLoader(){

    const loader =
        document.getElementById(
            "historyFutureAppointmentsLoader"
        );


    if(loader){

        loader.style.display =
            "none";

    }

}


/* ==========================================================
                    EMPTY STATES
========================================================== */

function showTodayEmpty(
    heading,
    message
){

    const empty =
        document.getElementById(
            "todayAppointmentsEmpty"
        );


    const table =
        document.getElementById(
            "todayAppointmentsTableWrapper"
        );


    if(empty){

        empty.style.display =
            "flex";


        const h3 =
            empty.querySelector("h3");


        const p =
            empty.querySelector("p");


        if(h3){

            h3.textContent =
                heading;

        }


        if(p){

            p.textContent =
                message;

        }

    }


    if(table){

        table.style.display =
            "none";

    }

}


function hideTodayEmpty(){

    const empty =
        document.getElementById(
            "todayAppointmentsEmpty"
        );


    if(empty){

        empty.style.display =
            "none";

    }

}


function showHistoryFutureEmpty(){

    const empty =
        document.getElementById(
            "historyFutureAppointmentsEmpty"
        );


    const wrapper =
        document.getElementById(
            "historyFutureAppointmentsTableWrapper"
        );


    if(empty){

        empty.style.display =
            "flex";

    }


    if(wrapper){

        wrapper.style.display =
            "none";

    }

}


function hideHistoryFutureEmpty(){

    const empty =
        document.getElementById(
            "historyFutureAppointmentsEmpty"
        );


    if(empty){

        empty.style.display =
            "none";

    }

}


/* ==========================================================
                    STATUS MESSAGE
========================================================== */

function updateHospitalStatus(
    message
){

    const status =
        document.getElementById(
            "appointmentsHospitalStatus"
        );


    if(!status){

        return;

    }


    status.innerHTML = `

        <i class="fa-solid fa-circle-info"></i>

        ${escapeAppointmentHtml(
            message
        )}

    `;

}


/* ==========================================================
                    TOAST
========================================================== */

function showAppointmentToast(
    message,
    type = "success"
){

    const toast =
        document.getElementById(
            "appointmentsToast"
        );


    const text =
        document.getElementById(
            "appointmentsToastText"
        );


    const icon =
        document.getElementById(
            "appointmentsToastIcon"
        );


    if(!toast || !text){

        return;

    }


    text.textContent =
        message;


    if(icon){

        icon.className =
            type === "error"
                ? "fa-solid fa-circle-exclamation"
                : "fa-solid fa-circle-check";

    }


    toast.classList.add(
        "show"
    );


    clearTimeout(
        window.appointmentsToastTimer
    );


    window.appointmentsToastTimer =
        setTimeout(
            function(){

                toast.classList.remove(
                    "show"
                );

            },
            3000
        );

}


/* ==========================================================
                    DATE HELPERS
========================================================== */

function setTodayDate(){

    const element =
        document.getElementById(
            "appointmentsTodayDate"
        );


    if(element){

        element.textContent =
            new Date().toLocaleDateString(
                "en-IN",
                {
                    day: "2-digit",
                    month: "short",
                    year: "numeric"
                }
            );

    }

}


function getLocalDateString(
    date = new Date()
){

    const year =
        date.getFullYear();


    const month =
        String(
            date.getMonth() + 1
        ).padStart(
            2,
            "0"
        );


    const day =
        String(
            date.getDate()
        ).padStart(
            2,
            "0"
        );


    return (
        year +
        "-" +
        month +
        "-" +
        day
    );

}


function getDemoDateOffset(
    offset
){

    const date =
        new Date();


    date.setDate(
        date.getDate() +
        offset
    );


    return getLocalDateString(
        date
    );

}


/*
Create a demo visited timestamp
a specified number of minutes ago.
*/

function getDemoVisitedTime(
    minutesAgo
){

    const date =
        new Date(
            Date.now() -
            (
                minutesAgo *
                60 *
                1000
            )
        );


    return date.toISOString();

}


function parseLocalDate(
    value
){

    const parts =
        String(value).split("-");


    if(parts.length !== 3){

        return new Date(
            value
        );

    }


    return new Date(
        Number(parts[0]),
        Number(parts[1]) - 1,
        Number(parts[2])
    );

}


function formatAppointmentDate(
    value
){

    const date =
        parseLocalDate(
            value
        );


    if(
        Number.isNaN(
            date.getTime()
        )
    ){

        return "—";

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

/* ==========================================================
        APPOINTMENT DATE STATUS
========================================================== */

function getAppointmentDateStatus(
    dateString
){

    if(!dateString){

        return {

            className: "past",

            label: "Past",

            icon: "fa-clock"

        };

    }


    const appointmentDate =
        parseLocalDate(
            dateString
        );


    const today =
        parseLocalDate(
            getLocalDateString()
        );


    /* ======================================================
                        PAST
    ====================================================== */

    if(
        appointmentDate <
        today
    ){

        return {

            className: "past",

            label: "Past",

            icon: "fa-clock"

        };

    }


    /* ======================================================
                        TODAY
    ====================================================== */

    if(
        appointmentDate.getTime() ===
        today.getTime()
    ){

        return {

            className: "today",

            label: "Today",

            icon: "fa-calendar-day"

        };

    }


    /* ======================================================
                        FUTURE
    ====================================================== */

    return {

        className: "future",

        label: "Upcoming",

        icon: "fa-calendar-plus"

    };

}

/* ==========================================================
                    SORTING
========================================================== */

function sortByAppointmentTime(
    a,
    b
){

    return getTimeInMinutes(
        a.appointment_time
    ) -
    getTimeInMinutes(
        b.appointment_time
    );

}


function sortByAppointmentDate(
    a,
    b
){

    const dateA =
        parseLocalDate(
            a.appointment_date
        );


    const dateB =
        parseLocalDate(
            b.appointment_date
        );


    const difference =
        dateA - dateB;


    if(difference !== 0){

        return difference;

    }


    return sortByAppointmentTime(
        a,
        b
    );

}


function getTimeInMinutes(
    time
){

    if(!time){

        return 0;

    }


    const match =
        String(time).match(
            /(\d{1,2}):(\d{2})/
        );


    if(!match){

        return 0;

    }


    return (
        Number(match[1]) *
        60
    ) +
    Number(match[2]);

}


/* ==========================================================
                    PATIENT INITIALS
========================================================== */

function getPatientInitials(
    name
){

    if(!name){

        return "P";

    }


    const words =
        String(name)
            .trim()
            .split(/\s+/);


    if(words.length === 1){

        return words[0]
            .substring(0, 2)
            .toUpperCase();

    }


    return (
        words[0][0] +
        words[1][0]
    ).toUpperCase();

}


/* ==========================================================
                    HTML ESCAPE
========================================================== */

function escapeAppointmentHtml(
    value
){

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