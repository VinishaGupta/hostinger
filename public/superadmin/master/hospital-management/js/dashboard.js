/* ==========================================================
            HOSPITAL MANAGEMENT DASHBOARD
            MAIN DASHBOARD JAVASCRIPT
========================================================== */


/* ==========================================================
                    VARIABLES
========================================================== */

const hmContent =
    document.getElementById("hmContent");

const scheduleMenuButton =
    document.getElementById("scheduleMenuButton");

const scheduleSubmenu =
    document.getElementById("scheduleSubmenu");

const pageTitle =
    document.getElementById("pageTitle");

const pageDescription =
    document.getElementById("pageDescription");

const pageKicker =
    document.getElementById("pageKicker");

const loggedInDoctorChoiceId = "DEMO-DOCTOR-CHOICE-ID";


/* ==========================================================
                    SECTION INFORMATION
========================================================== */

const sectionInformation = {

    appointments: {

        title: "Appointments",

        kicker: "DOCTOR DASHBOARD",

        description:
            "View and manage appointments received from patients."

    },


    "weekly-timings": {

        title: "Weekly Timings",

        kicker: "SCHEDULE MANAGEMENT",

        description:
            "Manage your recurring OPD timings for registered hospitals."

    },


    "leave-records": {

        title: "Leave Records",

        kicker: "SCHEDULE MANAGEMENT",

        description:
            "Manage temporary date-specific OPD leave and exceptions."

    },


    "special-occurrence": {

        title: "Special Occurrence",

        kicker: "SCHEDULE MANAGEMENT",

        description:
            "Manage one-time special hospital visits and OPD occurrences."

    },

    "allotted-to": {

        title: "Allotted To",

        kicker: "SCHEDULE MANAGEMENT",
        
        description:
        "Manage which hospital receptionists and staff can access your schedule."
    },

    "opd-fees": {

        title: "OPD Fees",

        kicker: "OPD FEES MANAGEMENT",  

        description:
            "Manage your OPD fees for different hospitals and services."

    },

    "mr-schedule": {

        title: "MR Schedule",

        kicker: "MR SCHEDULE MANAGEMENT",

        description:
            "Manage your schedule for Medical Representatives (MRs) and their visits."

    },
    
        /* ======================================================
                        SPECIALIZATION
        ====================================================== */

        "specialization": {

            title: "Specialization",

            kicker: "DOCTOR PROFESSIONAL INFORMATION",

            description:
                "Manage your medical specializations and areas of expertise."

        },


    /* ======================================================
                    DOCTOR PROFILE
    ======================================================= */

    "doctor-profile": {

        title: "My Profile",

        kicker: "DOCTOR PROFILE",

        description:
            "View your personal, professional and qualification information."

    },

        "booking-duration": {
        title: "Booking Duration",
        kicker: "SCHEDULE MANAGEMENT",
        description:
            "Configure the duration of patient appointment bookings."
    },

    "patient-list": {
        title: "Patient List",
        kicker: "PATIENT MANAGEMENT",
        description:
            "View and manage patients registered for your appointments."
    }

};


/* ==========================================================
                    LOAD DEFAULT SECTION
========================================================== */

// document.addEventListener(
//     "DOMContentLoaded",
//     function(){

//         updateCurrentDate();

//         loadSection("appointments");

//     }
// );

document.addEventListener(
    "DOMContentLoaded",
    function(){

        console.log("DASHBOARD JS LOADED");

        updateCurrentDate();

        // Fetch logged-in doctor's name
        loadSidebarDoctorName();

        console.log("Loading appointments...");

        loadSection("appointments");

    }
);


// ==========================================
// FETCH LOGGED-IN DOCTOR NAME FOR SIDEBAR
// ==========================================

async function loadSidebarDoctorName() {

    const nameElement = document.getElementById(
        "sidebarDoctorName"
    );

    if (!nameElement) return;

    try {

        const response = await fetch(
            '/master/api/doctor-my-profile.php',
            {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                },
                cache: 'no-store'
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || 'Unable to fetch doctor name'
            );
        }

        const profile = result.data.profile || {};

        const firstName = profile.first_name || '';

        if (firstName.trim() !== '') {

            nameElement.textContent = 'Dr. ' + firstName.trim();

        } else {

            nameElement.textContent = 'Doctor';

        }

    } catch (error) {

        console.error(
            'Sidebar doctor name error:',
            error
        );

        nameElement.textContent = 'Doctor';

    }

}

/* ==========================================================
                    LOAD SECTION
========================================================== */

function loadSection(section){

    const information =
        sectionInformation[section];


    if(!information){

        console.error(
            "Section information not found:",
            section
        );

        return;

    }


    /* ======================================================
                        UPDATE HEADER
    ======================================================= */

    pageTitle.innerText =
        information.title;


    pageKicker.innerText =
        information.kicker;


    pageDescription.innerText =
        information.description;


    /* ======================================================
                        LOADING STATE
    ======================================================= */

    hmContent.innerHTML = `

        <div class="hm-section-loader">

            <div class="hm-loader-spinner"></div>

            <span>
                Loading ${information.title}...
            </span>

        </div>

    `;


    /* ======================================================
                        FETCH SECTION
    ======================================================= */

    fetch(
        "sections/" + section + ".php"
    )

    .then(response => {

        if(!response.ok){

            throw new Error(
                "Unable to load section."
            );

        }

        return response.text();

    })

    .then(html => {

        hmContent.innerHTML = html;


        /* ================================================
                    UPDATE ACTIVE NAVIGATION
        ================================================= */

        setActiveNavigation(section);


        /* ================================================
                    INITIALIZE SECTION
        ================================================= */

        initializeSection(section);

    })

    .catch(error => {

        console.error(
            "Section loading error:",
            error
        );


        hmContent.innerHTML = `

            <div class="hm-card hm-error-card">

                <div class="hm-error-icon">

                    <i class="fa-solid fa-triangle-exclamation"></i>

                </div>

                <h2>
                    Unable to load this section
                </h2>

                <p>
                    Please try again.
                </p>

                <button
                    type="button"
                    class="hm-button hm-button-primary"
                    onclick="loadSection('${section}')"
                >

                    Try Again

                </button>

            </div>

        `;

    });

}


/* ==========================================================
                    ACTIVE NAVIGATION
========================================================== */

function setActiveNavigation(section){

    document
        .querySelectorAll(".hm-nav-item")
        .forEach(item => {

            item.classList.remove("active");

        });


    document
        .querySelectorAll(".hm-submenu-item")
        .forEach(item => {

            item.classList.remove("active");

        });


    if(section === "appointments"){

        const appointments =
            document.querySelector(
                '[data-section="appointments"]'
            );

        if(appointments){

            appointments.classList.add("active");

        }

    }

    else{

        const submenuItem =
            document.querySelector(
                `.hm-submenu-item[data-section="${section}"]`
            );

        if(submenuItem){

            submenuItem.classList.add("active");

        }


        scheduleMenuButton.classList.add("open");

        scheduleSubmenu.classList.add("show");

    }

}


/* ==========================================================
                    SCHEDULE MENU
========================================================== */

scheduleMenuButton.addEventListener(
    "click",
    function(){

        const isOpen =
            scheduleSubmenu.classList.contains("show");


        if(isOpen){

            scheduleSubmenu.classList.remove("show");

            scheduleMenuButton.classList.remove("open");

        }

        else{

            scheduleSubmenu.classList.add("show");

            scheduleMenuButton.classList.add("open");

        }

    }
);


/* ==========================================================
                    NAVIGATION CLICKS
========================================================== */


/* ==========================================================
             DIRECT SIDEBAR NAVIGATION
========================================================== */

document.querySelectorAll("[data-section]").forEach(function(navItem) {

    navItem.addEventListener("click", function(event) {

        event.preventDefault();

        const section = this.dataset.section;

        console.log("Sidebar clicked:", section);

        if (section && typeof loadSection === "function") {
            loadSection(section);
        }

    });

});



/* ==========================================================
                    INITIALIZE SECTION
========================================================== */



function initializeSection(section){


    if(
        section === "appointments" &&
        typeof initializeAppointments === "function"
    ){
        initializeAppointments();
    }


    /*
    ======================================================
                    DOCTOR PROFILE
    ======================================================
    */

    if(
        section === "doctor-profile" &&
        typeof initDoctorProfile === "function"
    ){

        initDoctorProfile();

    }


    /*
    ======================================================
                    WEEKLY TIMINGS
    ======================================================
    */

    if(
        section === "weekly-timings" &&
        typeof initWeeklyTimings === "function"
    ){

        initWeeklyTimings();

    }


    /*
    ======================================================
                    LEAVE RECORDS
    ======================================================
    */

  if(
    section === "leave-records" &&
    typeof initializeLeaveRecords === "function"
){

    initializeLeaveRecords();

}


    /*
    ======================================================
                SPECIAL OCCURRENCE
    ======================================================
    */

        if(
            section === "special-occurrence" &&
            typeof initializeSpecialOccurrence === "function"
        ){

            initializeSpecialOccurrence();

        }
        /*
    ======================================================
                Allotted To
    ======================================================
    */

        if(
        section === "allotted-to" &&
        typeof initializeAllottedTo === "function"
    ){
        initializeAllottedTo();
    }
    /*
    ======================================================
                Opd Fees
    ======================================================
    */

    if(
        section === "opd-fees" &&
        typeof initializeOpdFees === "function"
    ){
        initializeOpdFees();

    }
    /*
    ======================================================
                MR Schedule
    ======================================================
    */

    if(
        section === "mr-schedule" &&
        typeof initializeMrSchedule === "function"
    ){
        initializeMrSchedule();
    }

    if (
        section === "booking-duration" &&
        typeof initializeBookingDuration === "function"
    ) {
        initializeBookingDuration();
        console.log(
    "Booking Duration registered:",
    Boolean(sectionInformation["booking-duration"])
);


    }

    if (
        section === "patient-list" &&
        typeof initializePatientList === "function"
    ) {
        initializePatientList();
        console.log(
    "Patient List registered:",
    Boolean(sectionInformation["patient-list"])
);

    }
        /*
    ======================================================
                    SPECIALIZATION
    ======================================================
    */

    if (
        section === "specialization" &&
        typeof initializeSpecialization === "function"
    ) {
        initializeSpecialization();
    }

}

/* ==========================================================
                    CURRENT DATE
========================================================== */

function updateCurrentDate(){

    const dateElement =
        document.getElementById(
            "currentDate"
        );


    if(!dateElement){

        return;

    }


    const now =
        new Date();


    dateElement.innerText =
        now.toLocaleDateString(
            "en-IN",
            {
                day:"2-digit",
                month:"short",
                year:"numeric"
            }
        );

}


/* ==========================================================
                    LOGOUT
========================================================== */


/* ==========================================================
                    LOGOUT
========================================================== */

const logoutButton = document.getElementById("logoutButton");

if (logoutButton) {
    logoutButton.addEventListener("click", async function () {
        const confirmed = confirm("Are you sure you want to logout?");

        if (!confirmed) {
            return;
        }

        logoutButton.disabled = true;

        try {
            const response = await fetch(
                "../../api/doctor-logout.php",
                {
                    method: "POST",
                    credentials: "include",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({})
                }
            );

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Logout failed.");
            }

            window.location.href = "../index.php";

        } catch (error) {
            console.error("Doctor logout error:", error);
            alert("Unable to log out. Please try again.");
            logoutButton.disabled = false;
        }
    });
}

/* ==========================================================
                    DOCTOR PROFILE BUTTON
========================================================== */

const doctorProfileButton =
    document.getElementById(
        "doctorProfileButton"
    );


if(doctorProfileButton){

    doctorProfileButton.addEventListener(
        "click",
        function(){

            loadSection("doctor-profile");

        }
    );

}
/* ==========================================================
            SIDEBAR DOCTOR PROFILE
========================================================== */

const sidebarDoctorProfileButton =
    document.getElementById(
        "sidebarDoctorProfileButton"
    );


if(sidebarDoctorProfileButton){

    sidebarDoctorProfileButton.addEventListener(
        "click",
        function(){

            loadSection("doctor-profile");

        }
    );

}