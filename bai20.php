<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 9: Danh lam thắng cảnh</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .container {
            width: 600px;
            margin: 40px auto;
            background-color: #e0ffff; /* Nền xanh lam nhạt */
            border: 1px solid #00ced1;
            padding-bottom: 20px;
        }
        .header {
            background-color: #20b2aa; /* Nền xanh ngọc đậm */
            color: white;
            text-align: center;
            font-weight: bold;
            font-size: 22px;
            padding: 15px;
            font-family: "Times New Roman", Times, serif;
            text-transform: uppercase;
        }
        .form-section {
            padding: 15px;
            text-align: center;
        }
        select {
            padding: 5px;
            font-size: 16px;
            width: 250px;
        }
        .btn-xem {
            padding: 6px 20px;
            font-size: 16px;
            background-color: #ffeb3b; /* Nút vàng */
            border: 1px solid #ccc;
            cursor: pointer;
            font-weight: bold;
            margin-left: 10px;
        }
        .btn-xem:hover {
            background-color: #fdd835;
        }
        .result-section {
            padding: 10px 20px;
            margin-top: 10px;
        }
        .result-title {
            color: #d32f2f;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .result-content {
            display: flex;
            gap: 15px;
        }
        .result-image img {
            width: 200px;
            height: auto;
            border: 2px solid #ccc;
            border-radius: 5px;
        }
        .result-desc {
            font-size: 15px;
            line-height: 1.5;
            color: #333;
            text-align: justify;
        }
    </style>
</head>
<body>

<?php
    // 1. Khởi tạo mảng 2 chiều với chỉ số chuỗi (Tên địa danh là key)
    // Mỗi phần tử con lại là một mảng chứa thông tin: "hinh_anh" và "mo_ta"
    $danh_lam = array(
        "Vịnh Hạ Long" => array(
            "hinh_anh" => "img/halong.jpg", // Tên file ảnh (bạn cần có ảnh halong.jpg ở cùng thư mục)
            "mo_ta" => "Vịnh Hạ Long là một di sản thiên nhiên thế giới được UNESCO công nhận. Nơi đây nổi tiếng với hàng ngàn hòn đảo đá vôi kỳ vĩ và các hang động tuyệt đẹp, thu hút hàng triệu du khách mỗi năm."
        ),
        "Đà Lạt" => array(
            "hinh_anh" => "img/dalat.jpg",
            "mo_ta" => "Đà Lạt được mệnh danh là thành phố ngàn hoa với khí hậu ôn hòa mát mẻ quanh năm. Nơi đây có những đồi thông mộng mơ, thác nước hùng vĩ và kiến trúc Pháp cổ kính."
        ),
        "Nha Trang" => array(
            "hinh_anh" => "img/nhatrang.jpg",
            "mo_ta" => "Nha Trang là một thành phố ven biển tuyệt đẹp, nổi tiếng với những bãi biển cát trắng trải dài, nước biển trong xanh và các khu nghỉ dưỡng đẳng cấp, là thiên đường du lịch biển."
        ),
        "Phong Nha Kẻ Bàng" => array(
            "hinh_anh" => "img/phongnha.jpg",
            "mo_ta" => "Vườn quốc gia Phong Nha - Kẻ Bàng mang vẻ đẹp hoang sơ và huyền bí với hệ thống hang động đá vôi đồ sộ, thạch nhũ lộng lẫy và dòng sông ngầm kỳ vĩ."
        )
    );

    // 2. Lấy giá trị người dùng chọn từ form
    $dia_danh_chon = isset($_POST['dia_danh']) ? $_POST['dia_danh'] : "";
?>

<div class="container">
    <div class="header">DANH LAM THẮNG CẢNH</div>
    
    <div class="form-section">
        <form name="frmThangCanh" action="" method="POST">
            <label for="dia_danh" style="font-weight: bold;">Chọn danh lam thắng cảnh: </label>
            <select name="dia_danh" id="dia_danh">
                <option value="">-- Chọn một địa danh --</option>
                <?php
                    // Sử dụng vòng lặp foreach để tự động in ra các tùy chọn (options)
                    foreach ($danh_lam as $ten_dia_danh => $thong_tin) {
                        // Kiểm tra xem option này có phải là option đang được chọn không để hiển thị lại
                        $selected = ($dia_danh_chon == $ten_dia_danh) ? "selected" : "";
                        echo "<option value='$ten_dia_danh' $selected>$ten_dia_danh</option>";
                    }
                ?>
            </select>
            <button type="submit" class="btn-xem">Xem chi tiết</button>
        </form>
    </div>

    <?php
        // Nếu người dùng đã chọn một địa danh hợp lệ (có trong mảng)
        if ($dia_danh_chon != "" && array_key_exists($dia_danh_chon, $danh_lam)) {
            $hinh = $danh_lam[$dia_danh_chon]['hinh_anh'];
            $mo_ta = $danh_lam[$dia_danh_chon]['mo_ta'];
    ?>
            <div class="result-section">
                <div class="result-title"><?php echo $dia_danh_chon; ?></div>
                <div class="result-content">
                    <div class="result-image">
                        <img src="<?php echo $hinh; ?>" alt="<?php echo $dia_danh_chon; ?>">
                    </div>
                    <div class="result-desc">
                        <?php echo $mo_ta; ?>
                    </div>
                </div>
            </div>
    <?php
        } // Kết thúc if
    ?>

</div>

</body>
</html>