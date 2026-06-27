**edit_مشاريع.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get project ID from URL
$id = $_GET['id'];

// Fetch project details via AJAX
$project = json_decode(file_get_contents('../backend/مشاريع.php?id=' . $id), true);

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل مشروع</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h1 class="text-lg font-bold text-emerald-600 mb-4">تعديل مشروع</h1>
        <form id="edit-project-form">
            <div class="mb-4">
                <label for="title" class="block text-sm font-bold text-gray-700 mb-2">عنوان المشروع</label>
                <input type="text" id="title" name="title" value="<?= $project['title'] ?>" class="w-full p-2 text-sm text-gray-700 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-bold text-gray-700 mb-2">وصف المشروع</label>
                <textarea id="description" name="description" class="w-full p-2 text-sm text-gray-700 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600"><?= $project['description'] ?></textarea>
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-md">تعديل</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-project-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/مشاريع.php',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_<?= $_SESSION['mod_slug'] ?>.php';
                        } else {
                            alert('Error updating project');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/مشاريع.php**

<?php
// Check if project ID is set
if (!isset($_GET['id'])) {
    http_response_code(400);
    exit;
}

// Connect to database
$conn = new PDO('mysql:host=localhost;dbname=database_name', 'username', 'password');

// Get project details
$stmt = $conn->prepare('SELECT * FROM مشاريع WHERE id = :id');
$stmt->bindParam(':id', $_GET['id']);
$stmt->execute();
$project = $stmt->fetch();

// Return project details as JSON
header('Content-Type: application/json');
echo json_encode($project);

// Close database connection
$conn = null;
?>


Note: Replace `database_name`, `username`, and `password` with your actual database credentials. Also, make sure to update the `list_<?= $_SESSION['mod_slug'] ?>.php` URL to point to the correct list page.