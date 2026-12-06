<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instruction and Method</title>

    <!-- Bootstrap CSS (required for Summernote) -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <!-- Summernote CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.css" rel="stylesheet">

    <!-- jQuery and Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>

    <!-- Summernote JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

                $.ajax({
                    url: 'db/instuctionMethod.php', // PHP file to handle content save
                    type: 'POST',
                    data: { content: content },
                    success: function (response) {
                        Swal.fire({
                            title: 'Success!',
                            text: 'Content saved successfully!',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.reload(); // Reload page after alert
                        });
                    },
                    error: function (response) {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Error saving content.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });

            });
        });
    </script>
</head>

<body>

    <div class="container mt-5">
        <h2>Instruction And Method</h2>
        <form id="saveForm" method="POST">
            <textarea id="summernote"></textarea>
            <button type="submit" class="btn btn-primary mt-3">Save Content</button>
        </form>
    </div>

</body>

</html>