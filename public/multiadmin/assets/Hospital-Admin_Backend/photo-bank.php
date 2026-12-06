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
                    <h2>Registration</h2>
                    <p>Registration and renewal charges</p>
                </div>
            </div>

            <!-- REGISTRATION CHARGE ROW -->
            <div class="registration-charge-row">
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

                <div class="charge-field">
                    <label for="registrationDuration">Registration Duration</label>
                    <div class="input-wrapper">
                        <input type="number" id="registrationDuration" class="form-control with-suffix" placeholder="Enter months" min="1" step="1">
                        <span class="input-suffix">months</span>
                    </div>
                </div>
            </div>

            <!-- RENEWAL CHARGE ROW -->
            <div class="registration-charge-row renewal-charge-row">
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

                <div class="charge-field">
                    <label for="renewalDuration">Renewal Duration</label>
                    <div class="input-wrapper">
                        <input type="number" id="renewalDuration" class="form-control with-suffix" placeholder="Enter months" min="1" step="1">
                        <span class="input-suffix">months</span>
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
                    <h2>Photo Charging</h2>
                    <p>Photo purchasing and GST</p>
                </div>
            </div>

            <!-- PHOTO REGISTRATION DURATION -->
            <div class="form-group">
                <label for="photoRegistrationDuration">Photo Charging Registration Duration</label>
                <div class="input-wrapper">
                    <input type="number" id="photoRegistrationDuration" class="form-control with-suffix" placeholder="Enter months" min="1" step="1">
                    <span class="input-suffix">months</span>
                </div>
            </div>

            <!-- PHOTO RENEWAL DURATION -->
            <div class="form-group">
                <label for="photoRenewalDuration">Photo Charging Renewal Duration</label>
                <div class="input-wrapper">
                    <input type="number" id="photoRenewalDuration" class="form-control with-suffix" placeholder="Enter months" min="1" step="1">
                    <span class="input-suffix">months</span>
                </div>
            </div>

            <!-- PHOTO PURCHASING -->
            <div class="form-group">
                <label for="photoPurchasing">Photo Purchasing</label>
                <div class="input-wrapper">
                    <span class="input-prefix">₹</span>
                    <input type="number" id="photoPurchasing" class="form-control with-prefix" placeholder="0" min="0" step="0.01">
                </div>
            </div>

            <!-- GST PERCENTAGE -->
            <div class="form-group">
                <label for="gstPercentage">GST Serving Charges</label>
                <div class="input-wrapper">
                    <input type="number" id="gstPercentage" class="form-control with-suffix" placeholder="0" min="0" max="100" step="0.01">
                    <span class="input-suffix">%</span>
                </div>
            </div>

            <!-- GST AMOUNT -->
            <div class="form-group">
                <label for="gstAmount">GST Amount</label>
                <div class="input-wrapper">
                    <span class="input-prefix">₹</span>
                    <input type="text" id="gstAmount" class="form-control with-prefix" placeholder="0.00" readonly>
                </div>
            </div>

            <!-- TOTAL -->
            <div class="form-group">
                <label for="photoTotal">Total Photo Charge</label>
                <div class="input-wrapper">
                    <span class="input-prefix">₹</span>
                    <input type="text" id="photoTotal" class="form-control with-prefix" placeholder="0.00" readonly>
                </div>
            </div>

            <!-- CALCULATION BOX -->
            <div class="calculation-box">
                <div class="calculation-row">
                    <span>Photo Price</span>
                    <strong>₹<span id="calcPhotoPrice">0.00</span></strong>
                </div>

                <div class="calculation-row">
                    <span>GST (<span id="calcGstPercent">0</span>%)</span>
                    <strong>₹<span id="calcGstAmount">0.00</span></strong>
                </div>

                <div class="calculation-row calculation-total">
                    <span>Total</span>
                    <strong>₹<span id="calcTotal">0.00</span></strong>
                </div>
            </div>

            <!-- SAVE BUTTON -->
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
        <div class="section-card summary-card">

            <div class="section-title">
                <div class="section-icon">💰</div>
                <div class="section-title-content">
                    <h2>Hospital Registration Charges</h2>
                    <p>Current configured charges</p>
                </div>
            </div>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Charge</th>
                            <th>Amount</th>
                            <th>Duration</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- REGISTRATION -->
                        <tr>
                            <td>Registration</td>
                            <td class="amount-cell">₹<span id="summaryRegistration">0.00</span></td>
                            <td class="duration-cell">
                                <span class="duration-label">Registration Duration:</span>
                                <span id="summaryRegistrationDuration" class="duration-value">—</span>
                                <span id="registrationMonthText" class="duration-value"></span>
                            </td>
                        </tr>

                        <!-- RENEWAL -->
                        <tr>
                            <td>Renewal</td>
                            <td class="amount-cell">₹<span id="summaryRenewal">0.00</span></td>
                            <td class="duration-cell">
                                <span class="duration-label">Renewal Duration:</span>
                                <span id="summaryRenewalDuration" class="duration-value">—</span>
                                <span id="renewalMonthText" class="duration-value"></span>
                            </td>
                        </tr>

                        <!-- PHOTO REGISTRATION -->
                        <tr>
                            <td>Photo Charging Registration</td>
                            <td class="amount-cell">—</td>
                            <td class="duration-cell">
                                <span class="duration-label">Photo Charging Registration Duration:</span>
                                <span id="summaryPhotoRegistrationDuration" class="duration-value">—</span>
                                <span id="photoRegistrationMonthText" class="duration-value"></span>
                            </td>
                        </tr>

                        <!-- PHOTO RENEWAL -->
                        <tr>
                            <td>Photo Charging Renewal</td>
                            <td class="amount-cell">—</td>
                            <td class="duration-cell">
                                <span class="duration-label">Photo Charging Renewal Duration:</span>
                                <span id="summaryPhotoRenewalDuration" class="duration-value">—</span>
                                <span id="photoRenewalMonthText" class="duration-value"></span>
                            </td>
                        </tr>

                        <!-- OPD -->
                        <tr>
                            <td>OPD Serving Charges</td>
                            <td class="amount-cell">₹<span id="summaryOpd">0.00</span></td>
                            <td>—</td>
                        </tr>

                        <!-- PHOTO -->
                        <tr>
                            <td>Photo Purchasing</td>
                            <td class="amount-cell">₹<span id="summaryPhoto">0.00</span></td>
                            <td>—</td>
                        </tr>

                        <!-- GST -->
                        <tr>
                            <td>GST</td>
                            <td class="amount-cell">
                                <span id="summaryGstPercent">0</span>% GST = ₹<span id="summaryGst">0.00</span>
                            </td>
                            <td>—</td>
                        </tr>

                        <!-- TOTAL -->
                        <tr class="total-row">
                            <td>Total Photo Charge</td>
                            <td>₹<span id="summaryTotal">0.00</span></td>
                            <td>—</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>

    </div>

</div>

<!-- PHOTO BANK JS -->
<script src="assets/js/photo-bank.js?v=1"></script>

</body>
</html>