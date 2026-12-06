<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Request for Admin</title>

    <link
        rel="stylesheet"
        href="assets/css/style.css">

    <link
        rel="stylesheet"
        href="assets/css/request-for-admin.css">

    <link
        rel="stylesheet"
        href="assets/css/responsive.css">

</head>


<body>


<div class="container">


    <!-- =====================================================
                    PAGE HEADER
    ====================================================== -->

    <div class="top-bar">

        <a
            href="admin-requests.php"
            class="back-btn">

            ← Back

        </a>

    </div>


    <div class="page-header">

        <div>

            <h1>
                Request for Admin
            </h1>

            <p>
                Manage Hospital Admin Access Requests
            </p>

        </div>

    </div>


    <!-- =====================================================
                    REQUEST SUMMARY
    ====================================================== -->

    <div class="request-summary">


        <div class="summary-card">

            <div class="summary-icon">
                📩
            </div>

            <div>

                <span>
                    Total Requests
                </span>

                <strong id="totalRequests">
                    0
                </strong>

            </div>

        </div>



        <div class="summary-card pending-summary">

            <div class="summary-icon">
                ⏳
            </div>

            <div>

                <span>
                    Pending
                </span>

                <strong id="pendingRequests">
                    0
                </strong>

            </div>

        </div>



        <div class="summary-card approved-summary">

            <div class="summary-icon">
                ✅
            </div>

            <div>

                <span>
                    Approved
                </span>

                <strong id="approvedRequests">
                    0
                </strong>

            </div>

        </div>



        <div class="summary-card rejected-summary">

            <div class="summary-icon">
                ❌
            </div>

            <div>

                <span>
                    Rejected
                </span>

                <strong id="rejectedRequests">
                    0
                </strong>

            </div>

        </div>


    </div>



    <!-- =====================================================
                    REQUEST SECTION
    ====================================================== -->

    <div class="request-wrapper">


        <div class="section-header">

            <div>

                <h2>
                    Hospital Admin Requests
                </h2>

                <p>
                    Review and manage hospital administrator access.
                </p>

            </div>


            <select
                id="statusFilter"
                class="status-filter">

                <option value="all">
                    All Requests
                </option>

                <option value="pending">
                    Pending
                </option>

                <option value="approved">
                    Approved
                </option>

                <option value="rejected">
                    Rejected
                </option>

            </select>

        </div>



        <!-- =================================================
                        SEARCH
        ================================================== -->

        <div class="request-tools">

            <div class="search-box">

                <span class="search-icon">
                    🔍
                </span>

                <input
                    type="text"
                    id="requestSearch"
                    placeholder="Search hospital, requester, email, phone or username...">

            </div>

        </div>



        <!-- =================================================
                    REQUEST CARDS
        ================================================== -->

        <div
            id="requestContainer"
            class="request-grid">

        </div>


        <!-- EMPTY STATE -->

        <div
            id="emptyState"
            class="empty-state"
            style="display:none;">

            <div class="empty-icon">
                📭
            </div>

            <h3>
                No Requests Found
            </h3>

            <p>
                No hospital admin requests match your search or filter.
            </p>

        </div>


    </div>


</div>



<!-- =====================================================
                REJECT CONFIRMATION MODAL
====================================================== -->

<div
    id="rejectModal"
    class="modal">


    <div class="modal-content confirmation-box">


        <div class="confirmation-icon reject-icon">
            ❌
        </div>


        <h2>
            Reject Admin Access?
        </h2>


        <p id="rejectMessage">

            Are you sure you want to reject this hospital admin
            access request?

        </p>


        <div class="confirmation-actions">


            <button
                id="cancelReject"
                class="back-btn">

                Cancel

            </button>


            <button
                id="confirmReject"
                class="delete-btn">

                Reject Access

            </button>


        </div>


    </div>

</div>



<!-- =====================================================
                ACCEPT / CREATE CREDENTIAL MODAL
====================================================== -->

<div
    id="credentialModal"
    class="modal">


    <div class="modal-content credential-box">


        <div class="modal-header">

            <h2>
                Grant Hospital Admin Access
            </h2>


            <span
                id="closeCredentialModal"
                class="close">

                &times;

            </span>

        </div>



        <div class="modal-body">


            <div class="selected-request-info">

                <h3>
                    Hospital Information
                </h3>


                <p>

                    <strong>
                        Hospital:
                    </strong>

                    <span id="credentialHospitalName"></span>

                </p>


                <p>

                    <strong>
                        Requester:
                    </strong>

                    <span id="credentialRequesterName"></span>

                </p>


                <p>

                    <strong>
                        Email:
                    </strong>

                    <span id="credentialEmail"></span>

                </p>


                <p>

                    <strong>
                        Contact:
                    </strong>

                    <span id="credentialPhone"></span>

                </p>

            </div>



            <label>
                Username
            </label>

            <input
                type="text"
                id="adminUsername"
                placeholder="Enter Username"
                autocomplete="off">



            <label>
                Password
            </label>

            <input
                type="password"
                id="adminPassword"
                placeholder="Enter Password"
                autocomplete="new-password">



            <label>
                Confirm Password
            </label>

            <input
                type="password"
                id="confirmAdminPassword"
                placeholder="Confirm Password"
                autocomplete="new-password">


            <small class="credential-note">

                These credentials will be used by the Hospital Admin
                to access the Hospital Admin Portal.

            </small>


        </div>



        <div class="modal-footer">


            <button
                id="cancelCredential"
                class="back-btn">

                Cancel

            </button>


            <button
                id="createAdminAccess"
                class="add-btn">

                Create Admin Access

            </button>


        </div>


    </div>

</div>



<!-- =====================================================
                EDIT REQUEST MODAL
====================================================== -->

<div
    id="editModal"
    class="modal">


    <div class="modal-content edit-box">


        <div class="modal-header">

            <h2>
                Edit Admin Details
            </h2>


            <span
                id="closeEditModal"
                class="close">

                &times;

            </span>

        </div>



        <div class="modal-body">


            <input
                type="hidden"
                id="editRequestId">


            <label>
                Hospital Name
            </label>

            <input
                type="text"
                id="editHospitalName"
                readonly>



            <label>
                Admin Name
            </label>

            <input
                type="text"
                id="editRequesterName">



            <label>
                Personal / Contact Number
            </label>

            <input
                type="text"
                id="editPhone">



            <label>
                Email
            </label>

            <input
                type="email"
                id="editEmail">



            <div class="edit-divider">
                Login Credentials
            </div>



            <label>
                Username
            </label>

            <input
                type="text"
                id="editUsername"
                autocomplete="off">



            <label>
                New Password
            </label>

            <input
                type="password"
                id="editPassword"
                placeholder="Leave blank to keep current password"
                autocomplete="new-password">



            <label>
                Confirm New Password
            </label>

            <input
                type="password"
                id="editConfirmPassword"
                placeholder="Confirm new password"
                autocomplete="new-password">


        </div>



        <div class="modal-footer">


            <button
                id="cancelEdit"
                class="back-btn">

                Cancel

            </button>


            <button
                id="saveEdit"
                class="add-btn">

                Save Changes

            </button>


        </div>


    </div>

</div>



<!-- =====================================================
                UPDATE CONFIRMATION MODAL
====================================================== -->

<div
    id="updateConfirmModal"
    class="modal">


    <div class="modal-content confirmation-box">


        <div class="confirmation-icon update-icon">
            ⚠️
        </div>


        <h2>
            Confirm Changes
        </h2>


        <p>

            Are you sure you want to update this administrator's
            contact information and/or login credentials?

        </p>


        <div class="confirmation-actions">


            <button
                id="cancelUpdate"
                class="back-btn">

                Cancel

            </button>


            <button
                id="confirmUpdate"
                class="add-btn">

                Confirm Update

            </button>


        </div>


    </div>

</div>



<!-- =====================================================
                APPROVAL CONFIRMATION MODAL
====================================================== -->

<div
    id="approveConfirmModal"
    class="modal">


    <div class="modal-content confirmation-box">


        <div class="confirmation-icon success-icon">
            ✅
        </div>


        <h2>
            Confirm Admin Access
        </h2>


        <p>

            Are you sure you want to grant this user access
            to the Hospital Admin Portal?

        </p>


        <div class="confirmation-actions">


            <button
                id="cancelApprove"
                class="back-btn">

                Cancel

            </button>


            <button
                id="confirmApprove"
                class="add-btn">

                Grant Access

            </button>


        </div>


    </div>

</div>



<!-- =====================================================
                SUCCESS MODAL
====================================================== -->

<div
    id="successModal"
    class="modal">


    <div class="modal-content confirmation-box">


        <div class="confirmation-icon success-icon">
            ✅
        </div>


        <h2>
            Admin Access Created
        </h2>


        <p>
            Hospital Admin access has been created successfully.
        </p>


        <div class="created-credentials">


            <div>

                <span>
                    Username
                </span>

                <strong id="createdUsername"></strong>

            </div>


            <div>

                <span>
                    Password
                </span>

                <strong id="createdPassword"></strong>

            </div>


        </div>


        <p class="security-warning">

            Please share these credentials securely with the
            Hospital Admin.

        </p>


        <button
            id="closeSuccess"
            class="add-btn">

            Done

        </button>


    </div>

</div>



<script src="assets/js/request-for-admin.js?v=20"></script>

</body>

</html>