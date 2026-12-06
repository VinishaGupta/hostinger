
/* =====================================================
   FACILITIES MODULE - TOP DIRECTORY
   =====================================================

   FEATURES:
   1. Add Facility
   2. Edit Facility
   3. Delete Facility
   4. Image Preview
   5. Select / Deselect Facility
   6. Save Selected Facilities
   7. Restore selection after page refresh

   DATABASE:
   facilities.is_selected
   0 = Not selected
   1 = Selected

===================================================== */

let facilities = [];
let selectedFacilities = [];

const container = document.getElementById("facilityContainer");

// =====================================================
// PLACEHOLDER IMAGE
// =====================================================

function createPlaceholderImage(text) {

    const svg = `
        <svg xmlns="http://www.w3.org/2000/svg"
             width="500" height="300">

            <rect width="100%" height="100%" fill="#e5e7eb"/>

            <text x="50%" y="50%"
                  dominant-baseline="middle"
                  text-anchor="middle"
                  font-size="40"
                  fill="#475569">
                ${text}
            </text>

        </svg>
    `;

    return "data:image/svg+xml;charset=UTF-8," +
        encodeURIComponent(svg);
}

// =====================================================
// CLEAR FORM
// =====================================================

function clearFacilityForm() {

    document.getElementById("facilityName").value = "";

    document.getElementById("facilityDescription").value = "";

    document.getElementById("facilityImage").value = "";

    document.getElementById("editFacilityId").value = "";

    document.getElementById("modalTitle").innerText = "Add Facility";

    document.getElementById("createFacility").innerText = "Create";

    const preview = document.getElementById("imagePreview");

    preview.src = "";
    preview.style.display = "none";
}

// =====================================================
// HTML ESCAPE
// =====================================================

function escapeHTML(value) {

    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);
}

// =====================================================
// RENDER FACILITY CARDS
// =====================================================

function renderFacilities() {

    container.innerHTML = "";

    facilities.forEach(facility => {

        const facilityId = Number(facility.id);

        const selected = selectedFacilities.includes(facilityId);

        const card = document.createElement("div");

        card.className = "facility-card";

        if (selected) {
            card.classList.add("selected");
        }

        const image = facility.image || createPlaceholderImage(facility.name);

        card.innerHTML = `

            <img
                src="${escapeHTML(image)}"
                alt="${escapeHTML(facility.name)}"
                onerror="this.src='${createPlaceholderImage("Facility")}'"
            >

            <div class="card-body">

                <h3>${escapeHTML(facility.name)}</h3>

                <p>${escapeHTML(facility.description)}</p>

                <div class="card-actions">

                    <button type="button" class="edit-btn">
                        Edit
                    </button>

                    <button type="button" class="delete-btn">
                        Delete
                    </button>

                </div>

                <button type="button" class="select-btn">
                    ${selected ? "Selected ✓" : "Select Facility"}
                </button>

            </div>

        `;

        // Whole card click - select / deselect

        card.onclick = function () {
            toggleFacility(facilityId);
        };

        // Edit button

        card.querySelector(".edit-btn").onclick = function (e) {

            e.stopPropagation();

            editFacility(facilityId);

        };

        // Delete button

        card.querySelector(".delete-btn").onclick = function (e) {

            e.stopPropagation();

            deleteFacility(facilityId);

        };

        // Select button

        card.querySelector(".select-btn").onclick = function (e) {

            e.stopPropagation();

            toggleFacility(facilityId);

        };

        container.appendChild(card);

    });

}

// =====================================================
// SELECT / UNSELECT FACILITY
// =====================================================

function toggleFacility(id) {

    id = Number(id);

    if (selectedFacilities.includes(id)) {

        selectedFacilities = selectedFacilities.filter(
            item => item !== id
        );

    } else {

        selectedFacilities.push(id);

    }

    renderFacilities();

}

// =====================================================
// OPEN ADD FACILITY MODAL
// =====================================================

document.getElementById("openFacilityModal").onclick = function () {

    clearFacilityForm();

    document.getElementById("facilityModal").style.display = "flex";

};

// =====================================================
// CLOSE MODAL
// =====================================================

document.getElementById("closeModal").onclick = function () {

    document.getElementById("facilityModal").style.display = "none";

    clearFacilityForm();

};

// =====================================================
// CLOSE MODAL WHEN CLICKING OUTSIDE
// =====================================================

window.onclick = function (e) {

    const modal = document.getElementById("facilityModal");

    if (e.target === modal) {

        modal.style.display = "none";

        clearFacilityForm();

    }

};

// =====================================================
// EDIT FACILITY
// =====================================================

function editFacility(id) {

    const facility = facilities.find(
        item => Number(item.id) === Number(id)
    );

    if (!facility) {
        alert("Facility not found.");
        return;
    }

    document.getElementById("facilityName").value = facility.name;

    document.getElementById("facilityDescription").value =
        facility.description || "";

    document.getElementById("editFacilityId").value = id;

    document.getElementById("modalTitle").innerText = "Edit Facility";

    document.getElementById("createFacility").innerText = "Update";

    const preview = document.getElementById("imagePreview");

    if (facility.image) {

        preview.src = facility.image;
        preview.style.display = "block";

    } else {

        preview.src = "";
        preview.style.display = "none";

    }

    document.getElementById("facilityModal").style.display = "flex";

}

// =====================================================
// DELETE FACILITY
// =====================================================

function deleteFacility(id) {

    if (!confirm("Are you sure you want to delete this facility?")) {
        return;
    }

    const formData = new FormData();

    formData.append("id", id);

    fetch("api/facilities/delete.php", {

        method: "POST",
        body: formData

    })

    .then(res => res.json())

    .then(response => {

        if (response.status === "success") {

            alert(response.message);

            loadFacilities();

        } else {

            alert(response.message || "Unable to delete facility.");

        }

    })

    .catch(error => {

        console.error(error);

        alert("Something went wrong while deleting.");

    });

}

// =====================================================
// IMAGE PREVIEW
// =====================================================

document.getElementById("facilityImage").onchange = function (e) {

    const preview = document.getElementById("imagePreview");

    if (e.target.files.length > 0) {

        preview.src = URL.createObjectURL(e.target.files[0]);

        preview.style.display = "block";

    }

};

// =====================================================
// CREATE / UPDATE FACILITY
// =====================================================

document.getElementById("createFacility").onclick = function () {

    const name = document.getElementById("facilityName").value.trim();

    const description =
        document.getElementById("facilityDescription").value.trim();

    const image = document.getElementById("facilityImage");

    const editId = document.getElementById("editFacilityId").value;

    if (name === "") {

        alert("Enter facility name.");

        return;

    }

    const formData = new FormData();

    formData.append("facility_name", name);

    formData.append("description", description);

    if (image.files.length > 0) {

        formData.append("image", image.files[0]);

    }

    let apiURL = "api/facilities/save.php";

    // UPDATE EXISTING FACILITY

    if (editId !== "") {

        formData.append("id", editId);

        apiURL = "api/facilities/update.php";

    }

    const button = document.getElementById("createFacility");

    button.disabled = true;

    fetch(apiURL, {

        method: "POST",
        body: formData

    })

    .then(res => res.json())

    .then(response => {

        if (response.status === "success") {

            alert(response.message);

            clearFacilityForm();

            document.getElementById("facilityModal").style.display = "none";

            loadFacilities();

        } else {

            alert(response.message || "Unable to save facility.");

        }

    })

    .catch(error => {

        console.error(error);

        alert("Something went wrong while saving facility.");

    })

    .finally(() => {

        button.disabled = false;

    });

};

// =====================================================
// SAVE SELECTED FACILITIES TO DATABASE
// =====================================================

document.getElementById("saveFacilities").onclick = function () {

    const button = this;

    const formData = new FormData();

    formData.append(
        "selected_ids",
        JSON.stringify(selectedFacilities)
    );

    button.disabled = true;

    fetch("api/facilities/save_selection.php", {

        method: "POST",
        body: formData

    })

    .then(res => res.json())

    .then(response => {

        if (response.status === "success") {

            alert("Selected facilities saved successfully!");

            // Reload saved selections from database
            loadFacilities();

        } else {

            alert(response.message || "Failed to save selected facilities.");

        }

    })

    .catch(error => {

        console.error("Save selection error:", error);

        alert("Something went wrong while saving selections.");

    })

    .finally(() => {

        button.disabled = false;

    });

};

// =====================================================
// LOAD FACILITIES FROM DATABASE
// =====================================================

function loadFacilities() {

    fetch("api/facilities/get.php", {

        method: "GET",
        cache: "no-store"

    })

    .then(res => {

        if (!res.ok) {
            throw new Error("Failed to fetch facilities.");
        }

        return res.json();

    })

    .then(response => {

        if (response.status === "success") {

            facilities = response.data || [];

            // RESTORE SELECTION FROM DATABASE

            selectedFacilities = facilities

                .filter(facility =>
                    Number(facility.is_selected) === 1
                )

                .map(facility =>
                    Number(facility.id)
                );

            // Display cards with saved selection

            renderFacilities();

        } else {

            console.error(response.message);

        }

    })

    .catch(error => {

        console.error("Error loading facilities:", error);

        container.innerHTML = "<p>Unable to load facilities.</p>";

    });

}

// =====================================================
// INITIAL PAGE LOAD
// =====================================================

document.addEventListener("DOMContentLoaded", function () {

    loadFacilities();

});
