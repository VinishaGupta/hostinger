<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Hospital Departments</title>

    <link rel="stylesheet" href="assets/css/style.css?v=2">
    <link rel="stylesheet" href="assets/css/department.css?v=2">
    <link rel="stylesheet" href="assets/css/responsive.css">

</head>

<body>

<div class="container">

    <!-- ==========================================
            PAGE HEADER
    ========================================== -->

    <div class="top-bar">

        <a
            href="index.php"
            class="back-btn">

            ← Back

        </a>

        <button
            id="openDepartmentModal"
            class="add-btn">

            + Add Department

        </button>

    </div>

    <h1>

        Hospital Departments

    </h1>

    <p class="page-subtitle">

        Manage Hospital Departments displayed in the Health Hub.

    </p>
    
    
    
    
    <!-- ==========================================
            DEPARTMENT CARDS
    ========================================== -->

    <div
        id="departmentContainer"
        class="department-grid">

    </div>
    
    
    <div class="department-save-section">
    <button type="button" id="saveSelectionBtn">
        Save Selected Departments
    </button>
</div>
    
</div>


<!-- ==========================================
        ADD / EDIT MODAL
========================================== -->

<div
    id="departmentModal"
    class="modal">

    <div class="modal-content">

        <div class="modal-header">

            <h2 id="modalTitle">

                Add Department

            </h2>

            <span
                id="closeDepartmentModal"
                class="close">

                &times;

            </span>

        </div>

        <div class="modal-body">

            <input
                type="hidden"
                id="editIndex">

            <label>

                Department Name

            </label>

            <input
                type="text"
                id="departmentName"
                placeholder="Enter Department Name">


            <label>

                Department Image

            </label>

            <input
                type="file"
                id="departmentImage"
                accept="image/*">


            <div class="image-preview">

                <img
                    id="previewImage"
                    src=""
                    alt="Preview">

            </div>

        </div>

            <div class="modal-footer">

                <button
                    type="button"
                    id="cancelDepartment"
                    class="back-btn">

                    Cancel

                </button>

                <button
                    id="saveDepartment"
                    class="add-btn">

                    Save

                </button>

            </div>

    </div>

</div>


<!-- ==========================================
        DELETE MODAL
========================================== -->

<div
    id="deleteModal"
    class="modal">

    <div class="modal-content delete-box">

        <h2>

            Delete Department

        </h2>

        <p>

            Are you sure you want to delete this department?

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


<!-- ==========================================
        BACKEND NOTE

1. Save Department Name
2. Upload Department Image
3. Store Image Path
4. Fetch Department List
5. Update Department
6. Delete Department

========================================== -->


<script src="assets/js/department.js?v=3"></script>

</body>

</html>