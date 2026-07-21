**create_اختبارات.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
require_once 'header.php';
require_once 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <h1 class="text-3xl font-bold text-slate-900 mb-4">إضافة اختبار جديد</h1>

    <form id="create-form" class="bg-white rounded-lg shadow-md p-4">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="name" class="block text-sm font-medium text-slate-900 mb-2">اسم الاختبار</label>
                <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 bg-slate-100 rounded-lg border border-slate-300 focus:ring-indigo-500 focus:border-indigo-500" placeholder="اسم الاختبار">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-slate-900 mb-2">وصف الاختبار</label>
                <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 bg-slate-100 rounded-lg border border-slate-300 focus:ring-indigo-500 focus:border-indigo-500" placeholder="وصف الاختبار"></textarea>
            </div>
            <div>
                <label for="date" class="block text-sm font-medium text-slate-900 mb-2">تاريخ الاختبار</label>
                <input type="date" id="date" name="date" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 bg-slate-100 rounded-lg border border-slate-300 focus:ring-indigo-500 focus:border-indigo-500" placeholder="تاريخ الاختبار">
            </div>
            <div>
                <label for="time" class="block text-sm font-medium text-slate-900 mb-2">ساعة الاختبار</label>
                <input type="time" id="time" name="time" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 bg-slate-100 rounded-lg border border-slate-300 focus:ring-indigo-500 focus:border-indigo-500" placeholder="ساعة الاختبار">
            </div>
        </div>

        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">حفظ</button>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();

            var formData = $(this).serialize();

            $.ajax({
                type: 'POST',
                url: '../backend/اختبارات.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_اختبارات.php';
                    } else {
                        alert('Error: ' + response);
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
require_once 'footer.php';
?>


**backend/اختبارات.php**

<?php
// Check if form data is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Extract form data
    $name = $_POST['name'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    // Insert data into database
    $sql = "INSERT INTO اختبارات (name, description, date, time) VALUES ('$name', '$description', '$date', '$time')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo 'success';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
} else {
    echo 'Error: Invalid request method';
}
?>