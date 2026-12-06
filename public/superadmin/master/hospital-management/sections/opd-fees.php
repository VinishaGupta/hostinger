<div class="hm-page opd-fees-page">

    <!-- ==========================================================
                        PAGE HEADER
    ========================================================== -->

    <div class="opd-fees-header">

        <div class="opd-fees-kicker">
            OPD FEES MANAGEMENT
        </div>
        <div> <p style="color: red;text-align: center;font-size: 24px;"><b>"Work in progress. Dont add any data until next instruction" </b></p><div>

        <h1 class="opd-fees-title">
            OPD Fees
        </h1>

        <p class="opd-fees-subtitle">
            Manage OPD fees for different patient and service
            categories for each registered hospital.
        </p>

    </div>


    <!-- ==========================================================
                        SELECT HOSPITAL
    ========================================================== -->

    <div class="hm-card opd-hospital-card">

        <div class="opd-card-header">

            <h2>
                Select Hospital
            </h2>

            <p>
                Select the hospital for which you want
                to manage OPD fees.
            </p>

        </div>


        <div class="opd-form-group">

            <label for="opdHospitalSelect">
                Hospital
            </label>

            <select
                id="opdHospitalSelect"
                class="hm-form-control"
            >

                <option value="">
                    Select Hospital
                </option>

            </select>

        </div>

    </div>


    <!-- ==========================================================
                        OPD FEES CARD
    ========================================================== -->

    <div
        id="opdFeesCard"
        class="hm-card opd-fees-card"
        style="display:none;"
    >

        <div class="opd-card-header">

            <h2>
                OPD Fee Details
            </h2>

            <p>
                Configure each OPD category separately.
                Click Edit to add or update its information.
            </p>

        </div>


        <!-- ======================================================
                            FEES TABLE
        ======================================================= -->

        <div class="opd-fees-table-wrapper">

            <table class="opd-fees-table">

                <thead>

                    <tr>

                        <th>
                            Sr. No.
                        </th>

                        <th>
                            OPD Category
                        </th>

                        <th>
                            Fee
                        </th>

                        <th>
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody id="opdFeesTableBody">

                </tbody>

            </table>

        </div>

    </div>


    <!-- ==========================================================
                    EDIT CATEGORY MODAL
    ========================================================== -->

    <div
        id="opdCategoryEditModal"
        class="opd-modal"
    >

        <div class="opd-modal-overlay"></div>


        <div class="opd-modal-box opd-category-modal-box">

            <!-- Modal Header -->

            <div class="opd-category-modal-header">

                <div>

                    <div class="opd-modal-kicker">
                        OPD FEE MANAGEMENT
                    </div>

                    <h3 id="opdCategoryModalTitle">
                        Edit OPD Fee
                    </h3>

                    <p id="opdCategoryModalDescription">
                        Update the information for this OPD category.
                    </p>

                </div>


                <button
                    type="button"
                    id="opdCategoryCloseButton"
                    class="opd-modal-close"
                    aria-label="Close"
                >

                    <i class="bi bi-x-lg"></i>

                </button>

            </div>


            <!-- Modal Body -->

            <div class="opd-category-modal-body">

                <!-- ==================================================
                            FEE
                =================================================== -->

                <div class="opd-modal-form-group">

                    <label for="opdCategoryFee">

                        Fee

                    </label>

                    <div class="opd-category-fee-wrapper">

                        <span>
                            ₹
                        </span>

                        <input
                            type="number"
                            id="opdCategoryFee"
                            class="hm-form-control"
                            min="0"
                            step="0.01"
                            placeholder="Enter fee"
                        >

                    </div>

                </div>


                <!-- ==================================================
                            APPLICABLE FROM
                =================================================== -->

                <div class="opd-modal-form-group">

                    <label for="opdCategoryApplicableFrom">

                        Fees Applicable From

                    </label>

                    <input
                        type="date"
                        id="opdCategoryApplicableFrom"
                        class="hm-form-control"
                    >

                </div>


                <!-- ==================================================
                            NEW PATIENT PERIOD
                =================================================== -->

                <div class="opd-modal-form-group">

                    <label for="opdCategoryNewPatientMonths">

                        New Patient Treatment Period

                    </label>

                    <div class="opd-month-wrapper">

                        <input
                            type="number"
                            id="opdCategoryNewPatientMonths"
                            class="hm-form-control"
                            min="0"
                            step="1"
                            placeholder="Enter number of months"
                        >

                        <span>
                            Months
                        </span>

                    </div>

                </div>


                <!-- ==================================================
                            DESCRIPTION
                =================================================== -->

                <div class="opd-modal-form-group">

                    <label for="opdCategoryDescription">

                        Description

                    </label>

                    <textarea
                        id="opdCategoryDescription"
                        class="hm-form-control opd-category-description"
                        rows="4"
                        placeholder="Enter description..."
                    ></textarea>

                </div>

            </div>


            <!-- Modal Footer -->

            <div class="opd-category-modal-footer">

                <button
                    type="button"
                    id="opdCategoryCancelButton"
                    class="opd-modal-cancel"
                >

                    Cancel

                </button>


                <button
                    type="button"
                    id="opdCategorySaveButton"
                    class="opd-modal-confirm"
                >

                    <i class="bi bi-check2"></i>

                    Save Information

                </button>

            </div>

        </div>

    </div>


    <!-- ==========================================================
                    CONFIRMATION MODAL
    ========================================================== -->

    <div
        id="opdFeesConfirmModal"
        class="opd-modal"
    >

        <div class="opd-modal-overlay"></div>


        <div class="opd-modal-box">

            <div class="opd-modal-icon">

                <i class="bi bi-info-circle"></i>

            </div>


            <div class="opd-modal-content">

                <h3>
                    Confirm Fee Change
                </h3>

                <p id="opdConfirmMessage">

                    Are you sure you want to save this
                    OPD fee information?

                </p>

            </div>


            <div class="opd-modal-actions">

                <button
                    type="button"
                    id="opdFeesCancelBtn"
                    class="opd-modal-cancel"
                >
                    Cancel
                </button>


                <button
                    type="button"
                    id="opdFeesContinueBtn"
                    class="opd-modal-confirm"
                >
                    Continue
                </button>

            </div>

        </div>

    </div>


    <!-- ==========================================================
                            TOAST
    ========================================================== -->

    <div
        id="opdFeesToast"
        class="opd-toast"
    >

        <i class="bi bi-check-circle-fill"></i>

        <span id="opdFeesToastText">
            OPD fee updated successfully.
        </span>

    </div>

</div>