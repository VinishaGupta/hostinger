<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>List of Therapies</title>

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

            + Add Therapy

        </button>

    </div>

    <h1>

        List of Therapies

    </h1>

    <table>

        <thead>

            <tr>

                <th width="80">

                    Sr.

                </th>

                <th>

                    Therapy Name

                </th>

                <th width="220">

                    Action

                </th>

            </tr>

        </thead>

        <tbody id="therapyTableBody">

        </tbody>

    </table>

</div>

<!-- ADD / EDIT MODAL -->

<div
    id="therapyModal"
    class="modal">

    <div class="modal-content">

        <div class="modal-header">

            <h2 id="modalTitle">

                Add Therapy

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

                Therapy Name

            </label>

            <input
                type="text"
                id="therapyName"
                placeholder="Enter Therapy Name">

        </div>

        <div class="modal-footer">

            <button
                id="saveTherapy"
                class="add-btn">

                Save

            </button>

        </div>

    </div>

</div>

<!-- DELETE MODAL -->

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

    tableBodyId: "therapyTableBody",

    modalId: "therapyModal",

    deleteModalId: "deleteModal",

    openButtonId: "openAddModal",

    closeButtonId: "closeModal",

    saveButtonId: "saveTherapy",

    inputId: "therapyName",

    editIndexId: "editIndex",

    modalTitleId: "modalTitle",

    confirmDeleteId: "confirmDelete",

    cancelDeleteId: "cancelDelete",

    addTitle: "Add Therapy",

    editTitle: "Edit Therapy",

    apiPath: "api/list-of-therapies/"

};

</script>

<script src="assets/js/master-table.js"></script>

</body>

</html>