
<?php
/*
==========================================================
        DOCTOR SPECIALIZATION MANAGEMENT
==========================================================

FRONTEND RESPONSIBILITIES:

1. English specialization names come from backend.
2. English specialization names are READ-ONLY.
3. Doctor can enter Hindi specialization names.
4. Doctor can enter Regional Language names.
5. Doctor can update translations anytime.
6. Save button submits translations to backend.

BACKEND EXPECTATIONS:

GET:
../api/doctor/specializations.php

POST:
../api/doctor/specializations.php

The backend must return only the specializations
associated with the authenticated doctor.

The backend must validate specialization IDs and
save translations against the logged-in doctor.
==========================================================
*/
?>

<div class="specialization-section" id="specializationSection">

    <!-- PAGE INTRODUCTION -->
    <div class="specialization-intro">

        <div class="specialization-intro-icon">
            <i class="fa-solid fa-stethoscope"></i>
        </div>

        <div class="specialization-intro-content">

            <h2>Doctor Specializations</h2>

            <p>
                Add Hindi and regional language names for
                your assigned medical specializations.
            </p>

        </div>

    </div>


    <!-- INFORMATION NOTICE -->
    <div class="specialization-notice">

        <i class="fa-solid fa-circle-info"></i>

        <p>
            English specialization names are provided by
            the hospital management system and cannot be
            modified. You can add or update their Hindi
            and regional language names.
        </p>

    </div>


    <!-- SPECIALIZATION LIST -->
    <div class="specialization-card">

        <div class="specialization-card-header">

            <div>
                <h3>Specialization Details</h3>

                <p>
                    Enter the corresponding names in both languages.
                </p>
            </div>

            <span
                class="specialization-count"
                id="specializationCount"
            >
                0 Specializations
            </span>

        </div>


        <!-- DYNAMIC TABLE HEADER -->
        <div class="specialization-table-header">

            <div>English Specialization</div>

            <div>Hindi</div>

            <div>Regional Language</div>

        </div>


        <!-- DYNAMIC ROWS FROM BACKEND -->
        <div
            class="specialization-list"
            id="specializationList"
        >

            <div class="specialization-loading">

                <div class="specialization-spinner"></div>

                <span>
                    Loading specializations...
                </span>

            </div>

        </div>
        <!-- ======================================================
            ADDITIONAL SPECIALIZATION DESCRIPTIONS
            FRONTEND ONLY - NOT CONNECTED TO BACKEND
        ====================================================== -->

        <div class="specialization-description-section">

            <div class="specialization-description-heading">
                <h3>Additional Descriptions</h3>
                <p>
                    Add up to five descriptions in Hindi or your Regional Language.
                    Each description can contain a maximum of 100 characters.
                </p>
            </div>

            <div class="specialization-description-grid">

                <?php for ($i = 1; $i <= 5; $i++): ?>

                    <div class="specialization-description-field">

                        <div class="specialization-description-label">
                            <label for="specializationDescription<?= $i ?>">
                                Description <?= $i ?>
                            </label>

                            <span
                                class="specialization-char-count"
                                id="specializationDescriptionCount<?= $i ?>"
                            >0 / 100</span>
                        </div>

                        <textarea
                            id="specializationDescription<?= $i ?>"
                            class="specialization-description-input"
                            maxlength="100"
                            rows="3"
                            placeholder="Enter description in Hindi or Regional Language..."
                        ></textarea>

                    </div>

                <?php endfor; ?>

            </div>

        </div>

    </div>



        <!-- SAVE BUTTON -->
        <div class="specialization-footer">

            <p>
                <i class="fa-solid fa-lock"></i>

                <!-- English specialization names cannot be changed. -->
            </p>

            <button
                type="button"
                class="specialization-save-button"
                id="saveSpecializationBtn"
                disabled
            >

                <i class="fa-solid fa-floppy-disk"></i>

                <span>Save Changes</span>

            </button>

        </div>

        

    <!-- SUCCESS / ERROR NOTIFICATION -->
    <div
        class="specialization-toast"
        id="specializationToast"
        role="status"
        aria-live="polite"
    >

        <i
            class="fa-solid fa-circle-check"
            id="specializationToastIcon"
        ></i>

        <span id="specializationToastMessage">
            Changes saved successfully.
        </span>

    </div>

</div>
