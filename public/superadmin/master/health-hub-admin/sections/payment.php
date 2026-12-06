
<?php
/*
|--------------------------------------------------------------------------
| HEALTH HUB ADMIN - PAYMENT & WALLET
|--------------------------------------------------------------------------
| Backend-driven payment interface.
| All financial values are loaded through payment.js APIs.
|--------------------------------------------------------------------------
*/

$paymentInstructions = [
    "title" => "Payment & Wallet Instructions",
    "message" => "Welcome to Hospital Payment & Wallet Management.\n\n1. Add money to your wallet using the secure online payment gateway.\n2. Registration, Photo Bank and Early Renewal payments are deducted from your wallet.\n3. Verify the payable amount before confirming any payment.\n4. Keep your transaction ID for future reference.\n5. Wallet credits are updated only after successful payment verification."
];

$instructionJson = htmlspecialchars(
    json_encode($paymentInstructions, JSON_UNESCAPED_UNICODE),
    ENT_QUOTES,
    'UTF-8'
);
?>

<section
    id="paymentSection"
    class="payment-page"
    data-api-base="api/payment"
    data-instructions="<?php echo $instructionJson; ?>"
>

    <!-- PAGE HEADER -->
    <div class="payment-page-header">
        <div>
            <span class="payment-eyebrow">FINANCIAL MANAGEMENT</span>
            <h2>Payment & Wallet Management</h2>
            <p>Manage your hospital wallet, subscriptions and transactions.</p>
        </div>

        <span class="payment-secure-label">
            <i class="fa-solid fa-shield-halved"></i>
            Secure Payments
        </span>
    </div>

    <!-- WALLET -->
    <div class="payment-wallet-card">
        <div class="payment-wallet-content">

            <div class="payment-wallet-heading">
                <span>AVAILABLE WALLET BALANCE</span>
                <i class="fa-solid fa-wallet"></i>
            </div>

            <h1 id="paymentWalletBalance">Loading...</h1>

            <span class="payment-wallet-caption">
                Your balance for hospital services and renewals
            </span>

            <button type="button"
                    id="paymentAddMoneyBtn"
                    class="payment-add-money-btn">
                <i class="fa-solid fa-plus"></i>
                Add Money to Wallet
            </button>

        </div>

        <div class="payment-wallet-decoration">
            <i class="fa-solid fa-wallet"></i>
        </div>
    </div>

    <!-- WALLET TRANSACTIONS -->
    <div class="payment-wallet-shortcut">

        <div>
            <span class="payment-shortcut-icon">
                <i class="fa-solid fa-arrow-right-arrow-left"></i>
            </span>

            <div>
                <h3>Wallet Transactions</h3>
                <p>View all money credited to your wallet.</p>
            </div>
        </div>

        <button type="button"
                id="paymentWalletTransactionsBtn"
                class="payment-outline-btn">
            View Transactions
            <i class="fa-solid fa-arrow-right"></i>
        </button>

    </div>

    <!-- SERVICES -->
    <div class="payment-section-heading">
        <div>
            <span class="payment-eyebrow">HOSPITAL SERVICES</span>
            <h3>Payment Services</h3>
            <p>Select a service to view its payment details.</p>
        </div>
    </div>

    <div class="payment-service-grid">

        <!-- REGISTRATION -->
        <article class="payment-service-card registration-card">

            <div class="payment-service-top">
                <span class="payment-service-icon">
                    <i class="fa-solid fa-hospital"></i>
                </span>

                <span class="payment-service-status"
                      id="registrationStatus">
                    Loading
                </span>
            </div>

            <span class="payment-service-kicker">
                HOSPITAL SUBSCRIPTION
            </span>

            <h3>Registration Payment</h3>

            <p id="registrationCardMessage">
                Loading registration details...
            </p>

            <div class="payment-service-details">

                <div>
                    <span>Registration Year</span>
                    <strong id="registrationYearDisplay">—</strong>
                </div>

                <div>
                    <span>Registration Fees</span>
                    <strong id="registrationFeeDisplay">—</strong>
                </div>

                <div>
                    <span>Duration</span>
                    <strong id="registrationDurationDisplay">—</strong>
                </div>

            </div>

            <button type="button"
                    class="payment-service-btn"
                    id="registrationOpenBtn">
                View & Pay
                <i class="fa-solid fa-arrow-right"></i>
            </button>

        </article>

        <!-- PHOTO BANK -->
        <article class="payment-service-card photo-card">

            <div class="payment-service-top">
                <span class="payment-service-icon">
                    <i class="fa-solid fa-images"></i>
                </span>

                <span class="payment-service-status">
                    Photo Services
                </span>
            </div>

            <span class="payment-service-kicker">
                PROFILE PHOTO CAPACITY
            </span>

            <h3>Photo Bank Payment</h3>

            <p>Purchase photo capacity for your hospital profile.</p>

            <div class="payment-service-details">

                <div>
                    <span>Price Per Photo</span>
                    <strong id="photoPriceDisplay">—</strong>
                </div>

                <div>
                    <span>Available Photos</span>
                    <strong id="photoAvailableDisplay">—</strong>
                </div>

            </div>

            <button type="button"
                    class="payment-service-btn"
                    id="photoOpenBtn">
                View & Pay
                <i class="fa-solid fa-arrow-right"></i>
            </button>

        </article>

        <!-- EARLY RENEWAL -->
        <article class="payment-service-card renewal-card"
                 id="earlyRenewalCard"
                 >

            <div class="payment-service-top">
                <span class="payment-service-icon">
                    <i class="fa-solid fa-calendar-check"></i>
                </span>

                <span class="payment-service-status"
                      id="earlyRenewalStatus">
                    Eligible
                </span>
            </div>

            <span class="payment-service-kicker">
                UPCOMING SUBSCRIPTION
            </span>

            <h3>Early Renewal</h3>

            <p id="renewalCardMessage">
                Renew your registration or Photo Bank before expiry.
            </p>

            <div class="payment-service-details">

                <div>
                    <span>Next Registration Term</span>
                    <strong id="renewalNextTermDisplay">—</strong>
                </div>

                <div>
                    <span>Renewal Eligibility</span>
                    <strong id="renewalEligibilityDisplay">—</strong>
                </div>

                <div>
                    <span>Current Expiry</span>
                    <strong id="renewalExpiryDisplay">—</strong>
                </div>

            </div>

            <button type="button"
                    class="payment-service-btn"
                    id="renewalOpenBtn">
                View Renewal
                <i class="fa-solid fa-arrow-right"></i>
            </button>

        </article>

        </div>

    <!-- VIEW ALL TRANSACTIONS -->
    <!-- ALL PAYMENT TRANSACTIONS -->
    <div class="payment-all-transactions-section"
         style="
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:16px;
            width:100%;
            min-width:0;
            padding:14px 16px;
            margin-top:18px;
            background:#f7fafb;
            border:1px solid #dce9ee;
            border-radius:11px;
            box-sizing:border-box;
         ">

        <div class="payment-all-transactions-info"
             style="
                display:flex;
                align-items:center;
                gap:11px;
                min-width:0;
             ">

            <span class="payment-all-transactions-icon"
                  style="
                    display:grid;
                    place-items:center;
                    flex:0 0 38px;
                    width:38px;
                    height:38px;
                    color:#087f8c;
                    background:#e7f4f6;
                    border:1px solid #d5eaed;
                    border-radius:10px;
                    font-size:16px;
                  ">
                <i class="fa-solid fa-receipt"></i>
            </span>

            <div style="min-width:0;">
                <h3 style="
                    margin:0 0 3px;
                    color:#12364c;
                    font-size:12px;
                    font-weight:800;
                    line-height:1.4;
                ">All Payment Transactions</h3>

                <p style="
                    margin:0;
                    color:#718394;
                    font-size:10px;
                    line-height:1.5;
                ">
                    View your complete transaction history,
                    including wallet credits and all service payments.
                </p>
            </div>
        </div>

        <button type="button"
                id="paymentAllTransactionsBtn"
                class="payment-all-transactions-btn"
                style="
                    display:inline-flex;
                    align-items:center;
                    justify-content:center;
                    gap:8px;
                    flex:0 0 auto;
                    min-height:36px;
                    padding:0 14px;
                    color:#ffffff;
                    background:#087f8c;
                    border:1px solid #087f8c;
                    border-radius:8px;
                    font-family:inherit;
                    font-size:11px;
                    font-weight:800;
                    line-height:1.2;
                    white-space:nowrap;
                    cursor:pointer;
                    appearance:none;
                    -webkit-appearance:none;
                    box-sizing:border-box;
                ">

            <i class="fa-solid fa-list"></i>
            View All Transactions
            <i class="fa-solid fa-arrow-right"></i>

        </button>

    </div>

    <!-- SERVICE DETAILS MODAL -->
    <div class="payment-modal-overlay payment-service-overlay"
         id="paymentDetailPanel"
         role="dialog"
         aria-modal="true"
         aria-labelledby="paymentDetailTitle"
         hidden>

        <div class="payment-modal payment-service-modal">

            <div class="payment-detail-header">

                <div>
                    <span class="payment-eyebrow">PAYMENT DETAILS</span>
                    <h3 id="paymentDetailTitle">Payment Details</h3>
                    <p id="paymentDetailDescription"></p>
                </div>

                <button type="button"
                        id="paymentCloseDetail"
                        class="payment-close-btn"
                        aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>

            <!-- REGISTRATION -->
            <div id="registrationPaymentPanel" hidden>

                <div class="payment-term-banner">

                    <span class="payment-term-icon">
                        <i class="fa-solid fa-hospital-user"></i>
                    </span>

                    <div>
                        <small>REGISTRATION YEAR</small>
                        <strong id="registrationPopupYear">—</strong>
                    </div>

                </div>

                <div id="registrationCompletedMessage"
                     class="payment-completed-message"
                     hidden>

                    <i class="fa-solid fa-circle-check"></i>

                    <div>
                        <strong>Registration for this year is done.</strong>
                        <p>Your current registration is already completed. Please use Early Renewal for your next registration term.</p>
                    </div>

                </div>

                <div class="payment-breakdown">

                    <div>
                        <span>Registration Fees</span>
                        <strong id="registrationBaseAmount">—</strong>
                    </div>

                    <div>
                        <span>Subscription Duration</span>
                        <strong id="registrationPeriod">—</strong>
                    </div>

                    <div>
                        <span>GST</span>
                        <strong id="registrationGST">—</strong>
                    </div>

                    <div class="payment-total-row">
                        <span>Total Payable</span>
                        <strong id="registrationTotal">—</strong>
                    </div>

                </div>

                <button type="button"
                        id="registrationContinueBtn"
                        class="payment-primary-btn">
                    Continue to Payment
                </button>

                <div id="registrationRenewalHint"
                     class="payment-renewal-hint"
                     hidden>

                    <i class="fa-solid fa-calendar-check"></i>
                    Your next term can be renewed from the Early Renewal section.

                </div>

            </div>

            <!-- PHOTO BANK -->
            <div id="photoPaymentPanel" hidden>

                <div class="payment-photo-input">

                    <label for="photoQuantity">
                        Number of Photos
                    </label>

                    <input type="number"
                           id="photoQuantity"
                           min="1"
                           step="1"
                           value="1"
                           inputmode="numeric">

                    <small>
                        Enter the number of photos you want to purchase.
                    </small>

                </div>

                <div class="payment-breakdown">

                    <div>
                        <span>Price Per Photo</span>
                        <strong id="photoUnitPrice">—</strong>
                    </div>

                    <div>
                        <span>Photo Amount</span>
                        <strong id="photoBaseAmount">—</strong>
                    </div>

                    <div>
                        <span>GST</span>
                        <strong id="photoGST">—</strong>
                    </div>

                    <div>
                        <span>Subscription Duration</span>
                        <strong id="photoDuration">—</strong>
                    </div>

                    <div class="payment-total-row">
                        <span>Total Payable</span>
                        <strong id="photoTotal">—</strong>
                    </div>

                </div>

                <button type="button"
                        id="photoContinueBtn"
                        class="payment-primary-btn">
                    Continue to Payment
                </button>

            </div>

            <!-- EARLY RENEWAL -->
            <div id="renewalPaymentPanel" hidden>

                <div class="payment-term-banner renewal-term-banner">

                    <span class="payment-term-icon">
                        <i class="fa-solid fa-calendar-check"></i>
                    </span>

                    <div>
                        <small>NEXT RENEWAL TERM</small>
                        <strong id="renewalPopupNextTerm">—</strong>
                    </div>

                </div>

                <div class="payment-renewal-options">

                    <label for="renewalType">
                        Select Renewal Type
                    </label>

                    <select id="renewalType">
                        <option value="registration">
                            Registration Renewal
                        </option>

                        <option value="photo_bank">
                            Photo Bank Renewal
                        </option>
                    </select>

                </div>

                <div class="payment-breakdown">

                    <div>
                        <span>Renewal Fees</span>
                        <strong id="renewalBaseAmount">—</strong>
                    </div>

                    <div>
                        <span>Renewal Duration</span>
                        <strong id="renewalDuration">—</strong>
                    </div>

                    <div>
                        <span>GST</span>
                        <strong id="renewalGST">—</strong>
                    </div>

                    <div class="payment-total-row">
                        <span>Total Payable</span>
                        <strong id="renewalTotal">—</strong>
                    </div>

                </div>

                <button type="button"
                        id="renewalContinueBtn"
                        class="payment-primary-btn">
                    Continue to Payment
                </button>

            </div>

            <div class="payment-detail-footer">

                <button type="button"
                        id="paymentSectionTransactionsBtn"
                        class="payment-outline-btn">

                    <i class="fa-solid fa-clock-rotate-left"></i>
                    View Section Transactions

                </button>

            </div>

        </div>

    </div>

    <!-- INSTRUCTION MODAL -->
    <div class="payment-modal-overlay"
         id="paymentInstructionsModal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="paymentInstructionTitle"
         hidden>

        <div class="payment-modal payment-instruction-modal">

            <div class="payment-modal-icon instruction-icon">
                <i class="fa-solid fa-circle-info"></i>
            </div>

            <h3 id="paymentInstructionTitle">
                Payment Instructions
            </h3>

            <div id="paymentInstructionMessage"
                 class="payment-instruction-message"></div>

            <button type="button"
                    id="paymentInstructionOk"
                    class="payment-primary-btn">
                OK
            </button>

        </div>

    </div>

    <!-- ADD MONEY MODAL -->
    <div class="payment-modal-overlay"
         id="paymentTopupModal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="paymentTopupTitle"
         hidden>

        <div class="payment-modal">

            <button type="button"
                    class="payment-modal-close"
                    data-close-modal="paymentTopupModal"
                    aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="payment-modal-icon wallet-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>

            <h3 id="paymentTopupTitle">
                Add Money to Wallet
            </h3>

            <p>
                Enter the amount you want to add to your hospital wallet.
            </p>

            <label for="paymentTopupAmount">
                Amount (₹)
            </label>

            <input type="number"
                   id="paymentTopupAmount"
                   min="1"
                   step="0.01"
                   placeholder="Enter amount"
                   inputmode="decimal">

            <button type="button"
                    id="paymentTopupContinue"
                    class="payment-primary-btn">
                Continue Payment
            </button>

        </div>

    </div>

    <!-- CONFIRMATION MODAL -->
    <div class="payment-modal-overlay"
         id="paymentConfirmModal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="paymentConfirmTitle"
         hidden>

        <div class="payment-modal">

            <button type="button"
                    class="payment-modal-close"
                    data-close-modal="paymentConfirmModal"
                    aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="payment-modal-icon confirm-icon">
                <i class="fa-solid fa-receipt"></i>
            </div>

            <h3 id="paymentConfirmTitle">
                Confirm Your Payment
            </h3>

            <p id="paymentConfirmDescription">
                Please review the payment details before proceeding.
            </p>

            <div class="payment-confirm-summary">

                <div>
                    <span>Payment For</span>
                    <strong id="paymentConfirmService">—</strong>
                </div>

                <div>
                    <span>Amount</span>
                    <strong id="paymentConfirmAmount">—</strong>
                </div>

                <div>
                    <span>Wallet Balance After Payment</span>
                    <strong id="paymentConfirmBalance">—</strong>
                </div>

            </div>

            <div class="payment-confirm-actions">

                <button type="button"
                        id="paymentConfirmCancel"
                        class="payment-outline-btn">
                    Cancel
                </button>

                <button type="button"
                        id="paymentConfirmProceed"
                        class="payment-primary-btn">
                    Confirm & Pay
                </button>

            </div>

        </div>

    </div>

    <!-- TRANSACTION MODAL -->
    <div class="payment-modal-overlay"
         id="paymentTransactionsModal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="paymentTransactionsTitle"
         hidden>

        <div class="payment-modal payment-transactions-modal">

            <div class="payment-transactions-header">

                <div>
                    <span class="payment-eyebrow">
                        PAYMENT RECORDS
                    </span>

                    <h3 id="paymentTransactionsTitle">
                        Transaction History
                    </h3>

                    <p id="paymentTransactionsSubtitle">
                        Payment records
                    </p>
                </div>

                <button type="button"
                        class="payment-modal-close"
                        data-close-modal="paymentTransactionsModal"
                        aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>

            <div class="payment-table-wrapper">

                <table class="payment-transaction-table">

                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Transaction ID</th>
                        <th>Type</th>
                        <th>Photo Count</th>
                        <th>Credit</th>
                        <th>Debit</th>
                        <th>Available Balance</th>
                        <th>Status</th>
                    </tr>
                </thead>

                    <tbody id="paymentTransactionsBody">

                        <tr>
                            <td colspan="8"
                                class="payment-empty-cell">
                                No transactions available.
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <div class="payment-modal-bottom">

                <button type="button"
                        class="payment-outline-btn"
                        data-close-modal="paymentTransactionsModal">
                    Close
                </button>

            </div>

        </div>

    </div>

    <!-- FEEDBACK MODAL -->
    <div class="payment-modal-overlay"
         id="paymentFeedbackModal"
         role="alertdialog"
         aria-modal="true"
         hidden>

        <div class="payment-modal">

            <div class="payment-modal-icon"
                 id="paymentFeedbackIcon">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <h3 id="paymentFeedbackTitle">
                Payment Status
            </h3>

            <p id="paymentFeedbackMessage"></p>

            <button type="button"
                    id="paymentFeedbackOk"
                    class="payment-primary-btn">
                OK
            </button>

        </div>

    </div>

</section>
