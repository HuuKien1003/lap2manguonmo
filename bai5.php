<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 5: Cạnh huyền tam giác vuông</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 400px;
            margin: 50px auto;
            background-color: #ffeedd; /* Nền màu vàng nhạt */
            border: 1px solid #ffcc99;
        }
        .form-header {
            background-color: #ffcc66; /* Nền tiêu đề màu vàng cam */
            color: #b33900; /* Chữ màu nâu đỏ */
            text-align: center;
            font-weight: bold;
            font-size: 18px;
            padding: 10px;
            font-family: Arial, sans-serif;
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
        /* Style cho ô chỉ đọc (Cạnh huyền) */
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
    // 1. Khởi tạo các biến
    $canh_a = "";
    $canh_b = "";
    $canh_huyen = "";

    // 2. Xử lý khi Form được submit (phương thức POST)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Lấy dữ liệu từ Form
        $canh_a = isset($_POST["canh_a"]) ? $_POST["canh_a"] : "";
        $canh_b = isset($_POST["canh_b"]) ? $_POST["canh_b"] : "";

        // Kiểm tra dữ liệu nhập vào phải là số và lớn hơn 0 (vì là cạnh tam giác)
        if (is_numeric($canh_a) && is_numeric($canh_b) && $canh_a > 0 && $canh_b > 0) {
            
            // Tính bình phương 2 cạnh
            $binh_phuong_a = pow($canh_a, 2);
            $binh_phuong_b = pow($canh_b, 2);
            
            // Áp dụng công thức tính cạnh huyền (căn bậc 2 của tổng bình phương 2 cạnh góc vuông)
            // Hàm sqrt() dùng để tính căn bậc 2. Hàm round() dùng để làm tròn (ở đây làm tròn 2 chữ số thập phân nếu lẻ).
            $canh_huyen = round(sqrt($binh_phuong_a + $binh_phuong_b), 2);
            
        } else {
            $canh_huyen = "Lỗi dữ liệu!";
        }
    }
?>

<div class="form-container">
    <div class="form-header">CẠNH HUYỀN TAM GIÁC VUÔNG</div>
    
    <form name="frmTamGiacVuong" action="" method="POST">
        <div class="form-body">
            <table>
                <tr>
                    <td class="label-col"><label for="canh_a">Cạnh A:</label></td>
                    <td><input type="text" id="canh_a" name="canh_a" value="<?php echo $canh_a; ?>" required></td>
                </tr>
                <tr>
                    <td><label for="canh_b">Cạnh B:</label></td>
                    <td><input type="text" id="canh_b" name="canh_b" value="<?php echo $canh_b; ?>" required></td>
                </tr>
                <tr>
                    <td><label for="canh_huyen">Cạnh huyền:</label></td>
                    <td><input type="text" id="canh_huyen" name="canh_huyen" value="<?php echo $canh_huyen; ?>" class="input-readonly" readonly></td>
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