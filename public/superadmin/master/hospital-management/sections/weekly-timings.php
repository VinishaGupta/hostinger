<!-- ==========================================================
     WEEKLY TIMINGS
     Hospital Management
========================================================== -->


<style>
/* ==========================================================
   WEEKLY SCHEDULE EXACT ACCORDION STYLES
========================================================== */
.wt-schedule-area {
    width: 100%;
}

.wt-days-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
    margin-top: 18px;
    width: 100%;
}

/* Outer Day Accordion Box */
.wt-day-accordion {
    background: #ffffff;
    border: 1px solid #dce7f6;
    border-radius: 18px;
    box-shadow: 0 2px 10px rgba(18, 59, 104, 0.03);
    overflow: hidden;
    transition: all 0.2s ease;
}

/* Day Header */
.wt-day-header {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 16px 22px !important;
    cursor: pointer !important;
    user-select: none;
    background: #ffffff;
    min-height: auto;
}

.wt-day-header:hover {
    background: #fbfdff;
}

.wt-day-main {
    display: flex !important;
    align-items: center !important;
    gap: 16px !important;
}

.wt-day-number {
    width: 40px !important;
    height: 40px !important;
    border-radius: 12px !important;
    background: #eef5ff !important;
    color: #1d4ed8 !important;
    font-weight: 700 !important;
    font-size: 16px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0;
}

.wt-day-name-wrap strong {
    display: block;
    font-size: 17px;
    color: #0f2744;
    font-weight: 700;
    line-height: 1.2;
}

.wt-day-name-wrap span {
    display: block;
    font-size: 13px;
    color: #7b8eab;
    margin-top: 3px;
}

.wt-day-right {
    display: flex !important;
    align-items: center !important;
    gap: 14px !important;
}

/* Status Badges */
.wt-status-badge {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    padding: 4px 12px !important;
    border-radius: 20px !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
}

.wt-active-badge {
    background: #eafbf1 !important;
    color: #15803d !important;
    border: 1px solid #c9f0d7 !important;
}

.wt-off-badge {
    background: #fff8eb !important;
    color: #b45309 !important;
    border: 1px solid #fed7aa !important;
}

/* Chevron Button */
.wt-chevron-btn {
    width: 32px !important;
    height: 32px !important;
    border-radius: 10px !important;
    background: #eff6ff !important;
    color: #2563eb !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 13px !important;
    border: none;
    cursor: pointer;
    transition: transform 0.25s ease;
}

.wt-day-open .wt-chevron-btn {
    transform: rotate(180deg) !important;
}

/* Accordion Body */
.wt-day-content {
    display: none;
    padding: 6px 22px 20px 22px;
    border-top: 1px solid #f1f5f9;
}

.wt-day-open .wt-day-content {
    display: block !important;
}

/* Shift Cards Container */
.wt-shift-list-wrap {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 12px;
    margin-bottom: 14px;
}

/* Individual Shift Card */
.wt-slot-row {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 16px 20px !important;
    background: #ffffff !important;
    border: 1px solid #e5edf8 !important;
    border-radius: 16px !important;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02) !important;
    margin-bottom: 0 !important;
}

.wt-slot-left {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}

.wt-slot-number {
    width: 30px !important;
    height: 30px !important;
    border-radius: 8px !important;
    background: #f1f6ff !important;
    color: #4338ca !important;
    font-weight: 700 !important;
    font-size: 13px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0;
}

.wt-slot-actions {
    display: flex !important;
    flex-direction: column !important;
    gap: 6px !important;
}

.wt-slot-action-btn {
    background: transparent;
    border: none;
    cursor: pointer;
    padding: 0;
    font-size: 13px;
    line-height: 1;
}

.wt-slot-action-btn:hover {
    opacity: 0.7;
}

.wt-slot-edit {
    color: #3b82f6;
}

.wt-slot-delete {
    color: #ef4444;
}

.wt-slot-time {
    font-size: 15px !important;
    font-weight: 700 !important;
    color: #1d4ed8 !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 10px !important;
    white-space: nowrap;
}

.wt-slot-time i {
    font-size: 12px !important;
    color: #2563eb !important;
}

.wt-slot-description {
    display: inline-flex !important;
    align-items: center !important;
    gap: 7px !important;
    color: #7e22ce !important;
    font-size: 14px !important;
    font-weight: 600 !important;
}

.wt-slot-description i {
    font-size: 13px !important;
    color: #7e22ce !important;
    transform: rotate(-45deg);
}

/* Right Shift Info */
.wt-slot-right-meta {
    text-align: right;
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.wt-slot-patients {
    font-size: 14px;
    font-weight: 600;
    color: #1e293b;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
}

.wt-slot-patients strong {
    font-size: 15px;
    font-weight: 700;
}

.wt-slot-duration {
    font-size: 13px;
    color: #475569;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
}

.wt-slot-duration strong {
    color: #0f172a;
    font-weight: 700;
}

/* Bottom + Add Shift Bar */
.wt-inline-add-slot {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 10px !important;
    width: 100% !important;
    padding: 12px !important;
    background: #f0fdf4 !important;
    border: 1px dashed #bbf7d0 !important;
    border-radius: 12px !important;
    color: #16a34a !important;
    font-size: 13.5px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    transition: background 0.2s ease;
}

.wt-inline-add-slot:hover {
    background: #dcfce7 !important;
}

.wt-inline-add-slot span.divider {
    color: #86efac;
}

/* Day Off Banner */
.wt-day-off-banner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #fffbeb;
    border: 1px solid #fef3c7;
    border-radius: 14px;
    padding: 16px 20px;
    margin-top: 10px;
}

.wt-day-off-left {
    display: flex;
    align-items: center;
    gap: 14px;
}

.wt-day-off-left i {
    font-size: 20px;
    color: #d97706;
}

.wt-day-off-left strong {
    display: block;
    color: #92400e;
    font-size: 15px;
}

.wt-day-off-left small {
    display: block;
    color: #b45309;
    margin-top: 2px;
}

.wt-remove-dayoff-btn {
    background: #ffffff;
    border: 1px solid #fde68a;
    border-radius: 10px;
    padding: 8px 16px;
    color: #92400e;
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.wt-remove-dayoff-btn:hover {
    background: #fef3c7;
}

/* Container for the badge and action buttons */
.wt-slot-leading-col {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
}

/* Number badge */
.wt-slot-number {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    background: #f5f3ff;
    color: #7c3aed;
    font-weight: 700;
    font-size: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Side-by-side buttons pill below the number */
.wt-slot-actions-capsule {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 3px 6px;
    border-radius: 12px;
    background: #f8fafc;
}

.wt-slot-action-btn {
    background: transparent;
    border: none;
    cursor: pointer;
    padding: 2px;
    font-size: 13px;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: opacity 0.2s ease, transform 0.15s ease;
}

.wt-slot-action-btn:hover {
    transform: scale(1.15);
}

.wt-slot-edit {
    color: #3b82f6;
}

.wt-slot-delete {
    color: #ef4444;
}

/* Container for the badge and action buttons */
.wt-slot-leading-col {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 7px;
    flex-shrink: 0;
}

/* Number badge (pale lavender rounded box) */
.wt-slot-number {
    width: 34px !important;
    height: 34px !important;
    border-radius: 10px !important;
    background: #f5f3ff !important;
    color: #7c3aed !important;
    font-weight: 700 !important;
    font-size: 13.5px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

/* Capsule pill for edit & delete buttons */
.wt-slot-actions-capsule {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 4px 8px;
    border-radius: 20px;
    background: #f1f5f9;
}

.wt-slot-action-btn {
    background: transparent !important;
    border: none !important;
    cursor: pointer;
    padding: 0 !important;
    font-size: 13px !important;
    line-height: 1 !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: opacity 0.2s ease, transform 0.15s ease;
}

.wt-slot-action-btn:hover {
    transform: scale(1.15);
}

.wt-slot-edit {
    color: #2563eb !important;
}

.wt-slot-delete {
    color: #ef4444 !important;
}

/* Timing text */
.wt-slot-time {
    font-size: 15.5px !important;
    font-weight: 700 !important;
    color: #1d4ed8 !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 10px !important;
    margin-left: 12px;
}

.wt-slot-time i {
    font-size: 13px !important;
    color: #2563eb !important;
}

/* Description Tag */
.wt-slot-description {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    color: #6b21a8 !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    margin-left: 40px;
}

.wt-slot-description i {
    font-size: 13px !important;
    color: #7c3aed !important;
    transform: rotate(-45deg);
}
</style>
<div class="wt-shell" id="weeklyTimingsPage">

    <!-- ======================================================
         HERO
    ======================================================= -->

    <div class="wt-hero">

        <div class="wt-hero-icon">
            <i class="fa-solid fa-calendar-days"></i>
        </div>

        <div class="wt-hero-content">

            <span class="wt-eyebrow">
                DOCTOR SCHEDULE
            </span>

            <h1>
                Weekly Timings
            </h1>

            <p>
                Create and manage your OPD schedule in a simple and organized way.
            </p>

        </div>

    </div>


    <!-- ======================================================
         CREATE SCHEDULE
    ======================================================= -->

    <section class="wt-card wt-setup-card" id="wtSetupCard">

        <div class="wt-card-heading">

            <div class="wt-heading-icon">
                <i class="fa-solid fa-hospital"></i>
            </div>

            <div>

                <h2>
                    Create OPD Schedule
                </h2>

                <p>
                    Select your hospital and enter the overall OPD booking timing.
                </p>

            </div>

        </div>


        <div class="wt-setup-grid">

            <!-- ==================================================
                HOSPITAL
            =================================================== -->

            <div class="wt-field wt-field-wide">

                <label for="wtHospitalSelect">
                    Hospital Name
                    <span>*</span>
                </label>

                <select id="wtHospitalSelect">

                    <option value="">
                        Select Hospital
                    </option>

                </select>

            </div>


            <!-- ==================================================
                OPD FROM
            =================================================== -->

            <div class="wt-field">

                <label for="wtOpdFrom">
                    Open/Allowed Booking Time From
                    <span>*</span>
                </label>

                <input
                    type="time"
                    id="wtOpdFrom"
                >

            </div>


            <!-- ==================================================
                OPD TO
            =================================================== -->

            <div class="wt-field">

                <label for="wtOpdTo">
                    Open/Allowed Booking Time To
                    <span>*</span>
                </label>

                <input
                    type="time"
                    id="wtOpdTo"
                >

            </div>


            <!-- ==================================================
                24 HOURS
            =================================================== -->

            <div class="wt-field wt-setup-option-field">

                <label>
                    OPD Booking Availability
                </label>

                <button
                    type="button"
                    class="wt-option-btn"
                    id="wt24HoursButton"
                >

                    <i class="fa-regular fa-clock"></i>

                    24 Hrs

                </button>

                <small class="wt-field-help">
                    Select this if OPD booking is available for 24 hours.
                </small>

            </div>


            <!-- ==================================================
                PATIENT ARRIVAL TIME
            =================================================== -->

            <div class="wt-field wt-patient-arrival-field">

                <label for="wtAdvanceMinutes">

                    Patient should come before OPD

                    <span>*</span>

                </label>

                <div class="wt-arrival-control">

                    <input
                        type="number"
                        id="wtAdvanceMinutes"
                        min="1"
                        max="20"
                        step="1"
                        value="1"
                        placeholder="Minutes"
                    >

                    <span class="wt-minutes-label">
                        minutes before
                    </span>

                    <button
                        type="button"
                        class="wt-option-btn"
                        id="wtRightTimeButton"
                    >

                        <i class="fa-solid fa-bullseye"></i>

                        Right Time

                    </button>

                </div>

                <small class="wt-field-help">
                    Enter 1 to 20 minutes, or select Right Time.
                </small>

            </div>

        </div>


        <div
            class="wt-alert"
            id="wtSetupMessage"
            hidden
        ></div>


        <div class="wt-setup-footer">

            <button
                type="button"
                class="wt-primary-btn"
                id="wtCreateScheduleButton"
            >

                <i class="fa-solid fa-plus"></i>

                Create Schedule

            </button>

        </div>

    </section>


    <!-- ======================================================
         SCHEDULE BUILDER
    ======================================================= -->

    <section
        class="wt-card wt-builder-card"
        id="wtBuilderCard"
        hidden
    >

        <!-- Builder Header -->

        <div class="wt-builder-header">

            <div>

                <div class="wt-section-label">
                    SCHEDULE BUILDER
                </div>

                <h2 id="wtBuilderHospital">
                    Hospital
                </h2>

                <div class="wt-opd-summary">

                    <span>
                        <i class="fa-regular fa-clock"></i>
                        OPD Booking Timing
                    </span>

                    <strong id="wtBuilderOpdTiming">
                        --
                    </strong>

                </div>

            </div>


            <button
                type="button"
                class="wt-outline-btn"
                id="wtBackToSetupButton"
            >

                <i class="fa-solid fa-arrow-left"></i>

                Change Details

            </button>

        </div>


        <!-- ==================================================
             ADD SLOT
        =================================================== -->

        <div class="wt-entry-panel">

            <div class="wt-entry-title">

                <div class="wt-entry-icon">
                    <i class="fa-solid fa-clock"></i>
                </div>

                <div>

                    <h3>
                        Add Time Shift
                    </h3>

                    <p>
                        Add up to 4 shift for each day according to the doctor's schedule.
                    </p>

                </div>

            </div>


            <div class="wt-entry-grid">

                <!-- DAY -->

                <div class="wt-field">

                    <label for="wtDaySelect">
                        Day
                        <span>*</span>
                    </label>

                    <select id="wtDaySelect">

                        <option value="">
                            Select Day
                        </option>

                    </select>

                </div>
<div class="wt-field wt-slot-field">

    <label for="wtSlotSelect">
        Shift
        <span>*</span>
    </label>
                    <select id="wtSlotSelect">
                        <option value="">Select Shift</option>
                        <option value="1">Shift 1</option>
                        <option value="2">Shift 2</option>
                        <option value="3">Shift 3</option>
                        <option value="4">Shift 4</option>
                    </select>
                </div>


                <!-- FROM -->

                <div class="wt-field">

                    <label for="wtSlotFrom">
                        From
                        <span>*</span>
                    </label>

                    <input
                        type="time"
                        id="wtSlotFrom"
                    >

                </div>


                <!-- TO -->

                <div class="wt-field">

                    <label for="wtSlotTo">
                        To
                        <span>*</span>
                    </label>

                    <input
                        type="time"
                        id="wtSlotTo"
                    >

                </div>

                <!-- PATIENT COUNT -->

                <div class="wt-field wt-patient-count-field">

                    <label for="wtPatientCount">
                        Number of Patients
                        <span>*</span>
                    </label>

                    <input
                        type="number"
                        id="wtPatientCount"
                        min="1"
                        step="1"
                        placeholder="Enter number of patients"
                    >

                    <!-- <small class="wt-field-help">
                        Enter the maximum number of patients for this shift.
                    </small> -->

                </div>

                <!-- TIME PER PATIENT -->

                <div class="wt-patient-duration-preview">

                    <div class="wt-patient-duration-icon">
                        <i class="fa-regular fa-clock"></i>
                    </div>

                    <div class="wt-patient-duration-info">

                        <span>
                            Time Per Patient
                        </span>

                        <strong id="wtPatientDurationPreview">
                            —
                        </strong>

                    </div>

                </div>


                <!-- DESCRIPTION -->

                <div class="wt-field">

                    <label for="wtDescriptionSelect">
                        Description
                        <span>*</span>
                    </label>

                    <select id="wtDescriptionSelect">

                        <option value="">
                            Select Description
                        </option>

                    </select>

                </div>


                <!-- DAY OFF -->

                <div class="wt-day-off-box">

                    <label class="wt-switch-label">

                        <input
                            type="checkbox"
                            id="wtDayOff"
                        >

                        <span class="wt-switch"></span>

                        <span class="wt-switch-text">

                            <strong>
                                Day Off
                            </strong>

                            <small>
                                Mark selected day as off
                            </small>

                        </span>

                    </label>

                </div>


                <!-- ADD -->

                <div class="wt-add-slot-wrap">

                    <button
                        type="button"
                        class="wt-add-btn"
                        id="wtAddSlotButton"
                    >

                        <i class="fa-solid fa-plus"></i>

                        Add shift

                    </button>

                </div>

            </div>


            <div
                class="wt-alert"
                id="wtEntryMessage"
                hidden
            ></div>

        </div>


        <!-- ==================================================
             DAYS / SLOTS
        =================================================== -->

        <div class="wt-schedule-area">

            <div class="wt-schedule-heading">

                <div>

                    <h3>
                        Weekly Schedule
                    </h3>

                    <p>
                        Your shifts are shown below for each day.
                    </p>

                </div>

                <div
                    class="wt-total-badge"
                    id="wtTotalSlotsBadge"
                >
                    0 Shifts
                </div>

            </div>


            <!-- Empty State -->

            <div
                class="wt-empty-state"
                id="wtScheduleEmpty"
            >

                <div class="wt-empty-icon">

                    <i class="fa-regular fa-calendar-plus"></i>

                </div>

                <h4>
                    No schedule added yet
                </h4>

                <p>
                    Select a day, enter the shift timing and click
                    <strong>Add Shift</strong>.
                </p>

            </div>


            <!-- Accordion -->

            <div
                class="wt-days-list"
                id="wtDaysList"
            ></div>

        </div>


        <!-- ==================================================
             BUILDER FOOTER
        =================================================== -->

        <div class="wt-builder-footer">

            <button
                type="button"
                class="wt-cancel-btn"
                id="wtCancelBuilderButton"
            >

                Cancel

            </button>


            <button
                type="button"
                class="wt-save-btn"
                id="wtSaveScheduleButton"
            >

                <i class="fa-solid fa-floppy-disk"></i>

                Save Schedule

            </button>

        </div>

    </section>


    <!-- ======================================================
         SAVED SCHEDULES
    ======================================================= -->

    <section class="wt-card wt-saved-section">

        <div class="wt-card-heading">

            <div class="wt-heading-icon wt-green-icon">
                <i class="fa-solid fa-list-check"></i>
            </div>

            <div>

                <h2>
                    Saved Schedules
                </h2>

                <p>
                    View, edit or delete previously created OPD schedules.
                </p>

            </div>

        </div>


        <div
            class="wt-saved-container"
            id="wtSavedSchedulesContainer"
        ></div>

    </section>


    <!-- ======================================================
         VIEW MODAL
    ======================================================= -->

    <div
        class="wt-modal"
        id="wtViewModal"
        hidden
    >

        <div class="wt-modal-overlay"></div>

        <div class="wt-modal-box">

            <button
                type="button"
                class="wt-modal-close"
                id="wtViewModalClose"
            >
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="wt-modal-header">

                <div class="wt-modal-icon">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>

                <div>

                    <h3 id="wtModalHospital">
                        Schedule
                    </h3>

                    <p id="wtModalOpd">
                        OPD Timing
                    </p>

                </div>

            </div>

            <div
                class="wt-modal-content"
                id="wtModalContent"
            ></div>

        </div>

    </div>

</div>