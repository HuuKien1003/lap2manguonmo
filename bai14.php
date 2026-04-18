<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 4: Mua Hoa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 500px;
            margin: 50px auto;
            background-color: #ffb3b3; /* Nền màu hồng nhạt cho Form */
            border: 1px solid #ff6666;
        }
        .form-header {
            background-color: #ffcc99; /* Nền cam nhạt cho tiêu đề */
            color: #cc0000;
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
        .input-row {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        .input-row label {
            color: #990000;
            font-weight: bold;
            width: 150px;
        }
        input[type="text"] {
            flex: 1;
            padding: 5px;
            border: 1px solid #999;
        }
        .btn-them {
            margin-left: 10px;
            padding: 5px 10px;
            background-color: #e0e0e0;
            border: 1px solid #999;
            cursor: pointer;
        }
        .gio-hoa-label {
            color: #990000;
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }
        textarea {
            width: 100%;
            height: 80px;
            padding: 5px;
            box-sizing: border-box;
            font-family: monospace;
            border: 1px solid #999;
            resize: none;
        }
        .thong-bao {
            color: blue;
            font-weight: bold;
            text-align: center;
            margin-top: 10px;
            font-style: italic;
        }
    </style>
</head>
<body>

<?php
    // 1. Viết hàm kiểm tra xem hoa đã có trong giỏ hay chưa
    function tim_hoa($ten_hoa, $mang_hoa) {
        $kq = 0; // Gán $kq=0
        // Duyệt mảng từ đầu đến hết mảng hoa
        foreach ($mang_hoa as $hoa) {
            // Kiểm tra trùng lặp không phân biệt chữ hoa chữ thường
            if (strcasecmp(trim($hoa), trim($ten_hoa)) == 0) {
                $kq = 1; // Nếu đã có: $kq = 1
                break; 
            }
        }
        return $kq; // Trả về $kq
    }

    // 2. Khởi tạo biến
    $mang_hoa = array(); // Khai báo một mảng để chứa các hoa
    $gio_hoa = ""; 
    $loai_hoa = "";
    $thong_bao = "";

    // 3. Xử lý khi Form Submit
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $loai_hoa = isset($_POST["loai_hoa"]) ? trim($_POST["loai_hoa"]) : "";
        $gio_hoa = isset($_POST["gio_hoa"]) ? $_POST["gio_hoa"] : "";

        // Lấy các hoa có trong TextArea, tách ra thành các phần tử và gán vào mảng hoa
        if (!empty(trim($gio_hoa))) {
            $mang_tam = explode("---", $gio_hoa); // Tách chuỗi dựa trên ký hiệu "---"
            foreach ($mang_tam as $hoa) {
                if (trim($hoa) != "") {
                    $mang_hoa[] = trim($hoa);
                }
            }
        }

        // Tìm xem hoa mới nhập có trong giỏ hoa hay chưa
        if ($loai_hoa != "") {
            // Gọi hàm tim_hoa
            if (tim_hoa($loai_hoa, $mang_hoa) == 1) {
                // Nếu đã có thì xuất thông báo
                $thong_bao = "Hoa '$loai_hoa' đã có trong giỏ!";
            } else {
                // Ngược lại chưa có thì thêm vào giỏ hoa
                $mang_hoa[] = $loai_hoa; 
            }
        }

        // Xuất lại giỏ hoa thành chuỗi
        if (count($mang_hoa) > 0) {
            $gio_hoa = "--- " . implode(" --- ", $mang_hoa) . " ---";
        }
    }
?>

<div class="form-container">
    <div class="form-header">MUA HOA</div>
    
    <form name="frmMuaHoa" action="" method="POST"> <div class="form-body">
            
            <div class="input-row">
                <label for="loai_hoa">Loại hoa bạn chọn:</label>
                <input type="text" id="loai_hoa" name="loai_hoa" value="<?php echo htmlspecialchars($loai_hoa); ?>">
                <button type="submit" name="btn_them" class="btn-them">Thêm vào giỏ hoa</button>
            </div>

            <label for="gio_hoa" class="gio-hoa-label">Giỏ hoa của bạn có:</label>
            <textarea id="gio_hoa" name="gio_hoa" readonly><?php echo htmlspecialchars($gio_hoa); ?></textarea>

            <?php if ($thong_bao != ""): ?>
                <div class="thong-bao"><?php echo $thong_bao; ?></div>
            <?php endif; ?>

        </div>
    </form>
</div>

</body>
</html>