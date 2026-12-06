<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Private Healthcare System</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/table.css">
    <link rel="stylesheet" href="assets/css/responsive.css">

</head>

<body>

<div class="container">

    <!-- ===========================
            TOP BAR
    ============================ -->

    <div class="top-bar">

        <a
            href="controlled-by.php"
            class="back-btn">

            ← Back

        </a>

        <button
            id="openAddModal"
            class="add-btn">

            + Add Private Healthcare

        </button>

    </div>

    <h1>

        Private Healthcare System

    </h1>

    <!-- ===========================
            TABLE
    ============================ -->

    <table>

        <thead>

            <tr>

                <th width="80">

                    Sr.

                </th>

                <th>

                    Name

                </th>

                <th width="220">

                    Action

                </th>

            </tr>

        </thead>

        <tbody id="privateTableBody">

        </tbody>

    </table>

</div>

<!-- ===========================
        ADD / EDIT MODAL
=========================== -->

<div
    id="privateModal"
    class="modal">

    <div class="modal-content">

        <div class="modal-header">

            <h2 id="modalTitle">

                Add Private Healthcare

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

                Private Healthcare Name

            </label>

            <input
                type="text"
                id="privateName"
                placeholder="Enter Name">

        </div>

        <div class="modal-footer">

            <button
                id="savePrivate"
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

    tableBodyId: "privateTableBody",

    modalId: "privateModal",

    deleteModalId: "deleteModal",

    openButtonId: "openAddModal",

    closeButtonId: "closeModal",

    saveButtonId: "savePrivate",

    inputId: "privateName",

    editIndexId: "editIndex",

    modalTitleId: "modalTitle",

    confirmDeleteId: "confirmDelete",

    cancelDeleteId: "cancelDelete",

    addTitle: "Add Private Healthcare",

    editTitle: "Edit Private Healthcare",

    apiPath: "api/private-healthcare/"

};

</script>

<script src="assets/js/master-table.js"></script>

</body>

</html>