<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 6: Tìm kiếm chuỗi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 500px;
            margin: 50px auto;
            background-color: #d1eeee; /* Nền xanh nhạt cho Form */
            border: 1px solid #7bc8c8;
        }
        .form-header {
            background-color: #20b2aa; /* Nền xanh ngọc đậm cho tiêu đề */
            color: white;
            text-align: center;
            font-weight: bold;
            font-size: 20px;
            padding: 10px;
            font-family: "Times New Roman", Times, serif;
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
            width: 130px;
            color: #333;
            font-weight: bold;
        }
        input[type="text"] {
            width: 250px;
            padding: 5px;
            border: 1px solid #ccc;
        }
        /* Style cho ô kết quả Mảng */
        .input-mang {
            background-color: #ffffff; 
            color: #333;
        }
        /* Style cho ô Kết quả tìm kiếm */
        .input-ketqua {
            background-color: #ccffff; /* Nền xanh dương rất nhạt */
            color: red;
            font-weight: bold;
        }
        .btn-timkiem {
            padding: 5px 20px;
            background-color: #87ceeb; /* Nút màu xanh da trời */
            border: 1px solid #4682b4;
            cursor: pointer;
            font-weight: bold;
            color: #000;
        }
        .ghi-chu {
            text-align: center;
            font-size: 14px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<?php
    // 1. Viết hàm tìm kiếm phần tử trong mảng
    function tim_kiem($mang, $gia_tri_tim) {
        $vi_tri = array(); // Mảng lưu trữ các vị trí tìm thấy (phòng trường hợp có nhiều số giống nhau)
        
        // Duyệt mảng để tìm kiếm
        for ($i = 0; $i < count($mang); $i++) {
            // So sánh không phân biệt kiểu dữ liệu nhưng loại bỏ khoảng trắng thừa
            if (trim($mang[$i]) == trim($gia_tri_tim)) {
                $vi_tri[] = $i; // Lưu lại chỉ số index của phần tử
            }
        }
        
        // Trả về chuỗi kết quả
        if (count($vi_tri) > 0) {
            $chuoi_vi_tri = implode(", ", $vi_tri);
            return "Tìm thấy $gia_tri_tim tại vị trí thứ $chuoi_vi_tri của mảng";
        } else {
            return "Không tìm thấy $gia_tri_tim trong mảng";
        }
    }

    // 2. Khởi tạo biến
    $mang_nhap = "";
    $so_can_tim = "";
    $chuoi_mang = "";
    $ket_qua = "";

    // 3. Xử lý khi Form Submit
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $mang_nhap = isset($_POST["mang_nhap"]) ? $_POST["mang_nhap"] : "";
        $so_can_tim = isset($_POST["so_can_tim"]) ? $_POST["so_can_tim"] : "";

        if ($mang_nhap != "" && $so_can_tim != "") {
            // Tách chuỗi người dùng nhập thành mảng
            $mang_du_lieu = explode(",", $mang_nhap);
            
            // Xóa khoảng trắng thừa ở mỗi phần tử để mảng chuẩn xác hơn
            for ($i = 0; $i < count($mang_du_lieu); $i++) {
                $mang_du_lieu[$i] = trim($mang_du_lieu[$i]);
            }

            // In ra mảng ban đầu (các phần tử cách nhau bằng dấu phẩy và khoảng trắng)
            $chuoi_mang = implode(", ", $mang_du_lieu);

            // Gọi hàm tìm kiếm và gán kết quả
            $ket_qua = tim_kiem($mang_du_lieu, $so_can_tim);
        } else {
            $ket_qua = "Vui lòng nhập đủ thông tin!";
        }
    }
?>

<div class="form-container">
    <div class="form-header">TÌM KIẾM CHUỖI</div>
    
    <form name="frmTimKiem" action="" method="POST">
        <div class="form-body">
            <table>
                <tr>
                    <td class="label-col"><label for="mang_nhap">Nhập mảng:</label></td>
                    <td><input type="text" id="mang_nhap" name="mang_nhap" value="<?php echo htmlspecialchars($mang_nhap); ?>" required></td>
                </tr>
                <tr>
                    <td class="label-col"><label for="so_can_tim">Nhập số cần tìm:</label></td>
                    <td><input type="text" id="so_can_tim" name="so_can_tim" value="<?php echo htmlspecialchars($so_can_tim); ?>" required></td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <button type="submit" name="btn_timkiem" class="btn-timkiem">Tìm kiếm</button>
                    </td>
                </tr>
                <tr>
                    <td class="label-col"><label for="chuoi_mang">Mảng:</label></td>
                    <td><input type="text" id="chuoi_mang" name="chuoi_mang" value="<?php echo $chuoi_mang; ?>" class="input-mang" readonly></td>
                </tr>
                <tr>
                    <td class="label-col"><label for="ket_qua">Kết quả tìm kiếm:</label></td>
                    <td><input type="text" id="ket_qua" name="ket_qua" value="<?php echo $ket_qua; ?>" class="input-ketqua" readonly></td>
                </tr>
                <tr>
                    <td colspan="2" class="ghi-chu">
                        (Các phần tử trong mảng sẽ cách nhau bằng dấu *,*)
                    </td>
                </tr>
            </table>
        </div>
    </form>
</div>

</body>
</html>