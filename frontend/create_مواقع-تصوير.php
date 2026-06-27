**create_مواقع-تصوير.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $image = $_FILES['image'];

    // Validate image
    if (empty($image['name'])) {
        $_SESSION['error'] = 'Please select an image';
        header('Location: create_مواقع-تصوير.php');
        exit;
    }

    // Upload image
    $image_name = time() . '-' . $image['name'];
    $image_path = '../uploads/' . $image_name;
    move_uploaded_file($image['tmp_name'], $image_path);

    // Insert data into database
    $query = "INSERT INTO مواقع_تصوير (name, description, image) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sss', $name, $description, $image_name);
    $stmt->execute();

    // Redirect back to list page
    header('Location: list_مواقع-تصوير.php');
    exit;
}

// Include header
require_once '../includes/header.php';

// Include form
?>

<div class="container mx-auto p-4 md:p-6 lg:p-8">
    <h1 class="text-3xl font-bold mb-4">Create New مواقع تصوير</h1>

    <?php if (isset($_SESSION['error'])) : ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
            <?= $_SESSION['error'] ?>
            <?php unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data" class="space-y-4">
        <div class="flex flex-wrap -mx-3 mb-6">
            <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="name">
                    Name
                </label>
                <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="name" type="text" name="name" required>
            </div>
            <div class="w-full md:w-1/2 px-3">
                <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="description">
                    Description
                </label>
                <textarea class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="description" name="description" required></textarea>
            </div>
        </div>
        <div class="flex flex-wrap -mx-3 mb-6">
            <div class="w-full px-3">
                <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="image">
                    Image
                </label>
                <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="image" type="file" name="image" required>
            </div>
        </div>
        <button class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-2 px-4 rounded" type="submit" name="submit">
            Create
        </button>
    </form>
</div>

<?php
// Include footer
require_once '../includes/footer.php';
?>


**create_مواقع-تصوير.js**
javascript
$(document).ready(function() {
    // Submit form via AJAX
    $('form').submit(function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
            type: 'POST',
            url: '../backend/مواقع-تصوير.php',
            data: formData,
            processData: false,
            contentType: false,
            success: function(data) {
                if (data == 'success') {
                    window.location.href = 'list_مواقع-تصوير.php';
                } else {
                    console.log(data);
                }
            },
            error: function(xhr, status, error) {
                console.log(xhr.responseText);
            }
        });
    });
});


**backend/مواقع-تصوير.php**

<?php
// Include database connection
require_once '../config/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $image = $_FILES['image'];

    // Validate image
    if (empty($image['name'])) {
        echo 'error';
        exit;
    }

    // Upload image
    $image_name = time() . '-' . $image['name'];
    $image_path = '../uploads/' . $image_name;
    move_uploaded_file($image['tmp_name'], $image_path);

    // Insert data into database
    $query = "INSERT INTO مواقع_تصوير (name, description, image) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sss', $name, $description, $image_name);
    $stmt->execute();

    // Redirect back to list page
    echo 'success';
    exit;
}