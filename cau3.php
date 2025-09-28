<?php
// Khởi tạo biến
$nam = "";
$nam_al = "";
$icon_con_giap = "";
$error = "";
$hasResult = false;

// Mảng Can, Chi, Icon
$mang_can = array("Quý", "Giáp", "Ất", "Bính", "Đinh", "Mậu", "Kỷ", "Canh", "Tân", "Nhâm");
$mang_chi = array("Hợi", "Tý", "Sửu", "Dần", "Mão", "Thìn", "Tỵ", "Ngọ", "Mùi", "Thân", "Dậu", "Tuất");

// Mảng Emoji 12 con giáp với thông tin chi tiết
$mang_icon = array(
    array("🐖", "Heo", "Lợn", "Thủy"), // Hợi
    array("🐭", "Chuột", "Tý", "Thủy"), // Tý
    array("🐂", "Trâu", "Sửu", "Thổ"), // Sửu
    array("🐅", "Hổ", "Dần", "Mộc"), // Dần
    array("🐇", "Thỏ", "Mão", "Mộc"), // Mão
    array("🐉", "Rồng", "Thìn", "Thổ"), // Thìn
    array("🐍", "Rắn", "Tỵ", "Hỏa"), // Tỵ
    array("🐎", "Ngựa", "Ngọ", "Hỏa"), // Ngọ
    array("🐐", "Dê", "Mùi", "Thổ"), // Mùi
    array("🐒", "Khỉ", "Thân", "Kim"), // Thân
    array("🐓", "Gà", "Dậu", "Kim"), // Dậu
    array("🐕", "Chó", "Tuất", "Thổ") // Tuất
);

// Mảng màu sắc cho từng ngũ hành
$ngu_hanh_colors = array(
    "Hỏa" => "#e53e3e",
    "Thủy" => "#3182ce",
    "Mộc" => "#38a169",
    "Kim" => "#d69e2e",
    "Thổ" => "#d97706"
);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["nam"])) {
        $nam_input = trim($_POST["nam"]);
        
        // Validation
        if (empty($nam_input)) {
            $error = "Vui lòng nhập năm dương lịch!";
        } elseif (!is_numeric($nam_input)) {
            $error = "Năm phải là một số nguyên hợp lệ!";
        } else {
            $nam = (int) $nam_input;
            
            // Kiểm tra range
            if ($nam < 1 || $nam > 9999) {
                $error = "Năm phải nằm trong khoảng từ 1 đến 9999!";
            } else {
                // Công thức tính
                $nam_tinh = $nam - 3;
                $can = $nam_tinh % 10;
                $chi = $nam_tinh % 12;

                // Ghép Can Chi
                $nam_al = $mang_can[$can] . " " . $mang_chi[$chi];

                // Lấy thông tin con giáp
                $con_giap_info = $mang_icon[$chi];
                $icon_con_giap = $con_giap_info[0]; // Emoji
                $ten_con_giap = $con_giap_info[1]; // Tên phổ thông
                $ten_chi = $con_giap_info[2]; // Tên chi
                $ngu_hanh = $con_giap_info[3]; // Ngũ hành
                
                $hasResult = true;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tính Năm Âm Lịch - Lịch Vạn Niên</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Noto+Sans+SC:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(255, 107, 107, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(107, 255, 214, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(107, 114, 255, 0.1) 0%, transparent 50%);
            animation: zodiacFloat 20s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes zodiacFloat {
            0%, 100% { transform: rotate(0deg) scale(1); opacity: 0.7; }
            33% { transform: rotate(120deg) scale(1.1); opacity: 1; }
            66% { transform: rotate(240deg) scale(0.9); opacity: 0.8; }
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(255, 255, 255, 0.1);
            width: 100%;
            max-width: 520px;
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
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
            border-radius: 24px 24px 0 0;
        }

        .container:hover {
            transform: translateY(-8px);
            box-shadow: 0 35px 70px rgba(0, 0, 0, 0.2);
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
            position: relative;
        }

        .header-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.3);
            animation: lunarPulse 3s infinite;
            position: relative;
        }

        .header-icon::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 20px;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
            transform: rotate(45deg);
            animation: shine 3s infinite;
        }

        @keyframes lunarPulse {
            0%, 100% { transform: scale(1); box-shadow: 0 12px 35px rgba(102, 126, 234, 0.3); }
            50% { transform: scale(1.1); box-shadow: 0 20px 45px rgba(102, 126, 234, 0.4); }
        }

        @keyframes shine {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        .header-icon i {
            font-size: 32px;
            color: white;
            z-index: 1;
            position: relative;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 5px;
            background: linear-gradient(135deg, #2d3748, #4a5568);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header p {
            color: #718096;
            font-size: 14px;
            font-weight: 400;
        }

        .form-group {
            margin-bottom: 25px;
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
            color: #667eea;
            font-size: 16px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-field {
            width: 100%;
            padding: 16px 20px 16px 50px;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 400;
            background: #f8fafc;
            transition: all 0.3s ease;
            color: #2d3748;
            text-align: center;
        }

        .input-field::placeholder {
            color: #a0aec0;
            text-align: center;
        }

        .input-field:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .input-field.readonly {
            background: linear-gradient(135deg, #f7fafc, #edf2f7);
            border-color: #cbd5e0;
            font-weight: 600;
            color: #4a5568;
            cursor: not-allowed;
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
        .input-field:not(:placeholder-shown) + .input-icon {
            color: #667eea;
        }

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

        .result-section {
            margin-top: 25px;
            animation: fadeInUp 0.6s ease;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .zodiac-display {
            text-align: center;
            margin: 25px 0;
            position: relative;
        }

        .zodiac-emoji {
            font-size: 140px;
            margin-bottom: 15px;
            display: block;
            animation: zodiacBounce 2s infinite;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
        }

        @keyframes zodiacBounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-15px); }
            60% { transform: translateY(-8px); }
        }

        .zodiac-name {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #2d3748, #4a5568);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
            position: relative;
        }

        .zodiac-name::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #667eea, #f093fb);
            border-radius: 2px;
        }

        .zodiac-info {
            background: linear-gradient(135deg, #f7fafc, #edf2f7);
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }

        .zodiac-info h3 {
            font-size: 18px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            gap: 12px;
            margin-top: 15px;
        }

        .info-item {
            text-align: center;
            padding: 12px;
            background: white;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .info-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-color: #cbd5e0;
        }

        .info-value {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
            display: block;
            margin-bottom: 4px;
        }

        .info-label {
            font-size: 12px;
            color: #718096;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .ngu-hanh-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: linear-gradient(135deg, rgba(229, 62, 62, 0.1), rgba(239, 68, 68, 0.1));
            border: 1px solid rgba(229, 62, 62, 0.2);
            border-radius: 20px;
            color: #c53030;
            font-size: 13px;
            font-weight: 500;
            margin-left: 8px;
            transition: all 0.3s ease;
        }

        .ngu-hanh-hỏa { background: linear-gradient(135deg, rgba(229, 62, 62, 0.1), rgba(239, 68, 68, 0.1)); border-color: rgba(229, 62, 62, 0.2); color: #c53030; }
        .ngu-hanh-thủy { background: linear-gradient(135deg, rgba(49, 130, 206, 0.1), rgba(66, 165, 245, 0.1)); border-color: rgba(49, 130, 206, 0.2); color: #2c5282; }
        .ngu-hanh-mộc { background: linear-gradient(135deg, rgba(56, 161, 105, 0.1), rgba(72, 187, 120, 0.1)); border-color: rgba(56, 161, 105, 0.2); color: #22543d; }
        .ngu-hanh-kim { background: linear-gradient(135deg, rgba(214, 158, 46, 0.1), rgba(234, 179, 8, 0.1)); border-color: rgba(214, 158, 46, 0.2); color: #744210; }
        .ngu-hanh-thổ { background: linear-gradient(135deg, rgba(217, 119, 6, 0.1), rgba(234, 88, 12, 0.1)); border-color: rgba(217, 119, 6, 0.2); color: #7b341e; }

        .btn-calculate {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 10px;
        }

        .btn-calculate::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-calculate:hover::before {
            left: 100%;
        }

        .btn-calculate:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
            background: linear-gradient(135deg, #5a67d8, #6b46c1);
        }

        .btn-calculate:active {
            transform: translateY(0);
        }

        /* No result state */
        .no-result {
            text-align: center;
            padding: 40px 20px;
            color: #718096;
        }

        .no-result i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.5;
            display: block;
        }

        @media (max-width: 480px) {
            .container {
                padding: 30px 25px;
                margin: 10px;
            }
            
            .header h1 {
                font-size: 24px;
            }
            
            .zodiac-emoji {
                font-size: 100px;
            }
            
            .info-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
            margin-right: 10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-icon">
                <i class="fas fa-moon"></i>
            </div>
            <h1>Tính Năm Âm Lịch</h1>
            <p>Chuyển đổi năm dương lịch sang năm âm lịch theo lịch vạn niên</p>
        </div>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
            <div class="form-group">
                <label for="nam">
                    <i class="fas fa-calendar-alt"></i>
                    Năm Dương Lịch
                </label>
                <div class="input-wrapper">
                    <input 
                        type="number" 
                        id="nam"
                        name="nam" 
                        class="input-field"
                        placeholder="Nhập năm (ví dụ: 1990)"
                        value="<?php echo $nam ? htmlspecialchars($nam) : ''; ?>"
                        min="1"
                        max="9999"
                        step="1"
                        required
                    >
                    <i class="fas fa-calendar input-icon"></i>
                </div>
                <small style="color: #718096; font-size: 12px; margin-top: 5px; display: block;">
                    <i class="fas fa-info-circle"></i> Nhập năm từ 1 đến 9999
                </small>
            </div>

            <div class="form-group">
                <label for="nam_al">
                    <i class="fas fa-calendar-day"></i>
                    Năm Âm Lịch
                </label>
                <div class="input-wrapper">
                    <input 
                        type="text" 
                        id="nam_al"
                        name="nam_al" 
                        class="input-field readonly"
                        value="<?php echo htmlspecialchars($nam_al); ?>"
                        readonly
                    >
                    <i class="fas fa-moon input-icon"></i>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($hasResult && !$error): ?>
                <div class="result-section">
                    <div class="zodiac-display">
                        <div class="zodiac-emoji"><?php echo $icon_con_giap; ?></div>
                        <div class="zodiac-name"><?php echo $nam_al; ?></div>
                    </div>

                    
                </div>
            <?php endif; ?>

            <button type="submit" class="btn-calculate">
                <i class="fas fa-magic"></i> 
                <?php echo $hasResult ? 'Tính lại' : 'Tính Năm Âm Lịch'; ?>
            </button>
        </form>
    </div>

    <script>
        const yearInput = document.getElementById('nam');
        
        yearInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        yearInput.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });

        yearInput.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });

        window.addEventListener('load', function() {
            yearInput.focus();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && document.activeElement.tagName !== 'INPUT') {
                document.querySelector('.btn-calculate').click();
            }
        });

        <?php if ($hasResult && !$error): ?>
        const zodiacEmoji = document.querySelector('.zodiac-emoji');
        zodiacEmoji.addEventListener('mouseenter', function() {
            this.style.animation = 'zodiacSpin 1s ease-in-out';
        });

        zodiacEmoji.addEventListener('mouseleave', function() {
            this.style.animation = 'zodiacBounce 2s infinite';
        });

        document.querySelectorAll('.info-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.background = 'linear-gradient(135deg, #f7fafc, #edf2f7)';
                this.style.borderColor = '#cbd5e0';
            });

            item.addEventListener('mouseleave', function() {
                this.style.background = 'white';
                this.style.borderColor = '#e2e8f0';
            });
        });
        <?php endif; ?>

        document.querySelector('.btn-calculate').addEventListener('click', function(e) {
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
    </script>

    <style>
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        @keyframes zodiacSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #5a67d8, #6b46c1);
        }
    </style>
</body>
</html>