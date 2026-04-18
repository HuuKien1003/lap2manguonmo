<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 4: Thanh toán tiền điện</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 450px;
            margin: 50px auto;
            background-color: #ffeedd; /* Nền màu vàng nhạt */
            border: 1px solid #ffcc99;
        }
        .form-header {
            background-color: #ffcc66; /* Nền tiêu đề màu vàng cam */
            color: #b33900;
            text-align: center;
            font-weight: bold;
            font-style: italic;
            font-size: 18px;
            padding: 10px;
            font-family: "Times New Roman", Times, serif;
            text-transform: uppercase;
        }
        .form-body {
            padding: 15px;
        }
        table {
            width: 100%;
        }
        td {
            padding: 5px;
        }
        .label-col {
            width: 130px;
        }
        input[type="text"] {
            width: 200px;
            padding: 3px;
            border: 1px solid #ccc;
        }
        /* Style cho ô chỉ đọc */
        .input-readonly {
            background-color: #ffcccc; /* Nền màu hồng nhạt */
        }
        .btn-tinh {
            padding: 3px 15px;
            background-color: #e0e0e0;
            border: 1px solid #999;
            cursor: pointer;
            margin-top: 10px;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>

<?php
    // 1. Khởi tạo biến
    $ten_chu_ho = "";
    $chi_so_cu = "";
    $chi_so_moi = "";
    // Yêu cầu: Giá trị mặc định của đơn giá là 2000
    $don_gia = 2000; 
    $so_tien_thanh_toan = "";

    // 2. Xử lý khi Form được submit (phương thức POST)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Lấy dữ liệu từ các TextField
        $ten_chu_ho = isset($_POST["ten_chu_ho"]) ? htmlspecialchars($_POST["ten_chu_ho"]) : "";
        $chi_so_cu = isset($_POST["chi_so_cu"]) ? $_POST["chi_so_cu"] : "";
        $chi_so_moi = isset($_POST["chi_so_moi"]) ? $_POST["chi_so_moi"] : "";
        $don_gia = isset($_POST["don_gia"]) ? $_POST["don_gia"] : 2000;

        // Kiểm tra dữ liệu nhập vào phải là số
        if (is_numeric($chi_so_cu) && is_numeric($chi_so_moi) && is_numeric($don_gia)) {
            // Kiểm tra logic: Chỉ số mới phải lớn hơn hoặc bằng chỉ số cũ
            if ($chi_so_moi >= $chi_so_cu) {
                // Áp dụng toán tử: Số tiền = (Chỉ số mới - Chỉ số cũ) * Đơn giá
                $so_tien_thanh_toan = ($chi_so_moi - $chi_so_cu) * $don_gia;
            } else {
                $so_tien_thanh_toan = "Lỗi: Chỉ số mới < cũ!";
            }
        } else {
            $so_tien_thanh_toan = "Vui lòng nhập số hợp lệ!";
        }
    }
?>

<div class="form-container">
    <div class="form-header">THANH TOÁN TIỀN ĐIỆN</div>
    
    <form name="frmTienDien" action="" method="POST">
        <div class="form-body">
            <table>
                <tr>
                    <td class="label-col"><label for="ten_chu_ho">Tên chủ hộ:</label></td>
                    <td><input type="text" id="ten_chu_ho" name="ten_chu_ho" value="<?php echo $ten_chu_ho; ?>" required></td>
                    <td></td>
                </tr>
                <tr>
                    <td><label for="chi_so_cu">Chỉ số cũ:</label></td>
                    <td><input type="text" id="chi_so_cu" name="chi_so_cu" value="<?php echo $chi_so_cu; ?>" required></td>
                    <td>(Kw)</td>
                </tr>
                <tr>
                    <td><label for="chi_so_moi">Chỉ số mới:</label></td>
                    <td><input type="text" id="chi_so_moi" name="chi_so_moi" value="<?php echo $chi_so_moi; ?>" required></td>
                    <td>(Kw)</td>
                </tr>
                <tr>
                    <td><label for="don_gia">Đơn giá:</label></td>
                    <td><input type="text" id="don_gia" name="don_gia" value="<?php echo $don_gia; ?>" required></td>
                    <td>(VNĐ)</td>
                </tr>
                <tr>
                    <td><label for="so_tien_thanh_toan">Số tiền thanh toán:</label></td>
                    <td><input type="text" id="so_tien_thanh_toan" name="so_tien_thanh_toan" value="<?php echo $so_tien_thanh_toan; ?>" class="input-readonly" readonly></td>
                    <td>(VNĐ)</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-center">
                        <button type="submit" name="btn_tinh" class="btn-tinh">Tính</button>
                    </td>
                </tr>
            </table>
        </div>
    </form>
</div>

</body>
</html>