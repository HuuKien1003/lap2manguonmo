<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 2: Tìm năm nhuận</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 350px;
            margin: 50px auto;
            background-color: #b3e5fc; /* Nền xanh dương nhạt */
            border: 1px solid #81d4fa;
        }
        .form-header {
            background-color: #0277bd; /* Nền xanh dương đậm cho tiêu đề */
            color: white;
            text-align: center;
            font-weight: bold;
            font-size: 22px;
            padding: 10px;
            font-family: "Times New Roman", Times, serif;
            font-style: italic;
            text-transform: uppercase;
        }
        .form-body {
            padding: 15px;
            text-align: center;
        }
        .input-row {
            margin-bottom: 15px;
        }
        input[type="text"] {
            width: 150px;
            padding: 4px;
            border: 1px solid #ccc;
        }
        .result-box {
            background-color: #fff9c4; /* Nền vàng nhạt cho kết quả */
            padding: 10px;
            margin-bottom: 15px;
            min-height: 20px;
            font-size: 14px;
            color: #333;
        }
        .btn-tim {
            padding: 5px 15px;
            background-color: #4fc3f7; /* Nút màu xanh nhạt */
            color: white;
            border: 1px solid #0288d1;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>
<body>

<?php
    // 1. Viết hàm kiểm tra năm nhuận theo hướng dẫn
    function nam_nhuan($nam) { //
        // Năm nhuận là năm chia hết cho 400 hoặc năm chia hết cho 4 nhưng không chia hết cho 100
        if ($nam % 400 == 0 || ($nam % 4 == 0 && $nam % 100 != 0)) { //
            return 1; // Trả về 1: là năm nhuận
        }
        return 0; // Trả về 0: không là năm nhuận
    }

    // 2. Khởi tạo biến
    $nam_nhap = "";
    $kq = "";

    // 3. Xử lý khi người dùng Submit Form
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $nam_nhap = isset($_POST["nam_nhap"]) ? trim($_POST["nam_nhap"]) : "";

        if (is_numeric($nam_nhap) && $nam_nhap > 0) {
            $nam = (int)$nam_nhap;
            $chuoi_kq = "";

            // Dùng vòng lặp foreach để duyệt mảng năm từ 2000 đến năm được nhập
            foreach (range(2000, $nam) as $year) { //
                // Gọi hàm nam_nhuan($year)
                if (nam_nhuan($year) == 1) { //
                    // Nếu là năm nhuận thì gán nối tiếp vào chuỗi
                    $chuoi_kq .= $year . " "; //
                }
            }

            // Xử lý chuỗi kết quả cuối cùng để in ra màn hình
            if ($chuoi_kq != "") { //
                $kq = trim($chuoi_kq) . " là năm nhuận"; //
            } else {
                $kq = "Không có năm nhuận"; //
            }
            
        } else {
            $kq = "Vui lòng nhập năm là một số hợp lệ!";
        }
    }
?>

<div class="form-container">
    <div class="form-header">TÌM NĂM NHUẬN</div>
    
    <form name="frmTimNamNhuan" action="" method="POST">
        <div class="form-body">
            <div class="input-row">
                <label for="nam_nhap">Năm: </label>
                <input type="text" id="nam_nhap" name="nam_nhap" value="<?php echo $nam_nhap; ?>" required>
            </div>
            
            <?php if ($kq != ""): ?>
                <div class="result-box">
                    <?php echo $kq; ?>
                </div>
            <?php endif; ?>

            <div>
                <button type="submit" name="btn_tim" class="btn-tim">Tìm năm nhuận</button>
            </div>
        </div>
    </form>
</div>

</body>
</html>