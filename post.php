<?php include 'config.php';
if (!isset($_GET['id'])) { die('Không có bài viết'); }
$id = $_GET['id'];
$sql = "SELECT * FROM posts WHERE id = $id";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) == 0) { die('Bài viết không tồn tại'); }
$row = mysqli_fetch_assoc($result);
$image = $row['featured_image'] ? $row['featured_image'] : 'default.jpg';

// Định dạng lại ngày chỉ lấy ngày/tháng/năm
$date = date('d/m/Y', strtotime($row['created_at']));
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($row['title']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">Home</a>
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="about.php">About Me</a></li>
            </ul>
        </div>
    </nav>

    <div class="container my-5">
        <img src="uploads/<?php echo $image; ?>" class="post-img mb-4 rounded" alt="Ảnh bài viết">
        <h1><?php echo htmlspecialchars($row['title']); ?></h1>
        <small ><?php echo $row['author']; ?> - <?php echo $date; ?></small>
        <hr>
        <div class="mt-4"><?php echo nl2br(htmlspecialchars($row['content'])); ?></div>
        <a href="index.php" class="btn btn-primary mt-4">Quay lại trang chủ</a>
    </div>
</body>
</html>