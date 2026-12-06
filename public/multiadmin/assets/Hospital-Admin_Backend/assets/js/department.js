// NOTE:
// Department Image is optional.

// If no image is uploaded,
// store NULL (or empty string)
// for department_image.

// Frontend will automatically
// show a placeholder banner
// using the Department Name.
/* ==========================================================
                DEPARTMENT MODULE
==========================================================

PURPOSE
------------------------------------------------------------
This module allows the Project Admin to:

1. Add Department
2. Upload Department Image
3. Preview Selected Image
4. Display Department Card
5. Edit Department
6. Delete Department

============================================================
BACKEND DEVELOPER NOTE
------------------------------------------------------------

Image Requirements

Recommended Size : 600 x 400 px
Minimum Size     : 500 x 350 px
Aspect Ratio     : 3 : 2

Allowed Formats

✔ JPG
✔ JPEG
✔ PNG
✔ WEBP

Maximum File Size

2 MB

Backend APIs

GET    /api/department/getDepartments.php

POST   /api/department/addDepartment.php

POST   /api/department/updateDepartment.php

POST   /api/department/deleteDepartment.php

POST   /api/department/uploadDepartmentImage.php

Database Fields

department_id
department_name
department_image
created_at
updated_at

==========================================================*/

const apiPath = "api/department/";

let departments = [];

let editId = null;

let deleteId = null;

let selectedImage = "";

let oldImage = "";


/* ==========================================================
                    ELEMENTS
========================================================== */

const container =
document.getElementById("departmentContainer");

const modal =
document.getElementById("departmentModal");

const deleteModal =
document.getElementById("deleteModal");

const openModal =
document.getElementById("openDepartmentModal");

const closeModal =
document.getElementById("closeDepartmentModal");

const saveButton =
document.getElementById("saveDepartment");

const departmentName =
document.getElementById("departmentName");

const departmentImage =
document.getElementById("departmentImage");

const previewImage =
document.getElementById("previewImage");

const modalTitle =
document.getElementById("modalTitle");

const confirmDelete =
document.getElementById("confirmDelete");

const cancelDelete =
document.getElementById("cancelDelete");
const cancelDepartment =
document.getElementById("cancelDepartment");

cancelDepartment.onclick = function(){

    modal.style.display = "none";

    departmentName.value = "";

    departmentImage.value = "";

    previewImage.src = "";

    previewImage.style.display = "none";

    selectedImage = "";

    editIndex = null;

}


/* ==========================================================
                    OPEN MODAL
========================================================== */

openModal.onclick = function(){

    modal.style.display = "flex";

    modalTitle.innerHTML = "Add Department";

    departmentName.value = "";

    departmentImage.value = "";

    previewImage.src = "";

    previewImage.style.display = "none";

    selectedImage = "";

    editIndex = null;

}


/* ==========================================================
                    CLOSE MODAL
========================================================== */

closeModal.onclick = function(){

        modal.style.display = "none";

    departmentName.value = "";

    departmentImage.value = "";

    previewImage.src = "";

    previewImage.style.display = "none";

    selectedImage = "";

    editIndex = null;

}

window.onclick = function(e){

    if(e.target == modal){

        modal.style.display = "none";

        departmentName.value = "";

        departmentImage.value = "";

        previewImage.src = "";

        previewImage.style.display = "none";

        selectedImage = "";

        editIndex = null;

    }

    if(e.target == deleteModal){

        deleteModal.style.display = "none";

    }

}


/* ==========================================================
                IMAGE PREVIEW
========================================================== */

departmentImage.onchange = function(e){

    const file = e.target.files[0];

    if(!file){

        return;

    }

    const reader = new FileReader();

    reader.onload = function(event){

        selectedImage = event.target.result;

            if(selectedImage){

                previewImage.src = selectedImage;

                previewImage.style.display = "block";

            }

            else{

                previewImage.src = "";

                previewImage.style.display = "none";

            }

    }

    reader.readAsDataURL(file);

}


/* ==========================================================
                    SAVE
========================================================== */
saveButton.onclick = function () {

    const name = departmentName.value.trim();

    if (name == "") {
        alert("Please Enter Department Name");
        return;
    }

    let formData = new FormData();

    formData.append("name", name);

    if (departmentImage.files.length > 0) {
        formData.append("image", departmentImage.files[0]);
    }

    if (editId != null) {
        formData.append("id", editId);
        formData.append("old_image", oldImage);
    }

    fetch(
        apiPath + (editId == null ? "save.php" : "update.php"),
        {
            method: "POST",
            body: formData
        }
    )
    .then(res => res.json())
    .then(data => {

        alert(data.message);

        if (data.success) {

            modal.style.display = "none";

            departmentName.value = "";
            departmentImage.value = "";

            previewImage.src = "";
            previewImage.style.display = "none";

            editId = null;
            oldImage = "";

            loadDepartments();

        }

    });

};

/* ==========================================================
                RENDER CARDS
========================================================== */

function renderDepartments() {

    container.innerHTML = "";

    departments.forEach((department) => {

        container.innerHTML += `

        <div class="department-card">

            <div class="department-image">

                ${
                    department.image != ""

                    ?

                    `<img src="uploads/departments/${department.image}">`

                    :

                    `<div class="department-placeholder">

                        ${department.name}

                    </div>`
                }

            </div>

            <div class="department-content">

                <h3>${department.name}</h3>

                <div class="department-actions">

                    <button
                        class="action-btn edit-btn"
                        onclick="editDepartment(${department.id})">

                        Edit

                    </button>

                    <button
                        class="action-btn delete-btn"
                        onclick="deleteDepartment(${department.id})">

                        Delete

                    </button>

                </div>

            </div>

        </div>

        `;

    });

}

/* ==========================================================
                    EDIT
========================================================== */

function editDepartment(id) {

    let department = departments.find(d => d.id == id);

    editId = id;

    oldImage = department.image;

    modal.style.display = "flex";

    modalTitle.innerHTML = "Edit Department";

    departmentName.value = department.name;

    departmentImage.value = "";

    if (department.image != "") {

        previewImage.src =
        "uploads/departments/" + department.image;

        previewImage.style.display = "block";

    }
    else {

        previewImage.src = "";

        previewImage.style.display = "none";

    }

}


/* ==========================================================
                    DELETE
========================================================== */

function deleteDepartment(id){

    deleteId = id;

    deleteModal.style.display = "flex";

}


confirmDelete.onclick = function(){

    let formData = new FormData();

    formData.append("id", deleteId);

    fetch(apiPath + "delete.php",{

        method:"POST",

        body:formData

    })

    .then(res=>res.json())

    .then(data=>{

        alert(data.message);

        deleteModal.style.display="none";

        loadDepartments();

    });

}


cancelDelete.onclick = function(){

    deleteModal.style.display = "none";

}


/* ==========================================================
                INITIAL LOAD
========================================================== */

function loadDepartments(){

    fetch(apiPath + "get.php")

    .then(res=>res.json())

    .then(data=>{

        departments = data;

        renderDepartments();

    });

}

loadDepartments();