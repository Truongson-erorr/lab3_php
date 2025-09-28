<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ Bài tập PHP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Animated Background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.2) 0%, transparent 50%);
            z-index: -1;
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(1deg); }
        }

        header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 2rem 0;
            text-align: center;
            position: relative;
        }

        header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1);
            border-radius: 2px;
        }

        .header-content {
            position: relative;
            z-index: 2;
        }

        .header-content h1 {
            font-size: 3rem;
            font-weight: 700;
            color: white;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            margin-bottom: 0.5rem;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-content p {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 300;
            font-size: 1.1rem;
        }

        nav {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 1rem 0;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .nav-item {
            position: relative;
            overflow: hidden;
        }

        nav a {
            color: white;
            text-decoration: none;
            padding: 12px 24px;
            font-weight: 500;
            font-size: 1rem;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            display: flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        nav a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        nav a:hover::before {
            left: 100%;
        }

        nav a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            border-color: rgba(255, 255, 255, 0.4);
        }

        nav a i {
            font-size: 0.9rem;
            transition: transform 0.3s ease;
        }

        nav a:hover i {
            transform: scale(1.2);
        }

        .container {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            padding: 0 2rem;
        }

        .section-header {
            grid-column: 1 / -1;
            text-align: center;
            margin-bottom: 2rem;
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        .section-header h2 {
            font-size: 2.5rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 1rem;
            position: relative;
        }

        .section-header h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4);
            border-radius: 2px;
        }

        .section-header p {
            color: #7f8c8d;
            font-size: 1.1rem;
            font-weight: 300;
        }

        .exercise-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            grid-column: 1 / -1;
        }

        .exercise-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .exercise-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1);
        }

        .exercise-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.15);
            background: rgba(255, 255, 255, 1);
        }

        .exercise-card:nth-child(1)::before { background: linear-gradient(90deg, #ff6b6b, #ee5a24); }
        .exercise-card:nth-child(2)::before { background: linear-gradient(90deg, #4ecdc4, #44a08d); }
        .exercise-card:nth-child(3)::before { background: linear-gradient(90deg, #45b7d1, #96ceb4); }
        .exercise-card:nth-child(4)::before { background: linear-gradient(90deg, #f093fb, #f5576c); }
        .exercise-card:nth-child(5)::before { background: linear-gradient(90deg, #4facfe, #00f2fe); }

        .exercise-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 50%;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 1rem;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .exercise-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .exercise-title i {
            color: #667eea;
            font-size: 1.3rem;
        }

        .exercise-description {
            color: #7f8c8d;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .exercise-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            margin-top: 1rem;
            padding: 8px 16px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 25px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .exercise-link:hover {
            background: rgba(102, 126, 234, 0.2);
            transform: translateX(5px);
            border-color: #667eea;
        }

        .exercise-link i {
            transition: transform 0.3s ease;
        }

        .exercise-link:hover i {
            transform: translateX(3px);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .exercise-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .header-content h1 {
                font-size: 2.2rem;
            }

            nav {
                flex-direction: column;
                align-items: center;
                gap: 0.5rem;
            }

            nav a {
                min-width: 200px;
                justify-content: center;
            }

            .container {
                margin: 2rem 1rem;
                padding: 0 1rem;
                grid-template-columns: 1fr;
            }

            .exercise-grid {
                grid-template-columns: 1fr;
            }

            .section-header {
                padding: 1.5rem;
            }

            .section-header h2 {
                font-size: 2rem;
            }

            .exercise-card {
                padding: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .header-content h1 {
                font-size: 1.8rem;
            }

            .section-header h2 {
                font-size: 1.7rem;
            }

            .exercise-card {
                padding: 1.25rem;
            }
        }

        /* Loading Animation */
        .exercise-card {
            animation: slideInUp 0.6s ease-out forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        .exercise-card:nth-child(1) { animation-delay: 0.1s; }
        .exercise-card:nth-child(2) { animation-delay: 0.2s; }
        .exercise-card:nth-child(3) { animation-delay: 0.3s; }
        .exercise-card:nth-child(4) { animation-delay: 0.4s; }
        .exercise-card:nth-child(5) { animation-delay: 0.5s; }

        @keyframes slideInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Scroll Indicator */
        .scroll-indicator {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 4px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4);
            z-index: 1000;
            transition: width 0.3s ease;
        }
    </style>
</head>
<body>
    <div class="scroll-indicator" id="scrollIndicator"></div>
    <nav>
        <div class="nav-item">
            <a href="cau1.php">
                <i class="fas fa-calculator"></i>
                Câu 1
            </a>
        </div>
        <div class="nav-item">
            <a href="cau2.php">
                <i class="fas fa-calendar-alt"></i>
                Câu 2
            </a>
        </div>
        <div class="nav-item">
            <a href="cau3.php">
                <i class="fas fa-dragon"></i>
                Câu 3
            </a>
        </div>
        <div class="nav-item">
            <a href="cau4.php">
                <i class="fas fa-shopping-cart"></i>
                Câu 4
            </a>
        </div>
        <div class="nav-item">
            <a href="cau5.php">
                <i class="fas fa-dice"></i>
                Câu 5
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="section-header">
            <h2><i class="fas fa-list-ul"></i> Danh sách Bài tập</h2>
            <p>Chọn bài tập để bắt đầu học tập và thực hành - Cao Niên Trường Sơn - lab3</p>
        </div>

        <div class="exercise-grid">
            <div class="exercise-card">
                <div class="exercise-number">1</div>
                <div class="exercise-title">
                    <i class="fas fa-plus-circle"></i>
                    Tính tổng dãy số
                </div>
                <div class="exercise-description">
                    Nhập và tính tổng dãy số bằng mảng một chiều. Thực hành xử lý mảng và các phép toán cơ bản trong PHP.
                </div>
                <a href="cau1.php" class="exercise-link">
                    <span>Bắt đầu</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="exercise-card">
                <div class="exercise-number">2</div>
                <div class="exercise-title">
                    <i class="fas fa-calendar-check"></i>
                    Năm nhuận
                </div>
                <div class="exercise-description">
                    Tìm các năm nhuận từ năm 2000 đến năm nhập vào sử dụng mảng và vòng lặp foreach. Học về logic điều kiện.
                </div>
                <a href="cau2.php" class="exercise-link">
                    <span>Bắt đầu</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="exercise-card">
                <div class="exercise-number">3</div>
                <div class="exercise-title">
                    <i class="fas fa-moon"></i>
                    Lịch âm
                </div>
                <div class="exercise-description">
                    Tính năm âm lịch, hiển thị Can Chi và hình ảnh con giáp tương ứng. Thực hành xử lý ngày tháng phức tạp.
                </div>
                <a href="cau3.php" class="exercise-link">
                    <span>Bắt đầu</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="exercise-card">
                <div class="exercise-number">4</div>
                <div class="exercise-title">
                    <i class="fas fa-flower-tulip"></i>
                    Mua hoa
                </div>
                <div class="exercise-description">
                    Mua hoa, thêm hoa vào giỏ hàng, kiểm tra trùng lặp trong giỏ. Học về xử lý session và mảng liên kết.
                </div>
                <a href="cau4.php" class="exercise-link">
                    <span>Bắt đầu</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="exercise-card">
                <div class="exercise-number">5</div>
                <div class="exercise-title">
                    <i class="fas fa-random"></i>
                    Mảng ngẫu nhiên
                </div>
                <div class="exercise-description">
                    Phát sinh mảng ngẫu nhiên (10–20 phần tử), tính tổng, tìm GTLN, GTNN. Thực hành các hàm mảng nâng cao.
                </div>
                <a href="cau5.php" class="exercise-link">
                    <span>Bắt đầu</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <script>
        // Scroll indicator
        window.addEventListener('scroll', () => {
            const scrollTop = window.scrollY;
            const docHeight = document.body.offsetHeight - window.innerHeight;
            const scrollPercent = scrollTop / docHeight;
            document.getElementById('scrollIndicator').style.width = scrollPercent * 100 + '%';
        });

        // Smooth scroll for nav links
        document.querySelectorAll('nav a').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const href = link.getAttribute('href');
                if (href && href !== '#') {
                    window.location.href = href;
                }
            });
        });

        // Add ripple effect to cards
        document.querySelectorAll('.exercise-card').forEach(card => {
            card.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.cssText = `
                    position: absolute;
                    width: ${size}px;
                    height: ${size}px;
                    left: ${x}px;
                    top: ${y}px;
                    background: radial-gradient(circle, rgba(102, 126, 234, 0.3) 0%, transparent 70%);
                    border-radius: 50%;
                    transform: scale(0);
                    animation: ripple 0.6s ease-out;
                    pointer-events: none;
                `;
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Add CSS for ripple animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(2);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>