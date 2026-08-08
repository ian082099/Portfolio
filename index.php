<?php 
include('includes/header.php'); 
// Assuming $name is defined in your header or a config file
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | <?php echo $name; ?></title>
    <style>
        /* 1. Logic Grid Background (Computer Science Aesthetic) */
        body {
          background-image: 
    linear-gradient(90deg, rgba(56, 189, 248, 0.05) 1px, transparent 1px),
    linear-gradient(0deg, rgba(56, 189, 248, 0.05) 1px, transparent 1px);
background-size: 40px 40px;
background-color: #050b14;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            margin: 0;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* 2. Hero Section Refinement */
        header {
            text-align: center;
            padding: 100px 0 60px;
            animation: fadeIn 1s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

      h1 {
    font-size: 3.5rem;
    color:#e2e8f0;
    margin-bottom: 40px;
    font-weight: 800;
}


/* Highlight the word 'Logic' or 'Code' with your signature blue */
.highlight {
    color: #fdfbf7;
    font-family: 'Courier New', Courier, monospace; /* Makes it look like code */
}

        .hero-desc {
            font-size: 1.2rem;
            color: #e2e8f0;
            max-width: 650px;
            margin: 0 auto 40px;
            line-height: 1.6;
        }

        /* 3. Button Styling */
        .btn-group {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .btn {
            padding: 14px 28px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: #3498db;
            color: white;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }

        .btn-secondary {
            background: #2c3e50;
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        /* 4. Tech Stack Badges */
        .tech-section {
            text-align: center;
            margin: 80px 0;
        }

        .tech-badge {
            display: inline-block;
            background: #fff;
            border: 1px solid #e2e8f0;
            padding: 10px 20px;
            margin: 5px;
            border-radius: 4px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.9rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }

        /* 5. Feature Cards */
        .what-i-do {
            background: #fff;
            padding: 50px;
            border-radius: 4px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border-top: 4px solid #3498db;
            margin-bottom: 80px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 100px;
        }

        .stat-item h4 {
            color: #e2e8f0;
            font-size: 2.5rem;
            margin: 0;
        }

        .stat-item p {
            color: #64748b;
            font-weight: 600;
            margin-top: 5px;
        }

        footer {
            text-align: center;
            padding: 60px 0;
            border-top: 1px solid #e2e8f0;
            color: #94a3b8;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>Turning Complex Logic into Simple Solutions</h1>
        <p class="hero-desc">
            Hi, I'm <strong style ="color:#3498db;"><?php echo $name; ?></strong>. 
            Computer Science Fresh graduate from Pamantasan ng Lungsod ng Muntinlupa, specializing in full-stack development, backend systems, and database management.
        </p>
        <div class="btn-group">
            <a href="portfolio.php" class="btn btn-primary">Explore Projects</a>
            <a href="contact.php" class="btn btn-secondary">Get In Touch</a>
        </div>
    </header>
<div class="project-card" style="border-left: 5px solid #3498db;"> <div style="display: flex; justify-content: space-between; align-items: flex-start;">
        <h3 class="card-heading" style="margin-top: 0;">🏆 Best in Thesis</h3>
        <span class="tech-badge" style="background: #3498db; color: white; border: none;">Featured Project</span>
    </div>
    
    <strong>Passive Through-Wall Human Activity Recognition (HAR) using Ambient Wi-Fi Beacons</strong><br>
    <span class="exp-date">May 2025 | Research & Development</span>

    <p style="font-size: 1rem; color: #333; line-height: 1.6; margin-top: 15px;">
        Developed a first-of-its-kind <strong>Passive Sensing Framework</strong> that uses ordinary Wi-Fi routers to detect human movement through walls without cameras or wearable devices[cite: 3, 10, 76].
    </p>

    <div style="background: #f8fafc; padding: 15px; border-radius: 4px; margin: 15px 0; border: 1px dashed #cbd5e1;">
        <h4 style="margin: 0 0 10px 0; font-size: 0.9rem; color: #2c3e50;">Key Innovation: Signal Reconstruction Pipeline</h4>
        <ul style="font-size: 0.9rem; color: #666; padding-left: 20px;">
            <li><strong>Audio Engineering Approach:</strong> Used Cubic Spline Interpolation to upsample sparse 10Hz Wi-Fi signals into smooth 100Hz waveforms[cite: 7, 51, 163].</li>
            <li><strong>Privacy-First:</strong> Captured management frames in Promiscuous Mode, requiring zero network authentication[cite: 6, 143, 273].</li>
            <li><strong>Performance:</strong> Achieved <strong>92% accuracy</strong> in activity classification (+24% improvement over raw data).</li>
        </ul>
    </div>

    <div class="tech-stack" style="margin-top: 15px;">
        <span class="tech-badge">Python</span>
        <span class="tech-badge">SciPy/NumPy</span>
        <span class="tech-badge">CSI Extraction</span>
        <span class="tech-badge">Signal Processing</span>
    </div>
</div>
    <section class="tech-section">
        <p style="text-transform: uppercase; color: #94a3b8; font-weight: 700; font-size: 0.75rem; letter-spacing: 2px; margin-bottom: 20px;">My Technical Toolkit</p>
        <div class="tech-container">
            <span class="tech-badge">PHP / Laravel</span>
            <span class="tech-badge">C# / WinForms</span>
            <span class="tech-badge">Java</span>
            <span class="tech-badge">MySQL</span>
            <span class="tech-badge">JavaScript</span>
            <span class="tech-badge">Arduino / IoT</span>
        </div>
    </section>

    <section class="what-i-do">
        <h2 style="color: #2c3e50; margin-top: 0;">What I Do</h2>
        <p style="color: #64748b; line-height: 1.8; font-size: 1.1rem;">
            I specialize in bridging the gap between hardware and software. Whether I'm designing a 
            <strong>CITCS Helpdesk</strong> integrated system or managing <strong>relational databases</strong>, 
            my goal is to create clean, optimized, and user-centric applications.
        </p>
    </section>

    <div class="stats-grid">
        <div class="stat-item" style="text-align: center;">
            <h4>Graduate</h4>
            <p>Computer Science </p>
        </div>
        <div class="stat-item" style="text-align: center;">
            <h4>3+</h4>
            <p>Core Projects</p>
        </div>
        <div class="stat-item" style="text-align: center;">
            <h4>2026</h4>
            <p>Programmer</p>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
</body>
</html>