<?php
// photo-bank.php
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photo Bank</title>

    <!-- COMMON CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/cards.css">
    <link rel="stylesheet" href="assets/css/responsive.css">

    <!-- PHOTO BANK CSS -->
    <link rel="stylesheet" href="assets/css/photo-bank.css?v=1">
    <style>
        .charged-month-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
}

.charged-month-field {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.charged-month-field label {
    font-weight: 600;
}

@media (max-width: 600px) {
    .charged-month-row {
        grid-template-columns: 1fr;
    }
}

/* =========================================
           PHOTO BANK CHARGING LAYOUT (FORCED OVERRIDE)
        ========================================= */
        .photo-card .photo-top-row {
            width: 100% !important;
            display: grid !important;
            grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
            gap: 18px !important;
            align-items: end !important;
            margin-bottom: 24px !important;
        }

        .photo-card .photo-top-row .charge-field {
            width: 100% !important;
            min-width: 0 !important;
            margin: 0 !important;
        }

        .photo-card .photo-top-row .charge-field label {
            display: block !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            color: #0f172a !important;
            margin-bottom: 8px !important;
            white-space: nowrap !important;
        }

        .photo-card .sub-label {
            font-size: 12px !important;
            font-weight: 500 !important;
            color: #475569 !important;
        }

        .photo-card .charged-duration-section {
            width: 100% !important;
            display: block !important;
        }

        .photo-card .group-main-label {
            display: block !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            color: #0f172a !important;
            margin-bottom: 12px !important;
        }

        .photo-card .charged-month-row {
            width: 75% !important;
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 18px !important;
        }

        .photo-card .charged-month-field {
            display: flex !important;
            flex-direction: column !important;
            gap: 8px !important;
            min-width: 0 !important;
        }

        .photo-card .charged-month-field label {
            font-size: 13px !important;
            font-weight: 700 !important;
            color: #1e293b !important;
            margin: 0 !important;
        }

        @media (max-width: 992px) {
            .photo-card .photo-top-row {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            }

            .photo-card .charged-month-row {
                width: 100% !important;
            }
        }

        @media (max-width: 600px) {
            .photo-card .photo-top-row,
            .photo-card .charged-month-row {
                grid-template-columns: 1fr !important;
            }
        }
        
/* =========================================
   SINGLE-LINE REGISTRATION & RENEWAL ROW
========================================= */
.registration-card .reg-single-line {
    width: 100% !important;
    display: grid !important;
    grid-template-columns: minmax(0, 1.1fr) minmax(65px, 0.55fr) minmax(0, 1fr) minmax(0, 2.15fr) !important;
    gap: 14px !important;
    align-items: end !important;
}

.registration-card .duration-inline-group {
    display: flex !important;
    flex-direction: column !important;
}

.registration-card .group-top-label {
    display: block !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    color: #0f172a !important;
    margin-bottom: 6px !important;
}

.registration-card .duration-sub-grid {
    display: grid !important;
    grid-template-columns: 0.85fr 0.85fr 1.1fr !important;
    gap: 10px !important;
    align-items: end !important;
}

.registration-card .sub-field {
    display: flex !important;
    flex-direction: column !important;
    min-width: 0 !important;
}

.registration-card .sub-field-label {
    font-size: 12px !important;
    font-weight: 600 !important;
    color: #475569 !important;
    margin-bottom: 5px !important;
    line-height: 1.2 !important;
}

.registration-card .sub-field .form-control {
    padding: 0 10px !important;
    font-size: 14px !important;
}

@media (max-width: 1100px) {
    .registration-card .reg-single-line {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    }

    .registration-card .duration-inline-group {
        grid-column: 1 / -1 !important;
    }
}

@media (max-width: 600px) {
    .registration-card .reg-single-line,
    .registration-card .duration-sub-grid {
        grid-template-columns: 1fr !important;
    }
}
    </style>
</head>

<body>

<div class="photo-bank-container">

    <!-- BACK BUTTON -->
    <div class="back-section">
        <a href="index.php" class="back-btn">← Back</a>
    </div>

    <!-- PAGE HEADER -->
    <div class="page-header">
        <h1>Fees Structure</h1>
        <p>Manage OPD, Registration, Photo, Duration and Rates</p>
    </div>

    <!-- MAIN VERTICAL CONTAINER -->
    <div class="photo-bank-grid">

<!-- =====================================
1. REGISTRATION CARD
====================================== -->
<div class="section-card registration-card">

    <!-- HEADER -->
    <div class="section-title">
        <div class="section-icon">📝</div>
        <div class="section-title-content">
            <h2>Hospital Registration / Health Hub Admin Registration</h2>
            <p>Registration and renewal charges</p>
        </div>
    </div>

    <!-- REGISTRATION CHARGE ROW (ALL IN ONE LINE) -->
    <div class="registration-charge-row reg-single-line">
        <div class="charge-field">
            <label for="registrationFees">Registration Fees</label>
            <div class="input-wrapper">
                <span class="input-prefix">₹</span>
                <input type="number" id="registrationFees" class="form-control with-prefix" placeholder="0" min="0" step="0.01">
            </div>
        </div>

        <div class="charge-field">
            <label for="registrationGstPercentage">GST %</label>
            <div class="input-wrapper">
                <input type="number" id="registrationGstPercentage" class="form-control" placeholder="18" min="0" max="100" step="0.01">
            </div>
        </div>

        <div class="charge-field">
            <label for="registrationTotal">Total</label>
            <div class="input-wrapper">
                <span class="input-prefix">₹</span>
                <input type="text" id="registrationTotal" class="form-control with-prefix total-input" placeholder="0.00" readonly>
            </div>
        </div>

        <!-- INLINE DURATION GROUP -->
        <div class="charge-field duration-inline-group">
            <label class="group-top-label">Registration Duration</label>
            <div class="duration-sub-grid">
                <div class="sub-field">
                    <span class="sub-field-label">From</span>
                    <input type="text" id="registrationFrom" class="form-control readonly-bg" value="1 Jan" readonly>
                </div>
                <div class="sub-field">
                    <span class="sub-field-label">To</span>
                    <input type="text" id="registrationTo" class="form-control readonly-bg" value="31 Dec" readonly>
                </div>
                <div class="sub-field">
                    <span class="sub-field-label">Duration</span>
                    <input type="text" id="registrationDuration" class="form-control readonly-bg" value="12 Months" readonly>
                </div>
            </div>
        </div>
    </div>

    <!-- RENEWAL CHARGE ROW (ALL IN ONE LINE) -->
    <div class="registration-charge-row renewal-charge-row reg-single-line">
        <div class="charge-field">
            <label for="renewalFees">Renewal Fees</label>
            <div class="input-wrapper">
                <span class="input-prefix">₹</span>
                <input type="number" id="renewalFees" class="form-control with-prefix" placeholder="0" min="0" step="0.01">
            </div>
        </div>

        <div class="charge-field">
            <label for="renewalGstPercentage">GST %</label>
            <div class="input-wrapper">
                <input type="number" id="renewalGstPercentage" class="form-control" placeholder="9" min="0" max="100" step="0.01">
            </div>
        </div>

        <div class="charge-field">
            <label for="renewalTotal">Total</label>
            <div class="input-wrapper">
                <span class="input-prefix">₹</span>
                <input type="text" id="renewalTotal" class="form-control with-prefix total-input" placeholder="0.00" readonly>
            </div>
        </div>

        <!-- INLINE DURATION GROUP -->
        <div class="charge-field duration-inline-group">
            <label class="group-top-label">Renewal Duration</label>
            <div class="duration-sub-grid">
                <div class="sub-field">
                    <span class="sub-field-label">From</span>
                    <input type="text" id="renewalFrom" class="form-control readonly-bg" value="1 Jan" readonly>
                </div>
                <div class="sub-field">
                    <span class="sub-field-label">To</span>
                    <input type="text" id="renewalTo" class="form-control readonly-bg" value="31 Dec" readonly>
                </div>
                <div class="sub-field">
                    <span class="sub-field-label">Duration</span>
                    <input type="text" id="renewalDuration" class="form-control readonly-bg" value="12 Months" readonly>
                </div>
            </div>
        </div>
    </div>

    <!-- SAVE REGISTRATION -->
    <div class="button-area">
        <button type="button" class="btn btn-save" id="saveRegistrationButton">
            Save Registration
        </button>
    </div>

    <div id="registrationSaveMessage" class="save-message"></div>

</div>
<!-- =====================================
1B. DOCTOR / HOSPITAL MANAGEMENT ADMIN CARD
====================================== -->
<div class="section-card registration-card">

    <!-- HEADER -->
    <div class="section-title">
        <div class="section-icon">📝</div>
        <div class="section-title-content">
            <h2>Doctor / Hospital Management Admin</h2>
            <p>Registration and renewal charges</p>
        </div>
    </div>

    <!-- REGISTRATION CHARGE ROW -->
    <div class="registration-charge-row">
        <div class="charge-field">
            <label for="docRegistrationFees">Registration Fees</label>
            <div class="input-wrapper">
                <span class="input-prefix">₹</span>
                <input type="number" id="docRegistrationFees" class="form-control with-prefix" placeholder="0" min="0" step="0.01">
            </div>
        </div>

        <div class="charge-field">
            <label for="docRegistrationGstPercentage">GST %</label>
            <div class="input-wrapper">
                <input type="number" id="docRegistrationGstPercentage" class="form-control" placeholder="18" min="0" max="100" step="0.01">
            </div>
        </div>

        <div class="charge-field">
            <label for="docRegistrationTotal">Total</label>
            <div class="input-wrapper">
                <span class="input-prefix">₹</span>
                <input type="text" id="docRegistrationTotal" class="form-control with-prefix total-input" placeholder="0.00" readonly>
            </div>
        </div>

        <div class="charge-field">
            <label for="docRegistrationDuration">Registration Duration</label>
            <div class="input-wrapper">
                <input type="number" id="docRegistrationDuration" class="form-control with-suffix" placeholder="Enter months" min="1" step="1">
                <span class="input-suffix">months</span>
            </div>
        </div>
    </div>

    <!-- RENEWAL CHARGE ROW -->
    <div class="registration-charge-row renewal-charge-row">
        <div class="charge-field">
            <label for="docRenewalFees">Renewal Fees</label>
            <div class="input-wrapper">
                <span class="input-prefix">₹</span>
                <input type="number" id="docRenewalFees" class="form-control with-prefix" placeholder="0" min="0" step="0.01">
            </div>
        </div>

        <div class="charge-field">
            <label for="docRenewalGstPercentage">GST %</label>
            <div class="input-wrapper">
                <input type="number" id="docRenewalGstPercentage" class="form-control" placeholder="9" min="0" max="100" step="0.01">
            </div>
        </div>

        <div class="charge-field">
            <label for="docRenewalTotal">Total</label>
            <div class="input-wrapper">
                <span class="input-prefix">₹</span>
                <input type="text" id="docRenewalTotal" class="form-control with-prefix total-input" placeholder="0.00" readonly>
            </div>
        </div>

        <div class="charge-field">
            <label for="docRenewalDuration">Renewal Duration</label>
            <div class="input-wrapper">
                <input type="number" id="docRenewalDuration" class="form-control with-suffix" placeholder="Enter months" min="1" step="1">
                <span class="input-suffix">months</span>
            </div>
        </div>
    </div>

    <!-- SAVE REGISTRATION -->
    <div class="button-area">
        <button type="button" class="btn btn-save" id="saveDocRegistrationButton">
            Save Registration
        </button>
    </div>

    <div id="docRegistrationSaveMessage" class="save-message"></div>

</div>
<!-- =====================================
             2. OPD CARD
        ====================================== -->
        <div class="section-card opd-card">

            <!-- HEADER -->
            <div class="section-title">
                <div class="section-icon">🏥</div>
                <div class="section-title-content">
                    <h2>OPD</h2>
                    <p>OPD serving charges</p>
                </div>
            </div>

            <!-- OPD ROW (Charges | GST % | Total) IN ONE LINE -->
            <div class="opd-charge-row">
                <div class="charge-field">
                    <label for="opdServingCharges">OPD Serving Charges</label>
                    <div class="input-wrapper">
                        <span class="input-prefix">₹</span>
                        <input type="number" id="opdServingCharges" class="form-control with-prefix" placeholder="0" min="0" step="0.01">
                    </div>
                </div>

                <div class="charge-field">
                    <label for="opdGstPercentage">GST %</label>
                    <div class="input-wrapper">
                        <input type="number" id="opdGstPercentage" class="form-control" placeholder="18" min="0" max="100" step="0.01">
                    </div>
                </div>

                <div class="charge-field">
                    <label for="opdTotal">Total</label>
                    <div class="input-wrapper">
                        <span class="input-prefix">₹</span>
                        <input type="text" id="opdTotal" class="form-control with-prefix total-input" placeholder="0.00" readonly>
                    </div>
                </div>
            </div>

            <div class="info-box">
                Enter the amount charged for OPD serving.
            </div>

            <div class="button-area">
                <button type="button" class="btn btn-save" id="saveOpdButton">
                    Save OPD
                </button>
            </div>

            <div id="opdSaveMessage" class="save-message"></div>

        </div>

<!-- =====================================
3. PHOTO CHARGING CARD
====================================== -->
<div class="section-card photo-card">

    <!-- HEADER -->
    <div class="section-title">
        <div class="section-icon">🖼️</div>
        <div class="section-title-content">
            <h2>Photo Bank Charging</h2>
            <p>Photo purchasing and GST</p>
        </div>
    </div>

    <!-- TOP 4-COLUMN ROW -->
    <div class="photo-top-row">

        <div class="charge-field">
            <label for="freeRegPhotos">Free Registration Photos</label>
            <div class="input-wrapper">
                <input type="number" id="freeRegPhotos" class="form-control" placeholder="Enter No. of Free Photos" min="0" step="1">
            </div>
        </div>

        <div class="charge-field">
            <label for="chargedPhotoRate">Charged photo rate <span class="sub-label">per photo</span></label>
            <div class="input-wrapper">
                <span class="input-prefix">₹</span>
                <input type="number" id="chargedPhotoRate" class="form-control with-prefix" placeholder="0" min="0" step="0.01">
            </div>
        </div>

        <div class="charge-field">
            <label for="gstPercentage">GST Serving Charges %</label>
            <div class="input-wrapper">
                <input type="number" id="gstPercentage" class="form-control with-suffix" placeholder="18" min="0" max="100" step="0.01">
                <span class="input-suffix">%</span>
            </div>
        </div>

        <div class="charge-field">
            <label for="gstAmount">GST Total Amount <span class="sub-label">per photo</span></label>
            <div class="input-wrapper">
                <span class="input-prefix">₹</span>
                <input type="text" id="gstAmount" class="form-control with-prefix readonly-bg total-input" placeholder="0.00" readonly>
            </div>
        </div>

    </div>

    <!-- BOTTOM DURATION ROW -->
    <div class="charged-duration-section">
        <label class="group-main-label">Charged Photo Month / Duration</label>

        <div class="charged-month-row">
            <div class="charged-month-field">
                <label for="chargedPhotoFrom">From</label>
                <input type="text" id="chargedPhotoFrom" class="form-control readonly-bg" value="1 Jan" readonly>
            </div>

            <div class="charged-month-field">
                <label for="chargedPhotoTo">To</label>
                <input type="text" id="chargedPhotoTo" class="form-control readonly-bg" value="31 Dec" readonly>
            </div>

            <div class="charged-month-field">
                <label for="chargedPhotoDuration">Duration</label>
                <input
                    type="text"
                    id="chargedPhotoDuration"
                    class="form-control readonly-bg"
                    value="12 Months"
                    readonly
                >
            </div>
        </div>
    </div>

    <!-- SAVE BUTTON (RIGHT ALIGNED) -->
    <div class="button-area">
        <button type="button" class="btn btn-save" id="savePhotoChargingButton">
            Save Photo Charging
        </button>
    </div>

    <div id="photoChargingSaveMessage" class="save-message"></div>

</div>
        <!-- =====================================
             4. SUMMARY CARD
        ====================================== -->
        <!--<div class="section-card summary-card">-->

        <!--    <div class="section-title">-->
        <!--        <div class="section-icon">💰</div>-->
        <!--        <div class="section-title-content">-->
        <!--            <h2>Hospital Registration Charges</h2>-->
        <!--            <p>Current configured charges</p>-->
        <!--        </div>-->
        <!--    </div>-->

        <!--    <div class="table-wrapper">-->
        <!--        <table class="data-table">-->
        <!--            <thead>-->
        <!--                <tr>-->
        <!--                    <th>Charge</th>-->
        <!--                    <th>Amount</th>-->
        <!--                    <th>Duration</th>-->
        <!--                </tr>-->
        <!--            </thead>-->
        <!--            <tbody>-->
                        <!-- REGISTRATION -->
        <!--                <tr>-->
        <!--                    <td>Registration</td>-->
        <!--                    <td class="amount-cell">₹<span id="summaryRegistration">0.00</span></td>-->
        <!--                    <td class="duration-cell">-->
        <!--                        <span class="duration-label">Registration Duration:</span>-->
        <!--                        <span id="summaryRegistrationDuration" class="duration-value">—</span>-->
        <!--                        <span id="registrationMonthText" class="duration-value"></span>-->
        <!--                    </td>-->
        <!--                </tr>-->

                        <!-- RENEWAL -->
        <!--                <tr>-->
        <!--                    <td>Renewal</td>-->
        <!--                    <td class="amount-cell">₹<span id="summaryRenewal">0.00</span></td>-->
        <!--                    <td class="duration-cell">-->
        <!--                        <span class="duration-label">Renewal Duration:</span>-->
        <!--                        <span id="summaryRenewalDuration" class="duration-value">—</span>-->
        <!--                        <span id="renewalMonthText" class="duration-value"></span>-->
        <!--                    </td>-->
        <!--                </tr>-->

                        <!-- PHOTO REGISTRATION -->
        <!--                <tr>-->
        <!--                    <td>Photo Charging Registration</td>-->
        <!--                    <td class="amount-cell">—</td>-->
        <!--                    <td class="duration-cell">-->
        <!--                        <span class="duration-label">Photo Charging Registration Duration:</span>-->
        <!--                        <span id="summaryPhotoRegistrationDuration" class="duration-value">—</span>-->
        <!--                        <span id="photoRegistrationMonthText" class="duration-value"></span>-->
        <!--                    </td>-->
        <!--                </tr>-->

                        <!-- PHOTO RENEWAL -->
        <!--                <tr>-->
        <!--                    <td>Photo Charging Renewal</td>-->
        <!--                    <td class="amount-cell">—</td>-->
        <!--                    <td class="duration-cell">-->
        <!--                        <span class="duration-label">Photo Charging Renewal Duration:</span>-->
        <!--                        <span id="summaryPhotoRenewalDuration" class="duration-value">—</span>-->
        <!--                        <span id="photoRenewalMonthText" class="duration-value"></span>-->
        <!--                    </td>-->
        <!--                </tr>-->

                        <!-- OPD -->
        <!--                <tr>-->
        <!--                    <td>OPD Serving Charges</td>-->
        <!--                    <td class="amount-cell">₹<span id="summaryOpd">0.00</span></td>-->
        <!--                    <td>—</td>-->
        <!--                </tr>-->

                        <!-- PHOTO -->
        <!--                <tr>-->
        <!--                    <td>Photo Purchasing</td>-->
        <!--                    <td class="amount-cell">₹<span id="summaryPhoto">0.00</span></td>-->
        <!--                    <td>—</td>-->
        <!--                </tr>-->

                        <!-- GST -->
        <!--                <tr>-->
        <!--                    <td>GST</td>-->
        <!--                    <td class="amount-cell">-->
        <!--                        <span id="summaryGstPercent">0</span>% GST = ₹<span id="summaryGst">0.00</span>-->
        <!--                    </td>-->
        <!--                    <td>—</td>-->
        <!--                </tr>-->

                        <!-- TOTAL -->
        <!--                <tr class="total-row">-->
        <!--                    <td>Total Photo Charge</td>-->
        <!--                    <td>₹<span id="summaryTotal">0.00</span></td>-->
        <!--                    <td>—</td>-->
        <!--                </tr>-->
        <!--            </tbody>-->
        <!--        </table>-->
        <!--    </div>-->

        <!--</div>-->

    </div>

</div>

<!-- PHOTO BANK JS -->
<script src="assets/js/photo-bank.js?v=7"></script>

</body>
</html>