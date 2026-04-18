<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 7: Chào theo giờ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 350px;
            margin: 50px auto;
            border: 1px solid #99ccff; /* Viền xanh lam nhạt */
        }
        /* Style chung cho phần Header và Footer */
        .form-header, .form-footer {
            background-color: #99ccff; /* Màu nền xanh lam nhạt */
            text-align: center;
            padding: 8px;
        }
        .form-header {
            color: #0000cc; /* Chữ màu xanh đậm */
            font-weight: bold;
            font-size: 18px;
        }
        .form-body {
            background-color: #ccffff; /* Màu nền xanh lơ rất nhạt ở giữa */
            padding: 20px 10px;
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group input[type="text"] {
            width: 150px;
            padding: 3px;
            border: 1px solid #ccc;
        }
        .greeting-text {
            color: #333;
            margin-top: 15px;
            font-size: 14px;
        }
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
    $gio_nhap = "";
    $loi_chao = "";

    // 2. Xử lý khi Form được submit (phương thức POST)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Lấy chuỗi dữ liệu người dùng nhập vào
        $gio_nhap = isset($_POST["gio_nhap"]) ? trim($_POST["gio_nhap"]) : "";

        if ($gio_nhap != "") {
            /* * Sử dụng hàm explode() để cắt chuỗi nếu người dùng nhập có dấu ":" (ví dụ 11:30)
             * Hàm này sẽ trả về 1 mảng. Cắt theo dấu ":" thì phần tử đầu tiên (index 0) sẽ là Giờ.
             */
            $arr_thoi_gian = explode(":", $gio_nhap);
            $gio = $arr_thoi_gian[0]; 

            // Kiểm tra xem phần Giờ có phải là số không
            if (is_numeric($gio)) {
                // Ép kiểu về số nguyên để dễ so sánh
                $gio = (int)$gio;
                
                // Ràng buộc giờ chỉ có giá trị từ 0 - 24
                if ($gio >= 0 && $gio <= 24) {
                    
                    // Sử dụng If...elseif để xuất câu chào
                    if ($gio >= 0 && $gio < 13) {
                        $loi_chao = "Chào buổi sáng!";
                    } elseif ($gio >= 13 && $gio <= 18) {
                        $loi_chao = "Chào buổi chiều!";
                    } elseif ($gio >= 19 && $gio <= 24) {
                        $loi_chao = "Chào buổi tối!";
                    }
                    
                } else {
                    $loi_chao = "Giờ không hợp lệ! Vui lòng nhập từ 0-24.";
                }
            } else {
                $loi_chao = "Vui lòng nhập giờ là số!";
            }
        }
    }
?>

<div class="form-container">
    <form name="frmChaoTheoGio" action="" method="POST">
        <div class="form-header">CHÀO THEO GIỜ</div>
        
        <div class="form-body">
            <div class="form-group">
                <label for="gio_nhap">Nhập giờ: </label>
                <input type="text" id="gio_nhap" name="gio_nhap" value="<?php echo $gio_nhap; ?>" required>
            </div>

            <?php if ($loi_chao != ""): ?>
                <div class="greeting-text">
                    <?php echo $loi_chao; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="form-footer">
            <button type="submit" name="btn_chao" class="btn-chao">Chào</button>
        </div>
    </form>
</div>

</body>
</html>