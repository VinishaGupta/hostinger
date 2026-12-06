<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Festival</title>

    <!-- Bootstrap CSS (required for Summernote) -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <!-- Summernote CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.css" rel="stylesheet">

    <!-- jQuery and Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>

    <!-- Summernote JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>

    <script>
        $(document).ready(function () {
            // Initialize Summernote with image upload
            $('#summernote').summernote({
                height: 300, // Set editor height
                callbacks: {
                    onImageUpload: function (files) {
                        uploadImage(files[0]);
                    }
                }
            });

            // Function to handle image upload
            function uploadImage(file) {
                var data = new FormData();
                data.append("file", file);

                $.ajax({
                    url: 'db/upload_image.php', // PHP file to handle image upload
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: data,
                    type: "POST",
                    success: function (url) {
                        // Insert uploaded image into the editor
                        $('#summernote').summernote('insertImage', url);
                    },
                    error: function (data) {
                        console.error("Image upload failed.");
                    }
                });
            }

            // Form submission
            $('#saveForm').on('submit', function (e) {
                e.preventDefault();

                var content = $('#summernote').val(); // Get Summernote content
                var subjectName = $('#subjectNameId').val(); // Get Summernote content
                var subjectDate = $('#subjectDateId').val(); // Get Summernote content

                $.ajax({
                    url: 'db/saveFormFestival.php', // PHP file to handle content save
                    type: 'POST',
                    data: {
                        content: content,
                        subjectName: subjectName,
                        subjectDate: subjectDate
                    },
                    success: function (response) {
                        // alert("Content saved successfully!");
                        Swal.fire({
                            icon: 'success',
                            title: 'Today Festival!',
                            text: 'Today Festival has been sent successfully.',
                            confirmButtonText: 'OK'
                        }).then(()=>{
                               window.location.reload();
                        });

                     
                    },
                    error: function (response) {
                        alert("Error saving content.");
                    }
                });
            });
        });
    </script>
</head>

<body>
    <form id="saveForm" method="POST">
        <div class="container mt-5 card ">
            <h2 class="text-center text-capitalize">create festival information</h2>
            <div class="card-body">
                <h5>Subject</h5>
                <input type="text" id="subjectNameId" name="subjectName" class="form-control"
                    placeholder="Enter subject" required>

                <hr>

                <h5>Description</h5>

                <textarea id="summernote"></textarea>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <input type="date" id="subjectDateId" class="form-control w-auto" required>
                    <button type="submit" name="submitSubject" class="btn btn-primary"
                        id="goodThoughtButton">Submit</button>
                </div>

            </div>
        </div>
    </form>
</body>

</html>