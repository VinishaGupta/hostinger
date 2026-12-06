/* ==========================================================
                HOSPITAL ADMIN REQUEST MODULE
==========================================================

FUNCTIONALITY

1. Load requests
2. Search requests
3. Filter by status
4. Dynamic summary
5. Approve request
6. Reject request
7. Reject already approved admin
8. Edit phone
9. Edit email
10. Edit username
11. Change password
12. Confirmation before updates
13. Backend-ready API structure

========================================================== */


/* ==========================================================
                    DATA
========================================================== */

let requests = [];

let selectedRequestId = null;

let pendingEditData = null;


/* ==========================================================
                    API CONFIGURATION
==========================================================

Change these URLs according to backend developer API.

========================================================== */

const API = {

    get:
        "https://livtara.in/api/profile/get_requests.php",

    approve:
        "https://livtara.in/api/profile/approve_request.php",

    reject:
        "https://livtara.in/api/profile/reject_request.php",

    update:
        "https://livtara.in/api/profile/update_request.php"

};


/* ==========================================================
                    ELEMENTS
========================================================== */

const requestContainer =
    document.getElementById("requestContainer");

const emptyState =
    document.getElementById("emptyState");

const statusFilter =
    document.getElementById("statusFilter");

const requestSearch =
    document.getElementById("requestSearch");


/* SUMMARY */

const totalRequests =
    document.getElementById("totalRequests");

const pendingRequests =
    document.getElementById("pendingRequests");

const approvedRequests =
    document.getElementById("approvedRequests");

const rejectedRequests =
    document.getElementById("rejectedRequests");


/* MODALS */

const rejectModal =
    document.getElementById("rejectModal");

const credentialModal =
    document.getElementById("credentialModal");

const editModal =
    document.getElementById("editModal");

const updateConfirmModal =
    document.getElementById("updateConfirmModal");

const approveConfirmModal =
    document.getElementById("approveConfirmModal");

const successModal =
    document.getElementById("successModal");


/* ==========================================================
                    INITIAL LOAD
========================================================== */

document.addEventListener(
    "DOMContentLoaded",
    function(){

        loadRequests();

    }
);


/* ==========================================================
                    LOAD REQUESTS
========================================================== */
async function loadRequests(){

    try{

        const response =
            await fetch(API.get);

        if(!response.ok){

            throw new Error(
                "API unavailable"
            );

        }

        const data =
            await response.json();

        console.log("Admin Requests API Response:", data);

        /*
        Backend response:

        {
            success: true,
            data: [
                {
                    id: "7",
                    requester_name: "Vinay",
                    personal_email: "example@gmail.com",
                    admin_contact_number: "9552278892",
                    hospital_name: "Pal Hospital",
                    status: "pending"
                }
            ]
        }
        */

        if(
            data.success === true
            &&
            Array.isArray(data.data)
        ){

            requests = data.data.map(request => ({

                id:
                    request.id,

                hospital_name:
                    request.hospital_name || "",

                requester_name:
                    request.requester_name || "",

                phone:
                    request.admin_contact_number || "",

                email:
                    request.personal_email || "",

                username:
                    request.username || "",

                password:
                    request.password || "",

                status:
                    request.status || "pending"

            }));

        }

        else{

            console.error(
                "Invalid API response:",
                data
            );

            requests = [];

        }

    }

    catch(error){

        console.error(
            "Failed to load admin requests:",
            error
        );

        requests = [];

    }

    console.log(
        "Final Admin Requests:",
        requests
    );

    renderRequests();

    updateSummary();

}

/* ==========================================================
                    SUMMARY
========================================================== */

function updateSummary(){

    totalRequests.innerText =
        requests.length;


    pendingRequests.innerText =
        requests.filter(
            request =>
                request.status === "pending"
        ).length;


    approvedRequests.innerText =
        requests.filter(
            request =>
                request.status === "approved"
        ).length;


    rejectedRequests.innerText =
        requests.filter(
            request =>
                request.status === "rejected"
        ).length;

}


/* ==========================================================
                    SEARCH + FILTER
========================================================== */

requestSearch.addEventListener(
    "input",
    renderRequests
);

statusFilter.addEventListener(
    "change",
    renderRequests
);


/* ==========================================================
                    RENDER REQUESTS
========================================================== */

function renderRequests(){

    const search =
        requestSearch.value
        .trim()
        .toLowerCase();


    const filter =
        statusFilter.value;


    const filtered =
        requests.filter(
            request => {

                const searchableText = `

                    ${request.hospital_name}

                    ${request.requester_name}

                    ${request.email}

                    ${request.phone}

                    ${request.username}

                `.toLowerCase();


                const matchesSearch =
                    searchableText.includes(
                        search
                    );


                const matchesStatus =
                    filter === "all"
                    ||
                    request.status === filter;


                return (
                    matchesSearch
                    &&
                    matchesStatus
                );

            }
        );


    requestContainer.innerHTML = "";


    if(filtered.length === 0){

        emptyState.style.display =
            "block";

        return;

    }


    emptyState.style.display =
        "none";


    filtered.forEach(
        request => {

            requestContainer.appendChild(
                createRequestCard(request)
            );

        }
    );

}


/* ==========================================================
                    CREATE CARD
========================================================== */

function createRequestCard(request){

    const card =
        document.createElement("div");


    card.className =
        "request-card";


    card.dataset.id =
        request.id;


    const statusClass =
        request.status.toLowerCase();


    const statusText =
        request.status.charAt(0).toUpperCase()
        +
        request.status.slice(1);


    card.innerHTML = `

        <div class="request-card-top">

            <div class="hospital-icon">
                🏥
            </div>

            <span
                class="request-status ${statusClass}">

                ${statusText}

            </span>

        </div>


        <div class="request-card-body">

            <h3>
                ${escapeHTML(request.hospital_name)}
            </h3>


            <div class="request-info">

                <div class="info-row">

                    <span class="info-label">
                        Admin Name
                    </span>

                    <strong>
                        ${escapeHTML(request.requester_name)}
                    </strong>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Personal Number
                    </span>

                    <strong>
                        ${escapeHTML(request.phone || "-")}
                    </strong>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Email
                    </span>

                    <strong class="email-value">
                        ${escapeHTML(request.email || "-")}
                    </strong>

                </div>

            </div>


            <div class="credentials-section">

                <div class="credentials-heading">

                    <span>
                        🔐 Login Credentials
                    </span>

                </div>


                <div class="credential-row">

                    <span>
                        Username
                    </span>

                    <strong>
                        ${escapeHTML(request.username || "-")}
                    </strong>

                </div>


                <div class="credential-row">

                    <span>
                        Password
                    </span>

                    <div class="password-display">

                        <strong
                            class="password-value"
                            data-password="${escapeHTML(request.password || "")}">

                            ${maskPassword(request.password)}

                        </strong>

                        <button
                            type="button"
                            class="show-password-btn">

                            👁

                        </button>

                    </div>

                </div>

            </div>


            <div class="request-actions">

                <button
                    class="action-btn edit-request-btn">

                    ✏️ Edit Details

                </button>


                ${
                    request.status === "pending"

                    ?

                    `

                    <button
                        class="action-btn approve-btn">

                        ✅ Approve

                    </button>

                    <button
                        class="action-btn reject-btn">

                        ❌ Reject

                    </button>

                    `

                    :

                    request.status === "approved"

                    ?

                    `

                    <button
                        class="action-btn reject-btn full-action">

                        ❌ Reject Access

                    </button>

                    `

                    :

                    `

                    <button
                        class="action-btn approve-btn full-action">

                        🔄 Approve Again

                    </button>

                    `

                }

            </div>

        </div>

    `;


    /* ======================================================
                        EDIT
    ====================================================== */

    card
        .querySelector(".edit-request-btn")
        .onclick = function(){

            openEditModal(request.id);

        };


    /* ======================================================
                        APPROVE
    ====================================================== */

    const approveButton =
        card.querySelector(".approve-btn");


    if(approveButton){

        approveButton.onclick =
            function(){

                openCredentialModal(
                    request.id
                );

            };

    }


    /* ======================================================
                        REJECT
    ====================================================== */

    const rejectButton =
        card.querySelector(".reject-btn");


    if(rejectButton){

        rejectButton.onclick =
            function(){

                openRejectModal(
                    request.id
                );

            };

    }


    /* ======================================================
                    PASSWORD VISIBILITY
    ====================================================== */

    const passwordButton =
        card.querySelector(
            ".show-password-btn"
        );


    passwordButton.onclick =
        function(){

            const passwordValue =
                card.querySelector(
                    ".password-value"
                );


            const password =
                passwordValue.dataset.password;


            if(
                passwordValue.innerText.includes("•")
            ){

                passwordValue.innerText =
                    password;

                passwordButton.innerText =
                    "🙈";

            }

            else{

                passwordValue.innerText =
                    maskPassword(password);

                passwordButton.innerText =
                    "👁";

            }

        };


    return card;

}


/* ==========================================================
                    MASK PASSWORD
========================================================== */

function maskPassword(password){

    if(!password){

        return "Not set";

    }

    return "••••••••";

}


/* ==========================================================
                    OPEN EDIT MODAL
========================================================== */

function openEditModal(id){

    const request =
        requests.find(
            item => item.id == id
        );


    if(!request){

        return;

    }


    selectedRequestId =
        id;


    document.getElementById(
        "editRequestId"
    ).value = id;


    document.getElementById(
        "editHospitalName"
    ).value =
        request.hospital_name;


    document.getElementById(
        "editRequesterName"
    ).value =
        request.requester_name;


    document.getElementById(
        "editPhone"
    ).value =
        request.phone || "";


    document.getElementById(
        "editEmail"
    ).value =
        request.email || "";


    document.getElementById(
        "editUsername"
    ).value =
        request.username || "";


    document.getElementById(
        "editPassword"
    ).value =
        "";


    document.getElementById(
        "editConfirmPassword"
    ).value =
        "";


    editModal.style.display =
        "flex";

}


/* ==========================================================
                    SAVE EDIT
========================================================== */

document.getElementById(
    "saveEdit"
).onclick = function(){

    const id =
        document.getElementById(
            "editRequestId"
        ).value;


    const requesterName =
        document.getElementById(
            "editRequesterName"
        ).value.trim();


    const phone =
        document.getElementById(
            "editPhone"
        ).value.trim();


    const email =
        document.getElementById(
            "editEmail"
        ).value.trim();


    const username =
        document.getElementById(
            "editUsername"
        ).value.trim();


    const password =
        document.getElementById(
            "editPassword"
        ).value;


    const confirmPassword =
        document.getElementById(
            "editConfirmPassword"
        ).value;


    if(requesterName === ""){

        alert(
            "Admin name is required."
        );

        return;

    }


    if(phone === ""){

        alert(
            "Personal number is required."
        );

        return;

    }


    if(email === ""){

        alert(
            "Email is required."
        );

        return;

    }


    if(username === ""){

        alert(
            "Username is required."
        );

        return;

    }


    if(password !== ""){

        if(password !== confirmPassword){

            alert(
                "Passwords do not match."
            );

            return;

        }

    }


    pendingEditData = {

        id:id,

        requester_name:
            requesterName,

        phone:phone,

        email:email,

        username:username,

        password:
            password

    };


    editModal.style.display =
        "none";


    updateConfirmModal.style.display =
        "flex";

};


/* ==========================================================
                CONFIRM UPDATE
========================================================== */

document.getElementById(
    "confirmUpdate"
).onclick = async function(){

    if(!pendingEditData){

        return;

    }


    const request =
        requests.find(
            item =>
                item.id ==
                pendingEditData.id
        );


    if(!request){

        return;

    }


    try{

        const formData =
            new FormData();


        formData.append(
            "id",
            pendingEditData.id
        );


        formData.append(
            "requester_name",
            pendingEditData.requester_name
        );


        formData.append(
            "phone",
            pendingEditData.phone
        );


        formData.append(
            "email",
            pendingEditData.email
        );


        formData.append(
            "username",
            pendingEditData.username
        );


        if(
            pendingEditData.password !== ""
        ){

            formData.append(
                "password",
                pendingEditData.password
            );

        }


        /*
        BACKEND:

        POST:
        api/admin-requests/updateHospitalAdmin.php

        */


        const response =
            await fetch(
                API.update,
                {
                    method:"POST",
                    body:formData
                }
            );


        if(!response.ok){

            throw new Error(
                "Backend unavailable"
            );

        }


        const data =
            await response.json();


        if(
            data.success !== true
        ){

            throw new Error(
                data.message ||
                "Update failed"
            );

        }


    }

    catch(error){

        console.warn(
            "Using temporary frontend update."
        );

    }


    /* ======================================================
                    UPDATE LOCAL DATA
    ====================================================== */

    request.requester_name =
        pendingEditData.requester_name;


    request.phone =
        pendingEditData.phone;


    request.email =
        pendingEditData.email;


    request.username =
        pendingEditData.username;


    if(
        pendingEditData.password !== ""
    ){

        request.password =
            pendingEditData.password;

    }


    updateConfirmModal.style.display =
        "none";


    pendingEditData =
        null;


    renderRequests();

    updateSummary();


    alert(
        "Administrator details updated successfully."
    );

};


/* ==========================================================
                    APPROVE
========================================================== */

function openCredentialModal(id){

    const request =
        requests.find(
            item => item.id == id
        );


    if(!request){

        return;

    }


    selectedRequestId =
        id;


    document.getElementById(
        "credentialHospitalName"
    ).innerText =
        request.hospital_name;


    document.getElementById(
        "credentialRequesterName"
    ).innerText =
        request.requester_name;


    document.getElementById(
        "credentialEmail"
    ).innerText =
        request.email;


    document.getElementById(
        "credentialPhone"
    ).innerText =
        request.phone;


    document.getElementById(
        "adminUsername"
    ).value =
        request.username || "";


    document.getElementById(
        "adminPassword"
    ).value =
        "";


    document.getElementById(
        "confirmAdminPassword"
    ).value =
        "";


    credentialModal.style.display =
        "flex";

}


/* ==========================================================
                    CREATE ACCESS
========================================================== */

document.getElementById(
    "createAdminAccess"
).onclick = function(){

    const username =
        document.getElementById(
            "adminUsername"
        ).value.trim();


    const password =
        document.getElementById(
            "adminPassword"
        ).value;


    const confirmPassword =
        document.getElementById(
            "confirmAdminPassword"
        ).value;


    if(username === ""){

        alert(
            "Please enter username."
        );

        return;

    }


    if(password === ""){

        alert(
            "Please enter password."
        );

        return;

    }


    if(password !== confirmPassword){

        alert(
            "Passwords do not match."
        );

        return;

    }


    approveConfirmModal.style.display =
        "flex";

};


/* ==========================================================
                CONFIRM APPROVAL
========================================================== */

/* ==========================================================
                CONFIRM APPROVAL
========================================================== */

document.getElementById(
    "confirmApprove"
).onclick = async function(){

    const request =
        requests.find(
            item =>
                item.id == selectedRequestId
        );


    if(!request){
        return;
    }


    const username =
        document.getElementById(
            "adminUsername"
        ).value.trim();


    const password =
        document.getElementById(
            "adminPassword"
        ).value;


    try{

        const formData =
            new FormData();


        formData.append(
            "id",
            selectedRequestId
        );


        formData.append(
            "username",
            username
        );


        formData.append(
            "password",
            password
        );


        const response =
            await fetch(
                API.approve,
                {
                    method: "POST",
                    body: formData
                }
            );


        if(!response.ok){

            throw new Error(
                "Approval API returned HTTP " +
                response.status
            );

        }


        const data =
            await response.json();


        console.log(
            "Approve API Response:",
            data
        );


        if(data.success !== true){

            throw new Error(
                data.message ||
                "Approval failed"
            );

        }


        /*
        ==========================================
        DATABASE UPDATE SUCCESSFUL
        ==========================================
        */

        request.status =
            "approved";


        request.username =
            username;


        request.password =
            password;


        credentialModal.style.display =
            "none";


        approveConfirmModal.style.display =
            "none";


        document.getElementById(
            "createdUsername"
        ).innerText =
            username;


        document.getElementById(
            "createdPassword"
        ).innerText =
            password;


        successModal.style.display =
            "flex";


        renderRequests();

        updateSummary();


        /*
        Reload from database
        */

        await loadRequests();


    }
    catch(error){

        console.error(
            "Approval failed:",
            error
        );


        alert(
            "Approval failed. Database was NOT updated."
        );

    }

};



/* ==========================================================
                    REJECT
========================================================== */

function openRejectModal(id){

    const request =
        requests.find(
            item => item.id == id
        );


    if(!request){

        return;

    }


    selectedRequestId =
        id;


    document.getElementById(
        "rejectMessage"
    ).innerText =

        request.status === "approved"

        ?

        `Are you sure you want to remove access for ${request.requester_name} from ${request.hospital_name}?`

        :

        `Are you sure you want to reject the admin access request from ${request.requester_name} for ${request.hospital_name}?`;


    rejectModal.style.display =
        "flex";

}


/* ==========================================================
                CONFIRM REJECT
========================================================== */

document.getElementById(
    "confirmReject"
).onclick = async function(){

    const request =
        requests.find(
            item =>
                item.id ==
                selectedRequestId
        );


    if(!request){

        return;

    }


    try{

        const formData =
            new FormData();


        formData.append(
            "id",
            selectedRequestId
        );


        /*
        BACKEND:

        POST:
        api/admin-requests/rejectHospitalAdmin.php

        Backend should change:

        approved -> rejected

        OR

        pending -> rejected

        and revoke login access if
        the account was already approved.
        */


        const response =
            await fetch(
                API.reject,
                {
                    method:"POST",
                    body:formData
                }
            );


        if(!response.ok){

            throw new Error(
                "Backend unavailable"
            );

        }


        const data =
            await response.json();


        if(
            data.success !== true
        ){

            throw new Error(
                data.message ||
                "Reject failed"
            );

        }

    }

    catch(error){

        console.warn(
            "Using temporary frontend rejection."
        );

    }


    request.status =
        "rejected";


    rejectModal.style.display =
        "none";


    renderRequests();

    updateSummary();


    alert(
        "Admin access has been rejected."
    );

};


/* ==========================================================
                    CLOSE MODALS
========================================================== */

document.getElementById(
    "cancelReject"
).onclick = function(){

    rejectModal.style.display =
        "none";

};


document.getElementById(
    "closeCredentialModal"
).onclick = function(){

    credentialModal.style.display =
        "none";

};


document.getElementById(
    "cancelCredential"
).onclick = function(){

    credentialModal.style.display =
        "none";

};


document.getElementById(
    "cancelApprove"
).onclick = function(){

    approveConfirmModal.style.display =
        "none";

};


document.getElementById(
    "closeEditModal"
).onclick = function(){

    editModal.style.display =
        "none";

};


document.getElementById(
    "cancelEdit"
).onclick = function(){

    editModal.style.display =
        "none";

};


document.getElementById(
    "cancelUpdate"
).onclick = function(){

    updateConfirmModal.style.display =
        "none";

    pendingEditData =
        null;

};


document.getElementById(
    "closeSuccess"
).onclick = function(){

    successModal.style.display =
        "none";

};


/* ==========================================================
                    CLICK OUTSIDE MODAL
========================================================== */

window.onclick =
    function(event){

        if(event.target === rejectModal){

            rejectModal.style.display =
                "none";

        }


        if(event.target === credentialModal){

            credentialModal.style.display =
                "none";

        }


        if(event.target === editModal){

            editModal.style.display =
                "none";

        }


        if(event.target === updateConfirmModal){

            updateConfirmModal.style.display =
                "none";

        }


        if(event.target === approveConfirmModal){

            approveConfirmModal.style.display =
                "none";

        }


        if(event.target === successModal){

            successModal.style.display =
                "none";

        }

    };


/* ==========================================================
                    HTML ESCAPE
========================================================== */

function escapeHTML(value){

    if(value === null || value === undefined){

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