<?php
$loi = [];
$thongBao = "";

$name = "";
$email = "";
$chude = "";
$noidung = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $chude = $_POST["chude"] ?? "";
    $noidung = trim($_POST["noidung"] ?? "");

    if ($name == "") {
        $loi["name"] = "Vui lòng nhập họ tên.";
    }

    if ($email == "") {
        $loi["email"] = "Vui lòng nhập email.";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $loi["email"] = "Email không đúng định dạng.";
    }

    if ($noidung == "") {
        $loi["noidung"] = "Vui lòng nhập nội dung.";
    } else if (mb_strlen($noidung, "UTF-8") < 10 || mb_strlen($noidung, "UTF-8") > 500) {
        $loi["noidung"] = "Nội dung phải từ 10 đến 500 ký tự.";
    }

    if (empty($loi)) {
        $thongBao = "Gửi liên hệ thành công!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Liên hệ</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: white;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 790px;
            margin: auto;
        }

        h2 {
            text-align: center;
            color: black;
            font-size: 34px;
            margin-bottom: 15px;
        }

        .mota {
            text-align: center;
            color: gray;
            font-size: 17px;
            margin-bottom: 35px;
        }

        label {
            display: block;
            font-weight: bold;
            margin: 18px 0 9px;
            color: #333;
        }

        input, select, textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            box-sizing: border-box;
        }

        textarea {
            height: 140px;
            resize: vertical;
        }

        button {
            width: 100%;
            padding: 16px;
            margin-top: 22px;
            background: #2878b5;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1c6398;
        }

       .loi {
            color: red;
            font-size: 13px;
            margin-top: 5px;
            margin-bottom: 10px;
         }

        .thanhCong {
            color: green;
            background: #e8f8ed;
            padding: 12px;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Liên hệ</h2>
    <p class="mota">Vui lòng nhập đầy đủ thông tin bên dưới.</p>

    <form method="POST" enctype="multipart/form-data">

    <label>Họ tên</label>
    <input type="text" name="name"
        value="<?= htmlspecialchars($name) ?>">

    <?php if (isset($loi["name"])) { ?>
        <p class="loi"><?= $loi["name"] ?></p>
    <?php } ?>

    <label>Email</label>
    <input type="text" name="email"
        value="<?= htmlspecialchars($email) ?>">

    <?php if (isset($loi["email"])) { ?>
        <p class="loi"><?= $loi["email"] ?></p>
    <?php } ?>

    <label>Chủ đề</label>
    <select name="chude">
        <option 
        value="Hỗ trợ kỹ thuật" 
        <?= $chude == "Hỗ trợ kỹ thuật" ? "selected" : "" ?>>
          Hỗ trợ kỹ thuật
        </option>
        <option 
        value="Tư vấn" 
        <?= $chude == "Tư vấn" ? "selected" : "" ?>>
          Tư vấn
        </option>
        <option 
        value="Marketing" 
        <?= $chude == "Marketing" ? "selected" : "" ?>>
          Marketing
        </option>
        <option 
        value="Kế toán" 
        <?= $chude == "Kế toán" ? "selected" : "" ?>>
          Kế toán
        </option>
        <option 
        value="Góp ý" 
        <?= $chude == "Góp ý" ? "selected" : "" ?>>
          Góp ý
        </option>
        <option 
        value="Khác" 
        <?= $chude == "Khác" ? "selected" : "" ?>>
          Khác
        </option>
    </select>

    <label>Nội dung</label>
    <textarea name="noidung"
        placeholder="Nhập nội dung liên hệ..."><?= htmlspecialchars($noidung) ?></textarea>

    <?php if (isset($loi["noidung"])) { ?>
        <p class="loi"><?= $loi["noidung"] ?></p>
    <?php } ?>

    <label>Ảnh đại diện</label>
    <input type="file" name="anh">

    <button type="submit">Gửi liên hệ</button>

</form>

<?php if ($thongBao != "") { ?>
    <h3 class="thanhCong"><?= $thongBao ?></h3>
<?php } 
?>

</div>

</body>
</html>