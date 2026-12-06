<div class="profile-module">

    <!-- ===================================
         TOP BAR
    =================================== -->

    <div class="profile-top-bar">

        <button
            type="button"
            id="backToDashboard"
            class="back-button">

            ← Back To Dashboard

        </button>

    </div>

    <!-- ===================================
         PAGE HEADER
    =================================== -->

    <div class="profile-header">

        <h2 class="profile-title">
            Profile Information
        </h2>

        <p class="profile-description">
            Search, filter and manage user profile information.
        </p>

    </div>

    <!-- ===================================
         FILTER SECTION
    =================================== -->

    <div class="profile-filter-card">

        <div class="filter-grid">

            <!-- Search -->

            <div class="filter-group">

                <label>
                    Search
                </label>

                <input
                    type="text"
                    id="profileSearch"
                    placeholder="Search by ID, Name, Email or Contact">

            </div>

            <!-- Sort By -->

            <div class="filter-group">

                <label>
                    Sort By
                </label>

                <select id="sortBy">

                    <option value="">
                        No Sorting
                    </option>

                    <option value="id">
                        User ID
                    </option>

                    <option value="firstName">
                        First Name
                    </option>

                    <option value="middleName">
                        Middle Name
                    </option>

                    <option value="lastName">
                        Last Name
                    </option>

                    <option value="email">
                        Email
                    </option>
                    <option value="aadhaar">
                        Aadhaar Number
                    </option>

                    <option value="contact">
                        Contact
                    </option>



                </select>

            </div>

            <!-- Order -->

            <div class="filter-group">

                <label>
                    Order
                </label>

                <select id="sortOrder">

                    <option value="asc">
                        Ascending
                    </option>

                    <option value="desc">
                        Descending
                    </option>

                </select>

            </div>

            <!-- Button -->

            <div class="filter-button-group">

                <button
                    type="button"
                    id="applyProfileFilters"
                    class="apply-filter-btn">

                    Apply Filters

                </button>

            </div>

        </div>

    </div>

    <!-- ===================================
         TABLE CARD
    =================================== -->

    <div class="profile-table-card">

        <div class="table-responsive">
            <div
                id="profileLoader"
                class="profile-loader">

                Loading Users...

            </div>

            <table class="profile-table">

                <thead>

                    <tr>

                        <th>SR NO</th>

                        <th>Choice ID</th>

                        <th>FIRST NAME</th>

                        <th>MIDDLE NAME</th>

                        <th>LAST NAME</th>

                        <th>EMAIL</th>
                        
                        <th>AADHAAR</th>

                        <th>CONTACT</th>

                        <th>ACTION</th>

                    </tr>

                </thead>

                <tbody id="profileTableBody">

                    <!-- Backend Data -->

                </tbody>

            </table>

        </div>

    </div>

    <!-- ===================================
         PAGINATION
    =================================== -->

        <div class="pagination-container">

            <div class="pagination-info">

                Showing 1 - 20 of 0 Users

            </div>

            <div class="pagination-controls">

                <button
                    type="button"
                    id="previousPage">

                    Previous

                </button>

                <div
                    id="paginationNumbers"
                    class="pagination-numbers">

                </div>

                <button
                    type="button"
                    id="nextPage">

                    Next

                </button>

            </div>

        </div>

</div>

<!-- ===================================
     PROFILE DETAILS MODAL
=================================== -->

<div
    class="profile-modal-overlay"
    id="profileModal">

    <div class="profile-modal">

        <!-- Header -->

        <div class="modal-header">

            <h3>
                Profile Details
            </h3>

            <button
                type="button"
                id="closeProfileModal"
                class="close-modal-btn">

                ✕

            </button>

        </div>

        <!-- Body -->

        <div
            class="modal-body"
            id="profileModalBody">

            <!-- Backend Data -->

            <div class="details-grid">

                <div class="detail-item">
                    <label>Father Name</label>
                    <span>-</span>
                </div>

                <div class="detail-item">
                    <label>Mother Name</label>
                    <span>-</span>
                </div>

                <div class="detail-item">
                    <label>Gender</label>
                    <span>-</span>
                </div>

                <div class="detail-item">
                    <label>Date Of Birth</label>
                    <span>-</span>
                </div>
                <div class="detail-item">
                    <label>Age</label>
                    <span>${user.age}</span>
                </div>

                <div class="detail-item">
                    <label>Time Of Birth</label>
                    <span>${user.timeOfBirth}</span>
                </div>

                <div class="detail-item">
                    <label>Place Of Birth</label>
                    <span>${user.placeOfBirth}</span>
                </div>

                <div class="detail-item">
                    <label>Hospital Name</label>
                    <span>${user.hospitalName}</span>
                </div>

                <div class="detail-item">
                    <label>Marital Status</label>
                    <span>-</span>
                </div>

                <div class="detail-item">
                    <label>Marriage Date</label>
                    <span>-</span>
                </div>

            </div>

        </div>

    </div>

</div>