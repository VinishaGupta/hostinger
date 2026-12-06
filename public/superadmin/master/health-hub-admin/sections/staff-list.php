
<div class="section-card staff-list-section">

    <div class="section-header">

        <h2>Staff List</h2>

        <p>
            View, search and manage all staff members associated
            with your hospital.
        </p>

    </div>

    <!-- STAFF SEARCH -->

    <div class="search-wrapper">

        <input
            type="text"
            id="staffListSearch"
            placeholder="Search Staff by Name, Choice ID, Mobile or Designation"
            autocomplete="off"
        >

        <button
            type="button"
            class="primary-btn"
            id="searchStaffListBtn">

            <i class="fa-solid fa-magnifying-glass"></i>

            Search

        </button>

    </div>


    <!-- STAFF COUNT -->

    <div class="staff-list-summary">

        <div class="staff-list-count-card">

            <div class="staff-list-count-icon">
                <i class="fa-solid fa-users"></i>
            </div>

            <div>
                <span>Total Staff Members</span>

                <h3 id="staffListCount">0</h3>
            </div>

        </div>

    </div>


    <!-- STAFF TABLE -->

    <div class="table-wrapper">

        <table class="staff-list-table">

            <thead>

                <tr>
                    <th>Sr. No.</th>
                    <th>Choice ID</th>
                    <th>Staff Name</th>
                    <th>Category</th>
                    <th>Designation</th>
                    <th>Department</th>
                    <th>Mobile Number</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody id="staffListTableBody">

                <tr>
                    <td colspan="8" class="staff-list-loading">
                        Loading staff records...
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</div>


<!-- REMOVE STAFF CONFIRMATION MODAL -->

<div
    class="staff-list-modal-overlay"
    id="staffListDeleteModal"
    style="display:none;">

    <div class="staff-list-modal">

        <div class="staff-list-modal-icon">
            <i class="fa-solid fa-trash"></i>
        </div>

        <h3>Remove Staff Member?</h3>

        <p id="staffListDeleteMessage">
            Are you sure you want to remove this staff member
            from your hospital?
        </p>

        <div class="staff-list-modal-actions">

            <button
                type="button"
                class="staff-list-cancel-btn"
                id="cancelStaffListDelete">

                Cancel

            </button>

            <button
                type="button"
                class="staff-list-confirm-delete-btn"
                id="confirmStaffListDelete">

                <i class="fa-solid fa-trash"></i>

                Remove Staff

            </button>

        </div>

    </div>

</div>
