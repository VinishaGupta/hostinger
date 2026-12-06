<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Type of Medical Firm</title>

<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/table.css">
<link rel="stylesheet" href="assets/css/responsive.css">
<link rel="stylesheet" href="assets/css/type-medical-firm.css">

</head>

<body>

<div class="container">

<div class="top-bar">

<a
href="index.php"
class="back-btn">

← Back

</a>

</div>

<h1>

Type of Medical Firm

</h1>

<!-- =====================================
CATEGORY SECTION
====================================== -->

<div class="master-card">

<h2>

Medical Firm Category

</h2>

<div class="row">

<div class="field">

<label>

Select Category

</label>

<select id="categoryDropdown">

<option value="">Select Category</option>

<option value="other">+ Other</option>

</select>

</div>

<div
class="field"
id="otherCategoryWrapper"
style="display:none;">

<label>

Category Name

</label>

<input
type="text"
id="categoryName"
placeholder="Enter Category">

</div>

<div
class="field button-field"
id="addCategoryWrapper"
style="display:none;">

<button
id="addCategoryBtn"
class="add-btn">

Add Category

</button>

</div>

</div>

</div>

<!-- =====================================
TYPE SECTION
====================================== -->

<div class="master-card">

<h2>

Medical Firm Type

</h2>

<div class="row">

<div class="field">

<label>

Medical Firm Type

</label>

<input
id="firmTypeName"
placeholder="Enter Type">

</div>

<div class="field button-field">

<button
id="addTypeBtn"
class="add-btn">

Add Type

</button>

</div>

</div>

</div>

<!-- =====================================
TABLE
====================================== -->

<div id="firmContainer">

</div>

<script src="assets/js/type-medical-firm.js"></script>

</body>

</html>