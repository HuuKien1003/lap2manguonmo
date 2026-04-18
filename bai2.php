<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 2: Tính diện tích hình chữ nhật</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 400px;
            margin: 50px auto;
            background-color: #ffeedd; /* Màu nền vàng nhạt */
            border: 1px solid #ffcc99;
        }
        .form-header {
            background-color: #ffcc66; /* Màu nền cam/vàng cho tiêu đề */
            color: #b33900; /* Màu chữ nâu đỏ */
            text-align: center;
            font-weight: bold;
            font-style: italic;
            font-size: 20px;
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
            width: 100px;
        }
        input[type="text"] {
            width: 200px;
            padding: 3px;
            border: 1px solid #ccc;
        }
        /* Style riêng cho ô Diện tích */
        .input-readonly {
            background-color: #ffcccc; /* Màu nền hồng nhạt */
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
    // 1. Khởi tạo biến để lưu trữ giá trị
    $chieu_dai = "";
    $chieu_rong = "";
    $dien_tich = "";

    // 2. Kiểm tra xem người dùng đã nhấn nút "Tính" chưa (phương thức POST)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Lấy giá trị từ Form
        if (isset($_POST["chieu_dai"]) && isset($_POST["chieu_rong"])) {
            $chieu_dai = $_POST["chieu_dai"];
            $chieu_rong = $_POST["chieu_rong"];
            
            // Kiểm tra xem dữ liệu nhập vào có phải là số không
            if (is_numeric($chieu_dai) && is_numeric($chieu_rong)) {
                // Xử lý chức năng: Diện tích = Chiều dài * Chiều rộng
                $dien_tich = $chieu_dai * $chieu_rong;
            } else {
                $dien_tich = "Vui lòng nhập số!";
            }
        }
    }
?>

<div class="form-container">
    <div class="form-header">DIỆN TÍCH HÌNH CHỮ NHẬT</div>
    
    <form name="frmDienTich" action="" method="POST">
        <div class="form-body">
            <table>
                <tr>
                    <td class="label-col"><label for="chieu_dai">Chiều dài:</label></td>
                    <td><input type="text" id="chieu_dai" name="chieu_dai" value="<?php echo $chieu_dai; ?>" required></td>
                </tr>
                <tr>
                    <td><label for="chieu_rong">Chiều rộng:</label></td>
                    <td><input type="text" id="chieu_rong" name="chieu_rong" value="<?php echo $chieu_rong; ?>" required></td>
                </tr>
                <tr>
                    <td><label for="dien_tich">Diện tích:</label></td>
                    <td><input type="text" id="dien_tich" name="dien_tich" value="<?php echo $dien_tich; ?>" class="input-readonly" readonly></td>
                </tr>
                <tr>
                    <td colspan="2" class="text-center">
                        <button type="submit" name="btn_tinh" class="btn-tinh">Tính</button>
                    </td>
                </tr>
            </table>
        </div>
    </form>
</div>

</body>
</html>