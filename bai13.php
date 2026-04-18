<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tính năm âm lịch</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 450px;
            margin: 50px auto;
            background-color: #bdf2f5; /* Nền xanh dương nhạt cho thân Form */
            border: 1px solid #85d0d6;
            text-align: center;
        }
        .form-header {
            background-color: #0b60b0; /* Nền xanh dương đậm cho tiêu đề */
            color: white;
            font-weight: bold;
            font-size: 20px;
            padding: 10px;
            font-family: "Times New Roman", Times, serif;
            font-style: italic;
        }
        .form-body {
            padding: 15px;
        }
        .controls-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        .input-group {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .input-group label {
            margin-bottom: 5px;
            color: #333;
        }
        input[type="text"] {
            width: 100px;
            padding: 5px;
            border: 1px solid #ccc;
        }
        .input-amlich {
            background-color: #ffeeb8; /* Nền vàng nhạt cho ô Kết quả */
            color: red;
            font-weight: bold;
            text-align: center;
        }
        .btn-tinh {
            background-color: #ffeba8;
            border: 1px solid #999;
            padding: 5px 15px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 20px; /* Căn chỉnh nút cho cân đối với ô text */
        }
        .image-container {
            min-height: 150px;
        }
        .image-container img {
            max-width: 150px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<?php
    // 1. Khởi tạo biến
    $nam_duong_lich = "";
    $nam_am_lich = "";
    $hinh_anh = "";

    // 2. Xử lý khi người dùng nhấn nút "=>" (phương thức POST)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $nam_duong_lich = isset($_POST["nam_duong_lich"]) ? trim($_POST["nam_duong_lich"]) : "";

        if (is_numeric($nam_duong_lich) && $nam_duong_lich > 3) {
            
            // Khởi tạo 3 mảng lưu giá trị Can, Chi và Hình ảnh theo hướng dẫn
            $mang_can = array("Quý", "Giáp", "Ất", "Bính", "Đinh", "Mậu", "Kỷ", "Canh", "Tân", "Nhâm"); //
            $mang_chi = array("Hợi", "Tý", "Sửu", "Dần", "Mão", "Thìn", "Tỵ", "Ngọ", "Mùi", "Thân", "Dậu", "Tuất"); //
            $mang_hinh = array("hoi.jpg", "ty.jpg", "suu.jpg", "dan.jpg", "mao.jpg", "thin.gif", "ran.jpg", "ngo.jpg", "mui.jpg", "than.gif", "dau.jpg", "tuat.jpg"); //

            // Thuật toán tính Can, Chi
            $nam = (int)$nam_duong_lich;
            $nam = $nam - 3; //
            $can = $nam % 10; // Lấy dư cho 10 để tìm Can
            $chi = $nam % 12; // Lấy dư cho 12 để tìm Chi

            // Ráp Can và Chi lại với nhau
            $nam_al = $mang_can[$can]; //
            $nam_am_lich = $nam_al . " " . $mang_chi[$chi]; //

            // Lấy tên hình ảnh tương ứng với Chi và tạo thẻ <img>
            $hinh = $mang_hinh[$chi]; //
            // Lưu ý: Bạn cần tạo thư mục '12con_giap' ngang hàng với file PHP này và bỏ các hình ảnh vào đó
            $hinh_anh = "<img src='12con_giap/$hinh' alt='$nam_am_lich'>"; //

        } else {
            $nam_am_lich = "Năm không hợp lệ";
        }
    }
?>

<div class="form-container">
    <div class="form-header">TÍNH NĂM ÂM LỊCH</div>
    
    <form name="frmNamAmLich" action="" method="POST">
        <div class="form-body">
            
            <div class="controls-wrapper">
                <div class="input-group">
                    <label for="nam_duong_lich">Năm dương lịch</label>
                    <input type="text" id="nam_duong_lich" name="nam_duong_lich" value="<?php echo $nam_duong_lich; ?>" required>
                </div>

                <div>
                    <button type="submit" name="btn_tinh" class="btn-tinh">=></button> </div>

                <div class="input-group">
                    <label for="nam_am_lich">Năm âm lịch</label>
                    <input type="text" id="nam_am_lich" name="nam_am_lich" value="<?php echo $nam_am_lich; ?>" class="input-amlich" readonly> </div>
            </div>

            <div class="image-container">
                <?php echo $hinh_anh; ?> </div>

        </div>
    </form>
</div>

</body>
</html>