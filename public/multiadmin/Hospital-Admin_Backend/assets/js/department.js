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

let selectedDepartments = [];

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

    editId = null;
oldImage = "";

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

    editId = null;
oldImage = "";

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

    editId = null;
oldImage = "";

}

window.onclick = function(e){

    if(e.target == modal){

        modal.style.display = "none";

        departmentName.value = "";

        departmentImage.value = "";

        previewImage.src = "";

        previewImage.style.display = "none";

        selectedImage = "";

       editId = null;
oldImage = "";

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
                    SAVE DEPARTMENT
========================================================== */

saveButton.onclick = function () {

    const name = departmentName.value.trim();

    // Check empty name
    if (name === "") {
        alert("Please Enter Department Name");
        return;
    }

    // Check duplicate department name
    const duplicateDepartment = departments.find(department => {

        const existingName = String(department.name || "")
            .trim()
            .toLowerCase();

        const newName = name.toLowerCase();

        // Ignore the current department while editing
        return existingName === newName &&
               Number(department.id) !== Number(editId);

    });

    if (duplicateDepartment) {
        alert("This Department Name Already Exists. Please Enter a Different Name.");
        departmentName.focus();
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

            selectedImage = "";
            editId = null;
            oldImage = "";

            loadDepartments();

        }

    })
    .catch(error => {

        console.error("Department save error:", error);

        alert("Something went wrong while saving the department.");

    });

};

/* ==========================================================
                RENDER CARDS
========================================================== */

/* ==========================================================
                RENDER DEPARTMENT CARDS
========================================================== */

function renderDepartments() {

    container.innerHTML = "";

    departments.forEach((department) => {

        const departmentId = Number(department.id);

        const selected = selectedDepartments.includes(departmentId);

        const card = document.createElement("div");

        card.className = "department-card";

        if (selected) {
            card.classList.add("selected");
        }

        card.innerHTML = `

            <div class="department-image">

                ${
                    department.image

                    ?

                    `<img
                        src="uploads/departments/${department.image}"
                        alt="${department.name}"
                    >`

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
                        type="button"
                        class="action-btn edit-btn">

                        Edit

                    </button>

                    <button
                        type="button"
                        class="action-btn delete-btn">

                        Delete

                    </button>

                </div>

                <button
                    type="button"
                    class="select-btn">

                    ${selected ? "Selected ✓" : "Select Department"}

                </button>

            </div>

        `;

        // Whole card click

        card.onclick = function () {

            toggleDepartment(departmentId);

        };

        // Edit button

        card.querySelector(".edit-btn").onclick = function(e) {

            e.stopPropagation();

            editDepartment(departmentId);

        };

        // Delete button

        card.querySelector(".delete-btn").onclick = function(e) {

            e.stopPropagation();

            deleteDepartment(departmentId);

        };

        // Select button

        card.querySelector(".select-btn").onclick = function(e) {

            e.stopPropagation();

            toggleDepartment(departmentId);

        };

        container.appendChild(card);

    });

}


/* ==========================================================
                SELECT / UNSELECT DEPARTMENT
========================================================== */

function toggleDepartment(id) {

    id = Number(id);

    const index = selectedDepartments.indexOf(id);

    if (index !== -1) {

        selectedDepartments.splice(index, 1);

    } else {

        selectedDepartments.push(id);

    }

    // Only update the frontend.
    // Database will update when Save button is clicked.

    console.log("Pending selection:", selectedDepartments);

    renderDepartments();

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

    fetch(apiPath + "get.php", {
        method: "GET",
        cache: "no-store"
    })

    .then(res => res.json())

    .then(data => {

        departments = Array.isArray(data) ? data : (data.data || []);

        // Restore selection from database

        selectedDepartments = departments

            .filter(department =>
                Number(department.is_selected) === 1
            )

            .map(department =>
                Number(department.id)
            );

        renderDepartments();

    })

    .catch(error => {

        console.error("Department loading error:", error);

    });

}


// ==========================================
// SAVE SELECTED DEPARTMENTS
// ==========================================

const saveSelectionBtn = document.getElementById("saveSelectionBtn");

saveSelectionBtn.addEventListener("click", async function () {

    const formData = new FormData();

    formData.append(
        "selected_ids",
        JSON.stringify(selectedDepartments)
    );

    saveSelectionBtn.disabled = true;
    saveSelectionBtn.textContent = "Saving...";

    try {

        const response = await fetch(
            apiPath + "save-selection.php",
            {
                method: "POST",
                body: formData
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {

            throw new Error(
                result.message || "Unable to save departments"
            );

        }

        alert("Departments saved successfully!");

        console.log(
            "Saved department IDs:",
            selectedDepartments
        );

    } catch (error) {

        console.error("Save selection error:", error);

        alert("Error saving departments: " + error.message);

    } finally {

        saveSelectionBtn.disabled = false;
        saveSelectionBtn.textContent = "Save Selected Departments";

    }

});


loadDepartments();