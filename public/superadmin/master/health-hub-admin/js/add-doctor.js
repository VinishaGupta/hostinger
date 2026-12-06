console.log("ADD DOCTOR JS FILE LOADED");
/* =============================================================
   ADD DOCTOR INITIALIZATION AND DATABASE SEARCH
============================================================= */

let addedDoctors = Array.isArray(window.addedDoctors) ? window.addedDoctors : [];
let currentDoctor = null;

// Keep this function safe if section-loader.js calls it after loading a section.
function initializeAddDoctor() {
    console.log("Add Doctor Section Loaded");
    console.log("ADD DOCTOR JS FILE LOADED");
}

async function searchDoctor(choiceId) {
    const searchedChoiceId = String(choiceId || "").trim();
    if (!searchedChoiceId) {
        showSearchStatus("Please enter a Choice ID.", "error");
        return;
    }

    showSearchStatus("Searching for user records...", "loading");
    const searchButton = document.getElementById("searchDoctorBtn");
    if (searchButton) searchButton.disabled = true;

    try {
        // This API returns the matching user_register row plus related records.
        const apiUrl = new URL("api/doctors/search.php", window.location.href);
        apiUrl.searchParams.set("choice_id", searchedChoiceId);

        const response = await fetch(apiUrl.toString(), {
            method: "GET",
            headers: { "Accept": "application/json" },
            credentials: "same-origin",
            cache: "no-store"
        });

        const responseText = await response.text();
        let result;
        try {
            result = JSON.parse(responseText);
        } catch (_) {
            throw new Error("The search API returned an invalid response. Check api/doctors/search.php.");
        }

        if (!response.ok || !result || result.success !== true) {
            throw new Error((result && result.message) || "Unable to retrieve user records.");
        }


const payload = result.data || {};
const registerUser = payload.user || {};
const profile = payload.profile || {};
const related = payload.related || {};

/*
 * IMPORTANT ID mapping:
 * - user_register is searched by choice_id.
 * - user_register.user_id2 matches user_profileinfo.user_id.
 * - Personal details must come from payload.profile (user_profileinfo),
 *   not from potentially different values in user_register.
 */
const user = {
    ...registerUser,

    // user_profileinfo values take priority; registration values are fallbacks.
    user_fname: profile.first_name || registerUser.user_fname || "",
    user_mname: profile.middle_name || registerUser.user_mname || "",
    user_lname: profile.last_name || registerUser.user_lname || "",
    user_gender: profile.gender || registerUser.user_gender || "",
    user_dob: profile.date_of_birth || registerUser.user_dob || "",
    user_adhar_no: profile.aadhaar_number || registerUser.user_adhar_no || "",
    user_email: profile.email || registerUser.user_email || "",
    user_mobile: profile.mobile || registerUser.user_mobile || "",
    per_address: profile.main_address || registerUser.per_address || ""
};

related.languages_known = profile.languages_known || [];

console.log("Doctor search IDs:", {
    choice_id: profile.choice_id || registerUser.choice_id || searchedChoiceId,
    register_user_id: registerUser.user_id || "",
    register_user_id2: registerUser.user_id2 || "",
    profile_user_id: profile.user_id || ""
});
console.log("Doctor profile used for display:", profile);

const doctor = mapDatabaseUserToDoctor(user, related);


        // Preserve the exact searched Choice ID even if the API omits it.
        doctor.choice_id = firstValue(user, ["choice_id", "user_choice_id"], searchedChoiceId) || searchedChoiceId;
        if (!doctor.full_name || doctor.full_name === "User") {
            doctor.full_name = "Name not provided";
        }

        currentDoctor = doctor;
        populateDoctorProfile(doctor);

        // Profile must open even when some/all optional fields are blank.
        const profileElement = document.getElementById("doctorProfile");
        if (profileElement) {
            profileElement.style.display = "block";
            profileElement.scrollIntoView({ behavior: "smooth", block: "start" });
        }

        showSearchStatus("Record found. Available information has been loaded; empty fields are shown as —.", "success");
    } catch (error) {
        console.error("Add Doctor search failed:", error);
        showSearchStatus(error.message || "Unable to retrieve user records.", "error");
    } finally {
        if (searchButton) searchButton.disabled = false;
    }
}

function firstValue(record, keys, fallback = "") {
    if (!record || typeof record !== "object") return fallback;
    for (const key of keys) {
        const value = record[key];
        if (value !== null && value !== undefined && String(value).trim() !== "") {
            return value;
        }
    }
    return fallback;
}

function firstRecord(records) {
    return Array.isArray(records) && records.length ? records[0] : {};
}

function mapDatabaseUserToDoctor(user, related = {}) {
    user = user || {};
    const aadhaarRecord = firstRecord(related.user_aadhaar);
    const addressRecord = firstRecord(related.user_addressinfo);
    const documentRecord = firstRecord(related.user_documents);
    const profileRecord = firstRecord(related.user_profileinfo);
    const professionRecord = firstRecord(related.user_professions);

    const firstName = firstValue(user, ["user_fname", "first_name", "fname"]);
    const middleName = firstValue(user, ["user_mname", "middle_name", "mname"]);
    const lastName = firstValue(user, ["user_lname", "last_name", "lname"]);
    const fullName = [firstName, middleName, lastName].filter(Boolean).join(" ");

 
const rawLanguages = related.languages_known ?? [];

    function normalizeLanguages(value) {
        if (value === null || value === undefined || value === "") {
            return [];
        }

        // The API normally sends known_languages as an array.
        if (Array.isArray(value)) {
            return value
                .flatMap(item => normalizeLanguages(item))
                .map(item => String(item).trim())
                .filter(Boolean);
        }

        if (typeof value === "string") {
            const trimmed = value.trim();
            if (!trimmed) return [];

            // Handle JSON-encoded arrays, e.g. ["English","Hindi"].
            try {
                const parsed = JSON.parse(trimmed);
                if (Array.isArray(parsed)) {
                    return normalizeLanguages(parsed);
                }
            } catch (_) {
                // Plain language name; keep it as-is.
            }

            return [trimmed];
        }

        return [];
    }

    const languages = normalizeLanguages(rawLanguages);

    const qualifications = (related.user_education || []).map(row => {
        const course = firstValue(row, ["course_name", "course_short_name", "qualification", "degree", "education_name", "user_qualification", "course", "name"], "Qualification");
        const institution = firstValue(row, ["institution_name", "board_university_name", "institution", "college", "university"], "");
        const branch = firstValue(row, ["course_branch", "branch_short_name", "specialization"], "");
        const board = firstValue(row, ["board_universityclassification", "board_universitytype"], "");
        const passing = [firstValue(row, ["passing_month"], ""), firstValue(row, ["passing_year"], "")].filter(Boolean).join(" ");
        const marks = firstValue(row, ["percentage", "grade", "marks_obtained"], "");
        const certificatePath = firstValue(row, ["certificate_path", "certificate_file", "certificate", "document_path", "file_path", "upload_path"], "");
        const details = [institution, branch, board, passing, marks ? `Result: ${marks}` : ""].filter(Boolean).join(" • ");
        return {
            name: course,
            details: details || "Education record",
            certificatePath,
            certificateUrl: documentUrl(certificatePath)
        };
    }).filter(row => row.name || row.certificateUrl);

    const certificates = (related.user_documents || []).map(row => {
        const path = firstValue(row, ["certificate_path", "document_path", "file_path", "document_image", "file_url", "path", "image_path", "pan_image", "driving_license_image", "passport_image", "optional_document_image"], "");
        return {
            name: firstValue(row, ["document_name", "document_type", "certificate_name", "file_name", "name"], "Document"),
            path,
            url: documentUrl(path)
        };
    }).filter(row => row.url);


const experience = (related.user_life_experiences || []).map(row => ({
    description: firstValue(
        row,
        [
            "company_description",
            "experience_company",
            "internship_company",
            "apprenticeship_company",
            "fellowship_company",
            "description",
            "organization",
            "company_name",
            "designation",
            "profession",
            "user_life_experience"
        ],
        "Experience"
    ),

    type: firstValue(
        row,
        [
            "experience_type",
            "internship_type",
            "apprenticeship_type",
            "fellowship_type",
            "type"
        ],
        ""
    ),

    location: firstValue(
        row,
        [
            "county_town",
            "experience_town",
            "internship_town",
            "apprenticeship_town",
            "fellowship_town",
            "location",
            "country",
            "town",
            "city",
            "country_town"
        ],
        "—"
    ),

    from: firstValue(
        row,
        [
            "from_date",
            "experience_from_date",
            "internship_from_date",
            "apprenticeship_from_date",
            "fellowship_from_date",
            "start_date",
            "date_from",
            "year_from"
        ],
        "—"
    ),

    to: firstValue(
        row,
        [
            "to_date",
            "experience_to_date",
            "internship_to_date",
            "apprenticeship_to_date",
            "fellowship_to_date",
            "end_date",
            "date_to",
            "year_to"
        ],
        "—"
    )
}));

const aadhaar = firstValue(
    user,
    [
        "user_adhar_no",
        "user_aadhaar_no",
        "aadhaar_number",
        "aadhar_number"
    ],
    firstValue(
        aadhaarRecord,
        [
            "user_adhar_no",
            "user_aadhaar_no",
            "aadhaar_number",
            "aadhar_number",
            "user_aadhaar_number",
            "number"
        ]
    )
);

    // Build a list from every document column in user_documents.
    // A document is shown only when its uploaded image path is present.
    function documentUrl(path) {
        const cleanPath = String(path || "").trim().replace(/^\/+/, "");
        if (!cleanPath) return "";
        const encodedPath = cleanPath.split("/").map(part => encodeURIComponent(part)).join("/");
        return new URL(encodedPath, "https://livtara.in/").href;
    }

    const documentDefinitions = [
        { category: "PAN", name: "PAN Card", numberKey: "pan_number", imageKey: "pan_image" },
        { category: "License", name: "Driving License", numberKey: "driving_license_number", imageKey: "driving_license_image" },
        { category: "Passport", name: "Passport", numberKey: "passport_number", imageKey: "passport_image" },
        { category: "Optional", nameKey: "optional_document_name", numberKey: "optional_document_number", imageKey: "optional_document_image" },
        { category: "Optional", nameKey: "optional_document_name2", numberKey: "optional_document_number2", imageKey: "optional_document_image2" },
        { category: "Optional", nameKey: "optional_document_name3", numberKey: "optional_document_number3", imageKey: "optional_document_image3" },
        { category: "Optional", nameKey: "optional_document_name4", numberKey: "optional_document_number4", imageKey: "optional_document_image4" },
        { category: "Optional", nameKey: "optional_document_name5", numberKey: "optional_document_number5", imageKey: "optional_document_image5" }
    ];

    const documents = documentDefinitions.map(definition => {
        const imagePath = firstValue(documentRecord, [definition.imageKey], "");
        if (!String(imagePath || "").trim()) return null;

        const uploadedName = definition.nameKey
            ? firstValue(documentRecord, [definition.nameKey], "")
            : definition.name;
        const number = firstValue(documentRecord, [definition.numberKey], "");

        return {
            category: definition.category,
            name: uploadedName || definition.name || definition.category + " Document",
            number: number,
            imagePath: String(imagePath).trim(),
            image: documentUrl(imagePath)
        };
    }).filter(Boolean);

    const panDocument = documents.find(item => item.category === "PAN") || null;
    const panNumber = panDocument ? panDocument.number : firstValue(documentRecord, ["pan_number"], "");
    const panImage = panDocument ? panDocument.image : "";

    const addressParts = [
        firstValue(addressRecord, ["address", "address_line", "user_address", "current_address", "full_address"], firstValue(user, ["per_address"])),
        firstValue(addressRecord, ["village", "user_village"], firstValue(user, ["user_village"])),
        firstValue(addressRecord, ["city", "user_city"], firstValue(user, ["user_city"])),
        firstValue(addressRecord, ["district", "user_district"], firstValue(user, ["user_district"])),
        firstValue(addressRecord, ["state", "user_state"], firstValue(user, ["user_state"])),
        firstValue(addressRecord, ["pincode", "postal_code", "zip_code"], firstValue(user, ["user_pincode", "pincode", "postal_code"]))
    ].filter(Boolean);

    function parseJsonArray(value) {
        if (Array.isArray(value)) return value;
        if (value === null || value === undefined || String(value).trim() === "") return [];
        try {
            const parsed = JSON.parse(value);
            return Array.isArray(parsed) ? parsed : [];
        } catch (_) {
            return [];
        }
    }

    // user_professions stores these values as JSON arrays, not separate columns.
    const employmentCategories = parseJsonArray(professionRecord.employment_categories);
    const professionItems = parseJsonArray(professionRecord.professions);
    const professionDetails = professionItems[0] || {};
    const professionCategory = employmentCategories.join(", ") || firstValue(professionRecord, ["category", "profession_category", "user_profession_category"]);
    const mainProfession = firstValue(professionDetails, ["main_category"], firstValue(professionRecord, ["main_profession", "profession", "designation", "user_profession"]));
    const subProfession = firstValue(professionDetails, ["sub_category", "profession", "specialist"], firstValue(professionRecord, ["sub_profession", "specialization", "user_sub_profession"]));

    // schedules is also a JSON array inside user_professions.
    const schedule = (Array.isArray(related.user_professions) ? related.user_professions : [])
        .flatMap(record => parseJsonArray(record.schedules))
        .map(item => ({
            day: firstValue(item, ["day"], "—"),
            from: firstValue(item, ["from_time", "from"], "—"),
            to: firstValue(item, ["to_time", "to"], "—"),
            description: firstValue(item, ["description"], "—")
        }));

    return {
        user_id: user.user_id || "",
        choice_id: firstValue(user, ["choice_id", "user_choice_id"]),
        first_name: firstName,
        middle_name: middleName,
        last_name: lastName,
        full_name: fullName || "User",
        mobile: firstValue(user, ["user_mobile", "user_mobile_number", "user_phone", "mobile_number", "phone"], firstValue(profileRecord, ["user_mobile", "mobile_number", "phone"])),
        email: firstValue(user, ["user_email", "email"]),
        gender: firstValue(user, ["user_gender", "gender"], firstValue(profileRecord, ["user_gender", "gender"])),
        dob: firstValue(user, ["user_dob", "dob", "date_of_birth"]),
        aadhaar,
        languages,
        current_address: addressParts.join(", "),
        pan: { number: panNumber || "—", image: panImage },
        documents,
        qualifications,
        certificates,
        profession: {
            category: professionCategory || "—",
            main: mainProfession || "—",
            sub: subProfession || "—"
        },
        schedule,
        experience
    };
}
function formatDoctorDOB(value) {
    console.log("DOB received:", value);

    if (!value || value === "—") return "—";

    const match = String(value).trim().match(
        /^(\d{4})-(\d{2})-(\d{2})/
    );

    if (!match) return value;

    return `${match[3]}-${match[2]}-${match[1]}`;
}

/* =============================================================
   POPULATE DOCTOR PROFILE
============================================================= */

function populateDoctorProfile(doctor) {


    /* ---------------------------------------------------------
       Header
    --------------------------------------------------------- */

    setText(
        "profileDoctorName",
        doctor.full_name
    );

    setText(
        "profileChoiceId",
        doctor.choice_id
    );


    /* ---------------------------------------------------------
       Personal Information
    --------------------------------------------------------- */

    setText(
        "doctorFirstName",
        doctor.first_name
    );

    setText(
        "doctorMiddleName",
        doctor.middle_name
    );

    setText(
        "doctorLastName",
        doctor.last_name
    );

    setText(
        "doctorGender",
        doctor.gender
    );

    setText(
        "doctorDob",
        formatDoctorDOB(doctor.dob)
    );

    setText(
        "doctorAadhaar",
        maskAadhaar(doctor.aadhaar)
    );


    /* ---------------------------------------------------------
       Languages
    --------------------------------------------------------- */

    populateLanguages(
        doctor.languages
    );


    /* ---------------------------------------------------------
       Address
    --------------------------------------------------------- */

    setText(
        "doctorAddress",
        doctor.current_address
    );

    // These elements may not exist in every version of the section HTML.
    setText("doctorMobile", doctor.mobile);
    setText("doctorEmail", doctor.email);


    /* ---------------------------------------------------------
       ALL UPLOADED DOCUMENTS
    --------------------------------------------------------- */
    populateUploadedDocuments(doctor.documents || []);


    /* ---------------------------------------------------------
       Qualifications
    --------------------------------------------------------- */

    populateQualifications(
        doctor.qualifications
    );


    /* ---------------------------------------------------------
       Certificates
    --------------------------------------------------------- */

    populateCertificates(
        doctor.certificates
    );


    /* ---------------------------------------------------------
       Profession
    --------------------------------------------------------- */

    setText(
        "professionCategory",
        doctor.profession.category
    );

    setText(
        "mainProfession",
        doctor.profession.main
    );

    setText(
        "subProfession",
        doctor.profession.sub
    );


    /* ---------------------------------------------------------
       Schedule
    --------------------------------------------------------- */

    populateSchedule(
        doctor.schedule
    );


    /* ---------------------------------------------------------
       Experience
    --------------------------------------------------------- */

    populateExperience(
        doctor.experience
    );

}


/* =============================================================
   LANGUAGES
============================================================= */

function populateLanguages(languages) {

    const container =
        document.getElementById("doctorLanguages");


    if (!container) return;
    container.innerHTML = "";


    if (!languages || languages.length === 0) {

        container.innerHTML =
            '<span class="empty-value">No languages available</span>';

        return;

    }


    languages.forEach(function (language) {

        const tag =
            document.createElement("span");

        tag.className =
            "language-tag";

        tag.textContent =
            language;

        container.appendChild(tag);

    });

}


/* =============================================================
   UPLOADED DOCUMENTS
   Renders only document records that contain an uploaded image path.
============================================================= */
function populateUploadedDocuments(documents) {
    const panImageElement = document.getElementById("doctorPanImage");
    let oldCard = null;

    if (panImageElement) {
        let node = panImageElement;
        for (let depth = 0; node && depth < 9; depth++, node = node.parentElement) {
            const text = (node.textContent || "").toLowerCase();
            if (text.includes("pan number") && text.includes("view document")) {
                oldCard = node;
                break;
            }
        }
    }

    // Prefer a dedicated container if the page has one. Otherwise insert a grid
    // beside the existing PAN card and hide that static one.
    let grid = document.getElementById("doctorDocumentsGrid");
    if (!grid) {
        grid = document.createElement("div");
        grid.id = "doctorDocumentsGrid";
        grid.style.cssText = "display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px;width:100%;";

        const sectionHeading = Array.from(document.querySelectorAll("h1,h2,h3,h4")).find(el =>
            (el.textContent || "").trim().toLowerCase() === "document information"
        );
        const section = sectionHeading && (sectionHeading.closest("section") || sectionHeading.parentElement?.parentElement?.parentElement);

        if (section) {
            const contentArea = section.querySelector("#doctorDocumentsGrid") || section;
            const divider = section.querySelector("hr");
            if (divider && divider.parentElement) {
                divider.insertAdjacentElement("afterend", grid);
            } else if (oldCard && oldCard.parentElement) {
                oldCard.insertAdjacentElement("beforebegin", grid);
            } else {
                contentArea.appendChild(grid);
            }
        } else if (oldCard && oldCard.parentElement) {
            oldCard.insertAdjacentElement("beforebegin", grid);
        } else {
            const imageContainer = document.getElementById("doctorPanImage")?.parentElement;
            if (imageContainer) imageContainer.appendChild(grid);
            else return;
        }
    }

    grid.innerHTML = "";

    if (oldCard) oldCard.style.display = "none";

    const uploadedDocuments = (Array.isArray(documents) ? documents : []).filter(doc =>
        doc && typeof doc.image === "string" && doc.image.trim() !== ""
    );

    if (uploadedDocuments.length === 0) {
        const empty = document.createElement("div");
        empty.className = "empty-value";
        empty.textContent = "No documents uploaded.";
        grid.appendChild(empty);
        return;
    }

    uploadedDocuments.forEach(doc => {
        const card = document.createElement("div");
        card.style.cssText = "border:1px solid #e2e8f0;border-radius:14px;overflow:hidden;background:#fff;min-width:0;";

        const preview = document.createElement("div");
        preview.style.cssText = "height:220px;background:#f8fafc;display:flex;align-items:center;justify-content:center;overflow:hidden;";

        const image = document.createElement("img");
        image.src = doc.image;
        image.alt = doc.name || doc.category || "Uploaded document";
        image.loading = "lazy";
        image.style.cssText = "width:100%;height:100%;object-fit:contain;";
        image.onerror = function () {
            preview.innerHTML = "";
            const message = document.createElement("span");
            message.style.cssText = "color:#64748b;padding:18px;text-align:center;";
            message.textContent = "Preview unavailable. Use View Document to open the file.";
            preview.appendChild(message);
        };
        preview.appendChild(image);

        const details = document.createElement("div");
        details.style.cssText = "padding:16px 18px;";

        const category = document.createElement("div");
        category.style.cssText = "font-size:12px;font-weight:700;letter-spacing:.04em;color:#64748b;text-transform:uppercase;margin-bottom:6px;";
        category.textContent = doc.category || "Document";

        const name = document.createElement("div");
        name.style.cssText = "font-size:16px;font-weight:700;color:#0f172a;margin-bottom:12px;overflow-wrap:anywhere;";
        name.textContent = doc.name || "Uploaded Document";

        const numberLabel = document.createElement("div");
        numberLabel.style.cssText = "font-size:12px;color:#64748b;margin-bottom:4px;";
        numberLabel.textContent = "Document Number";

        const number = document.createElement("div");
        number.style.cssText = "font-weight:600;color:#0f172a;margin-bottom:14px;overflow-wrap:anywhere;";
        number.textContent = doc.number || "—";

        const viewButton = document.createElement("button");
        viewButton.type = "button";
        viewButton.className = "document-view-btn";
        viewButton.innerHTML = '<i class="fa-solid fa-eye" aria-hidden="true"></i> View Document';
        viewButton.addEventListener("click", function () {
            window.open(doc.image, "_blank", "noopener,noreferrer");
        });

        details.append(category, name, numberLabel, number, viewButton);
        card.append(preview, details);
        grid.appendChild(card);
    });
}


/* =============================================================
   QUALIFICATIONS
============================================================= */

function populateQualifications(qualifications) {
    const container = document.getElementById("qualificationList");
    if (!container) return;
    container.innerHTML = "";

    if (!Array.isArray(qualifications) || qualifications.length === 0) {
        container.innerHTML = '<div class="empty-section"><i class="fa-solid fa-graduation-cap"></i><span>No qualification records available.</span></div>';
        return;
    }

    qualifications.forEach(function (qualification) {
        const row = document.createElement("div");
        row.className = "qualification-row";

        const icon = document.createElement("div");
        icon.className = "qualification-icon";
        icon.innerHTML = '<i class="fa-solid fa-graduation-cap"></i>';

        const content = document.createElement("div");
        content.className = "qualification-content";
        const name = document.createElement("strong");
        name.textContent = qualification.name || "Qualification";
        const details = document.createElement("span");
        details.textContent = qualification.details || "Education record";
        content.append(name, details);
        row.append(icon, content);

        if (qualification.certificateUrl) {
            const button = document.createElement("button");
            button.type = "button";
            button.className = "document-view-btn";
            button.innerHTML = '<i class="fa-solid fa-eye" aria-hidden="true"></i> View';
            button.addEventListener("click", function () {
                window.open(qualification.certificateUrl, "_blank", "noopener,noreferrer");
            });
            row.appendChild(button);
        }
        container.appendChild(row);
    });
}

function populateCertificates(certificates) {
    const container = document.getElementById("certificateList");
    if (!container) return;
    container.innerHTML = "";

    if (!Array.isArray(certificates) || certificates.length === 0) {
        container.innerHTML = '<div class="empty-section"><i class="fa-solid fa-certificate"></i><span>No uploaded certificate files available.</span></div>';
        return;
    }

    certificates.forEach(function (certificate) {
        if (!certificate || !certificate.url) return;
        const row = document.createElement("div");
        row.className = "certificate-row";

        const icon = document.createElement("div");
        icon.className = "certificate-icon";
        icon.innerHTML = '<i class="fa-solid fa-file-circle-check"></i>';

        const content = document.createElement("div");
        content.className = "certificate-content";
        const name = document.createElement("strong");
        name.textContent = certificate.name || "Certificate";
        const subtitle = document.createElement("span");
        subtitle.textContent = "Certificate document";
        content.append(name, subtitle);

        const button = document.createElement("button");
        button.type = "button";
        button.className = "document-view-btn";
        button.innerHTML = '<i class="fa-solid fa-eye" aria-hidden="true"></i> View Document';
        button.addEventListener("click", function () {
            window.open(certificate.url, "_blank", "noopener,noreferrer");
        });

        row.append(icon, content, button);
        container.appendChild(row);
    });
}


/* =============================================================
   SCHEDULE
============================================================= */

function populateSchedule(schedule) {

    const tbody =
        document.getElementById("scheduleTableBody");


    if (!tbody) return;
    tbody.innerHTML = "";


    /*
     * Always reserve space for 10 schedule entries.
     */

    for (let i = 0; i < 10; i++) {

        const item =
            schedule[i];


        const row =
            document.createElement("tr");


        if (item) {

            row.innerHTML = `

                <td>
                    <strong>
                        ${escapeHtml(item.day)}
                    </strong>
                </td>

                <td>
                    ${escapeHtml(item.from)}
                </td>

                <td>
                    ${escapeHtml(item.to)}
                </td>

                <td>
                    ${escapeHtml(item.description)}
                </td>

            `;

        } else {

            row.className =
                "empty-table-row";


            row.innerHTML = `

                <td>
                    —
                </td>

                <td>
                    —
                </td>

                <td>
                    —
                </td>

                <td>
                    No schedule added
                </td>

            `;

        }


        tbody.appendChild(row);

    }

}


/* =============================================================
   EXPERIENCE
============================================================= */

function populateExperience(experience) {

    const tbody =
        document.getElementById("experienceTableBody");


    if (!tbody) return;
    tbody.innerHTML = "";


    if (!experience || experience.length === 0) {

        const row =
            document.createElement("tr");


        row.innerHTML = `

            <td colspan="4" class="table-empty-message">

                <i class="fa-solid fa-briefcase"></i>

                No experience records available.

            </td>

        `;


        tbody.appendChild(row);

        return;

    }


    experience.forEach(function (item) {

        const row =
            document.createElement("tr");


        row.innerHTML = `

            <td>
                <strong>
                    ${escapeHtml(item.description)}
                </strong>
                ${item.type ? `<br><small>${escapeHtml(item.type)}</small>` : ""}
            </td>

            <td>
                ${escapeHtml(item.location)}
            </td>

            <td>
                ${escapeHtml(item.from)}
            </td>

            <td>
                ${escapeHtml(item.to)}
            </td>

        `;


        tbody.appendChild(row);

    });

}


/* =============================================================
   ADD DOCTOR
============================================================= */

/* =============================================================
   ADDED DOCTORS STATE
============================================================= */

/* =============================================================
   ADD DOCTOR STATE
============================================================= */


/* =============================================================
   ADD DOCTOR
============================================================= */

/* =============================================================
   ADD DOCTOR
============================================================= */


async function getHospitalRegistrationNumber() {
    // First use values already available on the dashboard.
    for (const id of ["hospitalRegistrationNumber", "hospitalCode"]) {
        const field = document.getElementById(id);
        if (field?.value?.trim()) return field.value.trim();
    }

    // Reuse registration details saved by the existing registration flow.
    const savedCandidates = [
        sessionStorage.getItem("healthHubRegistration"),
        localStorage.getItem("healthHubRegistration")
    ];

    for (const raw of savedCandidates) {
        if (!raw) continue;
        try {
            const saved = JSON.parse(raw);
            if (saved.registration_number) return String(saved.registration_number).trim();
            if (saved.hospital_code) return String(saved.hospital_code).trim();
        } catch (_) {}
    }

    // The dashboard may not have the registration form or hospitalCode input.
    // Recover the hospital registration using the logged-in email profile.
    let email = "";
    for (const key of ["healthHubLoginProfile", "healthHubRegistration"]) {
        try {
            const raw = sessionStorage.getItem(key) || localStorage.getItem(key);
            if (!raw) continue;
            const value = JSON.parse(raw);
            email = value.personal_email || value.email || value.user_email || "";
            if (email) break;
        } catch (_) {}
    }

    if (!email) {
        const emailField = document.getElementById("loginEmail");
        email = emailField?.value?.trim() || "";
    }

    if (!email) {
        throw new Error("Hospital registration is unavailable and no logged-in email was found. Please sign in again.");
    }

    const url = new URL("../api/getMedicalFirmRegistrations.php", window.location.href);
    url.searchParams.set("email", email);

    const response = await fetch(url, {
        method: "GET",
        credentials: "same-origin",
        cache: "no-store",
        headers: { "Accept": "application/json" }
    });

    const text = await response.text();
    let result;
    try {
        result = JSON.parse(text);
    } catch (_) {
        throw new Error("Could not read hospital registration details from getMedicalFirmRegistrations.php.");
    }

    if (!response.ok || result.success !== true || !result.data) {
        throw new Error(result.message || "No hospital registration was found for the logged-in email.");
    }

    const data = Array.isArray(result.data) ? result.data[0] : result.data;
    const registrationNumber = data?.registration_number || data?.hospital_code || "";

    if (!registrationNumber) {
        throw new Error("The hospital registration API returned no registration_number or hospital_code.");
    }

    // Cache the actual returned data for later sections.
    try {
        sessionStorage.setItem("healthHubRegistration", JSON.stringify(data));
    } catch (_) {}

    return String(registrationNumber).trim();
}

async function addDoctor() {
    const doctor = getDoctorCurrentlyDisplayed();

    if (!doctor) {
        showDoctorModal(
            "Doctor Not Found",
            "Search for a doctor first.",
            "warning"
        );
        return;
    }

    let registrationNumber;
    try {
        registrationNumber = await getHospitalRegistrationNumber();
    } catch (error) {
        showDoctorModal(
            "Hospital Registration Missing",
            error.message || "Unable to retrieve hospital registration details.",
            "warning"
        );
        return;
    }

    const formData = new FormData();

    formData.append(
        "medical_firm_registration_number",
        registrationNumber
    );

    formData.append(
        "doctor_name",
        doctor.full_name ||
        [doctor.first_name, doctor.middle_name, doctor.last_name]
            .filter(Boolean).join(" ")
    );

    formData.append("choice_id", doctor.choice_id || "");
    formData.append("medical_registration_number", doctor.medical_registration_number || "");
    formData.append("gender", doctor.gender || "");
    formData.append("date_of_birth", normalizeDateForSave(doctor.dob || doctor.date_of_birth || ""));
    formData.append("mobile_number", doctor.mobile || doctor.mobile_number || "");
    formData.append("email", doctor.email || "");
    formData.append("qualification", doctor.qualification || (doctor.qualifications || []).map(item => item.name).filter(Boolean).join(", "));
    formData.append("specialization", doctor.specialization || doctor.profession?.sub || "");
    formData.append("experience_years", doctor.experience_years || "");
    formData.append("department", doctor.department || doctor.designation || doctor.profession?.main || "");
    formData.append("doctor_address", doctor.current_address || "");
    formData.append("availability", "Available");

    try {
        const saveButton = document.getElementById("addDoctorBtn");
        const bottomButton = document.getElementById("addDoctorBottomBtn");
        if (saveButton) saveButton.disabled = true;
        if (bottomButton) bottomButton.disabled = true;

        const response = await fetch(new URL("api/doctors/save.php", window.location.href), {
            method: "POST",
            body: formData,
            credentials: "same-origin",
            headers: { "Accept": "application/json" }
        });

        const responseText = await response.text();
        let result;
        try {
            result = JSON.parse(responseText);
        } catch (_) {
            throw new Error("Save API returned an invalid response. Check api/doctors/save.php.");
        }

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Could not save doctor.");
        }

        showDoctorModal(
            "Doctor Added Successfully",
            "The doctor has been saved to the hospital database.",
            "success"
        );

        currentDoctor = null;

        const profile = document.getElementById("doctorProfile");
        if (profile) profile.style.display = "none";

        const choiceInput = document.getElementById("doctorChoiceId");
        if (choiceInput) choiceInput.value = "";

        // Reload the section's added-doctor list if available.
        if (typeof loadAddedDoctors === "function") {
            await loadAddedDoctors();
        } else {
            console.info("Doctor saved. Reload the section to refresh its list.");
        }

    } catch (error) {
        console.error("Save doctor error:", error);

        showDoctorModal(
            "Unable to Add Doctor",
            error.message || "Could not save doctor.",
            "error"
        );
    } finally {
        const saveButton = document.getElementById("addDoctorBtn");
        const bottomButton = document.getElementById("addDoctorBottomBtn");
        if (saveButton) saveButton.disabled = false;
        if (bottomButton) bottomButton.disabled = false;
    }
}

function formatDoctorDOB(value) {
    if (!value || value === "—") return "—";

    const date = String(value).trim();

    // Convert YYYY-MM-DD to DD-MM-YYYY
    const match = date.match(/^(\d{4})-(\d{2})-(\d{2})$/);

    if (match) {
        return `${match[3]}-${match[2]}-${match[1]}`;
    }

    return date;
}



function normalizeDateForSave(value) {
    const text = String(value || "").trim();
    if (!text || text === "—") return "";
    // The API expects YYYY-MM-DD.
    if (/^\d{4}-\d{2}-\d{2}$/.test(text)) return text;
    const parsed = new Date(text);
    if (Number.isNaN(parsed.getTime())) return "";
    return `${parsed.getFullYear()}-${String(parsed.getMonth() + 1).padStart(2, "0")}-${String(parsed.getDate()).padStart(2, "0")}`;
}

/* =============================================================
   GET CURRENTLY DISPLAYED DOCTOR
============================================================= */

// function getDoctorCurrentlyDisplayed() {

//     const choiceId =
//         document.getElementById("profileChoiceId").textContent.trim();


//     const firstName =
//         document.getElementById("doctorFirstName").textContent.trim();


//     const middleName =
//         document.getElementById("doctorMiddleName").textContent.trim();


//     const lastName =
//         document.getElementById("doctorLastName").textContent.trim();


//     const gender =
//         document.getElementById("doctorGender").textContent.trim();


//     const dob =
//         document.getElementById("doctorDob").textContent.trim();


//     const aadhaar =
//         document.getElementById("doctorAadhaar").textContent.trim();


//     const profession =
//         document.getElementById("mainProfession").textContent.trim();


//     const doctor = {

//         choice_id: choiceId,

//         first_name: firstName,

//         middle_name: middleName,

//         last_name: lastName,

//         full_name:
//             document.getElementById("profileDoctorName").textContent.trim(),

//         gender: gender,

//         dob: dob,

//         aadhaar: aadhaar,

//         designation:
//             profession,

//         mobile:
//             "9876543210"

//     };


//     return doctor;

// }
function getDoctorCurrentlyDisplayed() {

    return currentDoctor;

}


/* =============================================================
   SEARCH STATUS
============================================================= */

function showSearchStatus(message, type) {
    const status = document.getElementById("doctorSearchStatus");
    if (!status) {
        console.warn("Add Doctor: doctorSearchStatus element is not currently in the DOM.", message);
        return;
    }

    const icons = {
        success: "fa-circle-check",
        error: "fa-circle-exclamation",
        loading: "fa-spinner fa-spin"
    };
    const icon = icons[type] || "fa-circle-info";

    status.style.display = "flex";
    status.className = "doctor-search-status " + type;
    status.replaceChildren();

    const iconElement = document.createElement("i");
    iconElement.className = "fa-solid " + icon;

    const textElement = document.createElement("span");
    textElement.textContent = String(message || "");

    status.append(iconElement, textElement);
}


/* =============================================================
   SET TEXT SAFELY
============================================================= */

function setText(id, value) {

    const element =
        document.getElementById(id);


    if (!element) {
        return;
    }


    element.textContent =
        value || "—";

}


/* =============================================================
   MASK AADHAAR
============================================================= */

function maskAadhaar(aadhaar) {

    if (!aadhaar) {
        return "—";
    }


    const value =
        String(aadhaar).replace(/\s/g, "");


    if (value.length < 4) {
        return "XXXX XXXX XXXX";
    }


    const lastFour =
        value.slice(-4);


    return `XXXX XXXX ${lastFour}`;

}


/* =============================================================
   HTML ESCAPE
============================================================= */

function escapeHtml(value) {

    if (value === null || value === undefined) {
        return "";
    }


    return String(value)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");

}


/* =============================================================
   TEMPORARY MOCK DATA
============================================================= */

// Mock data is intentionally disabled. Search results must come from the database.
function getMockDoctor() {
    return null;
}


/* =============================================================
   RENDER ADDED DOCTORS
============================================================= */

function renderAddedDoctors() {

    const section =
        document.getElementById("addedDoctorsSection");

    const tbody =
        document.getElementById("addedDoctorsTableBody");

    const count =
        document.getElementById("addedDoctorsCount");


    if (!section || !tbody) {

        return;

    }


    tbody.innerHTML = "";


    if (count) {

        count.textContent =
            addedDoctors.length;

    }


    if (addedDoctors.length === 0) {

        section.style.display = "none";

        return;

    }


    section.style.display = "block";


    addedDoctors.forEach(function (doctor, index) {

        const row =
            document.createElement("tr");


        row.innerHTML = `

            <td>
                <strong>
                    ${escapeHtml(doctor.first_name)}
                </strong>
            </td>

            <td>
                <strong>
                    ${escapeHtml(doctor.last_name)}
                </strong>
            </td>

            <td>
                ${escapeHtml(doctor.mobile || "—")}
            </td>

            <td>
                <span class="choice-id-badge">
                    ${escapeHtml(doctor.choice_id)}
                </span>
            </td>

            <td>
                ${escapeHtml(
                    maskAadhaar(doctor.aadhaar)
                )}
            </td>

            <td>
                ${escapeHtml(
                    doctor.profession?.main || "—"
                )}
            </td>

            <td>

                <button
                    type="button"
                    class="doctor-delete-btn"
                    data-index="${index}">

                    <i class="fa-solid fa-trash"></i>

                    Delete

                </button>

            </td>

        `;


        tbody.appendChild(row);

    });


    /* ---------------------------------------------------------
       Delete events
    --------------------------------------------------------- */

    tbody
        .querySelectorAll(".doctor-delete-btn")
        .forEach(function (button) {

            button.addEventListener(
                "click",
                function () {

                    const index =
                        Number(this.dataset.index);

                    confirmDeleteDoctor(index);

                }
            );

        });

}
/* =============================================================
   CONFIRM DELETE DOCTOR
============================================================= */

function confirmDeleteDoctor(index) {

    const doctor =
        addedDoctors[index];

    if (!doctor) {

        return;

    }

    showDoctorDeleteModal(
        doctor,
        index
    );

}


/* =============================================================
   DELETE DOCTOR
============================================================= */

function deleteDoctor(index) {

    if (
        index < 0 ||
        index >= addedDoctors.length
    ) {

        return;

    }


    const doctor =
        addedDoctors[index];


    /* ---------------------------------------------------------
       Remove doctor
    --------------------------------------------------------- */

    addedDoctors.splice(index, 1);


    /* ---------------------------------------------------------
       Refresh table
    --------------------------------------------------------- */

    renderAddedDoctors();


    /* ---------------------------------------------------------
       Close confirmation modal
    --------------------------------------------------------- */

    closeDoctorModal();


    /* ---------------------------------------------------------
       Show success message
    --------------------------------------------------------- */

    showDoctorModal(
        "Doctor Removed",
        doctor.full_name +
        " has been removed from this hospital.",
        "success"
    );

}
/* =============================================================
   SHOW SUCCESS / INFORMATION MODAL
============================================================= */

function showDoctorModal(title, message, type) {

    const modal =
        document.getElementById("doctorActionModal");


    const icon =
        document.getElementById("doctorModalIcon");


    const titleElement =
        document.getElementById("doctorModalTitle");


    const messageElement =
        document.getElementById("doctorModalMessage");


    const buttons =
        document.getElementById("doctorModalButtons");


    if (!modal) {

        return;

    }


    titleElement.textContent =
        title;


    messageElement.textContent =
        message;


    icon.className =
        "doctor-modal-icon " + type;


    if (type === "success") {

        icon.innerHTML =
            '<i class="fa-solid fa-check"></i>';

    }
    else if (type === "warning") {

        icon.innerHTML =
            '<i class="fa-solid fa-triangle-exclamation"></i>';

    }
    else {

        icon.innerHTML =
            '<i class="fa-solid fa-circle-info"></i>';

    }


    buttons.innerHTML = `

        <button
            type="button"
            class="doctor-modal-btn primary"
            id="doctorModalConfirmBtn">

            OK

        </button>

    `;


    modal.style.display =
        "flex";


    document
        .getElementById("doctorModalConfirmBtn")
        .addEventListener(
            "click",
            closeDoctorModal
        );

}


/* =============================================================
   SHOW DELETE CONFIRMATION
============================================================= */

function showDoctorDeleteModal(doctor, index) {

    const modal =
        document.getElementById("doctorActionModal");


    const icon =
        document.getElementById("doctorModalIcon");


    const titleElement =
        document.getElementById("doctorModalTitle");


    const messageElement =
        document.getElementById("doctorModalMessage");


    const buttons =
        document.getElementById("doctorModalButtons");


    icon.className =
        "doctor-modal-icon danger";


    icon.innerHTML =
        '<i class="fa-solid fa-trash"></i>';


    titleElement.textContent =
        "Remove Doctor?";


    messageElement.textContent =
        "Are you sure you want to remove " +
        doctor.full_name +
        " from this hospital? You can add this doctor again in the future.";


    buttons.innerHTML = `

        <button
            type="button"
            class="doctor-modal-btn secondary"
            id="cancelDeleteDoctorBtn">

            Cancel

        </button>


        <button
            type="button"
            class="doctor-modal-btn danger"
            id="confirmDeleteDoctorBtn">

            <i class="fa-solid fa-trash"></i>

            Delete Doctor

        </button>

    `;


    modal.style.display =
        "flex";


    document
        .getElementById("cancelDeleteDoctorBtn")
        .addEventListener(
            "click",
            closeDoctorModal
        );


    document
        .getElementById("confirmDeleteDoctorBtn")
        .addEventListener(
            "click",
            function () {

                deleteDoctor(index);

            }
        );

}


/* =============================================================
   CLOSE MODAL
============================================================= */

function closeDoctorModal() {

    const modal =
        document.getElementById("doctorActionModal");


    if (modal) {

        modal.style.display =
            "none";

    }

}

/* =============================================================
   DELEGATED EVENTS FOR DYNAMICALLY LOADED ADD DOCTOR SECTION
============================================================= */
(function installAddDoctorDelegatedEvents() {
    if (window.addDoctorDelegatedEventsInstalled) return;
    window.addDoctorDelegatedEventsInstalled = true;

    document.addEventListener("click", function (event) {
        const searchButton = event.target.closest("#searchDoctorBtn");
        if (searchButton) {
            event.preventDefault();
            const input = document.getElementById("doctorChoiceId");
            const choiceId = input ? input.value.trim() : "";
            if (!choiceId) {
                showSearchStatus("Please enter a Choice ID.", "error");
                return;
            }
            searchDoctor(choiceId);
            return;
        }

        const addButton = event.target.closest("#addDoctorBtn, #addDoctorBottomBtn");
        if (addButton) {
            event.preventDefault();
            addDoctor();
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key !== "Enter" || event.target.id !== "doctorChoiceId") return;
        event.preventDefault();
        const button = document.getElementById("searchDoctorBtn");
        if (button) button.click();
    });

    console.log("Add Doctor delegated events installed.");
})();
