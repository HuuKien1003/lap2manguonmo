<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 7: Thay thế</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 500px;
            margin: 50px auto;
            background-color: #ffe6e6; /* Nền hồng nhạt cho Form */
            border: 1px solid #cc9999;
        }
        .form-header {
            background-color: #a31d4d; /* Nền hồng đậm/đỏ tía cho tiêu đề */
            color: white;
            text-align: center;
            font-weight: bold;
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
            padding: 8px 5px;
        }
        .label-col {
            width: 150px;
            color: #333;
            font-weight: bold;
        }
        input[type="text"] {
            width: 250px;
            padding: 5px;
            border: 1px solid #ccc;
        }
        /* Style cho ô kết quả (Mảng cũ và Mảng mới) */
        .input-ketqua {
            background-color: #ffcccc; /* Nền hồng nhạt hơn chút cho ô readonly */
            color: #cc0000; /* Chữ màu đỏ */
            font-weight: bold;
        }
        .btn-thaythe {
            padding: 5px 20px;
            background-color: #ffffcc; /* Nút màu vàng nhạt */
            border: 1px solid #cccc66;
            cursor: pointer;
            font-weight: bold;
            color: #333;
        }
        .ghi-chu {
            text-align: center;
            font-size: 14px;
            margin-top: 10px;
            color: red;
        }
    </style>
</head>
<body>

<?php
    // 1. Viết hàm thay thế phần tử trong mảng
    function thay_the($mang, $cu, $moi) {
        for ($i = 0; $i < count($mang); $i++) {
            // So sánh các phần tử, dùng trim() để bỏ qua khoảng trắng thừa
            if (trim($mang[$i]) == trim($cu)) {
                $mang[$i] = trim($moi); // Thực hiện gán lại giá trị mới
            }
        }
        return $mang; // Trả về mảng đã được thay thế
    }

    // 2. Khởi tạo các biến
    $mang_nhap = "";
    $gia_tri_thay_the = "";
    $gia_tri_moi = "";
    $chuoi_mang_cu = "";
    $chuoi_mang_moi = "";

    // 3. Xử lý khi người dùng nhấn nút (POST)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $mang_nhap = isset($_POST["mang_nhap"]) ? $_POST["mang_nhap"] : "";
        $gia_tri_thay_the = isset($_POST["gia_tri_thay_the"]) ? $_POST["gia_tri_thay_the"] : "";
        $gia_tri_moi = isset($_POST["gia_tri_moi"]) ? $_POST["gia_tri_moi"] : "";

        if ($mang_nhap != "") {
            // Tách chuỗi người dùng nhập thành mảng
            $mang_du_lieu = explode(",", $mang_nhap);
            
            // Làm sạch các phần tử (xóa khoảng trắng thừa)
            for ($i = 0; $i < count($mang_du_lieu); $i++) {
                $mang_du_lieu[$i] = trim($mang_du_lieu[$i]);
            }

            // Gán ra chuỗi mảng cũ bằng hàm implode (cách nhau bởi khoảng trắng)
            $chuoi_mang_cu = implode(" ", $mang_du_lieu);

            // Gọi hàm thay thế 
            $mang_da_thay_the = thay_the($mang_du_lieu, $gia_tri_thay_the, $gia_tri_moi);

            // Gán ra chuỗi mảng mới
            $chuoi_mang_moi = implode(" ", $mang_da_thay_the);
        }
    }
?>

<div class="form-container">
    <div class="form-header">THAY THẾ CHUỖI</div>
    
    <form name="frmThayThe" action="" method="POST">
        <div class="form-body">
            <table>
                <tr>
                    <td class="label-col"><label for="mang_nhap">Nhập các phần tử:</label></td>
                    <td><input type="text" id="mang_nhap" name="mang_nhap" value="<?php echo htmlspecialchars($mang_nhap); ?>" required></td>
                </tr>
                <tr>
                    <td class="label-col"><label for="gia_tri_thay_the">Giá trị cần thay thế:</label></td>
                    <td><input type="text" id="gia_tri_thay_the" name="gia_tri_thay_the" value="<?php echo htmlspecialchars($gia_tri_thay_the); ?>" required></td>
                </tr>
                <tr>
                    <td class="label-col"><label for="gia_tri_moi">Giá trị thay thế:</label></td>
                    <td><input type="text" id="gia_tri_moi" name="gia_tri_moi" value="<?php echo htmlspecialchars($gia_tri_moi); ?>" required></td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <button type="submit" name="btn_thaythe" class="btn-thaythe">Thay thế</button>
                    </td>
                </tr>
                <tr>
                    <td class="label-col"><label for="chuoi_mang_cu">Mảng cũ:</label></td>
                    <td><input type="text" id="chuoi_mang_cu" name="chuoi_mang_cu" value="<?php echo $chuoi_mang_cu; ?>" class="input-ketqua" readonly></td>
                </tr>
                <tr>
                    <td class="label-col"><label for="chuoi_mang_moi">Mảng sau khi thay thế:</label></td>
                    <td><input type="text" id="chuoi_mang_moi" name="chuoi_mang_moi" value="<?php echo $chuoi_mang_moi; ?>" class="input-ketqua" readonly></td>
                </tr>
                <tr>
                    <td colspan="2" class="ghi-chu">
                        (<span style="color: black;">Ghi chú:</span> Các phần tử trong mảng sẽ cách nhau bằng dấu *,*)
                    </td>
                </tr>
            </table>
        </div>
    </form>
</div>

</body>
</html>