<?php
// Thông tin cá nhân
$hoTen = "Nguyễn Cẩm Tú";
$mssv = "225002051";
$lop = "CNTT D2025A";
$email = "nguyencamtu121307@gmail.com";
$gioiThieu = "Mình là sinh viên năm 2 ngành Công nghệ thông tin trường Đại học Thủ đô Hà Nội, hiện đang học tập và thực hành phát triển kỹ năng chuyên ngành.";

// Danh sách các dự án đã làm
$duAn = [
    [
        "ten" => "Thiết kế website bán mỹ phẩm Yves Saint Laurent (Dự án Lập trình Web)",
        "congNghe" => "HTML, CSS, JavaScript, Vs Code, MySQL",
        "moTa" => "Dự án thuộc học phần Lập trình Web, xây dựng giao diện trưng bày sản phẩm, danh mục mỹ phẩm, giỏ hàng và quản lý dữ liệu."
    ],
    [
        "ten" => "Website luyện tập trắc nghiệm theo chủ đề",
        "congNghe" => "HTML, CSS, JavaScript, PHP, MySQL",
        "moTa" => "Hệ thống hỗ trợ người dùng chọn chủ đề ôn tập, làm bài thi trắc nghiệm trực tuyến và tự động chấm điểm sau khi nộp bài."
    ],
    [
        "ten" => "Hệ thống quản lý sản xuất khẩu trang",
        "congNghe" => "C++ / Java, SQL Server / MySQL",
        "moTa" => "Quản lý quy trình nhập nguyên vật liệu, theo dõi tiến độ các dây chuyền sản xuất và thống kê sản lượng thành phẩm."
    ],
    [
        "ten" => "Ứng dụng quản lý kho hàng",
        "congNghe" => "C++, Vs Code, MySQL",
        "moTa" => "Quản lý phiếu nhập kho, xuất kho, kiểm kê số lượng hàng tồn và cảnh báo khi sản phẩm sắp hết hàng."
    ],
    [
        "ten" => "Quản lý nhân viên",
        "congNghe" => "C++, MySQL",
        "moTa" => "Lưu trữ hồ sơ nhân sự, phân chia phòng ban, theo dõi chấm công và tính lương cơ bản hàng tháng."
    ]
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giới thiệu bản thân - <?php echo $hoTen; ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; line-height: 1.6; color: #333; padding: 0 20px; }
        .card { border: 1px solid #ddd; border-radius: 8px; padding: 20px; margin-bottom: 20px; background: #f9f9f9; }
        h1, h2 { color: #0056b3; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Thông tin cá nhân</h1>
        <p><strong>Họ và tên:</strong> <?php echo $hoTen; ?></p>
        <p><strong>MSSV:</strong> <?php echo $mssv; ?></p>
        <p><strong>Lớp:</strong> <?php echo $lop; ?></p>
        <p><strong>Email:</strong> <?php echo $email; ?></p>
        <p><strong>Giới thiệu:</strong> <?php echo $gioiThieu; ?></p>
    </div>

    <h2>Các dự án đã thực hiện</h2>
    <?php foreach ($duAn as $da): ?>
        <div class="card">
            <h3><?php echo $da['ten']; ?></h3>
            <p><strong>Công nghệ sử dụng:</strong> <?php echo $da['congNghe']; ?></p>
            <p><strong>Mô tả:</strong> <?php echo $da['moTa']; ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>