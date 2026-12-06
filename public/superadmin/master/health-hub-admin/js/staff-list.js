
/* ============================================================
   STAFF LIST MODULE

   Displays staff members associated with the hospital.

   Backend APIs:
   GET  api/staff/list.php
   POST api/staff/delete.php

   DEMO:
   Uses localStorage records created by Add Staff.
============================================================ */

const STAFF_LIST_DEMO_MODE = false;

const STAFF_LIST_API = {
    list: "api/staff/list.php",
    remove: "api/staff/delete.php"
};

const STAFF_LIST_STORAGE_KEY = "healthHubAddedStaff";

let staffListRecords = [];

let selectedStaffForRemoval = null;


/* ============================================================
   INITIALIZATION
============================================================ */

async function initializeStaffListSection() {

    console.log("Staff List Section Initialized");

    const tbody = document.getElementById("staffListTableBody");

    if (!tbody) {
        console.error("Staff List: table body not found.");
        return;
    }

    bindStaffListEvents();

    await loadStaffList();

}


/* ============================================================
   EVENT BINDING
============================================================ */

function bindStaffListEvents() {

    const searchInput = document.getElementById("staffListSearch");

    const searchButton = document.getElementById("searchStaffListBtn");

    const tbody = document.getElementById("staffListTableBody");

    const cancelButton = document.getElementById("cancelStaffListDelete");

    const confirmButton = document.getElementById("confirmStaffListDelete");

    if (searchButton && searchButton.dataset.bound !== "true") {

        searchButton.dataset.bound = "true";

        searchButton.addEventListener("click", renderStaffList);

    }

    if (searchInput && searchInput.dataset.bound !== "true") {

        searchInput.dataset.bound = "true";

        searchInput.addEventListener("input", renderStaffList);

    }

    if (tbody && tbody.dataset.bound !== "true") {

        tbody.dataset.bound = "true";

        tbody.addEventListener("click", function (event) {

            const button = event.target.closest("[data-remove-staff]");

            if (!button || button.disabled) return;

            const staffId = button.dataset.removeStaff;

            openStaffListDeleteModal(staffId);

        });

    }

    if (cancelButton && cancelButton.dataset.bound !== "true") {

        cancelButton.dataset.bound = "true";

        cancelButton.addEventListener("click", closeStaffListDeleteModal);

    }

    if (confirmButton && confirmButton.dataset.bound !== "true") {

        confirmButton.dataset.bound = "true";

        confirmButton.addEventListener("click", removeSelectedStaff);

    }

    const modal = document.getElementById("staffListDeleteModal");

    if (modal && modal.dataset.bound !== "true") {

        modal.dataset.bound = "true";

        modal.addEventListener("click", function (event) {

            if (event.target === modal) {
                closeStaffListDeleteModal();
            }

        });

    }

}


/* ============================================================
   LOAD STAFF LIST
============================================================ */

async function loadStaffList() {

    const tbody = document.getElementById("staffListTableBody");

    if (!tbody) return;

    tbody.innerHTML = `
        <tr>
            <td colspan="8" class="staff-list-loading">
                <i class="fa-solid fa-spinner fa-spin"></i>
                Loading staff records...
            </td>
        </tr>
    `;

    try {

        if (STAFF_LIST_DEMO_MODE) {

            staffListRecords = getDemoStaffList();

        } else {

            if (typeof getHospitalRegistrationNumber !== "function") {

                throw new Error(
                    "Hospital registration number function is unavailable."
                );

            }

            const registrationNumber =
                await getHospitalRegistrationNumber();

            if (!registrationNumber) {

                throw new Error(
                    "Hospital registration number is unavailable."
                );

            }

            const url = new URL(
                STAFF_LIST_API.list,
                window.location.href
            );

            url.searchParams.set(
                "registration_number",
                String(registrationNumber).trim()
            );

            const response = await fetch(url.toString(), {

                method: "GET",

                credentials: "same-origin",

                cache: "no-store",

                headers: {
                    Accept: "application/json"
                }

            });

            const result = await parseStaffListResponse(
                response,
                "Staff List API"
            );

            if (!response.ok || result.success !== true) {

                throw new Error(
                    result.message || "Could not load staff records."
                );

            }

            staffListRecords = Array.isArray(result.data)
                ? result.data
                : [];

        }

        renderStaffList();

        console.log(
            "Staff List loaded:",
            staffListRecords.length
        );

    } catch (error) {

        console.error("Staff List loading error:", error);

        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="staff-list-error">
                    ${escapeStaffListHtml(error.message)}
                </td>
            </tr>
        `;

    }

}


/* ============================================================
   DEMO STAFF LIST
============================================================ */

function getDemoStaffList() {

    try {

        const records = localStorage.getItem(
            STAFF_LIST_STORAGE_KEY
        );

        const parsed = records ? JSON.parse(records) : [];

        return Array.isArray(parsed) ? parsed : [];

    } catch (error) {

        console.error("Demo staff storage error:", error);

        return [];

    }

}


/* ============================================================
   RENDER STAFF LIST
============================================================ */

function renderStaffList() {

    const tbody = document.getElementById("staffListTableBody");

    const searchInput = document.getElementById("staffListSearch");

    const countElement = document.getElementById("staffListCount");

    if (!tbody) return;

    const query = (
        searchInput?.value || ""
    ).trim().toLowerCase();

    const filtered = staffListRecords.filter(function (staff) {

        return [

            staff.full_name,

            staff.staff_name,

            staff.first_name,

            staff.last_name,

            staff.choice_id,

            staff.mobile,

            staff.mobile_number,

            staff.category,

            staff.staff_category,

            staff.designation,

            staff.department

        ].some(function (value) {

            return String(value || "")
                .toLowerCase()
                .includes(query);

        });

    });

    if (countElement) {

        countElement.textContent = staffListRecords.length;

    }

    if (filtered.length === 0) {

        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="staff-list-empty">
                    ${
                        query
                            ? "No matching staff members found."
                            : "No staff members have been added to this hospital yet."
                    }
                </td>
            </tr>
        `;

        return;

    }

    tbody.innerHTML = filtered.map(function (staff, index) {

        const name = staff.full_name ||
            staff.staff_name ||
            [
                staff.first_name,
                staff.last_name
            ].filter(Boolean).join(" ") ||
            "Name not provided";

        const choiceId = staff.choice_id || "—";

        const category =
            staff.category || staff.staff_category || "—";

        const mobile =
            staff.mobile || staff.mobile_number || "—";

        /*
         * Demo records use choice_id as their identifier.
         * Backend records should return association_id.
         */

        const removeId = STAFF_LIST_DEMO_MODE
            ? choiceId
            : staff.association_id;

        const disabled = !removeId || removeId === "—";

        return `

            <tr>

                <td>${index + 1}</td>

                <td>
                    <span class="staff-list-choice-badge">
                        ${escapeStaffListHtml(choiceId)}
                    </span>
                </td>

                <td>
                    <strong>
                        ${escapeStaffListHtml(name)}
                    </strong>
                </td>

                <td>
                    ${escapeStaffListHtml(category)}
                </td>

                <td>
                    ${escapeStaffListHtml(staff.designation || "—")}
                </td>

                <td>
                    ${escapeStaffListHtml(staff.department || "—")}
                </td>

                <td>
                    ${escapeStaffListHtml(mobile)}
                </td>

                <td>

                    <button
                        type="button"
                        class="staff-list-delete-btn"
                        data-remove-staff="${escapeStaffListHtml(removeId || "")}"
                        title="Remove staff"
                        ${disabled ? "disabled" : ""}>

                        <i class="fa-solid fa-trash"></i>

                    </button>

                </td>

            </tr>

        `;

    }).join("");

}


/* ============================================================
   OPEN DELETE CONFIRMATION
============================================================ */

function openStaffListDeleteModal(staffId) {

    const staff = staffListRecords.find(function (item) {

        const id = STAFF_LIST_DEMO_MODE
            ? item.choice_id
            : item.association_id;

        return String(id) === String(staffId);

    });

    if (!staff) return;

    selectedStaffForRemoval = staff;

    const modal = document.getElementById("staffListDeleteModal");

    const message = document.getElementById("staffListDeleteMessage");

    const name = staff.full_name ||
        staff.staff_name ||
        "this staff member";

    if (message) {

        message.textContent =
            "Are you sure you want to remove " +
            name +
            " from your hospital?";

    }

    if (modal) {

        modal.style.display = "flex";

    }

}


/* ============================================================
   CLOSE DELETE CONFIRMATION
============================================================ */

function closeStaffListDeleteModal() {

    const modal = document.getElementById("staffListDeleteModal");

    if (modal) {

        modal.style.display = "none";

    }

    selectedStaffForRemoval = null;

}


/* ============================================================
   REMOVE STAFF
============================================================ */

async function removeSelectedStaff() {

    if (!selectedStaffForRemoval) return;

    const confirmButton =
        document.getElementById("confirmStaffListDelete");

    if (confirmButton) {

        confirmButton.disabled = true;

    }

    try {

        if (STAFF_LIST_DEMO_MODE) {

            const choiceId = selectedStaffForRemoval.choice_id;

            const updatedRecords = staffListRecords.filter(function (staff) {

                return staff.choice_id !== choiceId;

            });

            localStorage.setItem(
                STAFF_LIST_STORAGE_KEY,
                JSON.stringify(updatedRecords)
            );

            staffListRecords = updatedRecords;

        } else {

            const associationId =
                selectedStaffForRemoval.association_id;

            if (!associationId) {

                throw new Error(
                    "Staff association ID is missing."
                );

            }

            const response = await fetch(

                new URL(
                    STAFF_LIST_API.remove,
                    window.location.href
                ),

                {

                    method: "POST",

                    credentials: "same-origin",

                    headers: {
                        "Content-Type": "application/json",
                        Accept: "application/json"
                    },

                    body: JSON.stringify({

                        association_id: associationId

                    })

                }

            );

            const result = await parseStaffListResponse(
                response,
                "Staff Delete API"
            );

            if (!response.ok || result.success !== true) {

                throw new Error(
                    result.message || "Failed to remove staff."
                );

            }

            await loadStaffList();

        }

        closeStaffListDeleteModal();

        renderStaffList();

        showStaffListNotification(
            "Staff member removed successfully.",
            "success"
        );

    } catch (error) {

        console.error("Remove staff error:", error);

        showStaffListNotification(
            error.message || "Unable to remove staff.",
            "error"
        );

    } finally {

        if (confirmButton) {

            confirmButton.disabled = false;

        }

    }

}


/* ============================================================
   API JSON PARSER
============================================================ */

async function parseStaffListResponse(response, apiName) {

    const responseText = await response.text();

    const cleanedText = responseText
        .replace(/^\uFEFF/, "")
        .trim();

    try {

        return JSON.parse(cleanedText);

    } catch (error) {

        console.error(apiName + " raw response:", responseText);

        throw new Error(
            apiName + " returned invalid JSON. Check its PHP file."
        );

    }

}


/* ============================================================
   HTML ESCAPING
============================================================ */

function escapeStaffListHtml(value) {

    return String(value ?? "").replace(/[&<>"']/g, function (char) {

        return {

            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"

        }[char];

    });

}


/* ============================================================
   NOTIFICATION
============================================================ */

function showStaffListNotification(message, type) {

    console.log(
        "Staff List " + type + ": " + message
    );

    alert(message);

}
