<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة مواقع تصوير سينمائي</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">نظام إدارة مواقع تصوير سينمائي</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">مرحباً بكم</h2>
            <p>إدارة المشاريع، تتبع الإنتاج، إدارة المعدات</p>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">مواقع تصوير</h3>
                    <p id="locations-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">مشاريع</h3>
                    <p id="projects-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">معدات</h3>
                    <p id="equipment-count"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">روابط سريعة</h2>
            <ul class="list-none p-0 m-0">
                <li class="mb-2"><a href="locations.php" class="text-emerald-600 hover:text-teal-500">مواقع تصوير</a></li>
                <li class="mb-2"><a href="projects.php" class="text-emerald-600 hover:text-teal-500">مشاريع</a></li>
                <li class="mb-2"><a href="equipment.php" class="text-emerald-600 hover:text-teal-500">معدات</a></li>
            </ul>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('locations-count').textContent = data.locations_count;
                document.getElementById('projects-count').textContent = data.projects_count;
                document.getElementById('equipment-count').textContent = data.equipment_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code assumes you have a backend API that returns the stats data in JSON format. The API endpoint is assumed to be `/api/stats`. You'll need to replace this with your actual API endpoint.

The code uses Tailwind CSS for styling and Glassmorphism card layout. The color palette is set to Emerald and Teal as per your request.

The JavaScript code fetches the stats data from the backend API and updates the page with the received data.

Note: This code is for the index.php file of your project. You'll need to create the backend API and the other PHP files (login.php, logout.php, locations.php, projects.php, equipment.php) to complete the project.