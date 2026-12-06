
<div class="section-card">

    <div class="section-header">
        <h2>Doctor Records</h2>
        <p>View, search and manage all doctors associated with your hospital.</p>
    </div>

    <div class="search-wrapper">
        <input
            id="doctorRecordsSearch"
            type="text"
            placeholder="Search Doctor by Name, Mobile or Registration Number">

        <button type="button" class="primary-btn" id="searchDoctorRecordsBtn">
            <i class="fa-solid fa-magnifying-glass"></i>
            Search
        </button>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Photo</th>
                    <th>Doctor Name</th>
                    <th>Department</th>
                    <th>Qualification</th>
                    <th>Experience</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="doctorRecordsTableBody">
                <tr>
                    <td colspan="8" style="text-align:center; padding:24px;">
                        Loading doctor records...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</div>
