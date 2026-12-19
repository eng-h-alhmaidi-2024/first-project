<?php
$conn = mysqli_connect("localhost", "root", "", "task_db");

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];

    $image_name = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp_name, "uploads/" . $image_name);

    $sql = "INSERT INTO users (name, age, dob, gender, image) VALUES ('$name', '$age', '$dob', '$gender', '$image_name')";
    mysqli_query($conn, $sql);
    header("Location: index.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>التكليف العملي</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; margin: 20px; }
        .container { display: flex; gap: 30px; align-items: flex-start; }
        .form-box { width: 30%; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-box input, .form-box select { width: 100%; padding: 8px; margin: 8px 0 15px; box-sizing: border-box; }
        .form-box button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .cards-box { width: 70%; display: flex; flex-wrap: wrap; gap: 20px; }
        .card { background: #fff; width: 220px; padding: 15px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); text-align: center; }
        .card img { width: 90px; height: 90px; border-radius: 50%; object-fit: cover; margin-bottom: 10px; border: 2px solid #ddd; }
        .card h3 { margin: 5px 0; color: #333; }
        .card p { margin: 4px 0; color: #666; font-size: 14px; }
        .actions { margin-top: 12px; display: flex; justify-content: center; gap: 8px; }
        .btn-edit { background: #007bff; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 13px; }
        .btn-delete { background: #dc3545; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 13px; }
    </style>
</head>
<body>

<div class="container">
    <div class="form-box">
        <h2>إضافة بيانات جديدة</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>الاسم:</label>
            <input type="text" name="name" required>

            <label>العمر:</label>
            <input type="number" name="age" required>

            <label>تاريخ الميلاد:</label>
            <input type="date" name="dob" required>

            <label>الجنس:</label>
            <select name="gender" required>
                <option value="ذكر">ذكر</option>
                <option value="أنثى">أنثى</option>
            </select>

            <label>الصورة:</label>
            <input type="file" name="image" accept="image/*" required>

            <button type="submit" name="add">إضافة</button>
        </form>
    </div>

    <div class="cards-box">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="card">
                <img src="uploads/<?php echo $row['image']; ?>" alt="صورة">
                <h3><?php echo $row['name']; ?></h3>
                <p>العمر: <?php echo $row['age']; ?></p>
                <p>الميلاد: <?php echo $row['dob']; ?></p>
                <p>الجنس: <?php echo $row['gender']; ?></p>
                
                <div class="actions">
                    <a href="action.php?edit_name=<?php echo urlencode($row['name']); ?>" class="btn-edit">تغيير الصورة</a>
                    <a href="action.php?delete_name=<?php echo urlencode($row['name']); ?>" class="btn-delete">حذف</a>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>
