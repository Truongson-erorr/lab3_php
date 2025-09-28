<?php
function nam_nhuan($nam) {
    if ($nam % 400 == 0 || ($nam % 4 == 0 && $nam % 100 != 0)) {
        return true;
    }
    return false;
}

$nam = "";
$ketqua = "";
$ds_nam = [];
$hasResult = false;
$error = "";
$totalYears = 0;
$leapYearCount = 0;
$leapYearPercentage = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["nam"])) {
        $nam_input = trim($_POST["nam"]);
        
        if (empty($nam_input)) {
            $error = "Vui lòng nhập năm!";
        } elseif (!is_numeric($nam_input)) {
            $error = "Vui lòng nhập một năm hợp lệ (số nguyên)!";
        } else {
            $nam = (int) $nam_input;
            
            if ($nam < 1 || $nam > 10000) {
                $error = "Năm phải nằm trong khoảng từ 1 đến 10000!";
            } else {
                $ds_nam = [];

                if ($nam >= 2000) {
                    foreach (range(2000, $nam) as $year) {
                        if (nam_nhuan($year)) {
                            $ds_nam[] = $year;
                        }
                    }
                } else { 
                    foreach (range($nam, 2000) as $year) {
                        if (nam_nhuan($year)) {
                            $ds_nam[] = $year;
                        }
                    }
                }

                if (!empty($ds_nam)) {
                    $ketqua = implode(", ", $ds_nam) . " là năm nhuận.";
                    $hasResult = true;
                } else {
                    $ketqua = "Không có năm nhuận trong khoảng đã chọn.";
                    $hasResult = true;
                }
                
                $totalYears = $nam >= 2000 ? ($nam - 2000 + 1) : (2000 - $nam + 1);
                $leapYearCount = count($ds_nam);
                $leapYearPercentage = $totalYears > 0 ? round(($leapYearCount / $totalYears) * 100, 1) : 0;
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
    <title>Tìm Năm Nh nhuận - Calendar Pro</title>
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
                radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.2) 0%, transparent 50%);
            animation: calendarFloat 15s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes calendarFloat {
            0%, 100% { transform: scale(1) rotate(0deg); opacity: 0.8; }
            50% { transform: scale(1.05) rotate(1deg); opacity: 1; }
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(255, 255, 255, 0.1);
            width: 100%;
            max-width: 500px;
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
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            animation: calendarPulse 2s infinite;
            position: relative;
        }

        .header-icon::after {
            content: '';
            position: absolute;
            top: -5px;
            right: -5px;
            width: 20px;
            height: 20px;
            background: linear-gradient(135deg, #f093fb, #f5576c);
            border-radius: 50%;
            animation: blink 2s infinite;
        }

        @keyframes calendarPulse {
            0%, 100% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.08) rotate(180deg); }
        }

        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0; }
        }

        .header-icon i {
            font-size: 28px;
            color: white;
            z-index: 1;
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

        .result-section {
            margin-top: 25px;
            animation: fadeInUp 0.5s ease;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .result-group {
            background: linear-gradient(135deg, #f0fff4, #c6f6d5);
            border: 2px solid #9ae6b4;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(72, 187, 120, 0.15);
        }

        .result-group::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #48bb78, #38a169, #2f855a);
        }

        .result-title {
            font-size: 18px;
            font-weight: 600;
            color: #22543d;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .result-list {
            background: white;
            border-radius: 12px;
            padding: 15px;
            border: 1px solid #c6f6d5;
            max-height: 200px;
            overflow-y: auto;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            line-height: 1.6;
            color: #2d3748;
        }

        .result-list::-webkit-scrollbar {
            width: 6px;
        }

        .result-list::-webkit-scrollbar-track {
            background: #f0fff4;
            border-radius: 3px;
        }

        .result-list::-webkit-scrollbar-thumb {
            background: #9ae6b4;
            border-radius: 3px;
        }

        .result-list::-webkit-scrollbar-thumb:hover {
            background: #68d391;
        }

        /* Stats cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px 15px;
            text-align: center;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
            border-color: #667eea;
        }

        .stat-icon {
            font-size: 24px;
            margin-bottom: 8px;
            display: block;
        }

        .stat-card.leap .stat-icon { color: #48bb78; }
        .stat-card.total .stat-icon { color: #ed8936; }
        .stat-card.percent .stat-icon { color: #9f7aea; }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 12px;
            color: #718096;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Button */
        .btn-find {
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

        .btn-find::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-find:hover::before {
            left: 100%;
        }

        .btn-find:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
            background: linear-gradient(135deg, #5a67d8, #6b46c1);
        }

        .btn-find:active {
            transform: translateY(0);
        }

        .no-result {
            text-align: center;
            padding: 30px 20px;
            color: #718096;
        }

        .no-result i {
            font-size: 48px;
            margin-bottom: 15px;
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
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .result-list {
                max-height: 150px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <h1>Tìm Năm Nh nhuận</h1>
            <p>Nhập năm để tìm tất cả năm nhuận từ năm đó đến năm 2000</p>
        </div>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
            <div class="form-group">
                <label for="nam">
                    <i class="fas fa-calendar"></i>
                    Năm cần tìm
                </label>
                <div class="input-wrapper">
                    <input 
                        type="number" 
                        id="nam"
                        name="nam" 
                        class="input-field"
                        placeholder="Nhập năm (ví dụ: 1995 hoặc 2010)"
                        value="<?php echo $nam ? htmlspecialchars($nam) : ''; ?>"
                        min="1"
                        max="10000"
                        step="1"
                        required
                    >
                    <i class="fas fa-calendar input-icon"></i>
                </div>
                <small style="color: #718096; font-size: 12px; margin-top: 5px; display: block;">
                    <i class="fas fa-info-circle"></i> 
                    Năm < 2000: Tìm từ năm đó đến 2000 | Năm ≥ 2000: Tìm từ 2000 đến năm đó
                </small>
            </div>

            <?php if ($error): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($hasResult && !$error): ?>
                <div class="result-section">
                    <?php if (!empty($ds_nam)): ?>
                        <div class="result-group">
                            <div class="result-title">
                                <i class="fas fa-check-circle" style="color: #48bb78;"></i>
                                <?php echo $leapYearCount; ?> năm nhuận được tìm thấy:
                            </div>
                            <div class="result-list">
                                <?php echo htmlspecialchars($ketqua); ?>
                            </div>
                        </div>

                        
                    <?php else: ?>
                        <div class="no-result">
                            <i class="fas fa-calendar-times"></i>
                            <h3 style="color: #2d3748; margin-bottom: 10px;">Không tìm thấy năm nhuận</h3>
                            <p>Không có năm nhuận nào trong khoảng thời gian đã chọn.</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <button type="submit" class="btn-find">
                <i class="fas fa-search"></i> 
                <?php echo $hasResult ? 'Tìm lại' : 'Tìm Năm Nh nhuận'; ?>
            </button>
        </form>
    </div>

    <script>
        const input = document.getElementById('nam');
        
        input.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });

        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });

        window.addEventListener('load', function() {
            input.focus();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && document.activeElement.tagName !== 'INPUT') {
                document.querySelector('.btn-find').click();
            }
        });

        document.querySelector('.btn-find').addEventListener('click', function(e) {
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
    </style>
</body>
</html>