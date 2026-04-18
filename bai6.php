<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 6: Tìm số lớn hơn</title>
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
            background-color: #ffcc66; /* Nền tiêu đề vàng cam */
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
            width: 100px;
        }
        input[type="text"] {
            width: 200px;
            padding: 3px;
            border: 1px solid #ccc;
        }
        /* Style cho ô hiển thị kết quả (chỉ đọc) */
        .input-readonly {
            background-color: #ffcccc; /* Nền hồng nhạt */
        }
        .btn-tim {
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
    $so_a = "";
    $so_b = "";
    $so_lon_hon = "";

    // 2. Xử lý khi người dùng nhấn nút "Tìm" (phương thức POST)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Lấy giá trị của số A và số B từ form
        $so_a = isset($_POST["so_a"]) ? $_POST["so_a"] : "";
        $so_b = isset($_POST["so_b"]) ? $_POST["so_b"] : "";

        // Kiểm tra xem dữ liệu nhập vào có phải là số hay không
        if (is_numeric($so_a) && is_numeric($so_b)) {
            
            // Xử lý tìm số lớn hơn dùng if...else
            if ($so_a > $so_b) {
                $so_lon_hon = $so_a;
            } elseif ($so_b > $so_a) {
                $so_lon_hon = $so_b;
            } else {
                $so_lon_hon = "Hai số bằng nhau";
            }
            
            /* * Lưu ý thêm: Bạn cũng có thể dùng hàm max() có sẵn của PHP cho nhanh:
             * $so_lon_hon = max($so_a, $so_b);
             */
             
        } else {
            $so_lon_hon = "Vui lòng nhập số!";
        }
    }
?>

<div class="form-container">
    <div class="form-header">TÌM SỐ LỚN HƠN</div>
    
    <form name="frmTimSoLon" action="" method="POST">
        <div class="form-body">
            <table>
                <tr>
                    <td class="label-col"><label for="so_a">Số A:</label></td>
                    <td><input type="text" id="so_a" name="so_a" value="<?php echo $so_a; ?>" required></td>
                </tr>
                <tr>
                    <td><label for="so_b">Số B:</label></td>
                    <td><input type="text" id="so_b" name="so_b" value="<?php echo $so_b; ?>" required></td>
                </tr>
                <tr>
                    <td><label for="so_lon_hon">Số lớn hơn:</label></td>
                    <td><input type="text" id="so_lon_hon" name="so_lon_hon" value="<?php echo $so_lon_hon; ?>" class="input-readonly" readonly></td>
                </tr>
                <tr>
                    <td colspan="2" class="text-center">
                        <button type="submit" name="btn_tim" class="btn-tim">Tìm</button>
                    </td>
                </tr>
            </table>
        </div>
    </form>
</div>

</body>
</html>