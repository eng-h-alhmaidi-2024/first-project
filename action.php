<?php
$conn = mysqli_connect("localhost", "root", "", "task_db");

// 1. حذف البطاقة بالاسم
if (isset($_GET['delete_name'])) {
    $name = mysqli_real_escape_string($conn, $_GET['delete_name']);
    
    $res = mysqli_query($conn, "SELECT image FROM users WHERE name = '$name' LIMIT 1");
    if ($res && $row = mysqli_fetch_assoc($res)) {
        $file = "uploads/" . $row['image'];
        if (!empty($row['image']) && file_exists($file)) {
            @unlink($file);
        }
    }

    mysqli_query($conn, "DELETE FROM users WHERE name = '$name' LIMIT 1");
    header("Location: index.php");
    exit();
}

// 2. تغيير الصورة بالاسم
if (isset($_GET['edit_name'])) {
    $name = mysqli_real_escape_string($conn, $_GET['edit_name']);
    
    if (isset($_POST['update_img'])) {
        $new_image = $_FILES['new_image']['name'];
        $tmp_name = $_FILES['new_image']['tmp_name'];
        
        $res = mysqli_query($conn, "SELECT image FROM users WHERE name = '$name' LIMIT 1");
        if ($res && $row = mysqli_fetch_assoc($res)) {
            $old_file = "uploads/" . $row['image'];
            if (!empty($row['image']) && file_exists($old_file)) {
                @unlink($old_file);
            }
        }

        move_uploaded_file($tmp_name, "uploads/" . $new_image);
        mysqli_query($conn, "UPDATE users SET image = '$new_image' WHERE name = '$name' LIMIT 1");
        
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تغيير الصورة</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); text-align: center; width: 320px; }
        button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; margin-top: 15px; font-size: 16px; }
        a { display: inline-block; margin-top: 15px; color: #666; text-decoration: none; }
    </style>
</head>
<body>
    <div class="box">
        <h3>اختر الصورة الجديدة</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="new_image" accept="image/*" required>
            <button type="submit" name="update_img">حفظ التغيير</button>
        </form>
        <a href="index.php">إلغاء والعودة</a>
    </div>
</body>
</html>