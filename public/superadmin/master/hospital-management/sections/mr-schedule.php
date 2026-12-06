<div class="hm-page mr-schedule-page">

    <!-- ==========================================================
                        PAGE HEADER
    =========================================================== -->

    <div class="mr-schedule-header">

        <div>

            <div class="mr-schedule-kicker">
                MR SCHEDULE MANAGEMENT
            </div>

            <h1 class="mr-schedule-title">
                MR Schedule
            </h1>

            <p class="mr-schedule-subtitle">
                Manage Medical Representative visits for
                your registered hospitals.
            </p>

        </div>

    </div>


    <!-- ==========================================================
                        HOSPITAL SELECTION
    =========================================================== -->

    <div class="hm-card mr-hospital-card">

        <div class="mr-card-header">

            <div>

                <h2>
                    Select Hospital
                </h2>

                <p>
                    Select the hospital for which you want
                    to manage MR schedules.
                </p>

            </div>

        </div>


        <div class="mr-form-group">

            <label for="mrHospitalSelect">
                Hospital
            </label>

            <select
                id="mrHospitalSelect"
                class="hm-form-control mr-hospital-select"
            >

                <option value="">
                    Select Hospital
                </option>

            </select>

        </div>

    </div>



    <!-- ==========================================================
                        ADD MR SCHEDULE
    =========================================================== -->

    <div
        id="mrScheduleFormCard"
        class="hm-card mr-form-card"
        style="display:none;"
    >

        <div class="mr-card-header">

            <div>

                <h2>
                    Add MR Schedule
                </h2>

                <p>
                    Add the Medical Representative, company
                    and visiting time for the selected day.
                </p>

            </div>

        </div>


        <div class="mr-form-grid">


            <!-- MR NAME -->

            <div class="mr-form-group">

                <label for="mrName">
                    MR Name
                </label>

                <input
                    type="text"
                    id="mrName"
                    class="hm-form-control"
                    placeholder="Enter MR name"
                    autocomplete="off"
                >

            </div>


            <!-- COMPANY -->

            <div class="mr-form-group">

                <label for="mrCompany">
                    Company
                </label>

                <input
                    type="text"
                    id="mrCompany"
                    class="hm-form-control"
                    placeholder="Enter company name"
                    autocomplete="off"
                >

            </div>


            <!-- WEEK DAY -->

            <div class="mr-form-group">

                <label for="mrWeekDay">
                    Week Day
                </label>

                <select
                    id="mrWeekDay"
                    class="hm-form-control"
                >

                    <option value="">
                        Select Week Day
                    </option>

                    <option value="Monday">
                        Monday
                    </option>

                    <option value="Tuesday">
                        Tuesday
                    </option>

                    <option value="Wednesday">
                        Wednesday
                    </option>

                    <option value="Thursday">
                        Thursday
                    </option>

                    <option value="Friday">
                        Friday
                    </option>

                    <option value="Saturday">
                        Saturday
                    </option>

                    <option value="Sunday">
                        Sunday
                    </option>

                </select>

            </div>


            <!-- START TIME -->

            <div class="mr-form-group">

                <label for="mrStartTime">
                    Start Time
                </label>

                <input
                    type="time"
                    id="mrStartTime"
                    class="hm-form-control"
                >

            </div>


            <!-- END TIME -->

            <div class="mr-form-group">

                <label for="mrEndTime">
                    End Time
                </label>

                <input
                    type="time"
                    id="mrEndTime"
                    class="hm-form-control"
                >

            </div>

        </div>


        <!-- FORM ACTIONS -->

        <div class="mr-form-actions">

            <button
                type="button"
                id="mrAddScheduleButton"
                class="hm-button hm-button-primary"
            >

                <i class="fa-solid fa-plus"></i>

                Add MR Schedule

            </button>

        </div>

    </div>



    <!-- ==========================================================
                        MR SCHEDULE TABLE
    =========================================================== -->

    <div
        id="mrScheduleTableCard"
        class="hm-card mr-table-card"
        style="display:none;"
    >

        <div class="mr-card-header">

            <div>

                <h2>
                    MR Schedule Records
                </h2>

                <p>
                    View, edit or delete Medical Representative
                    schedules for this hospital.
                </p>

            </div>

        </div>


        <div class="mr-table-wrapper">

            <table class="mr-schedule-table">

                <thead>

                    <tr>

                        <th>
                            Sr. No.
                        </th>

                        <th>
                            MR Name
                        </th>

                        <th>
                            Company
                        </th>

                        <th>
                            Week Day
                        </th>

                        <th>
                            Start Time
                        </th>

                        <th>
                            End Time
                        </th>

                        <th>
                            Audit Information
                        </th>

                        <th>
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody id="mrScheduleTableBody">

                </tbody>

            </table>

        </div>


        <!-- EMPTY STATE -->

        <div
            id="mrScheduleEmpty"
            class="mr-empty-state"
            style="display:none;"
        >

            <div class="mr-empty-icon">

                <i class="fa-solid fa-calendar-xmark"></i>

            </div>

            <h3>
                No MR Schedule Found
            </h3>

            <p>
                Add a Medical Representative schedule
                using the form above.
            </p>

        </div>

    </div>



    <!-- ==========================================================
                    DELETE CONFIRMATION MODAL
    =========================================================== -->

    <div
        id="mrDeleteModal"
        class="mr-modal"
    >

        <div class="mr-modal-overlay"></div>

        <div class="mr-modal-box">

            <div class="mr-modal-icon delete-icon">

                <i class="fa-solid fa-trash"></i>

            </div>

            <div class="mr-modal-content">

                <h3>
                    Delete MR Schedule
                </h3>

                <p>
                    Are you sure you want to delete this
                    MR schedule?
                </p>

            </div>

            <div class="mr-modal-actions">

                <button
                    type="button"
                    id="mrDeleteCancelButton"
                    class="mr-modal-cancel"
                >
                    Cancel
                </button>

                <button
                    type="button"
                    id="mrDeleteContinueButton"
                    class="mr-modal-delete"
                >
                    Delete
                </button>

            </div>

        </div>

    </div>



    <!-- ==========================================================
                    SUCCESS / ERROR TOAST
    =========================================================== -->

    <div
        id="mrScheduleToast"
        class="mr-toast"
    >

        <i
            id="mrToastIcon"
            class="fa-solid fa-circle-check"
        ></i>

        <span id="mrToastText">
            Schedule saved successfully.
        </span>

    </div>

</div>