/* ==========================================================
                    MR SCHEDULE MANAGEMENT
========================================================== */


/* ==========================================================
                    API CONFIGURATION
========================================================== */

const MR_SCHEDULE_API = {

    /*
        BACKEND:

        These endpoints are placeholders.

        Backend developer should create/connect:

        1. Get hospitals assigned to logged-in doctor
        2. Get MR schedules for selected hospital
        3. Add MR schedule
        4. Update MR schedule
        5. Delete MR schedule

        Every Add / Edit / Delete request should receive
        the logged-in doctor's Choice ID.
    */

    hospitals:
        "../../api/hospital-management/get-doctor-hospitals.php",

    getSchedules:
        "../../api/hospital-management/mr-schedule/get.php",

    addSchedule:
        "../../api/hospital-management/mr-schedule/add.php",

    updateSchedule:
        "../../api/hospital-management/mr-schedule/update.php",

    deleteSchedule:
        "../../api/hospital-management/mr-schedule/delete.php"

};


/* ==========================================================
                    DEMO HOSPITALS
========================================================== */

const MR_DEMO_HOSPITALS = [

    {
        id:"hospital_1",
        name:"City Care Hospital"
    },

    {
        id:"hospital_2",
        name:"Shree Multispeciality Hospital"
    }

];


/* ==========================================================
                    DEMO SCHEDULES
========================================================== */

let mrDemoSchedules = {

    hospital_1: [],

    hospital_2: []

};


/* ==========================================================
                    STATE
========================================================== */

let selectedMRHospitalId = "";

let pendingDeleteMR = null;

let editingMRId = null;


/*
    BACKEND:

    This value should eventually come from the
    logged-in doctor's session.

    Example:

    const loggedInDoctorChoiceId =
        loggedInUser.choice_id;

    For frontend demo we use a placeholder.
*/

// let loggedInDoctorChoiceId =
//     "DEMO-DOCTOR-CHOICE-ID";


/* ==========================================================
                    INITIALIZATION
========================================================== */

function initializeMrSchedule(){

    console.log(
        "MR Schedule section initialized."
    );


    const hospitalSelect =
        document.getElementById(
            "mrHospitalSelect"
        );


    if(!hospitalSelect){

        console.error(
            "MR Schedule: Hospital dropdown not found."
        );

        return;

    }


    hospitalSelect.addEventListener(
        "change",
        handleMRHospitalChange
    );


    const addButton =
        document.getElementById(
            "mrAddScheduleButton"
        );


    if(addButton){

        addButton.addEventListener(
            "click",
            addMRSchedule
        );

    }


    const deleteCancelButton =
        document.getElementById(
            "mrDeleteCancelButton"
        );


    if(deleteCancelButton){

        deleteCancelButton.addEventListener(
            "click",
            closeMRDeleteModal
        );

    }


    const deleteContinueButton =
        document.getElementById(
            "mrDeleteContinueButton"
        );


    if(deleteContinueButton){

        deleteContinueButton.addEventListener(
            "click",
            confirmDeleteMR
        );

    }


    loadMRHospitals();

}


/* ==========================================================
                    LOAD HOSPITALS
========================================================== */

async function loadMRHospitals(){

    try{

        const response =
            await fetch(
                MR_SCHEDULE_API.hospitals,
                {
                    method:"GET"
                }
            );


        if(!response.ok){

            throw new Error(
                "Hospital API unavailable"
            );

        }


        const result =
            await response.json();


        let hospitals = [];


        if(
            result &&
            Array.isArray(result.data)
        ){

            hospitals =
                result.data;

        }
        else if(
            Array.isArray(result)
        ){

            hospitals =
                result;

        }


        if(!hospitals.length){

            throw new Error(
                "No hospitals returned"
            );

        }


        populateMRHospitals(
            hospitals
        );


        console.log(
            "MR hospitals loaded:",
            hospitals
        );

    }
    catch(error){

        console.warn(
            "Hospital API unavailable. Using demo hospitals.",
            error
        );


        populateMRHospitals(
            MR_DEMO_HOSPITALS
        );

    }

}


/* ==========================================================
                    POPULATE HOSPITALS
========================================================== */

function populateMRHospitals(
    hospitals
){

    const select =
        document.getElementById(
            "mrHospitalSelect"
        );


    if(!select){

        return;

    }


    select.innerHTML = `
        <option value="">
            Select Hospital
        </option>
    `;


    hospitals.forEach(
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
                HOSPITAL CHANGE
========================================================== */

async function handleMRHospitalChange(
    event
){

    selectedMRHospitalId =
        event.target.value;


    const formCard =
        document.getElementById(
            "mrScheduleFormCard"
        );


    const tableCard =
        document.getElementById(
            "mrScheduleTableCard"
        );


    if(!selectedMRHospitalId){

        if(formCard){

            formCard.style.display =
                "none";

        }


        if(tableCard){

            tableCard.style.display =
                "none";

        }


        return;

    }


    if(formCard){

        formCard.style.display =
            "block";

    }


    if(tableCard){

        tableCard.style.display =
            "block";

    }


    clearMRForm();


    await loadMRSchedules(
        selectedMRHospitalId
    );

}


/* ==========================================================
                LOAD MR SCHEDULES
========================================================== */

async function loadMRSchedules(
    hospitalId
){

    try{

        const response =
            await fetch(
                MR_SCHEDULE_API.getSchedules +
                "?hospital_id=" +
                encodeURIComponent(
                    hospitalId
                ),
                {
                    method:"GET"
                }
            );


        if(!response.ok){

            throw new Error(
                "MR Schedule API unavailable"
            );

        }


        const result =
            await response.json();


        let schedules = [];


        if(
            result &&
            Array.isArray(result.data)
        ){

            schedules =
                result.data;

        }
        else if(
            Array.isArray(result)
        ){

            schedules =
                result;

        }


        renderMRSchedules(
            schedules
        );


    }
    catch(error){

        console.warn(
            "MR Schedule API unavailable. Using demo data.",
            error
        );


        const demoSchedules =
            mrDemoSchedules[
                hospitalId
            ] || [];


        renderMRSchedules(
            demoSchedules
        );

    }

}


/* ==========================================================
                    RENDER TABLE
========================================================== */

function renderMRSchedules(
    schedules
){

    const tbody =
        document.getElementById(
            "mrScheduleTableBody"
        );


    const emptyState =
        document.getElementById(
            "mrScheduleEmpty"
        );


    if(!tbody){

        return;

    }


    tbody.innerHTML = "";


    if(
        !schedules ||
        !schedules.length
    ){

        if(emptyState){

            emptyState.style.display =
                "block";

        }

        return;

    }


    if(emptyState){

        emptyState.style.display =
            "none";

    }


    schedules.forEach(
        (schedule,index) => {

            tbody.insertAdjacentHTML(
                "beforeend",
                createMRTableRow(
                    schedule,
                    index
                )
            );

        }
    );


    attachMRActions();

}


/* ==========================================================
                    CREATE TABLE ROW
========================================================== */
/* ==========================================================
                    CREATE TABLE ROW
========================================================== */

function createMRTableRow(
    schedule,
    index
){

    const scheduleId =
        escapeMRHtml(
            schedule.id ||
            schedule.schedule_id ||
            ""
        );


    const mrName =
        escapeMRHtml(
            schedule.mr_name ||
            ""
        );


    const company =
        escapeMRHtml(
            schedule.company_name ||
            ""
        );


    const weekDay =
        escapeMRHtml(
            schedule.week_day ||
            ""
        );


    const startTime =
        escapeMRHtml(
            schedule.start_time ||
            ""
        );


    const endTime =
        escapeMRHtml(
            schedule.end_time ||
            ""
        );


    /*
        CREATED BY
    */

    const addedByChoiceId =
        escapeMRHtml(
            schedule.added_by_choice_id ||
            schedule.created_by_choice_id ||
            ""
        );


    const addedByName =
        escapeMRHtml(
            schedule.added_by_name ||
            schedule.created_by_name ||
            "Current Doctor"
        );


    /*
        UPDATED BY
    */

    const updatedByChoiceId =
        escapeMRHtml(
            schedule.updated_by_choice_id ||
            ""
        );


    /*
        DELETED STATUS
    */

    const isDeleted =
        schedule.is_deleted === true ||
        schedule.is_deleted === 1 ||
        schedule.is_deleted === "1";


    /*
        DELETED BY
    */

    const deletedByChoiceId =
        escapeMRHtml(
            schedule.deleted_by_choice_id ||
            ""
        );


    const deletedByName =
        escapeMRHtml(
            schedule.deleted_by_name ||
            ""
        );


    const deletedAt =
        escapeMRHtml(
            schedule.deleted_at ||
            ""
        );


    /*
        ------------------------------------------------------
        DELETED RECORD
        ------------------------------------------------------
    */

    if(isDeleted){

        return `

            <tr
                data-schedule-id="${scheduleId}"
                class="mr-deleted-row"
            >

                <td>
                    ${index + 1}
                </td>


                <td>
                    ${mrName}
                </td>


                <td>
                    ${company}
                </td>


                <td>

                    <span class="mr-day-badge">
                        ${weekDay}
                    </span>

                </td>


                <td>

                    <span class="mr-time">
                        ${formatMRTime(startTime)}
                    </span>

                </td>


                <td>

                    <span class="mr-time">
                        ${formatMRTime(endTime)}
                    </span>

                </td>


                <td>

                    <div class="mr-deleted-by">

                        <span class="mr-deleted-by-title">

                            <i class="fa-solid fa-trash"></i>

                            Deleted

                        </span>


                        <span class="mr-deleted-by-id">

                            Choice ID:
                            ${deletedByChoiceId || "Not Available"}

                        </span>


                        ${
                            deletedAt
                            ? `
                                <span class="mr-deleted-date">
                                    ${deletedAt}
                                </span>
                            `
                            : ""
                        }

                    </div>

                </td>


                <td>

                    <span class="mr-deleted-badge">

                        <i class="fa-solid fa-circle-xmark"></i>

                        Deleted

                    </span>

                </td>

            </tr>

        `;

    }


    /*
        ------------------------------------------------------
        ACTIVE RECORD
        ------------------------------------------------------
    */

    return `

        <tr
            data-schedule-id="${scheduleId}"
        >

            <td>
                ${index + 1}
            </td>


            <td>
                ${mrName}
            </td>


            <td>
                ${company}
            </td>


            <td>

                <span class="mr-day-badge">
                    ${weekDay}
                </span>

            </td>


            <td>

                <span class="mr-time">
                    ${formatMRTime(startTime)}
                </span>

            </td>


            <td>

                <span class="mr-time">
                    ${formatMRTime(endTime)}
                </span>

            </td>


            <td>

                <div class="mr-added-by">

                    <span class="mr-added-by-name">
                        ${addedByName}
                    </span>

                    <span class="mr-added-by-id">

                        Choice ID:
                        ${addedByChoiceId || "Not Available"}

                    </span>


                    ${
                        updatedByChoiceId
                        ? `
                            <span class="mr-added-by-id">
                                Last Edited By:
                                ${updatedByChoiceId}
                            </span>
                        `
                        : ""
                    }

                </div>

            </td>


            <td>

                <div class="mr-action-group">

                    <button
                        type="button"
                        class="mr-edit-btn"
                        data-id="${scheduleId}"
                    >

                        <i class="fa-solid fa-pen"></i>

                        Edit

                    </button>


                    <button
                        type="button"
                        class="mr-delete-btn"
                        data-id="${scheduleId}"
                    >

                        <i class="fa-solid fa-trash"></i>

                        Delete

                    </button>

                </div>

            </td>

        </tr>

    `;

}

/* ==========================================================
                ATTACH TABLE ACTIONS
========================================================== */

function attachMRActions(){

    document
        .querySelectorAll(
            ".mr-edit-btn"
        )
        .forEach(
            button => {

                button.addEventListener(
                    "click",
                    function(){

                        editMRRecord(
                            this.dataset.id
                        );

                    }
                );

            }
        );


    document
        .querySelectorAll(
            ".mr-delete-btn"
        )
        .forEach(
            button => {

                button.addEventListener(
                    "click",
                    function(){

                        openMRDeleteModal(
                            this.dataset.id
                        );

                    }
                );

            }
        );

}


/* ==========================================================
                    EDIT RECORD
========================================================== */

function editMRRecord(
    scheduleId
){

    if(editingMRId){

        return;

    }


    const row =
        document.querySelector(
            `tr[data-schedule-id="${scheduleId}"]`
        );


    if(!row){

        return;

    }


    const schedule =
        findMRScheduleById(
            scheduleId
        );


    if(!schedule){

        return;

    }


    editingMRId =
        scheduleId;


    row.innerHTML = `

        <td>
            ${getRowNumber(row)}
        </td>


        <td>

            <input
                type="text"
                class="mr-edit-input"
                data-field="mr_name"
                value="${escapeMRHtml(
                    schedule.mr_name || ""
                )}"
            >

        </td>


        <td>

            <input
                type="text"
                class="mr-edit-input"
                data-field="company_name"
                value="${escapeMRHtml(
                    schedule.company_name || ""
                )}"
            >

        </td>


        <td>

            <select
                class="mr-edit-select"
                data-field="week_day"
            >

                ${createDayOptions(
                    schedule.week_day
                )}

            </select>

        </td>


        <td>

            <input
                type="time"
                class="mr-edit-input"
                data-field="start_time"
                value="${escapeMRHtml(
                    schedule.start_time || ""
                )}"
            >

        </td>


        <td>

            <input
                type="time"
                class="mr-edit-input"
                data-field="end_time"
                value="${escapeMRHtml(
                    schedule.end_time || ""
                )}"
            >

        </td>


        <td>

            <div class="mr-added-by">

                <span class="mr-added-by-name">
                    ${escapeMRHtml(
                        schedule.added_by_name ||
                        schedule.created_by_name ||
                        "Current Doctor"
                    )}
                </span>

                <span class="mr-added-by-id">
                    Choice ID:
                    ${escapeMRHtml(
                        schedule.added_by_choice_id ||
                        schedule.created_by_choice_id ||
                        loggedInDoctorChoiceId
                    )}
                </span>

            </div>

        </td>


        <td>

            <div class="mr-action-group">

                <button
                    type="button"
                    class="mr-save-btn"
                    data-id="${escapeMRHtml(
                        scheduleId
                    )}"
                >

                    <i class="fa-solid fa-check"></i>

                    Save

                </button>


                <button
                    type="button"
                    class="mr-cancel-edit-btn"
                >

                    <i class="fa-solid fa-xmark"></i>

                    Cancel

                </button>

            </div>

        </td>

    `;


    const saveButton =
        row.querySelector(
            ".mr-save-btn"
        );


    const cancelButton =
        row.querySelector(
            ".mr-cancel-edit-btn"
        );


    if(saveButton){

        saveButton.addEventListener(
            "click",
            function(){

                saveEditedMRRecord(
                    scheduleId,
                    row
                );

            }
        );

    }


    if(cancelButton){

        cancelButton.addEventListener(
            "click",
            function(){

                editingMRId = null;

                loadMRSchedules(
                    selectedMRHospitalId
                );

            }
        );

    }

}


/* ==========================================================
                SAVE EDITED RECORD
========================================================== */

async function saveEditedMRRecord(
    scheduleId,
    row
){

    const mrNameInput =
        row.querySelector(
            '[data-field="mr_name"]'
        );


    const companyInput =
        row.querySelector(
            '[data-field="company_name"]'
        );


    const weekDayInput =
        row.querySelector(
            '[data-field="week_day"]'
        );


    const startTimeInput =
        row.querySelector(
            '[data-field="start_time"]'
        );


    const endTimeInput =
        row.querySelector(
            '[data-field="end_time"]'
        );


    const mrName =
        mrNameInput.value.trim();


    const companyName =
        companyInput.value.trim();


    const weekDay =
        weekDayInput.value;


    const startTime =
        startTimeInput.value;


    const endTime =
        endTimeInput.value;


    if(!mrName){

        showMRToast(
            "Please enter MR name.",
            "error"
        );

        return;

    }


    if(!companyName){

        showMRToast(
            "Please enter company name.",
            "error"
        );

        return;

    }


    if(!weekDay){

        showMRToast(
            "Please select a week day.",
            "error"
        );

        return;

    }


    if(!startTime || !endTime){

        showMRToast(
            "Please select start and end time.",
            "error"
        );

        return;

    }


    if(startTime >= endTime){

        showMRToast(
            "End time must be after start time.",
            "error"
        );

        return;

    }


    const payload = {

        schedule_id:
            scheduleId,

        hospital_id:
            selectedMRHospitalId,

        mr_name:
            mrName,

        company_name:
            companyName,

        week_day:
            weekDay,

        start_time:
            startTime,

        end_time:
            endTime,

        /*
            IMPORTANT:

            Backend should use this Choice ID
            to identify who edited the record.

            Preferably backend should also obtain
            the authenticated Choice ID from session.
        */

        choice_id:
            loggedInDoctorChoiceId

    };


    try{

        const response =
            await fetch(
                MR_SCHEDULE_API.updateSchedule,
                {
                    method:"POST",

                    headers:{
                        "Content-Type":
                            "application/json"
                    },

                    body:
                        JSON.stringify(
                            payload
                        )
                }
            );


        if(!response.ok){

            throw new Error(
                "Update API unavailable"
            );

        }


        const result =
            await response.json();


        if(
            result &&
            result.success === false
        ){

            throw new Error(
                result.message ||
                "Unable to update schedule."
            );

        }


        editingMRId = null;


        showMRToast(
            "MR schedule updated successfully.",
            "success"
        );


        await loadMRSchedules(
            selectedMRHospitalId
        );


    }
    catch(error){

        console.warn(
            "Update API unavailable. Updating demo record.",
            error
        );


        updateDemoMRRecord(
            scheduleId,
            payload
        );


        editingMRId = null;


        showMRToast(
            "MR schedule updated successfully.",
            "success"
        );


        renderMRSchedules(
            mrDemoSchedules[
                selectedMRHospitalId
            ] || []
        );

    }

}


/* ==========================================================
                    ADD MR SCHEDULE
========================================================== */

async function addMRSchedule(){

    const mrNameInput =
        document.getElementById(
            "mrName"
        );


    const companyInput =
        document.getElementById(
            "mrCompany"
        );


    const weekDayInput =
        document.getElementById(
            "mrWeekDay"
        );


    const startTimeInput =
        document.getElementById(
            "mrStartTime"
        );


    const endTimeInput =
        document.getElementById(
            "mrEndTime"
        );


    if(!mrNameInput){

        return;

    }


    const mrName =
        mrNameInput.value.trim();


    const companyName =
        companyInput.value.trim();


    const weekDay =
        weekDayInput.value;


    const startTime =
        startTimeInput.value;


    const endTime =
        endTimeInput.value;


    if(!mrName){

        showMRToast(
            "Please enter MR name.",
            "error"
        );

        mrNameInput.focus();

        return;

    }


    if(!companyName){

        showMRToast(
            "Please enter company name.",
            "error"
        );

        companyInput.focus();

        return;

    }


    if(!weekDay){

        showMRToast(
            "Please select week day.",
            "error"
        );

        weekDayInput.focus();

        return;

    }


    if(!startTime || !endTime){

        showMRToast(
            "Please select start and end time.",
            "error"
        );

        return;

    }


    if(startTime >= endTime){

        showMRToast(
            "End time must be after start time.",
            "error"
        );

        return;

    }


    if(!selectedMRHospitalId){

        showMRToast(
            "Please select hospital.",
            "error"
        );

        return;

    }


    const payload = {

        hospital_id:
            selectedMRHospitalId,

        mr_name:
            mrName,

        company_name:
            companyName,

        week_day:
            weekDay,

        start_time:
            startTime,

        end_time:
            endTime,

        /*
            Choice ID of the doctor/user who added
            this schedule.

            Backend should ideally take this
            from authenticated session as well.
        */

        choice_id:
            loggedInDoctorChoiceId

    };


    try{

        const response =
            await fetch(
                MR_SCHEDULE_API.addSchedule,
                {
                    method:"POST",

                    headers:{
                        "Content-Type":
                            "application/json"
                    },

                    body:
                        JSON.stringify(
                            payload
                        )
                }
            );


        if(!response.ok){

            throw new Error(
                "Add API unavailable"
            );

        }


        const result =
            await response.json();


        if(
            result &&
            result.success === false
        ){

            throw new Error(
                result.message ||
                "Unable to add schedule."
            );

        }


        clearMRForm();


        showMRToast(
            "MR schedule added successfully.",
            "success"
        );


        await loadMRSchedules(
            selectedMRHospitalId
        );


    }
    catch(error){

        console.warn(
            "Add API unavailable. Using demo mode.",
            error
        );


        const demoSchedule = {

            id:
                "demo_mr_" +
                Date.now(),

            hospital_id:
                selectedMRHospitalId,

            mr_name:
                mrName,

            company_name:
                companyName,

            week_day:
                weekDay,

            start_time:
                startTime,

            end_time:
                endTime,

            added_by_name:
                "Current Doctor",

            added_by_choice_id:
                loggedInDoctorChoiceId

        };


        if(
            !mrDemoSchedules[
                selectedMRHospitalId
            ]
        ){

            mrDemoSchedules[
                selectedMRHospitalId
            ] = [];

        }


        mrDemoSchedules[
            selectedMRHospitalId
        ].push(
            demoSchedule
        );


        clearMRForm();


        showMRToast(
            "MR schedule added successfully.",
            "success"
        );


        renderMRSchedules(
            mrDemoSchedules[
                selectedMRHospitalId
            ]
        );

    }

}


/* ==========================================================
                    DELETE MODAL
========================================================== */

function openMRDeleteModal(
    scheduleId
){

    pendingDeleteMR =
        scheduleId;


    const modal =
        document.getElementById(
            "mrDeleteModal"
        );


    if(modal){

        modal.classList.add(
            "show"
        );

    }

}


/* ==========================================================
                    CLOSE DELETE MODAL
========================================================== */

function closeMRDeleteModal(){

    pendingDeleteMR =
        null;


    const modal =
        document.getElementById(
            "mrDeleteModal"
        );


    if(modal){

        modal.classList.remove(
            "show"
        );

    }

}


/* ==========================================================
                    CONFIRM DELETE
========================================================== */

async function confirmDeleteMR(){

    if(!pendingDeleteMR){

        return;

    }


    const scheduleId =
        pendingDeleteMR;


    closeMRDeleteModal();


    try{

        const response =
            await fetch(
                MR_SCHEDULE_API.deleteSchedule,
                {
                    method:"POST",

                    headers:{
                        "Content-Type":
                            "application/json"
                    },

                    body:
                        JSON.stringify({

                            schedule_id:
                                scheduleId,

                            hospital_id:
                                selectedMRHospitalId,

                            /*
                                Backend audit:
                                who deleted this record.
                            */

                            choice_id:
                                loggedInDoctorChoiceId

                        })
                }
            );


        if(!response.ok){

            throw new Error(
                "Delete API unavailable"
            );

        }


        const result =
            await response.json();


        if(
            result &&
            result.success === false
        ){

            throw new Error(
                result.message ||
                "Unable to delete schedule."
            );

        }


        showMRToast(
            "MR schedule deleted successfully.",
            "success"
        );


        await loadMRSchedules(
            selectedMRHospitalId
        );


    }
    catch(error){

        console.warn(
            "Delete API unavailable. Updating demo data.",
            error
        );


/* ==========================================================
        DEMO SOFT DELETE
========================================================== */

const schedules =
    mrDemoSchedules[
        selectedMRHospitalId
    ] || [];


const deletedRecord =
    schedules.find(
        schedule =>
            String(
                schedule.id
            ) ===
            String(
                scheduleId
            )
    );


if(deletedRecord){

    deletedRecord.is_deleted = 1;

    deletedRecord.deleted_by_choice_id =
        loggedInDoctorChoiceId;

    deletedRecord.deleted_by_name =
        "Current Doctor";

    deletedRecord.deleted_at =
        new Date().toLocaleString(
            "en-IN"
        );

}


/* DO NOT REMOVE THE RECORD */

showMRToast(
    "MR schedule deleted successfully.",
    "success"
);


renderMRSchedules(
    mrDemoSchedules[
        selectedMRHospitalId
    ] || []
);


        showMRToast(
            "MR schedule deleted successfully.",
            "success"
        );


        renderMRSchedules(
            mrDemoSchedules[
                selectedMRHospitalId
            ] || []
        );

    }

}


/* ==========================================================
                    FIND RECORD
========================================================== */

function findMRScheduleById(
    scheduleId
){

    const schedules =
        mrDemoSchedules[
            selectedMRHospitalId
        ] || [];


    return schedules.find(
        schedule =>
            String(
                schedule.id
            ) ===
            String(
                scheduleId
            )
    );

}


/* ==========================================================
                    UPDATE DEMO RECORD
========================================================== */

function updateDemoMRRecord(
    scheduleId,
    payload
){

    const schedules =
        mrDemoSchedules[
            selectedMRHospitalId
        ] || [];


    const record =
        schedules.find(
            schedule =>
                String(
                    schedule.id
                ) ===
                String(
                    scheduleId
                )
        );


    if(!record){

        return;

    }


    record.mr_name =
        payload.mr_name;


    record.company_name =
        payload.company_name;


    record.week_day =
        payload.week_day;


    record.start_time =
        payload.start_time;


    record.end_time =
        payload.end_time;


    record.edited_by_choice_id =
        payload.choice_id;


    record.added_by_choice_id =
        payload.choice_id;

}


/* ==========================================================
                    CLEAR FORM
========================================================== */

function clearMRForm(){

    const fields = [

        "mrName",
        "mrCompany",
        "mrWeekDay",
        "mrStartTime",
        "mrEndTime"

    ];


    fields.forEach(
        id => {

            const element =
                document.getElementById(
                    id
                );


            if(element){

                element.value = "";

            }

        }
    );

}


/* ==========================================================
                    DAY OPTIONS
========================================================== */

function createDayOptions(
    selectedDay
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


    return `

        <option value="">
            Select
        </option>

        ${
            days.map(
                day => `

                    <option
                        value="${day}"
                        ${
                            day === selectedDay
                            ? "selected"
                            : ""
                        }
                    >
                        ${day}
                    </option>

                `
            ).join("")
        }

    `;

}


/* ==========================================================
                    ROW NUMBER
========================================================== */

function getRowNumber(
    row
){

    let number = 1;


    let previous =
        row.previousElementSibling;


    while(previous){

        number++;

        previous =
            previous.previousElementSibling;

    }


    return number;

}


/* ==========================================================
                    FORMAT TIME
========================================================== */

function formatMRTime(
    time
){

    if(!time){

        return "-";

    }


    const parts =
        time.split(":");


    if(parts.length < 2){

        return time;

    }


    let hours =
        parseInt(
            parts[0],
            10
        );


    const minutes =
        parts[1];


    const suffix =
        hours >= 12
        ? "PM"
        : "AM";


    hours =
        hours % 12 || 12;


    return (
        hours +
        ":" +
        minutes +
        " " +
        suffix
    );

}


/* ==========================================================
                    TOAST
========================================================== */

function showMRToast(
    message,
    type = "success"
){

    const toast =
        document.getElementById(
            "mrScheduleToast"
        );


    const text =
        document.getElementById(
            "mrToastText"
        );


    const icon =
        document.getElementById(
            "mrToastIcon"
        );


    if(!toast || !text){

        return;

    }


    text.textContent =
        message;


    if(type === "error"){

        if(icon){

            icon.className =
                "fa-solid fa-circle-exclamation";

            icon.style.color =
                "#dc4c64";

        }

    }
    else{

        if(icon){

            icon.className =
                "fa-solid fa-circle-check";

            icon.style.color =
                "#16a36a";

        }

    }


    toast.classList.add(
        "show"
    );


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
                    ESCAPE HTML
========================================================== */

function escapeMRHtml(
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