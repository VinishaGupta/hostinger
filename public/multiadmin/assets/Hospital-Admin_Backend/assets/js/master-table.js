/* ==========================================
   MASTER CRUD TABLE
========================================== */

let tableData = [];

let deleteIndex = null;

const apiPath = window.tableConfig.apiPath;

// const apiPath = window.location.pathname.includes("public-healthcare")
//     ? "api/public-healthcare/"
//     : "api/medical-system/";

const tableBody =
document.getElementById(window.tableConfig.tableBodyId);

const modal =
document.getElementById(window.tableConfig.modalId);

const deleteModal =
document.getElementById(window.tableConfig.deleteModalId);

const openButton =
document.getElementById(window.tableConfig.openButtonId);

const closeButton =
document.getElementById(window.tableConfig.closeButtonId);

const saveButton =
document.getElementById(window.tableConfig.saveButtonId);

const input =
document.getElementById(window.tableConfig.inputId);

const editIndex =
document.getElementById(window.tableConfig.editIndexId);

const modalTitle =
document.getElementById(window.tableConfig.modalTitleId);

const confirmDelete =
document.getElementById(window.tableConfig.confirmDeleteId);

const cancelDelete =
document.getElementById(window.tableConfig.cancelDeleteId);


/* ==========================================
   OPEN ADD
========================================== */

openButton.onclick=function(){

    modalTitle.innerHTML=
    window.tableConfig.addTitle;

    editIndex.value="";

    input.value="";

    modal.style.display="flex";

    input.focus();

};


/* ==========================================
   CLOSE
========================================== */

closeButton.onclick=function(){

    modal.style.display="none";

};

window.onclick=function(e){

    if(e.target===modal){

        modal.style.display="none";

    }

    if(e.target===deleteModal){

        deleteModal.style.display="none";

    }

};


/* ==========================================
   SAVE
========================================== */

saveButton.onclick = async function () {

    const value = input.value.trim();

    if (value === "") {

        alert("Please Enter Name");

        return;

    }

    if (editIndex.value === "") {

        const res = await fetch(apiPath + "save.php", {

            method: "POST",

            body: new URLSearchParams({

                name: value

            })

        });

        const data = await res.json();

        if (data.message) {
           alert(data.message);
}

    }

    else {

        const id = tableData[editIndex.value].id;

        const res = await fetch(apiPath + "update.php", {

            method: "POST",

            body: new URLSearchParams({
                id: id,
                name: value
            })

        });

        const data = await res.json();

        if (!data.success) {
    alert(data.message);
}

    }

    modal.style.display = "none";

    await loadData();

};

async function loadData() {

    try {

        const response = await fetch(apiPath + "get.php");

        tableData = await response.json();

        renderTable();

    } catch (error) {

        console.error(error);

        alert("Failed to load data");

    }

}
/* ==========================================
   TABLE
========================================== */

function renderTable() {

    tableBody.innerHTML = "";

    tableData.forEach((item, index) => {

        tableBody.innerHTML += `

        <tr>

            <td>${index + 1}</td>

            <td>${item.name}</td>

            <td>

                <button
                    class="action-btn edit-btn"
                    onclick="editRecord(${index})">

                    Edit

                </button>

                <button
                    class="action-btn delete-btn"
                    onclick="deleteRecord(${index})">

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

function editRecord(index){

    modalTitle.innerHTML=
    window.tableConfig.editTitle;

    editIndex.value=index;

    input.value = tableData[index].name;

    modal.style.display="flex";

}


/* ==========================================
   DELETE
========================================== */

function deleteRecord(index){

    deleteIndex=index;

    deleteModal.style.display="flex";

}


confirmDelete.onclick = async function () {

    const id = tableData[deleteIndex].id;

    const res = await fetch(apiPath + "delete.php", {

        method: "POST",

        body: new URLSearchParams({
            id: id
        })

    });

    const data = await res.json();

    deleteModal.style.display = "none";

    await loadData();

    if (data.message) {
        alert(data.message);
    }

};


cancelDelete.onclick=function(){

    deleteModal.style.display="none";

};


/* ==========================================
   ENTER
========================================== */

input.addEventListener(

    "keypress",

    function(e){

        if(e.key==="Enter"){

            saveButton.click();

        }

    }

);


loadData();