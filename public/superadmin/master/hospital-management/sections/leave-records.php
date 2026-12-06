<div class="hm-leave-page" id="leaveRecordsPage">

    <!-- ======================================================
         PAGE HERO
    ======================================================= -->

    <div class="hm-leave-hero">

        <div class="hm-leave-hero-content">

            <div class="hm-leave-hero-icon">
                <i class="fa-solid fa-calendar-xmark"></i>
            </div>

            <div>

                <span class="hm-leave-hero-kicker">
                    SCHEDULE MANAGEMENT
                </span>

                <h2>
                    Leave Records
                </h2>

                <p>
                    Manage date-wise OPD leaves and temporary schedule exceptions.
                </p>

            </div>

        </div>

    </div>


    <!-- ======================================================
         ADD LEAVE CARD
    ======================================================= -->

    <div class="hm-card hm-leave-add-card">

        <div class="hm-card-header hm-leave-card-header">

            <div>

                <span class="hm-section-kicker">
                    ADD LEAVE
                </span>

                <h3>
                    Create Leave Record
                </h3>

                <p>
                    Select a hospital and date range to add one or multiple leave records.
                </p>

            </div>

        </div>


        <div class="hm-leave-form">

            <!-- Hospital -->

            <div class="hm-leave-form-group">

                <label for="leaveHospital">
                    Hospital
                    <span>*</span>
                </label>

                <select
                    id="leaveHospital"
                    class="hm-form-control"
                >

                    <option value="">
                        Select Hospital
                    </option>

                </select>

            </div>


            <!-- From Date -->

            <div class="hm-leave-form-group">

                <label for="leaveFromDate">
                    From Date
                    <span>*</span>
                </label>

                <input
                    type="date"
                    id="leaveFromDate"
                    class="hm-form-control"
                >

            </div>


            <!-- To Date -->

            <div class="hm-leave-form-group">

                <label for="leaveToDate">
                    To Date
                    <span>*</span>
                </label>

                <input
                    type="date"
                    id="leaveToDate"
                    class="hm-form-control"
                >

            </div>


            <!-- Reason -->

            <div class="hm-leave-form-group hm-leave-reason-group">

                <label for="leaveReason">
                    Reason
                    <span>*</span>
                </label>

                <input
                    type="text"
                    id="leaveReason"
                    class="hm-form-control"
                    placeholder="Enter reason for leave"
                    maxlength="250"
                >

            </div>


            <!-- Shift Selection -->

            <div class="hm-leave-shift-section">

                <div class="hm-leave-shift-heading">

                    <div>

                        <label>
                            Leave Timing
                            <span>*</span>
                        </label>

                        <p>
                            Select the shifts that should remain unavailable.
                        </p>

                    </div>

                </div>


                <div class="hm-leave-shift-options">

                    <label class="hm-leave-shift-option">

                        <input
                            type="checkbox"
                            id="leaveSlot1"
                            value="1"
                        >

                        <span class="hm-leave-checkbox"></span>

                        <span class="hm-leave-shift-text">
                            <strong>Shift 1</strong>
                            <small>First OPD shift</small>
                        </span>

                    </label>


                    <label class="hm-leave-shift-option">

                        <input
                            type="checkbox"
                            id="leaveSlot2"
                            value="2"
                        >

                        <span class="hm-leave-checkbox"></span>

                        <span class="hm-leave-shift-text">
                            <strong>Shift 2</strong>
                            <small>Second OPD shift</small>
                        </span>

                    </label>


                    <label class="hm-leave-shift-option">

                        <input
                            type="checkbox"
                            id="leaveSlot3"
                            value="3"
                        >

                        <span class="hm-leave-checkbox"></span>

                        <span class="hm-leave-shift-text">
                            <strong>Shift 3</strong>
                            <small>Third OPD shift</small>
                        </span>

                    </label>


                    <label class="hm-leave-shift-option">

                        <input
                            type="checkbox"
                            id="leaveSlot4"
                            value="4"
                        >

                        <span class="hm-leave-checkbox"></span>

                        <span class="hm-leave-shift-text">
                            <strong>Shift 4</strong>
                            <small>Fourth OPD shift</small>
                        </span>

                    </label>

                </div>


                <!-- Whole Day -->

                <label class="hm-leave-whole-day">

                    <input
                        type="checkbox"
                        id="leaveWholeDay"
                    >

                    <span class="hm-leave-checkbox"></span>

                    <span>

                        <strong>
                            Whole Day Leave
                        </strong>

                        <small>
                            Mark the complete day as unavailable.
                        </small>

                    </span>

                </label>

            </div>


            <!-- Message -->

            <div
                id="leaveFormMessage"
                class="hm-leave-form-message"
                role="alert"
                aria-live="polite"
            ></div>


            <!-- Form Buttons -->

            <div class="hm-leave-form-actions">

                <button
                    type="button"
                    id="clearLeaveButton"
                    class="hm-button hm-button-secondary"
                >

                    <i class="fa-solid fa-rotate-left"></i>

                    Clear

                </button>


                <button
                    type="button"
                    id="saveLeaveButton"
                    class="hm-button hm-button-primary"
                >

                    <i class="fa-solid fa-calendar-plus"></i>

                    Save Leave

                </button>

            </div>

        </div>

    </div>


    <!-- ======================================================
         LEAVE HISTORY
    ======================================================= -->

    <div class="hm-card hm-leave-history-card">

        <div class="hm-leave-history-header">

            <div>

                <span class="hm-section-kicker">
                    LEAVE HISTORY
                </span>

                <h3>
                    Recent Leave Records
                </h3>

                <p>
                    Showing the current month and previous month.
                </p>

            </div>


            <div class="hm-leave-history-count">

                <span id="leaveRecordCount">
                    0
                </span>

                <small>
                    Records
                </small>

            </div>

        </div>


        <!-- Main Recent Table -->

        <div class="hm-leave-table-wrapper">

            <table class="hm-leave-table">

                <thead>

                    <tr>

                        <th>
                            Date
                        </th>

                        <th>
                            Hospital
                        </th>

                        <th>
                            Added By
                        </th>

                        <th>
                            Reason
                        </th>

                        <th>
                            Leave Type
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Deleted By
                        </th>

                        <th>
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody id="leaveRecordsTable">

                    <tr>

                        <td
                            colspan="8"
                            class="hm-leave-loading-cell"
                        >

                            <div class="hm-leave-table-loader">

                                <span class="hm-loader-spinner"></span>

                                Loading leave records...

                            </div>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>


        <!-- Last 6 Months Button -->

        <div class="hm-leave-history-footer">

            <button
                type="button"
                id="viewSixMonthsButton"
                class="hm-leave-history-button"
            >

                <i class="fa-solid fa-clock-rotate-left"></i>

                View Last 6 Months

            </button>

        </div>


        <!-- ==================================================
             SIX MONTH HISTORY
        =================================================== -->

        <div
            id="sixMonthHistorySection"
            class="hm-six-month-history"
            hidden
        >

            <div class="hm-six-month-header">

                <div>

                    <span class="hm-section-kicker">
                        EXTENDED HISTORY
                    </span>

                    <h3>
                        Last 6 Months
                    </h3>

                    <p>
                        Older leave records are shown here to keep the main table clean.
                    </p>

                </div>


                <button
                    type="button"
                    id="hideSixMonthsButton"
                    class="hm-six-month-close"
                    title="Hide last 6 months"
                >

                    <i class="fa-solid fa-xmark"></i>

                </button>

            </div>


            <!-- Month Filter -->

            <div class="hm-six-month-filter-row">

                <div class="hm-six-month-filter">

                    <label for="leaveMonthFilter">
                        Filter Month
                    </label>

                    <select
                        id="leaveMonthFilter"
                        class="hm-form-control"
                    >

                        <option value="all">
                            All Months
                        </option>

                    </select>

                </div>

            </div>


            <div class="hm-leave-table-wrapper">

                <table class="hm-leave-table hm-six-month-table">

                    <thead>

                        <tr>

                            <th>
                                Date
                            </th>

                            <th>
                                Hospital
                            </th>

                            <th>
                                Added By
                            </th>

                            <th>
                                Reason
                            </th>

                            <th>
                                Leave Type
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Deleted By
                            </th>

                            <th>
                                Action
                            </th>

                        </tr>

                    </thead>

                    <tbody id="sixMonthLeaveRecordsTable">

                        <tr>

                            <td
                                colspan="8"
                                class="hm-leave-empty-cell"
                            >
                                No older records found.
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <!-- ======================================================
         VIEW LEAVE MODAL
    ======================================================= -->

    <div
        id="leaveDetailsModal"
        class="hm-leave-modal"
        aria-hidden="true"
    >

        <div
            class="hm-leave-modal-overlay"
            id="leaveModalOverlay"
        ></div>


        <div
            class="hm-leave-modal-dialog"
            role="dialog"
            aria-modal="true"
            aria-labelledby="leaveModalTitle"
        >

            <div class="hm-leave-modal-header">

                <div>

                    <span class="hm-section-kicker">
                        LEAVE DETAILS
                    </span>

                    <h3 id="leaveModalTitle">
                        Leave Record
                    </h3>

                </div>


                <button
                    type="button"
                    id="leaveModalClose"
                    class="hm-leave-modal-close"
                    title="Close"
                >

                    <i class="fa-solid fa-xmark"></i>

                </button>

            </div>


            <div
                id="leaveModalContent"
                class="hm-leave-modal-content"
            ></div>

        </div>

    </div>

</div>