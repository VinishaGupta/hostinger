
/* ==========================================================
   HEALTH HUB ADMIN - PAYMENT & WALLET MANAGEMENT

   DEMO MODE:
   All wallet balances, prices, GST, durations, renewal fees,
   totals and transactions use frontend demo data.

   No backend API or Razorpay calls are made in demo mode.

   IMPORTANT:
   When backend APIs are ready, set PAYMENT_DEMO_MODE = false.
========================================================== */

const PAYMENT_DEMO_MODE = false;
// Razorpay Key ID is returned by the secure PHP order API. Never put the Key Secret here.
const PAYMENT_RAZORPAY_KEY = "rzp_test_U2oAOBy4DNVwox";

let paymentState = {
    balance: 0,

    registrationQuote: null,
    photoQuote: null,
    renewalQuote: null,
    renewalEligibility: null,

    currentService: "",
    currentAmount: 0,
    currentQuote: null,

    transactions: [],
    currentTransactionFilter: "all",

    currentTopupOrder: null,
    registrationCompleted: false
};

let paymentRequestSequence = 0;
// Keep Early Renewal hidden after payment in demo mode,
// including after refreshing the page.
let paymentRenewalHiddenAfterPayment =
    PAYMENT_DEMO_MODE &&
    localStorage.getItem("healthHubEarlyRenewalHidden") === "true";


/* ==========================================================
   COMMON HELPERS
========================================================== */

function paymentElement(id) {
    return document.getElementById(id);
}


function paymentMoney(value) {
    const amount = Number(value);

    if (!Number.isFinite(amount)) {
        return "—";
    }

    return new Intl.NumberFormat("en-IN", {
        style: "currency",
        currency: "INR",
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(amount);
}


function paymentText(value, fallback = "—") {
    return value === null ||
        value === undefined ||
        value === ""
        ? fallback
        : String(value);
}


function paymentSetText(id, value) {
    const element = paymentElement(id);

    if (element) {
        element.textContent = paymentText(value);
    }
}


function paymentShow(id) {
    const element = paymentElement(id);

    if (element) {
        element.hidden = false;
    }
}


function paymentHide(id) {
    const element = paymentElement(id);

    if (element) {
        element.hidden = true;
    }
}


function paymentOpenModal(id) {
    const modal = paymentElement(id);

    if (!modal) return;

    modal.hidden = false;

    document.body.classList.add("payment-modal-open");
}


function paymentCloseModal(id) {
    const modal = paymentElement(id);

    if (!modal) return;

    modal.hidden = true;

    const openModal = document.querySelector(
        "#paymentSection .payment-modal-overlay:not([hidden])"
    );

    if (!openModal) {
        document.body.classList.remove("payment-modal-open");
    }
}


function paymentFormatDuration(months) {
    const value = Number(months);

    if (!Number.isFinite(value) || value <= 0) {
        return "—";
    }

    if (value === 12) return "1 Year";
    if (value === 24) return "2 Years";
    if (value === 36) return "3 Years";

    return value + " Months";
}


function paymentGetApiUrl(endpoint) {
    const section = paymentElement("paymentSection");

    const base = section?.dataset.apiBase || "../api/payment";

    return base.replace(/\/+$/, "") + "/" + endpoint;
}


function paymentNotify(title, message, success = true) {
    paymentSetText("paymentFeedbackTitle", title);
    paymentSetText("paymentFeedbackMessage", message);

    const icon = paymentElement("paymentFeedbackIcon");

    if (icon) {
        icon.className = "payment-modal-icon";

        icon.innerHTML = success
            ? '<i class="fa-solid fa-circle-check"></i>'
            : '<i class="fa-solid fa-circle-exclamation"></i>';
    }

    paymentOpenModal("paymentFeedbackModal");
}


async function paymentApi(endpoint, options = {}) {
    const response = await fetch(paymentGetApiUrl(endpoint), {
        method: options.method || "GET",

        headers: {
            "Content-Type": "application/json",
            ...(options.headers || {})
        },

        credentials: "same-origin",

        body: options.body
            ? JSON.stringify(options.body)
            : undefined
    });

    let result;

    try {
        result = await response.json();
    } catch {
        throw new Error(
            "The server returned an invalid response."
        );
    }

    if (!response.ok || result.success === false) {
        throw new Error(
            result.message || "Unable to complete request."
        );
    }

    return result;
}


function paymentGetData(result) {
    return result?.data ?? result;
}


/* ==========================================================
   FRONTEND DEMO DATA
   No API or backend required.
========================================================== */

const PAYMENT_DEMO_DATA = {
    balance: 25000,

    registration: {
        quote_id: "DEMO-REG-2026",
        registration_fee: 5000,
        duration_months: 12,
        gst_amount: 0,
        total_amount: 5000,
        registration_year: 2026,
        status: "Due",
        registration_completed: false
    },

    photo: {
        price_per_photo: 10,
        available_photos: 50,
        duration_months: 12,
        gst_rate: 18
    },

    renewal: {
        eligible: true,
        days_before_expiry: 90,
        next_term: "2027 - 2028",

        registration: {
            eligible: true,
            expiry_date: "2027-02-28"
        },

        photo_bank: {
            eligible: true,
            expiry_date: "2027-02-28"
        }
    },

    renewalQuotes: {
        registration: {
            quote_id: "DEMO-RENEW-REG-2027",
            renewal_fee: 5000,
            duration_months: 12,
            gst_amount: 0,
            total_amount: 5000,
            eligible: true,
            next_term: "2027 - 2028"
        },

        photo_bank: {
            quote_id: "DEMO-RENEW-PHOTO-2027",
            renewal_fee: 1000,
            duration_months: 12,
            gst_amount: 180,
            total_amount: 1180,
            eligible: true,
            next_term: "2027 - 2028"
        }
    },

    transactions: [
    {
        date: "2026-10-20",
        transaction_id: "TXN-DEMO-1001",
        type: "Wallet Top-up",
        credit: 10000,
        debit: 0,
        available_balance: 25000,
        status: "Success"
    },

    {
        date: "2026-10-18",
        transaction_id: "TXN-DEMO-1002",
        type: "Registration",
        credit: 0,
        debit: 5000,
        available_balance: 15000,
        status: "Success"
    },

    {
        date: "2026-10-12",
        transaction_id: "TXN-DEMO-1003",
        type: "Photo Bank",
        photo_count: 50,
        credit: 0,
        debit: 590,
        available_balance: 20000,
        status: "Success"
    },

    {
        date: "2026-10-05",
        transaction_id: "TXN-DEMO-1004",
        type: "Wallet Top-up",
        credit: 15000,
        debit: 0,
        available_balance: 20590,
        status: "Success"
    }
]
};


/* ==========================================================
   DEMO HELPERS
========================================================== */

function paymentGetDemoRegistrationQuote() {
    return {
        ...PAYMENT_DEMO_DATA.registration,
        registration_completed:
            paymentState.registrationCompleted
    };
}


function paymentGetDemoPhotoQuote(quantity = 1) {
    const count = Math.max(1, Number(quantity) || 1);

    const base = PAYMENT_DEMO_DATA.photo.price_per_photo * count;
    const gst = base * PAYMENT_DEMO_DATA.photo.gst_rate / 100;

    return {
        quote_id: "DEMO-PHOTO-" + count,
        photo_count: count,
        price_per_photo: PAYMENT_DEMO_DATA.photo.price_per_photo,
        available_photos: PAYMENT_DEMO_DATA.photo.available_photos,
        duration_months: PAYMENT_DEMO_DATA.photo.duration_months,
        base_amount: base,
        gst_amount: gst,
        total_amount: base + gst
    };
}


function paymentGetDemoRenewalQuote(type) {
    return {
        ...(PAYMENT_DEMO_DATA.renewalQuotes[type] || {})
    };
}



function paymentAddDemoTransaction(
    type,
    credit,
    debit,
    photoCount = null
) {
    const transaction = {
        date: new Date().toISOString().slice(0, 10),

        transaction_id: "TXN-DEMO-" + Date.now(),

        type: type,

        photo_count:
            String(type).toLowerCase().includes("photo")
                ? Number(photoCount || 0)
                : null,

        credit: Number(credit || 0),

        debit: Number(debit || 0),

        // Store the wallet balance AFTER this transaction.
        available_balance: Number(PAYMENT_DEMO_DATA.balance),

        status: "Success"
    };

    PAYMENT_DEMO_DATA.transactions.unshift(transaction);

    return transaction;
}



function paymentGetDemoTransactions(filter = "all") {
    const records = PAYMENT_DEMO_DATA.transactions;

    if (filter === "all") {
        return [...records];
    }

    const filterMap = {
        wallet: ["Wallet Top-up"],
        registration: ["Registration"],
        photo_bank: ["Photo Bank"],
        early_renewal: [
            "Registration Renewal",
            "Photo Bank Renewal"
        ]
    };

    const allowedTypes = filterMap[filter];

    if (!allowedTypes) {
        return [...records];
    }

    return records.filter(transaction =>
        allowedTypes.includes(transaction.type)
    );
}


function paymentSetButtonLoading(
    button,
    loading,
    loadingText = "Please wait..."
) {
    if (!button) return;

    if (loading) {
        if (!button.dataset.originalText) {
            button.dataset.originalText = button.innerHTML;
        }

        button.innerHTML = loadingText;
        button.disabled = true;

    } else {
        button.innerHTML =
            button.dataset.originalText || button.innerHTML;

        button.disabled = false;

        delete button.dataset.originalText;
    }
}


function paymentFormatDate(value) {
    if (!value) return "—";

    const date = new Date(value + "T00:00:00");

    if (Number.isNaN(date.getTime())) {
        return String(value);
    }

    return date.toLocaleDateString("en-IN", {
        day: "2-digit",
        month: "short",
        year: "numeric"
    });
}

function paymentFormatTransactionDate(value) {
    if (!value) return "—";

    const raw = String(value).trim();

    const iso = raw.includes("T")
        ? raw
        : raw.replace(" ", "T");

    const hasTimezone =
        /(?:Z|[+-]\d{2}:\d{2})$/i.test(iso);

    const date = new Date(
        hasTimezone ? iso : iso + "+05:30"
    );

    if (Number.isNaN(date.getTime())) {
        return raw;
    }

    return date.toLocaleString("en-IN", {
        timeZone: "Asia/Kolkata",
        day: "2-digit",
        month: "short",
        year: "numeric",
        hour: "2-digit",
        minute: "2-digit",
        second: "2-digit",
        hour12: false
    });
}

function paymentIsRegistrationCompleted(data) {
    if (!data) return false;

    if (
        data.registration_completed === true ||
        data.is_registered === true ||
        data.is_paid === true ||
        data.is_completed === true
    ) {
        return true;
    }

    const status = String(data.status || "").toLowerCase();

    return [
        "paid",
        "completed",
        "registered",
        "active",
        "success"
    ].includes(status);
}


function paymentGetRegistrationYear(data) {
    return paymentText(
        data?.registration_year ||
        data?.subscription_year ||
        data?.current_registration_year
    );
}


function paymentGetNextTerm(data) {
    const registration = data?.registration || {};

    const term =
        registration.next_term ||
        data?.next_term ||
        data?.next_registration_term;

    if (term) return String(term);

    const year =
        registration.next_registration_year ||
        data?.next_registration_year;

    if (year) return String(year);

    const start =
        registration.next_period_start ||
        data?.next_period_start;

    const end =
        registration.next_period_end ||
        data?.next_period_end;

    if (start && end) {
        return paymentFormatDate(start) +
            " - " +
            paymentFormatDate(end);
    }

    return "—";
}


/* ==========================================================
   WALLET
========================================================== */

async function loadPaymentWallet() {
    if (PAYMENT_DEMO_MODE) {
        paymentState.balance = PAYMENT_DEMO_DATA.balance;
        renderPaymentWallet();
        return true;
    }

    try {
        const result = await paymentApi(
            "wallet/get_balance.php"
        );

        const data = paymentGetData(result);

        if (data.balance === undefined || data.balance === null) {
            throw new Error("Wallet balance was not provided by the server.");
        }

        const balance = Number(data.balance);

        if (!Number.isFinite(balance)) {
            throw new Error("Invalid wallet balance received.");
        }

        paymentState.balance = balance;
        renderPaymentWallet();

        return true;

    } catch (error) {
        console.error("Wallet balance:", error);
        paymentSetText("paymentWalletBalance", "Unavailable");
        return false;
    }
}


function renderPaymentWallet() {
    paymentSetText(
        "paymentWalletBalance",
        paymentMoney(paymentState.balance)
    );
}


/* ==========================================================
   PAYMENT INSTRUCTIONS
========================================================== */

function initializePaymentInstructions() {
    const section = paymentElement("paymentSection");

    if (!section) return;

    let config = {};

    try {
        config = JSON.parse(
            section.dataset.instructions || "{}"
        );
    } catch (error) {
        console.error(
            "Payment instruction configuration:",
            error
        );
    }

    paymentSetText(
        "paymentInstructionTitle",
        config.title || "Payment Instructions"
    );

    paymentSetText(
        "paymentInstructionMessage",
        config.message ||
        "Please review the payment instructions before continuing."
    );

    paymentOpenModal("paymentInstructionsModal");
}


/* ==========================================================
   REGISTRATION QUOTE
========================================================== */

async function loadRegistrationQuote() {
    const button = paymentElement("registrationContinueBtn");

    try {
        let data;

        if (PAYMENT_DEMO_MODE) {
            data = paymentGetDemoRegistrationQuote();
        } else {
            const result = await paymentApi(
                "registration/get_quote.php"
            );

            data = paymentGetData(result);
        }

        if (
            !data ||
            data.registration_fee === undefined ||
            data.total_amount === undefined
        ) {
            throw new Error("Registration quote is incomplete.");
        }

        paymentState.registrationQuote = data;

        const completed = paymentIsRegistrationCompleted(data);

        paymentState.registrationCompleted = completed;

        const year = paymentGetRegistrationYear(data);

        paymentSetText("registrationYearDisplay", year);
        paymentSetText("registrationPopupYear", year);

        paymentSetText(
            "registrationFeeDisplay",
            paymentMoney(data.registration_fee)
        );

        paymentSetText(
            "registrationDurationDisplay",
            paymentFormatDuration(data.duration_months)
        );

        paymentSetText(
            "registrationBaseAmount",
            paymentMoney(data.registration_fee)
        );

        paymentSetText(
            "registrationPeriod",
            paymentFormatDuration(data.duration_months)
        );

        paymentSetText(
            "registrationGST",
            paymentMoney(data.gst_amount)
        );

        paymentSetText(
            "registrationTotal",
            paymentMoney(data.total_amount)
        );

        paymentSetText(
            "registrationStatus",
            completed ? "Completed" : (data.status || "Due")
        );

        paymentSetText(
            "registrationCardMessage",
            completed
                ? "Registration for this year is done. Visit Early Renewal for your next term."
                : "Complete your hospital registration and subscription payment."
        );

        const openButton = paymentElement("registrationOpenBtn");

        if (openButton) {
            openButton.innerHTML = completed
                ? 'View Registration <i class="fa-solid fa-arrow-right"></i>'
                : 'View & Pay <i class="fa-solid fa-arrow-right"></i>';
        }

        if (completed) {
            paymentShow("registrationCompletedMessage");
            paymentShow("registrationRenewalHint");
        } else {
            paymentHide("registrationCompletedMessage");
            paymentHide("registrationRenewalHint");
        }

        if (button) {
            button.hidden = completed;
            button.disabled = false;
        }

        return data;

    } catch (error) {
        console.error("Registration quote:", error);

        paymentState.registrationQuote = null;

        paymentSetText("registrationStatus", "Unavailable");
        paymentSetText("registrationFeeDisplay", "Unavailable");
        paymentSetText("registrationDurationDisplay", "—");
        paymentSetText("registrationCardMessage", "Unable to load registration details.");

        // if (button) button.disabled = true;

        return null;
    }
}


/* ==========================================================
   PHOTO BANK QUOTE
========================================================== */

async function loadPhotoQuote(quantity = 1) {
    const requestId = ++paymentRequestSequence;

    paymentState.photoQuote = null;

    try {
        let data;

        if (PAYMENT_DEMO_MODE) {
            data = paymentGetDemoPhotoQuote(quantity);
        } else {
            const result = await paymentApi(
                "photo-bank/get_quote.php?photo_count=" +
                encodeURIComponent(quantity)
            );

            data = paymentGetData(result);
        }

        if (requestId !== paymentRequestSequence) {
            return null;
        }

        if (
            !data ||
            data.price_per_photo === undefined ||
            data.total_amount === undefined ||
            data.photo_count === undefined
        ) {
            throw new Error("Photo Bank quote is incomplete.");
        }

        paymentState.photoQuote = data;

        paymentSetText("photoPriceDisplay", paymentMoney(data.price_per_photo));
        paymentSetText("photoAvailableDisplay", paymentText(data.available_photos));
        paymentSetText("photoUnitPrice", paymentMoney(data.price_per_photo));
        paymentSetText("photoBaseAmount", paymentMoney(data.base_amount));
        paymentSetText("photoGST", paymentMoney(data.gst_amount));
        paymentSetText("photoDuration", paymentFormatDuration(data.duration_months));
        paymentSetText("photoTotal", paymentMoney(data.total_amount));

        return data;

    } catch (error) {
        console.error("Photo quote:", error);

        if (requestId === paymentRequestSequence) {
            paymentState.photoQuote = null;

            paymentSetText("photoPriceDisplay", "Unavailable");
            paymentSetText("photoAvailableDisplay", "—");
            paymentSetText("photoUnitPrice", "—");
            paymentSetText("photoBaseAmount", "—");
            paymentSetText("photoGST", "—");
            paymentSetText("photoDuration", "—");
            paymentSetText("photoTotal", "—");
        }

        return null;
    }
}


function paymentHideRenewalForCurrentTerm() {
    paymentRenewalHiddenAfterPayment = true;

    // Prevent other buttons from treating renewal as available.
    paymentState.renewalEligibility = null;

    // Hide the complete Early Renewal card.
    paymentHide("earlyRenewalCard");

    // Persist the state in frontend demo mode.
    if (PAYMENT_DEMO_MODE) {
        localStorage.setItem(
            "healthHubEarlyRenewalHidden",
            "true"
        );
    }
}
/* ==========================================================
   EARLY RENEWAL ELIGIBILITY
========================================================== */


async function loadEarlyRenewalEligibility() {
    try {
        let data;

        if (PAYMENT_DEMO_MODE) {
            data = PAYMENT_DEMO_DATA.renewal;
        } else {
            const result = await paymentApi(
                "early-renewal/get_eligibility.php"
            );

            data = paymentGetData(result);
        }

        if (!data) {
            throw new Error("Renewal eligibility was not provided.");
        }

        // Keep renewal hidden after a successful renewal payment.
        // Backend access for the next term must be granted separately.
        if (paymentRenewalHiddenAfterPayment) {
            paymentState.renewalEligibility = null;
            paymentHide("earlyRenewalCard");
            return null;
        }

        paymentState.renewalEligibility = data;

        if (data.eligible !== true) {
            paymentHide("earlyRenewalCard");
            return null;
        }

        const registrationEligible =
            data.registration?.eligible === true;

        const photoEligible =
            data.photo_bank?.eligible === true;

        if (!registrationEligible && !photoEligible) {
            paymentHide("earlyRenewalCard");
            return data;
        }

        paymentShow("earlyRenewalCard");

        const nextTerm = paymentGetNextTerm(data);

        paymentSetText("renewalNextTermDisplay", nextTerm);
        paymentSetText("renewalPopupNextTerm", nextTerm);
        paymentSetText("renewalEligibilityDisplay", "Available");

        paymentSetText(
            "renewalExpiryDisplay",
            paymentFormatDate(
                data.registration?.expiry_date ||
                data.photo_bank?.expiry_date
            )
        );

        paymentSetText("earlyRenewalStatus", "Eligible");

        paymentSetText(
            "renewalCardMessage",
            "Your hospital has an eligible service for early renewal."
        );

        paymentUpdateRenewalOptions();

        return data;

    } catch (error) {
        console.error("Early renewal eligibility:", error);

        paymentState.renewalEligibility = null;
        paymentHide("earlyRenewalCard");

        return null;
    }
}


function paymentUpdateRenewalOptions() {
    const data = paymentState.renewalEligibility;
    const select = paymentElement("renewalType");

    if (!data || !select) return;

    const registrationAllowed =
        data.registration?.eligible === true;

    const photoAllowed =
        data.photo_bank?.eligible === true;

    const registrationOption = select.querySelector(
        'option[value="registration"]'
    );

    const photoOption = select.querySelector(
        'option[value="photo_bank"]'
    );

    if (registrationOption) {
        registrationOption.disabled = !registrationAllowed;
    }

    if (photoOption) {
        photoOption.disabled = !photoAllowed;
    }

    if (!registrationAllowed && photoAllowed) {
        select.value = "photo_bank";
    } else {
        select.value = "registration";
    }
}


/* ==========================================================
   EARLY RENEWAL QUOTE
========================================================== */

async function loadRenewalQuote(type) {
    paymentState.renewalQuote = null;

    paymentSetText("renewalBaseAmount", "Loading...");
    paymentSetText("renewalDuration", "Loading...");
    paymentSetText("renewalGST", "Loading...");
    paymentSetText("renewalTotal", "Loading...");

    try {
        let data;

        if (PAYMENT_DEMO_MODE) {
            data = paymentGetDemoRenewalQuote(type);
        } else {
            const result = await paymentApi(
                "early-renewal/get_quote.php?type=" +
                encodeURIComponent(type)
            );

            data = paymentGetData(result);
        }

        if (
            !data ||
            data.eligible === false ||
            data.renewal_fee === undefined ||
            data.total_amount === undefined
        ) {
            throw new Error("This renewal quote is currently unavailable.");
        }

        paymentState.renewalQuote = data;

        paymentSetText("renewalBaseAmount", paymentMoney(data.renewal_fee));
        paymentSetText("renewalDuration", paymentFormatDuration(data.duration_months));
        paymentSetText("renewalGST", paymentMoney(data.gst_amount));
        paymentSetText("renewalTotal", paymentMoney(data.total_amount));

        const term = data.next_term ||
            paymentGetNextTerm(paymentState.renewalEligibility);

        paymentSetText("renewalPopupNextTerm", term);

        return data;

    } catch (error) {
        paymentState.renewalQuote = null;

        console.error("Renewal quote:", error);

        paymentSetText("renewalBaseAmount", "Unavailable");
        paymentSetText("renewalDuration", "—");
        paymentSetText("renewalGST", "—");
        paymentSetText("renewalTotal", "—");

        paymentNotify(
            "Renewal Unavailable",
            error.message || "Unable to load renewal details.",
            false
        );

        return null;
    }
}


/* ==========================================================
   OPEN SERVICE POPUPS
========================================================== */

function paymentOpenService(service) {

    if (
        service === "renewal" &&
        paymentRenewalHiddenAfterPayment
    ) {
        return;
    }

    paymentState.currentService = service;

    paymentHide("registrationPaymentPanel");
    paymentHide("photoPaymentPanel");
    paymentHide("renewalPaymentPanel");

    const config = {
        registration: {
            title: "Registration Payment",
            description: "Review your hospital registration and subscription details.",
            target: "registrationPaymentPanel"
        },

        photo: {
            title: "Photo Bank Payment",
            description: "Choose your photo quantity and review the payable amount.",
            target: "photoPaymentPanel"
        },

        renewal: {
            title: "Early Renewal",
            description: "Renew an eligible service before its expiry.",
            target: "renewalPaymentPanel"
        }
    };

    const selected = config[service];

    if (!selected) return;

    paymentSetText(
        "paymentDetailTitle",
        selected.title
    );

    paymentSetText(
        "paymentDetailDescription",
        selected.description
    );

    paymentShow(selected.target);

    paymentOpenModal("paymentDetailPanel");

    if (service === "registration") {
        if (paymentState.registrationCompleted) {
            paymentShow("registrationCompletedMessage");
            paymentHide("registrationContinueBtn");
            paymentShow("registrationRenewalHint");
        } else {
            paymentHide("registrationCompletedMessage");
            paymentHide("registrationRenewalHint");
            paymentShow("registrationContinueBtn");
        }

        const button = paymentElement("registrationContinueBtn");

        if (button) button.disabled = false;

        loadRegistrationQuote();
    }

    if (service === "photo") {
        const input = paymentElement("photoQuantity");

        const quantity = Math.max(
            1,
            Number(input?.value || 1)
        );

        loadPhotoQuote(quantity);
    }

    if (service === "renewal") {
        const type =
            paymentElement("renewalType")?.value ||
            "registration";

        loadRenewalQuote(type);
    }
}


/* ==========================================================
   PAYMENT CONFIRMATION
========================================================== */

function paymentPrepareConfirmation(service, quote) {
    if (
        !quote ||
        !Number.isFinite(Number(quote.total_amount))
    ) {
        paymentNotify(
            "Amount Unavailable",
            "The payable amount is not available. Please refresh the quote and try again.",
            false
        );

        return;
    }

    const amount = Number(quote.total_amount);

    if (amount <= 0) {
        paymentNotify(
            "Invalid Amount",
            "Please check the payment amount.",
            false
        );

        return;
    }

    paymentState.currentService = service;
    paymentState.currentAmount = amount;
    paymentState.currentQuote = quote;

    const newBalance =
        paymentState.balance - amount;

    paymentSetText(
        "paymentConfirmService",
        service
    );

    paymentSetText(
        "paymentConfirmAmount",
        paymentMoney(amount)
    );

    paymentSetText(
        "paymentConfirmBalance",
        paymentMoney(newBalance)
    );

    const proceed =
        paymentElement("paymentConfirmProceed");

    if (newBalance < 0) {
        paymentSetText(
            "paymentConfirmDescription",
            "Your wallet balance is insufficient. Please add money before proceeding."
        );

        proceed.disabled = true;
        proceed.textContent = "Insufficient Balance";

    } else {
        paymentSetText(
            "paymentConfirmDescription",
            "Please verify the amount and confirm your wallet payment."
        );

        proceed.disabled = false;
        proceed.textContent = "Confirm & Pay";
    }

    paymentOpenModal("paymentConfirmModal");
}


/* ==========================================================
   WALLET DEDUCTION
========================================================== */

async function paymentProcessWalletDeduction() {
    const button =
        paymentElement("paymentConfirmProceed");

    const service = paymentState.currentService;
    const quote = paymentState.currentQuote;

    if (!quote || !service) return;

    if (paymentState.currentAmount > paymentState.balance) {
        paymentNotify(
            "Insufficient Wallet Balance",
            "Please add money to your wallet before making this payment.",
            false
        );

        return;
    }

    paymentSetButtonLoading(
        button,
        true,
        "Processing..."
    );

    try {

        /* --------------------------------------------------
           DEMO MODE PAYMENT
           No backend API or Razorpay call.
        -------------------------------------------------- */

        if (PAYMENT_DEMO_MODE) {
            const amount = Number(paymentState.currentAmount);

            // Deduct the amount from wallet.
            paymentState.balance -= amount;

            // Keep demo data balance synchronized.
            PAYMENT_DEMO_DATA.balance = paymentState.balance;

            // Add transaction to demo history.
            paymentAddDemoTransaction(
                service,
                0,
                amount,
                service === "Photo Bank"
                    ? Number(quote.photo_count || 0)
                    : null
            );

            // Update service status.
            if (service === "Registration") {
                paymentState.registrationCompleted = true;

                PAYMENT_DEMO_DATA.registration.status = "Paid";
                PAYMENT_DEMO_DATA.registration.registration_completed = true;
            }

            // Update Photo Bank quantity.
            if (service === "Photo Bank") {
                const purchasedPhotos = Number(
                    quote.photo_count || 0
                );

                PAYMENT_DEMO_DATA.photo.available_photos +=
                    purchasedPhotos;
            }

            if (
                service === "Registration Renewal" ||
                service === "Photo Bank Renewal"
            ) {
                // Disable both renewal options for the current term.
                PAYMENT_DEMO_DATA.renewal.eligible = false;

                PAYMENT_DEMO_DATA.renewal.registration.eligible = false;
                PAYMENT_DEMO_DATA.renewal.photo_bank.eligible = false;

                PAYMENT_DEMO_DATA.renewalQuotes.registration.eligible = false;
                PAYMENT_DEMO_DATA.renewalQuotes.photo_bank.eligible = false;

                // Hide the complete Early Renewal card.
                paymentHideRenewalForCurrentTerm();
            }

            // Close payment popups.
            paymentCloseModal("paymentConfirmModal");
            paymentCloseModal("paymentDetailPanel");

            // Refresh wallet and transactions.
            renderPaymentWallet();

            await loadPaymentTransactions("all", false);

            // Refresh affected service information.
            if (
                service === "Registration" ||
                service === "Registration Renewal"
            ) {
                await loadRegistrationQuote();
            }

            if (service === "Photo Bank") {
                await loadPhotoQuote(
                    Number(paymentElement("photoQuantity")?.value || 1)
                );
            }

            if (
                service === "Registration Renewal" ||
                service === "Photo Bank Renewal"
            ) {
                await loadEarlyRenewalEligibility();
            }

            paymentNotify(
                "Payment Successful",
                paymentMoney(amount) +
                " has been deducted from your demo wallet successfully.",
                true
            );
            
            // Notify Hospital Photos module only after successful Photo Bank payment
            if (service === "Photo Bank") {
                window.dispatchEvent(
                    new CustomEvent("photoBankPaymentSuccess", {
                        detail: {
                            photoCount: Number(quote.photo_count || 0)
                        }
                    })
                );
            }

            return;
        }


        /* --------------------------------------------------
           BACKEND MODE PAYMENT
        -------------------------------------------------- */

        const endpointMap = {
            "Registration": "registration/pay_from_wallet.php",

            "Photo Bank": "photo-bank/pay_from_wallet.php",

            "Registration Renewal": "early-renewal/pay_from_wallet.php",

            "Photo Bank Renewal": "early-renewal/pay_from_wallet.php"
        };

        const endpoint = endpointMap[service];

        if (!endpoint) {
            throw new Error("Invalid payment service.");
        }

        const body = {
            service: service,

            quote_id: quote.quote_id,

            amount: paymentState.currentAmount,

            photo_count: quote.photo_count || null,

            renewal_type: quote.renewal_type ||
                (service === "Photo Bank Renewal"
                    ? "photo_bank"
                    : service === "Registration Renewal"
                        ? "registration"
                        : null)
        };

        const result = await paymentApi(
            endpoint,
            {
                method: "POST",
                body: body
            }
        );

        const data = paymentGetData(result);

        // Hide Early Renewal after a successful renewal payment.
        if (
            service === "Registration Renewal" ||
            service === "Photo Bank Renewal"
        ) {
            paymentHideRenewalForCurrentTerm();
        }

        // Backend response is authoritative.
        if (
            data.wallet_balance !== undefined &&
            data.wallet_balance !== null
        ) {
            paymentState.balance =
                Number(data.wallet_balance);
        }

        if (service === "Registration") {
            paymentState.registrationCompleted = true;
        }

        paymentCloseModal("paymentConfirmModal");
        paymentCloseModal("paymentDetailPanel");

        renderPaymentWallet();

        // Refresh authoritative wallet and transactions.
        await Promise.all([
            loadPaymentWallet(),
            loadPaymentTransactions("all", false)
        ]);

        if (
            service === "Registration" ||
            service === "Registration Renewal"
        ) {
            await loadRegistrationQuote();
        }

        if (
            service === "Registration Renewal" ||
            service === "Photo Bank Renewal"
        ) {
            await loadEarlyRenewalEligibility();
        }

        paymentNotify(
            "Payment Successful",
            result.message ||
            "Your wallet payment was completed successfully.",
            true
        );

    } catch (error) {
        console.error("Wallet payment:", error);

        paymentNotify(
            "Payment Failed",
            error.message || "Unable to process payment.",
            false
        );

    } finally {
        paymentSetButtonLoading(
            button,
            false
        );
    }
}


/* ==========================================================
   RAZORPAY SCRIPT
========================================================== */

function paymentLoadRazorpay() {
    return new Promise((resolve, reject) => {
        if (window.Razorpay) {
            resolve(true);
            return;
        }

        const script = document.createElement("script");

        script.src =
            "https://checkout.razorpay.com/v1/checkout.js";

        script.onload = () => resolve(true);

        script.onerror = () => reject(
            new Error("Unable to load the payment gateway.")
        );

        document.head.appendChild(script);
    });
}


/* ==========================================================
   WALLET TOP-UP
========================================================== */

async function paymentStartTopup() {
    const input =
        paymentElement("paymentTopupAmount");

    const amount = Number(input?.value);

    if (!Number.isFinite(amount) || amount <= 0) {
        paymentNotify(
            "Invalid Amount",
            "Please enter a valid amount greater than zero.",
            false
        );

        return;
    }

    const button =
        paymentElement("paymentTopupContinue");

    paymentSetButtonLoading(
        button,
        true,
        "Connecting..."
    );

    try {

        /* --------------------------------------------------
           DEMO MODE TOP-UP
           Add money without Razorpay or backend.
        -------------------------------------------------- */

        if (PAYMENT_DEMO_MODE) {

            // Add money to demo wallet.
            PAYMENT_DEMO_DATA.balance += amount;

            paymentState.balance =
                PAYMENT_DEMO_DATA.balance;

            // Add wallet credit transaction.
            paymentAddDemoTransaction(
                "Wallet Top-up",
                amount,
                0
            );

            // Close top-up popup.
            paymentCloseModal("paymentTopupModal");

            // Refresh wallet and transactions.
            renderPaymentWallet();

            await loadPaymentTransactions("all", false);

            // Clear amount input.
            input.value = "";

            paymentNotify(
                "Wallet Credited",
                paymentMoney(amount) +
                " has been added to your demo wallet successfully.",
                true
            );

            return;
        }


        /* --------------------------------------------------
           BACKEND MODE - RAZORPAY
        -------------------------------------------------- */

        // Backend creates the Razorpay order.
        const orderResult = await paymentApi(
            "wallet/create_topup_order.php",
            {
                method: "POST",
                body: {
                    amount: amount
                }
            }
        );

        const order = paymentGetData(orderResult);

        if (
            !order.order_id ||
            !order.key_id ||
            !order.amount
        ) {
            throw new Error(
                "The server returned incomplete payment order details."
            );
        }

        await paymentLoadRazorpay();

        paymentState.currentTopupOrder = order;

        const checkout = new Razorpay({
            key: order.key_id,

            amount: order.amount,

            currency: order.currency || "INR",

            name: "Hospital Wallet",

            description: "Wallet Top-up",

            order_id: order.order_id,

            handler: async function (response) {
                try {
                    const verification = await paymentApi(
                        "wallet/verify_topup.php",
                        {
                            method: "POST",

                            body: {
                                order_id: order.order_id,

                                razorpay_order_id:
                                    response.razorpay_order_id,

                                razorpay_payment_id:
                                    response.razorpay_payment_id,

                                razorpay_signature:
                                    response.razorpay_signature
                            }
                        }
                    );

                    const data =
                        paymentGetData(verification);

                    if (
                        data.wallet_balance !== undefined &&
                        data.wallet_balance !== null
                    ) {
                        paymentState.balance =
                            Number(data.wallet_balance);
                    }

                    paymentCloseModal("paymentTopupModal");

                    renderPaymentWallet();

                    await Promise.all([
                        loadPaymentWallet(),
                        loadPaymentTransactions("all", false)
                    ]);

                    input.value = "";

                    paymentNotify(
                        "Wallet Credited",
                        "Payment verified successfully. Your wallet has been updated.",
                        true
                    );

                } catch (error) {
                    console.error(
                        "Razorpay verification:",
                        error
                    );

                    paymentNotify(
                        "Verification Pending",
                        "Your payment was submitted, but wallet verification is not confirmed yet. Please check your transaction history or contact support.",
                        false
                    );
                }
            },

            modal: {
                ondismiss: function () {
                    console.log(
                        "Razorpay checkout closed."
                    );
                }
            },

            theme: {
                color: "#087f8c"
            }
        });

        checkout.on(
            "payment.failed",
            function (response) {
                paymentNotify(
                    "Payment Failed",
                    response.error?.description ||
                    "The payment could not be completed.",
                    false
                );
            }
        );

        checkout.open();

    } catch (error) {
        console.error("Wallet top-up:", error);

        paymentNotify(
            "Unable to Start Payment",
            error.message || "Please try again.",
            false
        );

    } finally {
        paymentSetButtonLoading(
            button,
            false
        );
    }
}


/* ==========================================================
   TRANSACTION HISTORY
========================================================== */


function paymentRenderTransactions(records) {
    const body = paymentElement("paymentTransactionsBody");

    if (!body) return;

    body.replaceChildren();

    if (!Array.isArray(records) || records.length === 0) {
        const row = document.createElement("tr");
        const cell = document.createElement("td");

        cell.colSpan = 8;
        cell.className = "payment-empty-cell";
        cell.textContent = "No transactions available.";

        row.appendChild(cell);
        body.appendChild(row);

        return;
    }

    records.forEach(transaction => {
        const row = document.createElement("tr");

        const typeName = String(transaction.type || "").toLowerCase();

        const creditAmount = Number(transaction.credit || 0);
        const debitAmount = Number(transaction.debit || 0);

        /*
         * ROW COLOUR
         */

        if (creditAmount > 0) {
            row.classList.add("payment-row-credit");

        } else if (typeName.includes("photo")) {
            row.classList.add("payment-row-photo");

        } else if (typeName.includes("renewal")) {
            row.classList.add("payment-row-renewal");

        } else if (typeName.includes("registration")) {
            row.classList.add("payment-row-registration");

        } else if (debitAmount > 0) {
            row.classList.add("payment-row-debit");
        }

        // DATE
        const date = document.createElement("td");
        date.textContent = paymentFormatTransactionDate(
            transaction.date
        );

        // TRANSACTION ID
        const id = document.createElement("td");
        id.textContent = paymentText(transaction.transaction_id);

        // TRANSACTION TYPE
        const type = document.createElement("td");
        type.textContent = paymentText(transaction.type);

        // PHOTO COUNT
        const photoCount = document.createElement("td");

        photoCount.textContent =
            typeName.includes("photo") &&
            Number(transaction.photo_count) > 0
                ? Number(transaction.photo_count).toLocaleString("en-IN") + " Photos"
                : "—";

        // CREDIT
        const credit = document.createElement("td");
        credit.className = "payment-credit";

        credit.textContent =
            creditAmount > 0
                ? "+" + paymentMoney(creditAmount)
                : "—";

        // DEBIT
        const debit = document.createElement("td");
        debit.className = "payment-debit";

        debit.textContent =
            debitAmount > 0
                ? "−" + paymentMoney(debitAmount)
                : "—";

        // AVAILABLE BALANCE
        const availableBalance = document.createElement("td");
        availableBalance.className = "payment-available-balance";

        availableBalance.textContent =
            transaction.available_balance !== null &&
            transaction.available_balance !== undefined &&
            transaction.available_balance !== ""
                ? paymentMoney(transaction.available_balance)
                : "—";

        // STATUS
        const statusCell = document.createElement("td");
        const badge = document.createElement("span");

        const status = String(
            transaction.status || "Pending"
        ).toLowerCase();

        badge.className =
            "payment-status " +
            (
                status === "success" ||
                status === "completed"
                    ? "success"
                    : status === "failed"
                        ? "failed"
                        : "pending"
            );

        badge.textContent = transaction.status || "Pending";

        statusCell.appendChild(badge);

        // ADD CELLS TO ROW
        [
            date,
            id,
            type,
            photoCount,
            credit,
            debit,
            availableBalance,
            statusCell
        ].forEach(cell => row.appendChild(cell));

        body.appendChild(row);
    });
}



async function loadPaymentTransactions(
    filter = "all",
    showModal = true
) {
    paymentState.currentTransactionFilter = filter;

    try {
        let records;

        if (PAYMENT_DEMO_MODE) {

            // Read transactions from frontend demo data.
            records = paymentGetDemoTransactions(filter);

        } else {

            // Read transactions from backend API.
            const result = await paymentApi(
                "wallet/transactions.php?type=" +
                encodeURIComponent(filter)
            );

            records = paymentGetData(result);

            if (!Array.isArray(records)) {
                records = records?.transactions || [];
            }
        }

        if (!Array.isArray(records)) {
            throw new Error(
                "Invalid transaction response."
            );
        }

        paymentState.transactions = records;

        paymentRenderTransactions(records);

        const titles = {
            all: "All Transactions",
            wallet: "Wallet Top-up Transactions",
            registration: "Registration Transactions",
            photo_bank: "Photo Bank Transactions",
            early_renewal: "Early Renewal Transactions"
        };

        paymentSetText(
            "paymentTransactionsTitle",
            titles[filter] || "Transaction History"
        );

        paymentSetText(
            "paymentTransactionsSubtitle",
            records.length + " transaction(s) found"
        );

        if (showModal) {
            paymentOpenModal("paymentTransactionsModal");
        }

    } catch (error) {
        console.error(
            "Transaction history:",
            error
        );

        paymentRenderTransactions([]);

        if (showModal) {
            paymentNotify(
                "Transaction History",
                "Unable to load transaction records. Please try again.",
                false
            );
        }
    }
}


/* ==========================================================
   EVENT LISTENERS
========================================================== */

function initializePaymentEvents() {
    const section =
        paymentElement("paymentSection");

    if (
        !section ||
        section.dataset.eventsInitialized === "true"
    ) {
        return;
    }

    section.dataset.eventsInitialized = "true";


    // Instructions
    paymentElement("paymentInstructionOk")?.addEventListener(
        "click",
        () => paymentCloseModal(
            "paymentInstructionsModal"
        )
    );


    // Add money
    paymentElement("paymentAddMoneyBtn")?.addEventListener(
        "click",
        () => {
            paymentElement("paymentTopupAmount").value = "";

            paymentOpenModal("paymentTopupModal");
        }
    );


    paymentElement("paymentTopupContinue")?.addEventListener(
        "click",
        paymentStartTopup
    );


    // Wallet transactions
    paymentElement("paymentWalletTransactionsBtn")?.addEventListener(
        "click",
        () => loadPaymentTransactions("wallet")
    );


    // Registration
    paymentElement("registrationOpenBtn")?.addEventListener(
        "click",
        () => {
            if (paymentState.registrationCompleted) {
                if (paymentState.renewalEligibility?.eligible) {
                    paymentOpenService("renewal");
                } else {
                    paymentOpenService("registration");
                }
            } else {
                paymentOpenService("registration");
            }
        }
    );


    // Photo Bank
    paymentElement("photoOpenBtn")?.addEventListener(
        "click",
        () => paymentOpenService("photo")
    );


    // Early Renewal
    paymentElement("renewalOpenBtn")?.addEventListener(
        "click",
        () => paymentOpenService("renewal")
    );


    // Close service details
    paymentElement("paymentCloseDetail")?.addEventListener(
        "click",
        () => paymentCloseModal("paymentDetailPanel")
    );


    // Registration payment
    paymentElement("registrationContinueBtn")?.addEventListener(
        "click",
        () => paymentPrepareConfirmation(
            "Registration",
            paymentState.registrationQuote
        )
    );


    // Photo Bank payment
    paymentElement("photoContinueBtn")?.addEventListener(
        "click",
        () => {
            const quantity = Number(
                paymentElement("photoQuantity")?.value
            );

            if (
                !Number.isInteger(quantity) ||
                quantity < 1
            ) {
                paymentNotify(
                    "Invalid Quantity",
                    "Enter a valid whole number of photos.",
                    false
                );

                return;
            }

            const quote = paymentState.photoQuote;

            if (
                !quote ||
                Number(quote.photo_count) !== quantity
            ) {
                paymentNotify(
                    "Please Wait",
                    "The latest photo price is still being calculated.",
                    false
                );

                return;
            }

            paymentPrepareConfirmation(
                "Photo Bank",
                quote
            );
        }
    );


    // Photo quantity change
    paymentElement("photoQuantity")?.addEventListener(
        "input",
        event => {
            const quantity = Number(event.target.value);

            if (
                Number.isInteger(quantity) &&
                quantity >= 1
            ) {
                loadPhotoQuote(quantity);
            } else {
                paymentState.photoQuote = null;

                paymentSetText("photoBaseAmount", "—");
                paymentSetText("photoGST", "—");
                paymentSetText("photoTotal", "—");
            }
        }
    );


    // Renewal type change
    paymentElement("renewalType")?.addEventListener(
        "change",
        event => loadRenewalQuote(event.target.value)
    );


    // Renewal payment
    paymentElement("renewalContinueBtn")?.addEventListener(
        "click",
        () => {
            if (
                paymentRenewalHiddenAfterPayment ||
                !paymentState.renewalEligibility?.eligible
            ) {
                paymentNotify(
                    "Renewal Unavailable",
                    "Early Renewal is not currently available for this term.",
                    false
                );

                return;
            }
            const type =
                paymentElement("renewalType")?.value;

            const service = type === "photo_bank"
                ? "Photo Bank Renewal"
                : "Registration Renewal";

            const quote = paymentState.renewalQuote
                ? {
                    ...paymentState.renewalQuote,
                    renewal_type: type
                }
                : null;

            paymentPrepareConfirmation(
                service,
                quote
            );
        }
    );


    // Confirm payment
    paymentElement("paymentConfirmProceed")?.addEventListener(
        "click",
        paymentProcessWalletDeduction
    );


    paymentElement("paymentConfirmCancel")?.addEventListener(
        "click",
        () => paymentCloseModal(
            "paymentConfirmModal"
        )
    );


    // All transactions, if an optional button is added later.
    paymentElement("paymentAllTransactionsBtn")?.addEventListener(
        "click",
        () => loadPaymentTransactions("all")
    );


    // Section-specific transactions
    paymentElement("paymentSectionTransactionsBtn")?.addEventListener(
        "click",
        () => {
            const filters = {
                registration: "registration",
                photo: "photo_bank",
                renewal: "early_renewal"
            };

            const filter =
                filters[paymentState.currentService] || "all";

            loadPaymentTransactions(filter);
        }
    );


    // Feedback
    paymentElement("paymentFeedbackOk")?.addEventListener(
        "click",
        () => paymentCloseModal(
            "paymentFeedbackModal"
        )
    );


    // Close buttons
    section.querySelectorAll(
        "[data-close-modal]"
    ).forEach(button => {
        button.addEventListener(
            "click",
            () => {
                paymentCloseModal(
                    button.dataset.closeModal
                );
            }
        );
    });


    // Close modal by clicking backdrop
    section.querySelectorAll(
        ".payment-modal-overlay"
    ).forEach(modal => {
        modal.addEventListener("click", event => {
            if (
                event.target === modal &&
                modal.id !== "paymentInstructionsModal"
            ) {
                paymentCloseModal(modal.id);
            }
        });
    });


    // Escape key
    document.addEventListener(
        "keydown",
        event => {
            if (event.key !== "Escape") return;

            const openModals = Array.from(
                section.querySelectorAll(
                    ".payment-modal-overlay:not([hidden])"
                )
            );

            const current =
                openModals[openModals.length - 1];

            if (
                current &&
                current.id !== "paymentInstructionsModal"
            ) {
                paymentCloseModal(current.id);
            }
        }
    );
}


/* ==========================================================
   MAIN INITIALIZER

   Called by section-loader.js after payment.php is loaded.
========================================================== */

async function initializePayment() {
    const section =
        paymentElement("paymentSection");

    if (!section) {
        console.warn(
            "Payment section HTML was not found."
        );

        return;
    }

    if (
        section.dataset.paymentInitialized === "true"
    ) {
        return;
    }

    section.dataset.paymentInitialized = "true";

    initializePaymentEvents();

    initializePaymentInstructions();

    // Load wallet information
    await loadPaymentWallet();

    // Load registration pricing from photo_bank database
    await loadRegistrationQuote();
    // Load Photo Bank pricing from database
await loadPhotoQuote(1);
await loadEarlyRenewalEligibility();

    console.log(
        PAYMENT_DEMO_MODE
            ? "Payment & Wallet module initialized in DEMO mode."
            : "Payment & Wallet module initialized in BACKEND mode."
    );
}

