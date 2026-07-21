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
    <title>منصة تعلم عبر الإنترنت للغة العربية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center py-4">
        <h1 class="text-3xl font-bold text-slate-900">منصة تعلم عبر الإنترنت للغة العربية</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>
    <div class="glassmorphism mx-auto w-1/2 p-4">
        <h2 class="text-2xl font-bold text-slate-900">مرحباً بكم</h2>
        <div class="flex justify-between items-center py-4">
            <div class="w-1/2">
                <h3 class="text-lg font-bold text-slate-900">إحصائيات</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h4 class="text-lg font-bold text-slate-900">طلاب</h4>
                        <p id="students-count" class="text-lg text-slate-900"></p>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h4 class="text-lg font-bold text-slate-900">مقررات</h4>
                        <p id="courses-count" class="text-lg text-slate-900"></p>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h4 class="text-lg font-bold text-slate-900">اساتذة</h4>
                        <p id="teachers-count" class="text-lg text-slate-900"></p>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h4 class="text-lg font-bold text-slate-900">اختبارات</h4>
                        <p id="exams-count" class="text-lg text-slate-900"></p>
                    </div>
                </div>
            </div>
            <div class="w-1/2">
                <h3 class="text-lg font-bold text-slate-900">روابط سريعة</h3>
                <ul class="list-none p-0">
                    <li class="py-2">
                        <a href="modules.php" class="text-lg text-slate-900 hover:text-indigo-500">مقررات</a>
                    </li>
                    <li class="py-2">
                        <a href="materials.php" class="text-lg text-slate-900 hover:text-indigo-500">مaterails</a>
                    </li>
                    <li class="py-2">
                        <a href="students.php" class="text-lg text-slate-900 hover:text-indigo-500">طلاب</a>
                    </li>
                    <li class="py-2">
                        <a href="teachers.php" class="text-lg text-slate-900 hover:text-indigo-500">اساتذة</a>
                    </li>
                    <li class="py-2">
                        <a href="exams.php" class="text-lg text-slate-900 hover:text-indigo-500">اختبارات</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('students-count').innerText = data.students_count;
                document.getElementById('courses-count').innerText = data.courses_count;
                document.getElementById('teachers-count').innerText = data.teachers_count;
                document.getElementById('exams-count').innerText = data.exams_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code assumes you have a PHP backend with an API endpoint at `/api/stats` that returns a JSON object with the stats data. The JavaScript code fetches this data and updates the corresponding HTML elements with the stats.

Please note that you need to replace the API endpoint URL with your actual backend API endpoint URL.

Also, make sure to create the necessary PHP backend files (e.g. `api/stats.php`) to handle the API requests and return the stats data in JSON format.