/* ==========================================================
                SPECIAL OCCURRENCE
========================================================== */


/* ==========================================================
                DEMO / BACKEND MODE
========================================================== */

/*
    true
        = frontend demo data is used

    false
        = real backend APIs are used
*/


/* ==========================================================
                    API CONFIGURATION
========================================================== */

const USE_SPECIAL_DEMO_DATA = false;

const SPECIAL_API = {

    hospitals:
        "https://superadmin.livtara.in/master/hospital-management/api/special%20coccurrence/get-medical-firms.php",

    records:
        "https://superadmin.livtara.in/master/hospital-management/api/special%20coccurrence/get.php",

    save:
        "https://superadmin.livtara.in/master/hospital-management/api/special%20coccurrence/save.php",
    delete: 
        "https://superadmin.livtara.in/master/hospital-management/api/special%20coccurrence/delete.php"

};

/* ==========================================================
                    DEMO HOSPITALS
========================================================== */

const SPECIAL_DEMO_HOSPITALS = [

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

const SPECIAL_DEMO_RECORDS = [

    {
        id: "SP001",

        hospital_id: "1",

        hospital_name:
            "City Care Hospital",

        date:
            "2026-09-18",

        time:
            "10:00",

        description:
            "Special OPD visit",

        created_by_choice_id:
            "DR1001",

        created_by_role:
            "Doctor",

        created_at:
            "2026-09-16 10:15:00",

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
    },


    {
        id: "SP002",

        hospital_id: "2",

        hospital_name:
            "Shree Multispeciality Hospital",

        date:
            "2026-09-22",

        time:
            "14:30",

        description:
            "Additional consultation session",

        created_by_choice_id:
            "DR1001",

        created_by_role:
            "Doctor",

        created_at:
            "2026-09-16 11:20:00",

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
    },


    {
        id: "SP003",

        hospital_id:
            "3",

        hospital_name:
            "Amravati Medical Centre",

        date:
            "2026-10-05",

        time:
            "09:30",

        description:
            "Special health camp OPD",

        created_by_choice_id:
            "REC2002",

        created_by_role:
            "Receptionist",

        created_at:
            "2026-09-15 16:45:00",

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
    },


    {
        id: "SP004",

        hospital_id:
            "1",

        hospital_name:
            "City Care Hospital",

        date:
            "2026-09-12",

        time:
            "16:00",

        description:
            "Previous special consultation",

        created_by_choice_id:
            "DR1001",

        created_by_role:
            "Doctor",

        created_at:
            "2026-09-10 09:10:00",

        deleted_by_choice_id:
            "REC2002",

        deleted_by_role:
            "Receptionist",

        deleted_at:
            "2026-09-11 13:30:00",

        is_deleted:
            true,

        status:
            "deleted"
    }

];


/* ==========================================================
                    STATE
========================================================== */

let specialHospitals = [];

let specialOccurrences = [];

let editingSpecialId = null;


/* ==========================================================
                    INITIALIZE
========================================================== */

function initializeSpecialOccurrence(){

    console.log(
        "================================="
    );

    console.log(
        "Special Occurrence initialized"
    );

    console.log(
        "================================="
    );


    loadSpecialHospitals();

    setupSpecialEvents();

    setMinimumSpecialDate();

    loadSpecialOccurrences();

}


/* ==========================================================
                    HOSPITALS
========================================================== */

async function loadSpecialHospitals() {
    const select = document.getElementById("specialHospital");

    if (!select) {
        console.error("Dropdown element #specialHospital not found.");
        return;
    }

    select.innerHTML = '<option value="">Loading hospitals...</option>';

    try {
        const response = await fetch(SPECIAL_API.hospitals, {
            method: "GET",
            credentials: "include",
            headers: {
                "Accept": "application/json"
            },
            cache: "no-store"
        });

        const result = await response.json();

        console.log("Special hospitals API result:", result);

    if (!response.ok || !result.success || !Array.isArray(result.data)) {
    throw new Error(result.message || "Unable to load hospitals.");
}

        specialHospitals = result.data.map(hospital => ({
            id: String(hospital.id),
            name: hospital.firm_name
        }));

        select.innerHTML = '<option value="">Select hospital</option>';

        specialHospitals.forEach(hospital => {
            const option = document.createElement("option");
            option.value = hospital.id;
            option.textContent = hospital.name;
            select.appendChild(option);
        });

        console.log("Dropdown options:", select.options.length);
    } catch (error) {
        console.error("Hospital loading error:", error);
        select.innerHTML = '<option value="">Unable to load hospitals</option>';
    }
}


/* ==========================================================
                POPULATE HOSPITALS
========================================================== */

function populateSpecialHospitals(){

    const select =
        document.getElementById(
            "specialHospital"
        );


    if(!select){

        return;

    }


    select.innerHTML = `

        <option value="">
            Select hospital
        </option>

    `;


    specialHospitals.forEach(
        hospital => {

            const option =
                document.createElement(
                    "option"
                );


            option.value =
                hospital.id;


            option.textContent =
                hospital.name;


            select.appendChild(
                option
            );

        }
    );

}


/* ==========================================================
                LOAD OCCURRENCES
========================================================== */

async function loadSpecialOccurrences(){

    if(USE_SPECIAL_DEMO_DATA){

        specialOccurrences =
            SPECIAL_DEMO_RECORDS.map(
                record => ({
                    ...record
                })
            );


        renderSpecialOccurrences();

        return;

    }


    /*
    BACKEND:

    GET /api/hospital-management/special-occurrences

    Expected response:

    {
        success: true,
        records: [...]
    }
    */


    try{

       const response = await fetch(SPECIAL_API.records, {
    method: "GET",
    credentials: "include",
    headers: {
        "Accept": "application/json"
    },
    cache: "no-store"
});

        if(!response.ok){

            throw new Error(
                "Special occurrence API failed."
            );

        }


        const result =
            await response.json();


        if(
            result.success &&
            Array.isArray(result.records)
        ){

            specialOccurrences =
                result.records;

            renderSpecialOccurrences();

        }
        else{

            throw new Error(
                "Invalid occurrence API response."
            );

        }

    }
    catch(error){

        console.error(
            "Occurrence loading error:",
            error
        );


        specialOccurrences = [];

        renderSpecialOccurrences();


        showSpecialMessage(
            "Unable to load special occurrences.",
            "error"
        );

    }

}


/* ==========================================================
                    EVENTS
========================================================== */

function setupSpecialEvents(){

    const saveButton =
        document.getElementById(
            "saveSpecialButton"
        );


    const clearButton =
        document.getElementById(
            "clearSpecialButton"
        );


    const closeButton =
        document.getElementById(
            "specialModalClose"
        );


    const overlay =
        document.getElementById(
            "specialModalOverlay"
        );


    if(saveButton){

        saveButton.addEventListener(
            "click",
            saveSpecialOccurrence
        );

    }


    if(clearButton){

        clearButton.addEventListener(
            "click",
            clearSpecialForm
        );

    }


    if(closeButton){

        closeButton.addEventListener(
            "click",
            closeSpecialModal
        );

    }


    if(overlay){

        overlay.addEventListener(
            "click",
            function(event){

                if(
                    event.target === overlay
                ){

                    closeSpecialModal();

                }

            }
        );

    }


    document.addEventListener(
        "keydown",
        function(event){

            if(
                event.key === "Escape"
            ){

                closeSpecialModal();

            }

        }
    );

}


/* ==========================================================
                MINIMUM DATE
========================================================== */

function setMinimumSpecialDate(){

    const dateInput =
        document.getElementById(
            "specialDate"
        );


    if(!dateInput){

        return;

    }


    const today =
        getTodayString();


    dateInput.min =
        today;

}


/* ==========================================================
                    SAVE
========================================================== */

async function saveSpecialOccurrence(){

    clearSpecialMessage();


    const hospital =
        document.getElementById(
            "specialHospital"
        );


    const date =
        document.getElementById(
            "specialDate"
        );


    const time =
        document.getElementById(
            "specialTime"
        );


    const description =
        document.getElementById(
            "specialDescription"
        );


    if(
        !hospital ||
        !date ||
        !time ||
        !description
    ){

        return;

    }


    const hospitalId =
        hospital.value.trim();


    const selectedDate =
        date.value;


    const selectedTime =
        time.value;


    const descriptionValue =
        description.value.trim();


    /* ======================================================
                    REQUIRED VALIDATION
    ======================================================= */

    if(!hospitalId){

        showSpecialMessage(
            "Please select a hospital.",
            "error"
        );

        hospital.focus();

        return;

    }


    if(!selectedDate){

        showSpecialMessage(
            "Please select a date.",
            "error"
        );

        date.focus();

        return;

    }


    if(!selectedTime){

        showSpecialMessage(
            "Please select a time.",
            "error"
        );

        time.focus();

        return;

    }


    if(!descriptionValue){

        showSpecialMessage(
            "Please enter a description.",
            "error"
        );

        description.focus();

        return;

    }


    /* ======================================================
                PREVENT PREVIOUS DATE
    ======================================================= */

    const today =
        parseSpecialDate(
            getTodayString()
        );


    const selectedDateObject =
        parseSpecialDate(
            selectedDate
        );


    if(
        !selectedDateObject
    ){

        showSpecialMessage(
            "Please select a valid date.",
            "error"
        );

        date.focus();

        return;

    }


    if(
        selectedDateObject < today
    ){

        showSpecialMessage(
            "Special occurrence cannot be added for a previous date. Please select today or a future date.",
            "error"
        );

        date.focus();

        return;

    }


    /* ======================================================
                    DUPLICATE CHECK
    ======================================================= */

    const duplicate =
        findDuplicateSpecialOccurrence(
            hospitalId,
            selectedDate,
            selectedTime,
            editingSpecialId
        );


    if(duplicate){

        showSpecialMessage(
            "An active special occurrence already exists for this hospital, date and time.",
            "error"
        );

        return;

    }


    /* ======================================================
                    HOSPITAL NAME
    ======================================================= */

    const hospitalName =
        getSpecialHospitalName(
            hospitalId
        );


    /* ======================================================
                    EDIT MODE
    ======================================================= */

    if(editingSpecialId){

        await updateSpecialOccurrence(
            hospitalId,
            hospitalName,
            selectedDate,
            selectedTime,
            descriptionValue
        );

        return;

    }


    /* ======================================================
                    NEW RECORD
    ======================================================= */

    const newRecord = {

        id:
            generateSpecialId(),

        hospital_id:
            hospitalId,

        hospital_name:
            hospitalName,

        date:
            selectedDate,

        time:
            selectedTime,

        description:
            descriptionValue,

        created_by_choice_id:
            "CURRENT-CHOICE-ID",

        created_by_role:
            "Doctor",

        created_at:
            getSpecialDateTime(),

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


    /* ======================================================
                DEMO MODE
    ======================================================= */

    if(USE_SPECIAL_DEMO_DATA){

        specialOccurrences.push(
            newRecord
        );


        renderSpecialOccurrences();


        showSpecialMessage(
            "Special occurrence added successfully.",
            "success"
        );


        clearSpecialForm();

        return;

    }


    /* ======================================================
                    BACKEND POST
    ======================================================= */

    /*
    BACKEND:

    POST /api/hospital-management/special-occurrences

    JSON:

    {
        hospital_id,
        date,
        time,
        description
    }

    Backend should automatically add:

        created_by_choice_id
        created_by_role
        created_at
        is_deleted = 0
        status = active
    */



try {
    const response = await fetch(SPECIAL_API.save, {
        method: "POST",
        credentials: "include",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json"
        },
        body: JSON.stringify({
            hospital_id: hospitalId,
            date: selectedDate,
            time: selectedTime,
            description: descriptionValue
        })
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
        throw new Error(
            result.message || "Unable to add occurrence."
        );
    }

    showSpecialMessage(
        "Special occurrence added successfully.",
        "success"
    );

    clearSpecialForm();

    await loadSpecialOccurrences();

} catch (error) {
    console.error("Save occurrence error:", error);

    showSpecialMessage(
        error.message || "Unable to save special occurrence.",
        "error"
    );
}
}
/* ==========================================================
                    UPDATE
========================================================== */

async function updateSpecialOccurrence(
    hospitalId,
    hospitalName,
    date,
    time,
    description
){

    const record =
        specialOccurrences.find(
            item =>
                String(item.id) ===
                String(editingSpecialId)
        );


    if(!record){

        showSpecialMessage(
            "Occurrence record not found.",
            "error"
        );

        return;

    }


    if(USE_SPECIAL_DEMO_DATA){

        record.hospital_id =
            hospitalId;

        record.hospital_name =
            hospitalName;

        record.date =
            date;

        record.time =
            time;

        record.description =
            description;


        renderSpecialOccurrences();


        showSpecialMessage(
            "Special occurrence updated successfully.",
            "success"
        );


        clearSpecialForm();

        return;

    }


    /*
    BACKEND:

    PUT
    /api/hospital-management/special-occurrences/{id}

    JSON:

    {
        hospital_id,
        date,
        time,
        description
    }
    */


    try{

        const response =
            await fetch(
                SPECIAL_API.records +
                "/" +
                encodeURIComponent(
                    editingSpecialId
                ),
                {
                    method:"PUT",

                    headers:{
                        "Content-Type":
                            "application/json",

                        "Accept":
                            "application/json"
                    },

                    body:JSON.stringify({

                        hospital_id:
                            hospitalId,

                        date:
                            date,

                        time:
                            time,

                        description:
                            description

                    })
                }
            );


        const result =
            await response.json();


        if(
            !response.ok ||
            !result.success
        ){

            throw new Error(
                result.message ||
                "Unable to update occurrence."
            );

        }


        showSpecialMessage(
            "Special occurrence updated successfully.",
            "success"
        );


        clearSpecialForm();


        await loadSpecialOccurrences();

    }
    catch(error){

        console.error(
            "Update occurrence error:",
            error
        );


        showSpecialMessage(
            error.message ||
            "Unable to update occurrence.",
            "error"
        );

    }

}


/* ==========================================================
                    DELETE
========================================================== */

async function deleteSpecialOccurrence(id){

    const record =
        specialOccurrences.find(
            item =>
                String(item.id) ===
                String(id)
        );


    if(!record){

        return;

    }


    if(record.is_deleted){

        return;

    }


    const confirmed =
        window.confirm(
            "Are you sure you want to delete this special occurrence?"
        );


    if(!confirmed){

        return;

    }


    /* ======================================================
                    DEMO DELETE
    ======================================================= */

    if(USE_SPECIAL_DEMO_DATA){

        record.is_deleted =
            true;

        record.status =
            "deleted";

        record.deleted_by_choice_id =
            "CURRENT-CHOICE-ID";

        record.deleted_by_role =
            "Doctor";

        record.deleted_at =
            getSpecialDateTime();


        renderSpecialOccurrences();


        showSpecialMessage(
            "Special occurrence deleted successfully.",
            "success"
        );

        return;

    }


    
  /* ======================================================
                BACKEND DELETE
====================================================== */

try {
    const response = await fetch(
        "https://superadmin.livtara.in/master/hospital-management/api/special%20coccurrence/delete.php",
        {
            method: "POST",
            credentials: "include",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify({
                id: id
            })
        }
    );

    const result = await response.json();

    if (!response.ok || !result.success) {
        throw new Error(
            result.message || "Unable to delete occurrence."
        );
    }

    showSpecialMessage(
        "Special occurrence deleted successfully.",
        "success"
    );

    await loadSpecialOccurrences();

} catch (error) {
    console.error("Delete occurrence error:", error);

    showSpecialMessage(
        error.message || "Unable to delete occurrence.",
        "error"
    );
}
}
/* ==========================================================
                DUPLICATE CHECK
========================================================== */

function findDuplicateSpecialOccurrence(
    hospitalId,
    date,
    time,
    ignoreId = null
){

    return specialOccurrences.find(
        record => {

            if(record.is_deleted){

                return false;

            }


            if(
                ignoreId &&
                String(record.id) ===
                String(ignoreId)
            ){

                return false;

            }


            return (

                String(record.hospital_id) ===
                String(hospitalId)

                &&

                record.date ===
                date

                &&

                record.time ===
                time

            );

        }
    );

}


/* ==========================================================
                RENDER TABLE
========================================================== */

function renderSpecialOccurrences(){

    const table =
        document.getElementById(
            "specialOccurrencesTable"
        );


    const count =
        document.getElementById(
            "specialOccurrenceCount"
        );


    if(!table){

        return;

    }


    /*
        Main table:

        Current date
        +
        Future occurrences

        Deleted records remain visible
        if they belong to current/future
        records.

        Older deleted records are also
        kept if backend returns them,
        because they are audit records.
    */


    const todayString =
        getTodayString();


    const records =
        specialOccurrences
            .filter(
                record => {

                    if(!record.date){

                        return false;

                    }


                    /*
                        Keep current and future
                        occurrences.

                        Deleted records from
                        previous dates are also
                        retained so that the
                        audit trail remains visible
                        in demo data.
                    */

                    if(
                        record.is_deleted &&
                        record.date < todayString
                    ){

                        return true;

                    }


                    return (
                        record.date >=
                        todayString
                    );

                }
            )
            .sort(
                function(a,b){

                    const first =
                        new Date(
                            a.date +
                            "T" +
                            a.time
                        );

                    const second =
                        new Date(
                            b.date +
                            "T" +
                            b.time
                        );


                    return first - second;

                }
            );


    if(count){

        count.textContent =
            records.length;

    }


    if(!records.length){

        table.innerHTML = `

            <tr>

                <td
                    colspan="8"
                    class="hm-special-empty-cell"
                >

                    <i class="fa-regular fa-calendar"></i>

                    <strong>
                        No current or upcoming occurrences
                    </strong>

                    <span>
                        Add a special occurrence using
                        the form above.
                    </span>

                </td>

            </tr>

        `;

        return;

    }


    table.innerHTML =
        records
            .map(
                createSpecialRow
            )
            .join("");

}


/* ==========================================================
                CREATE TABLE ROW
========================================================== */

function createSpecialRow(record){

    const deleted =
        Boolean(record.is_deleted);


    const rowClass =
        deleted
            ? "special-deleted-row"
            : "";


    const statusHTML =
        deleted

            ? `
                <span
                    class="hm-special-status deleted"
                >
                    Deleted
                </span>
              `

            : `
                <span
                    class="hm-special-status active"
                >
                    Active
                </span>
              `;


    const addedBy =
        escapeSpecialHTML(
            record.created_by_choice_id ||
            "-"
        );


    const addedRole =
        escapeSpecialHTML(
            record.created_by_role ||
            ""
        );


    const deletedBy =
        escapeSpecialHTML(
            record.deleted_by_choice_id ||
            "-"
        );


    const deletedRole =
        escapeSpecialHTML(
            record.deleted_by_role ||
            ""
        );


    const description =
        escapeSpecialHTML(
            record.description ||
            "-"
        );


    const hospitalName =
        escapeSpecialHTML(
            record.hospital_name ||
            getSpecialHospitalName(
                record.hospital_id
            )
        );


    const actionHTML =
        deleted

            ? `
                <div class="hm-special-action-group">

                    <button
                        type="button"
                        class="hm-special-action-btn
                               hm-special-view-btn"
                        title="View details"
                        onclick="viewSpecialOccurrence('${escapeSpecialAttribute(record.id)}')"
                    >

                        <i class="fa-regular fa-eye"></i>

                    </button>

                </div>
              `

            : `
                <div class="hm-special-action-group">

                    <button
                        type="button"
                        class="hm-special-action-btn
                               hm-special-view-btn"
                        title="View details"
                        onclick="viewSpecialOccurrence('${escapeSpecialAttribute(record.id)}')"
                    >

                        <i class="fa-regular fa-eye"></i>

                    </button>


                    <button
                        type="button"
                        class="hm-special-action-btn
                               hm-special-edit-btn"
                        title="Edit occurrence"
                        onclick="editSpecialOccurrence('${escapeSpecialAttribute(record.id)}')"
                    >

                        <i class="fa-solid fa-pen"></i>

                    </button>


                    <button
                        type="button"
                        class="hm-special-action-btn
                               hm-special-delete-btn"
                        title="Delete occurrence"
                        onclick="deleteSpecialOccurrence('${escapeSpecialAttribute(record.id)}')"
                    >

                        <i class="fa-solid fa-trash"></i>

                    </button>

                </div>
              `;


    return `

        <tr class="${rowClass}">


            <td>

                ${formatSpecialDate(record.date)}

            </td>


            <td>

                ${formatSpecialTime(record.time)}

            </td>


            <td>

                ${hospitalName}

            </td>


            <td>

                <div class="hm-special-description">

                    ${description}

                </div>

            </td>


            <td>

                <div class="hm-special-choice-id">

                    ${addedBy}

                    ${
                        addedRole
                            ? `
                                <span
                                    class="hm-special-role"
                                >
                                    ${addedRole}
                                </span>
                              `
                            : ""
                    }

                </div>

            </td>


            <td>

                ${statusHTML}

            </td>


            <td>

                <div class="hm-special-choice-id">

                    ${
                        deletedBy === "-"
                            ? "-"
                            : deletedBy
                    }

                    ${
                        deletedBy !== "-" &&
                        deletedRole
                            ? `
                                <span
                                    class="hm-special-role"
                                >
                                    ${deletedRole}
                                </span>
                              `
                            : ""
                    }

                </div>

            </td>


            <td>

                ${actionHTML}

            </td>


        </tr>

    `;

}


/* ==========================================================
                    EDIT
========================================================== */

function editSpecialOccurrence(id){

    const record =
        specialOccurrences.find(
            item =>
                String(item.id) ===
                String(id)
        );


    if(!record){

        return;

    }


    if(record.is_deleted){

        return;

    }


    const hospital =
        document.getElementById(
            "specialHospital"
        );


    const date =
        document.getElementById(
            "specialDate"
        );


    const time =
        document.getElementById(
            "specialTime"
        );


    const description =
        document.getElementById(
            "specialDescription"
        );


    if(
        !hospital ||
        !date ||
        !time ||
        !description
    ){

        return;

    }


    hospital.value =
        record.hospital_id;


    date.value =
        record.date;


    time.value =
        record.time;


    description.value =
        record.description;


    editingSpecialId =
        record.id;


    const title =
        document.getElementById(
            "specialFormTitle"
        );


    const buttonText =
        document.getElementById(
            "saveSpecialButtonText"
        );


    if(title){

        title.textContent =
            "Edit Special Occurrence";

    }


    if(buttonText){

        buttonText.textContent =
            "Update Occurrence";

    }


    clearSpecialMessage();


    window.scrollTo({

        top:
            document.getElementById(
                "specialOccurrencePage"
            ).offsetTop - 20,

        behavior:
            "smooth"

    });

}


/* ==========================================================
                    CLEAR FORM
========================================================== */

function clearSpecialForm(){

    const hospital =
        document.getElementById(
            "specialHospital"
        );


    const date =
        document.getElementById(
            "specialDate"
        );


    const time =
        document.getElementById(
            "specialTime"
        );


    const description =
        document.getElementById(
            "specialDescription"
        );


    if(hospital){

        hospital.value = "";

    }


    if(date){

        date.value = "";

    }


    if(time){

        time.value = "";

    }


    if(description){

        description.value = "";

    }


    editingSpecialId =
        null;


    const title =
        document.getElementById(
            "specialFormTitle"
        );


    const buttonText =
        document.getElementById(
            "saveSpecialButtonText"
        );


    if(title){

        title.textContent =
            "Add Special Occurrence";

    }


    if(buttonText){

        buttonText.textContent =
            "Add Occurrence";

    }

}


/* ==========================================================
                VIEW DETAILS
========================================================== */

function viewSpecialOccurrence(id){

    const record =
        specialOccurrences.find(
            item =>
                String(item.id) ===
                String(id)
        );


    if(!record){

        return;

    }


    const title =
        document.getElementById(
            "specialModalTitle"
        );


    const content =
        document.getElementById(
            "specialModalContent"
        );


    const overlay =
        document.getElementById(
            "specialModalOverlay"
        );


    if(
        !title ||
        !content ||
        !overlay
    ){

        return;

    }


    title.textContent =
        record.description ||
        "Special Occurrence";


    const status =
        record.is_deleted
            ? "Deleted"
            : "Active";


    content.innerHTML = `

        <div class="hm-special-detail-grid">


            <div class="hm-special-detail-item">

                <span
                    class="hm-special-detail-label"
                >
                    Hospital
                </span>

                <div
                    class="hm-special-detail-value"
                >
                    ${escapeSpecialHTML(
                        record.hospital_name ||
                        "-"
                    )}
                </div>

            </div>


            <div class="hm-special-detail-item">

                <span
                    class="hm-special-detail-label"
                >
                    Status
                </span>

                <div
                    class="hm-special-detail-value"
                >
                    ${status}
                </div>

            </div>


            <div class="hm-special-detail-item">

                <span
                    class="hm-special-detail-label"
                >
                    Date
                </span>

                <div
                    class="hm-special-detail-value"
                >
                    ${formatSpecialDate(
                        record.date
                    )}
                </div>

            </div>


            <div class="hm-special-detail-item">

                <span
                    class="hm-special-detail-label"
                >
                    Time
                </span>

                <div
                    class="hm-special-detail-value"
                >
                    ${formatSpecialTime(
                        record.time
                    )}
                </div>

            </div>


            <div
                class="hm-special-detail-item full"
            >

                <span
                    class="hm-special-detail-label"
                >
                    Description
                </span>

                <div
                    class="hm-special-detail-value"
                >
                    ${escapeSpecialHTML(
                        record.description ||
                        "-"
                    )}
                </div>

            </div>


            <div class="hm-special-detail-item">

                <span
                    class="hm-special-detail-label"
                >
                    Added By Choice ID
                </span>

                <div
                    class="hm-special-detail-value"
                >
                    ${escapeSpecialHTML(
                        record.created_by_choice_id ||
                        "-"
                    )}
                </div>

            </div>


            <div class="hm-special-detail-item">

                <span
                    class="hm-special-detail-label"
                >
                    Added By Role
                </span>

                <div
                    class="hm-special-detail-value"
                >
                    ${escapeSpecialHTML(
                        record.created_by_role ||
                        "-"
                    )}
                </div>

            </div>


            <div class="hm-special-detail-item">

                <span
                    class="hm-special-detail-label"
                >
                    Created At
                </span>

                <div
                    class="hm-special-detail-value"
                >
                    ${escapeSpecialHTML(
                        record.created_at ||
                        "-"
                    )}
                </div>

            </div>


            <div class="hm-special-detail-item">

                <span
                    class="hm-special-detail-label"
                >
                    Deleted By Choice ID
                </span>

                <div
                    class="hm-special-detail-value"
                >
                    ${escapeSpecialHTML(
                        record.deleted_by_choice_id ||
                        "-"
                    )}
                </div>

            </div>


            <div class="hm-special-detail-item">

                <span
                    class="hm-special-detail-label"
                >
                    Deleted By Role
                </span>

                <div
                    class="hm-special-detail-value"
                >
                    ${escapeSpecialHTML(
                        record.deleted_by_role ||
                        "-"
                    )}
                </div>

            </div>


            <div class="hm-special-detail-item">

                <span
                    class="hm-special-detail-label"
                >
                    Deleted At
                </span>

                <div
                    class="hm-special-detail-value"
                >
                    ${escapeSpecialHTML(
                        record.deleted_at ||
                        "-"
                    )}
                </div>

            </div>


        </div>

    `;


    overlay.style.display =
        "flex";

}


/* ==========================================================
                CLOSE MODAL
========================================================== */

function closeSpecialModal(){

    const overlay =
        document.getElementById(
            "specialModalOverlay"
        );


    if(overlay){

        overlay.style.display =
            "none";

    }

}


/* ==========================================================
                SUCCESS / ERROR MESSAGE
========================================================== */

function showSpecialMessage(
    message,
    type
){

    const box =
        document.getElementById(
            "specialFormMessage"
        );


    if(!box){

        return;

    }


    box.textContent =
        message;


    box.className =
        "hm-special-message " +
        type;


    box.style.display =
        "block";

}


function clearSpecialMessage(){

    const box =
        document.getElementById(
            "specialFormMessage"
        );


    if(!box){

        return;

    }


    box.textContent =
        "";


    box.style.display =
        "none";


    box.className =
        "hm-special-message";

}


/* ==========================================================
                HOSPITAL NAME
========================================================== */

function getSpecialHospitalName(
    hospitalId
){

    const hospital =
        specialHospitals.find(
            item =>
                String(item.id) ===
                String(hospitalId)
        );


    if(hospital){

        return hospital.name;

    }


    return "Unknown Hospital";

}


/* ==========================================================
                    DATE HELPERS
========================================================== */

function getTodayString(){

    const today =
        new Date();


    const year =
        today.getFullYear();


    const month =
        String(
            today.getMonth() + 1
        ).padStart(
            2,
            "0"
        );


    const day =
        String(
            today.getDate()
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


function parseSpecialDate(
    dateString
){

    if(!dateString){

        return null;

    }


    const parts =
        dateString.split("-");


    if(parts.length !== 3){

        return null;

    }


    const year =
        Number(parts[0]);


    const month =
        Number(parts[1]);


    const day =
        Number(parts[2]);


    const date =
        new Date(
            year,
            month - 1,
            day
        );


    date.setHours(
        0,
        0,
        0,
        0
    );


    return date;

}


/* ==========================================================
                FORMAT DATE
========================================================== */

function formatSpecialDate(
    dateString
){

    if(!dateString){

        return "-";

    }


    const parts =
        dateString.split("-");


    if(parts.length !== 3){

        return dateString;

    }


    return (
        parts[2] +
        "/" +
        parts[1] +
        "/" +
        parts[0]
    );

}


/* ==========================================================
                FORMAT TIME
========================================================== */

function formatSpecialTime(time){

    if(!time){

        return "-";

    }

    const parts = String(time).split(":");

    if(parts.length < 2){

        return time;

    }

    const hours =
        String(parts[0]).padStart(2, "0");

    const minutes =
        String(parts[1]).padStart(2, "0");

    return `${hours}:${minutes}`;

}


/* ==========================================================
                CURRENT DATETIME
========================================================== */

function getSpecialDateTime(){

    const now =
        new Date();


    const year =
        now.getFullYear();


    const month =
        String(
            now.getMonth() + 1
        ).padStart(
            2,
            "0"
        );


    const day =
        String(
            now.getDate()
        ).padStart(
            2,
            "0"
        );


    const hours =
        String(
            now.getHours()
        ).padStart(
            2,
            "0"
        );


    const minutes =
        String(
            now.getMinutes()
        ).padStart(
            2,
            "0"
        );


    const seconds =
        String(
            now.getSeconds()
        ).padStart(
            2,
            "0"
        );


    return (
        year +
        "-" +
        month +
        "-" +
        day +
        " " +
        hours +
        ":" +
        minutes +
        ":" +
        seconds
    );

}


/* ==========================================================
                GENERATE DEMO ID
========================================================== */

function generateSpecialId(){

    return (
        "SP" +
        Date.now()
    );

}


/* ==========================================================
                ESCAPE HTML
========================================================== */

function escapeSpecialHTML(
    value
){

    if(value === null ||
       value === undefined){

        return "";

    }


    return String(value)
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
                ESCAPE ATTRIBUTE
========================================================== */

function escapeSpecialAttribute(
    value
){

    return String(value)
        .replace(
            /\\/g,
            "\\\\"
        )
        .replace(
            /'/g,
            "\\'"
        );

}