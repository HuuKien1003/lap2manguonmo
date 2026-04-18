<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 8: Kết quả học tập</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 450px;
            margin: 50px auto;
            background-color: #e6a8d7; /* Nền màu hồng nhạt */
            border: 1px solid #c27ba0;
        }
        .form-header {
            background-color: #c21a70; /* Nền tiêu đề màu hồng đậm/đỏ tía */
            color: white; /* Chữ màu trắng */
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
            padding: 5px;
        }
        .label-col {
            width: 130px;
            color: #333;
        }
        input[type="text"] {
            width: 250px;
            padding: 4px;
            border: 1px solid #ccc;
        }
        /* Style cho ô chỉ đọc (Readonly) */
        .input-readonly {
            background-color: #ffffcc; /* Nền màu vàng nhạt theo mẫu */
            color: #333;
        }
        .btn-tinh {
            padding: 5px 15px;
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
    $diem_hk1 = "";
    $diem_hk2 = "";
    $diem_tb = "";
    $ket_qua = "";
    $xep_loai = "";

    // 2. Xử lý khi Form được submit (phương thức POST)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Lấy dữ liệu điểm HK1 và HK2
        $diem_hk1 = isset($_POST["diem_hk1"]) ? trim($_POST["diem_hk1"]) : "";
        $diem_hk2 = isset($_POST["diem_hk2"]) ? trim($_POST["diem_hk2"]) : "";

        // Kiểm tra tính hợp lệ: phải là số và nằm trong khoảng 0 đến 10
        if (is_numeric($diem_hk1) && is_numeric($diem_hk2) && 
            $diem_hk1 >= 0 && $diem_hk1 <= 10 && 
            $diem_hk2 >= 0 && $diem_hk2 <= 10) {
            
            // Tính Điểm trung bình = (HK1 + HK2 * 2) / 3
            // Dùng hàm round() để làm tròn đến 2 chữ số thập phân cho đẹp
            $diem_tb = round(($diem_hk1 + $diem_hk2 * 2) / 3, 2);

            // Xét kết quả: Được lên lớp hoặc Ở lại lớp
            if ($diem_tb >= 5) {
                $ket_qua = "Được lên lớp";
            } else {
                $ket_qua = "Ở lại lớp";
            }

            // Xếp loại học lực
            if ($diem_tb >= 8) {
                $xep_loai = "Giỏi";
            } elseif ($diem_tb >= 6.5) {
                $xep_loai = "Khá";
            } elseif ($diem_tb >= 5) {
                $xep_loai = "Trung bình";
            } else {
                $xep_loai = "Yếu";
            }
            
        } else {
            // Thông báo lỗi nếu nhập sai định dạng
            $diem_tb = "";
            $ket_qua = "Lỗi!";
            $xep_loai = "Vui lòng nhập điểm từ 0-10 hợp lệ.";
        }
    }
?>

<div class="form-container">
    <div class="form-header">KẾT QUẢ HỌC TẬP</div>
    
    <form name="frmKetQuaHocTap" action="" method="POST">
        <div class="form-body">
            <table>
                <tr>
                    <td class="label-col"><label for="diem_hk1">Điểm HK1:</label></td>
                    <td><input type="text" id="diem_hk1" name="diem_hk1" value="<?php echo $diem_hk1; ?>" required></td>
                </tr>
                <tr>
                    <td><label for="diem_hk2">Điểm HK2:</label></td>
                    <td><input type="text" id="diem_hk2" name="diem_hk2" value="<?php echo $diem_hk2; ?>" required></td>
                </tr>
                <tr>
                    <td><label for="diem_tb">Điểm trung bình:</label></td>
                    <td><input type="text" id="diem_tb" name="diem_tb" value="<?php echo $diem_tb; ?>" class="input-readonly" readonly></td>
                </tr>
                <tr>
                    <td><label for="ket_qua">Kết quả:</label></td>
                    <td><input type="text" id="ket_qua" name="ket_qua" value="<?php echo $ket_qua; ?>" class="input-readonly" readonly></td>
                </tr>
                <tr>
                    <td><label for="xep_loai">Xếp loại học lực:</label></td>
                    <td><input type="text" id="xep_loai" name="xep_loai" value="<?php echo $xep_loai; ?>" class="input-readonly" readonly></td>
                </tr>
                <tr>
                    <td colspan="2" class="text-center">
                        <button type="submit" name="btn_xem_ket_qua" class="btn-tinh">Xem kết quả</button>
                    </td>
                </tr>
            </table>
        </div>
    </form>
</div>

</body>
</html>