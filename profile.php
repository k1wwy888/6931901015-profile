
<<<<<<< HEAD
// i kiw i mham
=======
// i love nong Q
>>>>>>> 857fce5ec1256aa3e4328e5ed41afe6bfbb1269d
<?php
/**
 * Developer Portfolio - Methawin Sawangsin
 * Tailored for modern dark-themed aesthetic with integrated responsive components.
 */

// Sample project data reflecting web development & technical projects
$projects = [
    [
        "title" => "Mochi Khao Lam Innovation",
        "description" => "A research and food innovation project merging traditional Thai bamboo sticky rice flavors with Japanese mochi textures, standardizing temperature control and shelf-life metrics.",
        "tags" => ["Research", "Product Design", "Documentation"],
        "icon" => "🍃"
    ],
    [
        "title" => "Vehicle Inventory Analytics Dashboard",
        "description" => "A functional data analytics platform built to track vehicle stocks by brand, incorporating Chart.js for real-time visual distributions and SQL backend queries.",
        "tags" => ["PHP", "SQL", "Chart.js", "Analytics"],
        "icon" => "📊"
    ],
    [
        "title" => "iOS System Recovery & Automation",
        "description" => "Technical firmware restoration pipelines utilizing advanced DFU modes and scripting tools to automate error resolution codes -75 and 9 on modern hardware.",
        "tags" => ["Firmware", "Troubleshooting", "Scripts"],
        "icon" => "🔧"
    ]
];

$skills = [
    "Technical" => ["PHP", "SQL / MySQL", "HTML5 & CSS3", "JavaScript", "Chart.js Data Visualization", "Git / GitHub"],
    "Lifestyle & Strengths" => ["System Troubleshooting", "Rapid Learning & Exploration", "Deep Focus (Sleep-Deprived Coding)", "Creative Cuisine Innovation"]
];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Methawin | Developer Portfolio</title>
    <style>
        :root {
            --bg-color: #0b0f19;
            --card-bg: #131a2c;
            --accent-color: #00ffcc;
            --accent-glow: rgba(0, 255, 204, 0.4);
            --text-primary: #f3f4f6;
            --text-secondary: #9ca3af;
            --border-color: #1e293b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-primary);
            line-height: 1.6;
            padding: 0;
            overflow-x: hidden;
        }

        /* Container Layout */
        .container {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 100px 20px 60px 20px;
            background: linear-gradient(180deg, rgba(19, 26, 44, 0.5) 0%, rgba(11, 15, 25, 1) 100%);
            border-bottom: 1px solid var(--border-color);
            position: relative;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 10%;
            left: 50%;
            transform: translateX(-50%);
            width: 300px;
            height: 300px;
            background: var(--accent-glow);
            filter: blur(120px);
            border-radius: 50%;
            z-index: -1;
        }

        .avatar-glow {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-color), #0077ff);
            margin: 0 auto 20px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            box-shadow: 0 0 25px var(--accent-glow);
        }

        .hero h1 {
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 10px;
            letter-spacing: -0.5px;
        }

        .hero h1 span {
            color: var(--accent-color);
            text-shadow: 0 0 10px var(--accent-glow);
        }

        .subtitle {
            font-size: 1.2rem;
            color: var(--text-secondary);
            margin-bottom: 15px;
        }

        .tagline {
            display: inline-block;
            background-color: rgba(0, 255, 204, 0.1);
            border: 1px solid rgba(0, 255, 204, 0.3);
            color: var(--accent-color);
            padding: 6px 16px;
            border-radius: 30px;
            font-size: 0.95rem;
            font-style: italic;
            margin-bottom: 30px;
        }

        /* Section Global Styling */
        section {
            padding: 60px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .section-title {
            font-size: 1.8rem;
            margin-bottom: 35px;
            position: relative;
            display: inline-block;
            color: var(--text-primary);
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 40px;
            height: 3px;
            background-color: var(--accent-color);
            box-shadow: 0 0 8px var(--accent-color);
        }

        /* Core Features Grid Alternative for Perfect CSS without heavy Flex dependency bugs */
        .grid-layout {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        .card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 25px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: var(--accent-color);
            box-shadow: 0 10px 20px rgba(0, 255, 204, 0.05);
        }

        .card-icon {
            font-size: 2rem;
            margin-bottom: 15px;
        }

        .card h3 {
            font-size: 1.3rem;
            margin-bottom: 12px;
            color: var(--text-primary);
        }

        .card p {
            color: var(--text-secondary);
            font-size: 0.95rem;
            margin-bottom: 20px;
        }

        .tags-container {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .tag {
            background-color: rgba(255, 255, 255, 0.05);
            color: var(--text-secondary);
            font-size: 0.8rem;
            padding: 4px 10px;
            border-radius: 4px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Skills Layout */
        .skills-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        @media (max-width: 768px) {
            .skills-section {
                grid-template-columns: 1fr;
            }
            .hero h1 {
                font-size: 2.2rem;
            }
        }

        .skill-group h4 {
            color: var(--accent-color);
            margin-bottom: 15px;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .skill-list {
            list-style: none;
        }

        .skill-item {
            background-color: var(--card-bg);
            border-left: 3px solid var(--accent-color);
            padding: 12px 18px;
            margin-bottom: 10px;
            border-radius: 0 8px 8px 0;
            font-size: 0.95rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Contact Details */
        .contact-wrapper {
            background: linear-gradient(135deg, var(--card-bg) 0%, #17223b 100%);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 40px;
            text-align: center;
            max-width: 700px;
            margin: 0 auto;
        }

        .contact-info {
            margin: 25px 0;
        }

        .contact-item {
            margin: 15px 0;
            font-size: 1.1rem;
        }

        .contact-item a {
            color: var(--accent-color);
            text-decoration: none;
            font-weight: 600;
            transition: opacity 0.2s;
        }

        .contact-item a:hover {
            text-decoration: underline;
            opacity: 0.8;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <!-- Hero Section -->
    header class="hero">
        <div class="avatar-glow">👨‍💻</div>
        <h1>สวัสดีครับ ผมชื่อ <span><?php echo $projects ? "นายเมธวิน สว่างศิลป์" : "Methawin"; ?></span></h1>
        <p class="subtitle">วิทยาลัยอาชีวศึกษาชลบุรี • สาขาวิชาเทคโนโลยีสารสนเทศ</p>
        <div class="tagline">"ไม่มีแว่นโลกคงเบลอ ไม่มีเธอ retrospect"</div>
    </header>

    <div class="container">
        
        <!-- About / Lifestyle Section -->
        <section id="about">
            <h2 class="section-title">Lifestyle & Core</h2>
            <div class="grid-layout" style="grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));">
                <div class="card" style="text-align: center;">
                    <div class="card-icon">🍲</div>
                    <h3>กิน (Eat)</h3>
                    <p>เติมพลังงานขับเคลื่อนไอเดียและการพัฒนาสิ่งใหม่ๆ ผสมผสานศาสตร์การค้นหาและทดลองรสชาติที่ลงตัว</p>
                </div>
                <div class="card" style="text-align: center;">
                    <div class="card-icon">💤</div>
                    <h3>นอน (Sleep)</h3>
                    <p>การพักผ่อนเพื่อรีเซ็ตสมอง เตรียมพร้อมสำหรับการลุยเขียนโค้ดและแก้บั๊กในวันถัดไป</p>
                </div>
            </div>
        </section>

        <!-- Projects Section -->
        <section id="projects">
            <h2 class="section-title">Featured Projects</h2>
            <div class="grid-layout">
                <?php foreach($projects as $project): ?>
                <div class="card">
                    <div class="card-icon"><?php echo $project['icon']; ?></div>
                    <h3><?php echo $project['title']; ?></h3>
                    <p><?php echo $project['description']; ?></p>
                    <div class="tags-container">
                        <?php foreach($project['tags'] as $tag): ?>
                        <span class="tag"><?php echo $tag; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Skills Section -->
        <section id="skills">
            <h2 class="section-title">Skills & Expertise</h2>
            <div class="skills-section">
                <?php foreach($skills as $category => $items): ?>
                <div class="skill-group">
                    <h4><?php echo $category; ?></h4>
                    <ul class="skill-list">
                        <?php foreach($items as $item): ?>
                        <li class="skill-item">
                            <span><?php echo $item; ?></span>
                            <span style="color: var(--accent-color);">✓</span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" style="border-bottom: none;">
            <div class="contact-wrapper">
                <h2 style="font-size: 2rem; margin-bottom: 10px;">Let's Connect</h2>
                <p style="color: var(--text-secondary);">สนใจร่วมงาน พัฒนาโปรเจกต์ หรือพูดคุยแลกเปลี่ยนความคิดเห็น ติดต่อได้ทันทีครับ</p>
                
                <div class="contact-info">
                    <div class="contact-item">
                        <span>📧 Email: </span>
                        <a href="mailto:Qsawangsin12@gmail.com">Qsawangsin12@gmail.com</a>
                    </div>
                    <div class="contact-item">
                        <span>📞 Phone: </span>
                        <a href="tel:0643077071">064-307-7071</a>
                    </div>
                </div>
            </div>
        </section>

    </div>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Methawin Sawangsin. All Rights Reserved. Built with PHP & Passion.</p>
    </footer>

</body>
</html>
