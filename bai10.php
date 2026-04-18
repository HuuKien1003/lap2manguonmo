<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giải phương trình bậc nhất</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 450px;
            margin: 50px auto;
            background-color: #ffeedd; /* Nền màu vàng nhạt cho thân form */
            border: 1px solid #ffcc99;
        }
        .form-header {
            background-color: #ffcc66; /* Nền vàng cam cho tiêu đề */
            color: #b33900; /* Chữ màu nâu */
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
        }
        table {
            width: 100%;
        }
        td {
            padding: 8px 5px;
        }
        .label-col {
            width: 110px;
            color: #333;
        }
        /* Style riêng cho các ô nhập hệ số a và b để nằm trên cùng 1 dòng */
        .input-heso {
            width: 60px;
            padding: 4px;
            border: 1px solid #ccc;
            text-align: right;
        }
        .input-ketqua {
            width: 250px;
            padding: 4px;
            border: 1px solid #ccc;
            background-color: #ffffcc; /* Nền màu vàng nhạt cho ô kết quả */
        }
        .btn-giai {
            padding: 5px 15px;
            background-color: #e0e0e0;
            border: 1px solid #999;
            cursor: pointer;
            margin-top: 15px;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>

<?php
    // 1. Khởi tạo biến
    $he_so_a = "";
    $he_so_b = "";
    $nghiem = "";

    // 2. Xử lý khi Form được submit (phương thức POST)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Lấy dữ liệu hệ số a và b
        $he_so_a = isset($_POST["he_so_a"]) ? trim($_POST["he_so_a"]) : "";
        $he_so_b = isset($_POST["he_so_b"]) ? trim($_POST["he_so_b"]) : "";

        // Kiểm tra dữ liệu nhập vào phải là số
        if (is_numeric($he_so_a) && is_numeric($he_so_b)) {
            
            $a = (float)$he_so_a;
            $b = (float)$he_so_b;

            // Xử lý thuật toán giải phương trình bậc 1
            if ($a == 0) { // Nếu a = 0
                if ($b == 0) { // Nếu b = 0
                    $nghiem = "Phương trình có vô số nghiệm"; 
                } else { // Ngược lại (nếu b <> 0)
                    $nghiem = "Phương trình vô nghiệm"; 
                }
            } else { // Ngược lại (nếu a <> 0)
                // Nghiệm x = -b/a
                $x = -$b / $a; 
                // Làm tròn kết quả 2 chữ số thập phân nếu cần
                $nghiem = "x = " . round($x, 2);
            }
            
        } else {
            $nghiem = "Lỗi: Vui lòng nhập hệ số là số!";
        }
    }
?>

<div class="form-container">
    <div class="form-header">GIẢI PHƯƠNG TRÌNH BẬC NHẤT</div>
    
    <form name="frmGiaiPT" action="" method="POST">
        <div class="form-body">
            <table>
                <tr>
                    <td class="label-col"><label>Phương trình:</label></td>
                    <td>
                        <input type="text" name="he_so_a" value="<?php echo $he_so_a; ?>" class="input-heso" required> 
                        <b> x + </b> 
                        <input type="text" name="he_so_b" value="<?php echo $he_so_b; ?>" class="input-heso" required> 
                        <b> = 0 </b>
                    </td>
                </tr>
                <tr>
                    <td><label for="nghiem">Nghiệm:</label></td>
                    <td><input type="text" id="nghiem" name="nghiem" value="<?php echo $nghiem; ?>" class="input-ketqua" readonly></td>
                </tr>
                <tr>
                    <td colspan="2" class="text-center">
                        <button type="submit" name="btn_giai" class="btn-giai">Giải phương trình</button>
                    </td>
                </tr>
            </table>
        </div>
    </form>
</div>

</body>
</html>