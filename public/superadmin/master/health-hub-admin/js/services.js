/*
================================================
SERVICES MODULE
================================================
*/

let services = [];
let selectedServices = [];
let deleteServiceId = null;


/*
================================================
BACKEND
================================================
*/

const BACKEND_URL =
    "https://livtara.in/multiadmin/Hospital-Admin_Backend";


const SERVICES_GET_API =
    BACKEND_URL + "/api/services/get.php";


const SERVICES_SAVE_API =
    BACKEND_URL + "/api/services/save.php";
    
const SELECTED_SERVICES_SAVE_API =
    "/master/health-hub-admin/api/services/save.php";    

const SELECTED_SERVICES_GET_API =
    "/master/health-hub-admin/api/services/get.php";    


const SERVICES_UPDATE_API =
    BACKEND_URL + "/api/services/update.php";


const SERVICES_DELETE_API =
    BACKEND_URL + "/api/services/delete.php";


/*
================================================
PLACEHOLDER IMAGE
================================================
*/

function createPlaceholderImage(text){

    const safeText =
        String(text || "")
            .replace(/[<>&'"]/g, "");

    const svg = `
        <svg
            xmlns="http://www.w3.org/2000/svg"
            width="500"
            height="300">

            <rect
                width="100%"
                height="100%"
                fill="#e5e7eb"
            />

            <text
                x="50%"
                y="50%"
                text-anchor="middle"
                dominant-baseline="middle"
                font-size="30"
                fill="#475569">

                ${safeText}

            </text>

        </svg>
    `;

    return (
        "data:image/svg+xml;charset=UTF-8," +
        encodeURIComponent(svg)
    );

}


/*
================================================
IMAGE URL
================================================
*/

function getServiceImageURL(image, serviceName){

    if(!image){

        return createPlaceholderImage(
            serviceName
        );

    }


    const imageValue =
        String(image).trim();


    /*
    Already complete URL
    */

    if(
        imageValue.startsWith("http://") ||
        imageValue.startsWith("https://") ||
        imageValue.startsWith("data:")
    ){

        return imageValue;

    }


    /*
    Relative backend image
    */

    return (
        BACKEND_URL +
        "/" +
        imageValue.replace(/^\/+/, "")
    );

}


/*
================================================
CLEAR FORM
================================================
*/

function clearServiceForm(){

    const name =
        document.getElementById(
            "serviceName"
        );

    const description =
        document.getElementById(
            "serviceDescription"
        );

    const image =
        document.getElementById(
            "serviceImage"
        );

    const editId =
        document.getElementById(
            "editServiceId"
        );

    const title =
        document.getElementById(
            "modalTitle"
        );

    const button =
        document.getElementById(
            "createService"
        );

    const preview =
        document.getElementById(
            "imagePreview"
        );


    if(name){

        name.value = "";

    }


    if(description){

        description.value = "";

    }


    if(image){

        image.value = "";

    }


    if(editId){

        editId.value = "";

    }


    if(title){

        title.innerText =
            "Add Service";

    }


    if(button){

        button.innerText =
            "Create";

    }


    if(preview){

        preview.src = "";

        preview.style.display =
            "none";

    }

}


/*
================================================
GET SELECTED STATE
================================================
*/

function isServiceSelected(service){

    const id =
        Number(service.id);


    return selectedServices.includes(id);

}


/*
================================================
RENDER SERVICES
================================================
*/

function renderServices(){

    const container =
        document.getElementById(
            "serviceGrid"
        );


    if(!container){

        return;

    }


    container.innerHTML = "";


    if(
        !Array.isArray(services) ||
        services.length === 0
    ){

        return;

    }


    services.forEach(service => {

        const serviceId =
            Number(service.id);


        const selected =
            isServiceSelected(
                service
            );


        const card =
            document.createElement(
                "div"
            );


        /*
        Keep both classes so the
        existing/new CSS can work.
        */

        card.className =
            "service-card service-card-new";
            
        card.dataset.id =
            serviceId;
        
        card.dataset.serviceId =
            serviceId;    


        if(selected){

            card.classList.add(
                "selected"
            );

        }


        /*
        IMAGE
        */

        const imageURL =
            getServiceImageURL(
                service.image,
                service.name
            );


        /*
        CARD HTML
        */

        card.innerHTML = `

            <!-- SELECTED TICK -->

            <div class="service-tick">

                <i class="fa-solid fa-check"></i>

            </div>


            <!-- IMAGE -->

            <img
                class="service-image"
                src="${imageURL}"
                alt="${service.name || "Service"}"
                onerror="this.src='${createPlaceholderImage(service.name)}'"
            >


            <!-- CONTENT -->

            <div class="service-content">

                <h3>
                    ${service.name || ""}
                </h3>


                <p>
                    ${service.description || ""}
                </p>


                <div class="service-available">

                    <i class="fa-solid fa-circle-check"></i>

                    Available

                </div>


                <div class="service-actions">

                    <button
                        type="button"
                        class="edit-btn">

                        Edit

                    </button>


                    <button
                        type="button"
                        class="delete-btn">

                        Delete

                    </button>


                    <button
                        type="button"
                        class="select-btn">

                        ${
                            selected
                                ? "Selected ✓"
                                : "Select Service"
                        }

                    </button>

                </div>

            </div>

        `;


        /*
        CARD CLICK
        */

        card.addEventListener(
            "click",
            function(){

                toggleService(
                    serviceId
                );

            }
        );


        /*
        EDIT BUTTON
        */

        const editButton =
            card.querySelector(
                ".edit-btn"
            );


        if(editButton){

            editButton.addEventListener(
                "click",
                function(event){

                    event.stopPropagation();

                    editService(
                        serviceId
                    );

                }
            );

        }


        /*
        DELETE BUTTON
        */

        const deleteButton =
            card.querySelector(
                ".delete-btn"
            );


        if(deleteButton){

            deleteButton.addEventListener(
                "click",
                function(event){

                    event.stopPropagation();

                    openDeleteModal(
                        serviceId
                    );

                }
            );

        }


        /*
        SELECT BUTTON
        */

        const selectButton =
            card.querySelector(
                ".select-btn"
            );


        if(selectButton){

            selectButton.addEventListener(
                "click",
                function(event){

                    event.stopPropagation();

                    toggleService(
                        serviceId
                    );

                }
            );

        }


        container.appendChild(
            card
        );

    });

}


/*
================================================
SELECT / UNSELECT SERVICE
================================================
*/

function toggleService(id){

    id =
        Number(id);


    if(
        selectedServices.includes(id)
    ){

        selectedServices =
            selectedServices.filter(
                item =>
                    Number(item) !== id
            );

    }
    else{

        selectedServices.push(
            id
        );

    }


    renderServices();

}


/*
================================================
EDIT SERVICE
================================================
*/

function editService(id){

    id =
        Number(id);


    const service =
        services.find(
            item =>
                Number(item.id) === id
        );


    if(!service){

        alert(
            "Service not found."
        );

        return;

    }


    const name =
        document.getElementById(
            "serviceName"
        );

    const description =
        document.getElementById(
            "serviceDescription"
        );

    const editId =
        document.getElementById(
            "editServiceId"
        );

    const title =
        document.getElementById(
            "modalTitle"
        );

    const button =
        document.getElementById(
            "createService"
        );

    const modal =
        document.getElementById(
            "serviceModal"
        );


    if(name){

        name.value =
            service.name || "";

    }


    if(description){

        description.value =
            service.description || "";

    }


    if(editId){

        editId.value =
            id;

    }


    if(title){

        title.innerText =
            "Edit Service";

    }


    if(button){

        button.innerText =
            "Update";

    }


    if(modal){

        modal.style.display =
            "flex";

    }

}


/*
================================================
DELETE MODAL
================================================
*/

function openDeleteModal(id){

    deleteServiceId =
        Number(id);


    const modal =
        document.getElementById(
            "deleteModal"
        );


    if(modal){

        modal.style.display =
            "flex";

    }

}


/*
================================================
OPEN SERVICE MODAL
================================================
*/

document.addEventListener(
    "click",
    function(event){

        const button =
            event.target.closest(
                "#openServiceModal"
            );


        if(!button){

            return;

        }


        clearServiceForm();


        const modal =
            document.getElementById(
                "serviceModal"
            );


        if(modal){

            modal.style.display =
                "flex";

        }

    }
);


/*
================================================
CLOSE SERVICE MODAL
================================================
*/

document.addEventListener(
    "click",
    function(event){

        const button =
            event.target.closest(
                "#closeModal"
            );


        if(!button){

            return;

        }


        const modal =
            document.getElementById(
                "serviceModal"
            );


        if(modal){

            modal.style.display =
                "none";

        }


        clearServiceForm();

    }
);


/*
================================================
OUTSIDE MODAL CLICK
================================================
*/

window.addEventListener(
    "click",
    function(event){

        const serviceModal =
            document.getElementById(
                "serviceModal"
            );


        const deleteModal =
            document.getElementById(
                "deleteModal"
            );


        if(
            serviceModal &&
            event.target === serviceModal
        ){

            serviceModal.style.display =
                "none";

            clearServiceForm();

        }


        if(
            deleteModal &&
            event.target === deleteModal
        ){

            deleteModal.style.display =
                "none";

            deleteServiceId =
                null;

        }

    }
);


/*
================================================
IMAGE PREVIEW
================================================
*/

document.addEventListener(
    "change",
    function(event){

        if(
            event.target.id !==
            "serviceImage"
        ){

            return;

        }


        const file =
            event.target.files[0];


        if(!file){

            return;

        }


        const preview =
            document.getElementById(
                "imagePreview"
            );


        if(preview){

            preview.src =
                URL.createObjectURL(
                    file
                );

            preview.style.display =
                "block";

        }

    }
);


/*
================================================
CREATE / UPDATE SERVICE
================================================
*/

document.addEventListener(
    "click",
    async function(event){

        const button =
            event.target.closest(
                "#createService"
            );


        if(!button){

            return;

        }


        const nameInput =
            document.getElementById(
                "serviceName"
            );


        const descriptionInput =
            document.getElementById(
                "serviceDescription"
            );


        const imageInput =
            document.getElementById(
                "serviceImage"
            );


        const editIdInput =
            document.getElementById(
                "editServiceId"
            );


        if(!nameInput){

            return;

        }


        const name =
            nameInput.value.trim();


        const description =
            descriptionInput
                ? descriptionInput.value.trim()
                : "";


        if(name === ""){

            alert(
                "Please enter Service Name."
            );

            return;

        }


        const editId =
            editIdInput
                ? editIdInput.value.trim()
                : "";


        const formData =
            new FormData();


        formData.append(
            "service_name",
            name
        );


        formData.append(
            "description",
            description
        );


        if(
            imageInput &&
            imageInput.files.length > 0
        ){

            formData.append(
                "image",
                imageInput.files[0]
            );

        }


        let url;


        if(editId !== ""){

            formData.append(
                "id",
                editId
            );


            url =
                SERVICES_UPDATE_API;

        }
        else{

            url =
                SERVICES_SAVE_API;

        }


        try{

            const response =
                await fetch(
                    url,
                    {
                        method: "POST",
                        body: formData
                    }
                );


            const result =
                await response.json();


            if(
                result.status !==
                "success"
            ){

                alert(
                    result.message ||
                    "Something went wrong."
                );

                return;

            }


            alert(
                result.message ||
                "Service saved successfully."
            );


            const modal =
                document.getElementById(
                    "serviceModal"
                );


            if(modal){

                modal.style.display =
                    "none";

            }


            clearServiceForm();


            await loadServices();

        }
        catch(error){

            console.error(
                "Service save/update error:",
                error
            );


            alert(
                "Unable to connect to backend."
            );

        }

    }
);


/*
================================================
DELETE SERVICE
================================================
*/

document.addEventListener(
    "click",
    async function(event){

        const button =
            event.target.closest(
                "#confirmDelete"
            );


        if(!button){

            return;

        }


        if(
            deleteServiceId === null
        ){

            return;

        }


        const id =
            Number(deleteServiceId);


        const formData =
            new FormData();


        formData.append(
            "id",
            id
        );


        try{

            const response =
                await fetch(
                    SERVICES_DELETE_API,
                    {
                        method: "POST",
                        body: formData
                    }
                );


            const result =
                await response.json();


            if(
                result.status !==
                "success"
            ){

                alert(
                    result.message ||
                    "Unable to delete service."
                );

                return;

            }


            alert(
                result.message ||
                "Service deleted successfully."
            );


            selectedServices =
                selectedServices.filter(
                    item =>
                        Number(item) !== id
                );


            deleteServiceId =
                null;


            const modal =
                document.getElementById(
                    "deleteModal"
                );


            if(modal){

                modal.style.display =
                    "none";

            }


            await loadServices();

        }
        catch(error){

            console.error(
                "Delete service error:",
                error
            );


            alert(
                "Unable to connect to backend."
            );

        }

    }
);


/*
================================================
CANCEL DELETE
================================================
*/

document.addEventListener(
    "click",
    function(event){

        const button =
            event.target.closest(
                "#cancelDelete"
            );


        if(!button){

            return;

        }


        deleteServiceId =
            null;


        const modal =
            document.getElementById(
                "deleteModal"
            );


        if(modal){

            modal.style.display =
                "none";

        }

    }
);


/*
================================================
LOAD SERVICES
================================================
*/

async function loadServices(){

    try{

        const response =
            await fetch(
                SERVICES_GET_API,
                {
                    method: "GET",
                    cache: "no-store"
                }
            );


        if(!response.ok){

            throw new Error(
                "HTTP error: " +
                response.status
            );

        }


        const result =
            await response.json();


        if(
            result.status !==
            "success"
        ){

            console.error(
                result.message ||
                "Failed to load services."
            );

            return;

        }


        // Master Admin controls availability. Health Hub Admin is read-only here.
        // Render only services approved in the master services table.
        services = Array.isArray(result.data)
            ? result.data.filter(service => Number(service.is_selected) === 1)
            : [];

        console.log("Admin-approved services:", services);


        /*
        ================================================
        RESTORE SELECTED SERVICES
        ================================================
        */

/*
================================================
GET SAVED SERVICES FOR CURRENT HOSPITAL
================================================
*/

let restoredSelected = [];

try {

    const savedResponse = await fetch(
        SELECTED_SERVICES_GET_API,
        {
            method: "GET",
            credentials: "include",
            cache: "no-store"
        }
    );

    if (!savedResponse.ok) {

        throw new Error(
            "Saved services HTTP error: " +
            savedResponse.status
        );

    }

    const savedResult =
        await savedResponse.json();


    console.log(
        "Saved services response:",
        savedResult
    );


    /*
    --------------------------------------------
    GET SAVED SERVICE NAMES
    --------------------------------------------
    */

    let savedServices =
        Array.isArray(savedResult.data)
            ? savedResult.data
            : [];


    /*
    --------------------------------------------
    MATCH SAVED NAMES WITH SERVICE CARDS
    --------------------------------------------
    */

    restoredSelected =
        savedServices
            .map(savedName => {

                const savedNameNormalized =
                    String(savedName)
                        .trim()
                        .toLowerCase();


                const matchingService =
                    services.find(service => {

                        const serviceName =
                            String(
                                service.name ||
                                service.service_name ||
                                ""
                            )
                            .trim()
                            .toLowerCase();


                        return (
                            serviceName ===
                            savedNameNormalized
                        );

                    });


                if (!matchingService) {

                    console.warn(
                        "Saved service not found in service list:",
                        savedName
                    );

                    return null;

                }


                return Number(
                    matchingService.id
                );

            })
            .filter(id =>
                id !== null &&
                !Number.isNaN(id)
            );


}
catch(error){

    console.error(
        "Failed to load saved services:",
        error
    );

}


/*
================================================
SET SELECTED SERVICES
================================================
*/

selectedServices = [
    ...new Set(restoredSelected)
];


console.log(
    "Restored selected service IDs:",
    selectedServices
);


        /*
        ================================================
        WAIT FOR DYNAMIC HTML
        ================================================
        */

        const renderWhenReady =
            () => {

                const container =
                    document.getElementById(
                        "serviceGrid"
                    );


                if(!container){

                    setTimeout(
                        renderWhenReady,
                        100
                    );

                    return;

                }


                renderServices();

            };


        renderWhenReady();

    }
    catch(error){

        console.error(
            "Failed to load services:",
            error
        );

    }

}


/*
================================================
SAVE SELECTED SERVICES
================================================
*/

document.addEventListener(
    "click",
    async function(event){

        const button =
            event.target.closest(
                "#saveServices"
            );


        if(!button){

            return;

        }


        /*
        Get selected IDs directly
        from current cards.
        */

        selectedServices = [];


        document
            .querySelectorAll(
                ".service-card-new.selected, .service-card.selected"
            )
            .forEach(
                card => {

                    /*
                    First preference:
                    data-service-id
                    */

                    let id =
                        card.dataset.serviceId;


                    /*
                    Fallback:
                    data-id
                    */

                    if(
                        id === undefined
                    ){

                        id =
                            card.dataset.id;

                    }


                    /*
                    If card does not have
                    dataset, find by card order.
                    */

                    if(
                        id === undefined
                    ){

                        return;

                    }


                    selectedServices.push(
                        Number(id)
                    );

                }
            );


        /*
        Remove duplicate IDs
        */

        selectedServices =
            [...new Set(
                selectedServices
            )];


        /*
        IMPORTANT:
        Our rendered cards need IDs.
        */

        if(
            selectedServices.length === 0
        ){

            /*
            If dataset selection wasn't
            available, calculate from
            selected class and services order.
            */

            const selectedCards =
                document.querySelectorAll(
                    ".service-card-new.selected, .service-card.selected"
                );


            selectedCards.forEach(
                card => {

                    const allCards =
                        Array.from(
                            document.querySelectorAll(
                                ".service-card-new, .service-card"
                            )
                        );


                    const index =
                        allCards.indexOf(
                            card
                        );


                    if(
                        index >= 0 &&
                        services[index]
                    ){

                        selectedServices.push(
                            Number(
                                services[index].id
                            )
                        );

                    }

                }
            );

        }


        /*
        ================================================
        SEND SELECTED SERVICES
        ================================================
        */

        try{

            /*
            Keep the same endpoint used
            by the existing Services code.
            */

      const response = await fetch(
    SELECTED_SERVICES_SAVE_API,
    {
        method: "POST",

        credentials: "include",

        headers: {
            "Content-Type": "application/json"
        },

        body: JSON.stringify({
            services: services.map(service => ({
                ...service,
                selected:
                    selectedServices.includes(
                        Number(service.id)
                    )
                        ? 1
                        : 0
            }))
        })
    }
);
            const result =
                await response.json();


            if(
                result.status ===
                "success"
            ){

                alert(
                    "Selected Services saved successfully."
                );

            }
            else{

                alert(
                    result.message ||
                    "Failed to save services."
                );

            }

        }
        catch(error){

            console.error(
                "Save Services Error:",
                error
            );


            alert(
                "Unable to save services."
            );

        }

    }
);


/*
================================================
INITIALIZE SERVICES
================================================
*/

function initializeServices(){

    const waitForServiceGrid =
        () => {

            const grid =
                document.getElementById(
                    "serviceGrid"
                );


            if(!grid){

                setTimeout(
                    waitForServiceGrid,
                    100
                );

                return;

            }


            loadServices();

        };


    waitForServiceGrid();

}

// Start the module after this script loads.
initializeServices();
