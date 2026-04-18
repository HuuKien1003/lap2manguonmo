<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài tập In Lời Chào</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        /* Style cho khung chứa form */
        .form-container {
            width: 350px;
            margin: 50px auto;
            background-color: #cce7e8; /* Màu nền xanh nhạt giống ảnh */
            border: 1px solid #a0c4c4;
        }
        /* Style cho tiêu đề */
        .form-header {
            background-color: #009999; /* Màu nền xanh đậm cho tiêu đề */
            color: white;
            text-align: center;
            font-weight: bold;
            padding: 10px;
            font-size: 16px;
        }
        /* Style cho phần thân form */
        .form-body {
            padding: 20px 10px;
            text-align: center;
        }
        .form-group {
            margin-bottom: 10px;
        }
        .form-group label {
            font-size: 14px;
            margin-right: 5px;
        }
        .form-group input[type="text"] {
            padding: 3px;
            width: 180px;
        }
        /* Style cho dòng chữ chào */
        .greeting-text {
            color: #333;
            margin: 10px 0;
            font-size: 14px;
        }
        /* Style cho nút bấm */
        .btn-chao {
            padding: 3px 15px;
            background-color: #e0e0e0;
            border: 1px solid #999;
            cursor: pointer;
        }
    </style>
</head>
<body>

<?php
    // 1. Khởi tạo biến
    $ho_ten = "";
    $loi_chao = "";

    // 2. Kiểm tra xem người dùng đã nhấn nút "Chào" (submit form) chưa
    // Yêu cầu: Thiết lập phương thức cho Form là POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Đọc giá trị của TextField
        // Sử dụng htmlspecialchars để bảo mật, tránh lỗi XSS
        if (isset($_POST["txt_hoten"])) {
            $ho_ten = htmlspecialchars($_POST["txt_hoten"]);
        }

        // Yêu cầu xử lý chức năng: Xuất câu chào "Chào bạn, <Họ tên>"
        if (!empty($ho_ten)) {
            $loi_chao = "Chào bạn, " . $ho_ten;
        }
    }
?>

<div class="form-container">
    <div class="form-header">IN LỜI CHÀO</div>
    
    <form action="" method="POST">
        <div class="form-body">
            
            <div class="form-group">
                <label for="txt_hoten">Họ tên của bạn</label>
                <input type="text" id="txt_hoten" name="txt_hoten" value="<?php echo $ho_ten; ?>">
            </div>

            <?php if ($loi_chao != ""): ?>
                <div class="greeting-text">
                    <?php echo $loi_chao; ?>
                </div>
            <?php endif; ?>

            <button type="submit" name="btn_submit" class="btn-chao">Chào</button>
            
        </div>
    </form>
</div>
</body>
</html>