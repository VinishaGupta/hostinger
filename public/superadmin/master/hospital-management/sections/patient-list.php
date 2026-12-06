<div class="hm-card pl-page" id="patientListPage">

    <div class="pl-heading">
        <div class="pl-icon">
            <i class="fa-solid fa-users"></i>
        </div>

        <div>
           <h2>My Patients</h2>
            <p>View patients who have booked appointments with you.</p>
        </div>
    </div>

    <div class="pl-toolbar">
        <div class="pl-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input
                type="search"
                id="plSearchInput"
                placeholder="Search by patient name or ID..."
                autocomplete="off"
                aria-label="Search visited patients"
            >
        </div>

        <span class="pl-count" id="plPatientCount">0 patients</span>
    </div>

    <div class="pl-table-wrapper">
        <table class="pl-table">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Choice ID</th>
                    <th>Appointment Date</th>
                    <th>Slot</th>
                    <th>Appointment Time</th>
                    <th>Contact</th>
                    <th>Visit Status</th>
                </tr>
            </thead>

            <tbody id="plPatientTableBody">
                <tr>
                    <td colspan="7" class="pl-loading">
                        Loading patient records...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!--<p class="pl-note">-->
    <!--    <i class="fa-solid fa-circle-info"></i>-->
    <!--    These are fictional sample records for frontend demonstration.-->
    <!--</p>-->

</div>