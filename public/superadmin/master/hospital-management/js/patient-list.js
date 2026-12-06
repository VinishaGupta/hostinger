
/* =========================================
   PATIENT LIST
========================================= */

/*
 * FRONTEND DEMO:
 * Generates 100 fictional patient records.
 *
 * Only patients with status "Visited" are shown.
 *
 * BACKEND INTEGRATION:
 * GET /api/hospital-management/patient-list
 *
 * Expected future API response:
 * {
 *   "patients": [
 *     {
 *       "name": "Aarav Sharma",
 *       "patient_id": "PAT1001",
 *       "appointment_date": "2026-10-08",
 *       "slot": "Slot 1",
 *       "appointment_time": "09:00 AM - 09:15 AM",
 *       "contact": "9000000101",
 *       "status": "Visited"
 *     }
 *   ]
 * }
 */

// const PL_SAMPLE_NAMES = [
//     "Aarav Sharma",
//     "Ananya Patil",
//     "Rohan Deshmukh",
//     "Priya Kulkarni",
//     "Aditya Joshi",
//     "Sneha Pawar",
//     "Rahul Shinde",
//     "Pooja More",
//     "Siddharth Jadhav",
//     "Neha Chavan",
//     "Omkar Gaikwad",
//     "Isha Thakur",
//     "Kunal Wankhede",
//     "Aditi Bhosale",
//     "Saurabh Kale",
//     "Riya Mahajan",
//     "Akash Ingle",
//     "Meera Suryawanshi",
//     "Nikhil Patil",
//     "Kavya Desai",
//     "Atharva Nair",
//     "Sakshi Gupta",
//     "Pranav Mishra",
//     "Tanvi Shah",
//     "Harsh Vaidya",
//     "Shreya Pawar",
//     "Yash Malhotra",
//     "Anushka Verma",
//     "Abhishek Rathod",
//     "Pallavi Kadam",
//     "Manav Agrawal",
//     "Swati Tripathi",
//     "Chinmay Joshi",
//     "Komal Soni",
//     "Vivek Yadav",
//     "Nikita More",
//     "Tushar Bhagat",
//     "Divya Deshmukh",
//     "Sanket Kharat",
//     "Mrunal Patil",
//     "Pratik Borkar",
//     "Vaishnavi Kale",
//     "Ritesh Pawar",
//     "Priti Shinde",
//     "Nitin Choudhari",
//     "Sonal Wagh",
//     "Akshay Gawande",
//     "Amruta Jadhav",
//     "Swapnil Rathod",
//     "Manasi Kulkarni",
//     "Gaurav Sharma",
//     "Rutuja Desai",
//     "Abhijeet More",
//     "Simran Kaur",
//     "Deepak Verma",
//     "Poonam Gupta",
//     "Mayur Patil",
//     "Ashwini Pawar",
//     "Sanket Joshi",
//     "Tejaswini Shinde",
//     "Ravindra Kale",
//     "Srushti Bhosale",
//     "Aniket Gaikwad",
//     "Bhakti Mahajan",
//     "Prasad Chavan",
//     "Kiran Thakur",
//     "Rohit Mishra",
//     "Mitali Shah",
//     "Dhananjay Jadhav",
//     "Payal Nair",
//     "Nilesh Wankhede",
//     "Aishwarya More",
//     "Vishal Pawar",
//     "Prajakta Patil",
//     "Sameer Deshmukh",
//     "Shweta Joshi",
//     "Darshan Kale",
//     "Monika Gaikwad",
//     "Sagar Chavan",
//     "Nandini Sharma",
//     "Abhay Kulkarni",
//     "Rashmi Desai",
//     "Chetan Shinde",
//     "Janvi Pawar",
//     "Mahesh Patil",
//     "Dipali More",
//     "Parth Joshi",
//     "Sakina Shaikh",
//     "Ramesh Yadav",
//     "Anjali Gupta",
//     "Vikas Rathod",
//     "Sanjana Kale",
//     "Kartik Bhosale",
//     "Rekha Pawar",
//     "Shubham Jadhav",
//     "Madhuri Patil",
//     "Niraj Deshmukh",
//     "Trupti Chavan",
//     "Akshata Joshi"
// ];


// /* =========================================
//   GENERATE 100 DEMO PATIENTS
// ========================================= */

// const PL_SAMPLE_PATIENTS = PL_SAMPLE_NAMES.map(
//     function (name, index) {

//         const patientNumber = index + 1;

//         /*
//          * Use recent dates for the demo.
//          * Dates are calculated relative to today.
//          */
//         const appointmentDate = new Date();

//         appointmentDate.setHours(0, 0, 0, 0);

//         appointmentDate.setDate(
//             appointmentDate.getDate() -
//             ((index % 90) + 1)
//         );

//         const year = appointmentDate.getFullYear();

//         const month = String(
//             appointmentDate.getMonth() + 1
//         ).padStart(2, "0");

//         const day = String(
//             appointmentDate.getDate()
//         ).padStart(2, "0");


//         /*
//          * Four repeating appointment slots.
//          */
//         const slotNumber = (index % 4) + 1;

//         const startMinutes =
//             (9 * 60) + ((slotNumber - 1) * 15);

//         const endMinutes = startMinutes + 15;


//         function formatTime(totalMinutes) {

//             const hours24 = Math.floor(
//                 totalMinutes / 60
//             );

//             const minutes = totalMinutes % 60;

//             const period =
//                 hours24 >= 12 ? "PM" : "AM";

//             const hours12 =
//                 hours24 % 12 || 12;

//             return (
//                 String(hours12).padStart(2, "0") +
//                 ":" +
//                 String(minutes).padStart(2, "0") +
//                 " " +
//                 period
//             );
//         }


//         return {
//             name: name,

//             patientId:
//                 "PAT" + String(1001 + index),

//             appointmentDate:
//                 `${year}-${month}-${day}`,

//             slot:
//                 "Slot " + slotNumber,

//             appointmentTime:
//                 formatTime(startMinutes) +
//                 " - " +
//                 formatTime(endMinutes),

//             /*
//              * Fictional demo contact numbers only.
//              */
//             contact:
//                 "9000000" +
//                 String(101 + index).padStart(3, "0"),

//             status: "Visited"
//         };
//     }
// );


/* =========================================
   INITIALIZE PATIENT LIST
========================================= */


async function initializePatientList() {
    const page = document.getElementById("patientListPage");

    if (!page || page.dataset.initialized === "true") {
        return;
    }

    page.dataset.initialized = "true";

    const searchInput = page.querySelector("#plSearchInput");
    const tableBody = page.querySelector("#plPatientTableBody");
    const countElement = page.querySelector("#plPatientCount");

    if (!searchInput || !tableBody || !countElement) {
        console.error("Patient List elements not found.");
        return;
    }

    let patients = [];

    function formatDate(value) {
        if (!value) return "—";

        const parts = value.split("-");
        if (parts.length !== 3) return value;

        return new Intl.DateTimeFormat("en-IN", {
            day: "2-digit",
            month: "short",
            year: "numeric"
        }).format(new Date(
            Number(parts[0]),
            Number(parts[1]) - 1,
            Number(parts[2])
        ));
    }

    function formatStatus(status) {
        const labels = {
            booked: "Booked",
            visited: "Visited",
            absent: "Absent",
            cancelled: "Cancelled"
        };

        return labels[String(status || "").toLowerCase()] || status || "—";
    }

    function addCell(row, value) {
        const cell = document.createElement("td");
        cell.textContent =
            value === null || value === undefined || value === ""
                ? "—"
                : String(value);

        row.appendChild(cell);
    }

    function renderPatients() {
        const search = searchInput.value.trim().toLowerCase();

        const filtered = patients.filter(patient => {
            const name = String(patient.patient_name || "").toLowerCase();
            const id = String(patient.patient_id ?? "").toLowerCase();

            return name.includes(search) || id.includes(search);
        });

        tableBody.replaceChildren();

        countElement.textContent =
            `${filtered.length} ${filtered.length === 1 ? "patient" : "patients"}`;

        if (filtered.length === 0) {
            const row = document.createElement("tr");
            const cell = document.createElement("td");

            cell.colSpan = 7;
            cell.className = "pl-loading";
            cell.textContent = search
                ? "No matching appointments found."
                : "No appointments found for this doctor.";

            row.appendChild(cell);
            tableBody.appendChild(row);
            return;
        }

        const fragment = document.createDocumentFragment();

        filtered.forEach(patient => {
            const row = document.createElement("tr");

            addCell(row, patient.patient_name);
            addCell(row, patient.patient_id);
            addCell(row, formatDate(patient.appointment_date));
            addCell(row, patient.slot);
            addCell(row, patient.appointment_time);
            addCell(row, patient.contact);

            const statusCell = document.createElement("td");
            const badge = document.createElement("span");
            const status = String(patient.status || "").toLowerCase();

            badge.className = "pl-status";

            if (status === "visited") {
                badge.classList.add("visited");
            } else {
                badge.classList.add("booked");
            }

            badge.textContent = formatStatus(status);
            statusCell.appendChild(badge);
            row.appendChild(statusCell);

            fragment.appendChild(row);
        });

        tableBody.appendChild(fragment);
    }

    async function loadPatients() {
        tableBody.innerHTML =
            '<tr><td colspan="7" class="pl-loading">Loading appointments...</td></tr>';

        try {
            const response = await fetch("api/patient-list.php", {
                method: "GET",
                credentials: "same-origin",
                cache: "no-store"
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Unable to load appointments.");
            }

            patients = Array.isArray(result.patients)
                ? result.patients
                : [];

            renderPatients();

        } catch (error) {
            console.error("Patient List load error:", error);

            tableBody.innerHTML =
                '<tr><td colspan="7" class="pl-loading">Unable to load appointments. Please refresh the page.</td></tr>';

            countElement.textContent = "0 patients";
        }
    }

    searchInput.addEventListener("input", renderPatients);

    await loadPatients();
}


    /* =========================================
       HELPERS
    ========================================= */

//     function formatAppointmentDate(dateString) {

//         const parts = dateString.split("-");

//         const date = new Date(
//             Number(parts[0]),
//             Number(parts[1]) - 1,
//             Number(parts[2])
//         );

//         return new Intl.DateTimeFormat(
//             "en-IN",
//             {
//                 day: "2-digit",
//                 month: "short",
//                 year: "numeric"
//             }
//         ).format(date);
//     }


//     function createCell(value) {

//         const cell = document.createElement("td");

//         cell.textContent =
//             value === null ||
//             value === undefined ||
//             value === ""
//                 ? "—"
//                 : String(value);

//         return cell;
//     }


//     /* =========================================
//       RENDER PATIENT TABLE
//     ========================================= */

//     function renderPatients() {

//         const searchTerm =
//             searchInput.value.trim().toLowerCase();


//         /*
//          * Show only Visited patients.
//          */
//         const visitedPatients =
//             PL_SAMPLE_PATIENTS.filter(
//                 function (patient) {

//                     return (
//                         String(patient.status)
//                             .trim()
//                             .toLowerCase() === "visited"
//                     );
//                 }
//             );


//         /*
//          * Search by patient name or patient ID.
//          */
//         const filteredPatients =
//             visitedPatients.filter(
//                 function (patient) {

//                     const name =
//                         String(patient.name || "")
//                             .toLowerCase();

//                     const patientId =
//                         String(patient.patientId || "")
//                             .toLowerCase();

//                     return (
//                         name.includes(searchTerm) ||
//                         patientId.includes(searchTerm)
//                     );
//                 }
//             );


//         tableBody.replaceChildren();


//         /* Update patient count */

//         countElement.textContent =
//             filteredPatients.length +
//             (
//                 filteredPatients.length === 1
//                     ? " patient"
//                     : " patients"
//             );


//         /* Empty search result */

//         if (filteredPatients.length === 0) {

//             const row =
//                 document.createElement("tr");

//             const cell =
//                 document.createElement("td");

//             cell.colSpan = 7;

//             cell.className = "pl-loading";

//             cell.textContent =
//                 "No visited patients found.";

//             row.appendChild(cell);

//             tableBody.appendChild(row);

//             return;
//         }


//         /* Create table rows */

//         const fragment =
//             document.createDocumentFragment();


//         filteredPatients.forEach(
//             function (patient) {

//                 const row =
//                     document.createElement("tr");


//                 row.appendChild(
//                     createCell(patient.name)
//                 );

//                 row.appendChild(
//                     createCell(patient.patientId)
//                 );

//                 row.appendChild(
//                     createCell(
//                         formatAppointmentDate(
//                             patient.appointmentDate
//                         )
//                     )
//                 );

//                 row.appendChild(
//                     createCell(patient.slot)
//                 );

//                 row.appendChild(
//                     createCell(patient.appointmentTime)
//                 );

//                 row.appendChild(
//                     createCell(patient.contact)
//                 );


//                 /* Visited status */

//                 const statusCell =
//                     document.createElement("td");

//                 const statusBadge =
//                     document.createElement("span");

//                 statusBadge.className =
//                     "pl-status visited";


//                 const statusIcon =
//                     document.createElement("i");

//                 statusIcon.className =
//                     "fa-solid fa-circle-check";

//                 statusIcon.setAttribute(
//                     "aria-hidden",
//                     "true"
//                 );


//                 const statusText =
//                     document.createElement("span");

//                 statusText.textContent = "Visited";


//                 statusBadge.append(
//                     statusIcon,
//                     statusText
//                 );

//                 statusCell.appendChild(statusBadge);

//                 row.appendChild(statusCell);


//                 fragment.appendChild(row);
//             }
//         );


//         tableBody.appendChild(fragment);
//     }


//     /* =========================================
//       SEARCH EVENT
//     ========================================= */

//     searchInput.addEventListener(
//         "input",
//         renderPatients
//     );


//     /* =========================================
//       INITIAL RENDER
//     ========================================= */

//     renderPatients();
// }