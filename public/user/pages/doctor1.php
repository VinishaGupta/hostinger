document.addEventListener("DOMContentLoaded", () => {
    const professionEditBtn =
        document.getElementById("professionEditBtn");

    const professionCard =
        document.getElementById("professionCard");

    const professionForm =
        document.getElementById("professionForm");

    const mainCategory =
        document.getElementById("mainProfession");

    const subCategoryWrapper =
        document.getElementById("subProfessionWrapper");

    const subCategory =
        document.getElementById("subProfession");

    const thirdCategoryWrapper =
        document.getElementById("twiceSubProfessionWrapper");

    const thirdCategory =
        document.getElementById("twiceSubProfession");

    const professionShortNameWrapper =
        document.getElementById("professionShortNameWrapper");

    const professionShortName =
        document.getElementById("professionShortName");

    const professionShortNameOptions =
        document.getElementById("professionShortNameOptions");

    const professionShortNameAddBtn =
        document.getElementById("professionShortNameAddBtn");

    const professionShortNameSelected =
        document.getElementById("professionShortNameSelected");

    const selectedShortNames = new Map();

const professionSpecialistWrapper =
       document.getElementById("professionSpecialistWrapper");

    const professionSpecialist =
    document.getElementById("professionSpecialist");

    const professionTableBody =
        document.getElementById("professionTableBody");

    const professionTableWrapper =
        document.getElementById("professionTableWrapper");

    const employmentSaveBtn =
        document.getElementById("employmentSaveBtn");

    const jobTypeSaveBtn =
        document.getElementById("jobTypeSaveBtn");
        const professionFinalSubmitBtn =
            document.getElementById("professionFinalSubmitBtn");

        const scheduleContainer =
            document.getElementById("scheduleContainer");

        const scheduleTableWrapper =
            document.getElementById("scheduleTableWrapper");

        const scheduleTableBody =
            document.getElementById("scheduleTableBody");
            let scheduleCount = 0;

    /* =========================================
       SAFETY CHECK
    ========================================= */

    if (
        !professionEditBtn ||
        !professionCard ||
        !professionForm
    ) {
        console.error("Profession section elements missing");
        return;
    }
    
    /* =========================================
       PROFESSION PHOTO PREVIEW
    ========================================= */
    
    const professionPhotoInput =
        document.getElementById("professionPhotoInput");
    
    const professionPhotoPreview =
        document.getElementById("professionPhotoPreview");
    
    const professionPhotoImage =
        document.getElementById("professionPhotoImage");
    
    const professionPhotoPlaceholder =
        document.getElementById("professionPhotoPlaceholder");
    
    const professionPhotoUploadBtn =
        document.getElementById("professionPhotoUploadBtn");
    
    const professionPhotoError =
        document.getElementById("professionPhotoError");
    
    let professionPhotoObjectURL = null;
    let savedProfessionPhotoPath = "";
    
    if (
        professionPhotoInput &&
        professionPhotoPreview &&
        professionPhotoImage &&
        professionPhotoPlaceholder &&
        professionPhotoUploadBtn &&
        professionPhotoError
    ) {
        // Open file selector when the Choose Photo button is clicked.
        professionPhotoUploadBtn.addEventListener("click", () => {
            if (!professionPhotoInput.disabled) {
                professionPhotoInput.click();
            }
        });
    
        // Support keyboard activation of the circular preview.
        professionPhotoPreview.addEventListener("keydown", event => {
            if (
                (event.key === "Enter" || event.key === " ") &&
                !professionPhotoInput.disabled
            ) {
                event.preventDefault();
                professionPhotoInput.click();
            }
        });
    
        professionPhotoInput.addEventListener("change", () => {
            const file = professionPhotoInput.files[0];
    
            professionPhotoError.textContent = "";
            professionPhotoError.style.display = "none";
    
            if (!file) {
                return;
            }
    
            const allowedTypes = [
                "image/jpeg",
                "image/png",
                "image/webp"
            ];
    
            if (!allowedTypes.includes(file.type)) {
                professionPhotoInput.value = "";
    
                professionPhotoError.textContent =
                    "Please select a JPG, PNG or WebP image.";
    
                professionPhotoError.style.display = "block";
                return;
            }
    
            if (file.size > 5 * 1024 * 1024) {
                professionPhotoInput.value = "";
    
                professionPhotoError.textContent =
                    "Photo size must not exceed 5 MB.";
    
                professionPhotoError.style.display = "block";
                return;
            }
    
            if (professionPhotoObjectURL) {
                URL.revokeObjectURL(professionPhotoObjectURL);
            }
    
            professionPhotoObjectURL = URL.createObjectURL(file);
    
            professionPhotoImage.onload = () => {
                professionPhotoImage.style.display = "block";
                professionPhotoPlaceholder.style.display = "none";
            };
    
            professionPhotoImage.onerror = () => {
                professionPhotoImage.style.display = "none";
                professionPhotoPlaceholder.style.display = "flex";
    
                professionPhotoError.textContent =
                    "Unable to preview this image. Please select another.";
    
                professionPhotoError.style.display = "block";
    
                URL.revokeObjectURL(professionPhotoObjectURL);
                professionPhotoObjectURL = null;
                professionPhotoInput.value = "";
            };
    
            professionPhotoImage.src = professionPhotoObjectURL;
        });
    }


    const API = {
    mainProfession:
        "https://smartjisolutions.smartbulkji.com/smartwebji/api/main_prof.php",

    subProfession:
        "https://smartjisolutions.smartbulkji.com/smartwebji/api/sub_prof.php?profA_id=",

    twiceProfession:
        "https://smartjisolutions.smartbulkji.com/smartwebji/api/twice_prof.php?profB_id=",

    shortProfession:
        "https://smartjisolutions.smartbulkji.com/smartwebji/api/short_professions.php",

    professionSpecialist:
        "https://smartjisolutions.smartbulkji.com/smartwebji/api/profession_specialists.php?profA_id="
};


async function loadDropdown(url, dropdown, valueField, textField) {

    dropdown.innerHTML = `<option value="">Loading...</option>`;

    try {

        const response = await fetch(url);

        const data = await response.json();

        const sortedData = Array.isArray(data)
            ? [...data].sort((a, b) => {
                const firstText = (a[textField] || "").toString().trim();
                const secondText = (b[textField] || "").toString().trim();
                return firstText.localeCompare(secondText, undefined, {
                    sensitivity: "base"
                });
            })
            : [];

        dropdown.innerHTML = `<option value="">Select</option>`;

        sortedData.forEach(item => {

            const option = document.createElement("option");

            option.value = item[valueField];

            option.textContent = item[textField];

            dropdown.appendChild(option);

        });

    } catch (err) {

        console.error(err);

        dropdown.innerHTML =
            `<option value="" disabled>Unable to load</option>`;
    }

}

/* =========================================
   LOAD SAVED PROFESSION DATA
========================================= */

async function loadSavedProfessionInfo() {
    try {
        const response = await fetch(
            "../../api/profile/get_user_professions.php",
            {
                method: "GET",
                credentials: "include",
                cache: "no-store"
            }
        );

        const responseText = await response.text();
        let result;
        try {
            result = JSON.parse(responseText);
        } catch (error) {
            throw new Error(
                `Profession data endpoint returned HTTP ${response.status} with a non-JSON response.`
            );
        }

        console.log("Saved profession response:", result);

        if (!response.ok || !result.success || !result.data) {
            console.error("Saved profession data not found:", result);
            return;
        }

        const data = result.data;

        // Restore saved profession photo from server
        if (data.profession_photo && professionPhotoImage) {
            savedProfessionPhotoPath = data.profession_photo;

            professionPhotoImage.onload = () => {
                professionPhotoImage.style.display = "block";
                professionPhotoPlaceholder.style.display = "none";
            };

            professionPhotoImage.onerror = () => {
                professionPhotoImage.style.display = "none";
                professionPhotoPlaceholder.style.display = "flex";
            };

            professionPhotoImage.src =
                "../../" + savedProfessionPhotoPath;
        }

        // Restore employment checkboxes
        const employment = Array.isArray(data.employment_categories)
            ? data.employment_categories
            : [];

        document.querySelectorAll(".employment-checkbox").forEach(item => {
            item.checked = employment.includes(item.value);
        });

        // Restore job type checkboxes
        const jobTypes = Array.isArray(data.job_types)
            ? data.job_types
            : [];

        document.querySelectorAll(".jobtype-checkbox").forEach(item => {
            item.checked = jobTypes.includes(item.value);
        });

        // Restore profession table
        const professions = Array.isArray(data.professions)
            ? data.professions
            : [];

        if (professionTableBody) {
            professionTableBody.innerHTML = "";

            professions.forEach(item => {
                const row = document.createElement("tr");

                [
                    item.main_category || "",
                    item.sub_category || "",
                    item.profession || "",
                    item.short_name || "",
                    item.specialist || ""
                ].forEach(value => {
                    const td = document.createElement("td");
                    td.textContent = value;
                    row.appendChild(td);
                });

                professionTableBody.appendChild(row);
            });

            const savedShortNames = [];
            professions.forEach(item => {
                (item.short_name || "")
                    .split(",")
                    .map(name => name.trim())
                    .filter(Boolean)
                    .forEach(name => savedShortNames.push(name));
            });
            setSelectedShortNames(savedShortNames);

            if (professionTableWrapper) {
                professionTableWrapper.style.display =
                    professions.length ? "block" : "none";
            }
        }

        // Restore schedule table
        const schedules = Array.isArray(data.schedules)
            ? data.schedules
            : [];

        if (scheduleTableBody) {
            scheduleTableBody.innerHTML = "";

            schedules.forEach(item => {
                const row = document.createElement("tr");

                [
                    item.day || "",
                    item.from_time || "",
                    item.to_time || "",
                    item.description || ""
                ].forEach(value => {
                    const td = document.createElement("td");
                    td.textContent = value;
                    row.appendChild(td);
                });

                const actionCell = document.createElement("td");
                const deleteBtn = document.createElement("button");
                deleteBtn.type = "button";
                deleteBtn.className = "delete-btn schedule-delete-btn";
                deleteBtn.textContent = "Delete";
                deleteBtn.disabled = professionCard.classList.contains("locked");
                actionCell.appendChild(deleteBtn);
                row.appendChild(actionCell);

                scheduleTableBody.appendChild(row);
            });

            scheduleCount = schedules.length;

            if (scheduleTableWrapper) {
                scheduleTableWrapper.style.display =
                    schedules.length ? "block" : "none";
            }
        }

        console.log("Profession data restored successfully.");

    } catch (error) {
        console.error("Unable to load saved profession data:", error);
    }
}

    /* =========================================
       INITIAL LOCK STATE
    ========================================= */

    lockProfessionSection();


function updateSelectedShortNames() {
    if (!professionShortNameSelected) return;

    professionShortNameSelected.replaceChildren(
        ...Array.from(selectedShortNames.values()).map(name => {
            const tag = document.createElement("span");
            tag.className = "title-tag-item";

            const label = document.createElement("span");
            label.textContent = name;

            const removeButton = document.createElement("button");
            removeButton.type = "button";
            removeButton.className = "title-tag-remove profession-remove-btn";
            removeButton.dataset.professionShortName = name;
            removeButton.setAttribute("aria-label", `Remove ${name}`);
            removeButton.disabled = professionShortName.disabled;
            removeButton.textContent = "×";

            tag.append(label, removeButton);
            return tag;
        })
    );
}

function setSelectedShortNames(names) {
    selectedShortNames.clear();

    names.forEach(name => {
        const trimmedName = name.trim();
        const key = trimmedName.toLowerCase();
        if (trimmedName && !selectedShortNames.has(key)) {
            selectedShortNames.set(key, trimmedName);
        }
    });

    updateSelectedShortNames();
}

function addProfessionShortName() {
    const name = professionShortName.value.trim();
    if (!name) return;

    const matchingOption = Array.from(professionShortNameOptions.options).find(option =>
        option.value.trim().toLowerCase() === name.toLowerCase()
    );

    if (!matchingOption) {
        alert("Please select a short name from the list.");
        return;
    }

    const key = matchingOption.value.trim().toLowerCase();
    if (!selectedShortNames.has(key)) {
        selectedShortNames.set(key, matchingOption.value.trim());
        updateSelectedShortNames();
    }

    professionShortName.value = "";
}

professionShortNameAddBtn.addEventListener("click", addProfessionShortName);

professionShortNameSelected.addEventListener("click", event => {
    const removeButton = event.target.closest("[data-profession-short-name]");
    if (!removeButton) return;

    selectedShortNames.delete(removeButton.dataset.professionShortName.toLowerCase());
    updateSelectedShortNames();
});

async function loadShortProfessionOptions() {
    try {
        const response = await fetch(API.shortProfession);
        if (!response.ok) {
            throw new Error(`Short profession API returned ${response.status}`);
        }

        const data = await response.json();
        const options = Array.isArray(data) ? data : data.data;
        const names = Array.isArray(options)
            ? options.map(item => (item.professionshort_name || "").toString().trim()).filter(Boolean)
            : [];

        names.sort((first, second) => first.localeCompare(second, undefined, { sensitivity: "base" }));
        professionShortNameOptions.replaceChildren(...names.map(name => {
            const option = document.createElement("option");
            option.value = name;
            return option;
        }));
    } catch (error) {
        console.error("Unable to load short profession names:", error);
    }
}

async function initializeProfessionInfo() {
    await loadDropdown(
        API.mainProfession,
        mainCategory,
        "profA_id",
        "profession_name"
    );

    await loadShortProfessionOptions();

    await loadSavedProfessionInfo();
}

initializeProfessionInfo();

function showSuccessMessage(message) {

        const oldPopup =
            document.getElementById(
                "professionSuccessPopup"
            );

        if (oldPopup) {
            oldPopup.remove();
        }

        const popup =
            document.createElement("div");

        popup.id =
            "professionSuccessPopup";

        popup.className =
            "complete-badge animate-pop-in";

        popup.style.position = "fixed";
        popup.style.top = "20px";
        popup.style.right = "20px";
        popup.style.zIndex = "99999";
        popup.style.background = "#10b981";
        popup.style.color = "#fff";
        popup.style.padding = "14px 22px";
        popup.style.borderRadius = "14px";
        popup.style.fontWeight = "600";

        popup.innerHTML = `
            <i class="bi bi-check-circle"></i>
            ${message}
        `;

        document.body.appendChild(popup);

        setTimeout(() => {
            popup.remove();
        }, 2500);

    }

    /* =========================================
       EDIT TOGGLE
    ========================================= */

    professionEditBtn.addEventListener("click", () => {

        if (professionCard.classList.contains("locked")) {

            unlockProfessionSection();

        } else {

            lockProfessionSection();

        }

    });

    /* =========================================
       LOCK FUNCTION
    ========================================= */

    function lockProfessionSection() {

        professionCard.classList.add("locked");

        professionEditBtn.innerHTML =
            `<i class="bi bi-pencil-square"></i> Edit Information`;

        professionEditBtn.classList.remove("active");

        const fields =
            document.querySelectorAll(".profession-input");

        fields.forEach(field => {
            field.disabled = true;
        });
        if (professionPhotoUploadBtn) {
            professionPhotoUploadBtn.disabled = true;
        }
        professionCard.querySelectorAll("button:not(#professionEditBtn)")
            .forEach(button => {
                button.disabled = true;
            });
                document
            .querySelectorAll(".schedule-add-btn")
            .forEach(btn => {

                btn.disabled = true;

            });

        if (employmentSaveBtn) {
            employmentSaveBtn.disabled = true;
        }

        if (jobTypeSaveBtn) {
            jobTypeSaveBtn.disabled = true;
        }

            const submitBtn =
                document.getElementById("professionSaveBtn");

            if (submitBtn) {
                submitBtn.disabled = true;
            }

            if (professionFinalSubmitBtn) {
                professionFinalSubmitBtn.disabled = true;
            }

        }

    /* =========================================
       UNLOCK FUNCTION
    ========================================= */

    function unlockProfessionSection() {

        professionCard.classList.remove("locked");

        professionEditBtn.innerHTML =
            `<i class="bi bi-x-circle"></i> Cancel`;

        professionEditBtn.classList.add("active");

        const fields =
            document.querySelectorAll(".profession-input");

        fields.forEach(field => {
            field.disabled = false;
        });
        if (professionPhotoUploadBtn) {
            professionPhotoUploadBtn.disabled = false;
        }
        professionCard.querySelectorAll("button:not(#professionEditBtn)")
            .forEach(button => {
                button.disabled = false;
            });
            document
        .querySelectorAll(".schedule-add-btn")
        .forEach(btn => {

            btn.disabled = false;

        });

        if (employmentSaveBtn) {
            employmentSaveBtn.disabled = false;
        }

        if (jobTypeSaveBtn) {
            jobTypeSaveBtn.disabled = false;
        }

            const submitBtn =
        document.getElementById("professionSaveBtn");

            if (submitBtn) {
                submitBtn.disabled = false;
            }

            if (professionFinalSubmitBtn) {
                professionFinalSubmitBtn.disabled = false;
            }

        }

    /* =========================================
       EMPLOYMENT SAVE
    ========================================= */

    if (employmentSaveBtn) {

        employmentSaveBtn.addEventListener("click", () => {

            showSuccessMessage(
                "Employment categories saved successfully."
            );

        });

    }

    /* =========================================
       JOB TYPE SAVE
    ========================================= */

    if (jobTypeSaveBtn) {

        jobTypeSaveBtn.addEventListener("click", () => {

            showSuccessMessage(
                "Job types saved successfully."
            );

        });

    }

    /* =========================================
       MAIN CATEGORY CHANGE
    ========================================= */

    if (mainCategory) {

    mainCategory.addEventListener("change", async () => {

        setSelectedShortNames([]);
        const profA = mainCategory.value;

        subCategory.innerHTML =
            `<option value="">Loading...</option>`;

        thirdCategory.innerHTML =
            `<option value="">Select</option>`;

        if (!profA) {

            subCategoryWrapper.style.display = "none";

            thirdCategoryWrapper.style.display = "none";

            return;

        }

        subCategoryWrapper.style.display = "block";

        await loadDropdown(
            API.subProfession + profA,
            subCategory,
            "profB_id",
            "professionB_name"
        );

        await loadDropdown(
            API.professionSpecialist + profA,
            professionSpecialist,
            "specialist_id",
            "specialist_name"
        );
        professionSpecialistWrapper.style.display = "none";
professionShortNameWrapper.style.display = "none";

    });

}
    /* =========================================
       SUB CATEGORY CHANGE
    ========================================= */
if (subCategory) {

    subCategory.addEventListener("change", async () => {

        setSelectedShortNames([]);
        const profB = subCategory.value;

        if (!profB) {

            thirdCategoryWrapper.style.display = "none";

            return;

        }

        thirdCategoryWrapper.style.display = "block";

        await loadDropdown(
            API.twiceProfession + profB,
            thirdCategory,
            "profC_id",
            "professionC_name"
        );

    });

}

/* =========================================
   TWICE SUB CATEGORY CHANGE
========================================= */

if (thirdCategory) {

    thirdCategory.addEventListener("change", async () => {

        setSelectedShortNames([]);
        if (!thirdCategory.value) {

            professionShortNameWrapper.style.display = "none";
            professionSpecialistWrapper.style.display = "none";

            return;
        }

        // Always display both dropdowns
        professionShortNameWrapper.style.display = "block";
        professionSpecialistWrapper.style.display = "block";

    });

}

            /* =========================================
            PROFESSION SAVE
            ========================================= */

            const professionSaveBtn =
                document.getElementById("professionSaveBtn");

            if (professionSaveBtn) {

                professionSaveBtn.addEventListener("click", () => {

                    const mainValue =
                        mainCategory.value;

                    const subValue =
                        subCategory.value;

                    const thirdValue =
                        thirdCategory.value;

                        const shortNames = Array.from(selectedShortNames.values());

                        const shortValue = shortNames.join(", ");

const specialistValue =
    professionSpecialist.value;

                   if (
    !mainValue ||
    !subValue ||
    !thirdValue ||
    shortNames.length === 0 ||
    !specialistValue
) {

                        alert(
                            "Please select all profession categories."
                        );

                        return;

                    }

                    professionTableWrapper.style.display =
                        "block";
                        const existingRows =
    professionTableBody.querySelectorAll("tr");

                            let alreadyExists = false;

                            existingRows.forEach(row => {

                                const cells =
                                    row.querySelectorAll("td");

                               if (
    cells[0].textContent ===
        mainCategory.options[mainCategory.selectedIndex].text &&
    cells[1].textContent ===
        subCategory.options[subCategory.selectedIndex].text &&
    cells[2].textContent ===
        thirdCategory.options[thirdCategory.selectedIndex].text &&
    cells[3].textContent ===
        shortValue &&
    cells[4].textContent ===
        professionSpecialist.options[professionSpecialist.selectedIndex].text
) {

                                    alreadyExists = true;

                                }

                            });

                            if (alreadyExists) {

                                alert(
                                    "This profession category already exists."
                                );

                                return;

                            }

                                    const row = document.createElement("tr");

                                    [
                                        mainCategory.options[mainCategory.selectedIndex].text,
                                        subCategory.options[subCategory.selectedIndex].text,
                                        thirdCategory.options[thirdCategory.selectedIndex].text,
                                        shortValue,
                                        professionSpecialist.options[professionSpecialist.selectedIndex].text
                                    ].forEach(value => {
                                        const cell = document.createElement("td");
                                        cell.textContent = value;
                                        row.appendChild(cell);
                                    });

                    professionTableBody.appendChild(row);

                    showSuccessMessage(
                        "Profession category saved successfully."
                    );

                });

            }

                /* =========================================
                DELETE ROW
                ========================================= */

                document.addEventListener("click", (e) => {

                    /* Schedule Delete */

                    if (
                        e.target.classList.contains(
                            "schedule-delete-btn"
                        )
                    ) {

                        e.target.closest("tr").remove();

                        scheduleCount--;

                        if (
                            scheduleTableBody.children.length === 0
                        ) {

                            scheduleTableWrapper.style.display =
                                "none";

                        }

                    }

                });

                /* =========================================
            SCHEDULE SECTION
            ========================================= */

            
            document.addEventListener("click", (e) => {

                if (
                    e.target.classList.contains(
                        "schedule-add-btn"
                    )
                ) {

                    const currentRow =
                        e.target.closest(".schedule-row");
                        const day =
    currentRow.querySelector(".schedule-day").value;

                    const fromTime =
                        currentRow.querySelector(".schedule-from").value;

                    const toTime =
                        currentRow.querySelector(".schedule-to").value;

                    const description =
                        currentRow.querySelector(".schedule-description").value;
                        if (description.length > 30) {

                            alert(
                                "Description cannot exceed 30 characters."
                            );

                            return;

                        }

                    if (
                        day === "" ||
                        fromTime === "" ||
                        toTime === "" ||
                        description.trim() === ""
                    ) {

                        alert(
                            "Please fill all schedule fields."
                        );

                        return;

                    }

                    if (scheduleCount >= 10) {

                        alert(
                            "You reached maximum schedule limit."
                        );

                        return;

                    }

                    scheduleTableWrapper.style.display =
                        "block";

                    const tableRow =
                        document.createElement("tr");

                    tableRow.innerHTML = `
                        <td>${day}</td>
                        <td>${fromTime}</td>
                        <td>${toTime}</td>
                        <td>${description}</td>

                        <td>
                            <button type="button"
                                    class="delete-btn schedule-delete-btn">
                                Delete
                            </button>
                        </td>
                    `;

                        scheduleTableBody.appendChild(tableRow);

                        scheduleCount++;

                        currentRow.querySelector(".schedule-day").value = "";
                        currentRow.querySelector(".schedule-from").value = "";
                        currentRow.querySelector(".schedule-to").value = "";
                        currentRow.querySelector(".schedule-description").value = "";

                        showSuccessMessage(
                            "Schedule added successfully."
                        );

                    if (scheduleCount >= 10) {

                        alert(
                            "You reached maximum schedule limit."
                        );

                        return;
                    }

                    const newRow =
                        document.createElement("div");

                    newRow.className =
                        "schedule-row";



                }

            });

            /* =========================================
            FINAL SUBMIT
            ========================================= */

            if (professionFinalSubmitBtn) {

                professionFinalSubmitBtn.addEventListener(
                    "click", async () => {

    // Replace with actual logged in user id
    

    /* ===========================
       Employment Categories
    =========================== */

    const employmentCategories = [];

    document
        .querySelectorAll(".employment-checkbox:checked")
        .forEach(item => {
            employmentCategories.push(item.value);
        });

    /* ===========================
       Job Types
    =========================== */

    const jobTypes = [];

    document
        .querySelectorAll(".jobtype-checkbox:checked")
        .forEach(item => {
            jobTypes.push(item.value);
        });

    /* ===========================
       Profession Table
    =========================== */

    const professions = [];

    professionTableBody.querySelectorAll("tr").forEach(row => {

        const td = row.querySelectorAll("td");

        professions.push({

            main_category: td[0].textContent.trim(),

            sub_category: td[1].textContent.trim(),

            profession: td[2].textContent.trim(),

            short_name: td[3].textContent.trim(),

            specialist: td[4].textContent.trim()

        });

    });

    /* ===========================
       Schedule Table
    =========================== */

    const schedules = [];

    scheduleTableBody.querySelectorAll("tr").forEach(row => {

        const td = row.querySelectorAll("td");

        schedules.push({

            day: td[0].textContent.trim(),

            from_time: td[1].textContent.trim(),

            to_time: td[2].textContent.trim(),

            description: td[3].textContent.trim()

        });

    });

    /* ===========================
       Send to PHP
    =========================== */

    const postData = new FormData();

    postData.append(
        "employment_categories",
        JSON.stringify(employmentCategories)
    );

    postData.append(
        "job_types",
        JSON.stringify(jobTypes)
    );

    postData.append(
        "professions",
        JSON.stringify(professions)
    );

    postData.append(
        "schedules",
        JSON.stringify(schedules)
    );

    // Include photo only when user selected a new one.
    if (professionPhotoInput && professionPhotoInput.files.length > 0) {
        postData.append(
            "profession_photo",
            professionPhotoInput.files[0]
        );
    }

    console.log("Profession data prepared for save.");

    try {
        const response = await fetch(
            "../../api/profile/save_user_professions.php",
            {
                method: "POST",
                credentials: "include",
                body: postData
            }
        );

        const text = await response.text();
        console.log(text);

        let result;

        try {
            result = JSON.parse(text);
        } catch (error) {
            throw new Error(
                `Profession save endpoint returned HTTP ${response.status} with a non-JSON response.`
            );
        }

        if (!response.ok || !result.success) {
            alert(result.message || "Unable to save profession information.");
            return;
        }

        // Update saved photo path and show the permanent image URL.
        if (result.profession_photo) {
            savedProfessionPhotoPath = result.profession_photo;

            if (professionPhotoImage) {
                professionPhotoImage.onload = () => {
                    professionPhotoImage.style.display = "block";
                    professionPhotoPlaceholder.style.display = "none";
                };

                professionPhotoImage.onerror = () => {
                    professionPhotoImage.style.display = "none";
                    professionPhotoPlaceholder.style.display = "flex";
                };

                professionPhotoImage.src =
                    "../../" + savedProfessionPhotoPath;
            }

            // Clear selected file after successful upload.
            if (professionPhotoInput) {
                professionPhotoInput.value = "";
            }

            if (professionPhotoObjectURL) {
                URL.revokeObjectURL(professionPhotoObjectURL);
                professionPhotoObjectURL = null;
            }
        }

        showSuccessMessage(result.message);
        lockProfessionSection();

    } catch (err) {
        console.error(err);
        alert(err.message);
    }

            function sortScheduleTable() {

                    const dayOrder = {

                        Monday: 1,
                        Tuesday: 2,
                        Wednesday: 3,
                        Thursday: 4,
                        Friday: 5,
                        Saturday: 6,
                        Sunday: 7

                    };

                    const rows =
                        Array.from(
                            scheduleTableBody.querySelectorAll("tr")
                        );

                    rows.sort((a, b) => {

                        const dayA =
                            a.cells[0].textContent;

                        const dayB =
                            b.cells[0].textContent;

                        if (dayA !== dayB) {

                            return (
                                dayOrder[dayA] -
                                dayOrder[dayB]
                            );

                        }

                        const timeA =
                            a.cells[1].textContent;

                        const timeB =
                            b.cells[1].textContent;

                        return timeA.localeCompare(timeB);

                    });

                    scheduleTableBody.innerHTML = "";

                    rows.forEach(row => {

                        scheduleTableBody.appendChild(row);

                    });

                }
    /* =========================================
       SUCCESS POPUP
    ========================================= */

    
     });   // closes addEventListener

    }         // closes if (professionFinalSubmitBtn)

});     
