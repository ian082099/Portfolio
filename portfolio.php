<?php
$projects = [
    [
        "title"      => "Coffee Shop Project",
        "desc"       => "A simple digital storefront for a coffee shop featuring a dynamic menu and inquiries.",
         "tech_stack" => "PHP, CSS, BOOTHSTRAP,CSS",
        "video_link" => "https://drive.google.com/file/d/1dd3l8RKxcXNBNhj9rMaKDYAMINiHyxxD/preview",
        "github"     => "" 
    ],
    [
        "title"      => "Alumni System",
        "desc"       => "A comprehensive system designed to manage and connect university alumni data.",
         "tech_stack" => "JAVASCRIPT, PHP, BOOTHSTRAP,CSS",
        "video_link" => "https://drive.google.com/file/d/1JrBPIpgrIGtZDpfJfEqROZLmHqxSPOZm/preview",
        "github"     => "https://drive.google.com/drive/folders/1NPGy6jLrVqRXoo_Tz7WF7Ge076hnAbRC?usp=sharing" 
    ],
    [
        "title"      => "CITCS Helpdesk System",
        "desc"       => "A specialized ticketing solution. The Student Portal handles web requests, while the Windows Backend manages administrative data processing.",
        "tech_stack" => "JAVA,JAVASCRIPT PHP, MySQL, Windows Forms",
        // FIXED: Cleaned preview links
        "video_web"  => "https://drive.google.com/file/d/10LytI-95DRLRtJZksXCwNNI98Js3vthK/preview", 
        "video_app"  => "https://drive.google.com/file/d/1dyrffmOcqck-3IIAyJ0v4h2uoBRs2EE8/preview",
"github"     => "https://drive.google.com/drive/folders/1eTyWQA6ymD5bT6qde2p8nfZqXRW1IsSd?usp=sharing" 
    ]
];

include('includes/header.php'); 
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mark Christian Cunanan | Portfolio</title>
    <style>
    /* 1. Force full viewport height and setup flex layout */
html, body {
    height: 100%;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
}

/* 2. Allow your main content section to expand and fill space */
.container, section {
    flex: 1 0 auto; /* Pushes the footer down to the very bottom */
}

/* 3. Ensure footer stays at the bottom */
footer {
    margin-top: auto;
    width: 100%;
}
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
        .project-card { 
            background: #fff; 
            padding: 30px; 
            margin-bottom: 40px; 
            border-radius: 8px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
            border-top: 4px solid #2c3e50;
            animation: fadeIn 0.8s ease-in;
        }

        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            border-radius: 8px;
            background: #000;
            margin: 15px 0;
        }

        .video-container iframe {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%; border: 0;
        }

        .dual-video-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 768px) {
            .dual-video-grid { grid-template-columns: 1fr; }
        }

        .btn { display: inline-block; background: #3498db; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 4px; font-weight: bold; transition: 0.3s; }
        .btn:hover { background: #2980b9; }
        
        .tech-badge {
            background: #f8f9fa; color: #3498db; border: 1px solid #3498db; 
            padding: 4px 10px; border-radius: 4px; font-size: 0.75rem; 
            font-weight: bold; margin-right: 5px;
        }
             @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
    </style>
</head>
<body>

<section class="container" style="padding: 50px 0;">
    <h2 style="color:#e2e8f0; margin-bottom: 30px;">Featured Projects</h2>
        
    <?php foreach($projects as $project): ?>
        <div class="project-card">
            <h3><?php echo $project['title']; ?></h3>

            <?php if(isset($project['tech_stack'])): ?>
                <div style="margin-bottom: 15px;">
                    <?php 
                    $tags = explode(',', $project['tech_stack']);
                    foreach($tags as $tag) echo "<span class='tech-badge'>".trim($tag)."</span>"; 
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($project['video_web']) && isset($project['video_app'])): ?>
                <div class="dual-video-grid">
                    <div>
                        <small style="color:#666; font-weight:bold;">WEB FRONTEND</small>
                        <div class="video-container">
                            <iframe src="<?php echo $project['video_web']; ?>" allowfullscreen></iframe>
                        </div>
                    </div>
                    <div>
                        <small style="color:#666; font-weight:bold;">WINDOWS BACKEND</small>
                        <div class="video-container">
                            <iframe src="<?php echo $project['video_app']; ?>" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="video-container">
                    <iframe src="<?php echo $project['video_link']; ?>" allowfullscreen></iframe>
                </div>
            <?php endif; ?>

            <p style="color: #555; line-height: 1.6;"><?php echo $project['desc']; ?></p>

            <?php if (!empty($project['github'])): ?>
                <a href="<?php echo $project['github']; ?>" target="_blank" class="btn">View Source Code</a>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</section>
<?php include('includes/footer.php'); ?>
</body>
</html>