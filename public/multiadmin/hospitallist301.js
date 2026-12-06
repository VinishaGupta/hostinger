/* ==========================================================
   HOSPITAL MANAGEMENT
   LOCATION FILTER + SEARCH + SORT + STATUS
========================================================== */

document.addEventListener("DOMContentLoaded", function () {


    /* ==========================================================
       1. LOCATION DATA - FRONTEND DEMO

       BACKEND DEVELOPER NOTE:

       Replace this demo object with location data received
       from the database/API.

       State -> District -> Taluka/City -> Village
    ========================================================== */

    const locationData = {

        "Maharashtra": {

            "Amravati": {

                "Amravati": [
                    "Badnera",
                    "Morshi",
                    "Chandur Railway"
                ],

                "Achalpur": [
                    "Achalpur",
                    "Paratwada"
                ],

                "Daryapur": [
                    "Daryapur",
                    "Yeoda"
                ]

            },

            "Nagpur": {

                "Nagpur": [
                    "Nagpur"
                ],

                "Kamptee": [
                    "Kamptee"
                ]

            }

        },

        "Gujarat": {

            "Ahmedabad": {

                "Ahmedabad": [
                    "Ahmedabad"
                ],

                "Dholka": [
                    "Dholka"
                ]

            }

        },

        "Madhya Pradesh": {

            "Indore": {

                "Indore": [
                    "Indore"
                ]

            }

        }

    };


    /* ==========================================================
       2. GET HTML ELEMENTS
    ========================================================== */

    const stateSelect =
        document.getElementById("hospitalState");

    const districtSelect =
        document.getElementById("hospitalDistrict");

    const talukaSelect =
        document.getElementById("hospitalTaluka");

    const villageSelect =
        document.getElementById("hospitalVillage");

    const setButton =
        document.getElementById("setHospitalDetails");

    const unsetButton =
        document.getElementById("unsetHospitalDetails");

    const locationMessage =
        document.getElementById("hospitalLocationMessage");

    const searchInput =
        document.getElementById("hospitalSearch");

    const sortSelect =
        document.getElementById("hospitalSort");

    const tableElement =
        document.getElementById("kt_hospitals_table");


    /* ==========================================================
       3. CHECK REQUIRED ELEMENTS
    ========================================================== */

    if (
        !stateSelect ||
        !districtSelect ||
        !talukaSelect ||
        !villageSelect ||
        !setButton ||
        !unsetButton ||
        !locationMessage ||
        !searchInput ||
        !sortSelect ||
        !tableElement
    ) {

        console.error(
            "Hospital module: Required HTML elements were not found."
        );

        return;

    }


    /* ==========================================================
       4. INITIALIZE VARIABLES
    ========================================================== */

    let hospitalLocationFilterActive = false;

    let selectedHospitalLocation = {

        state: "",
        district: "",
        taluka: "",
        village: ""

    };


    /* ==========================================================
       5. HELPER FUNCTION - POPULATE DROPDOWNS
    ========================================================== */

    function populateDropdown(selectElement, placeholder, options) {

        selectElement.innerHTML = "";

        const defaultOption = document.createElement("option");

        defaultOption.value = "";
        defaultOption.textContent = placeholder;

        selectElement.appendChild(defaultOption);


        options.forEach(function (optionValue) {

            const option = document.createElement("option");

            option.value = optionValue;
            option.textContent = optionValue;

            selectElement.appendChild(option);

        });

    }


    /* ==========================================================
       6. INITIALIZE STATE DROPDOWN
    ========================================================== */

    populateDropdown(
        stateSelect,
        "Select State",
        Object.keys(locationData)
    );


    /* ==========================================================
       7. STATE CHANGE
       LOAD DISTRICTS
    ========================================================== */

    stateSelect.addEventListener("change", function () {

        const selectedState = this.value;


        // Reset lower-level dropdowns.
        populateDropdown(
            districtSelect,
            "Select District",
            []
        );

        populateDropdown(
            talukaSelect,
            "Select Taluka / City",
            []
        );

        populateDropdown(
            villageSelect,
            "Select Village",
            []
        );


        districtSelect.disabled = true;
        talukaSelect.disabled = true;
        villageSelect.disabled = true;


        if (!selectedState) {
            return;
        }


        const districts = Object.keys(
            locationData[selectedState] || {}
        );


        populateDropdown(
            districtSelect,
            "Select District",
            districts
        );

        districtSelect.disabled = false;

    });


    /* ==========================================================
       8. DISTRICT CHANGE
       LOAD TALUKA / CITY
    ========================================================== */

    districtSelect.addEventListener("change", function () {

        const selectedState = stateSelect.value;
        const selectedDistrict = this.value;


        populateDropdown(
            talukaSelect,
            "Select Taluka / City",
            []
        );

        populateDropdown(
            villageSelect,
            "Select Village",
            []
        );


        talukaSelect.disabled = true;
        villageSelect.disabled = true;


        if (!selectedState || !selectedDistrict) {
            return;
        }


        const talukas = Object.keys(
            locationData[selectedState][selectedDistrict] || {}
        );


        populateDropdown(
            talukaSelect,
            "Select Taluka / City",
            talukas
        );

        talukaSelect.disabled = false;

    });


    /* ==========================================================
       9. TALUKA CHANGE
       LOAD VILLAGES
    ========================================================== */

    talukaSelect.addEventListener("change", function () {

        const selectedState = stateSelect.value;
        const selectedDistrict = districtSelect.value;
        const selectedTaluka = this.value;


        populateDropdown(
            villageSelect,
            "Select Village",
            []
        );

        villageSelect.disabled = true;


        if (
            !selectedState ||
            !selectedDistrict ||
            !selectedTaluka
        ) {

            return;

        }


        const villages =
            locationData[selectedState][selectedDistrict][selectedTaluka] || [];


        populateDropdown(
            villageSelect,
            "Select Village",
            villages
        );

        villageSelect.disabled = false;

    });


    /* ==========================================================
       10. DATATABLE INITIALIZATION
    ========================================================== */

    if (!$.fn.DataTable) {

        console.error(
            "DataTables library is not loaded."
        );

        return;

    }


    /*
       Custom location filter.

       This filter checks the four location values
       stored on each hospital table row.
    */

    $.fn.dataTable.ext.search.push(function (
        settings,
        data,
        dataIndex
    ) {

        // Apply this filter only to the hospital table.
        if (settings.nTable.id !== "kt_hospitals_table") {

            return true;

        }


        // If location is not set, show all hospitals.
        if (!hospitalLocationFilterActive) {

            return true;

        }


        const row = settings.aoData[dataIndex].nTr;

        if (!row) {

            return false;

        }


        const rowState = row.dataset.state || "";
        const rowDistrict = row.dataset.district || "";
        const rowTaluka = row.dataset.taluka || "";
        const rowVillage = row.dataset.village || "";


        return (

            rowState === selectedHospitalLocation.state &&

            rowDistrict === selectedHospitalLocation.district &&

            rowTaluka === selectedHospitalLocation.taluka &&

            rowVillage === selectedHospitalLocation.village

        );

    });



    /* ==========================================================
       11. CREATE DATATABLE
    ========================================================== */

    const hospitalTable = $("#kt_hospitals_table").DataTable({

        scrollY: "300px",

        scrollX: true,

        scrollCollapse: true,

        fixedColumns: {
            left: 2
        },

        // Initially, no sorting.
        order: []

    });



    /* ==========================================================
       12. SET DETAILS BUTTON
    ========================================================== */

    setButton.addEventListener("click", function () {

        const state = stateSelect.value;

        const district = districtSelect.value;

        const taluka = talukaSelect.value;

        const village = villageSelect.value;


        // Validate all four selections.
        if (!state || !district || !taluka || !village) {

            locationMessage.textContent =
                "Please select State, District, Taluka / City and Village.";

            locationMessage.className =
                "text-danger fs-7 mt-3";

            return;

        }


        // Save selected location.
        selectedHospitalLocation = {

            state: state,

            district: district,

            taluka: taluka,

            village: village

        };


        // Activate location filtering.
        hospitalLocationFilterActive = true;


        // Lock all dropdowns.
        stateSelect.disabled = true;

        districtSelect.disabled = true;

        talukaSelect.disabled = true;

        villageSelect.disabled = true;


        // Lock Set button.
        setButton.disabled = true;


        // Enable Unset button.
        unsetButton.disabled = false;


        // Update message.
        locationMessage.textContent =
            "Location details set successfully. Hospital records are filtered according to your selection.";

        locationMessage.className =
            "text-success fs-7 mt-3";


        // Refresh table.
        hospitalTable.draw();


        /*
            BACKEND INTEGRATION:

            Send the selected location to the backend.

            Example request data:

            {
                state: state,
                district: district,
                taluka: taluka,
                village: village
            }

            Backend should return hospitals matching
            all four selected location values.

            For now, frontend filters the loaded demo rows.
        */

    });



    /* ==========================================================
       13. UNSET DETAILS BUTTON
    ========================================================== */

    unsetButton.addEventListener("click", function () {


        // Disable location filtering.
        hospitalLocationFilterActive = false;


        // Clear saved location.
        selectedHospitalLocation = {

            state: "",
            district: "",
            taluka: "",
            village: ""

        };


        // Unlock state dropdown.
        stateSelect.disabled = false;


        // Reset all dropdowns.
        populateDropdown(
            stateSelect,
            "Select State",
            Object.keys(locationData)
        );

        populateDropdown(
            districtSelect,
            "Select District",
            []
        );

        populateDropdown(
            talukaSelect,
            "Select Taluka / City",
            []
        );

        populateDropdown(
            villageSelect,
            "Select Village",
            []
        );


        // Keep dependent dropdowns disabled.
        districtSelect.disabled = true;

        talukaSelect.disabled = true;

        villageSelect.disabled = true;


        // Enable Set button.
        setButton.disabled = false;


        // Disable Unset button.
        unsetButton.disabled = true;


        // Update message.
        locationMessage.textContent =
            "Location details unset. Showing all hospitals.";

        locationMessage.className =
            "text-muted fs-7 mt-3";


        // Refresh table.
        hospitalTable.draw();

    });



    /* ==========================================================
       14. HOSPITAL NAME SEARCH
    ========================================================== */

    searchInput.addEventListener("input", function () {

        hospitalTable

            .column(1)

            .search(this.value)

            .draw();

    });



    /* ==========================================================
       15. HOSPITAL NAME SORTING
    ========================================================== */

    sortSelect.addEventListener("change", function () {

        const sortValue = this.value;


        if (sortValue === "asc") {

            // A to Z.
            hospitalTable

                .order([1, "asc"])

                .draw();

        }

        else if (sortValue === "desc") {

            // Z to A.
            hospitalTable

                .order([1, "desc"])

                .draw();

        }

        else {

            // No sorting.
            hospitalTable

                .order([])

                .draw();

        }

    });



    /* ==========================================================
       16. ACTIVE / INACTIVE STATUS
    ========================================================== */

    $("#kt_hospitals_table").on(
        "change",
        ".hospital-active-select",
        function () {

            const selectedStatus = this.value;


            // Get current hospital row.
            const currentRow = $(this).closest("tr");


            // Get status badge.
            const statusBadge = currentRow.find(
                ".hospital-status-badge"
            );


            // Update status text.
            statusBadge.text(selectedStatus);


            // Remove old badge colors.
            statusBadge.removeClass(
                "badge-light-success badge-light-danger"
            );


            // Apply new badge color.
            if (selectedStatus === "Active") {

                statusBadge.addClass(
                    "badge-light-success"
                );

            }

            else {

                statusBadge.addClass(
                    "badge-light-danger"
                );

            }


            /*
                BACKEND INTEGRATION:

                When the user changes hospital status,
                send the following information to the backend:

                hospital_id = currentRow data-hospital-id
                status = selectedStatus

                Backend should update the hospital's status
                in the database.

                Example:

                hospital_id: 1
                status: Inactive

                IMPORTANT:
                Currently this change is frontend-only.
                Refreshing the page will restore the original
                demo status until backend integration is added.
            */


            const hospitalId =
                currentRow.attr("data-hospital-id");

            console.log(
                "Hospital ID:",
                hospitalId,
                "Updated Status:",
                selectedStatus
            );

        }
    );



    /* ==========================================================
       17. VIEW BUTTON
    ========================================================== */

    $("#kt_hospitals_table").on(
        "click",
        ".hospital-view-btn",
        function (event) {

            /*
                VIEW BUTTON PLACEHOLDER

                Connect the existing hospital details page here
                when its URL is available.
            */

            if (this.getAttribute("href") === "#") {

                event.preventDefault();

                console.log(
                    "View hospital details button clicked."
                );

            }

        }
    );


    /* ==========================================================
       18. INITIAL BUTTON STATE
    ========================================================== */

    unsetButton.disabled = true;

    setButton.disabled = false;


    console.log(
        "Hospital management module initialized successfully."
    );

});