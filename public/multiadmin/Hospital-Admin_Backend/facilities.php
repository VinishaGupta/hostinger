<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Facilities</title>


<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/facilities.css">
<link rel="stylesheet" href="assets/css/responsive.css">


</head>


<body>



<div class="container">


    <!-- TOP BAR -->

    <div class="top-bar">


        <a 
        href="index.php"
        class="back-btn">

            ← Back

        </a>



        <button
        id="openFacilityModal"
        class="add-btn">

            + Add Facility

        </button>


    </div>



    <h1>

        Features

    </h1>





    <!-- FACILITY SECTION -->


    <div class="facility-wrapper">


        <h2>

            Available Facilities

        </h2>



        <div 
        id="facilityContainer"
        class="facility-grid">


        </div>



    </div>





    <button
    id="saveFacilities"
    class="save-btn">


        Save Selected Facilities


    </button>



</div>







<!-- =========================
        FACILITY MODAL
========================= -->


<div
id="facilityModal"
class="modal">


<div class="modal-content">



<div class="modal-header">


<h2 id="modalTitle">

Add Facility

</h2>



<span
id="closeModal"
class="close">

&times;

</span>


</div>






<div class="modal-body">



<input
type="hidden"
id="editFacilityId">





<label>

Facility Name

</label>


<input
type="text"
id="facilityName"
placeholder="Enter Facility Name">





<label>

Description

</label>


<textarea
id="facilityDescription"
placeholder="Enter Facility Description">

</textarea>






<label>

Facility Image

</label>


<input
type="file"
id="facilityImage"
accept="image/*">





<img
id="imagePreview"
class="image-preview">



</div>








<div class="modal-footer">


<button
id="createFacility"
class="add-btn">


Create


</button>



</div>



</div>


</div>








<script src="assets/js/facilities.js?v=1"></script>


</body>

</html>