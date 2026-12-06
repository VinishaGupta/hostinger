/* ==========================================================

BACKEND DEVELOPER NOTES

Database Table

hospital_gallery

------------------------------------------------------------

id

hospital_id

image_path

image_label

is_selected

display_order

status

created_at

updated_at

------------------------------------------------------------

POST

/api/hospital/photos

multipart/form-data

photos[]

labels[]

selected[]

------------------------------------------------------------

Backend Responsibilities

1. Upload all images.

2. Save labels.

3. Save is_selected value.

4. While loading gallery return

[
    {
        "id":1,
        "image_path":"uploads/hospital/icu.jpg",
        "image_label":"ICU",
        "is_selected":1
    }
]

Frontend will automatically highlight

photos where

is_selected = 1

========================================================== */


async function loadHospitalPhotos() {

    const gallery = document.getElementById("photoGallery");

    try {

        const response = await fetch(
            "https://superadmin.livtara.in/master/health-hub-admin/api/hospital-photos/get.php",
            {
                method: "GET",
                credentials: "include",
                cache: "no-store"
            }
        );

        const result = await response.json();
       
        if (!response.ok || result.status !== "success") {
            throw new Error(result.message || "Unable to load hospital photos.");
        }
        
        // Store latest photo quota received from backend
if (result.quota) {
    hospitalPhotoQuota = {
        free_photos: Number(result.quota.free_photos || 3),
        purchased_photos: Number(result.quota.purchased_photos || 0),
        total_allowed: Number(result.quota.total_allowed || 3),
        uploaded_photos: Number(result.quota.uploaded_photos || 0),
        remaining_photos: Number(result.quota.remaining_photos || 0)
    };
}

        gallery.innerHTML = "";

        result.data.forEach(photo => {

            const card = document.createElement("div");

            card.className = "photo-card";

            card.innerHTML = `
                <div class="photo-selection-badge">
                    <i class="fa-solid fa-check"></i>
                </div>
            `;

        photo.is_selected = Number(photo.is_selected) === 1 ||
                    photo.is_selected === true;
                    card.dataset.photoId = photo.id;
card.dataset.savedSelected = photo.is_selected ? "1" : "0";
card.classList.toggle(
    "selected-photo",
    photo.is_selected
);

            const image = document.createElement("img");

            image.src =
                "https://superadmin.livtara.in/master/health-hub-admin/" +
                photo.image_path;

            image.alt = "Hospital Photo";

            const label = document.createElement("div");

            label.className = "photo-label";
            label.textContent = photo.image_label || "No Label";

            card.appendChild(image);
            card.appendChild(label);
            // Edit Photo Label
const editButton = document.createElement("button");
editButton.className = "edit-photo";
editButton.innerHTML = '<i class="fa-solid fa-pen"></i> Edit';
editButton.onclick = async function(e) {
    e.stopPropagation();

    const newLabel = prompt(
        "Edit photo label:",
        photo.image_label || ""
    );

    if (newLabel === null) return;

    const formData = new FormData();
    formData.append("action", "update_label");
    formData.append("photo_id", photo.id);
    formData.append("image_label", newLabel.trim());

    editButton.disabled = true;

    try {
        const response = await fetch(
            "https://superadmin.livtara.in/master/health-hub-admin/api/hospital-photos/save.php",
            {
                method: "POST",
                credentials: "include",
                body: formData
            }
        );

        const result = await response.json();

        if (!response.ok || result.status !== "success") {
            throw new Error(result.message || "Photo label update failed.");
        }

       photo.image_label = result.image_label;
label.textContent = result.image_label || "No Label";
editedExistingPhotos = true;


        alert("Photo label updated successfully.");

    } catch (error) {
        console.error("Photo label update error:", error);
        alert(error.message || "Unable to update photo label.");

      } finally {
        editButton.disabled = false;
    }
};

card.appendChild(editButton);
const deleteButton = document.createElement("button");
deleteButton.className = "remove-photo";
deleteButton.innerHTML = '<i class="fa-solid fa-trash"></i>';
deleteButton.onclick = async function(e) {
    e.stopPropagation();

    if (!confirm("Delete this photo?")) return;

    const formData = new FormData();
    formData.append("action", "delete_photo");
    formData.append("photo_id", photo.id);

    deleteButton.disabled = true;

    try {
        const response = await fetch(
            "https://superadmin.livtara.in/master/health-hub-admin/api/hospital-photos/save.php",
            {
                method: "POST",
                credentials: "include",
                body: formData
            }
        );

        const result = await response.json();

        if (!response.ok || result.status !== "success") {
            throw new Error(result.message || "Photo deletion failed.");
        }

        card.remove();

    } catch (error) {
        console.error("Photo delete error:", error);
        alert(error.message || "Unable to delete photo.");
        deleteButton.disabled = false;
    }
};

card.appendChild(deleteButton);

// card.appendChild(deleteButton);
card.onclick = async function () {

    const isCurrentlySelected = card.classList.contains("selected-photo");

    // Unselect photo
    if (isCurrentlySelected) {

        photo.is_selected = false;
        card.classList.remove("selected-photo");

        if (card.dataset.savedSelected === "1") {

            const selectedIds = [];

            gallery.querySelectorAll(
                ".photo-card[data-photo-id]"
            ).forEach(existingCard => {

                if (
                    existingCard !== card &&
                    existingCard.dataset.savedSelected === "1"
                ) {
                    selectedIds.push(
                        Number(existingCard.dataset.photoId)
                    );
                }

            });

            const formData = new FormData();

            formData.append("action", "update_selection");
            formData.append(
                "selected_ids",
                JSON.stringify(selectedIds)
            );

            try {

                const response = await fetch(
                    "https://superadmin.livtara.in/master/health-hub-admin/api/hospital-photos/save.php",
                    {
                        method: "POST",
                        credentials: "include",
                        body: formData
                    }
                );

                const result = await response.json();

                if (!response.ok || result.status !== "success") {
                    throw new Error(
                        result.message || "Photo update failed."
                    );
                }

                card.dataset.savedSelected = "0";

            } catch (error) {

                console.error("Photo unselection error:", error);

                photo.is_selected = true;
                card.classList.add("selected-photo");

                alert(error.message || "Unable to update photo.");

            }
        }

        return;
    }

    // Select photo
    const selectedCount = gallery.querySelectorAll(
        ".photo-card.selected-photo"
    ).length;

    if (selectedCount >= 3) {

        document.getElementById(
            "photoPaymentModal"
        ).classList.add("active");

        return;
    }

    photo.is_selected = true;
    card.classList.add("selected-photo");

};
gallery.appendChild(card);
});

} catch (error) {

    console.error("Hospital photos load error:", error);

}

}
/* ==========================================================
        INITIALIZE
========================================================== */

function initializeHospitalPhotos(){
    loadHospitalPhotos();
    document.getElementById("photoPaymentModal")?.classList.remove("active");
    
//   selectedPhotos=[];
   
//   selectedPhotos=[];
    
//     pendingPhotos=[];
//     currentPhoto=null;

    const saveBtn =
    document.getElementById("saveLabelBtn");

    const noBtn =
    document.getElementById("noLabelBtn");

    const labelModal =
    document.getElementById("photoLabelModal");

    const labelInput =
    document.getElementById("photoLabelInput");


        saveBtn.onclick=function(){

            if(!currentPhoto){
                return;
            }

            currentPhoto.label =
            labelInput.value.trim();


            addPhotoCard(currentPhoto);


            labelModal.classList.remove("active");


            currentPhoto=null;


            setTimeout(()=>{

                openNextPhoto();

            },200);

        };
            noBtn.onclick=function(){

                if(!currentPhoto){
                    return;
                }


                currentPhoto.label="";


                addPhotoCard(currentPhoto);


                labelModal.classList.remove("active");


                currentPhoto=null;


                setTimeout(()=>{

                    openNextPhoto();

                },200);

            };

}


/* ==========================================================
        OPEN FILE PICKER
========================================================== */

document.addEventListener("click",function(e){

    if(!e.target.closest("#uploadPhotoBtn")){

        return;

    }

const input = document.getElementById("hospitalPhotos");

input.value = "";

input.click();

});


/* ==========================================================
        IMAGE PREVIEW + LABEL POPUP
========================================================== */

let selectedPhotos = [];
let editedExistingPhotos = false;
let pendingPhotos = [];
let currentPhoto = null;

// Number of additional photos requested for payment
let pendingPhotoPaymentQuantity = 1;

// Hospital photo upload quota from backend
let hospitalPhotoQuota = {
    free_photos: 3,
    purchased_photos: 0,
    total_allowed: 3,
    uploaded_photos: 0,
    remaining_photos: 3
};


document.addEventListener("change",function(e){

    if(e.target.id!="hospitalPhotos"){

        return;

    }


    pendingPhotos = [...e.target.files];


    e.target.value="";


    openNextPhoto();

});


/* ==========================================================
        OPEN NEXT IMAGE
========================================================== */


/* ==========================================================
   OPEN NEXT IMAGE - 3 FREE PHOTO LIMIT
========================================================== */

function openNextPhoto() {

    if (pendingPhotos.length === 0) {
        return;
    }

    const gallery = document.getElementById("photoGallery");

    // Count photos already stored in database
    const savedPhotoCount = gallery.querySelectorAll(
        ".photo-card[data-photo-id]"
    ).length;
    
    console.log(
    "GALLERY CARDS:",
    [...gallery.querySelectorAll(".photo-card")].map(card => ({
        photoId: card.dataset.photoId,
        savedPhotoId: card.dataset.savedPhotoId
    }))
);

    // Count new photos currently waiting to be saved
    const newPhotoCount = selectedPhotos.length;

    const totalPhotoCount = savedPhotoCount + newPhotoCount;
    
    console.log("PHOTO QUOTA DEBUG:", {
    savedPhotoCount,
    newPhotoCount,
    totalPhotoCount,
    totalAllowed: hospitalPhotoQuota.total_allowed,
    purchasedPhotos: hospitalPhotoQuota.purchased_photos
});

    // Check total allowed photos from backend quota
    if (
        totalPhotoCount >= Number(hospitalPhotoQuota.total_allowed || 3)
    ) {

        // Count additional photos requested
        pendingPhotoPaymentQuantity = Math.max(
            1,
            pendingPhotos.length
        );

        // Show payment popup
        document.getElementById(
            "photoPaymentModal"
        )?.classList.add("active");

        return;
    }

    // Continue with next free photo
    const file = pendingPhotos.shift();

    currentPhoto = {
        id: null,
        file: file,
        label: "",
        selected: false
    };

    const reader = new FileReader();

    reader.onload = function(event) {

        const labelModal = document.getElementById(
            "photoLabelModal"
        );

        const labelPreview = document.getElementById(
            "labelPreviewImage"
        );

        const labelInput = document.getElementById(
            "photoLabelInput"
        );

        labelPreview.src = event.target.result;
        labelInput.value = "";

        labelModal.classList.add("active");
    };

    reader.readAsDataURL(file);
}


// Resume pending photo uploads after successful Photo Bank payment
window.addEventListener("photoBankPaymentSuccess", async function () {

    try {
        await loadHospitalPhotos();

        // Continue processing the photos waiting for upload
        document.getElementById("photoPaymentModal")?.classList.remove("active");

        openNextPhoto();

    } catch (error) {
        console.error("Photo Bank quota refresh error:", error);
        alert("Payment successful, but photo quota refresh failed. Please try again.");
    }

});
/* ==========================================================
        SAVE LABEL
========================================================== */


/* ==========================================================
        NO LABEL
========================================================== */


/* ==========================================================
        CREATE PHOTO CARD
========================================================== */

function addPhotoCard(photo) {

    selectedPhotos.push(photo);

    const gallery = document.getElementById("photoGallery");
    const reader = new FileReader();

    reader.onload = function(event) {

        const card = document.createElement("div");
        card.className = "photo-card";

        const badge = document.createElement("div");
        badge.className = "photo-selection-badge";
        badge.innerHTML = '<i class="fa-solid fa-check"></i>';

        const image = document.createElement("img");
        image.src = event.target.result;
        image.alt = "Hospital Photo";

        const label = document.createElement("div");
        label.className = "photo-label";
        label.textContent = photo.label || "No Label";

        const editButton = document.createElement("button");
        editButton.className = "edit-photo";
        editButton.innerHTML = '<i class="fa-solid fa-pen"></i> Edit';

        editButton.onclick = function(e) {
            e.stopPropagation();

            const newLabel = prompt(
                "Edit photo label:",
                photo.label || ""
            );

            if (newLabel === null) return;

            photo.label = newLabel.trim();
            label.textContent = photo.label || "No Label";
        };

        const deleteButton = document.createElement("button");
        deleteButton.className = "remove-photo";
        deleteButton.innerHTML = '<i class="fa-solid fa-trash"></i>';

        deleteButton.onclick = function(e) {
            e.stopPropagation();

            if (!confirm("Delete this photo?")) return;

            selectedPhotos = selectedPhotos.filter(
                item => item !== photo
            );

            card.remove();
        };

        card.appendChild(badge);
        card.appendChild(image);
        card.appendChild(label);
        card.appendChild(editButton);
        card.appendChild(deleteButton);

        card.onclick = function(e) {

            if (
                e.target.closest(".remove-photo") ||
                e.target.closest(".edit-photo")
            ) {
                return;
            }

            const selectedCount = selectedPhotos.filter(
                item => item.selected
            ).length;

            if (!photo.selected && selectedCount >= 3) {
                document.getElementById(
                    "photoPaymentModal"
                ).classList.add("active");

                return;
            }

            photo.selected = !photo.selected;

            card.classList.toggle(
                "selected-photo",
                photo.selected
            );
        };

        gallery.appendChild(card);
    };

    reader.readAsDataURL(photo.file);
}
      
        

/*
====================================================

BACKEND

DELETE

/api/hospital/photos/{photo_id}

When image already exists in database

1. Delete image from uploads folder.
2. Delete record from hospital_gallery.
3. Return success response.

====================================================
*/


/* ==========================================================
        RESET
========================================================== */

document.addEventListener("click",function(e){

    if(!e.target.closest(".photo-reset")){

        return;

    }

    if(!confirm(

        "Remove all uploaded photos?"

    )){

        return;

    }

    selectedPhotos = [];
pendingPhotos = [];
currentPhoto = null;
document.getElementById("hospitalPhotos").value = "";
document.getElementById("photoGallery").innerHTML = "";

    document.getElementById(

        "hospitalPhotos"

    ).value = "";

});

/*
====================================================

BACKEND

POST

/api/hospital/photos

Request

photos[]

Save every image.

Return uploaded image paths.

Frontend should refresh gallery
using returned data.

====================================================
*/

/* ==========================================================
        HOSPITAL PHOTOS SUCCESS POPUP
========================================================== */
function showHospitalPhotosSuccess() {
    alert("Hospital photos saved successfully.");
}
/* ==========================================================
        SAVE PHOTOS
========================================================== */


/* ==========================================================
   SAVE HOSPITAL PHOTOS
========================================================== */

document.addEventListener("click", async function (e) {

    const saveButton = e.target.closest(".save-hospital-photos");

    if (!saveButton) return;

    const gallery = document.getElementById("photoGallery");

    const existingCards = gallery.querySelectorAll(
        ".photo-card[data-photo-id]"
    );

    const selectedExistingIds = [];

    existingCards.forEach(card => {
        if (card.classList.contains("selected-photo")) {
            selectedExistingIds.push(
                Number(card.dataset.photoId)
            );
        }
    });

    if (selectedPhotos.length === 0 && existingCards.length === 0) {
        alert("Please upload at least one photo.");
        return;
    }

    saveButton.disabled = true;

    try {

        /* STEP 1: UPDATE EXISTING PHOTO SELECTION */

        // Important: Skip this API call on first upload.
        if (existingCards.length > 0) {

// Update selection ONLY when saved photos already exist
if (existingCards.length > 0) {

    const selectionData = new FormData();

    selectionData.append("action", "update_selection");

    selectionData.append(
        "selected_ids",
        JSON.stringify(selectedExistingIds)
    );

    const selectionResponse = await fetch(
        "https://superadmin.livtara.in/master/health-hub-admin/api/hospital-photos/save.php",
        {
            method: "POST",
            credentials: "include",
            body: selectionData
        }
    );

    const selectionResult = await selectionResponse.json();

    if (
        !selectionResponse.ok ||
        selectionResult.status !== "success"
    ) {
        throw new Error(
            selectionResult.message ||
            "Photo selection save failed."
        );
    }
}

        }

        /* STEP 2: IF NO NEW PHOTOS, FINISH */

        if (selectedPhotos.length === 0) {

            showHospitalPhotosSuccess();

            editedExistingPhotos = false;

            await loadHospitalPhotos();

            return;
        }

        /* STEP 3: UPLOAD NEW PHOTOS */

        const formData = new FormData();

        selectedPhotos.forEach(photo => {

            formData.append("photos[]", photo.file);

            formData.append(
                "labels[]",
                photo.label || ""
            );

            formData.append(
                "selected[]",
                photo.selected ? "1" : "0"
            );

        });

        const response = await fetch(
            "https://superadmin.livtara.in/master/health-hub-admin/api/hospital-photos/save.php",
            {
                method: "POST",
                credentials: "include",
                body: formData
            }
        );

        const result = await response.json();

        if (!response.ok || result.status !== "success") {
            throw new Error(
                result.message || "Photo upload failed."
            );
        }

        /* STEP 4: SUCCESS AND REFRESH */

        showHospitalPhotosSuccess();

        selectedPhotos = [];
        pendingPhotos = [];
        currentPhoto = null;

        document.getElementById("hospitalPhotos").value = "";

        await loadHospitalPhotos();

    } catch (error) {

        console.error("Hospital photo save error:", error);

        alert(error.message || "Unable to save hospital photos.");

    } finally {

        saveButton.disabled = false;

    }

});

/* ==========================================================
        CANCEL PAYMENT POPUP
========================================================== */

document.addEventListener("click", function(e){

    if(e.target.closest("#cancelPhotoPayment")){

        document.getElementById(
            "photoPaymentModal"
        ).classList.remove("active");

    }

});


/* ==========================================================
        GO TO PAYMENT
========================================================== */


/* ==========================================================
   CONTINUE TO PHOTO BANK PAYMENT
========================================================== */

document.addEventListener("click", async function(e) {

    const payButton = e.target.closest("#goToPaymentBtn");

    if (!payButton) {
        return;
    }

    const modal = document.getElementById(
        "photoPaymentModal"
    );

    modal?.classList.remove("active");

    const paymentNav = document.querySelector(
        '.module-btn[data-section="payment"]'
    );

    if (!paymentNav) {
        console.error("Payment navigation not found.");
        return;
    }

    try {

        // Highlight Payment menu
        document.querySelectorAll(".module-btn").forEach(btn => {
            btn.classList.remove("active");
        });

        paymentNav.classList.add("active");

        // Load Payment section
        await loadSection("payment");

        // Set number of additional photos to purchase
        const quantityInput = document.getElementById(
            "photoQuantity"
        );

        if (quantityInput) {
            quantityInput.value = String(
                pendingPhotoPaymentQuantity
            );
        }

        // Automatically open Photo Bank Payment card
        const photoPaymentButton = document.getElementById(
            "photoOpenBtn"
        );

        if (photoPaymentButton) {

            photoPaymentButton.click();

        } else {

            console.error("Photo Bank Payment button not found.");

        }

    } catch (error) {

        console.error("Photo Bank navigation error:", error);

        alert("Unable to open Photo Bank Payment. Please try again.");

    }

});


/* ==========================================================
   AUTO INITIALIZE HOSPITAL GALLERY
   Load saved photos whenever gallery section is opened
========================================================== */

(function () {

    let initializedGallery = null;

    function initializeGalleryWhenAvailable() {

        const gallery = document.getElementById("photoGallery");

        if (!gallery) {
            return;
        }

        // Prevent duplicate initialization
        if (initializedGallery === gallery) {
            return;
        }

        initializedGallery = gallery;

        console.log("Hospital Gallery detected. Loading saved photos...");

        initializeHospitalPhotos();

    }

    // Check immediately
    initializeGalleryWhenAvailable();

    // Also detect dynamically loaded dashboard sections
    const galleryObserver = new MutationObserver(function () {

        initializeGalleryWhenAvailable();

    });

    galleryObserver.observe(document.documentElement, {
        childList: true,
        subtree: true
    });

})();




