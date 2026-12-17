<?php
// Tính điểm tổng kết
function tinhDiem($A11, $A12, $A2) {
    return $A11 * 0.3 + $A12 * 0.3 + $A2 * 0.4;
}

// Phân loại sinh viên
function xepLoai($diem) {
    if ($diem >= 8) {
        return "Giỏi";
    } else if ($diem >= 6.5) {
        return "Khá";
    } else if ($diem >= 5) {
        return "Trung bình";
    } else { 
        return "Không đạt";
    }
}

// Mảng gồm 5 sinh viên
$sinhVien = [
    ["name" => "Nguyễn Thị Như Quỳnh", "class" => "CNTT D2025A",
     "A11" => 9, "A12" => 8, "A2" => 9],

    ["name" => "Trần Thị Khánh Linh", "class" => "CNTT D2025A",
     "A11" => 8, "A12" => 8, "A2" => 7],

    ["name" => "Lò Thị Hà Vy", "class" => "CNTT D2025A",
     "A11" => 6, "A12" => 6, "A2" => 6],

    ["name" => "Nguyễn Thị Nhung", "class" => "CNTT D2025A",
     "A11" => 3, "A12" => 3, "A2" => 3],

    ["name" => "Nguyễn Cẩm Tú", "class" => "CNTT D2025A",
     "A11" => 1, "A12" => 1, "A2" => 3]
];

// Xử lý form nhập sinh viên
$thongBao = "";
$ketQua = null;
$loi = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $class = trim($_POST["class"] ?? "");
    $a11 = $_POST["A11"] ?? "";
    $a12 = $_POST["A12"] ?? "";
    $a2 = $_POST["A2"] ?? "";

    // Kiểm tra tên và lớp
    if ($name == "") {
        $loi[] = "Vui lòng nhập tên sinh viên.";
    }

    if ($class == "") {
        $loi[] = "Vui lòng nhập lớp.";
    }

    // Kiểm tra điểm
    foreach (["ĐTP1" => $a11, "ĐTP2" => $a12, "ĐTP3" => $a2] as $ten => $diem) {
        if ($diem === "" || !is_numeric($diem) || $diem < 0 || $diem > 10) {
            $loi[] = "Điểm " . $ten . " phải là số từ 0 đến 10.";
        }
    }

    // Nếu không có lỗi thì tính điểm
    if (empty($loi)) {
        $tongKet = tinhDiem($a11, $a12, $a2);

        $ketQua = [
            "name" => $name,
            "diem" => $tongKet,
            "loai" => xepLoai($tongKet)
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý điểm sinh viên</title>
</head>
<body>

<h2>DANH SÁCH 5 SINH VIÊN</h2>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Họ và tên</th>
        <th>Lớp</th>
        <th>ĐTP1</th>
        <th>ĐTP2</th>
        <th>ĐTP3</th>
        <th>Điểm tổng kết</th>
        <th>Xếp loại</th>
    </tr>

    <?php foreach ($sinhVien as $sv) { 
        $tongKet = tinhDiem($sv["A11"], $sv["A12"], $sv["A2"]);
    ?>
    <tr>
        <td><?= htmlspecialchars($sv["name"]) ?></td>
        <td><?= htmlspecialchars($sv["class"]) ?></td>
        <td><?= $sv["A11"] ?></td>
        <td><?= $sv["A12"] ?></td>
        <td><?= $sv["A2"] ?></td>
        <td><?= number_format($tongKet, 2) ?></td>
        <td><?= xepLoai($tongKet) ?></td>
    </tr>
    <?php } ?>
</table>

<hr>

<h2>NHẬP THÔNG TIN SINH VIÊN</h2>

<form method="POST" action="">
    <p>
        Họ và tên:
        <input type="text" name="name"
        value="<?= htmlspecialchars($_POST["name"] ?? "") ?>">
    </p>

    <p>
        Lớp:
        <input type="text" name="class"
        value="<?= htmlspecialchars($_POST["class"] ?? "") ?>">
    </p>

    <p>
        Điểm thành phần 1:
        <input type="number" name="A11" min="0" max="10" step="0.1"
        value="<?= htmlspecialchars($_POST["A11"] ?? "") ?>">
    </p>

    <p>
        Điểm thành phần 2:
        <input type="number" name="A12" min="0" max="10" step="0.1"
        value="<?= htmlspecialchars($_POST["A12"] ?? "") ?>">
    </p>

    <p>
        Điểm thành phần 3:
        <input type="number" name="A2" min="0" max="10" step="0.1"
        value="<?= htmlspecialchars($_POST["A2"] ?? "") ?>">
    </p>

    <button type="submit">Tính điểm</button>
</form>

<?php
// Hiển thị lỗi
if (!empty($loi)) {
    echo "<h3>Lỗi nhập liệu:</h3>";
    foreach ($loi as $thongBao) {
        echo "<p style='color:red'>" . htmlspecialchars($thongBao) . "</p>";
    }
}

// Hiển thị kết quả
if ($ketQua != null) {
    echo "<h3>KẾT QUẢ SINH VIÊN</h3>";
    echo "Họ và tên: " . htmlspecialchars($ketQua["name"]) . "<br>";
    echo "Điểm tổng kết: " . number_format($ketQua["diem"], 2) . "<br>";
    echo "Xếp loại: " . $ketQua["loai"];
}
?>

</body>
</html>