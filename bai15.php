<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phát sinh mảng và tính toán</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 450px;
            margin: 50px auto;
            background-color: #fce4ec; /* Nền hồng rất nhạt cho form */
            border: 1px solid #f48fb1;
        }
        .form-header {
            background-color: #c2185b; /* Nền hồng đậm cho tiêu đề */
            color: white;
            text-align: center;
            font-weight: bold;
            font-size: 20px;
            padding: 10px;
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
            width: 170px;
            color: #333;
        }
        input[type="text"] {
            width: 230px;
            padding: 5px;
            border: 1px solid #ccc;
        }
        /* Style cho các ô kết quả (Mảng, MAX, MIN, Tổng) */
        .input-ketqua {
            background-color: #f8bbd0; /* Nền hồng đậm hơn một chút cho ô readonly */
            color: #c2185b; /* Chữ màu hồng đậm */
            font-weight: bold;
        }
        .btn-phatsinh {
            padding: 5px 15px;
            background-color: #fff9c4; /* Nút màu vàng nhạt */
            border: 1px solid #999;
            cursor: pointer;
            font-weight: bold;
        }
        .ghi-chu {
            color: red;
        }
    </style>
</head>
<body>

<?php
    // --- XÂY DỰNG 5 HÀM THEO YÊU CẦU ---

    // 1. Hàm tạo mảng với giá trị ngẫu nhiên từ 0 đến 20
    function tao_mang($so_phan_tu) {
        $mang = array();
        for ($i = 0; $i < $so_phan_tu; $i++) {
            $mang[$i] = rand(0, 20); // Hàm rand(min, max) phát sinh số ngẫu nhiên
        }
        return $mang;
    }

    // 2. Hàm xuất mảng (chuyển mảng thành chuỗi cách nhau bởi dấu cách)
    function xuat_mang($mang) {
        return implode(" ", $mang);
    }

    // 3. Hàm tìm giá trị lớn nhất (MAX)
    function tim_max($mang) {
        $max = $mang[0]; // Giả sử phần tử đầu tiên là lớn nhất
        foreach ($mang as $gia_tri) {
            if ($gia_tri > $max) {
                $max = $gia_tri;
            }
        }
        return $max;
    }

    // 4. Hàm tìm giá trị nhỏ nhất (MIN)
    function tim_min($mang) {
        $min = $mang[0]; // Giả sử phần tử đầu tiên là nhỏ nhất
        foreach ($mang as $gia_tri) {
            if ($gia_tri < $min) {
                $min = $gia_tri;
            }
        }
        return $min;
    }

    // 5. Hàm tính tổng các phần tử trong mảng
    function tinh_tong($mang) {
        $tong = 0;
        foreach ($mang as $gia_tri) {
            $tong += $gia_tri;
        }
        return $tong;
    }

    // --- XỬ LÝ LOGIC KHI NGƯỜI DÙNG NHẤN NÚT ---
    
    $so_phan_tu = "";
    $chuoi_mang = "";
    $max_mang = "";
    $min_mang = "";
    $tong_mang = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $so_phan_tu = isset($_POST["so_phan_tu"]) ? trim($_POST["so_phan_tu"]) : "";

        // Kiểm tra người dùng nhập vào phải là số nguyên lớn hơn 0
        if (is_numeric($so_phan_tu) && $so_phan_tu > 0) {
            $n = (int)$so_phan_tu;

            // Gọi sử dụng 5 hàm đã viết
            $mang_phat_sinh = tao_mang($n);
            $chuoi_mang = xuat_mang($mang_phat_sinh);
            $max_mang = tim_max($mang_phat_sinh);
            $min_mang = tim_min($mang_phat_sinh);
            $tong_mang = tinh_tong($mang_phat_sinh);

        } else {
            $chuoi_mang = "Vui lòng nhập số phần tử hợp lệ!";
        }
    }
?>

<div class="form-container">
    <div class="form-header">PHÁT SINH MẢNG VÀ TÍNH TOÁN</div>
    
    <form name="frmPhatSinhMang" action="" method="POST">
        <div class="form-body">
            <table>
                <tr>
                    <td class="label-col"><label for="so_phan_tu">Nhập số phần tử:</label></td>
                    <td><input type="text" id="so_phan_tu" name="so_phan_tu" value="<?php echo $so_phan_tu; ?>" required></td>
                </tr>
                <tr>
                    <td></td>
                    <td><button type="submit" name="btn_phatsinh" class="btn-phatsinh">Phát sinh và tính toán</button></td>
                </tr>
                <tr>
                    <td><label for="chuoi_mang">Mảng:</label></td>
                    <td><input type="text" id="chuoi_mang" name="chuoi_mang" value="<?php echo $chuoi_mang; ?>" class="input-ketqua" readonly></td>
                </tr>
                <tr>
                    <td><label for="max_mang">GTLN (MAX) trong mảng:</label></td>
                    <td><input type="text" id="max_mang" name="max_mang" value="<?php echo $max_mang; ?>" class="input-ketqua" readonly></td>
                </tr>
                <tr>
                    <td><label for="min_mang">GTNN (MIN) trong mảng:</label></td>
                    <td><input type="text" id="min_mang" name="min_mang" value="<?php echo $min_mang; ?>" class="input-ketqua" readonly></td>
                </tr>
                <tr>
                    <td><label for="tong_mang">Tổng mảng:</label></td>
                    <td><input type="text" id="tong_mang" name="tong_mang" value="<?php echo $tong_mang; ?>" class="input-ketqua" readonly></td>
                </tr>
                <tr>
                    <td colspan="2">
                        (<span class="ghi-chu">Ghi chú:</span> Các phần tử trong mảng sẽ có giá trị từ 0 đến 20)
                    </td>
                </tr>
            </table>
        </div>
    </form>
</div>

</body>
</html>