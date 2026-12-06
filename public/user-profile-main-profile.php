<!-- Profile Card -->
<?php include "user-profile_card.php"; ?>

<div class="mb-3 hover-scroll-x">
    <div class="d-grid">
        <ul class="nav nav-tabs flex-nowrap text-nowrap">
            <li class="nav-item">
                <a class="nav-link btn btn-active-light btn-color-gray-600 btn-active-color-primary active rounded-bottom-0"
                    data-bs-toggle="tab" href="#kt_tab_pane_1">
                    Personal
                    <br>
                    Details
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link btn btn-active-light btn-color-gray-600 btn-active-color-primary rounded-bottom-0"
                    data-bs-toggle="tab" href="#kt_tab_pane_2">
                    Birth/Health
                    <br>
                    Information
                </a>
            </li>
            <!-- <li class="nav-item">
                <a class="nav-link btn btn-active-light btn-color-gray-600 btn-active-color-primary rounded-bottom-0"
                    data-bs-toggle="tab" href="#kt_tab_pane_9">
                    Merrage
                    <br>
                    Information
                </a>
            </li> -->
            <!-- <li class="nav-item">
                <a class="nav-link btn btn-active-light btn-color-gray-600 btn-active-color-primary rounded-bottom-0"
                    data-bs-toggle="tab" href="#kt_tab_pane_3">
                    General
                    <br>
                    Information
                </a>
            </li> -->
            <li class="nav-item">
                <a class="nav-link btn btn-active-light btn-color-gray-600 btn-active-color-primary rounded-bottom-0"
                    data-bs-toggle="tab" href="#kt_tab_pane_4">
                    Address
                    <br>
                    Information
                </a>
            </li>
            <!-- <li class="nav-item">
                <a class="nav-link btn btn-active-light btn-color-gray-600 btn-active-color-primary rounded-bottom-0"
                    data-bs-toggle="tab" href="#kt_tab_pane_5">
                    Education
                    <br>
                    Information
                </a>
            </li> -->
            <!-- <li class="nav-item">
                <a class="nav-link btn btn-active-light btn-color-gray-600 btn-active-color-primary rounded-bottom-0"
                    data-bs-toggle="tab" href="#kt_tab_pane_6">
                    Working
                    <br>
                    Information
                </a>
            </li> -->
            <!-- <li class="nav-item">
                <a class="nav-link btn btn-active-light btn-color-gray-600 btn-active-color-primary rounded-bottom-0"
                    data-bs-toggle="tab" href="#kt_tab_pane_7">
                    Bank General
                    <br>
                    Information
                </a>
            </li> -->
            <!-- <li class="nav-item">
                <a class="nav-link btn btn-active-light btn-color-gray-600 btn-active-color-primary rounded-bottom-0"
                    data-bs-toggle="tab" href="#kt_tab_pane_8">
                    Insurance
                    <br>
                    Details
                </a>
            </li> -->
        </ul>
    </div>
</div>

<div class="tab-content" id="myTabContent">

    <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel">
        <div class="row g-5 mb-4">
            <h4>Add Your full Name in English only</h4>

            <div class="col-md-4">
                <label for="firstName" class="form-label fw-bold">First Name:</label>
                <input type="text" class="form-control form-control-solid" id="firstName" placeholder="Enter First Name" />
            </div>
            <div class="col-md-4">
                <label for="middleName" class="form-label fw-bold">Middle Name:</label>
                <input type="text" class="form-control form-control-solid" id="middleName" placeholder="Enter Middle Name" />
            </div>
            <div class="col-md-4">
                <label for="lastName" class="form-label fw-bold">Last Name:</label>
                <input type="text" class="form-control form-control-solid" id="lastName" placeholder="Enter Last Name" />
            </div>

            <h4>Add Your full Name in Your Mother Tongue!</h4>
            <div class="col-md-4">
                <label for="motherFirstName" class="form-label fw-bold">First Name:</label>
                <input type="text" class="form-control form-control-solid" id="motherFirstName" placeholder="Enter First Name in Your Mother Tongue" />
            </div>
            <div class="col-md-4">
                <label for="motherMiddleName" class="form-label fw-bold">Middle Name:</label>
                <input type="text" class="form-control form-control-solid" id="motherMiddleName" placeholder="Enter Middle Name in Your Mother Tongue" />
            </div>
            <div class="col-md-4">
                <label for="motherLastName" class="form-label fw-bold">Last Name:</label>
                <input type="text" class="form-control form-control-solid" id="motherLastName" placeholder="Enter Last Name in Your Mother Tongue" />
            </div>
            <div class="col-md-4">
                <label for="motherTongue" class="form-label fw-bold">Mother Tongue:</label>
                <input type="text" class="form-control form-control-solid" id="motherTongue" placeholder="Enter Your Mother Tongue" />
            </div>

            <div class="col-md-4">
                <label for="mobileNo" class="form-label fw-bold">Mobile No.:</label>
                <input type="text" class="form-control form-control-solid" id="mobileNo" placeholder="Enter Your Mobile Number" />
            </div>
            <div class="col-md-4">
                <label for="email" class="form-label fw-bold">Email:</label>
                <input type="email" class="form-control form-control-solid" id="email" placeholder="Enter Your Email" />
            </div>

            <div class="col-md-4">
                <label for="gender" class="form-label fw-bold">Gender:</label>
                <select class="form-control form-control-solid" id="gender">
                    <option>Select Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="adharno" class="form-label fw-bold">Adhar No:</label>
                <input type="text" class="form-control form-control-solid" id="adharno" placeholder="Enter adhar no" />
            </div>
        </div>


        <div class="d-flex justify-content-center">
            <button class="btn btn-light-primary hover-scale">
                <i class="fa-solid fa-download"></i>save
            </button>
        </div>
    </div>

    <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel">
        <div class="row g-5 mb-4">
            <!-- Date of Birth -->
            <div class="col-md-4">
                <label for="dob" class="form-label fw-bold">Date of Birth:</label>
                <input type="date" id="dob" class="form-control form-control-solid" placeholder="Select Date of Birth" />
            </div>

            <!-- Time of Birth -->
            <div class="col-md-4">
                <label for="tob" class="form-label fw-bold">Time of Birth:</label>
                <input type="time" id="tob" class="form-control form-control-solid" placeholder="Select Time of Birth" />
            </div>

            <!-- Place of Birth -->
            <div class="col-md-4">
                <label for="pob" class="form-label fw-bold">Place of Birth:</label>
                <input type="text" id="pob" class="form-control form-control-solid" placeholder="Enter Place of Birth" />
            </div>

            <!-- Age -->
            <div class="col-md-4">
                <label for="age" class="form-label fw-bold">Age:</label>
                <input type="text" id="age" class="form-control form-control-solid" placeholder="Enter Age" />
            </div>

            <!-- Location of Birth Hospital -->
            <h3 class="col-12">Location of Birth Hospital:</h3>

            <!-- Select State -->
            <div class="col-md-4">
                <label for="state" class="form-label fw-bold">Select State:</label>
                <select id="state" class="form-control form-control-solid">
                    <option disabled selected>Select State</option>
                    <option>State 1</option>
                    <option>State 2</option>
                    <!-- Add more options as needed -->
                </select>
            </div>

            <!-- Select District -->
            <div class="col-md-4">
                <label for="district" class="form-label fw-bold">Select District:</label>
                <select id="district" class="form-control form-control-solid">
                    <option disabled selected>Select District</option>
                    <option>District 1</option>
                    <option>District 2</option>
                    <!-- Add more options as needed -->
                </select>
            </div>

            <!-- Select Taluka -->
            <div class="col-md-4">
                <label for="taluka" class="form-label fw-bold">Select Taluka:</label>
                <select id="taluka" class="form-control form-control-solid">
                    <option disabled selected>Select Taluka</option>
                    <option>Taluka 1</option>
                    <option>Taluka 2</option>
                    <!-- Add more options as needed -->
                </select>
            </div>

            <!-- Select Village -->
            <div class="col-md-4">
                <label for="village" class="form-label fw-bold">Select Village:</label>
                <select id="village" class="form-control form-control-solid">
                    <option disabled selected>Select Village</option>
                    <option>Village 1</option>
                    <option>Village 2</option>
                    <!-- Add more options as needed -->
                </select>
            </div>

            <!-- Pin Code -->
            <div class="col-md-4">
                <label for="pin-code" class="form-label fw-bold">Pin Code:</label>
                <input type="text" id="pin-code" class="form-control form-control-solid" placeholder="Enter Pin Code" />
            </div>

            <!-- Name of Hospital -->
            <div class="col-md-4">
                <label for="hospital-name" class="form-label fw-bold">Name of Hospital:</label>
                <input type="text" id="hospital-name" class="form-control form-control-solid" placeholder="Enter Name of Hospital" />
            </div>

            <!-- Address of Hospital -->
            <div class="col-12">
                <label for="hospital-address" class="form-label fw-bold">Address of Hospital:</label>
                <textarea id="hospital-address" class="form-control form-control-solid" placeholder="Enter Address of Hospital..."></textarea>
            </div>

            <!-- Blood Group -->
            <div class="col-md-4">
                <label for="blood-group" class="form-label fw-bold">Blood Group:</label>
                <select id="blood-group" class="form-control form-control-solid">
                    <option disabled selected>Select Blood Group</option>
                    <option>A+</option>
                    <option>B+</option>
                    <option>O+</option>
                    <option>AB+</option>
                    <option>A-</option>
                    <option>B-</option>
                    <option>O-</option>
                    <option>AB-</option>
                    <!-- Add more options as needed -->
                </select>
            </div>

            <!-- Upload Birth Certificate -->
            <div class="col-md-4">
                <label for="birth-certificate" class="form-label fw-bold">Upload Birth Certificate:</label>
                <input type="file" id="birth-certificate" class="form-control form-control-solid" />
            </div>

            <!-- Copy of Birth Certificate -->
            <div class="col-md-4 d-flex align-items-start justify-content-between">
                <label class="form-label fw-bold">Copy :</label>
                <img class="mw-100 mh-200px card-rounded-bottom border" alt="" src="assets/media/auth/agency.png" />
                <button class="btn btn-danger btn-sm">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>

            <!-- Are You a Blood Donor? -->
            <div class="col-md-4">
                <label for="blood-donor" class="form-label fw-bold">Are You Blood Donor?</label>
                <select id="blood-donor" class="form-control form-control-solid">
                    <option disabled selected>Select Option</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>

            <!-- Are You Handicapped? -->
            <div class="col-md-4">
                <label for="handicap" class="form-label fw-bold">Are You Handicap?</label>
                <select id="handicap" class="form-control form-control-solid">
                    <option disabled selected>Select Option</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>

            <!-- Are You Handicapped From Birth? -->
            <div class="col-md-4">
                <label for="birth-handicap" class="form-label fw-bold">Are You Handicap From Birth?</label>
                <select id="birth-handicap" class="form-control form-control-solid">
                    <option disabled selected>Select Option</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>

            <!-- Type of Handicap -->
            <div class="col-md-4">
                <label for="handicap-type" class="form-label fw-bold">Type of Handicap:</label>
                <select id="handicap-type" class="form-control form-control-solid">
                    <option disabled selected>Select Type</option>
                    <option>Physical</option>
                    <option>Visual</option>
                    <option>Hearing</option>
                    <option>Speech</option>
                    <option>Intellectual</option>
                    <!-- Add more options as needed -->
                </select>
            </div>

            <!-- Upload Handicap Certificate -->
            <div class="col-md-4">
                <label for="handicap-certificate" class="form-label fw-bold">Upload Handicap Certificate:</label>
                <input type="file" id="handicap-certificate" class="form-control form-control-solid" />
            </div>

            <!-- Copy of Handicap Certificate -->
            <div class="col-md-4 d-flex align-items-start justify-content-between">
                <label class="form-label fw-bold">Copy :</label>
                <img class="mw-100 mh-200px card-rounded-bottom border" alt="" src="assets/media/auth/agency.png" />
                <button class="btn btn-danger btn-sm">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>
        </div>

        <div class="d-flex justify-content-center">
            <button class="btn btn-light-primary hover-scale">
                <i class="fa-solid fa-download"></i>save
            </button>
        </div>
    </div>

    <div class="tab-pane fade" id="kt_tab_pane_9" role="tabpanel">
        <div class="row g-5 mb-4">
            <div class="col-md-4">
                <label for="maritalStatus" class="form-label fw-bold">Marital Status:</label>
                <select class="form-control form-control-solid" id="maritalStatus">
                    <option>Select Status</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="marriageLocation" class="form-label fw-bold">Marriage Location:</label>
                <input type="text" class="form-control form-control-solid" id="marriageLocation" placeholder="Enter Marriage Location" />
            </div>

            <div class="col-md-4">
                <label for="state" class="form-label fw-bold">Select State:</label>
                <select class="form-control form-control-solid" id="state">
                    <option>Select State</option>
                    <option>State 1</option>
                    <option>State 2</option>
                    <option>State 3</option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="district" class="form-label fw-bold">Select District:</label>
                <select class="form-control form-control-solid" id="district">
                    <option>Select District</option>
                    <option>District 1</option>
                    <option>District 2</option>
                    <option>District 3</option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="city" class="form-label fw-bold">Select City/Taluka:</label>
                <select class="form-control form-control-solid" id="city">
                    <option>Select City/Taluka</option>
                    <option>City 1</option>
                    <option>City 2</option>
                    <option>City 3</option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="village" class="form-label fw-bold">Select Village/Town:</label>
                <select class="form-control form-control-solid" id="village">
                    <option>Select Village/Town</option>
                    <option>Village 1</option>
                    <option>Village 2</option>
                    <option>Village 3</option>
                </select>
            </div>

            <div class="col-12">
                <label for="marriageAddress" class="form-label fw-bold">Place/Address Of Marriage:</label>
                <textarea class="form-control form-control-solid" id="marriageAddress" placeholder="Enter Place/Address Of Marriage..."></textarea>
            </div>

            <div class="col-md-4">
                <label for="marriageDate" class="form-label fw-bold">Date Of Marriage:</label>
                <input type="date" class="form-control form-control-solid" id="marriageDate" placeholder="Select Date Of Marriage" />
            </div>

            <div class="col-md-4">
                <label for="marriageTime" class="form-label fw-bold">Time Of Marriage:</label>
                <input type="time" class="form-control form-control-solid" id="marriageTime" placeholder="Select Time Of Marriage" />
            </div>

            <div class="col-md-4">
                <label for="marriageCard" class="form-label fw-bold">Upload Marriage Card:</label>
                <input type="file" class="form-control form-control-solid" id="marriageCard" />
            </div>

            <div class="col-md-4">
                <label for="couplePhoto" class="form-label fw-bold">Upload Couple Photo:</label>
                <input type="file" class="form-control form-control-solid" id="couplePhoto" />
            </div>

            <div class="col-md-4">
                <label for="marriageCertificate" class="form-label fw-bold">Upload Marriage Certificate:</label>
                <input type="file" class="form-control form-control-solid" id="marriageCertificate" />
            </div>
        </div>
        <div class="d-flex justify-content-center">
            <button class="btn btn-light-primary hover-scale">
                <i class="fa-solid fa-download"></i>save
            </button>
        </div>
    </div>

    <div class="tab-pane fade" id="kt_tab_pane_3" role="tabpanel">
        <div class="row g-5 mb-4">
            <div class="col-md-4">
                <label class="form-label fw-bold">Pan Number :</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter PAN Number" />
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Upload Pan Copy :</label>
                <input type="file" class="form-control form-control-solid" />
            </div>

            <div class="col-md-4 d-flex align-items-start justify-content-between">
                <label class="form-label fw-bold">Copy :</label>
                <img class="mw-100 mh-200px card-rounded-bottom border" alt="" src="assets/media/auth/agency.png" />
                <button class="btn btn-danger btn-sm">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>

            <div class="separator my-10"></div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Driving Licence Number :</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter Driving Licence Number" />
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Upload Driving Licence Copy :</label>
                <input type="file" class="form-control form-control-solid" />
            </div>

            <div class="col-md-4 d-flex align-items-start justify-content-between">
                <label class="form-label fw-bold">Copy :</label>
                <img class="mw-100 mh-200px card-rounded-bottom border" alt="" src="assets/media/auth/agency.png" />
                <button class="btn btn-danger btn-sm">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>

            <div class="separator my-10"></div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Passport Number :</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter Passport Number" />
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Upload Passport Copy :</label>
                <input type="file" class="form-control form-control-solid" />
            </div>

            <div class="col-md-4 d-flex align-items-start justify-content-between">
                <label class="form-label fw-bold">Copy :</label>
                <img class="mw-100 mh-200px card-rounded-bottom border" alt="" src="assets/media/auth/agency.png" />
                <button class="btn btn-danger btn-sm">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>

            <div class="separator my-10"></div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Father First Name :</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter Father's First Name" />
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Father Middle Name :</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter Father's Middle Name" />
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Father Last Name :</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter Father's Last Name" />
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Father Date of Birth :</label>
                <input type="date" class="form-control form-control-solid" placeholder="Select Father's Date of Birth" />
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Age of Father :</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter Father's Age" />
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Father Live Or Not :</label>
                <select class="form-control form-control-solid">
                    <option disabled selected>Select Status</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Date of Death :</label>
                <input type="date" class="form-control form-control-solid" placeholder="Select Date of Death" />
            </div>

            <div class="separator my-10"></div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Mother First Name :</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter Mother's First Name" />
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Mother Middle Name :</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter Mother's Middle Name" />
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Mother Last Name :</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter Mother's Last Name" />
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Mother Date of Birth :</label>
                <input type="date" class="form-control form-control-solid" placeholder="Select Mother's Date of Birth" />
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Age of Mother :</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter Mother's Age" />
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Mother Live Or Not :</label>
                <select class="form-control form-control-solid">
                    <option disabled selected>Select Status</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Date of Death :</label>
                <input type="date" class="form-control form-control-solid" placeholder="Select Date of Death" />
            </div>

            <div class="separator my-10"></div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Caste Category :</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter Caste Category" />
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Caste :</label>
                <select class="form-control form-control-solid">
                    <option disabled selected>Select Caste</option>
                    <option>Caste 1</option>
                    <option>Caste 2</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Sub Caste :</label>
                <select class="form-control form-control-solid">
                    <option disabled selected>Select Sub Caste</option>
                    <option>Sub Caste 1</option>
                    <option>Sub Caste 2</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Upload Caste Certificate :</label>
                <input type="file" class="form-control form-control-solid" placeholder="Upload Caste Certificate" />
            </div>

            <div class="col-md-4 d-flex align-items-start justify-content-between">
                <label class="form-label fw-bold">Copy :</label>
                <img class="mw-100 mh-200px card-rounded-bottom border" alt="" src="assets/media/auth/agency.png" />
                <button class="btn btn-danger btn-sm">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold"> Date of Issuance :</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter Date of Issuance" />
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Nationality :</label>
                <select class="form-control form-control-solid">
                    <option disabled selected>Select Nationality</option>
                    <option>Nationality 1</option>
                    <option>Nationality 2</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Belongs to Other Country Or Not?</label>
                <select class="form-control form-control-solid">
                    <option disabled selected>Select Option</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>
        </div>

        <div class="d-flex justify-content-center">
            <button class="btn btn-light-primary hover-scale">
                <i class="fa-solid fa-download"></i>save
            </button>
        </div>
    </div>

    <div class="tab-pane fade" id="kt_tab_pane_4" role="tabpanel">
        <div class="d-flex justify-content-between align-items-center my-5">
            <h2>Education</h2>
            <button class="btn btn-light-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_1-address">
                <i class="fa-solid fa-save"></i>Add More
            </button>
        </div>

        <div class="table-responsive mt-10">
            <table class="table table-bordered">
                <thead class="bg-primary-subtle ">
                    <tr class="fw-bold fs-6 text-gray-800">
                        <th>No.</th>
                        <th>Address Name</th>
                        <th>State</th>
                        <th>District</th>
                        <th>Taluka</th>
                        <th>Village</th>
                        <th>PIN</th>
                        <th>Residency in</th>
                        <th>House/Bungalow/Flat Apartment Name</th>
                        <th>House/Bungalow/Flat Number</th>
                        <th>Date of Possession</th>
                        <th>Area Name</th>
                        <th>Landmark 1</th>
                        <th>Landmark 2</th>
                        <th>Landmark 3</th>
                        <th>Landmark 4</th>
                        <th>STD</th>
                        <th>Office Telephone</th>
                        <th>Electricity Consumer No.</th>
                        <th>House Type</th>
                        <th>Google Map Link of Current Address</th>
                        <th>Allocated Police Station</th>
                        <th>Allocated Fire Brigade</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Address Name</td>
                        <td>State</td>
                        <td>District</td>
                        <td>Taluka</td>
                        <td>Village</td>
                        <td>PIN</td>
                        <td>Residency in</td>
                        <td>House/Bungalow/Flat Apartment Name</td>
                        <td>House/Bungalow/Flat Number</td>
                        <td>Date of Possession</td>
                        <td>Area Name</td>
                        <td>Landmark 1</td>
                        <td>Landmark 2</td>
                        <td>Landmark 3</td>
                        <td>Landmark 4</td>
                        <td>STD</td>
                        <td>Office Telephone</td>
                        <td>Electricity Consumer No.</td>
                        <td>House Type</td>
                        <td>Google Map Link of Current Address</td>
                        <td>Allocated Police Station</td>
                        <td>Allocated Fire Brigade</td>
                        <td>
                            <button class="btn btn-danger">
                                <i class="fa fa-trash fs-2"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="modal bg-body fade" tabindex="-1" id="kt_modal_1-address">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content shadow-none">
                    <div class="modal-header">
                        <h3 class="modal-title">Add Education</h3>

                        <!--begin::Close-->
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                        </div>
                        <!--end::Close-->
                    </div>

                    <div class="modal-body">
                        <div class="row g-5 mb-4">
                            <div class="col-md-4">
                                <label for="addName" class="form-label">Address Name:</label>
                                <input type="text" id="addName" class="form-control" placeholder="Enter address name" />
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">State:</label>
                                <select class="form-select" aria-label="Select State">
                                    <option selected disabled>Select State</option>
                                    <option value="1">State 1</option>
                                    <option value="2">State 2</option>
                                    <option value="3">State 3</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">District:</label>
                                <select class="form-select" aria-label="Select District">
                                    <option selected disabled>Select District</option>
                                    <option value="1">District 1</option>
                                    <option value="2">District 2</option>
                                    <option value="3">District 3</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Taluka:</label>
                                <select class="form-select" aria-label="Select Taluka">
                                    <option selected disabled>Select Taluka</option>
                                    <option value="1">Taluka 1</option>
                                    <option value="2">Taluka 2</option>
                                    <option value="3">Taluka 3</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Village:</label>
                                <select class="form-select" aria-label="Select Village">
                                    <option selected disabled>Select Village</option>
                                    <option value="1">Village 1</option>
                                    <option value="2">Village 2</option>
                                    <option value="3">Village 3</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">PIN:</label>
                                <select class="form-select" aria-label="Select PIN">
                                    <option selected disabled>Select PIN</option>
                                    <option value="1">PIN 1</option>
                                    <option value="2">PIN 2</option>
                                    <option value="3">PIN 3</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Residency in:</label>
                                <select class="form-select" aria-label="Select Residency">
                                    <option selected disabled>Select Residency</option>
                                    <option value="1">Residency 1</option>
                                    <option value="2">Residency 2</option>
                                    <option value="3">Residency 3</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="houseName" class="form-label">House/Bungalow/Flat Apartment Name:</label>
                                <input type="text" id="houseName" class="form-control" placeholder="Enter name" />
                            </div>

                            <div class="col-md-4">
                                <label for="houseNumber" class="form-label">House/Bungalow/Flat Number:</label>
                                <input type="text" id="houseNumber" class="form-control" placeholder="Enter number" />
                            </div>

                            <div class="col-md-4">
                                <label for="possessionDate" class="form-label">Date of Possession:</label>
                                <input type="date" id="possessionDate" class="form-control" />
                            </div>

                            <div class="col-md-4">
                                <label for="areaName" class="form-label">Area Name:</label>
                                <input type="text" id="areaName" class="form-control" placeholder="Enter area name" />
                            </div>

                            <div class="col-md-4">
                                <label for="landmark1" class="form-label">Landmark 1:</label>
                                <input type="text" id="landmark1" class="form-control" placeholder="Enter landmark" />
                            </div>

                            <div class="col-md-4">
                                <label for="landmark2" class="form-label">Landmark 2:</label>
                                <input type="text" id="landmark2" class="form-control" placeholder="Enter landmark" />
                            </div>

                            <div class="col-md-4">
                                <label for="landmark3" class="form-label">Landmark 3:</label>
                                <input type="text" id="landmark3" class="form-control" placeholder="Enter landmark" />
                            </div>

                            <div class="col-md-4">
                                <label for="landmark4" class="form-label">Landmark 4:</label>
                                <input type="text" id="landmark4" class="form-control" placeholder="Enter landmark" />
                            </div>
                        </div>

                        <div class="row g-5 mb-4">
                            <div class="col-12">
                                <!--begin::Repeater-->
                                <div id="kt_docs_repeater_basic">
                                    <!--begin::Form group-->
                                    <div class="form-group">
                                        <div data-repeater-list="kt_docs_repeater_basic">
                                            <div data-repeater-item>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <label class="form-label">STD:</label>
                                                        <input type="text" class="form-control mb-2 mb-md-0" placeholder="Enter STD" />
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">Office Telephone:</label>
                                                        <input type="text" class="form-control mb-2 mb-md-0" placeholder="Enter contact number" />
                                                    </div>
                                                    <div class="col-md-4">
                                                        <a href="javascript:;" data-repeater-delete class="btn btn-sm btn-light-danger mt-3 mt-md-8">
                                                            <i class="ki-duotone ki-trash fs-5"></i>
                                                            Delete
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--end::Form group-->

                                    <!--begin::Form group-->
                                    <div class="form-group mt-5">
                                        <a href="javascript:;" data-repeater-create class="btn btn-light-primary">
                                            <i class="ki-duotone ki-plus fs-3"></i>
                                            Add
                                        </a>
                                    </div>
                                    <!--end::Form group-->
                                </div>
                                <!--end::Repeater-->
                            </div>
                        </div>

                        <div class="row g-5 mb-4">
                            <div class="col-md-4">
                                <label for="electricityNo" class="form-label">Electricity Consumer No.:</label>
                                <input type="text" id="electricityNo" class="form-control" placeholder="Enter consumer number" />
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">House Type:</label>
                                <select class="form-select" aria-label="Select House Type">
                                    <option selected disabled>Select House Type</option>
                                    <option value="1">House Type 1</option>
                                    <option value="2">House Type 2</option>
                                    <option value="3">House Type 3</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="googleMapLink" class="form-label">Google Map Link of Current Address:</label>
                                <input type="text" id="googleMapLink" class="form-control" placeholder="Enter Google Map link" />
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Allocated Police Station:</label>
                                <select class="form-select" aria-label="Select Police Station">
                                    <option selected disabled>Select Police Station</option>
                                    <option value="1">Police Station 1</option>
                                    <option value="2">Police Station 2</option>
                                    <option value="3">Police Station 3</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Allocated Fire Brigade:</label>
                                <select class="form-select" aria-label="Select Fire Brigade">
                                    <option selected disabled>Select Fire Brigade</option>
                                    <option value="1">Fire Brigade 1</option>
                                    <option value="2">Fire Brigade 2</option>
                                    <option value="3">Fire Brigade 3</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-center">
                            <button class="btn btn-light-primary hover-scale">
                                <i class="fa-solid fa-download"></i>save
                            </button>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="kt_tab_pane_5" role="tabpanel">
        <div class="d-flex justify-content-between align-items-center my-5">
            <h2>Education</h2>
            <button class="btn btn-light-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_1-edu">
                <i class="fa-solid fa-save"></i>Add More
            </button>
        </div>

        <div class="table-responsive mb-5">
            <table class="table table-bordered">
                <thead class="table-success">
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Result Status</th>
                        <th scope="col">Classification of University/Board</th>
                        <th scope="col">Type of University/Board</th>
                        <th scope="col">Name of University/Board</th>
                        <th scope="col">Year of Passing</th>
                        <th scope="col">Marks Obtained</th>
                        <th scope="col">Marks Out Of</th>
                        <th scope="col">Percentage (%)</th>
                        <th scope="col">Grade</th>
                        <th scope="col">Institute Address</th>
                        <th scope="col">Certificate/Marksheet</th>
                        <th scope="col">Edit</th>
                        <th scope="col">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">1</th>
                        <td>Pass</td>
                        <td>Government Recognized</td>
                        <td>State Board</td>
                        <td>University of Mumbai</td>
                        <td>2020</td>
                        <td>450</td>
                        <td>500</td>
                        <td>90%</td>
                        <td>A</td>
                        <td>123 Main Street, Mumbai</td>
                        <td>
                            <button class="btn btn-info btn-sm">
                                <i class="fa-solid fa-download"></i> Download
                            </button>
                        </td>
                        <td>
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-pen"></i> Edit
                            </button>
                        </td>
                        <td>
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-trash-alt"></i> Delete
                            </button>
                        </td>
                    </tr>
                    <!-- Additional rows can be added here -->
                </tbody>
            </table>
        </div>

        <div class="modal bg-body fade" tabindex="-1" id="kt_modal_1-edu">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content shadow-none">
                    <div class="modal-header">
                        <h3 class="modal-title">Add Education</h3>

                        <!--begin::Close-->
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                        </div>
                        <!--end::Close-->
                    </div>

                    <div class="modal-body">
                        <div class="row g-5 mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Result Status :</label>
                                <select class="form-control form-control-solid">
                                    <option disabled selected>Select Result Status</option>
                                    <option>Pass</option>
                                    <option>Pursuing</option>
                                    <option>Fail</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Select State :</label>
                                <select class="form-control form-control-solid">
                                    <option disabled selected>Select State</option>
                                    <option>Maharashtra</option>
                                    <option>Gujarat</option>
                                    <!-- Add more states as needed -->
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Select District :</label>
                                <select class="form-control form-control-solid">
                                    <option disabled selected>Select District</option>
                                    <option>Pune</option>
                                    <option>Mumbai</option>
                                    <!-- Add more districts as needed -->
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Select Taluka :</label>
                                <select class="form-control form-control-solid">
                                    <option disabled selected>Select Taluka</option>
                                    <option>Haveli</option>
                                    <option>Mulshi</option>
                                    <!-- Add more talukas as needed -->
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Select Village :</label>
                                <select class="form-control form-control-solid">
                                    <option disabled selected>Select Village</option>
                                    <option>Village 1</option>
                                    <option>Village 2</option>
                                    <!-- Add more villages as needed -->
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Pin Code :</label>
                                <input type="text" class="form-control form-control-solid" placeholder="Enter Pin Code" />
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Classsification of University/Board :</label>
                                <select class="form-control form-control-solid">
                                    <option disabled selected>Select Village</option>
                                    <option>Village 1</option>
                                    <option>Village 2</option>
                                    <!-- Add more villages as needed -->
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Type of University/Board :</label>
                                <select class="form-control form-control-solid">
                                    <option disabled selected>Select Village</option>
                                    <option>Village 1</option>
                                    <option>Village 2</option>
                                    <!-- Add more villages as needed -->
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Name of University/Board :</label>
                                <select class="form-control form-control-solid">
                                    <option disabled selected>Select Village</option>
                                    <option>Village 1</option>
                                    <option>Village 2</option>
                                    <!-- Add more villages as needed -->
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Year of Passing :</label>
                                <input type="month" class="form-control form-control-solid" placeholder="Enter Year of Passing" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Marks Obtained :</label>
                                <input type="text" class="form-control form-control-solid" placeholder="Enter Marks Obtained" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Marks Out Of :</label>
                                <input type="text" class="form-control form-control-solid" placeholder="Enter Total Marks" />
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Percentage(%) :</label>
                                <input type="text" class="form-control form-control-solid" placeholder="Enter Percentage" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Grade :</label>
                                <input type="text" class="form-control form-control-solid" placeholder="Enter Grade" />
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Institute Address :</label>
                                <input type="text" class="form-control form-control-solid" placeholder="Enter Institute Address" />
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Upload Education Certificate/Marksheet/Etc...:</label>
                                <input type="file" class="form-control form-control-solid" />
                            </div>

                            <div class="col-md-4 d-flex align-items-start justify-content-between">
                                <label class="form-label fw-bold">Copy :</label>
                                <img class="mw-100 mh-200px card-rounded-bottom border" alt="Uploaded Copy" src="assets/media/auth/agency.png" />
                                <button class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="kt_tab_pane_6" role="tabpanel">

        <div class="d-flex justify-content-between align-items-center my-5">
            <h2>Working As</h2>
            <button class="btn btn-light-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_1-work">
                <i class="fa-solid fa-save"></i>Add More
            </button>
        </div>

        <div class="table-responsive mb-5">
            <table class="table table-bordered">
                <thead class="table-success">
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Working As</th>
                        <th scope="col">Name of Office/Business/Organization/Firm</th>
                        <th scope="col">Type of Office/Business/Organization/Firm</th>
                        <th scope="col">Mobile Number of Office</th>
                        <th scope="col">STD</th>
                        <th scope="col">Office Telephone</th>
                        <th scope="col">Timing FROM</th>
                        <th scope="col">Timing TO</th>
                        <th scope="col">Branch of Office</th>
                        <th scope="col">Address of Office</th>
                        <th scope="col">Edit</th>
                        <th scope="col">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td scope="row">1</td>
                        <td>Student</td>
                        <td>Example Firm</td>
                        <td>IT Services</td>
                        <td>1234567890</td>
                        <td>022</td>
                        <td>12345678</td>
                        <td>09:00 AM</td>
                        <td>05:00 PM</td>
                        <td>Downtown Branch</td>
                        <td>456 Main St, City</td>
                        <td>
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-pen"></i> Edit
                            </button>
                        </td>
                        <td>
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-trash-alt"></i> Delete
                            </button>
                        </td>
                    </tr>
                    <!-- Additional rows can be added here -->
                </tbody>
            </table>
        </div>

        <div class="modal bg-body fade" tabindex="-1" id="kt_modal_1-work">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content shadow-none">
                    <div class="modal-header">
                        <h3 class="modal-title">Working As</h3>

                        <!--begin::Close-->
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                        </div>
                        <!--end::Close-->
                    </div>

                    <div class="modal-body">
                        <div class="row g-5 mb-4">
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Working As:</label>
                                <select class="form-control form-control-solid">
                                    <option>Select Working Status</option>
                                    <option>Student</option>
                                    <option>Business</option>
                                    <option>Employee</option>
                                    <option>Student & Business</option>
                                    <option>Student & Employee</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Name of Office/Business/Organization/Firm:</label>
                                <input type="text" class="form-control form-control-solid" placeholder="Enter the name" />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Type of Office/Business/Organization/Firm:</label>
                                <input type="text" class="form-control form-control-solid" placeholder="Enter the type" />
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Select State:</label>
                                <select class="form-control form-control-solid">
                                    <option>Select State</option>
                                    <option>Option 1</option>
                                    <option>Option 2</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Select District:</label>
                                <select class="form-control form-control-solid">
                                    <option>Select District</option>
                                    <option>Option 1</option>
                                    <option>Option 2</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Select Taluka:</label>
                                <select class="form-control form-control-solid">
                                    <option>Select Taluka</option>
                                    <option>Option 1</option>
                                    <option>Option 2</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Select Village:</label>
                                <select class="form-control form-control-solid">
                                    <option>Select Village</option>
                                    <option>Option 1</option>
                                    <option>Option 2</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Pin Code:</label>
                                <input type="text" class="form-control form-control-solid" placeholder="Enter Pin Code" />
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Mobile Number of Office:</label>
                                <input type="text" class="form-control form-control-solid" placeholder="Enter Mobile Number" />
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">STD:</label>
                                <input type="text" class="form-control form-control-solid" placeholder="Enter STD Code" />
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Office Telephone:</label>
                                <input type="text" class="form-control form-control-solid" placeholder="Enter Office Telephone" />
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Timing FROM:</label>
                                <input type="text" class="form-control form-control-solid" placeholder="Enter Start Time" />
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Timing TO:</label>
                                <input type="text" class="form-control form-control-solid" placeholder="Enter End Time" />
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Branch of Office:</label>
                                <input type="text" class="form-control form-control-solid" placeholder="Enter Branch Name" />
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Address of Office:</label>
                                <input type="text" class="form-control form-control-solid" placeholder="Enter Address" />
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="tab-pane fade" id="kt_tab_pane_7" role="tabpanel">
        <div class="row g-5 mb-4">
            <div class="col-md-4">
                <label class="form-label fw-bold">Select State:</label>
                <select class="form-control form-control-solid" placeholder="Select State">
                    <option>Select State</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Select District:</label>
                <select class="form-control form-control-solid" placeholder="Select District">
                    <option>Select District</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Select Taluka:</label>
                <select class="form-control form-control-solid" placeholder="Select Taluka">
                    <option>Select Taluka</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Select Village:</label>
                <select class="form-control form-control-solid" placeholder="Select Village">
                    <option>Select Village</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Pin Code:</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter Pin Code" />
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Account Holder Name:</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter Account Holder Name" />
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Account Number:</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter Account Number" />
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Select Account Type:</label>
                <select class="form-control form-control-solid" placeholder="Select Account Type">
                    <option>Select Account Type</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Date of Account Opening:</label>
                <input type="date" class="form-control form-control-solid" />
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Select Bank Name:</label>
                <select class="form-control form-control-solid" placeholder="Select Bank Name">
                    <option>Select Bank Name</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Select Bank Branch:</label>
                <select class="form-control form-control-solid" placeholder="Select Bank Branch">
                    <option>Select Bank Branch</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">IFSC:</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter IFSC Code" />
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">MICR:</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter MICR Code" />
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Mobile Number:</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter Mobile Number" />
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">STD:</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter STD Code" />
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Telephone:</label>
                <input type="text" class="form-control form-control-solid" placeholder="Enter Telephone Number" />
            </div>

            <div class="col-md-12">
                <label class="form-label fw-bold">Bank Address:</label>
                <textarea class="form-control form-control-solid" placeholder="Enter Bank Address"></textarea>
            </div>

            <div class="col-md-12 d-flex align-items-start justify-content-between">
                <label class="form-label fw-bold">Upload Passbook Copy:</label>
                <img class="mw-100 mh-200px card-rounded-bottom border" alt="Passbook Copy" src="assets/media/auth/agency.png" />
                <button class="btn btn-danger btn-sm">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>
        </div>

        <div class="d-flex justify-content-center my-5">
            <button class="btn btn-light-primary">
                <i class="fa-solid fa-save"></i>Add More
            </button>
        </div>

        <div class="table-responsive mb-5">
            <table class="table table-bordered">
                <thead class="table-success">
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Account_Holder_Name</th>
                        <th scope="col">Account_Number</th>
                        <th scope="col">Account_Type</th>
                        <th scope="col">Date_of_Account_Opening</th>
                        <th scope="col">Bank_Name</th>
                        <th scope="col">Bank_Branch</th>
                        <th scope="col">IFSC</th>
                        <th scope="col">MICR</th>
                        <th scope="col">Mobile_Number</th>
                        <th scope="col">STD</th>
                        <th scope="col">Telephone</th>
                        <th scope="col">Bank_Address</th>
                        <th scope="col">Passbook_Copy</th>
                        <th scope="col">Edit</th>
                        <th scope="col">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="">
                        <th scope="col">#</th>
                        <th scope="col">AccountHolderName</th>
                        <th scope="col">AccountNumber</th>
                        <th scope="col">AccountType</th>
                        <th scope="col">DateofAccountOpening</th>
                        <th scope="col">BankName</th>
                        <th scope="col">BankBranch</th>
                        <th scope="col">IFSC</th>
                        <th scope="col">MICR</th>
                        <th scope="col">MobileNumber</th>
                        <th scope="col">STD</th>
                        <th scope="col">Telephone</th>
                        <th scope="col">BankAddress</th>
                        <th scope="col">
                            <button class="btn btn-info btn-sm">
                                <i class="fa-solid fa-download"></i>Download_Copy
                            </button>
                        </th>
                        <th scope="col">
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-pen"></i>Edit
                            </button>
                        </th>
                        <th scope="col">
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-trash-alt"></i>Delete
                            </button>
                        </th>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center">
            <button class="btn btn-light-primary hover-scale">
                <i class="fa-solid fa-download"></i>save
            </button>
        </div>
    </div>

    <div class="tab-pane fade" id="kt_tab_pane_8" role="tabpanel">
        <div class=" mb-3 hover-scroll-x">
            <div class="d-grid ">
                <ul class="nav nav-tabs flex-nowrap text-nowrap ">
                    <li class="nav-item">
                        <a class="nav-link btn btn-active-light btn-color-gray-600 btn-active-color-primary rounded-bottom-0"
                            data-bs-toggle="tab" href="#kt_tab_pane_11">
                            Life Insurance
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-active-light btn-color-gray-600 btn-active-color-primary rounded-bottom-0"
                            data-bs-toggle="tab" href="#kt_tab_pane_12">
                            Motor Insurance
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-active-light btn-color-gray-600 btn-active-color-primary rounded-bottom-0"
                            data-bs-toggle="tab" href="#kt_tab_pane_13">
                            General Insurance
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-active-light btn-color-gray-600 btn-active-color-primary rounded-bottom-0"
                            data-bs-toggle="tab" href="#kt_tab_pane_14">
                            Health Insurance
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade" id="kt_tab_pane_11" role="tabpanel">
                <div class="row g-5 mb-4">
                    <div class="container d-flex justify-content-between align-items-center my-4">
                        <h1>Your Life Insurance Records</h1>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_2-1">
                            Launch demo modal
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="fw-bold fs-6 text-gray-800">
                                    <th>Sr.</th>
                                    <th>Insured Name</th>
                                    <th>Policy Number</th>
                                    <th>Insurance Company Name</th>
                                    <th>Motor Insurance File</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Sr.</td>
                                    <td>Insurance Company Name</td>
                                    <td>Policy Number</td>
                                    <td>Policy Plan</td>
                                    <td>Life Insurance File</td>
                                    <td>
                                        <button class="btn btn-light-warning btn-sm" data-bs-toggle="modal" data-bs-target="#kt_modal_2-1">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                    </td>
                                    <td>
                                        <button class="btn btn-light-danger btn-sm">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="modal bg-body fade" tabindex="-1" id="kt_modal_2-1">
                    <div class="modal-dialog modal-fullscreen">
                        <div class="modal-content shadow-none">
                            <div class="modal-header">
                                <h5 class="modal-title">Your Life Insurance Records</h5>

                                <!--begin::Close-->
                                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                    <i class="ki-duotone ki-cross fs-2x"><span class="path1"></span><span class="path2"></span></i>
                                </div>
                                <!--end::Close-->
                            </div>

                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Insurance Name :</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="Enter Insurance Name" />
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold required">Policy Number :</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="Enter Policy Number" />
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold required">Insurance Company Name :</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="Enter Policy Plan" />
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold required">Period :</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="Enter Period" />
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold required">Duration Unit :</label>
                                        <select class="form-control form-control-solid" placeholder="Select State">
                                            <option>Select State</option>
                                            <option>Day</option>
                                            <option>Month</option>
                                            <option>Year</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold required">Select Date :</label>
                                        <select class="form-control form-control-solid" placeholder="Select State">
                                            <option>Select State</option>
                                            <option>Yes</option>
                                            <option>No</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold required">Upload Life Insurance File :</label>
                                        <input type="file" class="form-control form-control-solid" placeholder="Enter Policy Plan" />
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary">Save changes</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-center">
                    <button class="btn btn-light-primary hover-scale">
                        <i class="fa-solid fa-download"></i>save
                    </button>
                </div>
            </div>

            <div class="tab-pane fade" id="kt_tab_pane_12" role="tabpanel">
                <div class="row g-5 mb-4">
                    <div class="container d-flex justify-content-between align-items-center my-4">
                        <h1>Your Motor Insurance Records</h1>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_2-2">
                            Launch demo modal
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="fw-bold fs-6 text-gray-800">
                                    <th>Sr.</th>
                                    <th>Insurance Company Name</th>
                                    <th>Policy Number</th>
                                    <th>Policy Plan</th>
                                    <th>Life Insurance File</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Sr.</td>
                                    <td>Insurance Company Name</td>
                                    <td>Policy Number</td>
                                    <td>Policy Plan</td>
                                    <td>Life Insurance File</td>
                                    <td>
                                        <button class="btn btn-light-warning btn-sm" data-bs-toggle="modal" data-bs-target="#kt_modal_2-2">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                    </td>
                                    <td>
                                        <button class="btn btn-light-danger btn-sm">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="modal bg-body fade" tabindex="-1" id="kt_modal_2-2">
                    <div class="modal-dialog modal-fullscreen">
                        <div class="modal-content shadow-none">
                            <div class="modal-header">
                                <h5 class="modal-title">Your Motor Insurance Records</h5>

                                <!--begin::Close-->
                                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                    <i class="ki-duotone ki-cross fs-2x"><span class="path1"></span><span class="path2"></span></i>
                                </div>
                                <!--end::Close-->
                            </div>

                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">Insured Name:</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="Enter Insured Name" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Policy Number:</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="Enter Policy Number" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Insurance Company Name:</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="Enter Insurance Company Name" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Date of Registration:</label>
                                        <input type="date" class="form-control form-control-solid" placeholder="Select Date of Registration" />
                                    </div>

                                    <h6 class="my-5">Vehicle Registration Number</h6>

                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-bold required">State Code:</label>
                                        <select class="form-control form-control-solid">
                                            <option>Select State Code</option>
                                            <option>MH</option>
                                            <option>KA</option>
                                            <option>DL</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-bold required">District Code:</label>
                                        <select class="form-control form-control-solid">
                                            <option>Select District Code</option>
                                            <option>01</option>
                                            <option>02</option>
                                            <option>03</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-bold required">Series:</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="Enter Series" />
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-bold required">Allotted Vehicle Number:</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="Enter Allotted Vehicle Number" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Upload R.C File:</label>
                                        <input type="file" class="form-control form-control-solid" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Engine Number:</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="Enter Engine Number" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Chassis Number:</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="Enter Chassis Number" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Year of Manufacture:</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="Enter Year of Manufacture" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">PUC (Date of Renewal):</label>
                                        <input type="date" class="form-control form-control-solid" placeholder="Select PUC Renewal Date" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Upload PUC File:</label>
                                        <input type="file" class="form-control form-control-solid" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Type of Policy:</label>
                                        <select class="form-control form-control-solid">
                                            <option>Select Policy Type</option>
                                            <option>Comprehensive</option>
                                            <option>Third-Party</option>
                                            <option>Own Damage</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Previous Policy Number:</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="Enter Previous Policy Number" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Previous Company Name:</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="Enter Previous Company Name" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Previous Date of Renewal:</label>
                                        <input type="date" class="form-control form-control-solid" placeholder="Select Previous Renewal Date" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Upload Motor Insurance File:</label>
                                        <input type="file" class="form-control form-control-solid" />
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary">Save changes</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-center">
                    <button class="btn btn-light-primary hover-scale">
                        <i class="fa-solid fa-download"></i>save
                    </button>
                </div>
            </div>

            <div class="tab-pane fade" id="kt_tab_pane_13" role="tabpanel">
                <div class="row g-5 mb-4">
                    <div class="container d-flex justify-content-between align-items-center my-4">
                        <h1>Your General Insurance Records</h1>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_2-3">
                            Launch demo modal
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="fw-bold fs-6 text-gray-800">
                                    <th>Sr.</th>
                                    <th>Insurance Company Name</th>
                                    <th>Policy Number</th>
                                    <th>File</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Sr.</td>
                                    <td>Insurance Company Name</td>
                                    <td>Policy Number</td>
                                    <td>File</td>
                                    <td>
                                        <button class="btn btn-light-warning btn-sm" data-bs-toggle="modal" data-bs-target="#kt_modal_2-3">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                    </td>
                                    <td>
                                        <button class="btn btn-light-danger btn-sm">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="modal bg-body fade" tabindex="-1" id="kt_modal_2-3">
                    <div class="modal-dialog modal-fullscreen">
                        <div class="modal-content shadow-none">
                            <div class="modal-header">
                                <h5 class="modal-title">Your General Insurance Records</h5>

                                <!--begin::Close-->
                                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                    <i class="ki-duotone ki-cross fs-2x"><span class="path1"></span><span class="path2"></span></i>
                                </div>
                                <!--end::Close-->
                            </div>

                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Policy Number:</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="Enter Policy Number" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Insurance Company Name:</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="Enter Insurance Company Name" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Type of General Policy :</label>
                                        <select class="form-control form-control-solid">
                                            <option>Select State Code</option>
                                            <option>MH</option>
                                            <option>KA</option>
                                            <option>DL</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Date of Established:</label>
                                        <input type="date" class="form-control form-control-solid" placeholder="Select Date of Registration" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Date of Registration:</label>
                                        <input type="date" class="form-control form-control-solid" placeholder="Select Date of Registration" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required"> Date of Expiry :</label>
                                        <input type="date" class="form-control form-control-solid" placeholder="Select Date of Registration" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Upload General Insurance File :</label>
                                        <input type="file" class="form-control form-control-solid" />
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary">Save changes</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-center">
                    <button class="btn btn-light-primary hover-scale">
                        <i class="fa-solid fa-download"></i>save
                    </button>
                </div>
            </div>

            <div class="tab-pane fade" id="kt_tab_pane_14" role="tabpanel">
                <div class="row g-5 mb-4">
                    <div class="container d-flex justify-content-between align-items-center my-4">
                        <h1>Your Health Insurance Records</h1>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_2-4">
                            Launch demo modal
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="fw-bold fs-6 text-gray-800">
                                    <th>Sr.</th>
                                    <th>Insurance Company Name</th>
                                    <th>Policy Number</th>
                                    <th>Policy Plan</th>
                                    <th>Health Insurance File</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Sr.</td>
                                    <td>Insurance Company Name</td>
                                    <td>Policy Number</td>
                                    <td>File</td>
                                    <td>Health Insurance File</td>
                                    <td>
                                        <button class="btn btn-light-warning btn-sm" data-bs-toggle="modal" data-bs-target="#kt_modal_2-4">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                    </td>
                                    <td>
                                        <button class="btn btn-light-danger btn-sm">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="modal bg-body fade" tabindex="-1" id="kt_modal_2-4">
                    <div class="modal-dialog modal-fullscreen">
                        <div class="modal-content shadow-none">
                            <div class="modal-header">
                                <h5 class="modal-title">Your Health Insurance Records</h5>

                                <!--begin::Close-->
                                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                    <i class="ki-duotone ki-cross fs-2x"><span class="path1"></span><span class="path2"></span></i>
                                </div>
                                <!--end::Close-->
                            </div>

                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Insurance Company Name:</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="Enter Insurance Company Name" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Policy Number:</label>
                                        <input type="text" class="form-control form-control-solid" placeholder="Enter Policy Number" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Policy Plan:</label>
                                        <input type="date" class="form-control form-control-solid" placeholder="Select Date of Registration" />
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold required">Upload Health Insurance File:</label>
                                        <input type="file" class="form-control form-control-solid" />
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary">Save changes</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-center">
                    <button class="btn btn-light-primary hover-scale">
                        <i class="fa-solid fa-download"></i>save
                    </button>
                </div>
            </div>

        </div>
    </div>

</div>