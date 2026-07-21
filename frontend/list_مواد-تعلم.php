**list_مواد-تعلم.php**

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
    <title>مواد تعلم</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .bg-slate-900 {
            background-color: #1a1d23;
        }
        .text-indigo-500 {
            color: #6b7280;
        }
    </style>
</head>
<body class="bg-slate-900">
    <div class="max-w-7xl mx-auto p-4">
        <nav class="bg-slate-900 py-2">
            <div class="container mx-auto flex justify-between items-center">
                <a href="index.php" class="text-indigo-500 hover:text-white">الرئيسية</a>
                <div class="flex items-center">
                    <span class="text-indigo-500 mr-2">مرحباً <?= $_SESSION['username']; ?></span>
                    <a href="logout.php" class="text-indigo-500 hover:text-white">تسجيل الخروج</a>
                </div>
            </div>
        </nav>
        <div class="container mx-auto p-4 mt-4">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-indigo-500 text-2xl">مواد تعلم</h2>
                <a href="create_مواد-تعلم.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إضافة جديد</a>
            </div>
            <div class="flex justify-between items-center mb-4">
                <input type="search" id="search" class="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="بحث...">
                <button id="search-btn" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">بحث</button>
            </div>
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="px-4 py-2">اسم المادة</th>
                        <th class="px-4 py-2">حذف</th>
                        <th class="px-4 py-2">تعديل</th>
                    </tr>
                </thead>
                <tbody id="records">
                    <!-- Records will be fetched here -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('search');
        const searchBtn = document.getElementById('search-btn');
        const records = document.getElementById('records');

        searchBtn.addEventListener('click', () => {
            fetch('../backend/مواد-تعلم.php', {
                method: 'GET',
                params: {
                    search: searchInput.value
                }
            })
            .then(response => response.json())
            .then(data => {
                records.innerHTML = '';
                data.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="px-4 py-2">${record.اسم_المادة}</td>
                        <td class="px-4 py-2">
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                        </td>
                        <td class="px-4 py-2">
                            <a href="edit_مواد-تعلم.php?id=${record.id}" class="text-indigo-500 hover:text-white">تعديل</a>
                        </td>
                    `;
                    records.appendChild(row);
                });
            });
        });

        function deleteRecord(id) {
            if (confirm('هل تريد حذف هذا السجل؟')) {
                fetch('../backend/مواد-تعلم.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم حذف السجل بنجاح');
                        window.location.reload();
                    } else {
                        alert('حدث خطأ أثناء حذف السجل');
                    }
                });
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/fetch@2.6.0/dist/fetch.min.js"></script>
</body>
</html>

**backend/مواد-تعلم.php**

<?php
// Assuming you have a database connection established
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $query = "SELECT * FROM مواد_تعلم WHERE اسم_المادة LIKE '%$search%'";
} else {
    $query = "SELECT * FROM مواد_تعلم";
}

$result = mysqli_query($conn, $query);
$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

if (isset($_GET['search'])) {
    echo json_encode(array('data' => $data));
} else {
    echo json_encode(array('data' => $data));
}

if (isset($_DELETE['id'])) {
    $id = $_DELETE['id'];
    $query = "DELETE FROM مواد_تعلم WHERE id = '$id'";
    mysqli_query($conn, $query);
    echo json_encode(array('success' => true));
}
?>

Note: This is a basic example and you should adjust it according to your needs. Also, make sure to replace the `backend/مواد-تعلم.php` file with your actual backend script.