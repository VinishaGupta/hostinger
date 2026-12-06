<div class="section-card add-doctor-section">

    <!-- =========================================================
         PAGE HEADER
    ========================================================== -->

    <div class="section-header">

        <div>
            <h2>
                Add Doctor
            </h2>

            <p>
                Search for a doctor using their Choice ID and add them to your hospital.
            </p>
        </div>

    </div>


    <!-- =========================================================
         CHOICE ID SEARCH
    ========================================================== -->

    <div class="doctor-search-card">

        <div class="doctor-search-header">

            <div class="doctor-search-icon">
                <i class="fa-solid fa-user-doctor"></i>
            </div>

            <div>

                <h3>
                    Search Doctor
                </h3>

                <p>
                    Enter the Choice ID of the doctor to retrieve their information.
                </p>

            </div>

        </div>


        <div class="doctor-search-form">

            <div class="input-group">

                <label for="doctorChoiceId">
                    Choice ID
                </label>

                <input
                    type="text"
                    id="doctorChoiceId"
                    name="choice_id"
                    placeholder="Enter Doctor Choice ID"
                    autocomplete="off">

            </div>

            <button
                type="button"
                class="primary-btn doctor-search-btn"
                id="searchDoctorBtn">

                <i class="fa-solid fa-magnifying-glass"></i>

                Search Doctor

            </button>

        </div>


        <!-- Search status -->

        <div
            id="doctorSearchStatus"
            class="doctor-search-status"
            style="display: none;">
        </div>

    </div>
    <!-- =========================================================
     ADDED DOCTORS
========================================================== -->

<div
    id="addedDoctorsSection"
    class="added-doctors-section"
    style="display: none;">

    <div class="added-doctors-card">

        <div class="added-doctors-header">

            <div>

                <span class="card-section-label">
                    Hospital Doctors
                </span>

                <h3>
                    Added Doctors
                </h3>

                <p>
                    Doctors currently associated with this hospital.
                </p>

            </div>

            <div class="added-doctors-count">

                <i class="fa-solid fa-user-doctor"></i>

                <span id="addedDoctorsCount">
                    0
                </span>

            </div>

        </div>


        <div class="added-doctors-table-wrapper">

            <table class="added-doctors-table">

                <thead>

                    <tr>

                        <th>
                            First Name
                        </th>

                        <th>
                            Last Name
                        </th>

                        <th>
                            Number
                        </th>

                        <th>
                            Choice ID
                        </th>

                        <th>
                            Aadhaar Number
                        </th>

                        <th>
                            Designation
                        </th>

                        <th>
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody id="addedDoctorsTableBody">

                    <!-- Rows created by JavaScript -->

                </tbody>

            </table>

        </div>

    </div>

</div>


    <!-- =========================================================
         DOCTOR PROFILE
         Hidden until a doctor is found
    ========================================================== -->

    <div
        id="doctorProfile"
        class="doctor-profile"
        style="display: none;">


        <!-- =====================================================
             PROFILE HEADER
        ====================================================== -->

        <div class="doctor-profile-header">

            <div class="doctor-profile-heading">

                <div class="doctor-avatar">

                    <i class="fa-solid fa-user-doctor"></i>

                </div>

                <div>

                    <span class="profile-label">
                        Doctor Profile
                    </span>

                    <h2 id="profileDoctorName">
                        Dr. Doctor Name
                    </h2>

                    <div class="doctor-choice-id">

                        <span>
                            Choice ID
                        </span>

                        <strong id="profileChoiceId">
                            —
                        </strong>

                    </div>

                </div>

            </div>


            <div class="doctor-profile-action">

                <button
                    type="button"
                    class="primary-btn"
                    id="addDoctorBtn">

                    <i class="fa-solid fa-user-plus"></i>

                    Add Doctor

                </button>

            </div>

        </div>


        <!-- =====================================================
             PERSONAL INFORMATION
        ====================================================== -->

        <div class="doctor-info-card">

            <div class="doctor-info-card-header">

                <div>
                    <span class="card-section-label">
                        Doctor Details
                    </span>

                    <h3>
                        Personal Information
                    </h3>
                </div>

                <i class="fa-solid fa-user"></i>

            </div>


            <div class="doctor-info-grid">

                <div class="info-item">

                    <span class="info-label">
                        First Name
                    </span>

                    <span
                        class="info-value"
                        id="doctorFirstName">
                        —
                    </span>

                </div>


                <div class="info-item">

                    <span class="info-label">
                        Middle Name
                    </span>

                    <span
                        class="info-value"
                        id="doctorMiddleName">
                        —
                    </span>

                </div>


                <div class="info-item">

                    <span class="info-label">
                        Last Name
                    </span>

                    <span
                        class="info-value"
                        id="doctorLastName">
                        —
                    </span>

                </div>


                <div class="info-item">

                    <span class="info-label">
                        Gender
                    </span>

                    <span
                        class="info-value"
                        id="doctorGender">
                        —
                    </span>

                </div>


                <div class="info-item">

                    <span class="info-label">
                        Date of Birth
                    </span>

                    <span
                        class="info-value"
                        id="doctorDob">
                        —
                    </span>

                </div>


                <div class="info-item">

                    <span class="info-label">
                        Aadhaar Number
                    </span>

                    <span
                        class="info-value"
                        id="doctorAadhaar">
                        —
                    </span>

                </div>


                <div class="info-item info-item-wide">

                    <span class="info-label">
                        Languages Known
                    </span>

                    <div
                        class="language-list"
                        id="doctorLanguages">

                        <span class="empty-value">
                            —
                        </span>

                    </div>

                </div>

            </div>

        </div>


        <!-- =====================================================
             CURRENT ADDRESS
        ====================================================== -->

        <div class="doctor-info-card">

            <div class="doctor-info-card-header">

                <div>

                    <span class="card-section-label">
                        Contact Information
                    </span>

                    <h3>
                        Current Address
                    </h3>

                </div>

                <i class="fa-solid fa-location-dot"></i>

            </div>


            <div class="address-box">

                <i class="fa-solid fa-location-dot"></i>

                <p id="doctorAddress">
                    —
                </p>

            </div>

        </div>


        <!-- =====================================================
             DOCUMENT INFORMATION
        ====================================================== -->

        <div class="doctor-info-card">

            <div class="doctor-info-card-header">

                <div>

                    <span class="card-section-label">
                        Identity
                    </span>

                    <h3>
                        Document Information
                    </h3>

                </div>

                <i class="fa-solid fa-file-lines"></i>

            </div>


            <div class="document-grid">

                <!-- PAN -->

                <div class="document-card">

                    <div class="document-preview">

                        <img
                            id="doctorPanImage"
                            src=""
                            alt="PAN Card"
                            style="display: none;">

                        <div
                            id="panImagePlaceholder"
                            class="document-placeholder">

                            <i class="fa-solid fa-id-card"></i>

                            <span>
                                PAN Card
                            </span>

                        </div>

                    </div>


                    <div class="document-details">

                        <span class="info-label">
                            PAN Number
                        </span>

                        <strong id="doctorPanNumber">
                            —
                        </strong>

                    </div>


                    <button
                        type="button"
                        class="document-view-btn"
                        id="viewPanBtn">

                        <i class="fa-solid fa-eye"></i>

                        View Document

                    </button>

                </div>

            </div>

        </div>


        <!-- =====================================================
             QUALIFICATIONS
        ====================================================== -->

        <div class="doctor-info-card">

            <div class="doctor-info-card-header">

                <div>

                    <span class="card-section-label">
                        Education
                    </span>

                    <h3>
                        Qualifications
                    </h3>

                </div>

                <i class="fa-solid fa-graduation-cap"></i>

            </div>


            <div
                class="qualification-list"
                id="qualificationList">

                <!-- Qualification rows populated by JS -->

            </div>

        </div>


        <!-- =====================================================
             CERTIFICATES
        ====================================================== -->

        <div class="doctor-info-card">

            <div class="doctor-info-card-header">

                <div>

                    <span class="card-section-label">
                        Documents
                    </span>

                    <h3>
                        All Certificates
                    </h3>

                </div>

                <i class="fa-solid fa-certificate"></i>

            </div>


            <div
                class="certificate-list"
                id="certificateList">

                <!-- Certificate rows populated by JS -->

            </div>

        </div>


        <!-- =====================================================
             PROFESSION
        ====================================================== -->

        <div class="doctor-info-card">

            <div class="doctor-info-card-header">

                <div>

                    <span class="card-section-label">
                        Professional Information
                    </span>

                    <h3>
                        Profession
                    </h3>

                </div>

                <i class="fa-solid fa-briefcase-medical"></i>

            </div>


            <div class="profession-grid">

                <div class="profession-item">

                    <span class="info-label">
                        Category
                    </span>

                    <strong id="professionCategory">
                        —
                    </strong>

                </div>


                <div class="profession-item">

                    <span class="info-label">
                        Main Profession
                    </span>

                    <strong id="mainProfession">
                        —
                    </strong>

                </div>


                <div class="profession-item">

                    <span class="info-label">
                        Sub Profession
                    </span>

                    <strong id="subProfession">
                        —
                    </strong>

                </div>

            </div>

        </div>


        <!-- =====================================================
             SCHEDULE INFORMATION
        ====================================================== -->

        <div class="doctor-info-card">

            <div class="doctor-info-card-header">

                <div>

                    <span class="card-section-label">
                        Availability
                    </span>

                    <h3>
                        Schedule Information
                    </h3>

                    <p>
                        Schedule information previously added by the doctor.
                    </p>

                </div>

                <i class="fa-solid fa-calendar-days"></i>

            </div>


            <div class="schedule-table-wrapper">

                <table class="doctor-data-table">

                    <thead>

                        <tr>

                            <th>
                                Day
                            </th>

                            <th>
                                From
                            </th>

                            <th>
                                To
                            </th>

                            <th>
                                Description
                            </th>

                        </tr>

                    </thead>


                    <tbody id="scheduleTableBody">

                        <!-- Maximum 10 schedules populated by JS -->

                    </tbody>

                </table>

            </div>

        </div>


        <!-- =====================================================
             EXPERIENCE INFORMATION
        ====================================================== -->

        <div class="doctor-info-card">

            <div class="doctor-info-card-header">

                <div>

                    <span class="card-section-label">
                        Professional History
                    </span>

                    <h3>
                        Experience Information
                    </h3>

                    <p>
                        Internship and professional experience added by the doctor.
                    </p>

                </div>

                <i class="fa-solid fa-briefcase"></i>

            </div>


            <div class="experience-table-wrapper">

                <table class="doctor-data-table">

                    <thead>

                        <tr>

                            <th>
                                Description / Organization
                            </th>

                            <th>
                                Country / Town
                            </th>

                            <th>
                                From
                            </th>

                            <th>
                                To
                            </th>

                        </tr>

                    </thead>


                    <tbody id="experienceTableBody">

                        <!-- Dynamic experience records populated by JS -->

                    </tbody>

                </table>

            </div>

        </div>


        <!-- =====================================================
             BOTTOM ACTION
        ====================================================== -->

        <div class="doctor-bottom-action">

            <div>

                <strong>
                    Ready to add this doctor?
                </strong>

                <p>
                    The doctor will be associated with your hospital.
                </p>

            </div>


            <button
                type="button"
                class="primary-btn"
                id="addDoctorBottomBtn">

                <i class="fa-solid fa-user-plus"></i>

                Add Doctor

            </button>

        </div>


    </div>
    <!-- =========================================================
            DOCTOR ACTION MODAL
        ========================================================== -->

        <div
            id="doctorActionModal"
            class="doctor-action-modal"
            style="display: none;">

            <div class="doctor-action-modal-overlay"></div>

            <div class="doctor-action-modal-box">

                <div
                    id="doctorModalIcon"
                    class="doctor-modal-icon success">

                    <i class="fa-solid fa-check"></i>

                </div>


                <h3 id="doctorModalTitle">
                    Doctor Added Successfully
                </h3>


                <p id="doctorModalMessage">
                    The doctor has been successfully added to your hospital.
                </p>


                <div
                    id="doctorModalButtons"
                    class="doctor-modal-buttons">

                    <button
                        type="button"
                        class="doctor-modal-btn primary"
                        id="doctorModalConfirmBtn">

                        OK

                    </button>

                </div>

            </div>

        </div>

</div>