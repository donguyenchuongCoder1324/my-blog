<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>My Blog - Lập Trình Mạng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header -->
    <div class="header-bg d-flex align-items-center justify-content-center ">
        <div class="text-center">
            <h1 class="display-3">My Blog Cá Nhân</h1>
            <p class="lead">Chia sẻ kiến thức Lập Trình Mạng</p>
        </div>
    </div>

    <!-- Menu -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">Home</a>
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="about.php">About Me</a></li>
            </ul>
        </div>
    </nav>

    <!-- Danh sách bài viết -->
    <div class="container my-5">
        <div class="row">
            <?php
            $sql = "SELECT * FROM posts ORDER BY created_at DESC";
            $result = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($result)) {
                $image = $row['featured_image'] ? $row['featured_image'] : 'default.jpg';
                echo '<div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <img src="uploads/'.$image.'" class="card-img-top post-img" alt="Ảnh bài viết">
                            <div class="card-body">
                                <h3><a href="post.php?id='.$row['id'].'" class="text-decoration-none text-primary">'.$row['title'].'</a></h3>
                                <small class="text-muted">'.$row['author'].' - '.$row['created_at'].'</small>
                                <p class="mt-2">'.substr($row['content'], 0, 150).'...</p>
                            </div>
                        </div>
                      </div>';
            }
            ?>
        </div>
    </div>
</body>
</html>