
/* ============================================================
   ADD STAFF MODULE
   Frontend demo version with backend integration placeholders

   PURPOSE:
   1. Search staff using Staff Choice ID.
   2. Display the searched staff profile.
   3. Add the selected staff to the hospital.
   4. Show success/error popup.

   IMPORTANT:
   This section does NOT display an added staff list.
   Staff List will be handled in a separate section.
============================================================ */


/* ============================================================
   CONFIGURATION
============================================================ */

const STAFF_DEMO_MODE = false;

const STAFF_API = {
    search: "api/doctors/search.php",
    save: "api/staff/save.php"
};

let currentStaff = null;


/* ============================================================
   DUMMY STAFF RECORDS
   Used only for frontend testing.
============================================================ */

const DEMO_STAFF_RECORDS = {

    "STF1001": {
        choice_id: "STF1001",
        first_name: "Rahul",
        middle_name: "Suresh",
        last_name: "Patil",
        full_name: "Rahul Suresh Patil",
        gender: "Male",
        dob: "1995-05-14",
        mobile: "9876543210",
        email: "rahul.patil@example.com",
        aadhaar: "123456789012",
        languages: ["English", "Hindi", "Marathi"],
        address: "Civil Lines, Nagpur, Maharashtra - 440001",
        category: "Medical Staff",
        designation: "Nursing Officer",
        department: "General Ward",

        documents: [
            {
                name: "PAN Card",
                number: "ABCDE1234F",
                category: "PAN",
                image: ""
            },
            {
                name: "Driving License",
                number: "MH3120200012345",
                category: "Driving License",
                image: ""
            }
        ],

        qualifications: [
            {
                name: "B.Sc. Nursing",
                details: "Government Nursing College • 2018"
            },
            {
                name: "First Aid Certification",
                details: "Certified Training Program • 2019"
            }
        ],

        certificates: [
            {
                name: "Nursing Registration Certificate"
            },
            {
                name: "Basic Life Support Certificate"
            }
        ],

        experience: [
            {
                description: "Staff Nurse - City Hospital",
                location: "Nagpur, Maharashtra",
                from: "2020",
                to: "2023"
            },
            {
                description: "Nursing Officer - Care Hospital",
                location: "Nagpur, Maharashtra",
                from: "2023",
                to: "Present"
            }
        ]
    },


    "STF1002": {
        choice_id: "STF1002",
        first_name: "Priya",
        middle_name: "Anil",
        last_name: "Sharma",
        full_name: "Priya Anil Sharma",
        gender: "Female",
        dob: "1998-09-21",
        mobile: "9876501234",
        email: "priya.sharma@example.com",
        aadhaar: "987654321098",
        languages: ["English", "Hindi"],
        address: "Dharampeth, Nagpur, Maharashtra - 440010",
        category: "Administrative Staff",
        designation: "Receptionist",
        department: "Front Office",

        documents: [
            {
                name: "PAN Card",
                number: "FGHIJ5678K",
                category: "PAN",
                image: ""
            }
        ],

        qualifications: [
            {
                name: "Bachelor of Commerce",
                details: "Nagpur University • 2020"
            }
        ],

        certificates: [
            {
                name: "Computer Fundamentals Certificate"
            }
        ],

        experience: [
            {
                description: "Front Desk Executive - Health Clinic",
                location: "Nagpur, Maharashtra",
                from: "2021",
                to: "2024"
            }
        ]
    },


    "STF1003": {
        choice_id: "STF1003",
        first_name: "Amit",
        middle_name: "",
        last_name: "Deshmukh",
        full_name: "Amit Deshmukh",
        gender: "Male",
        dob: "1992-02-10",
        mobile: "9988776655",
        email: "amit.deshmukh@example.com",
        aadhaar: "456789123012",
        languages: ["Marathi", "Hindi"],
        address: "Manish Nagar, Nagpur, Maharashtra - 440015",
        category: "Technical Staff",
        designation: "Laboratory Technician",
        department: "Pathology",

        documents: [],

        qualifications: [
            {
                name: "Diploma in Medical Laboratory Technology",
                details: "Medical College • 2015"
            }
        ],

        certificates: [
            {
                name: "Laboratory Technician Registration"
            }
        ],

        experience: [
            {
                description: "Lab Technician - Diagnostic Centre",
                location: "Nagpur, Maharashtra",
                from: "2016",
                to: "2022"
            }
        ]
    }

};


/* ============================================================
   INITIALIZATION
============================================================ */

function initializeAddStaff() {

    console.log("Add Staff Section Initialized");

    currentStaff = null;

    const profile = document.getElementById("staffProfile");

    if (profile) {
        profile.style.display = "none";
    }

    const input = document.getElementById("staffChoiceId");

    if (input) {
        input.value = "";
    }

}


/* ============================================================
   SEARCH STAFF
============================================================ */

async function searchStaff(choiceId) {

    const searchedChoiceId = String(choiceId || "").trim();

    if (!searchedChoiceId) {

        currentStaff = null;

        const profile = document.getElementById("staffProfile");

        if (profile) {
            profile.style.display = "none";
        }

        showStaffSearchStatus(
            "Please enter a Staff Choice ID.",
            "error"
        );

        return;
    }

    const searchButton = document.getElementById("searchStaffBtn");

    if (searchButton) {
        searchButton.disabled = true;
    }

    currentStaff = null;

    const profile = document.getElementById("staffProfile");

    if (profile) {
        profile.style.display = "none";
    }

    showStaffSearchStatus(
        "Searching for staff records...",
        "loading"
    );

    try {

        let staff = null;

        if (STAFF_DEMO_MODE) {

            await new Promise(resolve => setTimeout(resolve, 350));

            staff = DEMO_STAFF_RECORDS[
                searchedChoiceId.toUpperCase()
            ];

            if (!staff) {

                throw new Error(
                    "No demo staff record found. Try STF1001, STF1002 or STF1003."
                );

            }

        } else {

            const apiUrl = new URL(
                STAFF_API.search,
                window.location.href
            );

            apiUrl.searchParams.set(
                "choice_id",
                searchedChoiceId
            );

            const response = await fetch(apiUrl, {
                method: "GET",
                headers: {
                    "Accept": "application/json"
                },
                credentials: "same-origin",
                cache: "no-store"
            });

            const result = await response.json();

            if (!response.ok || result.success !== true) {

                throw new Error(
                    result.message || "Unable to find staff records."
                );

            }

            staff = mapStaffApiResponse(result.data);

        }

        if (!staff || !staff.choice_id) {

            throw new Error("Invalid staff profile received.");

        }

        currentStaff = staff;

        populateStaffProfile(staff);

        if (profile) {

            profile.style.display = "block";

            profile.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });

        }

        showStaffSearchStatus(
            "Staff record found. Profile information loaded successfully.",
            "success"
        );

    } catch (error) {

        console.error("Staff search error:", error);

        currentStaff = null;

        if (profile) {
            profile.style.display = "none";
        }

        showStaffSearchStatus(
            error.message || "Unable to search staff.",
            "error"
        );

    } finally {

        if (searchButton) {
            searchButton.disabled = false;
        }

    }

}


/* ============================================================
   API RESPONSE MAPPING
   Adjust when backend response is finalized.
============================================================ */



function mapStaffApiResponse(data) {

    const user = data?.user || {};
    const profile = data?.profile || {};
    const related = data?.related || {};
    
    
    const addressRecord =
    (related.user_addressinfo || [])[0] || {};

const addressParts = [
    addressRecord.current_address,
    addressRecord.address_line1,
    addressRecord.address_line_1,
    addressRecord.address,
    addressRecord.street,
    addressRecord.city,
    addressRecord.district,
    addressRecord.state,
    addressRecord.pincode || addressRecord.pin_code
].filter(Boolean);

const fetchedAddress =
    addressRecord.full_address ||
    addressRecord.complete_address ||
    addressParts.join(", ") ||
    profile.main_address ||
    user.per_address ||
    "";

    // Use the same mapping logic as Add Doctor.
    const mergedUser = {
        ...user,

        user_fname: profile.first_name || user.user_fname || "",
        user_mname: profile.middle_name || user.user_mname || "",
        user_lname: profile.last_name || user.user_lname || "",

        user_gender: profile.gender || user.user_gender || "",
        user_dob: profile.date_of_birth || user.user_dob || "",

        user_mobile: profile.mobile || user.user_mobile || "",
        user_email: profile.email || user.user_email || "",

        user_adhar_no: profile.aadhaar_number ||
                       user.user_adhar_no || "",

        per_address: profile.main_address ||
                     user.per_address || ""
    };

    // Use API languages.
    related.languages_known = profile.languages_known || [];

 
related.user_life_experiences =
    (related.user_life_experiences || []).map(row => ({
        ...row,

        company_description:
            row.company_description ||
            row.experience_company ||
            row.internship_company ||
            row.apprenticeship_company ||
            row.fellowship_company || "",

        county_town:
            row.county_town ||
            row.experience_town ||
            row.internship_town ||
            row.apprenticeship_town ||
            row.fellowship_town || "",

        from_date:
            row.from_date ||
            row.experience_from_date ||
            row.internship_from_date ||
            row.apprenticeship_from_date ||
            row.fellowship_from_date || "",

        to_date:
            row.to_date ||
            row.experience_to_date ||
            row.internship_to_date ||
            row.apprenticeship_to_date ||
            row.fellowship_to_date || ""
    }));

    
    // Existing Add Doctor mapper.
    const mapped = mapDatabaseUserToDoctor(
        mergedUser,
        related
    );
    


    const additionalProfile = profile.additional_profile || {};

    return {

        choice_id: profile.choice_id ||
                   user.choice_id || "",

        first_name: mapped.first_name,
        middle_name: mapped.middle_name,
        last_name: mapped.last_name,

        full_name: mapped.full_name,

        gender: mapped.gender,
        dob: mapped.dob,

        mobile: mapped.mobile,
        email: mapped.email,

        aadhaar: mapped.aadhaar,

        languages: mapped.languages,

        address: fetchedAddress,

        category: mapped.profession.category,
        designation: mapped.profession.main,
        department: mapped.profession.sub,

        documents: mapped.documents,

        qualifications: mapped.qualifications,

        certificates: mapped.certificates,

        experience: mapped.experience,

        // Additional personal profile fields.
        additional_profile: additionalProfile,

        // Full related data for additional rendering.
        related: related,

        profile_image: profile.profile_image ||
                       additionalProfile.profile_image || ""

    };
}


/* ============================================================
   POPULATE STAFF PROFILE
============================================================ */

function populateStaffProfile(staff) {

    setStaffText("profileStaffName", staff.full_name);

    setStaffText("profileStaffChoiceId", staff.choice_id);

    setStaffText("staffFirstName", staff.first_name);

    setStaffText("staffMiddleName", staff.middle_name);

    setStaffText("staffLastName", staff.last_name);

    setStaffText("staffGender", staff.gender);

    setStaffText("staffDob", formatStaffDate(staff.dob));

    setStaffText("staffMobile", staff.mobile);

    setStaffText("staffEmail", staff.email);

    setStaffText(
        "staffAadhaar",
        maskStaffAadhaar(staff.aadhaar)
    );

    setStaffText("staffAddress", staff.address);

    setStaffText("staffCategory", staff.category);

    setStaffText("staffDesignation", staff.designation);

    setStaffText("staffDepartment", staff.department);

    populateStaffLanguages(staff.languages);

    populateStaffDocuments(staff.documents);

    populateStaffQualifications(staff.qualifications);

    populateStaffCertificates(staff.certificates);

    populateStaffExperience(staff.experience);
    

}


function populateStaffProfile(staff) {

    setStaffText("profileStaffName", staff.full_name);
    setStaffText("profileStaffChoiceId", staff.choice_id);
    setStaffText("staffFirstName", staff.first_name);
    setStaffText("staffMiddleName", staff.middle_name);
    setStaffText("staffLastName", staff.last_name);
    setStaffText("staffGender", staff.gender);
    setStaffText("staffDob", formatStaffDate(staff.dob));
    setStaffText("staffMobile", staff.mobile);
    setStaffText("staffEmail", staff.email);

    setStaffText(
        "staffAadhaar",
        maskStaffAadhaar(staff.aadhaar)
    );

    setStaffText("staffAddress", staff.address);
    setStaffText("staffCategory", staff.category);
    setStaffText("staffDesignation", staff.designation);
    setStaffText("staffDepartment", staff.department);

    populateStaffLanguages(staff.languages);
    populateStaffDocuments(staff.documents);
    populateStaffQualifications(staff.qualifications);
    populateStaffCertificates(staff.certificates);
    populateStaffExperience(staff.experience);
  
}


// PASTE NEW FUNCTION HERE

function populateAdditionalStaffProfile(profile) {

    const container = document.getElementById(
        "staffAdditionalProfile"
    );

    if (!container) return;

    container.innerHTML = "";

    const excluded = [
        "id",
        "user_id",
        "login_user_id",
        "profile_id",
        "profile_image",
        "birth_certificate"
    ];

    const labels = {
        title: "Title",
        marital_status: "Marital Status",
        father_name: "Father Name",
        mother_name: "Mother Name",
        husband_name: "Husband Name",
        wife_name: "Wife Name",
        marriage_date: "Marriage Date",
        age: "Age",
        birth_time: "Birth Time",
        birth_place: "Birth Place",
        hospital_name: "Hospital Name",
        phone: "Phone",
        email: "Email"
    };

    Object.entries(profile || {}).forEach(([key, value]) => {

        if (excluded.includes(key)) return;

        if (
            value === null ||
            value === undefined ||
            String(value).trim() === ""
        ) return;

        if (typeof value === "object") return;

        const item = document.createElement("div");
        item.className = "staff-info-item";

        const label = document.createElement("span");

        label.textContent = labels[key] ||
            key.replace(/_/g, " ").replace(/\b\w/g, c => c.toUpperCase());

        const strong = document.createElement("strong");
        strong.textContent = value;

        item.append(label, strong);
        container.appendChild(item);

    });

    if (!container.children.length) {
        container.innerHTML =
            '<div class="staff-empty-section">No additional information available.</div>';
    }
}






/* ============================================================
   STAFF LANGUAGES
============================================================ */

function populateStaffLanguages(languages) {

    const container = document.getElementById("staffLanguages");

    if (!container) return;

    container.innerHTML = "";

    if (!Array.isArray(languages) || languages.length === 0) {

        container.innerHTML =
            '<span class="staff-empty-value">No languages available</span>';

        return;

    }

    languages.forEach(language => {

        const tag = document.createElement("span");

        tag.className = "staff-language-tag";

        tag.textContent = language;

        container.appendChild(tag);

    });

}


/* ============================================================
   STAFF DOCUMENTS
============================================================ */

function populateStaffDocuments(documents) {

    const container = document.getElementById("staffDocumentsGrid");

    if (!container) return;

    container.innerHTML = "";

    if (!Array.isArray(documents) || documents.length === 0) {

        container.innerHTML =
            '<div class="staff-empty-section">No documents uploaded.</div>';

        return;

    }

    documents.forEach(documentItem => {

        const card = document.createElement("div");

        card.className = "staff-document-card";

        const preview = document.createElement("div");

        preview.className = "staff-document-preview";

        if (documentItem.image) {

            const image = document.createElement("img");

            image.src = documentItem.image;

            image.alt = documentItem.name || "Staff document";

            preview.appendChild(image);

        } else {

            preview.innerHTML =
                '<i class="fa-solid fa-file-lines"></i><span>Preview unavailable in demo</span>';

        }

        const details = document.createElement("div");

        details.className = "staff-document-details";

        const name = document.createElement("strong");

        name.textContent =
            documentItem.name || documentItem.category || "Document";

        const number = document.createElement("span");

        number.textContent = documentItem.number || "Number: —";

        details.append(name, number);

        card.append(preview, details);

        if (documentItem.image) {

            const button = document.createElement("button");

            button.type = "button";

            button.className = "staff-view-document-btn";

            button.innerHTML =
                '<i class="fa-solid fa-eye"></i> View Document';

            button.addEventListener("click", () => {

                window.open(
                    documentItem.image,
                    "_blank",
                    "noopener,noreferrer"
                );

            });

            card.appendChild(button);

        }

        container.appendChild(card);

    });

}


/* ============================================================
   QUALIFICATIONS
============================================================ */

function populateStaffQualifications(qualifications) {

    const container = document.getElementById("staffQualificationList");

    if (!container) return;

    container.innerHTML = "";

    if (!Array.isArray(qualifications) || qualifications.length === 0) {

        container.innerHTML =
            '<div class="staff-empty-section">No qualification records available.</div>';

        return;

    }

    qualifications.forEach(item => {

        const row = document.createElement("div");

        row.className = "staff-list-row";

        const icon = document.createElement("div");

        icon.className = "staff-list-icon";

        icon.innerHTML = '<i class="fa-solid fa-graduation-cap"></i>';

        const content = document.createElement("div");

        content.className = "staff-list-content";

        const name = document.createElement("strong");

        name.textContent = item.name || "Qualification";

        const details = document.createElement("span");

        details.textContent = item.details || "Education record";

        content.append(name, details);

        row.append(icon, content);

        container.appendChild(row);

    });

}


/* ============================================================
   CERTIFICATES
============================================================ */

function populateStaffCertificates(certificates) {

    const container = document.getElementById("staffCertificateList");

    if (!container) return;

    container.innerHTML = "";

    if (!Array.isArray(certificates) || certificates.length === 0) {

        container.innerHTML =
            '<div class="staff-empty-section">No certificate records available.</div>';

        return;

    }

    certificates.forEach(item => {

        const row = document.createElement("div");

        row.className = "staff-list-row";

        const icon = document.createElement("div");

        icon.className = "staff-list-icon";

        icon.innerHTML = '<i class="fa-solid fa-certificate"></i>';

        const content = document.createElement("div");

        content.className = "staff-list-content";

        const name = document.createElement("strong");

        name.textContent = item.name || "Certificate";

        const details = document.createElement("span");

        details.textContent = "Certificate record";

        content.append(name, details);

        row.append(icon, content);

        container.appendChild(row);

    });

}


/* ============================================================
   EXPERIENCE
============================================================ */

function populateStaffExperience(experience) {

    const tbody = document.getElementById("staffExperienceTableBody");

    if (!tbody) return;

    tbody.innerHTML = "";

    if (!Array.isArray(experience) || experience.length === 0) {

        tbody.innerHTML = `
            <tr>
                <td colspan="4" class="staff-table-empty">
                    No experience records available.
                </td>
            </tr>
        `;

        return;

    }

    experience.forEach(item => {

        const row = document.createElement("tr");

        const values = [
            item.description,
            item.location,
            item.from,
            item.to
        ];

        values.forEach(value => {

            const cell = document.createElement("td");

            cell.textContent = value || "—";

            row.appendChild(cell);

        });

        tbody.appendChild(row);

    });

}


/* ============================================================
   ADD STAFF
============================================================ */

async function addStaff() {

    if (!currentStaff) {

        showStaffModal(
            "Staff Not Found",
            "Please search for a staff member first.",
            "warning"
        );

        return;

    }

    const buttons = [
        document.getElementById("addStaffBtn"),
        document.getElementById("addStaffBottomBtn")
    ];

    buttons.forEach(button => {

        if (button) button.disabled = true;

    });

    try {

        if (STAFF_DEMO_MODE) {

            await new Promise(resolve => setTimeout(resolve, 300));

        } else {

            /*
             * BACKEND INTEGRATION:
             * Confirm the actual endpoint and payload with backend developer.
             * Hospital identity must be resolved securely by the backend.
             */


const registrationNumber = await getHospitalRegistrationNumber();

if (!registrationNumber) {
    throw new Error("Hospital registration number not found.");
}

const formData = new FormData();

formData.append(
    "medical_firm_registration_number",
    registrationNumber
);

formData.append("choice_id", currentStaff.choice_id);

formData.append(
    "profile_data",
    JSON.stringify(currentStaff)
);

const response = await fetch(
    new URL(STAFF_API.save, window.location.href),
    {
        method: "POST",
        body: formData,
        credentials: "same-origin",
        headers: {
            "Accept": "application/json"
        }
    }
);

const responseText = await response.text();

let result;

try {
    result = JSON.parse(responseText);
} catch (error) {
    console.error("Staff Save API response:", responseText);
    throw new Error("Staff Save API returned invalid JSON. Check the PHP file.");
}

if (!response.ok || result.success !== true) {
    throw new Error(
        result.message || "Unable to add staff."
    );
}

        }

        currentStaff = null;

        const profile = document.getElementById("staffProfile");

        if (profile) {

            profile.style.display = "none";

        }

        const input = document.getElementById("staffChoiceId");

        if (input) {

            input.value = "";

        }

        const status = document.getElementById("staffSearchStatus");

        if (status) {

            status.style.display = "none";

        }

        showStaffModal(
            "Staff Added Successfully",
            STAFF_DEMO_MODE
                ? "Demo operation successful. No backend record has been saved."
                : "Staff member successfully added to your hospital.",
            "success"
        );

    } catch (error) {

        console.error("Add staff error:", error);

        showStaffModal(
            "Unable to Add Staff",
            error.message || "An error occurred while adding staff.",
            "error"
        );

    } finally {

        buttons.forEach(button => {

            if (button) button.disabled = false;

        });

    }

}


/* ============================================================
   MODALS
============================================================ */

function showStaffModal(title, message, type = "success") {

    const modal = document.getElementById("staffActionModal");

    const icon = document.getElementById("staffModalIcon");

    const titleElement = document.getElementById("staffModalTitle");

    const messageElement = document.getElementById("staffModalMessage");

    const buttons = document.getElementById("staffModalButtons");

    if (!modal || !icon || !titleElement || !messageElement || !buttons) {

        console.error("Staff modal HTML elements are missing.");

        return;

    }

    titleElement.textContent = title;

    messageElement.textContent = message;

    icon.className = "staff-modal-icon " + type;

    const icons = {
        success: "fa-check",
        warning: "fa-triangle-exclamation",
        error: "fa-circle-exclamation"
    };

    icon.innerHTML =
        `<i class="fa-solid ${icons[type] || icons.success}"></i>`;

    buttons.innerHTML = `
        <button type="button"
                class="staff-modal-btn primary"
                id="staffModalConfirmBtn">
            OK
        </button>
    `;

    modal.style.display = "flex";

}


function closeStaffModal() {

    const modal = document.getElementById("staffActionModal");

    if (modal) {

        modal.style.display = "none";

    }

}


/* ============================================================
   HELPERS
============================================================ */

function setStaffText(id, value) {

    const element = document.getElementById(id);

    if (element) {

        element.textContent =
            value !== null && value !== undefined && value !== ""
                ? value
                : "—";

    }

}


function formatStaffDate(value) {

    if (!value) return "—";

    const text = String(value).trim();

    const match = text.match(/^(\d{4})-(\d{2})-(\d{2})/);

    if (match) {

        return `${match[3]}-${match[2]}-${match[1]}`;

    }

    return text;

}


function maskStaffAadhaar(value) {

    if (!value) return "—";

    const digits = String(value).replace(/\D/g, "");

    if (digits.length < 4) {

        return "XXXX XXXX XXXX";

    }

    return "XXXX XXXX " + digits.slice(-4);

}


function showStaffSearchStatus(message, type) {

    const status = document.getElementById("staffSearchStatus");

    if (!status) return;

    const icons = {
        success: "fa-circle-check",
        error: "fa-circle-exclamation",
        loading: "fa-spinner fa-spin"
    };

    status.className = "staff-search-status " + type;

    status.style.display = "flex";

    status.replaceChildren();

    const icon = document.createElement("i");

    icon.className =
        "fa-solid " + (icons[type] || "fa-circle-info");

    const text = document.createElement("span");

    text.textContent = message;

    status.append(icon, text);

}


/* ============================================================
   DELEGATED EVENTS
   Supports dynamically loaded PHP sections.
============================================================ */

(function installStaffEvents() {

    if (window.staffEventsInstalled) return;

    window.staffEventsInstalled = true;

    document.addEventListener("click", function (event) {

        const searchButton = event.target.closest("#searchStaffBtn");

        if (searchButton) {

            event.preventDefault();

            const input = document.getElementById("staffChoiceId");

            searchStaff(input ? input.value : "");

            return;

        }


        const addButton = event.target.closest(
            "#addStaffBtn, #addStaffBottomBtn"
        );

        if (addButton) {

            event.preventDefault();

            addStaff();

            return;

        }


        if (event.target.closest("#staffModalConfirmBtn")) {

            closeStaffModal();

            return;

        }

    });


    document.addEventListener("click", function (event) {

        if (event.target.classList.contains("staff-modal-overlay")) {

            closeStaffModal();

        }

    });


    document.addEventListener("keydown", function (event) {

        if (
            event.key === "Enter" &&
            event.target.id === "staffChoiceId"
        ) {

            event.preventDefault();

            searchStaff(event.target.value);

        }

        if (
            event.key === "Escape" &&
            document.getElementById("staffActionModal")?.style.display === "flex"
        ) {

            closeStaffModal();

        }

    });


    console.log("Add Staff events installed.");

})();
