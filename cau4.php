<?php
// Hàm kiểm tra hoa đã tồn tại trong giỏ chưa
function tim_hoa($ten_hoa, $mang_hoa) {
    $kq = 0;
    $n = count($mang_hoa);
    for ($i = 0; $i < $n; $i++) {
        if (strcasecmp(trim($mang_hoa[$i]), trim($ten_hoa)) == 0) {
            $kq = 1;
            break;
        }
    }
    return $kq;
}

// Xử lý khi bấm nút submit
$gio_hoa = "";
$thongbao = "";
$alert = "";
$hasResult = false;
$error = "";
$so_luong_hoa = 0;

// Khởi tạo mảng ngay từ đầu
$mang_hoa = array();

// Danh sách hoa gợi ý
$hoa_gợi_ý = ["Hồng", "Cúc", "Lan", "Huệ", "Cẩm chướng", "Thược dược", "Mào gà", "Sen", "Súng", "Cúc họa mi", "Hướng dương", "Đào"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tenhoa = isset($_POST["tenhoa"]) ? trim($_POST["tenhoa"]) : "";
    $gio_hoa = isset($_POST["giohoa"]) ? trim($_POST["giohoa"]) : "";
    $action = isset($_POST["action"]) ? $_POST["action"] : "add";

    // Khởi tạo mảng trước khi xử lý
    $mang_hoa = array();
    
    // Tách các hoa trong giỏ thành mảng
    if (!empty($gio_hoa)) {
        $mang_hoa_temp = explode("\n", $gio_hoa);
        $mang_hoa = array_filter($mang_hoa_temp, function($item) {
            return trim($item) !== '';
        });
        $mang_hoa = array_values($mang_hoa);
    }

    if ($action === "add") {
        // Thêm hoa mới
        if (empty($tenhoa)) {
            $error = "Vui lòng nhập tên hoa!";
        } elseif (strlen($tenhoa) < 2) {
            $error = "Tên hoa phải có ít nhất 2 ký tự!";
        } else {
            // Kiểm tra hoa có trong giỏ chưa
            if (tim_hoa($tenhoa, $mang_hoa) == 1) {
                $alert = "Hoa '$tenhoa' đã có trong giỏ rồi!";
            } else {
                // Thêm hoa vào mảng
                $mang_hoa[] = $tenhoa;
                $gio_hoa = implode("\n", $mang_hoa);
                $thongbao = "Đã thêm hoa <b>$tenhoa</b> vào giỏ thành công! 🌸";
                $hasResult = true;
            }
        }
    } elseif ($action === "clear") {
        // Xóa toàn bộ giỏ
        $mang_hoa = array();
        $gio_hoa = "";
        $thongbao = "Đã xóa toàn bộ giỏ hoa! 🗑️";
        $hasResult = true;
    }
}

// Tính toán thống kê
$so_luong_hoa = count($mang_hoa);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ Hoa - Flower Shop</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            /* THEME GRADIENT TÍM */
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated flower pattern với theme tím */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(120, 219, 255, 0.1) 0%, transparent 50%);
            animation: flowerFloat 15s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes flowerFloat {
            0%, 100% { transform: scale(1) rotate(0deg); opacity: 0.8; }
            50% { transform: scale(1.1) rotate(5deg); opacity: 1; }
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(102, 126, 234, 0.2), 0 0 0 1px rgba(255, 255, 255, 0.1);
            width: 100%;
            max-width: 550px;
            padding: 40px;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            /* THEME GRADIENT TÍM */
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
            border-radius: 24px 24px 0 0;
        }

        .container:hover {
            transform: translateY(-8px);
            box-shadow: 0 35px 70px rgba(102, 126, 234, 0.3);
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
            position: relative;
        }

        .header-icon {
            width: 80px;
            height: 80px;
            /* THEME GRADIENT TÍM */
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.3);
            animation: flowerPulse 2s infinite;
            position: relative;
        }

        .header-icon::after {
            content: '🌸';
            position: absolute;
            font-size: 24px;
            animation: petalFloat 3s infinite ease-in-out;
        }

        @keyframes flowerPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        @keyframes petalFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(180deg); }
        }

        .header h1 {
            font-size: 28px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 5px;
            /* THEME GRADIENT TÍM */
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header p {
            color: #718096;
            font-size: 14px;
            font-weight: 400;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }

        .form-group {
            position: relative;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            color: #2d3748;
            margin-bottom: 8px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group label i {
            /* THEME GRADIENT TÍM */
            color: #667eea;
            font-size: 16px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-field, .textarea-field {
            width: 100%;
            padding: 16px 20px 16px 50px;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 400;
            background: #f8fafc;
            transition: all 0.3s ease;
            color: #2d3748;
            resize: none;
        }

        .input-field {
            padding: 16px 20px 16px 50px;
        }

        .textarea-field {
            height: 160px;
            padding: 16px 20px 16px 50px;
            line-height: 1.5;
        }

        .input-field::placeholder {
            color: #a0aec0;
        }

        .input-field:focus, .textarea-field:focus {
            outline: none;
            /* THEME GRADIENT TÍM */
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 18px;
            z-index: 2;
            transition: color 0.3s ease;
        }

        .input-field:focus + .input-icon,
        .textarea-field:focus + .input-icon,
        .input-field:not(:placeholder-shown) + .input-icon {
            /* THEME GRADIENT TÍM */
            color: #667eea;
        }

        /* Error message với theme tím */
        .error-message {
            background: linear-gradient(135deg, #fed7d7, #feb2b2);
            color: #742a2a;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 4px solid #e53e3e;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* Success message với accent tím */
        .success-message {
            background: linear-gradient(135deg, #e6fffa, #b2f5ea);
            color: #00695c;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            /* THEME GRADIENT TÍM accent */
            border-left: 4px solid #667eea;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            animation: slideIn 0.3s ease;
        }

        /* Flower suggestions với theme tím */
        .suggestions {
            background: linear-gradient(135deg, #f7fafc, #edf2f7);
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .suggestions h4 {
            font-size: 14px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .suggestions h4 i {
            /* THEME GRADIENT TÍM */
            color: #764ba2;
        }

        .suggestions-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .suggestion-tag {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 6px 12px;
            font-size: 13px;
            color: #4a5568;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .suggestion-tag:hover {
            /* THEME GRADIENT TÍM */
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-color: #667eea;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.2);
        }

        .suggestion-tag i {
            /* THEME GRADIENT TÍM */
            color: #f093fb;
        }

        .suggestion-tag:hover i {
            color: white;
        }

        /* Basket stats với theme tím */
        .basket-stats {
            background: linear-gradient(135deg, #f0f8ff, #e6f3ff);
            border: 1px solid #bee3f8;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            animation: fadeInUp 0.5s ease;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 24px;
            font-weight: 700;
            /* THEME GRADIENT TÍM */
            color: #5a67d8;
            display: block;
        }

        .stat-label {
            font-size: 12px;
            color: #718096;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Buttons với theme tím */
        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        .btn {
            flex: 1;
            padding: 14px 20px;
            border: none;
            border-radius: 16px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            /* THEME GRADIENT TÍM */
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-secondary {
            /* THEME GRADIENT TÍM variant */
            background: linear-gradient(135deg, #f093fb, #9f7aea);
            color: white;
        }

        .btn-danger {
            /* THEME GRADIENT TÍM dark */
            background: linear-gradient(135deg, #4c51bf, #2d3748);
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-primary:hover {
            /* THEME GRADIENT TÍM darker */
            background: linear-gradient(135deg, #5a67d8, #6b46c1);
            box-shadow: 0 8px 25px rgba(90, 103, 216, 0.4);
        }

        .btn-secondary:hover {
            /* THEME GRADIENT TÍM lighter */
            background: linear-gradient(135deg, #e879f9, #c084fc);
            box-shadow: 0 8px 25px rgba(232, 121, 249, 0.4);
        }

        .btn-danger:hover {
            /* THEME GRADIENT TÍM darker */
            background: linear-gradient(135deg, #434190, #2d3748);
            box-shadow: 0 8px 25px rgba(67, 65, 144, 0.4);
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        /* Custom textarea scrollbar với theme tím */
        .textarea-field::-webkit-scrollbar {
            width: 6px;
        }

        .textarea-field::-webkit-scrollbar-track {
            background: #f8fafc;
            border-radius: 3px;
        }

        .textarea-field::-webkit-scrollbar-thumb {
            /* THEME GRADIENT TÍM */
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 3px;
        }

        .textarea-field::-webkit-scrollbar-thumb:hover {
            /* THEME GRADIENT TÍM darker */
            background: linear-gradient(135deg, #5a67d8, #6b46c1);
        }

        /* Responsive */
        @media (max-width: 480px) {
            .container {
                padding: 30px 25px;
                margin: 10px;
            }
            
            .header h1 {
                font-size: 24px;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            .basket-stats {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
            
            .suggestions-list {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-icon">
                <i class="fas fa-shopping-basket" style="font-size: 32px; color: white;"></i>
            </div>
            <h1>Giỏ Hoa Của Bạn</h1>
            <p>Chọn những bông hoa đẹp nhất cho ngày đặc biệt</p>
        </div>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
            <input type="hidden" name="action" value="add">
            
            <?php if ($error): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($thongbao): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $thongbao; ?>
                </div>
            <?php endif; ?>

            <div class="form-grid">
                <div class="form-group">
                    <label for="tenhoa">
                        <i class="fas fa-flower-tulip"></i>
                        Tên Hoa Mới
                    </label>
                    <div class="input-wrapper">
                        <input 
                            type="text" 
                            id="tenhoa"
                            name="tenhoa" 
                            class="input-field"
                            placeholder="Nhập tên hoa (ví dụ: Hồng, Cúc, Lan...)"
                            value="<?php echo htmlspecialchars(isset($_POST["tenhoa"]) ? $_POST["tenhoa"] : ""); ?>"
                            autocomplete="off"
                        >
                        <i class="fas fa-edit input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="giohoa">
                        <i class="fas fa-basket-shopping"></i>
                        Giỏ Hoa (<?php echo $so_luong_hoa; ?> loại)
                    </label>
                    <div class="input-wrapper">
                        <textarea 
                            id="giohoa"
                            name="giohoa" 
                            class="textarea-field"
                            placeholder="Giỏ hoa của bạn sẽ hiển thị ở đây..."
                            readonly
                        ><?php echo htmlspecialchars($gio_hoa); ?></textarea>
                        <i class="fas fa-list input-icon"></i>
                    </div>
                </div>
            </div>

            <div class="suggestions">
                <h4><i class="fas fa-lightbulb"></i> Gợi ý hoa phổ biến</h4>
                <div class="suggestions-list">
                    <?php foreach ($hoa_gợi_ý as $hoa): ?>
                        <div class="suggestion-tag" onclick="document.getElementById('tenhoa').value='<?php echo htmlspecialchars($hoa); ?>'; document.getElementById('tenhoa').focus();">
                            <i class="fas fa-flower-tulip"></i> <?php echo htmlspecialchars($hoa); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    <?php echo $hasResult ? 'Thêm tiếp' : 'Thêm Hoa'; ?>
                </button>
                <?php if ($so_luong_hoa > 0): ?>
                    <button type="submit" name="action" value="clear" class="btn btn-danger" onclick="return confirm('Bạn có chắc muốn xóa toàn bộ giỏ hoa?');">
                        <i class="fas fa-trash"></i>
                        Xóa tất cả
                    </button>
                <?php else: ?>
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('tenhoa').focus();">
                        <i class="fas fa-search"></i>
                        Chọn hoa
                    </button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <?php if (!empty($alert)): ?>
        <script>
            alert("<?php echo $alert; ?>");
        </script>
    <?php endif; ?>

    <script>
        // Auto-focus input
        window.addEventListener('load', function() {
            document.getElementById('tenhoa').focus();
        });

        // Input formatting
        document.getElementById('tenhoa').addEventListener('input', function(e) {
            // Capitalize first letter
            this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
            
            // Limit length
            if (this.value.length > 30) {
                this.value = this.value.substring(0, 30);
            }
        });

        // Focus effects
        document.querySelectorAll('.input-field, .textarea-field').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });

            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && e.ctrlKey) {
                e.preventDefault();
                document.querySelector('.btn-primary').click();
            }
        });

        // Add Enter key support for input
        document.getElementById('tenhoa').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                document.querySelector('.btn-primary').click();
            }
        });

        // Flower basket auto-scroll to bottom when new flower added
        <?php if ($hasResult): ?>
        const basket = document.getElementById('giohoa');
        basket.scrollTop = basket.scrollHeight;
        <?php endif; ?>

        // Ripple effect for buttons
        document.querySelectorAll('.btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                let x = e.clientX - e.target.offsetLeft;
                let y = e.clientY - e.target.offsetTop;
                
                let ripple = document.createElement('span');
                ripple.style.cssText = `
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.6);
                    transform: scale(0);
                    animation: ripple 0.6s linear;
                    left: ${x}px;
                    top: ${y}px;
                    width: 20px;
                    height: 20px;
                    pointer-events: none;
                `;
                
                this.style.position = 'relative';
                this.style.overflow = 'hidden';
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Add success animation when flower is added
        <?php if ($hasResult): ?>
        document.querySelector('.success-message').style.animation = 'bounceIn 0.6s ease';
        <?php endif; ?>
    </script>

    <style>
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
        }
    </style>
</body>
</html>