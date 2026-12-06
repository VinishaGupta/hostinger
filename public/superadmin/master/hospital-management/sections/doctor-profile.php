<?php
/*
==========================================================
                DOCTOR PROFILE
                HOSPITAL MANAGEMENT
==========================================================

Frontend development version.

BACKEND INTEGRATION:

Doctor information should eventually be retrieved from:

GET /api/hospital-management/my-profile

The backend should return the authenticated doctor's
complete profile.

This page is READ ONLY for the doctor.

The profile structure intentionally follows the same
doctor information structure used by:

Hospital Admin
    -> Doctors
        -> Add Doctor

==========================================================
*/
?>

<div class="hm-doctor-profile-section">
<style>
/* ==========================================
   DOCTOR PROFILE PHOTO
========================================== */

.hm-profile-photo-field {
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 18px;
    margin-bottom: 8px;
    background: #f5f9fc;
    border: 1px solid #e2edf5;
    border-radius: 12px;
}

.hm-profile-photo-wrapper {
    width: 105px;
    height: 105px;
    flex-shrink: 0;
    overflow: hidden;
    border-radius: 12px;
    border: 3px solid #ffffff;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.12);
    background: #e8f1f8;
}

.hm-profile-photo-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hm-profile-photo-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #087f8c;
    font-size: 42px;
}

.hm-profile-photo-info {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.hm-profile-photo-info strong {
    font-size: 16px;
    color: #163a4a;
}

.hm-profile-photo-info span {
    font-size: 13px;
    color: #718096;
}

@media (max-width: 576px) {
    .hm-profile-photo-field {
        padding: 14px;
        gap: 14px;
    }

    .hm-profile-photo-wrapper {
        width: 85px;
        height: 85px;
    }

    .hm-profile-photo-placeholder {
        font-size: 34px;
    }
}
</style>

    <!-- ==================================================
                        PROFILE HEADER
    =================================================== -->

    <div class="hm-profile-header-card">

        <div class="hm-profile-header-left">

            <div class="hm-profile-large-avatar">

                <i class="fa-solid fa-user-doctor"></i>

            </div>

            <div class="hm-profile-header-info">

                <span class="hm-profile-label">
                    DOCTOR PROFILE
                </span>

                <h2 id="doctorProfileName">
                    Dr. Rahul Mahesh Sharma
                </h2>

                <p id="doctorProfileProfession">
                    Physician
                </p>

                <div class="hm-profile-meta">

                    <span>
                        <i class="fa-solid fa-id-card"></i>
                        Choice ID:
                        <strong id="doctorProfileChoiceId">
                            CH-10001
                        </strong>
                    </span>

                    <span>
                        <i class="fa-solid fa-circle-check"></i>
                        Verified Doctor
                    </span>

                </div>

            </div>

        </div>

    </div>


    <!-- ==================================================
                    PERSONAL INFORMATION
    =================================================== -->

    <div class="hm-profile-card">

        <div class="hm-profile-card-header">

            <div class="hm-profile-card-icon">
                <i class="fa-solid fa-user"></i>
            </div>

            <div>

                <h3>
                    Personal Information
                </h3>

                <p>
                    Basic personal information of the doctor.
                </p>

            </div>

        </div>


        <div class="hm-profile-grid">
                        <!-- DOCTOR PROFILE PHOTO -->
            
            <div class="hm-profile-photo-field hm-profile-field-full">
            
                <div class="hm-profile-photo-wrapper">
            
                    <img
                        id="doctorProfilePhoto"
                        src=""
                        alt="Doctor Profile Photo"
                        style="display:none;"
                    >
            
                    <div
                        id="doctorPhotoPlaceholder"
                        class="hm-profile-photo-placeholder"
                    >
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>
            
                </div>
            
                <div class="hm-profile-photo-info">
            
                    <strong>Profile Photo</strong>
            
                    <span>
                        Doctor's registered profile photograph
                    </span>
            
                </div>
            
            </div>


            <div class="hm-profile-field">

                <span class="hm-profile-field-label">
                    First Name
                </span>

                <strong id="doctorFirstName">
                    Rahul
                </strong>

            </div>


            <div class="hm-profile-field">

                <span class="hm-profile-field-label">
                    Middle Name
                </span>

                <strong id="doctorMiddleName">
                    Mahesh
                </strong>

            </div>


            <div class="hm-profile-field">

                <span class="hm-profile-field-label">
                    Last Name
                </span>

                <strong id="doctorLastName">
                    Sharma
                </strong>

            </div>


            <div class="hm-profile-field">

                <span class="hm-profile-field-label">
                    Gender
                </span>

                <strong id="doctorGender">
                    Male
                </strong>

            </div>


            <div class="hm-profile-field">

                <span class="hm-profile-field-label">
                    Date of Birth
                </span>

                <strong id="doctorDob">
                    15 March 1985
                </strong>

            </div>


            <div class="hm-profile-field">

                <span class="hm-profile-field-label">
                    Aadhaar Number
                </span>

                <strong id="doctorAadhaar">
                    XXXX XXXX 9012
                </strong>

            </div>


            <div class="hm-profile-field hm-profile-field-full">

                <span class="hm-profile-field-label">
                    Current Address
                </span>

                <strong id="doctorAddress">
                    123, Medical Campus Road, Near Central Hospital,
                    Nagpur, Maharashtra, India - 440001
                </strong>

            </div>


            <div class="hm-profile-field hm-profile-field-full">

                <span class="hm-profile-field-label">
                    Languages Known
                </span>

                <div
                    class="hm-profile-language-list"
                    id="doctorLanguages"
                >

                    <span class="hm-profile-language">
                        English
                    </span>

                    <span class="hm-profile-language">
                        Hindi
                    </span>

                    <span class="hm-profile-language">
                        Marathi
                    </span>

                </div>

            </div>

        </div>

    </div>


    <!-- ==================================================
                        PAN INFORMATION
    =================================================== -->

    <div class="hm-profile-two-column">


        <div class="hm-profile-card">

            <div class="hm-profile-card-header">

                <div class="hm-profile-card-icon">
                    <i class="fa-solid fa-address-card"></i>
                </div>

                <div>

                    <h3>
                        Document Info (PAN)
                    </h3>

                    <p>
                        Permanent Account Number information.
                    </p>

                </div>

            </div>


            <div class="hm-profile-document-number">

                <span>
                    PAN Number
                </span>

                <strong id="doctorPanNumber">
                    ABCDE1234F
                </strong>

            </div>

        </div>


        <div class="hm-profile-card">

            <div class="hm-profile-card-header">

                <div class="hm-profile-card-icon">
                    <i class="fa-regular fa-image"></i>
                </div>

                <div>

                    <h3>
                        PAN Card
                    </h3>

                    <p>
                        PAN card document.
                    </p>

                </div>

            </div>


            <div
                class="hm-profile-document-preview"
                id="doctorPanPreview"
            >

                <div class="hm-profile-document-placeholder">

                    <i class="fa-regular fa-file-image"></i>

                    <span>
                        PAN card document
                    </span>

                    <small>
                        Available from backend
                    </small>

                </div>

            </div>

        </div>

    </div>


    
    <!-- ALL USER DOCUMENTS -->
    <div class="hm-profile-card">
        <div class="hm-profile-card-header">
            <div class="hm-profile-card-icon">
                <i class="fa-solid fa-folder-open"></i>
            </div>
            <div>
                <h3>All User Documents</h3>
                <p>PAN, driving licence, passport and other uploaded documents.</p>
            </div>
        </div>
    
        <div id="doctorAllDocuments" class="hm-profile-documents-grid">
            <p>Loading documents...</p>
        </div>
    </div>


    <!-- ==================================================
                        QUALIFICATIONS
    =================================================== -->

    <div class="hm-profile-card">

        <div class="hm-profile-card-header">

            <div class="hm-profile-card-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>

            <div>

                <h3>
                    Qualification
                </h3>

                <p>
                    Educational and medical qualifications.
                </p>

            </div>

        </div>


        <div class="hm-profile-table-wrapper">

            <table class="hm-profile-table">

                <thead>

                    <tr>

                        <th>
                            Sr.
                        </th>

                        <th>
                            Qualification
                        </th>

                        <th>
                            Board / University
                        </th>

                        <th>
                            Year of Passing
                        </th>

                        <th>
                            Document
                        </th>

                    </tr>

                </thead>

                <tbody id="doctorQualificationTable">

                    <tr>

                        <td>
                            1
                        </td>

                        <td>
                            <strong>
                                MBBS
                            </strong>
                        </td>

                        <td>
                            Maharashtra University of Health Sciences
                        </td>

                        <td>
                            2014
                        </td>

                        <td>

                            <button
                                type="button"
                                class="hm-profile-view-button"
                            >

                                <i class="fa-regular fa-eye"></i>

                                View

                            </button>

                        </td>

                    </tr>

                    <tr>

                        <td>
                            2
                        </td>

                        <td>
                            <strong>
                                MD - Medicine
                            </strong>
                        </td>

                        <td>
                            Maharashtra University of Health Sciences
                        </td>

                        <td>
                            2017
                        </td>

                        <td>

                            <button
                                type="button"
                                class="hm-profile-view-button"
                            >

                                <i class="fa-regular fa-eye"></i>

                                View

                            </button>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>


    <!-- ==================================================
                        CERTIFICATES
    =================================================== -->

    <div class="hm-profile-card">

        <div class="hm-profile-card-header">

            <div class="hm-profile-card-icon">
                <i class="fa-solid fa-certificate"></i>
            </div>

            <div>

                <h3>
                    All Certificates
                </h3>

                <p>
                    Professional and medical certificates.
                </p>

            </div>

        </div>


        <div
            class="hm-profile-certificates"
            id="doctorCertificates"
        >

            <div class="hm-profile-certificate-card">

                <div class="hm-profile-certificate-icon">

                    <i class="fa-solid fa-file-certificate"></i>

                </div>

                <strong>
                    Medical Registration Certificate
                </strong>

                <button
                    type="button"
                    class="hm-profile-view-button"
                >

                    <i class="fa-regular fa-eye"></i>

                    View Certificate

                </button>

            </div>


            <div class="hm-profile-certificate-card">

                <div class="hm-profile-certificate-icon">

                    <i class="fa-solid fa-file-certificate"></i>

                </div>

                <strong>
                    Internship Certificate
                </strong>

                <button
                    type="button"
                    class="hm-profile-view-button"
                >

                    <i class="fa-regular fa-eye"></i>

                    View Certificate

                </button>

            </div>


            <div class="hm-profile-certificate-card">

                <div class="hm-profile-certificate-icon">

                    <i class="fa-solid fa-file-certificate"></i>

                </div>

                <strong>
                    Additional Medical Certificate
                </strong>

                <button
                    type="button"
                    class="hm-profile-view-button"
                >

                    <i class="fa-regular fa-eye"></i>

                    View Certificate

                </button>

            </div>

        </div>

    </div>


    <!-- ==================================================
                    PROFESSIONAL INFORMATION
    =================================================== -->

    <div class="hm-profile-card">

        <div class="hm-profile-card-header">

            <div class="hm-profile-card-icon">
                <i class="fa-solid fa-user-doctor"></i>
            </div>

            <div>

                <h3>
                    Profession / Category
                </h3>

                <p>
                    Professional classification and specialization.
                </p>

            </div>

        </div>


        <div class="hm-profile-grid">

            <div class="hm-profile-field">

                <span class="hm-profile-field-label">
                    Category
                </span>

                <strong id="doctorProfessionCategory">
                    Medical
                </strong>

            </div>


            <div class="hm-profile-field">

                <span class="hm-profile-field-label">
                    Main Profession
                </span>

                <strong id="doctorMainProfession">
                    Physician
                </strong>

            </div>


            <div class="hm-profile-field">

                <span class="hm-profile-field-label">
                    Sub Profession
                </span>

                <strong id="doctorSubProfession">
                    General Medicine
                </strong>

            </div>

        </div>

    </div>


    <!-- ==================================================
                        SCHEDULE INFO
    =================================================== -->

    <div class="hm-profile-card">

        <div class="hm-profile-card-header">

            <div class="hm-profile-card-icon">
                <i class="fa-regular fa-calendar-days"></i>
            </div>

            <div>

                <h3>
                    Schedule Information
                </h3>

                <p>
                    Doctor's registered professional schedule.
                </p>

            </div>

        </div>


        <div class="hm-profile-table-wrapper">

            <table class="hm-profile-table">

                <thead>

                    <tr>

                        <th>
                            Sr.
                        </th>

                        <th>
                            Day
                        </th>

                        <th>
                            From Time
                        </th>

                        <th>
                            To Time
                        </th>

                        <th>
                            Description
                        </th>

                    </tr>

                </thead>

                <tbody id="doctorScheduleTable">

                    <tr>

                        <td>1</td>

                        <td>
                            Monday
                        </td>

                        <td>
                            09:00 AM
                        </td>

                        <td>
                            01:00 PM
                        </td>

                        <td>
                            Morning OPD
                        </td>

                    </tr>

                    <tr>

                        <td>2</td>

                        <td>
                            Tuesday
                        </td>

                        <td>
                            09:00 AM
                        </td>

                        <td>
                            01:00 PM
                        </td>

                        <td>
                            Morning OPD
                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>


    <!-- ==================================================
                        EXPERIENCE
    =================================================== -->

    <div class="hm-profile-card">

        <div class="hm-profile-card-header">

            <div class="hm-profile-card-icon">
                <i class="fa-solid fa-briefcase"></i>
            </div>

            <div>

                <h3>
                    Experience Information
                </h3>

                <p>
                    Professional experience and employment history.
                </p>

            </div>

        </div>


        <div class="hm-profile-table-wrapper">

            <table class="hm-profile-table">

                <thead>

                    <tr>

                        <th>
                            Sr.
                        </th>

                        <th>
                            Description / Organization
                        </th>

                        <th>
                            Country / Town
                        </th>

                        <th>
                            From
                        </th>

                        <th>
                            To
                        </th>

                    </tr>

                </thead>

                <tbody id="doctorExperienceTable">

                    <tr>

                        <td>
                            1
                        </td>

                        <td>
                            Internship - Government Medical Hospital
                        </td>

                        <td>
                            India / Nagpur
                        </td>

                        <td>
                            2008
                        </td>

                        <td>
                            2009
                        </td>

                    </tr>

                    <tr>

                        <td>
                            2
                        </td>

                        <td>
                            Resident Doctor - ABC Hospital
                        </td>

                        <td>
                            India / Mumbai
                        </td>

                        <td>
                            2009
                        </td>

                        <td>
                            2012
                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>


</div>