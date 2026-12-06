

<!-- ==========================================================
                    APPOINTMENTS PAGE

                    
|--------------------------------------------------------------------------
| OPD VISITED STATUS — 5 MINUTE LOCKING RULE
|--------------------------------------------------------------------------
|
| When the doctor marks an appointment as Visited:
|   - Store the current SERVER timestamp in visited_at.
|
| When the doctor tries to change Visited back to Pending:
|   - Calculate the time difference between the current SERVER time
|     and visited_at.
|   - Allow the change only if the difference is <= 5 minutes.
|   - If more than 5 minutes have passed, reject the request.
|
| IMPORTANT:
|   The 5-minute window starts when the doctor marks the appointment
|   as Visited. It does NOT start from the appointment's scheduled time.
|
| Frontend also displays the lock, but backend validation is mandatory
| because frontend restrictions can be bypassed.
|
|--------------------------------------------------------------------------

========================================================== -->

<div class="appointments-page">


    <!-- ======================================================
                        PAGE HEADER
    ======================================================= -->

    <div class="appointments-header">

        <div class="appointments-header-content">

            <div class="appointments-kicker">
                APPOINTMENT MANAGEMENT
            </div>

            <h1 class="appointments-title">
                Today's Appointments
            </h1>

            <p class="appointments-subtitle">
                View patients scheduled for today and manage
                their OPD visit status.
            </p>

        </div>


        <div class="appointments-date-card">

            <div class="appointments-date-icon">
                <i class="fa-solid fa-calendar-day"></i>
            </div>

            <div>

                <span class="appointments-date-label">
                    TODAY
                </span>

                <strong id="appointmentsTodayDate">
                    --
                </strong>

            </div>

        </div>

    </div>


    <!-- ======================================================
                        HOSPITAL SELECTION
    ======================================================= -->

    <div class="appointments-hospital-card hm-card">

        <div class="appointments-card-heading">

            <div class="appointments-heading-icon">
                <i class="fa-solid fa-hospital"></i>
            </div>

            <div>

                <h2>
                    Select Medical Firm
                </h2>

                <p>
                    Select a medical firm to view its OPD appointments.
                </p>

            </div>

        </div>


        <div class="appointments-hospital-form">

            <div class="appointments-form-group">

                <label for="appointmentsHospitalSelect">
                    Hospital
                </label>

                <select
                    id="appointmentsHospitalSelect"
                    class="appointments-form-control"
                >

                    <option value="">
                        Select Medical Firm
                    </option>

                </select>

            </div>


            <div
                id="appointmentsHospitalStatus"
                class="appointments-hospital-status"
            >

                <i class="fa-solid fa-circle-info"></i>

                Select a medical firm to view appointments.

            </div>

        </div>

    </div>


    <!-- ======================================================
                    TODAY APPOINTMENTS
    ======================================================= -->

    <section
        id="todayAppointmentsSection"
        class="appointments-section"
    >

        <div class="appointments-section-header">

            <div>

                <span class="appointments-section-kicker">
                    TODAY
                </span>

                <h2>
                    Today's Appointments
                </h2>

                <p>
                    Patients booked for your OPD today.
                </p>

            </div>


            <div class="appointments-section-actions">

                <div
                    id="todayAppointmentCount"
                    class="appointments-count-badge"
                >
                    0 Appointments
                </div>


                <button
                    type="button"
                    id="viewHistoryFutureButton"
                    class="appointments-secondary-button"
                >

                    <i class="fa-solid fa-calendar-days"></i>

                    Previous 7 Days & Future

                </button>

            </div>

        </div>


        <div class="appointments-table-card hm-card">


            <!-- ==================================================
                            LOADER
            =================================================== -->

            <div
                id="todayAppointmentsLoader"
                class="appointments-loader"
            >

                <div class="appointments-spinner"></div>

                <span>
                    Loading appointments...
                </span>

            </div>


            <!-- ==================================================
                        EMPTY / INITIAL STATE
            =================================================== -->

            <div
                id="todayAppointmentsEmpty"
                class="appointments-empty"
                style="display:none;"
            >

                <div class="appointments-empty-icon">

                    <i class="fa-regular fa-calendar-xmark"></i>

                </div>

                <h3>
                    Select a hospital first
                </h3>

                <p>
                    Please select a medical firm above to view today's appointments.
                </p>

            </div>


            <!-- ==================================================
                            TODAY TABLE
            =================================================== -->

            <div
                id="todayAppointmentsTableWrapper"
                class="appointments-table-wrapper"
                style="display:none;"
            >

                <table class="appointments-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Patient Full Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Booked By</th>
                        <th>Shift</th>
                        <th>Appointment Time</th>
                        <th class="appointments-visited-column">
                            Visited Time
                        </th>
                    </tr>
                </thead>


                    <tbody id="todayAppointmentsTableBody"></tbody>

                </table>

            </div>

        </div>

    </section>


    <!-- ======================================================
                PREVIOUS 7 DAYS + FUTURE
    ======================================================= -->

    <section
        id="historyFutureAppointmentsSection"
        class="appointments-section appointments-history-section"
        style="display:none;"
    >

        <div class="appointments-section-header">

            <div>

                <span class="appointments-section-kicker">
                    APPOINTMENT HISTORY
                </span>

                <h2>
                    Previous 7 Days & Future Appointments
                </h2>

                <p>
                    View appointments from the previous seven days
                    and all upcoming appointments.
                </p>

            </div>


            <div class="appointments-section-actions">

                <div
                    id="historyFutureAppointmentCount"
                    class="appointments-count-badge"
                >
                    0 Appointments
                </div>


                <button
                    type="button"
                    id="backToTodayButton"
                    class="appointments-back-button"
                >

                    <i class="fa-solid fa-arrow-left"></i>

                    Back to Today's Appointments

                </button>

            </div>

        </div>


        <div class="appointments-table-card hm-card">


            <div
                id="historyFutureAppointmentsLoader"
                class="appointments-loader"
            >

                <div class="appointments-spinner"></div>

                <span>
                    Loading appointments...
                </span>

            </div>


            <div
                id="historyFutureAppointmentsEmpty"
                class="appointments-empty"
                style="display:none;"
            >

                <div class="appointments-empty-icon">

                    <i class="fa-regular fa-calendar-xmark"></i>

                </div>

                <h3>
                    No appointments found
                </h3>

                <p>
                    There are no appointments in the selected
                    seven-day history and future period.
                </p>

            </div>


            <div
                id="historyFutureAppointmentsTableWrapper"
                class="appointments-table-wrapper"
                style="display:none;"
            >

                <table class="appointments-table appointments-history-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Appointment Date</th>
                        <th>Patient Full Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Booked By</th>
                        <th>Shift</th>
                        <th>Appointment Time</th>
                        <th>Visited Time</th>
                    </tr>
                </thead>


                    <tbody id="historyFutureAppointmentsTableBody"></tbody>

                </table>

            </div>

        </div>

    </section>


    <!-- ======================================================
                            TOAST
    ======================================================= -->

    <div
        id="appointmentsToast"
        class="appointments-toast"
    >

        <i
            id="appointmentsToastIcon"
            class="fa-solid fa-circle-check"
        ></i>

        <span id="appointmentsToastText">
            Appointment updated successfully.
        </span>

    </div>


</div>