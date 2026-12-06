<div class="section-card add-staff-section">

    <!-- PAGE HEADER -->
    <div class="section-header">
        <div>
            <h2>Add Staff</h2>
            <p>Search for staff using their Choice ID and add them to your hospital.</p>
        </div>
    </div>

    <!-- STAFF SEARCH -->
    <div class="staff-search-card">

        <div class="staff-search-header">
            <div class="staff-search-icon">
                <i class="fa-solid fa-users"></i>
            </div>

            <div>
                <h3>Search Staff</h3>
                <p>Enter the Choice ID of the staff member to retrieve their information.</p>
            </div>
        </div>

        <div class="staff-search-form">

            <div class="input-group">
                <label for="staffChoiceId">Choice ID</label>

                <input
                    type="text"
                    id="staffChoiceId"
                    name="choice_id"
                    placeholder="Enter Staff Choice ID"
                    autocomplete="off"
                >
            </div>

            <button
                type="button"
                class="staff-primary-btn"
                id="searchStaffBtn"
            >
                <i class="fa-solid fa-magnifying-glass"></i>
                Search Staff
            </button>

        </div>

        <div
            id="staffSearchStatus"
            class="staff-search-status"
            style="display:none;"
        ></div>

    </div>

    <!-- ADDED STAFF -->
    <!--<div-->
    <!--    id="addedStaffSection"-->
    <!--    class="added-staff-section"-->
    <!-->-->

    <!--    <div class="added-staff-card">-->

    <!--        <div class="added-staff-header">-->

    <!--            <div>-->
    <!--                <span class="staff-section-label">Hospital Staff</span>-->
    <!--                <h3>Added Staff</h3>-->
    <!--                <p>Staff members currently associated with this hospital.</p>-->
    <!--            </div>-->

    <!--            <div class="added-staff-count">-->
    <!--                <i class="fa-solid fa-users"></i>-->
    <!--                <span id="addedStaffCount">0</span>-->
    <!--            </div>-->

    <!--        </div>-->

    <!--        <div class="added-staff-table-wrapper">-->

    <!--            <table class="added-staff-table">-->

    <!--                <thead>-->
    <!--                    <tr>-->
    <!--                        <th>First Name</th>-->
    <!--                        <th>Last Name</th>-->
    <!--                        <th>Mobile Number</th>-->
    <!--                        <th>Choice ID</th>-->
    <!--                        <th>Aadhaar Number</th>-->
    <!--                        <th>Designation</th>-->
    <!--                        <th>Department</th>-->
    <!--                        <th>Action</th>-->
    <!--                    </tr>-->
    <!--                </thead>-->

    <!--                <tbody id="addedStaffTableBody"></tbody>-->

    <!--            </table>-->

    <!--        </div>-->

    <!--    </div>-->

    <!--</div>-->

    <!-- STAFF PROFILE -->
    <div
        id="staffProfile"
        class="staff-profile"
        style="display:none;"
    >

        <!-- PROFILE HEADER -->
        <div class="staff-profile-header">

            <div class="staff-profile-heading">

                <div class="staff-avatar">
                    <i class="fa-solid fa-user"></i>
                </div>

                <div>
                    <span class="staff-profile-label">Staff Profile</span>

                    <h2 id="profileStaffName">Staff Name</h2>

                    <div class="staff-choice-id">
                        <span>Choice ID</span>
                        <strong id="profileStaffChoiceId">—</strong>
                    </div>
                </div>

            </div>

            <button
                type="button"
                class="staff-primary-btn"
                id="addStaffBtn"
            >
                <i class="fa-solid fa-user-plus"></i>
                Add Staff
            </button>

        </div>

        <!-- PERSONAL INFORMATION -->
        <div class="staff-info-card">

            <div class="staff-info-card-header">
                <div>
                    <span class="staff-section-label">Staff Details</span>
                    <h3>Personal Information</h3>
                </div>
                <i class="fa-solid fa-user"></i>
            </div>

            <div class="staff-info-grid">

                <div class="staff-info-item">
                    <span>First Name</span>
                    <strong id="staffFirstName">—</strong>
                </div>

                <div class="staff-info-item">
                    <span>Middle Name</span>
                    <strong id="staffMiddleName">—</strong>
                </div>

                <div class="staff-info-item">
                    <span>Last Name</span>
                    <strong id="staffLastName">—</strong>
                </div>

                <div class="staff-info-item">
                    <span>Gender</span>
                    <strong id="staffGender">—</strong>
                </div>

                <div class="staff-info-item">
                    <span>Date of Birth</span>
                    <strong id="staffDob">—</strong>
                </div>

                <div class="staff-info-item">
                    <span>Mobile Number</span>
                    <strong id="staffMobile">—</strong>
                </div>

                <div class="staff-info-item">
                    <span>Email Address</span>
                    <strong id="staffEmail">—</strong>
                </div>

                <div class="staff-info-item">
                    <span>Aadhaar Number</span>
                    <strong id="staffAadhaar">—</strong>
                </div>

                <div class="staff-info-item staff-info-wide">
                    <span>Languages Known</span>
                    <div id="staffLanguages" class="staff-language-list">
                        <span class="staff-empty-value">—</span>
                    </div>
                </div>

            </div>

        </div>
        
        
<!-- ADDITIONAL PROFILE INFORMATION -->
<!--<div class="staff-info-card">-->

<!--    <div class="staff-info-card-header">-->
<!--        <div>-->
<!--            <span class="staff-section-label">More Details</span>-->
<!--            <h3>Additional Profile Information</h3>-->
<!--        </div>-->
<!--        <i class="fa-solid fa-address-card"></i>-->
<!--    </div>-->

<!--    <div class="staff-info-grid" id="staffAdditionalProfile">-->
<!--    </div>-->

<!--</div>-->


        <!-- ADDRESS -->
        <div class="staff-info-card">

            <div class="staff-info-card-header">
                <div>
                    <span class="staff-section-label">Contact Information</span>
                    <h3>Current Address</h3>
                </div>
                <i class="fa-solid fa-location-dot"></i>
            </div>

            <div class="staff-address-box">
                <i class="fa-solid fa-location-dot"></i>
                <p id="staffAddress">—</p>
            </div>

        </div>
        
        <!--<div class="staff-info-card">-->

    <!--<div class="staff-info-card-header">-->
    <!--    <div>-->
    <!--        <span class="staff-section-label">More Details</span>-->
    <!--        <h3>Additional Profile Information</h3>-->
    <!--    </div>-->
    <!--    <i class="fa-solid fa-address-card"></i>-->
    <!--</div>-->

    <!--<div class="staff-info-grid" id="staffAdditionalProfile">-->
    <!--</div>-->

<!--</div>-->
        
        <!-- DOCUMENTS -->
        <div class="staff-info-card">

            <div class="staff-info-card-header">
                <div>
                    <span class="staff-section-label">Identity</span>
                    <h3>Document Information</h3>
                </div>
                <i class="fa-solid fa-file-lines"></i>
            </div>

            <div
                id="staffDocumentsGrid"
                class="staff-documents-grid"
            ></div>

        </div>

        <!-- QUALIFICATIONS -->
        <div class="staff-info-card">

            <div class="staff-info-card-header">
                <div>
                    <span class="staff-section-label">Education</span>
                    <h3>Qualifications</h3>
                </div>
                <i class="fa-solid fa-graduation-cap"></i>
            </div>

            <div id="staffQualificationList" class="staff-list"></div>

        </div>

        <!-- CERTIFICATES -->
        <div class="staff-info-card">

            <div class="staff-info-card-header">
                <div>
                    <span class="staff-section-label">Documents</span>
                    <h3>Certificates</h3>
                </div>
                <i class="fa-solid fa-certificate"></i>
            </div>

            <div id="staffCertificateList" class="staff-list"></div>

        </div>

        <!-- PROFESSIONAL INFORMATION -->
        <div class="staff-info-card">

            <div class="staff-info-card-header">
                <div>
                    <span class="staff-section-label">Employment Information</span>
                    <h3>Staff Designation</h3>
                </div>
                <i class="fa-solid fa-briefcase"></i>
            </div>

            <div class="staff-profession-grid">

                <div>
                    <span>Staff Category</span>
                    <strong id="staffCategory">—</strong>
                </div>

                <div>
                    <span>Designation</span>
                    <strong id="staffDesignation">—</strong>
                </div>

                <div>
                    <span>Department</span>
                    <strong id="staffDepartment">—</strong>
                </div>

            </div>

        </div>

        <!-- EXPERIENCE -->
        <div class="staff-info-card">

            <div class="staff-info-card-header">
                <div>
                    <span class="staff-section-label">Professional History</span>
                    <h3>Experience Information</h3>
                </div>
                <i class="fa-solid fa-briefcase"></i>
            </div>

            <div class="staff-table-wrapper">

                <table class="staff-data-table">

                    <thead>
                        <tr>
                            <th>Description / Organization</th>
                            <th>Country / Town</th>
                            <th>From</th>
                            <th>To</th>
                        </tr>
                    </thead>

                    <tbody id="staffExperienceTableBody"></tbody>

                </table>

            </div>

        </div>

        <!-- BOTTOM ACTION -->
        <div class="staff-bottom-action">

            <div>
                <strong>Ready to add this staff member?</strong>
                <p>The staff member will be associated with your hospital.</p>
            </div>

            <button
                type="button"
                class="staff-primary-btn"
                id="addStaffBottomBtn"
            >
                <i class="fa-solid fa-user-plus"></i>
                Add Staff
            </button>

        </div>

    </div>

    <!-- ACTION MODAL -->
    <div
        id="staffActionModal"
        class="staff-action-modal"
        style="display:none;"
    >

        <div class="staff-modal-overlay"></div>

        <div class="staff-modal-box">

            <div
                id="staffModalIcon"
                class="staff-modal-icon success"
            >
                <i class="fa-solid fa-check"></i>
            </div>

            <h3 id="staffModalTitle">Staff Added Successfully</h3>

            <p id="staffModalMessage">
                The staff member has been added to your hospital.
            </p>

            <div id="staffModalButtons" class="staff-modal-buttons">

                <button
                    type="button"
                    class="staff-modal-btn primary"
                    id="staffModalConfirmBtn"
                >
                    OK
                </button>

            </div>

        </div>

    </div>

</div>