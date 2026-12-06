<div class="hm-card bd-page" id="bookingDurationPage">

    <div class="bd-heading">
        <div class="bd-icon">
            <i class="fa-regular fa-calendar-days"></i>
        </div>

        <div>
            <h2>Appointment Booking Window</h2>
            <p>Choose how far in advance patients can book appointments.</p>
        </div>
    </div>

    <div class="bd-info">
        <i class="fa-solid fa-circle-info"></i>
        <span>
            Choose a duration in days or months. The maximum booking
            window is 3 calendar months from the current date.
        </span>
    </div>

    <div class="bd-field-heading">Select Booking Duration</div>

    <div class="bd-options">

        <label class="bd-option">
            <input type="radio" name="bookingDuration" value="1">
            <span class="bd-option-content">
                <i class="fa-regular fa-calendar"></i>
                <strong>1 Month</strong>
                <small>Open appointments for 1 month</small>
            </span>
        </label>

        <label class="bd-option">
            <input type="radio" name="bookingDuration" value="2">
            <span class="bd-option-content">
                <i class="fa-regular fa-calendar"></i>
                <strong>2 Months</strong>
                <small>Open appointments for 2 months</small>
            </span>
        </label>

        <label class="bd-option">
            <input type="radio" name="bookingDuration" value="3">
            <span class="bd-option-content">
                <i class="fa-regular fa-calendar-check"></i>
                <strong>3 Months</strong>
                <small>Maximum booking period</small>
                <span class="bd-max-label">Maximum allowed</span>
            </span>
        </label>

        <label class="bd-option bd-custom-option">
            <input type="radio" name="bookingDuration" value="custom">

            <span class="bd-option-content">
                <i class="fa-regular fa-calendar-plus"></i>
                <strong>Custom Days</strong>
                <small>Choose a specific number of days</small>

                <input
                    type="number"
                    id="bdCustomDays"
                    min="1"
                    step="1"
                    placeholder="e.g. 12 or 18"
                    aria-label="Custom booking duration in days"
                >
                <small id="bdCustomLimit"></small>
            </span>
        </label>

    </div>

    <div class="bd-preview">
        <div>
            <span>Booking starts</span>
            <strong id="bdStartDate">--</strong>
        </div>

        <div>
            <span>Booking window ends</span>
            <strong id="bdEndDate">--</strong>
        </div>
    </div>

    <p class="bd-message" id="bdMessage" aria-live="polite"></p>

    <div class="bd-actions">
        <button type="button" class="hm-button-primary" id="bdSaveButton">
            <i class="fa-solid fa-check"></i>
            Save Booking Duration
        </button>
    </div>

</div>