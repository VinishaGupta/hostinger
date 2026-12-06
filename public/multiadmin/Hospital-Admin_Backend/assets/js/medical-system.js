/* ==========================================
   ELEMENTS
========================================== */

const medicalTableBody =
    document.getElementById("medicalTableBody");

const medicalModal =
    document.getElementById("medicalModal");

const deleteModal =
    document.getElementById("deleteModal");

const openAddModal =
    document.getElementById("openAddModal");

const closeModal =
    document.getElementById("closeModal");

const saveMedical =
    document.getElementById("saveMedical");

const medicalName =
    document.getElementById("medicalName");

const modalTitle =
    document.getElementById("modalTitle");

const editIndex =
    document.getElementById("editIndex");

const confirmDelete =
    document.getElementById("confirmDelete");

const cancelDelete =
    document.getElementById("cancelDelete");


/* ==========================================
   DATA
========================================== */

let medicalSystems = [];

let deleteIndex = null;

let editingId = null;

/* ==========================================
   OPEN ADD MODAL
========================================== */

openAddModal.addEventListener(
    "click",
    () => {

        modalTitle.innerText =
            "Add Medical System";

        editIndex.value = "";

        medicalName.value = "";

        medicalModal.style.display =
            "flex";

        medicalName.focus();

    }
);


/* ==========================================
   CLOSE MODAL
========================================== */

closeModal.onclick = () => {

    medicalModal.style.display =
        "none";

};

window.onclick = (e) => {

    if (e.target === medicalModal) {

        medicalModal.style.display =
            "none";

    }

    if (e.target === deleteModal) {

        deleteModal.style.display =
            "none";

    }

};


/* ==========================================
   SAVE
========================================== */

// saveMedical.onclick = () => {

//     const name =
//         medicalName.value.trim();

//     if (name === "") {

//         alert("Please enter Medical System Name");

//         medicalName.focus();

//         return;

//     }

//     const duplicate =
//         medicalSystems.some(
//             (item, index) =>

//                 item.toLowerCase() === name.toLowerCase()

//                 &&

//                 index != editIndex.value
//         );

//     if (duplicate) {

//         alert("Medical System already exists.");

//         return;

//     }

//     if (editIndex.value === "") {

//         medicalSystems.push(name);

//     }

//     else {

//         medicalSystems[editIndex.value] =
//             name;

//     }

//     medicalModal.style.display =
//         "none";

//     renderTable();

// };

/* ==========================================
   SAVE
========================================== */

saveMedical.onclick = async () => {

    const name = medicalName.value.trim();

    if (name === "") {
        alert("Please enter Medical System Name");
        medicalName.focus();
        return;
    }

    // CHECK FOR DUPLICATE MEDICAL SYSTEM
    const duplicate = medicalSystems.some(item =>

        item.name.trim().toLowerCase() === name.toLowerCase()
        &&
        String(item.id) !== String(editingId)

    );

    if (duplicate) {

        alert("Medical System already exists.");

        medicalName.focus();

        return;

    }

    const url =
        editingId === null
            ? "api/medical-system/save.php"
            : "api/medical-system/update.php";

    const formData = new FormData();

    formData.append("name", name);

    if (editingId !== null) {
        formData.append("id", editingId);
    }

    const response = await fetch(url, {
        method: "POST",
        body: formData
    });

    const result = await response.json();

    if (result.success) {

        medicalModal.style.display = "none";

        medicalName.value = "";

        editingId = null;

        loadMedicalSystems();

    } else {

        alert(result.message || "Something went wrong.");

    }

};
/* ==========================================
   TABLE
========================================== */

// function renderTable() {

//     medicalTableBody.innerHTML = "";

//     medicalSystems.forEach(

//         (item, index) => {

//             medicalTableBody.innerHTML += `

//             <tr>

//                 <td>

//                     ${index + 1}

//                 </td>

//                 <td>

//                     ${item}

//                 </td>

//                 <td>

//                     <button

//                         class="action-btn edit-btn"

//                         onclick="editMedical(${index})">

//                         Edit

//                     </button>

//                     <button

//                         class="action-btn delete-btn"

//                         onclick="deleteMedical(${index})">

//                         Delete

//                     </button>

//                 </td>

//             </tr>

//             `;

//         }

//     );

// }
function renderTable() {

    medicalTableBody.innerHTML = "";

    medicalSystems.forEach((item, index) => {

        medicalTableBody.innerHTML += `

        <tr>

            <td>${index + 1}</td>

            <td>${item.name}</td>

            <td>

                <button
                    class="action-btn edit-btn"
                    onclick="editMedical(${item.id})">

                    Edit

                </button>

                <button
                    class="action-btn delete-btn"
                    onclick="deleteMedical(${item.id})">

                    Delete

                </button>

            </td>

        </tr>

        `;

    });

}

/* ==========================================
   EDIT
========================================== */

function editMedical(id) {

    const medical = medicalSystems.find(item => item.id == id);

    editingId = id;

    modalTitle.innerText = "Edit Medical System";

    medicalName.value = medical.name;

    medicalModal.style.display = "flex";

}

/* ==========================================
   DELETE
========================================== */

function deleteMedical(id) {

    deleteIndex = id;

    deleteModal.style.display = "flex";

}


confirmDelete.onclick = async () => {

    const formData = new FormData();

    formData.append("id", deleteIndex);

    const response = await fetch(
        "api/medical-system/delete.php",
        {
            method: "POST",
            body: formData
        }
    );

    const result = await response.json();

    if(result.success){

        deleteModal.style.display = "none";

        loadMedicalSystems();

    }

};


cancelDelete.onclick = () => {

    deleteModal.style.display =
        "none";

};


/* ==========================================
   ENTER KEY
========================================== */

medicalName.addEventListener(

    "keypress",

    function (e) {

        if (e.key === "Enter") {

            saveMedical.click();

        }

    }

);


/* ==========================================
   INITIAL LOAD
========================================== */

async function loadMedicalSystems() {

    const response = await fetch(
        "api/medical-system/get.php"
    );

    medicalSystems = await response.json();

    renderTable();

}
loadMedicalSystems();