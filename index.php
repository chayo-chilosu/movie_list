<?php
$conn = mysqli_connect("localhost", "root", "", "movie_db");
mysqli_set_charset($conn, "utf8");

$error_msg = "";

// --- ส่วนของการลบข้อมูล ---
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM movies WHERE id = $id");
    header("Location: index.php"); // refresh หน้า
    exit();
}

// --- ส่วนของการเพิ่มข้อมูล (Logic เดิม) ---
if (isset($_POST['submit'])) {
    $movie_id = mysqli_real_escape_string($conn, $_POST['movie_id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $links = mysqli_real_escape_string($conn, $_POST['links']);
    $rating = $_POST['rating'];

    $check_result = mysqli_query($conn, "SELECT movie_id FROM movies WHERE movie_id = '$movie_id'");
    if (mysqli_num_rows($check_result) > 0) {
        $error_msg = "❌ รหัสหนัง '$movie_id' นี้มีอยู่ในระบบแล้ว!";
    } else {
        mysqli_query($conn, "INSERT INTO movies (movie_id, title, links, rating) VALUES ('$movie_id', '$title', '$links', '$rating')");
        $error_msg = "✅ บันทึกเรียบร้อย";
    }
}

// --- การดึงข้อมูล ---
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'created_at';
$sql_select = "SELECT * FROM movies WHERE title LIKE '%$search%' OR movie_id LIKE '%$search%'";
$sql_select .= ($sort == 'rating') ? " ORDER BY rating ASC" : " ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql_select);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Movie Manager</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 900px; background: white; padding: 20px; margin: auto; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .alert-success { background: #d4edda; color: #155724; }
        form { margin-bottom: 20px; }
        input, textarea, select { width: 100%; padding: 8px; margin: 5px 0 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .btn-edit { color: #007bff; text-decoration: none; margin-right: 10px; }
        .btn-delete { color: #dc3545; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <h2>🎬 เพิ่มหนังใหม่</h2>
    <?php if ($error_msg): ?>
        <div class="alert <?php echo (strpos($error_msg, '❌') !== false) ? 'alert-error' : 'alert-success'; ?>"><?php echo $error_msg; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="movie_id" placeholder="รหัสหนัง" required>
        <input type="text" name="title" placeholder="ชื่อหนัง" required>
        <textarea name="links" placeholder="ลิ้งค์ (คั่นด้วยจุลภาคหรือขึ้นบรรทัดใหม่)"></textarea>
        <select name="rating">
            <option value="Like">ชอบ (Like)</option>
            <option value="Neutral" selected>เฉยๆ (Neutral)</option>
        </select>
        <button type="submit" name="submit" style="background:#28a745; color:white; border:none; padding:10px; cursor:pointer; width:100%;">บันทึกข้อมูล</button>
    </form>

    <hr>
    <h3>รายการทั้งหมด</h3>
    <form method="GET">
        <div style="display:flex; gap:5px;">
            <input type="text" name="search" placeholder="ค้นหา..." value="<?php echo htmlspecialchars($search); ?>">
            <select name="sort" style="width:200px;">
                <option value="date" <?php echo $sort=='date'?'selected':''; ?>>ใหม่ล่าสุด</option>
                <option value="rating" <?php echo $sort=='rating'?'selected':''; ?>>ความชอบ</option>
            </select>
            <button type="submit">กรอง</button>
        </div>
    </form>

    <table>
        <tr>
            <th>รหัส</th><th>ชื่อ</th><th>ลิ้งค์</th><th>ความชอบ</th><th>จัดการ</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['movie_id']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td>
                <?php 
                $links = preg_split('/\r\n|[\r\n,]/', $row['links']);
                foreach($links as $l) if(trim($l)) echo "<a href='".trim($l)."' target='_blank'>ดู</a> ";
                ?>
            </td>
            <td><?php echo $row['rating']=='Like'?'❤️':'😐'; ?></td>
            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">แก้ไข</a>
                <a href="index.php?delete_id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('ยืนยันการลบ?')">ลบ</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>