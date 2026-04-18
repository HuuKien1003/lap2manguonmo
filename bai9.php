<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 9: Kết quả thi đại học</title>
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
            background-color: #c21a70; /* Nền tiêu đề màu hồng đậm */
            color: white;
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
        /* Style cho ô chỉ đọc (Tổng điểm, Kết quả thi) */
        .input-readonly {
            background-color: #ffffcc; /* Nền màu vàng nhạt */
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
    $toan = "";
    $ly = "";
    $hoa = "";
    $diem_chuan = "";
    $tong_diem = "";
    $ket_qua = "";

    // 2. Xử lý khi người dùng nhấn nút "Xem kết quả" (phương thức POST)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Lấy dữ liệu từ form
        $toan = isset($_POST["toan"]) ? trim($_POST["toan"]) : "";
        $ly = isset($_POST["ly"]) ? trim($_POST["ly"]) : "";
        $hoa = isset($_POST["hoa"]) ? trim($_POST["hoa"]) : "";
        $diem_chuan = isset($_POST["diem_chuan"]) ? trim($_POST["diem_chuan"]) : "";

        // Kiểm tra tính hợp lệ của dữ liệu (phải là số)
        if (is_numeric($toan) && is_numeric($ly) && is_numeric($hoa) && is_numeric($diem_chuan)) {
            
            // Ép kiểu về số thực (float) để tính toán chính xác nếu có điểm lẻ
            $toan = (float)$toan;
            $ly = (float)$ly;
            $hoa = (float)$hoa;
            $diem_chuan = (float)$diem_chuan;

            // Tính tổng điểm 3 môn
            $tong_diem = $toan + $ly + $hoa; //

            /* * Xử lý logic kết quả thi:
             * Đậu khi: KHÔNG CÓ MÔN NÀO ĐIỂM 0 (Toán > 0 VÀ Lý > 0 VÀ Hóa > 0) 
             * VÀ Tổng điểm >= Điểm chuẩn
             */
            if ($toan > 0 && $ly > 0 && $hoa > 0 && $tong_diem >= $diem_chuan) { //
                $ket_qua = "Đậu";
            } else {
                $ket_qua = "Rớt"; //
            }
            
        } else {
            $tong_diem = "";
            $ket_qua = "Vui lòng nhập số hợp lệ!";
        }
    }
?>

<div class="form-container">
    <div class="form-header">KẾT QUẢ THI ĐẠI HỌC</div>
    
    <form name="frmKetQuaThi" action="" method="POST">
        <div class="form-body">
            <table>
                <tr>
                    <td class="label-col"><label for="toan">Toán:</label></td>
                    <td><input type="text" id="toan" name="toan" value="<?php echo $toan; ?>" required></td>
                </tr>
                <tr>
                    <td><label for="ly">Lý:</label></td>
                    <td><input type="text" id="ly" name="ly" value="<?php echo $ly; ?>" required></td>
                </tr>
                <tr>
                    <td><label for="hoa">Hóa:</label></td>
                    <td><input type="text" id="hoa" name="hoa" value="<?php echo $hoa; ?>" required></td>
                </tr>
                <tr>
                    <td><label for="diem_chuan">Điểm chuẩn:</label></td>
                    <td><input type="text" id="diem_chuan" name="diem_chuan" value="<?php echo $diem_chuan; ?>" required></td>
                </tr>
                <tr>
                    <td><label for="tong_diem">Tổng điểm:</label></td>
                    <td><input type="text" id="tong_diem" name="tong_diem" value="<?php echo $tong_diem; ?>" class="input-readonly" readonly></td>
                </tr>
                <tr>
                    <td><label for="ket_qua">Kết quả thi:</label></td>
                    <td><input type="text" id="ket_qua" name="ket_qua" value="<?php echo $ket_qua; ?>" class="input-readonly" readonly></td>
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