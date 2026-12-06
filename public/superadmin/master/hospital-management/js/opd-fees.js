/* ==========================================================
                    OPD FEES MANAGEMENT
========================================================== */


/* ==========================================================
                    API ENDPOINTS
========================================================== */

const OPD_FEES_API = {

    hospitals:
        "../../api/hospital-management/get-doctor-hospitals.php",

    getFees:
        "../../api/hospital-management/opd-fees/get.php",

    saveFee:
        "../../api/hospital-management/opd-fees/save.php"

};


/* ==========================================================
                    OPD CATEGORIES
========================================================== */

const OPD_CATEGORIES = [

    {
        id: "fresher_patient",
        name: "Fresher Patient"
    },

    {
        id: "routine_patient",
        name: "Routine Patient"
    },

    {
        id: "informal_consultant",
        name: "Informal Consultant"
    }

];


/* ==========================================================
                    DEMO HOSPITALS
========================================================== */

const DEMO_HOSPITALS = [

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
                    DEMO FEE DATA
========================================================== */

/*
    IMPORTANT:

    Every OPD category has its OWN configuration.

    Example:

    routine_patient
        fee
        effective_from
        new_patient_months
        description

    medical_representative
        fee
        effective_from
        new_patient_months
        description

    They are completely independent.
*/

let demoOpdFees = {

    hospital_1: {


        fresher_patient: {

            fee: "",

            effective_from: "",

            new_patient_months: "",

            description: ""

        },


        routine_patient: {

            fee: "",

            effective_from: "",

            new_patient_months: "",

            description: ""

        },





        informal_consultant: {

            fee: "",

            effective_from: "",

            new_patient_months: "",

            description: ""

        }

    },


    hospital_2: {



        fresher_patient: {

            fee: "",

            effective_from: "",

            new_patient_months: "",

            description: ""

        },


        routine_patient: {

            fee: "",

            effective_from: "",

            new_patient_months: "",

            description: ""

        },


        informal_consultant: {

            fee: "",

            effective_from: "",

            new_patient_months: "",

            description: ""

        }

    }

};


/* ==========================================================
                    STATE
========================================================== */

let selectedHospitalId = "";

let selectedCategoryId = "";

let pendingAction = null;

let currentOpdFees = null;


/*
    BACKEND:

    This should ultimately come from the
    authenticated doctor's backend session.
*/

// const loggedInDoctorChoiceId =
//     "DEMO-DOCTOR-CHOICE-ID";


/* ==========================================================
                    INITIALIZATION
========================================================== */

function initializeOpdFees(){

    console.log(
        "OPD Fees section initialized."
    );


    const hospitalSelect =
        document.getElementById(
            "opdHospitalSelect"
        );


    if(!hospitalSelect){

        console.error(
            "OPD Fees: Hospital dropdown not found."
        );

        return;

    }


    hospitalSelect.addEventListener(
        "change",
        handleHospitalChange
    );


    const categorySaveButton =
        document.getElementById(
            "opdCategorySaveButton"
        );


    if(categorySaveButton){

        categorySaveButton.addEventListener(
            "click",
            prepareCategorySave
        );

    }


    const categoryCloseButton =
        document.getElementById(
            "opdCategoryCloseButton"
        );


    if(categoryCloseButton){

        categoryCloseButton.addEventListener(
            "click",
            closeCategoryEditModal
        );

    }


    const categoryCancelButton =
        document.getElementById(
            "opdCategoryCancelButton"
        );


    if(categoryCancelButton){

        categoryCancelButton.addEventListener(
            "click",
            closeCategoryEditModal
        );

    }


    const confirmCancelButton =
        document.getElementById(
            "opdFeesCancelBtn"
        );


    if(confirmCancelButton){

        confirmCancelButton.addEventListener(
            "click",
            closeConfirmationModal
        );

    }


    const confirmContinueButton =
        document.getElementById(
            "opdFeesContinueBtn"
        );


    if(confirmContinueButton){

        confirmContinueButton.addEventListener(
            "click",
            handleConfirmationContinue
        );

    }


    loadHospitals();

}


/* ==========================================================
                    LOAD HOSPITALS
========================================================== */

async function loadHospitals(){

    try{

        const response =
            await fetch(
                OPD_FEES_API.hospitals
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
            result &&
            Array.isArray(result.hospitals)
        ){

            hospitals =
                result.hospitals;

        }


        if(!hospitals.length){

            throw new Error(
                "No hospitals received"
            );

        }


        populateHospitals(
            hospitals
        );

    }
    catch(error){

        console.warn(
            "Hospital API unavailable. Using demo hospitals.",
            error
        );


        populateHospitals(
            DEMO_HOSPITALS
        );

    }

}


/* ==========================================================
                    POPULATE HOSPITALS
========================================================== */

function populateHospitals(
    hospitals
){

    const select =
        document.getElementById(
            "opdHospitalSelect"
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
                hospital.id ??
                hospital.hospital_id;


            option.textContent =
                hospital.name ??
                hospital.hospital_name ??
                "Hospital";


            select.appendChild(
                option
            );

        }
    );


    console.log(
        "Hospitals populated:",
        hospitals
    );

}


/* ==========================================================
                    HOSPITAL CHANGE
========================================================== */

function handleHospitalChange(
    event
){

    selectedHospitalId =
        event.target.value;


    const feesCard =
        document.getElementById(
            "opdFeesCard"
        );


    if(!selectedHospitalId){

        if(feesCard){

            feesCard.style.display =
                "none";

        }

        currentOpdFees = null;

        return;

    }


    if(feesCard){

        feesCard.style.display =
            "block";

    }


    loadHospitalFees(
        selectedHospitalId
    );

}


/* ==========================================================
                    LOAD HOSPITAL FEES
========================================================== */

async function loadHospitalFees(
    hospitalId
){

    try{

        const response =
            await fetch(
                OPD_FEES_API.getFees +
                "?hospital_id=" +
                encodeURIComponent(
                    hospitalId
                )
            );


        if(!response.ok){

            throw new Error(
                "Fees API unavailable"
            );

        }


        const result =
            await response.json();


        if(
            !result ||
            result.success !== true
        ){

            throw new Error(
                "Invalid fee response"
            );

        }


        currentOpdFees =
            normalizeBackendData(
                result.data
            );


        renderFeesTable(
            currentOpdFees
        );


        console.log(
            "OPD fees loaded:",
            currentOpdFees
        );

    }
    catch(error){

        console.warn(
            "Fees API unavailable. Using demo fees.",
            error
        );


        currentOpdFees =
            cloneData(
                demoOpdFees[
                    hospitalId
                ] ||
                createEmptyHospitalFees()
            );


        renderFeesTable(
            currentOpdFees
        );

    }

}


/* ==========================================================
                    CREATE EMPTY HOSPITAL FEES
========================================================== */

function createEmptyHospitalFees(){

    const data = {};


    OPD_CATEGORIES.forEach(
        category => {

            data[
                category.id
            ] = {

                fee: "",

                effective_from: "",

                new_patient_months: "",

                description: ""

            };

        }
    );


    return data;

}


/* ==========================================================
                    NORMALIZE BACKEND DATA
========================================================== */

function normalizeBackendData(
    data
){

    const normalized =
        createEmptyHospitalFees();


    if(!data){

        return normalized;

    }


    /*
        Expected backend response:

        {
            "anyone_patient": {
                "fee": 300,
                "effective_from": "2026-10-01",
                "new_patient_months": "",
                "description": ""
            },

            "routine_patient": {
                "fee": 100,
                "effective_from": "2026-10-01",
                "new_patient_months": 2,
                "description": "..."
            },

            "medical_representative": {
                "fee": 800,
                "effective_from": "2026-10-15",
                "new_patient_months": "",
                "description": "..."
            }
        }

    */


    if(
        typeof data === "object" &&
        !Array.isArray(data)
    ){

        OPD_CATEGORIES.forEach(
            category => {

                const item =
                    data[
                        category.id
                    ];


                if(
                    item &&
                    typeof item === "object"
                ){

                    normalized[
                        category.id
                    ] = {

                        fee:
                            item.fee ??
                            "",

                        effective_from:
                            item.effective_from ??
                            "",

                        new_patient_months:
                            item.new_patient_months ??
                            "",

                        description:
                            item.description ??
                            ""

                    };

                }

            }
        );

    }


    /*
        Also support backend returning:

        data: [
            {
                category_id: "routine_patient",
                fee: 100,
                effective_from: "...",
                new_patient_months: 2,
                description: "..."
            }
        ]
    */

    if(
        Array.isArray(data)
    ){

        data.forEach(
            item => {

                if(
                    !item.category_id
                ){

                    return;

                }


                if(
                    !normalized[
                        item.category_id
                    ]
                ){

                    return;

                }


                normalized[
                    item.category_id
                ] = {

                    fee:
                        item.fee ??
                        "",

                    effective_from:
                        item.effective_from ??
                        "",

                    new_patient_months:
                        item.new_patient_months ??
                        "",

                    description:
                        item.description ??
                        ""

                };

            }
        );

    }


    return normalized;

}


/* ==========================================================
                    RENDER TABLE
========================================================== */

function renderFeesTable(
    fees
){

    const tbody =
        document.getElementById(
            "opdFeesTableBody"
        );


    if(!tbody){
        return;
    }


    tbody.innerHTML = "";
    console.log("Active OPD Categories:", OPD_CATEGORIES);


    OPD_CATEGORIES.forEach(
        (
            category,
            index
        ) => {

            const categoryData =
                fees[
                    category.id
                ] ||
                {

                    fee: "",

                    effective_from: "",

                    new_patient_months: "",

                    description: ""

                };


            const row =
                document.createElement(
                    "tr"
                );


            let feeHTML = "";


            if(
                categoryData.fee === "" ||
                categoryData.fee === null ||
                categoryData.fee === undefined
            ){

                feeHTML = `

                    <span class="opd-no-fee">
                        —
                    </span>

                `;

            }
            else{

                feeHTML = `

                    <span class="opd-fee-display">

                        <span class="currency">
                            ₹
                        </span>

                        ${formatAmount(
                            categoryData.fee
                        )}

                    </span>

                `;

            }


            row.innerHTML = `

                <td>
                    ${index + 1}
                </td>

                <td>
                    ${escapeHTML(
                        category.name
                    )}
                </td>

                <td>
                    ${feeHTML}
                </td>

                <td>

                    <button
                        type="button"
                        class="opd-edit-btn"
                        data-category-id="${category.id}"
                    >

                        <i class="bi bi-pencil-square"></i>

                        Edit

                    </button>

                </td>

            `;


            tbody.appendChild(
                row
            );

        }
    );


    attachEditButtons();

}


/* ==========================================================
                    ATTACH EDIT BUTTONS
========================================================== */

function attachEditButtons(){

    document
        .querySelectorAll(
            ".opd-edit-btn"
        )
        .forEach(
            button => {

                button.addEventListener(
                    "click",
                    function(){

                        const categoryId =
                            this.dataset.categoryId;


                        openCategoryEditModal(
                            categoryId
                        );

                    }
                );

            }
        );

}


/* ==========================================================
                    OPEN CATEGORY MODAL
========================================================== */

function openCategoryEditModal(
    categoryId
){

    if(!selectedHospitalId){

        showToast(
            "Please select a hospital first.",
            true
        );

        return;

    }


    const category =
        OPD_CATEGORIES.find(
            item =>
                item.id ===
                categoryId
        );


    if(!category){

        return;

    }


    selectedCategoryId =
        categoryId;


    const data =
        currentOpdFees?.[
            categoryId
        ] ||
        {

            fee: "",

            effective_from: "",

            new_patient_months: "",

            description: ""

        };


    /* ==========================================
                    MODAL TITLE
    ========================================== */

    const title =
        document.getElementById(
            "opdCategoryModalTitle"
        );


    if(title){

        title.textContent =
            "Edit " +
            category.name;

    }


    /* ==========================================
                    MODAL DESCRIPTION
    ========================================== */

    const descriptionText =
        document.getElementById(
            "opdCategoryModalDescription"
        );


    if(descriptionText){

        descriptionText.textContent =
            "Update the information for " +
            category.name +
            ". All fields are optional.";

    }


    /* ==========================================
                    SET VALUES
    ========================================== */

    setInputValue(
        "opdCategoryFee",
        data.fee
    );


    setInputValue(
        "opdCategoryApplicableFrom",
        data.effective_from
    );


    setInputValue(
        "opdCategoryNewPatientMonths",
        data.new_patient_months
    );


    setInputValue(
        "opdCategoryDescription",
        data.description
    );


    /* ==========================================
                    SHOW MODAL
    ========================================== */

    const modal =
        document.getElementById(
            "opdCategoryEditModal"
        );


    if(modal){

        modal.classList.add(
            "show"
        );

    }


    setTimeout(
        function(){

            const feeInput =
                document.getElementById(
                    "opdCategoryFee"
                );


            if(feeInput){

                feeInput.focus();

            }

        },
        50
    );

}


/* ==========================================================
                    CLOSE CATEGORY MODAL
========================================================== */

function closeCategoryEditModal(){

    const modal =
        document.getElementById(
            "opdCategoryEditModal"
        );


    if(modal){

        modal.classList.remove(
            "show"
        );

    }


    selectedCategoryId = "";

}


/* ==========================================================
                    PREPARE CATEGORY SAVE
========================================================== */

function prepareCategorySave(){

    if(!selectedHospitalId){

        showToast(
            "Please select a hospital first.",
            true
        );

        return;

    }


    if(!selectedCategoryId){

        showToast(
            "Please select an OPD category.",
            true
        );

        return;

    }


    const formData =
        collectCategoryFormData();


    const validation =
        validateCategoryData(
            formData
        );


    if(!validation.valid){

        showToast(
            validation.message,
            true
        );

        return;

    }


    pendingAction = {

        type: "save-category",

        hospitalId:
            selectedHospitalId,

        categoryId:
            selectedCategoryId,

        data:
            formData

    };


    closeCategoryEditModal();


    openConfirmationModal();

}


/* ==========================================================
                    COLLECT CATEGORY DATA
========================================================== */

function collectCategoryFormData(){

    return {

        fee:
            getInputValue(
                "opdCategoryFee"
            ),

        effective_from:
            getInputValue(
                "opdCategoryApplicableFrom"
            ),

        new_patient_months:
            getInputValue(
                "opdCategoryNewPatientMonths"
            ),

        description:
            getInputValue(
                "opdCategoryDescription"
            )

    };

}


/* ==========================================================
                    VALIDATE CATEGORY DATA
========================================================== */

function validateCategoryData(
    data
){

    /*
        ALL fields are optional.

        Empty values are allowed.

        If a number is entered,
        it must be valid.
    */


    if(
        data.fee !== ""
    ){

        const fee =
            Number(
                data.fee
            );


        if(
            !Number.isFinite(fee) ||
            fee < 0
        ){

            return {

                valid: false,

                message:
                    "Fee must be a valid non-negative amount."

            };

        }

    }


    if(
        data.new_patient_months !== ""
    ){

        const months =
            Number(
                data.new_patient_months
            );


        if(
            !Number.isFinite(months) ||
            months < 0 ||
            !Number.isInteger(months)
        ){

            return {

                valid: false,

                message:
                    "New patient treatment period must be a valid whole number of months."

            };

        }

    }


    return {

        valid: true

    };

}


/* ==========================================================
                    OPEN CONFIRMATION
========================================================== */

function openConfirmationModal(){

    const modal =
        document.getElementById(
            "opdFeesConfirmModal"
        );


    const message =
        document.getElementById(
            "opdConfirmMessage"
        );


    const category =
        OPD_CATEGORIES.find(
            item =>
                item.id ===
                selectedCategoryId
        );


    if(
        message &&
        category
    ){

        message.textContent =
            "Are you sure you want to save the OPD fee information for " +
            category.name +
            "?";

    }


    if(modal){

        modal.classList.add(
            "show"
        );

    }

}


/* ==========================================================
                    CLOSE CONFIRMATION
========================================================== */

function closeConfirmationModal(){

    const modal =
        document.getElementById(
            "opdFeesConfirmModal"
        );


    if(modal){

        modal.classList.remove(
            "show"
        );

    }


    pendingAction = null;

}


/* ==========================================================
                    CONFIRM SAVE
========================================================== */

async function handleConfirmationContinue(){

    if(
        !pendingAction ||
        pendingAction.type !==
            "save-category"
    ){

        return;

    }


    const action =
        pendingAction;


    const button =
        document.getElementById(
            "opdFeesContinueBtn"
        );


    if(button){

        button.disabled =
            true;

        button.textContent =
            "Saving...";

    }


    const category =
        OPD_CATEGORIES.find(
            item =>
                item.id ===
                action.categoryId
        );


    try{

        const payload = {

            hospital_id:
                action.hospitalId,

            category_id:
                action.categoryId,

            fee:
                action.data.fee,

            effective_from:
                action.data.effective_from,

            new_patient_months:
                action.data.new_patient_months,

            description:
                action.data.description,

            choice_id:
                loggedInDoctorChoiceId

        };


        /*
        ======================================================
                    BACKEND API
        ======================================================

        POST:

        ../../api/hospital-management/opd-fees/save.php


        Example request:

        {
            "hospital_id": "hospital_1",
            "category_id": "routine_patient",
            "fee": "100",
            "effective_from": "2026-10-01",
            "new_patient_months": "2",
            "description": "Routine patient fee",
            "choice_id": "ABC123"
        }


        IMPORTANT:

        Only THIS category is being saved.

        Therefore MR and Routine Patient
        can have completely different values.
        */


        const response =
            await fetch(
                OPD_FEES_API.saveFee,
                {

                    method: "POST",

                    headers: {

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
                "Save API unavailable"
            );

        }


        const result =
            await response.json();


        if(
            !result ||
            result.success !== true
        ){

            throw new Error(
                result?.message ||
                "Unable to save OPD fee."
            );

        }


        /*
        If backend returns the updated
        category data, use it.
        */

        if(
            result.data &&
            typeof result.data ===
                "object"
        ){

            currentOpdFees[
                action.categoryId
            ] = {

                fee:
                    result.data.fee ??
                    action.data.fee,

                effective_from:
                    result.data.effective_from ??
                    action.data.effective_from,

                new_patient_months:
                    result.data.new_patient_months ??
                    action.data.new_patient_months,

                description:
                    result.data.description ??
                    action.data.description

            };

        }
        else{

            currentOpdFees[
                action.categoryId
            ] =
                cloneData(
                    action.data
                );

        }


        renderFeesTable(
            currentOpdFees
        );


        closeConfirmationModal();


        showToast(
            category
                ? category.name +
                  " fee information updated successfully."
                : "OPD fee updated successfully."
        );


    }
    catch(error){

        console.warn(
            "Save API unavailable. Using demo fallback.",
            error
        );


        /*
        ======================================================
                    DEMO FALLBACK
        ======================================================
        */


        if(
            !demoOpdFees[
                action.hospitalId
            ]
        ){

            demoOpdFees[
                action.hospitalId
            ] =
                createEmptyHospitalFees();

        }


        demoOpdFees[
            action.hospitalId
        ][
            action.categoryId
        ] =
            cloneData(
                action.data
            );


        currentOpdFees[
            action.categoryId
        ] =
            cloneData(
                action.data
            );


        renderFeesTable(
            currentOpdFees
        );


        closeConfirmationModal();


        showToast(
            category
                ? category.name +
                  " fee information updated successfully."
                : "OPD fee updated successfully."
        );


        console.log(
            "Demo category data saved:",
            action.categoryId,
            action.data
        );

    }
    finally{

        if(button){

            button.disabled =
                false;

            button.textContent =
                "Continue";

        }

    }

}


/* ==========================================================
                    SET INPUT VALUE
========================================================== */

function setInputValue(
    id,
    value
){

    const element =
        document.getElementById(
            id
        );


    if(!element){
        return;
    }


    element.value =
        value === null ||
        value === undefined
            ? ""
            : value;

}


/* ==========================================================
                    GET INPUT VALUE
========================================================== */

function getInputValue(
    id
){

    const element =
        document.getElementById(
            id
        );


    if(!element){

        return "";

    }


    return element.value.trim();

}


/* ==========================================================
                    FORMAT AMOUNT
========================================================== */

function formatAmount(
    amount
){

    const number =
        Number(
            amount
        );


    if(
        !Number.isFinite(number)
    ){

        return amount;

    }


    return number.toLocaleString(
        "en-IN",
        {

            minimumFractionDigits:
                Number.isInteger(number)
                    ? 0
                    : 2,

            maximumFractionDigits:
                2

        }
    );

}


/* ==========================================================
                    ESCAPE HTML
========================================================== */

function escapeHTML(
    value
){

    return String(
        value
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
                    CLONE DATA
========================================================== */

function cloneData(
    data
){

    return JSON.parse(
        JSON.stringify(
            data
        )
    );

}


/* ==========================================================
                    TOAST
========================================================== */

let opdToastTimer = null;


function showToast(
    message,
    isError = false
){

    const toast =
        document.getElementById(
            "opdFeesToast"
        );


    const text =
        document.getElementById(
            "opdFeesToastText"
        );


    if(
        !toast ||
        !text
    ){

        return;

    }


    text.textContent =
        message;


    const icon =
        toast.querySelector(
            "i"
        );


    if(icon){

        if(isError){

            icon.className =
                "bi bi-exclamation-circle-fill";

        }
        else{

            icon.className =
                "bi bi-check-circle-fill";

        }

    }


    toast.classList.add(
        "show"
    );


    clearTimeout(
        opdToastTimer
    );


    opdToastTimer =
        setTimeout(
            function(){

                toast.classList.remove(
                    "show"
                );

            },
            3500
        );

}


/* ==========================================================
                    ESCAPE KEY
========================================================== */

document.addEventListener(
    "keydown",
    function(event){

        if(
            event.key !== "Escape"
        ){

            return;

        }


        const editModal =
            document.getElementById(
                "opdCategoryEditModal"
            );


        const confirmModal =
            document.getElementById(
                "opdFeesConfirmModal"
            );


        if(
            editModal &&
            editModal.classList.contains(
                "show"
            )
        ){

            closeCategoryEditModal();

            return;

        }


        if(
            confirmModal &&
            confirmModal.classList.contains(
                "show"
            )
        ){

            closeConfirmationModal();

        }

    }
);


/* ==========================================================
                    OVERLAY CLICK
========================================================== */

document.addEventListener(
    "click",
    function(event){

        if(
            !event.target.classList.contains(
                "opd-modal-overlay"
            )
        ){

            return;

        }


        const modal =
            event.target.closest(
                ".opd-modal"
            );


        if(!modal){
            return;
        }


        if(
            modal.id ===
            "opdCategoryEditModal"
        ){

            closeCategoryEditModal();

        }


        if(
            modal.id ===
            "opdFeesConfirmModal"
        ){

            closeConfirmationModal();

        }

    }
);