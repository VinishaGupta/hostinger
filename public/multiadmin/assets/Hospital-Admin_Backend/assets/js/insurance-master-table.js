/* ==========================================
   INSURANCE MASTER CRUD TABLE
========================================== */

let deleteId = null;

const tableBody =
document.getElementById("insuranceTableBody");

const modal =
document.getElementById("insuranceModal");

const deleteModal =
document.getElementById("deleteModal");

const openButton =
document.getElementById("openAddModal");

const closeButton =
document.getElementById("closeModal");

const saveButton =
document.getElementById("saveInsurance");

const nameInput =
document.getElementById("insuranceName");

const urlInput =
document.getElementById("insuranceUrl");

const editIndex =
document.getElementById("editIndex");

const modalTitle =
document.getElementById("modalTitle");

const confirmDelete =
document.getElementById("confirmDelete");

const cancelDelete =
document.getElementById("cancelDelete");

// console.log("saveButton =", saveButton);
// console.log("openButton =", openButton);
// console.log("nameInput =", nameInput);
// console.log("urlInput =", urlInput);
/* ==========================================
   OPEN ADD
========================================== */

openButton.onclick = function(){

    modalTitle.innerHTML = "Add Insurance Company";

    editIndex.value = "";

    nameInput.value = "";

    urlInput.value = "";

    modal.style.display = "flex";

    nameInput.focus();

};


/* ==========================================
   CLOSE
========================================== */

closeButton.onclick = function(){

    modal.style.display = "none";

};

window.onclick = function(e){

    if(e.target === modal){

        modal.style.display = "none";

    }

    if(e.target === deleteModal){

        deleteModal.style.display = "none";

    }

};


saveButton.onclick = function () {

    // alert("Save button clicked");
    
    const id = editIndex.value;

    const name = nameInput.value.trim();

    const url = urlInput.value.trim();

    if (name == "") {
        alert("Please Enter Company Name");
        return;
    }

    if (url == "") {
        alert("Please Enter Company URL");
        return;
    }
    
    /* ==========================================
        URL VALIDATION
        ========================================== */

        const urlPattern =
        /^(https?:\/\/)(www\.)?[a-zA-Z0-9-]+\.[a-zA-Z]{2,}(\/.*)?$/;

        if(!urlPattern.test(url)){

            alert(
                "Please enter a valid website URL.\n\nExample:\nhttps://www.starhealth.in"
            );

            urlInput.focus();

            return;

        }

    let formData = new FormData();

    formData.append("name", name);
    formData.append("url", url);

    let api = "api/health-insurance-company/save.php";

    if (id != "") {

        formData.append("id", id);

        api = "api/health-insurance-company/update.php";
    }

    fetch(api, {

        method: "POST",

        body: formData

    })

    .then(res => res.json())

    .then(data => {

        alert(data.message);

        modal.style.display = "none";

        loadTable();

    });

};


/* ==========================================
   TABLE
========================================== */
function loadTable() {

    fetch("api/health-insurance-company/get.php")

    .then(res => res.json())

    .then(data => {

        tableBody.innerHTML = "";

        data.forEach((item, index) => {

            tableBody.innerHTML += `

            <tr>

                <td>${index + 1}</td>

                <td>${item.name}</td>

                <td>
                <a
                    href="${item.url}"
                    target="_blank"
                    rel="noopener noreferrer"
                    title="${item.url}">

                    ${
                        item.url.length > 25
                        ? item.url.substring(0,25) + "..."
                        : item.url
                    }

                </a>
            </td>

                <td>

                    <button
                        class="action-btn edit-btn"
                        onclick="editRecord(${item.id},'${item.name}','${item.url}')">

                        Edit

                    </button>

                    <button
                        class="action-btn delete-btn"
                        onclick="deleteRecord(${item.id})">

                        Delete

                    </button>

                </td>

            </tr>

            `;

        });

    });

}


/* ==========================================
   EDIT
========================================== */

function editRecord(id, name, url) {

    modalTitle.innerHTML = "Edit Insurance Company";

    editIndex.value = id;

    nameInput.value = name;

    urlInput.value = url;

    modal.style.display = "flex";

}


/* ==========================================
   DELETE
========================================== */
function deleteRecord(id){

    deleteId = id;

    deleteModal.style.display = "flex";

}


confirmDelete.onclick = function(){

    let formData = new FormData();

    formData.append("id", deleteId);

    fetch("api/health-insurance-company/delete.php",{

        method:"POST",

        body:formData

    })

    .then(res=>res.json())

    .then(data=>{

        alert(data.message);

        deleteModal.style.display="none";

        loadTable();

    });

};


cancelDelete.onclick = function(){

    deleteModal.style.display = "none";

};


/* ==========================================
   ENTER KEY SUPPORT
========================================== */

nameInput.addEventListener("keypress",function(e){

    if(e.key === "Enter"){

        saveButton.click();

    }

});

urlInput.addEventListener("keypress",function(e){

    if(e.key === "Enter"){

        saveButton.click();

    }

});


loadTable();