<?php
$conn = mysqli_connect("localhost", "root", "", "movie_db");
mysqli_set_charset($conn, "utf8");

$id = $_GET['id'];
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM movies WHERE id = $id"));

if (isset($_POST['update'])) {
    $movie_id = mysqli_real_escape_string($conn, $_POST['movie_id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $links = mysqli_real_escape_string($conn, $_POST['links']);
    $rating = $_POST['rating'];

    // ตรวจสอบรหัสซ้ำ (ยกเว้นรหัสเดิมของตัวมันเอง)
    $check = mysqli_query($conn, "SELECT id FROM movies WHERE movie_id = '$movie_id' AND id != $id");
    if (mysqli_num_rows($check) > 0) {
        $error = "❌ รหัสหนังซ้ำกับรายการอื่น!";
    } else {
        mysqli_query($conn, "UPDATE movies SET movie_id='$movie_id', title='$title', links='$links', rating='$rating' WHERE id=$id");
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขข้อมูล</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 500px; background: white; padding: 20px; margin: auto; border-radius: 8px; }
        input, textarea, select { width: 100%; padding: 8px; margin: 10px 0; border: 1px solid #ddd; }
    </style>
</head>
<body>
<div class="container">
    <h2>✏️ แก้ไขข้อมูลหนัง</h2>
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    <form method="POST">
        <label>รหัสหนัง:</label>
        <input type="text" name="movie_id" value="<?php echo $row['movie_id']; ?>" required>
        <label>ชื่อหนัง:</label>
        <input type="text" name="title" value="<?php echo $row['title']; ?>" required>
        <label>ลิ้งค์:</label>
        <textarea name="links" rows="5"><?php echo $row['links']; ?></textarea>
        <label>ความชอบ:</label>
        <select name="rating">
            <option value="Like" <?php echo $row['rating']=='Like'?'selected':''; ?>>ชอบ (Like)</option>
            <option value="Neutral" <?php echo $row['rating']=='Neutral'?'selected':''; ?>>เฉยๆ (Neutral)</option>
        </select>
        <button type="submit" name="update" style="background:#007bff; color:white; border:none; padding:10px; width:100%; cursor:pointer;">อัปเดตข้อมูล</button>
        <p><a href="index.php">⬅️ ยกเลิกและกลับหน้าหลัก</a></p>
    </form>
</div>
</body>
</html>