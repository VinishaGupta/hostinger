/* ==========================================================
   OPD BOOKING JS
   Keeps the existing OPD page UI and server-rendered slot table.
   Do not rebuild/replace the page with cards here; PHP renders
   the Time Slot, Status, and Action columns.
========================================================== */

const overlay = document.getElementById("modalOverlay");
const confirmModal = document.getElementById("confirmModal");
const successModal = document.getElementById("successModal");
const timeDisplay = document.getElementById("selectedTimeDisplay");
const toast = document.getElementById("toast");

const patientNameInput = document.getElementById("patientFullName");
const bookingError = document.getElementById("bookingError");
const confirmBookingButton = document.getElementById("confirmBookingButton");

window.selectedBookingShiftId = null;

if (patientNameInput && window.opdPatientName) {
    patientNameInput.value = String(window.opdPatientName).trim();
}

const selectedDateElements = document.querySelectorAll("[data-selected-date]");
const selectedDateLabel = document.getElementById("selectedDateLabel");
const appointmentDateInput = document.getElementById("appointmentDateInput");
const previousDateButton = document.getElementById("previousDateButton");
const nextDateButton = document.getElementById("nextDateButton");

const bookingDetailsModal = document.getElementById("bookingDetailsModal");
const bookingTime = document.getElementById("bookingTime");
const bookingStatus = document.getElementById("bookingStatus");

const defaultShiftsData = [];
const shiftsData = Array.isArray(window.shiftsData) ? window.shiftsData : defaultShiftsData;
const activeDoctorInfo = (window.opdDoctorInfo && typeof window.opdDoctorInfo === "object")
    ? window.opdDoctorInfo
    : {};

const ONE_SLOT_PER_SHIFT_MSG = "You can only book one slot per shift for this date.";

/* ==========================================================
   DATE CONFIGURATION
========================================================== */

const startingDate = new Date();
startingDate.setHours(0, 0, 0, 0);
let selectedDate = new Date(startingDate);

function formatDisplayDate(date) {
    return date.toLocaleDateString("en-GB", {
        day: "numeric",
        month: "long",
        year: "numeric"
    });
}

function formatInputDate(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const day = String(date.getDate()).padStart(2, "0");
    return `${year}-${month}-${day}`;
}

function isSameDate(firstDate, secondDate) {
    return (
        firstDate.getFullYear() === secondDate.getFullYear() &&
        firstDate.getMonth() === secondDate.getMonth() &&
        firstDate.getDate() === secondDate.getDate()
    );
}

function isFullDayLeaveOnDate(dateValue) {
    const leaves = Array.isArray(window.opdLeaveRecordsData) ? window.opdLeaveRecordsData : [];
    const doctor = shiftsData[0] || {};

    const activeHospitalId = String(doctor.medical_firm_id || "").trim();
    const activeDocId = String(doctor.doctor_user_id || activeDoctorInfo.id || "").trim();
    const activeDocId2 = String(doctor.doctor_user_id2 || activeDoctorInfo.user_id2 || "").trim();
    const activeChoiceId = String(doctor.doctor_choice_id || window.doctorChoiceId || activeDoctorInfo.choice_id || "").trim();

    if (!activeDocId && !activeDocId2 && !activeChoiceId) return false;

    return leaves.some((leave) => {
        const hospitalMatches =
            activeHospitalId === "" ||
            String(leave.hospital_id || "").trim() === activeHospitalId;

        const leaveDocId = String(leave.doctor_user_id || "").trim();
        const leaveDocId2 = String(leave.doctor_user_id2 || "").trim();
        const leaveChoiceId = String(leave.doctor_choice_id || "").trim();

        const doctorMatches =
            (activeDocId !== "" && (leaveDocId === activeDocId || leaveDocId2 === activeDocId || leaveChoiceId === activeDocId)) ||
            (activeDocId2 !== "" && (leaveDocId === activeDocId2 || leaveDocId2 === activeDocId2 || leaveChoiceId === activeDocId2)) ||
            (activeChoiceId !== "" && (leaveDocId === activeChoiceId || leaveDocId2 === activeChoiceId || leaveChoiceId === activeChoiceId));

        const dateMatches = String(leave.leave_date || "").substring(0, 10) === dateValue;
        const fullDay =
            Number(leave.whole_day_off) === 1 ||
            String(leave.leave_timing || "").toLowerCase() === "full_day";

        return hospitalMatches && doctorMatches && dateMatches && fullDay;
    });
}

function updateAvailableSlotsHeading(dateValue, selectedDay, isLeaveDay) {
    const heading = document.getElementById("availableSlotsCount");
    if (!heading) return;

    if (isLeaveDay) {
        heading.textContent = "Appointment Slots Available = 0";
        return;
    }

    let availableCount = 0;

    shiftsData.forEach((shift) => {
        if (shift.day_off) return;
        if (String(shift.day || "").trim().toLowerCase() !== selectedDay) return;

        const container = document.getElementById("shift-container-" + shift.id);
        if (!container) return;

        container.querySelectorAll(".slot-row").forEach((row) => {
            if (row.classList.contains("header-row")) return;
            if (row.dataset.slotStatus === "available") {
                availableCount++;
            }
        });
    });

    heading.textContent = "Appointment Slots Available = " + availableCount;
}

function setSelectedDate(date) {
    selectedDate = new Date(
        date.getFullYear(),
        date.getMonth(),
        date.getDate()
    );

    const dateValue = formatInputDate(selectedDate);

    selectedDateElements.forEach((element) => {
        element.innerText = formatDisplayDate(selectedDate);
    });

    if (selectedDateLabel) {
        selectedDateLabel.innerText = isSameDate(selectedDate, startingDate)
            ? "Today"
            : "Selected Date";
    }

    if (appointmentDateInput) {
        appointmentDateInput.value = dateValue;
    }

    const leaveMessage = document.getElementById("leaveMessage");
    const leaveMessageText = document.getElementById("leaveMessageText");
    const dropdownSection = document.getElementById("shiftDropdownSection");
    const contentSection = document.getElementById("shiftContentSection");

    if (!leaveMessage || !leaveMessageText || !dropdownSection || !contentSection) {
        console.error("OPD leave message HTML elements are missing.");
        return;
    }

    const shiftDropdown = document.getElementById("shiftFilterDropdown");
    const selectedDay = selectedDate.toLocaleDateString("en-US", {
        weekday: "long"
    }).toLowerCase();

    if (isFullDayLeaveOnDate(dateValue)) {
        leaveMessage.classList.remove("hidden");
        dropdownSection.classList.add("hidden");
        contentSection.classList.add("hidden");

        leaveMessageText.textContent =
            "The doctor is unavailable on " +
            formatDisplayDate(selectedDate) +
            " due to a scheduled full-day leave. Please select another date.";

        updateAvailableSlotsHeading(dateValue, selectedDay, true);
        return;
    }

    leaveMessage.classList.add("hidden");
    dropdownSection.classList.remove("hidden");
    contentSection.classList.remove("hidden");

    let firstMatchingOption = null;

    if (shiftDropdown) {
        Array.from(shiftDropdown.options).forEach((option) => {
            const matches = option.dataset.day === selectedDay;
            option.hidden = !matches;
            if (matches && !firstMatchingOption) {
                firstMatchingOption = option;
            }
        });
    }

    if (!firstMatchingOption) {
        dropdownSection.classList.add("hidden");
        contentSection.classList.add("hidden");
        leaveMessage.classList.add("hidden");
        updateAvailableSlotsHeading(dateValue, selectedDay, false);
        return;
    }

    shiftDropdown.value = firstMatchingOption.value;
    handleShiftSelect(firstMatchingOption.value);
    refreshSlotStatusesForSelectedDate();
}

setSelectedDate(selectedDate);

if (previousDateButton) {
    previousDateButton.addEventListener("click", function () {
        const newDate = new Date(selectedDate);
        newDate.setDate(newDate.getDate() - 1);
        setSelectedDate(newDate);
    });
}

if (nextDateButton) {
    nextDateButton.addEventListener("click", function () {
        const newDate = new Date(selectedDate);
        newDate.setDate(newDate.getDate() + 1);
        setSelectedDate(newDate);
    });
}

if (appointmentDateInput) {
    appointmentDateInput.addEventListener("change", function () {
        if (!this.value) return;
        const parts = this.value.split("-");
        const newDate = new Date(
            Number(parts[0]),
            Number(parts[1]) - 1,
            Number(parts[2])
        );
        setSelectedDate(newDate);
    });
}

/* ==========================================================
   SHIFT SELECTION
========================================================== */

function handleShiftSelect(shiftId) {
    document.querySelectorAll(".shift-wrapper").forEach((wrapper) => {
        wrapper.classList.add("hidden");
    });

    if (shiftId) {
        const targetContainer = document.getElementById("shift-container-" + shiftId);
        if (targetContainer) {
            targetContainer.classList.remove("hidden");
        }
    }
}

/* ==========================================================
   BOOKING DETAILS MODAL
========================================================== */

function openBookingDetails(shiftId) {
    const shift = shiftsData.find((item) => Number(item.id) === Number(shiftId));
    if (!shift || !bookingDetailsModal) return;

    if (bookingTime) {
        bookingTime.textContent = shift.booking_time || shift.opd_time || "";
    }

    if (bookingStatus) {
        bookingStatus.textContent = shift.status || "Schedule Available";
        let statusColor = "text-emerald-600";
        if (shift.status_type === "closed" || shift.day_off) {
            statusColor = "text-red-600";
        } else if (shift.status_type === "full") {
            statusColor = "text-slate-600";
        }
        bookingStatus.className = "font-semibold " + statusColor;
    }

    bookingDetailsModal.classList.remove("hidden");
    bookingDetailsModal.classList.add("flex");
}

function closeBookingDetails() {
    if (!bookingDetailsModal) return;
    bookingDetailsModal.classList.add("hidden");
    bookingDetailsModal.classList.remove("flex");
}

const insufficientBalanceModal = document.getElementById("insufficientBalanceModal");
const insufficientBalanceText = document.getElementById("insufficientBalanceText");

function openInsufficientBalanceModal(message) {
    if (insufficientBalanceText && message) {
        insufficientBalanceText.textContent = message;
    }

    if (overlay && confirmModal && successModal) {
        confirmModal.classList.add("scale-95", "hidden");
        successModal.classList.add("scale-95", "hidden");
        overlay.classList.add("opacity-0", "hidden");
    }

    if (insufficientBalanceModal) {
        insufficientBalanceModal.classList.remove("hidden");
        insufficientBalanceModal.classList.add("flex");
    }
}

function closeInsufficientBalanceModal() {
    if (!insufficientBalanceModal) return;
    insufficientBalanceModal.classList.add("hidden");
    insufficientBalanceModal.classList.remove("flex");
}

if (insufficientBalanceModal) {
    insufficientBalanceModal.addEventListener("click", function (event) {
        if (event.target === this) {
            closeInsufficientBalanceModal();
        }
    });
}

if (bookingDetailsModal) {
    bookingDetailsModal.addEventListener("click", function (event) {
        if (event.target === this) closeBookingDetails();
    });
}

/* ==========================================================
   BOOKING ACTION MODALS
========================================================== */

function setPatientArrivalMessage(mode, minutes) {
    const message = document.getElementById("patientArrivalMessage");
    if (!message) return;

    mode = String(mode || "").trim().toLowerCase();
    minutes = parseInt(minutes, 10) || 0;

    if (mode === "advance" && minutes > 0) {
        message.textContent = `Please come ${minutes} ${
            minutes === 1 ? "minute" : "minutes"
        } before your Appointment Time Slot.`;
    } else if (mode === "right_time") {
        message.textContent =
            "Please arrive on right time of your Appointment Time Slot.";
    } else {
        message.textContent =
            "Please arrive at your Appointment Time Slot.";
    }
}

function updateBookingFeeMessage(shift) {
    const feeNote = document.getElementById("opdBookingFeeNote");
    if (!feeNote) return;

    const slotType = String(shift?.type || "").trim().toLowerCase();
    const isTestReport = Boolean(shift?.is_test_report) || slotType === "patient test report";

    if (isTestReport) {
        feeNote.textContent =
            "Note: No OPD processing fee (₹0.00) applies for Patient Test Report.";
        return;
    }

    const feeAmount = Number(
        shift?.opd_fee !== undefined && shift?.opd_fee !== null
            ? shift.opd_fee
            : (window.baseOpdBookingFee ?? 0)
    ).toFixed(2);

    feeNote.textContent =
        `Note: ₹${feeAmount} will be debited from your DigiBalance account as a processing fee for confirmation of Appointment.`;
}

function openBookingModal(time, shiftId) {
    const currentDateValue = appointmentDateInput
        ? appointmentDateInput.value
        : formatInputDate(selectedDate);

    if (isSlotExpired(currentDateValue, time)) {
        refreshSlotStatusesForSelectedDate();
        alert("This appointment slot has passed and is no longer available. Please select another slot.");
        return;
    }

    window.selectedBookingShiftId = Number(shiftId);

    const selectedShift = shiftsData.find(
        (item) => Number(item.id) === Number(shiftId)
    );

    const modalDoctorElem = document.getElementById("modalDoctorName");
    if (modalDoctorElem) {
        modalDoctorElem.textContent =
            (selectedShift && selectedShift.doctor_name) ||
            activeDoctorInfo.name ||
            "Doctor";
    }

    if (selectedShift) {
        setPatientArrivalMessage(
            selectedShift.patient_arrival_mode,
            selectedShift.patient_arrival_before_minutes
        );
    }
    updateBookingFeeMessage(selectedShift);

    if (timeDisplay) {
        timeDisplay.innerText = time;
    }

    if (patientNameInput && !patientNameInput.value && window.opdPatientName) {
        patientNameInput.value = String(window.opdPatientName).trim();
    }

    const alreadyBookedInShift = Boolean(
        selectedShift && shiftAlreadyBookedByUser(selectedShift, currentDateValue)
    );

    if (bookingError) {
        if (alreadyBookedInShift) {
            bookingError.textContent = ONE_SLOT_PER_SHIFT_MSG;
            bookingError.classList.remove("hidden");
        } else {
            bookingError.textContent = "";
            bookingError.classList.add("hidden");
        }
    }

    if (confirmBookingButton) {
        const noPatient = !String(window.opdPatientName || patientNameInput?.value || "").trim();
        confirmBookingButton.disabled = alreadyBookedInShift || noPatient;
    }

    if (!overlay || !confirmModal) return;

    overlay.classList.remove("hidden");

    setTimeout(() => {
        overlay.classList.remove("opacity-0");
        confirmModal.classList.remove("hidden");

        setTimeout(() => {
            confirmModal.classList.remove("scale-95");
        }, 10);
    }, 10);
}

function closeModals() {
    if (!overlay || !confirmModal || !successModal) return;

    if (
        !confirmModal.classList.contains("hidden") &&
        successModal.classList.contains("hidden")
    ) {
        showToast();
    }

    confirmModal.classList.add("scale-95");
    successModal.classList.add("scale-95");
    overlay.classList.add("opacity-0");

    setTimeout(() => {
        overlay.classList.add("hidden");
        confirmModal.classList.add("hidden");
        successModal.classList.add("hidden");
    }, 300);
}

function showSuccessModal() {
    if (!confirmModal || !successModal) return;

    confirmModal.classList.add("scale-95");

    setTimeout(() => {
        confirmModal.classList.add("hidden");
        successModal.classList.remove("hidden");
        setTimeout(() => successModal.classList.remove("scale-95"), 10);
    }, 300);
}

function showToast() {
    if (!toast) return;

    toast.classList.remove("translate-y-20", "opacity-0");
    setTimeout(() => {
        toast.classList.add("translate-y-20", "opacity-0");
    }, 3000);
}

/* ==========================================================
   SLOT STATUS HELPERS
========================================================== */

function normalizeSlotTime(value) {
    return String(value || "")
        .replace(/\s+/g, " ")
        .trim()
        .replace(/:/g, ".");
}

function timeToMinutes(value) {
    const normalized = String(value || "").trim().replace(/\./g, ":");
    const match = normalized.match(/^(\d{1,2}):(\d{2})$/);
    if (!match) return null;
    return Number(match[1]) * 60 + Number(match[2]);
}

function shiftAlreadyBookedByUser(shift, dateValue) {
    const currentUserId = Number(window.opdCurrentUserId || 0);
    if (!currentUserId || !shift || !dateValue) return false;

    const appointments = Array.isArray(window.opdAppointmentsData)
        ? window.opdAppointmentsData
        : [];

    const shiftStart = timeToMinutes(shift.shift_from || "");
    const shiftEnd   = timeToMinutes(shift.shift_to || "");
    if (shiftStart === null || shiftEnd === null || shiftEnd <= shiftStart) {
        return false;
    }

    const shiftDay = String(shift.day || "").trim().toLowerCase();
    if (shiftDay) {
        const parts = dateValue.split("-");
        if (parts.length === 3) {
            const dObj = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
            const dWeekday = dObj.toLocaleDateString("en-US", { weekday: "long" }).toLowerCase();
            if (dWeekday !== shiftDay) return false;
        }
    }

    return appointments.some((appt) => {
        if (String(appt.date || "") !== dateValue) return false;
        if (String(appt.status || "").toLowerCase() === "cancelled") return false;
        if (Number(appt.patient_user_id || 0) !== currentUserId) return false;
        if (
            shift.doctor_user_id &&
            appt.doctor_user_id &&
            String(appt.doctor_user_id) !== String(shift.doctor_user_id)
        ) {
            return false;
        }

        const apptStart = timeToMinutes(String(appt.start || "").slice(0, 5));
        const apptEnd   = timeToMinutes(String(appt.end || "").slice(0, 5));
        if (apptStart === null || apptEnd === null || apptEnd <= apptStart) {
            return false;
        }

        return apptStart < shiftEnd && apptEnd > shiftStart;
    });
}

function setSlotRowBooked(row) {
    if (!row) return;

    row.dataset.slotStatus = "booked";
    row.classList.remove("hover:bg-surface-container-low");
    row.classList.add("bg-surface-container-lowest/50", "opacity-80");

    const statusColumn = row.querySelector(".col-status");
    if (statusColumn) {
        let badge = statusColumn.querySelector("span");
        if (!badge) {
            badge = document.createElement("span");
            statusColumn.appendChild(badge);
        }
        badge.textContent = "Booked";
        badge.className =
            "inline-block px-1.5 sm:px-3 py-0.5 rounded-full text-[10px] sm:text-xs font-bold bg-red-100 text-red-700 border border-red-200";
    }

    const timeDot = row.querySelector(".col-time > div");
    if (timeDot) {
        timeDot.className = "w-2 h-2 rounded-full shrink-0 bg-error";
    }

    const timeText = row.querySelector(".col-time span");
    if (timeText) {
        timeText.classList.remove("text-green-700", "text-orange-700");
        timeText.classList.add("text-red-700");
    }

    const actionColumn = row.querySelector(".col-action");
    const bookButton = actionColumn
        ? actionColumn.querySelector("button, a")
        : null;

    if (bookButton) {
        bookButton.textContent = "Booked";
        bookButton.disabled = true;
        bookButton.removeAttribute("onclick");
        bookButton.setAttribute("aria-disabled", "true");
        bookButton.className =
            "bg-gray-400 text-white px-2 sm:px-4 py-1.5 rounded-md text-[11px] sm:text-xs font-semibold cursor-not-allowed";
        bookButton.style.pointerEvents = "none";
        bookButton.style.cursor = "not-allowed";
    }
}

function isSlotExpired(dateValue, displayedTime) {
    if (!dateValue || !displayedTime) return true;

    const todayValue = formatInputDate(new Date());
    if (dateValue < todayValue) return true;
    if (dateValue > todayValue) return false;

    const parts = String(displayedTime).split("-");
    if (parts.length !== 2) return false;

    const endMinutes = timeToMinutes(parts[1]);
    if (endMinutes === null) return false;

    const now = new Date();
    const nowMinutes = now.getHours() * 60 + now.getMinutes();

    return nowMinutes >= endMinutes;
}

function setSlotRowUnavailable(row) {
    if (!row) return;

    row.dataset.slotStatus = "unavailable";
    row.classList.remove("hover:bg-surface-container-low", "transition-colors");
    row.classList.add("bg-surface-container-lowest/50", "opacity-80");

    const statusColumn = row.querySelector(".col-status");
    if (statusColumn) {
        let badge = statusColumn.querySelector("span");
        if (!badge) {
            badge = document.createElement("span");
            statusColumn.appendChild(badge);
        }
        badge.textContent = "Unavailable";
        badge.className =
            "inline-block px-1.5 sm:px-3 py-0.5 rounded-full text-[10px] sm:text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200";
    }

    const timeDot = row.querySelector(".col-time > div");
    if (timeDot) timeDot.className = "w-2 h-2 rounded-full shrink-0 bg-slate-400";

    const timeText = row.querySelector(".col-time span");
    if (timeText) {
        timeText.classList.remove("text-green-700", "text-orange-700", "text-red-700");
        timeText.classList.add("text-slate-500");
    }

    const actionColumn = row.querySelector(".col-action");
    const button = actionColumn ? actionColumn.querySelector("button, a") : null;

    if (button) {
        button.textContent = "Unavailable";
        button.disabled = true;
        button.removeAttribute("onclick");
        button.setAttribute("aria-disabled", "true");
        button.className =
            "bg-outline-variant/30 text-on-surface-variant/60 px-2 sm:px-3 py-1.5 rounded-md text-[11px] sm:text-xs font-medium cursor-not-allowed";
        button.style.pointerEvents = "none";
        button.style.cursor = "not-allowed";
    }
}

function findSlotRow(shiftId, displayedTime) {
    const shiftContainer = document.getElementById("shift-container-" + shiftId);
    if (!shiftContainer) return null;

    const wantedTime = normalizeSlotTime(displayedTime);
    const rows = shiftContainer.querySelectorAll(".slot-row");

    for (const row of rows) {
        if (row.classList.contains("header-row")) continue;
        const timeColumn = row.querySelector(".col-time");
        if (!timeColumn) continue;
        const rowTime = timeColumn.textContent.trim();
        if (normalizeSlotTime(rowTime) === wantedTime) {
            return row;
        }
    }

    return null;
}

function setSlotRowAvailable(row, shift, displayedTime) {
    if (!row) return;
    const shiftId = Number(shift?.id ?? shift);
    const arrivalMode = String(shift?.patient_arrival_mode || "").replace(/\\/g, "\\\\").replace(/'/g, "\\'");
    const arrivalMinutes = parseInt(shift?.patient_arrival_before_minutes, 10) || 0;

    row.dataset.slotStatus = "available";
    row.classList.remove("bg-surface-container-lowest/50", "opacity-80");
    row.classList.add("hover:bg-surface-container-low", "transition-colors");

    const statusColumn = row.querySelector(".col-status");
    if (statusColumn) {
        let badge = statusColumn.querySelector("span");
        if (!badge) {
            badge = document.createElement("span");
            statusColumn.appendChild(badge);
        }
        badge.textContent = "Available";
        badge.className =
            "inline-block px-1.5 sm:px-3 py-0.5 rounded-full text-[10px] sm:text-xs font-bold bg-green-100 text-green-700 border border-green-200";
    }

    const timeDot = row.querySelector(".col-time > div");
    if (timeDot) timeDot.className = "w-2 h-2 rounded-full shrink-0 bg-green-700";

    const timeText = row.querySelector(".col-time span");
    if (timeText) {
        timeText.classList.remove("text-red-700", "text-orange-700", "text-slate-500");
        timeText.classList.add("text-green-700");
    }

    const actionColumn = row.querySelector(".col-action");
    let bookButton = actionColumn ? actionColumn.querySelector("button, a") : null;
    if (!bookButton && actionColumn) {
        bookButton = document.createElement("button");
        actionColumn.appendChild(bookButton);
    }

    if (bookButton) {
        bookButton.textContent = "Book Slot";
        bookButton.disabled = false;
        bookButton.removeAttribute("aria-disabled");
        bookButton.style.pointerEvents = "";
        bookButton.style.cursor = "";
        bookButton.className =
            "bg-green-700 text-white px-2 sm:px-4 py-1.5 rounded-md text-[11px] sm:text-xs font-semibold hover:bg-green-800 transition-all shadow-sm cursor-pointer";
        const escapedTime = String(displayedTime).replace(/\\/g, "\\\\").replace(/'/g, "\\'");
        bookButton.setAttribute(
            "onclick",
            `setPatientArrivalMessage('${arrivalMode}', ${arrivalMinutes}); openBookingModal('${escapedTime}', ${shiftId});`
        );
        bookButton.type = "button";
    }
}

function isShiftOnLeave(shift, dateValue) {
    const leaves = Array.isArray(window.opdLeaveRecordsData)
        ? window.opdLeaveRecordsData
        : [];

    return leaves.some((leave) => {
        if (
            String(leave.hospital_id || "") !==
            String(shift.medical_firm_id || "")
        ) {
            return false;
        }

        const doctorMatches =
            (
                leave.doctor_user_id &&
                shift.doctor_user_id &&
                String(leave.doctor_user_id) === String(shift.doctor_user_id)
            ) ||
            (
                leave.doctor_user_id2 &&
                shift.doctor_user_id2 &&
                String(leave.doctor_user_id2) === String(shift.doctor_user_id2)
            ) ||
            (
                leave.doctor_choice_id &&
                shift.doctor_choice_id &&
                String(leave.doctor_choice_id) === String(shift.doctor_choice_id)
            );

        if (!doctorMatches) return false;

        const dateMatches =
            String(leave.leave_date || "").substring(0, 10) === dateValue;
        if (!dateMatches) return false;

        if (
            Number(leave.whole_day_off) === 1 ||
            String(leave.leave_timing || "").toLowerCase() === "full_day"
        ) {
            return true;
        }

        const slotNumber = Number(shift.schedule_slot_number);
        if (slotNumber >= 1 && slotNumber <= 4) {
            return Number(leave["slot" + slotNumber + "_off"]) === 1;
        }

        return false;
    });
}

function refreshSlotStatusesForSelectedDate() {
    const dateValue = appointmentDateInput
        ? appointmentDateInput.value
        : formatInputDate(selectedDate);

    const appointments = Array.isArray(window.opdAppointmentsData)
        ? window.opdAppointmentsData
        : [];

    shiftsData.forEach((shift) => {
        const container = document.getElementById("shift-container-" + shift.id);
        if (!container) return;

        const shiftOnLeave = isShiftOnLeave(shift, dateValue);

        container.querySelectorAll(".slot-row").forEach((row) => {
            if (row.classList.contains("header-row")) return;

            const timeColumn = row.querySelector(".col-time");
            if (!timeColumn) return;

            const displayedTime = timeColumn.textContent.trim();
            const parts = displayedTime.split("-");
            if (parts.length !== 2) return;

            const slotStart = timeToMinutes(parts[0]);
            const slotEnd = timeToMinutes(parts[1]);

            if (
                slotStart === null ||
                slotEnd === null ||
                slotEnd <= slotStart
            ) return;

            if (isSlotExpired(dateValue, displayedTime)) {
                setSlotRowUnavailable(row);
                return;
            }

            if (shiftOnLeave) {
                setSlotRowUnavailable(row);
                return;
            }

            const isBooked = appointments.some((appointment) => {
                if (String(appointment.date || "") !== dateValue) {
                    return false;
                }
                if (
                    String(appointment.status || "").toLowerCase() ===
                    "cancelled"
                ) {
                    return false;
                }
                if (
                    shift.doctor_user_id &&
                    appointment.doctor_user_id &&
                    String(appointment.doctor_user_id) !== String(shift.doctor_user_id)
                ) {
                    return false;
                }

                const appointmentStart = timeToMinutes(
                    String(appointment.start || "").slice(0, 5)
                );
                const appointmentEnd = timeToMinutes(
                    String(appointment.end || "").slice(0, 5)
                );

                if (
                    appointmentStart === null ||
                    appointmentEnd === null ||
                    appointmentEnd <= appointmentStart
                ) {
                    return false;
                }

                return (
                    slotStart < appointmentEnd &&
                    slotEnd > appointmentStart
                );
            });

            if (isBooked) {
                setSlotRowBooked(row);
            } else {
                // Keep other slots in the shift green ("Available" / "Book Slot");
                // opening the modal for a second slot in the same shift displays the limit message.
                setSlotRowAvailable(row, shift, displayedTime);
            }
        });
    });

    const activeDay = selectedDate.toLocaleDateString("en-US", {
        weekday: "long"
    }).toLowerCase();
    updateAvailableSlotsHeading(dateValue, activeDay, isFullDayLeaveOnDate(dateValue));
}

function markSlotBookedImmediately(shiftId, displayedTime, appointmentDate, result) {
    const row = findSlotRow(shiftId, displayedTime);
    if (row) setSlotRowBooked(row);

    if (!Array.isArray(window.opdAppointmentsData)) {
        window.opdAppointmentsData = [];
    }

    const shift = shiftsData.find((item) => Number(item.id) === Number(shiftId));
    const timeParts = String(displayedTime || "").split("-");
    const start = timeParts[0] ? timeParts[0].trim().replace(/\./g, ":") : "";
    const end = timeParts[1] ? timeParts[1].trim().replace(/\./g, ":") : "";

    window.opdAppointmentsData.push({
        date: appointmentDate,
        start: start.length === 5 ? start + ":00" : start,
        end: end.length === 5 ? end + ":00" : end,
        status: "booked",
        patient_user_id: Number(window.opdCurrentUserId || 0),
        appointment_id: result && result.appointment_id ? result.appointment_id : null,
        medical_firm_id: shift ? shift.medical_firm_id : null,
        doctor_user_id: shift ? shift.doctor_user_id : null
    });

    refreshSlotStatusesForSelectedDate();
}

window.confirmBooking = async function () {
    const patientName = String(
        window.opdPatientName ||
        document.getElementById("patientFullName")?.value ||
        ""
    ).trim();

    const errorBox = document.getElementById("bookingError");
    const button = document.getElementById("confirmBookingButton");

    const displayedTime = document
        .getElementById("selectedTimeDisplay")
        ?.textContent.trim();

    const appointmentDate = document
        .getElementById("appointmentDateInput")
        ?.value;

    const shiftId = window.selectedBookingShiftId;

    const shift = shiftsData.find(
        (item) => Number(item.id) === Number(shiftId)
    );

    function showError(message) {
        if (/digibalance|insufficient/i.test(String(message || ""))) {
            openInsufficientBalanceModal(message);
            return;
        }

        if (errorBox) {
            errorBox.textContent = message;
            errorBox.classList.remove("hidden");
        } else {
            alert(message);
        }
    }

    if (!patientName) {
        showError("Patient name could not be loaded. Please sign in again.");
        return;
    }

    if (!/^[A-Za-z ]+$/.test(patientName)) {
        showError("Patient name can contain only letters and spaces.");
        return;
    }

    if (!shift) {
        showError("Selected schedule not found. Please reload the page.");
        return;
    }

    if (!appointmentDate || !displayedTime) {
        showError("Please select an appointment date and time.");
        return;
    }

    if (shiftAlreadyBookedByUser(shift, appointmentDate)) {
        showError(ONE_SLOT_PER_SHIFT_MSG);
        if (button) button.disabled = true;
        refreshSlotStatusesForSelectedDate();
        return;
    }

    const timeParts = displayedTime.split("-");
    if (timeParts.length !== 2) {
        showError("Invalid appointment time. Please select the slot again.");
        return;
    }

    const slotStart = timeParts[0].trim().replace(/\./g, ":");
    if (!/^\d{2}:\d{2}$/.test(slotStart)) {
        showError("Invalid appointment start time.");
        return;
    }

    if (isSlotExpired(appointmentDate, displayedTime)) {
        showError("This appointment slot has passed and is no longer available. Please select another slot.");
        refreshSlotStatusesForSelectedDate();
        return;
    }

    const slotType = String(shift.type || "").trim().toLowerCase();
    const isTestReport = Boolean(shift.is_test_report) || slotType === "patient test report";
    const appliedFee = isTestReport
        ? 0
        : Number(
            shift.opd_fee !== undefined && shift.opd_fee !== null
                ? shift.opd_fee
                : (window.baseOpdBookingFee ?? 0)
        );

    const payload = {
        schedule_id: Number(shift.database_id),
        doctor_user_id: Number(shift.doctor_user_id),
        doctor_user_id2: String(shift.doctor_user_id2 ?? ""),
        doctor_choice_id: String(shift.doctor_choice_id ?? ""),
        medical_firm_id: Number(shift.medical_firm_id),
        patient_full_name: patientName,
        appointment_date: appointmentDate,
        slot_start: slotStart,
        slot_end: timeParts[1].trim().replace(/\./g, ":"),
        slot_description: String(shift.type ?? ""),
        is_test_report: isTestReport,
        opd_fee: appliedFee
    };

    if (button) {
        button.disabled = true;
        button.textContent = "Booking...";
    }

    if (errorBox) {
        errorBox.textContent = "";
        errorBox.classList.add("hidden");
    }

    try {
        const response = await fetch(
            "../api/opd-booking/save-appointment.php",
            {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify(payload)
            }
        );

        const responseText = await response.text();
        let result;

        try {
            result = JSON.parse(responseText);
        } catch {
            throw new Error(
                "API returned an invalid response. Check the PHP error log."
            );
        }

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Unable to book the appointment."
            );
        }

        const successTimeSlot = document.getElementById("successTimeSlot");
        if (successTimeSlot) {
            successTimeSlot.textContent =
                "Your confirmed appointment Time Slot: " + displayedTime;
        }

        const successArrivalMessage = document.getElementById("successArrivalMessage");
        if (successArrivalMessage) {
            const arrivalMode = String(shift.patient_arrival_mode || "")
                .trim()
                .toLowerCase();
            const arrivalMinutes =
                parseInt(shift.patient_arrival_before_minutes, 10) || 0;

            if (arrivalMode === "advance" && arrivalMinutes > 0) {
                successArrivalMessage.textContent =
                    `Please come ${arrivalMinutes} ${
                        arrivalMinutes === 1 ? "minute" : "minutes"
                    } before your appointment Time Slot.`;
            } else if (arrivalMode === "right_time") {
                successArrivalMessage.textContent =
                    "Please arrive on the right time of your appointment Time Slot.";
            } else {
                successArrivalMessage.textContent =
                    "Please arrive at your exact appointment Time Slot.";
            }
        }

        const reference = document.querySelector("#successModal .font-mono");
        if (reference) {
            reference.textContent = "#HH-OPD-" + result.appointment_id;
        }

        markSlotBookedImmediately(shiftId, displayedTime, appointmentDate, result);
        showSuccessModal();
    } catch (error) {
        console.error("Appointment booking error:", error);
        showError(error.message);
    } finally {
        if (button) {
            const stillBookedInShift = Boolean(
                shift && appointmentDate && shiftAlreadyBookedByUser(shift, appointmentDate)
            );
            button.disabled = stillBookedInShift;
            button.textContent = "Confirm Booking";
        }
    }
};

window.setInterval(() => {
    refreshSlotStatusesForSelectedDate();
}, 30000);