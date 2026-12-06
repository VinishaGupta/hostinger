/*
================================================

SERVICES MODULE

FUNCTIONALITY

1. Add Service
2. Edit Service
3. Delete Service
4. Select Services
5. Save Selected Services

BACKEND APIs

GET
api/getServices.php

POST
api/addService.php

POST
api/updateService.php

POST
api/deleteService.php

POST
api/saveSelectedServices.php

================================================
*/



let services = [];

let selectedServices = [];

let deleteServiceId = null;

const apiPath = "api/services/";



async function loadServices() {

    try {
        const response = await fetch(apiPath + "get.php", {
            method: "GET",
            cache: "no-store"
        });

        if (!response.ok) {
            throw new Error("Services API HTTP " + response.status);
        }

        const result = await response.json();

        if (result.status !== "success") {
            throw new Error(result.message || "Unable to load services.");
        }

        services = Array.isArray(result.data) ? result.data : [];
        selectedServices = services
            .filter(service => Number(service.is_selected) === 1)
            .map(service => Number(service.id));

        renderServices();
        console.log("Master services loaded:", services);
        console.log("Approved service IDs:", selectedServices);

    } catch (error) {
        console.error("Load services error:", error);
        if (container) {
            container.innerHTML = "<p>Unable to load services. Please refresh.</p>";
        }
    }
}




const container =

document.getElementById(

"serviceContainer"

);







/*
================================================
SVG PLACEHOLDER
================================================
*/

function createPlaceholderImage(text){

let svg = `

<svg
xmlns='http://www.w3.org/2000/svg'
width='500'
height='300'>

<rect
width='100%'
height='100%'
fill='#e5e7eb'/>

<text
x='50%'
y='50%'
text-anchor='middle'
dominant-baseline='middle'
font-size='34'
fill='#475569'>

${text}

</text>

</svg>

`;

return "data:image/svg+xml;charset=UTF-8,"
+
encodeURIComponent(svg);

}







/*
================================================
CLEAR FORM
================================================
*/

function clearServiceForm(){

document
.getElementById("serviceName")
.value="";

document
.getElementById("serviceDescription")
.innerHTML="";

document
.getElementById("serviceImage")
.value="";

document
.getElementById("editServiceId")
.value="";

document
.getElementById("modalTitle")
.innerText="Add Service";

document
.getElementById("createService")
.innerText="Create";

let preview =
document.getElementById(
"imagePreview"
);

preview.src="";

preview.style.display="none";

}








/*
================================================
RENDER SERVICES
================================================
*/

function renderServices(){


container.innerHTML="";

services.forEach((service)=>{

let selected =
selectedServices.includes(
Number(service.id)
);

let card =
document.createElement("div");

card.className="service-card";

if(selected){

card.classList.add(
"selected"
);

}

card.innerHTML=`

<img
src="${service.image}"
alt="${service.name}">

<div class="card-body">

<h3>

${service.name}

</h3>

<div class="service-description">

${service.description}

</div>

<div class="card-actions">

<button
class="edit-btn">

Edit

</button>

<button
class="delete-btn">

Delete

</button>

</div>

<button
class="select-btn">

${selected ?

"Selected ✓"

:

"Select Service"}

</button>

</div>

`;



/* CARD CLICK */

card.onclick=function(){

toggleService(
service.id
);

};





/* EDIT */

card
.querySelector(".edit-btn")
.onclick=function(e){

e.stopPropagation();

editService(
service.id
);

};





/* DELETE */

card
.querySelector(".delete-btn")
.onclick=function(e){

e.stopPropagation();

openDeleteModal(
service.id
);

};

container.appendChild(card);

});

}








/*
================================================
SELECT / UNSELECT
================================================
*/

function toggleService(id){

id = Number(id);

if (selectedServices.includes(id)) {
    selectedServices = selectedServices.filter(item => Number(item) !== id);
} else {
    selectedServices.push(id);
}

renderServices();

}








/*
================================================
EDIT SERVICE
================================================
*/

function editService(id){

let service =
services.find(
item=>item.id===id
);

document
.getElementById("serviceName")
.value=
service.name;

document
.getElementById("serviceDescription")
.innerHTML=
service.description;

document
.getElementById("editServiceId")
.value=id;

document
.getElementById("modalTitle")
.innerText="Edit Service";

document
.getElementById("createService")
.innerText="Update";

document
.getElementById("serviceModal")
.style.display="flex";

}








/*
================================================
DELETE MODAL
================================================
*/

function openDeleteModal(id){

deleteServiceId=id;

document
.getElementById("deleteModal")
.style.display="flex";

}

/*
================================================
OPEN SERVICE MODAL
================================================
*/

document
.getElementById("openServiceModal")
.onclick = function () {

    clearServiceForm();

    document
    .getElementById("serviceModal")
    .style.display = "flex";

};





/*
================================================
CLOSE SERVICE MODAL
================================================
*/

document
.getElementById("closeModal")
.onclick = function () {

    document
    .getElementById("serviceModal")
    .style.display = "none";

    clearServiceForm();

};





/*
================================================
CLOSE MODAL ON OUTSIDE CLICK
================================================
*/

window.onclick = function (e) {

    if (e.target === document.getElementById("serviceModal")) {

        document
        .getElementById("serviceModal")
        .style.display = "none";

        clearServiceForm();

    }

    if (e.target === document.getElementById("deleteModal")) {

        document
        .getElementById("deleteModal")
        .style.display = "none";

    }

};





/*
================================================
IMAGE PREVIEW
================================================
*/

document
.getElementById("serviceImage")
.onchange = function () {

    let file = this.files[0];

    if (!file){

        return;

    }

    let img = new Image();

    img.onload = function(){

        const width = img.width;

        const height = img.height;

        const ratio = width / height;

        const expectedRatio = 16 / 9;

        if(Math.abs(ratio - expectedRatio) > 0.05){

            alert(

                "Please upload a Landscape image.\n\n" +

                "Recommended Size:\n" +

                "1200 × 675 px (16:9)"

            );

            document.getElementById("serviceImage").value="";

            document.getElementById("imagePreview").style.display="none";

            return;

        }

        let preview =

        document.getElementById("imagePreview");

        preview.src = URL.createObjectURL(file);

        preview.style.display = "block";

    };

    img.src = URL.createObjectURL(file);

};





/*
================================================
CREATE / UPDATE SERVICE

BACKEND READY
================================================
*/

document
.getElementById("createService")
.onclick = function () {

    let name =
    document
    .getElementById("serviceName")
    .value
    .trim();

let description =
document
.getElementById("serviceDescription")
.innerHTML
.trim();

    let image =
    document
    .getElementById("serviceImage");

    if (name === "") {

        alert("Please enter Service Name.");

        return;

    }

    let editId =
    document
    .getElementById("editServiceId")
    .value;

    let imageURL =
    createPlaceholderImage(name);

    if (image.files.length > 0) {

        imageURL =
        URL.createObjectURL(
        image.files[0]);

    }

    /*
    ================================================

    BACKEND READY

    const formData = new FormData();

    formData.append(
        "service_name",
        name
    );

    formData.append(
        "description",
        description
    );

    formData.append(
        "image",
        image.files[0]
    );

    API

    POST

    api/addService.php

    OR

    api/updateService.php

    ================================================
    */
let formData = new FormData();

formData.append("service_name", name);
formData.append("description", description);

if (image.files.length > 0) {
    formData.append("image", image.files[0]);
}

if (editId != "") {
    formData.append("id", editId);

    fetch(apiPath + "update.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        loadServices();
    });

} else {

    fetch(apiPath + "save.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        loadServices();
    });

}

clearServiceForm();

document.getElementById("serviceModal").style.display = "none";

};




/*
================================================
DELETE SERVICE
================================================
*/

document
.getElementById("confirmDelete")
.onclick = function () {

    let formData = new FormData();

formData.append("id", deleteServiceId);

fetch(apiPath + "delete.php", {
    method: "POST",
    body: formData
})
.then(res => res.json())
.then(data => {

    alert(data.message);

    loadServices();

    document.getElementById("deleteModal").style.display = "none";

});

};





/*
================================================
CANCEL DELETE
================================================
*/

document
.getElementById("cancelDelete")
.onclick = function () {

    document
    .getElementById("deleteModal")
    .style.display = "none";

};





/*
================================================
SAVE SELECTED SERVICES

BACKEND READY
================================================
*/

const saveServicesButton = document.getElementById("saveServices");

if (saveServicesButton) {
    saveServicesButton.addEventListener("click", async function () {
        saveServicesButton.disabled = true;

        try {
            const response = await fetch(apiPath + "select.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({ service_ids: selectedServices })
            });

            const result = await response.json();
            if (!response.ok || result.status !== "success") {
                throw new Error(result.message || "Unable to save selected services.");
            }

            alert("Selected services saved successfully.");
            await loadServices();
        } catch (error) {
            console.error("Save selected services error:", error);
            alert(error.message || "Unable to save selected services.");
        } finally {
            saveServicesButton.disabled = false;
        }
    });
}



document
.getElementById("textColor")
.addEventListener("input", function () {

    document.getElementById("serviceDescription").focus();

    document.execCommand(
        "foreColor",
        false,
        this.value
    );

});

document
.getElementById("highlightColor")
.addEventListener("input", function () {

    document.getElementById("serviceDescription").focus();

    document.execCommand(
        "hiliteColor",
        false,
        this.value
    );

});

// function changeFontSize(value){

//     const editor =
//     document.getElementById(
//         "serviceDescription"
//     );

//     let size =
//     parseInt(
//         window.getComputedStyle(editor).fontSize
//     );

//     size += value;

//     if(size < 12){

//         size = 12;

//     }

//     if(size > 30){

//         size = 30;

//     }

//     editor.style.fontSize =
//     size + "px";

// }

/*
================================================
INITIAL RENDER
================================================
*/

loadServices();