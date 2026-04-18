<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 8: Sắp xếp mảng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 450px;
            margin: 50px auto;
            background-color: #e0f7fa; /* Nền xanh lam nhạt */
            border: 1px solid #b2ebf2;
        }
        .form-header {
            background-color: #00838f; /* Nền xanh ngọc bích đậm */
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
            width: 130px;
            color: #333;
            font-weight: bold;
        }
        input[type="text"] {
            width: 100%;
            box-sizing: border-box;
            padding: 5px;
            border: 1px solid #ccc;
        }
        /* Style cho ô mảng tăng/giảm */
        .input-ketqua {
            background-color: #e6fcf5; /* Nền xanh rất nhạt */
            color: red;
            font-weight: bold;
        }
        .btn-sapxep {
            padding: 5px 20px;
            background-color: #fff9c4; /* Nút màu vàng nhạt */
            border: 1px solid #ccc;
            cursor: pointer;
            font-weight: bold;
            color: #333;
        }
        .ghi-chu {
            color: red;
            font-size: 14px;
        }
        .section-title {
            color: red;
            font-weight: bold;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<?php
    // --- XÂY DỰNG CÁC HÀM SẮP XẾP ---

    // Hàm hoán vị (đổi chỗ 2 biến) - Sử dụng tham chiếu (dấu &)
    function hoan_vi(&$a, &$b) {
        $tam = $a;
        $a = $b;
        $b = $tam;
    }

    // Hàm sắp xếp mảng tăng dần
    function sap_xep_tang($mang) {
        $n = count($mang);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                if ($mang[$i] > $mang[$j]) {
                    hoan_vi($mang[$i], $mang[$j]);
                }
            }
        }
        return $mang;
    }

    // Hàm sắp xếp mảng giảm dần
    function sap_xep_giam($mang) {
        $n = count($mang);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                if ($mang[$i] < $mang[$j]) {
                    hoan_vi($mang[$i], $mang[$j]);
                }
            }
        }
        return $mang;
    }

    // --- KHỞI TẠO BIẾN ---
    $mang_nhap = "";
    $chuoi_tang = "";
    $chuoi_giam = "";

    // --- XỬ LÝ DỮ LIỆU KHI SUBMIT ---
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $mang_nhap = isset($_POST["mang_nhap"]) ? $_POST["mang_nhap"] : "";

        if ($mang_nhap != "") {
            // Tách chuỗi thành mảng
            $mang_du_lieu = explode(",", $mang_nhap);
            
            // Ép kiểu các phần tử về dạng số (float) để sắp xếp đúng toán học
            for ($i = 0; $i < count($mang_du_lieu); $i++) {
                $mang_du_lieu[$i] = (float)trim($mang_du_lieu[$i]);
            }

            // Gọi hàm sắp xếp và in ra chuỗi
            $mang_tang = sap_xep_tang($mang_du_lieu);
            $chuoi_tang = implode(", ", $mang_tang);

            $mang_giam = sap_xep_giam($mang_du_lieu);
            $chuoi_giam = implode(", ", $mang_giam);
        }
    }
?>

<div class="form-container">
    <div class="form-header">SẮP XẾP MẢNG</div>
    
    <form name="frmSapXep" action="" method="POST">
        <div class="form-body">
            <table>
                <tr>
                    <td class="label-col"><label for="mang_nhap">Nhập mảng:</label></td>
                    <td>
                        <input type="text" id="mang_nhap" name="mang_nhap" value="<?php echo htmlspecialchars($mang_nhap); ?>" required>
                        <br><span class="ghi-chu">(*)</span>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <button type="submit" name="btn_sapxep" class="btn-sapxep">Sắp xếp tăng / giảm</button>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><div class="section-title">Sau khi sắp xếp:</div></td>
                </tr>
                <tr>
                    <td class="label-col"><label for="chuoi_tang">Mảng tăng dần:</label></td>
                    <td><input type="text" id="chuoi_tang" name="chuoi_tang" value="<?php echo $chuoi_tang; ?>" class="input-ketqua" readonly></td>
                </tr>
                <tr>
                    <td class="label-col"><label for="chuoi_giam">Mảng giảm dần:</label></td>
                    <td><input type="text" id="chuoi_giam" name="chuoi_giam" value="<?php echo $chuoi_giam; ?>" class="input-ketqua" readonly></td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align: center;">
                        <span class="ghi-chu">(*) Các số được nhập cách nhau bằng dấu *,*</span>
                    </td>
                </tr>
            </table>
        </div>
    </form>
</div>

</body>
</html>