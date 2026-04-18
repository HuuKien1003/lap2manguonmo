<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 3: Diện tích và Chu vi hình tròn</title>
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
        /* Style cho các ô không cho phép nhập liệu */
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
    // 1. Khai báo Hằng số PI theo yêu cầu của đề bài
    define("PI", 3.14);

    // 2. Khởi tạo biến
    $ban_kinh = "";
    $dien_tich = "";
    $chu_vi = "";

    // 3. Xử lý khi người dùng nhấn nút "Tính" (phương thức POST)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Lấy giá trị bán kính từ form
        if (isset($_POST["ban_kinh"])) {
            $ban_kinh = $_POST["ban_kinh"];
            
            // Kiểm tra tính hợp lệ của dữ liệu (phải là số)
            if (is_numeric($ban_kinh) && $ban_kinh > 0) {
                // Tính diện tích = PI * Bán kính^2
                $dien_tich = PI * pow($ban_kinh, 2); 
                
                // Tính chu vi = 2 * PI * Bán kính
                $chu_vi = 2 * PI * $ban_kinh;
            } else {
                $dien_tich = "Dữ liệu sai!";
                $chu_vi = "Dữ liệu sai!";
            }
        }
    }
?>

<div class="form-container">
    <div class="form-header">DIỆN TÍCH và CHU VI<br>HÌNH TRÒN</div>
    
    <form name="frmHinhTron" action="" method="POST">
        <div class="form-body">
            <table>
                <tr>
                    <td class="label-col"><label for="ban_kinh">Bán kính:</label></td>
                    <td><input type="text" id="ban_kinh" name="ban_kinh" value="<?php echo $ban_kinh; ?>" required></td>
                </tr>
                <tr>
                    <td><label for="dien_tich">Diện tích:</label></td>
                    <td><input type="text" id="dien_tich" name="dien_tich" value="<?php echo $dien_tich; ?>" class="input-readonly" readonly></td>
                </tr>
                <tr>
                    <td><label for="chu_vi">Chu vi:</label></td>
                    <td><input type="text" id="chu_vi" name="chu_vi" value="<?php echo $chu_vi; ?>" class="input-readonly" readonly></td>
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