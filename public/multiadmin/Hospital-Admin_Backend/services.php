<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Services</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/services.css">
    <link rel="stylesheet" href="assets/css/responsive.css">

</head>

<body>

<div class="container">

    <!-- ===========================
            TOP BAR
    ============================ -->

    <div class="top-bar">

        <a
            href="index.php"
            class="back-btn">

            ← Back

        </a>

        <button
            id="openServiceModal"
            class="add-btn">

            + Add Service

        </button>

    </div>

    <h1>

        Services

    </h1>





    <!-- ===========================
            SERVICES
    ============================ -->

    <div class="service-wrapper">

        <h2>

            Available Services

        </h2>

        <div
            id="serviceContainer"
            class="service-grid">

        </div>

    </div>





    <!-- ===========================
        SAVE BUTTON
    ============================ -->

    <button
        id="saveServices"
        class="save-btn">

        Save Selected Services

    </button>

</div>





<!-- =======================================================
                    ADD / EDIT SERVICE MODAL
======================================================== -->

<div
    id="serviceModal"
    class="modal">

    <div class="modal-content">

        <div class="modal-header">

            <h2 id="modalTitle">

                Add Service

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
                id="editServiceId">




            <label>

                Service Name

            </label>

            <input
                type="text"
                id="serviceName"
                placeholder="Enter Service Name">



                <label>

                    Description

                </label>

                <div class="description-toolbar">

                    <button type="button" onclick="document.execCommand('bold')">
                        <b>B</b>
                    </button>

                    <button type="button" onclick="document.execCommand('italic')">
                        <i>I</i>
                    </button>

                    <button type="button" onclick="document.execCommand('underline')">
                        <u>U</u>
                    </button>

                    <!-- <button type="button" onclick="changeFontSize(1)">
                        A+
                    </button>

                    <button type="button" onclick="changeFontSize(-1)">
                        A-
                    </button> -->

                    <input
                        type="color"
                        id="textColor"
                        title="Text Color">

                    <input
                        type="color"
                        id="highlightColor"
                        title="Highlight Color">

                </div>

                <div
                    id="serviceDescription"
                    class="description-editor"
                    contenteditable="true">

                </div>



                <label>

                    Service Image

                </label>

                <input
                    type="file"
                    id="serviceImage"
                    accept="image/*">

                <small class="image-note">

                    Recommended Image Size:
                    <strong>1200 × 675 px (16:9 Landscape)</strong><br>
                    Supported Formats: JPG, PNG

                </small>




            <img
                id="imagePreview"
                class="image-preview">

        </div>





        <div class="modal-footer">

            <button
                id="createService"
                class="add-btn">

                Create

            </button>

        </div>

    </div>

</div>





<!-- =======================================================
                DELETE CONFIRMATION MODAL
======================================================== -->

<div
    id="deleteModal"
    class="modal">

    <div class="modal-content delete-box">

        <h2>

            Delete Service

        </h2>

        <p>

            Are you sure you want to delete this service?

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





<script src="assets/js/services.js?v=1"></script>

</body>

</html>