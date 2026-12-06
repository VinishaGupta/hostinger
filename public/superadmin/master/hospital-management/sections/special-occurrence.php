<?php
/*
==========================================================
                SPECIAL OCCURRENCE
==========================================================

Used for one-time / special hospital visits.

Backend API:

GET
/api/hospital-management/my-hospitals

GET
/api/hospital-management/special-occurrences

POST
/api/hospital-management/special-occurrences

PUT
/api/hospital-management/special-occurrences/{id}

DELETE
/api/hospital-management/special-occurrences/{id}


Normalized occurrence structure:

{
    id,
    hospital_id,
    hospital_name,
    date,
    time,
    description,

    created_by_choice_id,
    created_by_role,
    created_at,

    deleted_by_choice_id,
    deleted_by_role,
    deleted_at,

    is_deleted,
    status
}

DELETE must be implemented as SOFT DELETE
on the backend.

Example:

is_deleted = 1
deleted_by_choice_id = logged-in Choice ID
deleted_at = current timestamp
status = deleted

==========================================================
*/
?>

<div class="hm-special-page" id="specialOccurrencePage">


    <!-- ==================================================
                    PAGE INTRO
    =================================================== -->

    <div class="hm-card hm-special-intro">

        <div class="hm-special-intro-icon">

            <i class="fa-solid fa-star"></i>

        </div>

        <div>

            <h2>
                Special Occurrence
            </h2>

            <p>
                Add a one-time OPD visit or special appointment
                outside your regular weekly schedule.
            </p>

        </div>

    </div>


    <!-- ==================================================
                    ADD OCCURRENCE
    =================================================== -->

    <div class="hm-card">


        <div class="hm-card-header">

            <div class="hm-card-title">

                <div class="hm-card-title-icon">

                    <i class="fa-solid fa-calendar-plus"></i>

                </div>

                <div>

                    <h2 id="specialFormTitle">
                        Add Special Occurrence
                    </h2>

                    <p>
                        Schedule a special visit for a specific date.
                    </p>

                </div>

            </div>

        </div>


        <!-- FORM MESSAGE -->

        <div
            id="specialFormMessage"
            class="hm-special-message"
            style="display:none;"
        ></div>


        <div class="hm-special-form">


            <!-- HOSPITAL -->

            <div class="hm-form-group">

                <label
                    class="hm-form-label"
                    for="specialHospital"
                >
                    Hospital
                </label>

                <select
                    class="hm-form-control"
                    id="specialHospital"
                >

                    <option value="">
                        Select hospital
                    </option>

                </select>

            </div>


            <!-- DATE -->

            <div class="hm-form-group">

                <label
                    class="hm-form-label"
                    for="specialDate"
                >
                    Date
                </label>

                <input
                    type="date"
                    class="hm-form-control"
                    id="specialDate"
                >

            </div>


            <!-- TIME -->

            <div class="hm-form-group">

                <label
                    class="hm-form-label"
                    for="specialTime"
                >
                    Time
                </label>

                <input
                    type="time"
                    class="hm-form-control"
                    id="specialTime"
                >

            </div>


            <!-- DESCRIPTION -->

            <div class="hm-form-group hm-special-description-group">

                <label
                    class="hm-form-label"
                    for="specialDescription"
                >
                    Description
                </label>

                <input
                    type="text"
                    class="hm-form-control"
                    id="specialDescription"
                    maxlength="255"
                    placeholder="Example: Special OPD visit"
                >

            </div>


        </div>


        <!-- FORM ACTIONS -->

        <div class="hm-table-actions">


            <button
                type="button"
                class="hm-button hm-button-secondary"
                id="clearSpecialButton"
            >

                <i class="fa-solid fa-rotate-left"></i>

                Clear

            </button>


            <button
                type="button"
                class="hm-button hm-button-primary"
                id="saveSpecialButton"
            >

                <i class="fa-solid fa-plus"></i>

                <span id="saveSpecialButtonText">
                    Add Occurrence
                </span>

            </button>


        </div>

    </div>


    <!-- ==================================================
                    OCCURRENCE LIST
    =================================================== -->

    <div class="hm-card">


        <div class="hm-card-header">

            <div class="hm-card-title">

                <div class="hm-card-title-icon">

                    <i class="fa-solid fa-list-check"></i>

                </div>

                <div>

                    <h2>
                        Scheduled Occurrences
                    </h2>

                    <p>
                        View and manage your current and upcoming
                        special visits.
                    </p>

                </div>

            </div>


            <div class="hm-special-count-box">

                <span>
                    Records
                </span>

                <strong id="specialOccurrenceCount">
                    0
                </strong>

            </div>

        </div>


        <!-- TABLE -->

        <div class="hm-table-wrapper hm-special-table-wrapper">

            <table class="hm-table hm-special-table">

                <thead>

                    <tr>

                        <th>
                            Date
                        </th>

                        <th>
                            Time
                        </th>

                        <th>
                            Hospital
                        </th>

                        <th>
                            Description
                        </th>

                        <th>
                            Added By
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


                <tbody id="specialOccurrencesTable">

                    <tr>

                        <td
                            colspan="8"
                            class="hm-table-empty"
                        >

                            <i class="fa-regular fa-calendar"></i>

                            <strong>
                                No special occurrences found
                            </strong>

                            <span>
                                Add a special occurrence using
                                the form above.
                            </span>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>


</div>


<!-- ======================================================
                DETAILS MODAL
======================================================= -->

<div
    class="hm-special-modal-overlay"
    id="specialModalOverlay"
    style="display:none;"
>

    <div
        class="hm-special-modal"
        id="specialDetailsModal"
    >


        <div class="hm-special-modal-header">

            <div>

                <span class="hm-special-modal-kicker">
                    OCCURRENCE DETAILS
                </span>

                <h3 id="specialModalTitle">
                    Special Occurrence
                </h3>

            </div>


            <button
                type="button"
                class="hm-special-modal-close"
                id="specialModalClose"
                aria-label="Close"
            >

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>


        <div
            class="hm-special-modal-content"
            id="specialModalContent"
        ></div>


    </div>

</div>