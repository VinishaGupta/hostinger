/* ===========================================
   ELEMENTS
=========================================== */

const categoryDropdown = document.getElementById("categoryDropdown");
const otherCategoryWrapper = document.getElementById("otherCategoryWrapper");
const addCategoryWrapper = document.getElementById("addCategoryWrapper");

const categoryName = document.getElementById("categoryName");
const addCategoryBtn = document.getElementById("addCategoryBtn");

const firmTypeName = document.getElementById("firmTypeName");
const addTypeBtn = document.getElementById("addTypeBtn");

const firmContainer = document.getElementById("firmContainer");

/* ===========================================
   DATA
=========================================== */

let allData = [];
let selectedCategory = "";

/* ===========================================
   LOAD DATA
=========================================== */

function loadData() {

    fetch("api/types-of-medical-firm/get.php")

    .then(response => response.json())

    .then(result => {

        allData = result.data;

        loadDropdown();

        renderTable();

    })

    .catch(error => {

        console.log(error);

    });

}

/* ===========================================
   DROPDOWN
=========================================== */

function loadDropdown() {

    categoryDropdown.innerHTML = "";

    categoryDropdown.innerHTML +=
        `<option value="">Select Category</option>`;

    let uniqueCategories = [];

    allData.forEach(function(row){

        if(!uniqueCategories.includes(row.category_name)){

            uniqueCategories.push(row.category_name);

            categoryDropdown.innerHTML +=
            `<option value="${row.category_name}">
                ${row.category_name}
            </option>`;

        }

    });

    categoryDropdown.innerHTML +=
    `<option value="other">+ Other</option>`;

}

/* ===========================================
   CATEGORY CHANGE
=========================================== */

categoryDropdown.addEventListener("change",function(){

    selectedCategory = this.value;

    if(selectedCategory==="other"){

        otherCategoryWrapper.style.display="block";
        addCategoryWrapper.style.display="block";

    }else{

        otherCategoryWrapper.style.display="none";
        addCategoryWrapper.style.display="none";

    }

});

/* ===========================================
   ADD CATEGORY
=========================================== */

addCategoryBtn.addEventListener("click",function(){

    let name = categoryName.value.trim();

    if(name==""){

        alert("Enter Category");

        return;

    }

    let formData = new FormData();

    formData.append("action","add_category");
    formData.append("category_name",name);

    fetch("api/types-of-medical-firm/save.php",{

        method:"POST",

        body:formData

    })

    .then(response=>response.json())

    .then(result=>{

        alert(result.message);

        if(result.status){

            categoryName.value="";

            loadData();

        }

    });

});

/* ===========================================
   TABLE
=========================================== */
function renderTable() {

    firmContainer.innerHTML = "";

    if (allData.length == 0) {

        firmContainer.innerHTML = `
            <div class="empty-box">
                No Categories Found
            </div>
        `;

        return;
    }

    let categories = {};

    allData.forEach(function (row) {

        if (!categories[row.category_name]) {
            categories[row.category_name] = [];
        }

        if (
            row.medical_firm_name != null &&
            row.medical_firm_name != ""
        ) {
            categories[row.category_name].push({
    id: row.id,
    name: row.medical_firm_name
});
        }

    });

    for (let category in categories) {

        let rows = "";

        if (categories[category].length == 0) {

            rows = `
                <tr>
                    <td colspan="3">
                        No Medical Firm Types Found
                    </td>
                </tr>
            `;

        } else {

            categories[category].forEach(function (type, index) {

                rows += `
                    <tr>

                        <td>${index + 1}</td>

                        <td>${type.name}</td>

                        <td>

                            <button
                            class="action-btn edit-btn"
                            onclick="editType(${type.id},'${type.name}')">

                            Edit

                            </button>

                           <button
                            class="action-btn delete-btn"
                            onclick="deleteType(${type.id},'${type.name}')">

                            Delete

                            </button>

                        </td>

                    </tr>
                `;

            });

        }

        firmContainer.innerHTML += `

            <div class="group-card">

                <div class="group-header">

                <div>
                    ${category}
                </div>
            
                <button
                    class="delete-category-btn"
                    onclick="deleteCategory('${category}')">
            
                    Delete Category
            
                </button>
            
            </div>

                <div class="group-body">

                    <table class="group-table">

                        <thead>

                            <tr>

                                <th width="80">Sr.</th>

                                <th>Medical Firm</th>

                                <th width="220">Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            ${rows}

                        </tbody>

                    </table>

                </div>

            </div>

        `;

    }

}

/* ===========================================
   EDIT MEDICAL FIRM
=========================================== */

function editType(id, oldName){

    let newName = prompt(

        "Edit Medical Firm",

        oldName

    );

    if(newName===null){

        return;

    }

    newName = newName.trim();

    if(newName==""){

        alert("Enter Medical Firm Name");

        return;

    }

    let formData = new FormData();

    formData.append("id",id);
    formData.append("medical_firm_name",newName);

    fetch("api/types-of-medical-firm/update.php",{

        method:"POST",

        body:formData

    })

    .then(response=>response.json())

    .then(result=>{

        alert(result.message);

        if(result.status){

            loadData();

        }

    });

}


function deleteType(id){

    if(!confirm("Delete this Medical Firm?")){
        return;
    }

    let formData = new FormData();

    formData.append("id", id);

    fetch("api/types-of-medical-firm/delete.php",{

        method:"POST",

        body:formData

    })

    .then(response=>response.json())

    .then(result=>{

        alert(result.message);

        if(result.status){

            loadData();

        }

    });

}

/* ===========================================
   DELETE CATEGORY
=========================================== */

function deleteCategory(categoryName) {

    // Check whether this category still has medical firms
    let categoryData = allData.filter(function (row) {

        return row.category_name === categoryName &&
               row.medical_firm_name != null &&
               row.medical_firm_name != "";

    });

    if (categoryData.length > 0) {

        alert("Delete all Medical Firms first.");

        return;

    }

    if (!confirm("Delete Category?")) {

        return;

    }

    let formData = new FormData();

    formData.append("action", "delete_category");

    formData.append("category_name", categoryName);

    fetch("api/types-of-medical-firm/delete.php", {

        method: "POST",

        body: formData

    })

    .then(response => response.json())

    .then(result => {

        alert(result.message);

        if (result.status) {

            loadData();

        }

    })

    .catch(error => {

        console.log(error);

    });

}
/* ===========================================
   ADD MEDICAL FIRM
=========================================== */

addTypeBtn.addEventListener("click", function () {

    if (selectedCategory == "") {

        alert("Please select a category.");
        return;

    }

    if (selectedCategory == "other") {

        alert("Please create a category first.");
        return;

    }

    let type = firmTypeName.value.trim();

    if (type == "") {

        alert("Enter Medical Firm Type.");
        return;

    }

    let formData = new FormData();

    formData.append("action", "add_type");
    formData.append("category_name", selectedCategory);
    formData.append("medical_firm_name", type);

    fetch("api/types-of-medical-firm/save.php", {

        method: "POST",
        body: formData

    })
    .then(response => response.json())
    .then(result => {

        alert(result.message);

        if (result.status) {

            firmTypeName.value = "";

            loadData();

        }

    })
    .catch(error => {

        console.log(error);

        alert("Something went wrong.");

    });

});
/* ===========================================
   INITIAL LOAD
=========================================== */

loadData();