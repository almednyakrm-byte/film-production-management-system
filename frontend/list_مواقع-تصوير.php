**list_مواقع-تصوير.php**

<?php
// Session validation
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
    <title>مواقع تصوير</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .emerald-600 {
            color: #008E77;
        }
        .teal-500 {
            color: #0097A7;
        }
    </style>
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow-md p-4">
        <nav class="flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">الرئيسية</a>
            <div class="flex items-center">
                <span class="text-lg font-bold"><?= $_SESSION['username'] ?></span>
                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="location.href='logout.php'">تسجيل الخروج</button>
            </div>
        </nav>
    </header>
    <main class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">مواقع تصوير</h1>
        <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_مواقع-تصوير.php'">إضافة جديد</button>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-600" placeholder="بحث...">
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
        </div>
        <table class="w-full border-collapse border border-gray-400">
            <thead>
                <tr>
                    <th class="border border-gray-400 px-4 py-2">اسم الموقع</th>
                    <th class="border border-gray-400 px-4 py-2">حذف</th>
                    <th class="border border-gray-400 px-4 py-2">تعديل</th>
                </tr>
            </thead>
            <tbody id="records">
                <?php
                // Fetch records from backend
                $records = fetchRecords();
                foreach ($records as $record) {
                    ?>
                    <tr>
                        <td class="border border-gray-400 px-4 py-2"><?= $record['name'] ?></td>
                        <td class="border border-gray-400 px-4 py-2">
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(<?= $record['id'] ?>)">حذف</button>
                        </td>
                        <td class="border border-gray-400 px-4 py-2">
                            <a href="edit_مواقع-تصوير.php?id=<?= $record['id'] ?>" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">تعديل</a>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </main>

    <script>
        function searchRecords() {
            const searchInput = document.getElementById('search');
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/مواقع-تصوير.php?search=' + searchQuery)
                    .then(response => response.json())
                    .then(data => {
                        const records = document.getElementById('records');
                        records.innerHTML = '';
                        data.forEach(record => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="border border-gray-400 px-4 py-2">${record.name}</td>
                                <td class="border border-gray-400 px-4 py-2">
                                    <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                                </td>
                                <td class="border border-gray-400 px-4 py-2">
                                    <a href="edit_مواقع-تصوير.php?id=${record.id}" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">تعديل</a>
                                </td>
                            `;
                            records.appendChild(row);
                        });
                    });
            } else {
                fetchRecords();
            }
        }

        function deleteRecord(id) {
            if (confirm('هل تريد حذف هذا الموقع؟')) {
                fetch('../backend/مواقع-تصوير.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('تم حذف الموقع بنجاح');
                            searchRecords();
                        } else {
                            alert('حدث خطأ أثناء حذف الموقع');
                        }
                    })
                    .catch(error => console.error(error));
            }
        }

        function fetchRecords() {
            return fetch('../backend/مواقع-تصوير.php')
                .then(response => response.json())
                .then(data => data.records);
        }

        searchRecords();
    </script>
</body>
</html>


**backend/مواقع-تصوير.php**

<?php
// Fetch records from database
$records = array();
$records[] = array('id' => 1, 'name' => 'موقع 1');
$records[] = array('id' => 2, 'name' => 'موقع 2');
$records[] = array('id' => 3, 'name' => 'موقع 3');

if (isset($_GET['search'])) {
    $searchQuery = $_GET['search'];
    $records = array_filter($records, function ($record) use ($searchQuery) {
        return strpos($record['name'], $searchQuery) !== false;
    });
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $records = array_filter($records, function ($record) use ($id) {
        return $record['id'] !== $id;
    });
}

header('Content-Type: application/json');
echo json_encode(array('records' => $records));
exit;
?>


Note: This is a basic implementation and you should adapt it to your specific needs and database schema. Also, make sure to replace the `backend/مواقع-تصوير.php` file with your actual backend script.