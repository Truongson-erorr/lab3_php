<?php
// Các hàm xử lý
function tao_mang($n) {
    $arr = [];
    for ($i = 0; $i < $n; $i++) {
        $arr[] = rand(10, 20); // Giá trị từ 10 đến 20
    }
    return $arr;
}

function xuat_mang($arr) {
    return implode(", ", $arr);
}

function tinh_tong($arr) {
    $tong = 0;
    foreach ($arr as $value) {
        $tong += $value;
    }
    return $tong;
}

function tim_max($arr) {
    $max = $arr[0];
    foreach ($arr as $value) {
        if ($value > $max) $max = $value;
    }
    return $max;
}

function tim_min($arr) {
    $min = $arr[0];
    foreach ($arr as $value) {
        if ($value < $min) $min = $value;
    }
    return $min;
}

function tinh_trung_binh($arr) {
    return count($arr) > 0 ? round(tinh_tong($arr) / count($arr), 2) : 0;
}

function dem_tan_suat($arr, $value) {
    $count = 0;
    foreach ($arr as $item) {
        if ($item == $value) $count++;
    }
    return $count;
}

// Xử lý khi submit
$n = "";
$mang_kq = "";
$tong = $max = $min = $trung_binh = "";
$hasResult = false;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["n"])) {
        $n_input = trim($_POST["n"]);
        
        // Validation
        if (empty($n_input)) {
            $error = "Vui lòng nhập số phần tử!";
        } elseif (!is_numeric($n_input)) {
            $error = "Số phần tử phải là một số hợp lệ!";
        } else {
            $n = intval($n_input);
            if ($n > 0 && $n <= 50) { // Giới hạn tối đa 50 để tránh lag
                $mang = tao_mang($n);
                $mang_kq = xuat_mang($mang);
                $tong = tinh_tong($mang);
                $max = tim_max($mang);
                $min = tim_min($mang);
                $trung_binh = tinh_trung_binh($mang);
                $hasResult = true;
            } else {
                $error = "Số phần tử phải từ 1 đến 50!";
            }
        }
    }
}

// Thống kê tần suất nếu có kết quả
$tan_suat = [];
if ($hasResult) {
    for ($i = 10; $i <= 20; $i++) {
        $tan_suat[$i] = dem_tan_suat($mang, $i);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phát Sinh Mảng - Array Generator Pro</title>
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

        /* Animated matrix background */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(120, 119, 198, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(255, 119, 198, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(120, 219, 255, 0.1) 0%, transparent 50%);
            animation: matrixFloat 20s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes matrixFloat {
            0%, 100% { transform: rotate(0deg) scale(1); opacity: 0.7; }
            33% { transform: rotate(120deg) scale(1.1); opacity: 1; }
            66% { transform: rotate(240deg) scale(0.9); opacity: 0.8; }
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(102, 126, 234, 0.2), 0 0 0 1px rgba(255, 255, 255, 0.1);
            width: 100%;
            max-width: 600px;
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
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.3);
            animation: matrixPulse 2s infinite;
            position: relative;
        }

        .header-icon::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 20px;
            /* THEME GRADIENT TÍM shine */
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
            transform: rotate(45deg);
            animation: shine 3s infinite;
        }

        @keyframes matrixPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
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
            /* THEME GRADIENT TÍM */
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
        }

        .input-field::placeholder {
            color: #a0aec0;
        }

        .input-field:focus {
            outline: none;
            /* THEME GRADIENT TÍM */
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
            /* THEME GRADIENT TÍM */
            color: #667eea;
        }

        /* Error message */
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

        /* Results section */
        .results-section {
            margin-top: 25px;
            animation: fadeInUp 0.6s ease;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .result-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .result-card {
            background: linear-gradient(135deg, #f0f8ff, #e6f3ff);
            border: 2px solid #bee3f8;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .result-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            /* THEME GRADIENT TÍM */
            background: linear-gradient(90deg, #667eea, #764ba2);
        }

        .result-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
            border-color: #667eea;
        }

        .result-icon {
            font-size: 24px;
            margin-bottom: 10px;
            display: block;
        }

        .result-card.max .result-icon { color: #48bb78; }
        .result-card.min .result-icon { color: #ed8936; }
        .result-card.sum .result-icon { color: #9f7aea; }
        .result-card.avg .result-icon { color: #667eea; }
        .result-card.array .result-icon { color: #764ba2; }

        .result-value {
            font-size: 24px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 5px;
        }

        .result-label {
            font-size: 12px;
            color: #718096;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Array display */
        .array-display {
            background: linear-gradient(135deg, #f7fafc, #edf2f7);
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }

        .array-display::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            /* THEME GRADIENT TÍM */
            background: linear-gradient(90deg, #f093fb, #9f7aea);
        }

        .array-title {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .array-content {
            background: white;
            border-radius: 12px;
            padding: 15px;
            border: 1px solid #e2e8f0;
            max-height: 120px;
            overflow-y: auto;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            line-height: 1.6;
            color: #2d3748;
            text-align: center;
        }

        .array-content::-webkit-scrollbar {
            width: 6px;
        }

        .array-content::-webkit-scrollbar-track {
            background: #f7fafc;
            border-radius: 3px;
        }

        .array-content::-webkit-scrollbar-thumb {
            /* THEME GRADIENT TÍM */
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 3px;
        }

        .array-content::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #5a67d8, #6b46c1);
        }

        /* Frequency chart */
        .frequency-chart {
            background: linear-gradient(135deg, #f8f9ff, #f0f2ff);
            border: 2px solid #e6e8f0;
            border-radius: 16px;
            padding: 20px;
            margin-top: 20px;
        }

        .chart-title {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .frequency-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
            gap: 8px;
        }

        .freq-item {
            text-align: center;
            padding: 8px;
            background: white;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .freq-item:hover {
            transform: translateY(-2px);
            border-color: #667eea;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.1);
        }

        .freq-value {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
        }

        .freq-label {
            font-size: 11px;
            color: #718096;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Button */
        .btn-generate {
            width: 100%;
            padding: 16px;
            /* THEME GRADIENT TÍM */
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
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-generate::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-generate:hover::before {
            left: 100%;
        }

        .btn-generate:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
            /* THEME GRADIENT TÍM darker */
            background: linear-gradient(135deg, #5a67d8, #6b46c1);
        }

        .btn-generate:active {
            transform: translateY(0);
        }

        /* Note */
        .note {
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            border: 1px solid #ffeaa7;
            border-radius: 12px;
            padding: 12px 16px;
            margin-top: 15px;
            font-size: 13px;
            color: #856404;
            text-align: center;
            font-weight: 500;
        }

        .note i {
            color: #f39c12;
            margin-right: 8px;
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

        /* Responsive */
        @media (max-width: 480px) {
            .container {
                padding: 30px 25px;
                margin: 10px;
            }
            
            .header h1 {
                font-size: 24px;
            }
            
            .result-grid {
                grid-template-columns: 1fr;
            }
            
            .frequency-grid {
                grid-template-columns: repeat(5, 1fr);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-icon">
                <i class="fas fa-th-list"></i>
            </div>
            <h1>Phát Sinh Mảng</h1>
            <p>Tạo mảng ngẫu nhiên và tính toán thống kê chi tiết</p>
        </div>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
            <div class="form-group">
                <label for="n">
                    <i class="fas fa-hashtag"></i>
                    Số Phần Tử
                </label>
                <div class="input-wrapper">
                    <input 
                        type="number" 
                        id="n"
                        name="n" 
                        class="input-field"
                        placeholder="Nhập số phần tử (1-50)"
                        value="<?php echo $n ? htmlspecialchars($n) : ''; ?>"
                        min="1"
                        max="50"
                        step="1"
                        required
                    >
                    <i class="fas fa-sort-numeric-up input-icon"></i>
                </div>
                <small style="color: #718096; font-size: 12px; margin-top: 5px; display: block;">
                    <i class="fas fa-info-circle"></i> Giá trị từ 10 đến 20, tối đa 50 phần tử
                </small>
            </div>

            <?php if ($error): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($hasResult): ?>
                <div class="results-section">
                    <div class="array-display">
                        <div class="array-title">
                            <i class="fas fa-list" style="color: #764ba2;"></i>
                            Mảng được tạo (<?php echo $n; ?> phần tử)
                        </div>
                        <div class="array-content"><?php echo htmlspecialchars($mang_kq); ?></div>
                    </div>

                    <div class="result-grid">
                        <div class="result-card max">
                            <i class="fas fa-arrow-up result-icon"></i>
                            <div class="result-value"><?php echo $max; ?></div>
                            <div class="result-label">GT lớn nhất</div>
                        </div>
                        <div class="result-card min">
                            <i class="fas fa-arrow-down result-icon"></i>
                            <div class="result-value"><?php echo $min; ?></div>
                            <div class="result-label">GT nhỏ nhất</div>
                        </div>
                        <div class="result-card sum">
                            <i class="fas fa-plus result-icon"></i>
                            <div class="result-value"><?php echo number_format($tong); ?></div>
                            <div class="result-label">Tổng</div>
                        </div>
                        <div class="result-card avg">
                            <i class="fas fa-calculator result-icon"></i>
                            <div class="result-value"><?php echo $trung_binh; ?></div>
                            <div class="result-label">Trung bình</div>
                        </div>
                    </div>

                    
                </div>
            <?php else: ?>
                <div class="no-result">
                    <i class="fas fa-list"></i>
                    <h3 style="color: #2d3748; margin-bottom: 10px;">Chưa có kết quả</h3>
                    <p>Nhập số phần tử và nhấn "Phát sinh" để tạo mảng ngẫu nhiên</p>
                </div>
            <?php endif; ?>

            <button type="submit" class="btn-generate">
                <i class="fas fa-magic"></i> 
                <?php echo $hasResult ? 'Tạo mảng mới' : 'Phát Sinh Mảng'; ?>
            </button>

            <div class="note">
                <i class="fas fa-info-circle"></i>
                Các phần tử trong mảng sẽ có giá trị ngẫu nhiên từ 10 đến 20
            </div>
        </form>
    </div>

    <script>
        // Input validation
        const nInput = document.getElementById('n');
        
        nInput.addEventListener('input', function(e) {
            // Chỉ cho phép số
            this.value = this.value.replace(/[^0-9]/g, '');
            
            // Giới hạn độ dài
            if (this.value.length > 2) {
                this.value = this.value.slice(0, 2);
            }
        });

        // Focus effect
        nInput.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });

        nInput.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });

        // Auto-focus khi load trang
        window.addEventListener('load', function() {
            nInput.focus();
        });

        // Keyboard shortcut
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && document.activeElement.tagName === 'INPUT') {
                document.querySelector('.btn-generate').click();
            }
        });

        // Result cards hover effect
        <?php if ($hasResult): ?>
        document.querySelectorAll('.result-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.background = 'linear-gradient(135deg, #f0fff4, #c6f6d5)';
                this.style.borderColor = '#9ae6b4';
            });

            card.addEventListener('mouseleave', function() {
                this.style.background = 'linear-gradient(135deg, #f0f8ff, #e6f3ff)';
                this.style.borderColor = '#bee3f8';
            });
        });

        // Frequency items animation
        document.querySelectorAll('.freq-item').forEach((item, index) => {
            item.style.animationDelay = `${index * 0.1}s`;
            item.style.animation = 'fadeInUp 0.6s ease forwards';
        });
        <?php endif; ?>

        // Ripple effect cho button
        document.querySelector('.btn-generate').addEventListener('click', function(e) {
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

        // Auto-scroll array content
        <?php if ($hasResult): ?>
        const arrayContent = document.querySelector('.array-content');
        if (arrayContent.scrollHeight > arrayContent.clientHeight) {
            arrayContent.scrollTop = arrayContent.scrollHeight;
        }
        <?php endif; ?>
    </script>

    <style>
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    </style>
</body>
</html>