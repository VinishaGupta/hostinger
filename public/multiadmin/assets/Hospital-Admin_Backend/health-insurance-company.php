<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Health Insurance Company</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/table.css">
    <link rel="stylesheet" href="assets/css/responsive.css">

</head>

<body>

<div class="container">

    <div class="top-bar">

        <a
            href="index.php"
            class="back-btn">

            ← Back

        </a>

        <button
            id="openAddModal"
            class="add-btn">

            + Add Insurance Company

        </button>

    </div>

    <h1>

        Health Insurance Company

    </h1>

    <table>

        <thead>

                <tr>

                    <th width="80">
                        Sr.
                    </th>

                    <th>
                        Company Name
                    </th>

                    <th>
                        Company URL
                    </th>

                    <th width="220">
                        Action
                    </th>

                </tr>

            </thead>

        <tbody id="insuranceTableBody">

        </tbody>

    </table>

</div>

<!-- ===========================
        ADD / EDIT MODAL
=========================== -->

<div
    id="insuranceModal"
    class="modal">

    <div class="modal-content">

        <div class="modal-header">

            <h2 id="modalTitle">

                Add Insurance Company

            </h2>

            <span
                id="closeModal"
                class="close">

                &times;

            </span>

        </div>

            <div class="modal-body">

                <input
                    type="hidden"
                    id="editIndex">

                <label>

                    Company Name

                </label>

                <input
                    type="text"
                    id="insuranceName"
                    placeholder="Enter Company Name">

                <label style="margin-top:15px; display:block;">

                    Company URL

                </label>

                <input
                    type="url"
                    id="insuranceUrl"
                    placeholder="https://example.com">

            </div>

        <div class="modal-footer">

            <button
                id="saveInsurance"
                class="add-btn">

                Save

            </button>

        </div>

    </div>

</div>

<!-- ===========================
        DELETE MODAL
=========================== -->

<div
    id="deleteModal"
    class="modal">

    <div class="modal-content delete-box">

        <h2>

            Delete Record

        </h2>

        <p>

            Are you sure you want to delete this record?

        </p>

        <div class="delete-actions">

            <button
                id="confirmDelete"
                class="delete-btn">

                Delete

            </button>

            <button
                id="cancelDelete"
                class="back-btn">

                Cancel

            </button>

        </div>

    </div>

</div>

<script>

window.tableConfig = {

    tableBodyId: "insuranceTableBody",

    modalId: "insuranceModal",

    deleteModalId: "deleteModal",

    openButtonId: "openAddModal",

    closeButtonId: "closeModal",

    saveButtonId: "saveInsurance",

    inputId: "insuranceName",

    editIndexId: "editIndex",

    modalTitleId: "modalTitle",

    confirmDeleteId: "confirmDelete",

    cancelDeleteId: "cancelDelete",

    addTitle: "Add Insurance Company",

    editTitle: "Edit Insurance Company",
    
    apiPath: "api/health-insurance-company/"

};

</script>

<script src="assets/js/insurance-master-table.js"></script>

</body>

</html>