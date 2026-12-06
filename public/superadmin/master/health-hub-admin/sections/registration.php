<div class="section-card">

    <div class="section-header">

        <h2>

            Medical Firm Registration

        </h2>

        <p>

            Register your medical firm to become part of the Health Hub platform.

        </p>

    </div>
        <form
            id="registrationForm"
            enctype="multipart/form-data">

            <!-- ==========================================
                        LOGIN DETAILS
            =========================================== -->

            <div class="form-block">

                <h3>

                    <i class="fa-solid fa-user-lock"></i>

                    Login Details

                </h3>

                <div class="form-grid">

                    <div class="input-group">

                        <label>

                            Email Address *

                        </label>

                        <input
                            type="email"
                            id="loginEmail"
                            name="email"
                            readonly>

                    </div>

                    <div class="input-group">

                        <label>

                            Password <span class="required">*</span>

                        </label>

                        <input
                            type="password"
                            id="confirmPassword"
                            name="password"
                            autocomplete="current-password"
                            required>

                    </div>

                </div>

            </div>

<!-- ==========================================
        MEDICAL FIRM DETAILS
========================================== -->

<div class="form-block">

    <h3>

        <i class="fa-solid fa-hospital"></i>

        Medical Firm Details

    </h3>

    <div class="form-grid">

        <!-- ==========================================
                BY DR. FAMILY NAME
        =========================================== -->

        <div class="input-group">

            <label>

                By Dr. Family Name (If Any)

            </label>

            <input
                type="text"
                name="dr_family_name"
                placeholder="Dr. Pande's">

        </div>

        <!-- EMPTY RIGHT SIDE -->

        <div class="input-group empty-field">

        </div>


        <!-- ==========================================
                REGISTERED MEDICAL FIRM NAME
        =========================================== -->

        <div class="input-group">

            <label>

                Registered Medical Firm Name
                <span class="required">*</span>

            </label>

            <input
                type="text"
                name="firm_name"
                placeholder="Sky Earth Hospital"
                required>

        </div>


        <!-- ==========================================
                SHORT DESCRIPTION
        =========================================== -->

        <div class="input-group">

            <label>

                Short Description of Registered Medical Firm
                (If Any)

            </label>

            <textarea
                name="short_description"
                placeholder="Plastic Surgery & Cardiology Center"></textarea>

        </div>


        <!-- ==========================================
                MEDICAL FIRM SHORT NAME
        =========================================== -->

        <div class="input-group">

            <label>

                Medical Firm Short Name (If Any)

            </label>

            <input
                type="text"
                name="firm_short_name"
                placeholder="SEH">

        </div>


        <!-- ==========================================
                MANAGED BY
        =========================================== -->

        <div class="input-group">

            <label>

                Managed By (If Any Charitable Socity)

            </label>

            <input
                type="text"
                name="managed_by"
                placeholder="e.g. India Youth Old Welfare Society, New Delhi">

        </div>


        <!-- ==========================================
                REGISTRATION NUMBER
        =========================================== -->

        <div class="input-group">

            <label>

                Registration Number
                <span class="required">*</span>

            </label>

            <input
                type="text"
                name="registration_number"
                placeholder="Registration Number"
                required>

        </div>


        <!-- ==========================================
                MEDICAL FIRM LOGO
        =========================================== -->

        <div class="input-group">

            <label>

                Medical Firm Logo (If Any)

            </label>

            <input
                type="file"
                id="firmLogo"
                name="firm_logo"
                accept=".jpg,.jpeg,.png,.webp">
                <img id="firmLogoPreview" alt="Hospital Logo" style="display:none; max-width:120px; margin-top:10px;">

        </div>


        <!-- ==========================================
                ESTABLISHMENT DATE
        =========================================== -->

        <div class="input-group full">

            <label>

                Establishment Date
                <span class="required">*</span>

            </label>

            <div style="display:flex; gap:10px;">

                <select name="establishment_day">

                    <option value="">Day</option>

                </select>

                <select name="establishment_month">

                    <option value="">Month</option>

                    <option value="1">January</option>
                    <option value="2">February</option>
                    <option value="3">March</option>
                    <option value="4">April</option>
                    <option value="5">May</option>
                    <option value="6">June</option>
                    <option value="7">July</option>
                    <option value="8">August</option>
                    <option value="9">September</option>
                    <option value="10">October</option>
                    <option value="11">November</option>
                    <option value="12">December</option>

                </select>

                <input
                    type="number"
                    name="establishment_year"
                    placeholder="Year"
                    min="1800"
                    max="2100">

            </div>

        </div>


        <!-- ==========================================
                REGISTRATION CERTIFICATE
        =========================================== -->

        <div class="input-group full">

            <label>

                Registration Certificate

            </label>

            <input
                type="file"
                name="registration_certificate"
                accept=".pdf,.jpg,.jpeg,.png">
<img id="registrationCertificatePreview" alt="Registration Certificate" style="display:none; max-width:180px; margin-top:10px;">
        </div>

    </div>

</div>
            <!-- ==========================================
                        WEBSITE & LOCATION
                ========================================== -->

                <div class="form-block">

                    <h3>

                        <i class="fa-solid fa-globe"></i>

                        Website & Location

                    </h3>

                    <p>

                        Provide your hospital's website and Google Map location.

                    </p>

                    <div class="form-grid">

                        <div class="input-group">

                            <label>

                                Website Link (If Any)

                            </label>

                            <input
                                type="url"
                                name="website_link"
                                placeholder="https://www.example.com">

                        </div>

                        <div class="input-group">
                            <label>
                                Google Map Link
                                <span class="required">*</span>
                            </label>
                        
                            <div style="display: flex; align-items: center; gap: 10px; width: 100%;">
                        
                                <input
                                    type="url"
                                    name="google_map_link"
                                    id="googleMapLink"
                                    placeholder="https://maps.google.com/..."
                                    required
                                    style="
                                        flex: 1;
                                        min-width: 0;
                                        box-sizing: border-box;
                                    "
                                >
                        
                                <a
                                    href="https://maps.google.com/"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    style="
                                        display: inline-flex;
                                        align-items: center;
                                        justify-content: center;
                                        gap: 8px;
                                        padding: 12px 18px;
                                        min-height: 44px;
                                        box-sizing: border-box;
                                        background-color: #0877e8;
                                        color: #ffffff;
                                        border: 1px solid #0877e8;
                                        border-radius: 6px;
                                        font-size: 14px;
                                        font-weight: 600;
                                        font-family: Arial, sans-serif;
                                        text-decoration: none;
                                        white-space: nowrap;
                                        cursor: pointer;
                                    "
                                >
                                    <i class="fa-solid fa-map-location-dot"></i>
                                    Open Google Maps
                                </a>
                        
                            </div>
                        </div>

                    </div>

                </div>

<!-- ==========================================
        CONTACT DETAILS
========================================== -->

<div class="form-block">

    <h3>

        <i class="fa-solid fa-phone"></i>

        Medical Firm Contact Details

    </h3>

    <p style="font-size: 12px; color: #64748b; margin-top: -6px; margin-bottom: 14px;">
        Only selected will be shown to user.
    </p>

    <div class="form-grid">

        <div class="input-group">

            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                <input
                    type="checkbox"
                    name="show_std_code"
                    value="1"
                    checked
                    style="width: 16px; height: 16px; accent-color: #0877e8; cursor: pointer;"
                >
                <span>Medical Firm STD Code</span>
            </label>

            <input
                type="text"
                id="stdCode"
                name="std_code"
                placeholder="022">

        </div>

        <div class="input-group">

            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                <input
                    type="checkbox"
                    name="show_landline_number"
                    value="1"
                    checked
                    style="width: 16px; height: 16px; accent-color: #0877e8; cursor: pointer;"
                >
                <span>Medical Firm Landline Number</span>
            </label>

            <input
                type="text"
                id="landlineNumber"
                name="landline_number"
                placeholder="Landline Number">

        </div>

        <div class="input-group">

            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                <input
                    type="checkbox"
                    name="show_medical_firm_email"
                    value="1"
                    checked
                    style="width: 16px; height: 16px; accent-color: #0877e8; cursor: pointer;"
                >
                <span>Medical Firm Email</span>
            </label>

            <input
                type="email"
                name="medical_firm_email"
                placeholder="hospital@example.com">

        </div>

        <div class="input-group">

            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                <input
                    type="checkbox"
                    name="show_mobile_number"
                    value="1"
                    checked
                    style="width: 16px; height: 16px; accent-color: #0877e8; cursor: pointer;"
                >
                <span>
                    Medical Firm Mobile Number
                    <span class="required">*</span>
                </span>
            </label>

            <input
                type="tel"
                name="mobile_number"
                maxlength="10"
                pattern="[0-9]{10}"
                placeholder="9876543210"
                required>

        </div>

    </div>

</div>
       <!-- ==========================================
                    MEDICAL FIRM ADDRESS
            ========================================== -->

            <div class="form-block">

                <h3>

                    <i class="fa-solid fa-location-dot"></i>

                    Medical Firm Address

                </h3>
                <p>
                    (If your hospital is shited to new address then, fill new address here and previous address in previous address section.)
                </p>


                <div class="form-grid">

                    <!-- STATE -->

                    <div class="input-group">

                        <label>

                            State <span class="required">*</span>

                        </label>

                        <select
                            name="state"
                            required>

                            <option value="">

                                Select State

                            </option>

                        </select>

                    </div>

                    <!-- DISTRICT -->

                    <div class="input-group">

                        <label>

                            District <span class="required">*</span>

                        </label>

                        <select
                            name="district"
                            required>

                            <option value="">

                                Select District

                            </option>

                        </select>

                    </div>

                    <!-- TALUKA -->

                    <div class="input-group">

                        <label>

                            Taluka <span class="required">*</span>

                        </label>

                        <select
                            name="taluka"
                            required>

                            <option value="">

                                Select Taluka

                            </option>

                        </select>

                    </div>

                    <!-- VILLAGE -->

                    <div class="input-group">

                        <label>

                            Village / City
                            <span class="required">*</span>

                        </label>

                        <select
                            name="village"
                            required>

                            <option value="">

                                Select Village

                            </option>

                        </select>

                        <input
                            type="hidden"
                            name="district_short_name"
                            id="districtShortName">

                    </div>

                    <!-- PINCODE -->

                    <div class="input-group">

                        <label>

                            Pin Code
                            <span class="required">*</span>

                        </label>

                        
                        <select
                            name="pin_code"
                            id="pinCode"
                            required
                            disabled>
                        
                            <option value="">Select Pin Code</option>
                        
                        </select>


                    </div>

                    <!-- PLOT -->

                    <div class="input-group">

                        <label>

                            Plot No / Flat No

                        </label>

                        <input
                            type="text"
                            name="plot_number"
                            placeholder="Plot No. 42">

                    </div>

                    <!-- BUILDING -->

                    <div class="input-group">

                        <label>

                            Building / Apartment Name

                        </label>

                        <input
                            type="text"
                            name="building_name"
                            placeholder="Sunrise Heights">

                    </div>

                    <!-- COLONY -->

                    <div class="input-group">

                        <label>

                            Colony

                        </label>

                        <input
                            type="text"
                            name="colony"
                            placeholder="Green Valley">

                    </div>

                    <!-- AREA -->

                    <div class="input-group">

                        <label>

                            Area

                        </label>

                        <input
                            type="text"
                            name="area"
                            placeholder="Airport Road">

                    </div>

                    <!-- LANDMARK -->

                    <div class="input-group">

                        <label>

                            Nearby Landmark

                        </label>

                        <input
                            type="text"
                            name="landmark"
                            placeholder="Nearby School">

                    </div>

                    <!-- BEHIND -->

                    <div class="input-group">

                        <label>

                            Behind

                        </label>

                        <input
                            type="text"
                            name="behind"
                            placeholder="Behind Bank">

                    </div>

                     <!--HOSPITAL CODE -->

                    <!--<div class="input-group">-->

                    <!--    <label>-->
                    <!--        Hospital Code-->
                    <!--    </label>-->

                    <!--    <input-->
                    <!--        type="text"-->
                    <!--        id="hospitalCode"-->
                    <!--        name="hospital_code"-->
                    <!--        placeholder="Auto Generated"-->
                    <!--        readonly-->
                    <!--        autocomplete="off">-->

                    <!--    <small class="field-help">-->
                    <!--        Automatically generated based on the selected address.-->
                    <!--    </small>-->

                    <!--</div>-->

                </div>

            </div>
        <!-- ==========================================
                    PREVIOUS MEDICAL FIRM ADDRESS
            ========================================== -->

            <div class="form-block">

                <h3>

                    <i class="fa-solid fa-clock-rotate-left"></i>

                    Previous Medical Firm Address (If Any)

                </h3>

                <p>

                    Fill this section only if your medical firm has been shifted from a previous location.

                </p>

                <div class="form-grid">

                    <!-- STATE -->

                    <div class="input-group">

                        <label>

                            State

                        </label>

                        <select name="old_state">

                            <option>

                                Select State

                            </option>

                        </select>

                    </div>

                    <!-- DISTRICT -->

                    <div class="input-group">

                        <label>

                            District

                        </label>

                        <select name="old_district">

                            <option>

                                Select District

                            </option>

                        </select>

                    </div>

                    <!-- TALUKA -->

                    <div class="input-group">

                        <label>

                            Taluka

                        </label>

                        <select name="old_taluka">

                            <option>

                                Select Taluka

                            </option>

                        </select>

                    </div>

                    <!-- VILLAGE -->

                    <div class="input-group">

                        <label>

                            Village / City

                        </label>

                        <select name="old_village">

                            <option>

                                Select Village

                            </option>

                        </select>

                    </div>

                    <!-- PIN CODE -->

                    <div class="input-group">

                        <label>

                            Pin Code

                        </label>

                        <select
                            name="old_pin_code"
                            id="oldPinCode">

                            <!--
                            Backend:
                            Populate previous address pin codes
                            based on selected
                            State → District → Taluka → Village.
                            -->

                            <option value="">

                                Select Pin Code

                            </option>

                        </select>

                    </div>

                    <!-- PLOT -->

                    <div class="input-group">

                        <label>

                            Plot No / Flat No

                        </label>

                        <input
                            type="text"
                            name="old_plot_number"
                            placeholder="Plot No. 42">

                    </div>

                    <!-- BUILDING -->

                    <div class="input-group">

                        <label>

                            Building / Apartment Name

                        </label>

                        <input
                            type="text"
                            name="old_building_name"
                            placeholder="Sunrise Heights">

                    </div>

                    <!-- COLONY -->

                    <div class="input-group">

                        <label>

                            Colony

                        </label>

                        <input
                            type="text"
                            name="old_colony"
                            placeholder="Green Valley">

                    </div>

                    <!-- AREA -->

                    <div class="input-group">

                        <label>

                            Area

                        </label>

                        <input
                            type="text"
                            name="old_area"
                            placeholder="Airport Road">

                    </div>

                    <!-- LANDMARK -->

                    <div class="input-group">

                        <label>

                            Nearby Landmark

                        </label>

                        <input
                            type="text"
                            name="old_landmark"
                            placeholder="Nearby School">

                    </div>

                    <!-- BEHIND -->

                    <div class="input-group">

                        <label>

                            Behind

                        </label>

                        <input
                            type="text"
                            name="old_behind"
                            placeholder="Behind Bank">

                    </div>

                </div>

            </div>

    
<!-- ==========================================
                        24 HOURS AVAILABILITY
            =========================================== -->

            <div class="form-block">

                <h3>

                    <i class="fa-solid fa-clock"></i>

                    24 Hours Service Status

                </h3>

                <p class="layout-description" style="margin-bottom: 16px;">

                    Check this option if your medical firm operates 24 hours a day. If unchecked, it will display as "Not Open 24 Hours" on your hospital home page.

                </p>

                <div class="form-grid">

                    <div class="input-group full">

                        <label
                            for="isOpen24Hours"
                            style="
                                display: inline-flex;
                                align-items: center;
                                gap: 14px;
                                padding: 14px 20px;
                                background-color: #f8fafc;
                                border: 1.5px solid #cbd5e1;
                                border-radius: 10px;
                                cursor: pointer;
                                font-size: 16px;
                                font-weight: 600;
                                color: #0f172a;
                                width: fit-content;
                                transition: border-color 0.2s ease, background-color 0.2s ease;
                            "
                        >
                            <input
                                type="checkbox"
                                name="is_open_24_hours"
                                id="isOpen24Hours"
                                value="1"
                                style="
                                    width: 22px;
                                    height: 22px;
                                    min-width: 22px;
                                    accent-color: #0877e8;
                                    cursor: pointer;
                                    margin: 0;
                                "
                            >
                            <span>Open 24 Hours</span>
                        </label>

                    </div>

                </div>

            </div>

            <!-- ==========================================
                        HOSPITAL LAYOUT MAP
            ========================================== -->

            <div class="form-block">

                <h3>

                    <i class="fa-solid fa-map"></i>

                    Hospital Layout Map

                </h3>

                <p class="layout-description">

                    Upload the hospital layout map (JPG or PNG) that helps patients
                    understand the location of different buildings, entrances,
                    parking areas and departments.

                </p>

                <div class="layout-map-wrapper">

                    <!-- LEFT -->

                    <div class="layout-upload-card">

                        <h4>

                            Upload Layout Map

                        </h4>

                        <p>

                            Upload a JPG or PNG image of your hospital layout.

                        </p>

                        <input
                            type="file"
                            name="layout_map"
                            accept=".jpg,.jpeg,.png">
                            <img id="layoutMapPreview" alt="Hospital Layout Map" style="display:none; max-width:250px; margin-top:10px;">

                    </div>

                    <!-- RIGHT -->

                    <div class="layout-example-card">

                        <h4>

                            Example Layout Map

                        </h4>

                        <img
                            src="../assets/images/layout-map-example.png"
                            alt="Hospital Layout Map Example"
                            class="layout-map-image">

                        <p>

                            This image is only for reference.
                            Upload a layout map similar to this.

                        </p>

                    </div>

                </div>

            </div>

        <!-- ==========================================
                    BUTTONS
        =========================================== -->

        <div class="button-row">

            <button
                type="reset"
                class="secondary-btn">

                Reset

            </button>

            <button
                type="submit"
                class="primary-btn">

                <i class="fa-solid fa-hospital"></i>

                Submit

            </button>

        </div>

    </form>

</div>
