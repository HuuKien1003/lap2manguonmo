<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nhập và tính trên dãy số</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 500px;
            margin: 50px auto;
            background-color: #ccd9ce; /* Nền màu xanh xám nhạt */
            border: 1px solid #99b39e;
        }
        .form-header {
            background-color: #2a9d8f; /* Nền xanh mòng két (teal) cho tiêu đề */
            color: white;
            text-align: center;
            font-weight: bold;
            font-size: 20px;
            padding: 10px;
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
            width: 120px;
            color: #333;
            font-weight: bold;
        }
        input[type="text"] {
            width: 250px;
            padding: 4px;
            border: 1px solid #ccc;
        }
        .input-tong {
            background-color: #ccffcc; /* Nền màu xanh lá mạ nhạt cho ô kết quả */
            color: red;
            font-weight: bold;
        }
        .btn-tinh {
            padding: 5px 20px;
            background-color: #ffffcc; /* Nền vàng nhạt cho nút */
            border: 1px solid #999;
            cursor: pointer;
            font-weight: bold;
        }
        .ghi-chu {
            color: red;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>

<?php
    // 1. Khởi tạo biến
    $nhap_day_so = "";
    $tong_day_so = "";

    // 2. Xử lý khi người dùng nhấn nút (phương thức POST)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Lấy chuỗi dãy số người dùng nhập
        $nhap_day_so = isset($_POST["nhap_day_so"]) ? trim($_POST["nhap_day_so"]) : "";

        if ($nhap_day_so != "") {
            // Bước 1: Tách chuỗi thành mảng dựa vào dấu phẩy ","
            $mang_so = explode(",", $nhap_day_so);
            
            $tong = 0;
            
            // Bước 2: Duyệt mảng bằng vòng lặp FOR theo đúng yêu cầu của đề bài
            // count($mang_so) dùng để đếm xem mảng có bao nhiêu phần tử
            for ($i = 0; $i < count($mang_so); $i++) {
                // Lấy từng phần tử, loại bỏ khoảng trắng thừa (nếu có) và ép kiểu về số
                $gia_tri = (float)trim($mang_so[$i]);
                
                // Cộng dồn vào biến $tong
                $tong += $gia_tri;
            }
            
            // Gán kết quả để hiển thị ra TextField
            $tong_day_so = $tong;
        } else {
            $tong_day_so = "Vui lòng nhập dãy số!";
        }
    }
?>

<div class="form-container">
    <div class="form-header">NHẬP VÀ TÍNH TRÊN DÃY SỐ</div>
    
    <form name="frmDaySo" action="" method="POST">
        <div class="form-body">
            <table>
                <tr>
                    <td class="label-col"><label for="nhap_day_so">Nhập dãy số:</label></td>
                    <td>
                        <input type="text" id="nhap_day_so" name="nhap_day_so" value="<?php echo $nhap_day_so; ?>" required>
                        <span class="ghi-chu"> (*)</span>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <button type="submit" name="btn_tinh" class="btn-tinh">Tổng dãy số</button>
                    </td>
                </tr>
                <tr>
                    <td class="label-col"><label for="tong_day_so">Tổng dãy số:</label></td>
                    <td>
                        <input type="text" id="tong_day_so" name="tong_day_so" value="<?php echo $tong_day_so; ?>" class="input-tong" readonly>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="text-center ghi-chu">
                        <br>
                        (*) Các số được nhập cách nhau bằng dấu ","
                    </td>
                </tr>
            </table>
        </div>
    </form>
</div>

</body>
</html>