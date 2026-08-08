<?php
// We define the name here so it's available on all pages that include this header
$name = "Mark Christian Cunanan";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        
        /* 1. Reset default browser spacing */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            line-height: 1.6; 
            background-color: #f4f4f4; 
            color: #333; 
            margin: 0;
            padding: 0;
        }

        /* 2. Full-width Navbar */
nav { 
    background: #2c3e50; 
    padding: 20px 0; 
    text-align: center;
    
    /* 2. Forces the navbar to the very top */
    margin-top: 0; 
    
    /* 3. The breakout logic to stretch both ends */
    width: 100vw; 
    position: relative;
    left: 50%;
    right: 50%;
    margin-left: -50vw;
    margin-right: -50vw;
    
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
        nav a { 
            color: #fff; 
            text-decoration: none; 
            margin: 0 50px; 
            font-weight: bold; 
            transition: 0.3s;
        }

        nav a:hover { 
            color: #3498db; 
        }

        /* 3. The Content Wrapper */
        /* This keeps your projects and text centered while the nav stays wide */
        .container {
            max-width: 900px;
            margin: 40px auto; /* Centers the content */
            padding: 0 20px;
        }

        /* Re-adding your project styles so they work on all pages */
        .project-card { 
            background: #fff; 
            padding: 25px; 
            margin-bottom: 30px; 
            border-radius: 12px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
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
            top: 0; left: 0; width: 100%; height: 100%;
            border: 0;
        }

        .btn { 
            display: inline-block; 
            background: #3498db; 
            color: #fff; 
            padding: 10px 20px; 
            text-decoration: none; 
            border-radius: 5px; 
            font-weight: bold; 
        }
        .footer-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: 40px;
    margin-bottom: 40px;
}

.footer-link {
    color: #64748b;
    text-decoration: none;
    transition: all 0.3s ease;
}

.footer-link:hover {
    color: #3498db;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .footer-grid { grid-template-columns: 1fr; text-align: center; }
}
        
        h1, h2 { margin-bottom: 20px; }
    </style>
</head>
<body>

    <nav>
        <a href="index.php">Home</a>
        <a href="portfolio.php">Projects</a>
        <a href="about.php">About Me</a>
        <a href="contact.php">Contact</a>
    </nav>

    <div class="container">