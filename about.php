<?php 
include('includes/header.php'); 
?>

<style>
    /* Professional Layout Enhancements */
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
    :root {
        --primary-blue: #2c3e50;
        --accent-blue: #3498db;
    }

    .about-container {
        padding: 40px 0;
        color: #333;
        animation: fadeIn 0.8s ease-in;
    }

    /* Elegant Hero Section */

.hero-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 30px;
        padding-bottom: 50px;
        margin-bottom: 50px;
        border-bottom: 1px solid #eee;
    }

    .hero-text {
        flex: 2; /* Takes up more space for the text */
    }

.hero-photo {
    flex: 1; 
    text-align: right;
}

/* Elegant 2x2 Image Styling */
.profile-img {
    width: 200px; 
    height: 200px;
    object-fit: cover;
    border-radius: 4px; 
    border: 5px solid #fff;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    cursor: pointer; /* Changes cursor to a hand pointer */
    transition: transform 0.3s ease, box-shadow 0.3s ease; /* Smooth hover and reset effect */
}

/* Hover effect for a nice interactive feel */
.profile-img:hover {
    transform: scale(1.05);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

/* The click animation class triggered by JavaScript */
.profile-img.animate-click {
    animation: bounceEffect 0.6s ease;
}

@keyframes bounceEffect {
    0% { transform: scale(1); }
    30% { transform: scale(1.15) rotate(3deg); }
    60% { transform: scale(0.95) rotate(-3deg); }
    100% { transform: scale(1) rotate(0); }
}

    /* Existing Elegant Styles */
    .job-title {
        color: #3498db;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-size: 0.85rem;
    }


    /* Structured Sections */
    .info-card {
        background: #fff;
        border-radius: 4px; /* Minimalist sharp edges */
        padding: 40px;
        margin-bottom: 30px;
        border: 1px solid #f0f0f0;
        transition: transform 0.3s ease;
    }

    .info-card:hover {
        border-color: var(--accent-blue);
    }

    .card-heading {
        font-size: 1.2rem;
        color: var(--primary-blue);
        border-left: 3px solid var(--accent-blue);
        padding-left: 15px;
        margin-bottom: 25px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Professional Skill Tags */
    .skill-box {
        display: inline-block;
        background: #f8f9fa;
        color: var(--primary-blue);
        padding: 6px 14px;
        margin: 4px;
        font-size: 0.85rem;
        border: 1px solid #e9ecef;
        font-weight: 500;
    }

    /* Experience Timeline */
    .exp-item {
        margin-bottom: 25px;
        padding-left: 20px;
        border-left: 1px solid #eee;
    }

    .exp-date {
        font-size: 0.8rem;
        color: #999;
    }

    .btn-cv {
        display: inline-block;
        background: var(--primary-blue);
        color: white;
        padding: 15px 35px;
        text-decoration: none;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.8rem;
        transition: 0.3s;
        margin-top: 20px;
    }

    .btn-cv:hover {
        background: var(--accent-blue);
    }
         @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    
</style>

<div class="about-container">
    
<div class="hero-flex">
        <div class="hero-text">
            <span class="job-title">Junior IT Professional</span>
            <h1 style="font-size: 3rem; color:  #e2e8f0; margin: 10px 0;">Mark Christian Cunanan</h1>
            <p style="font-size: 1.1rem; color:  #e2e8f0; max-width: 600px;">
I am a fresh graduate with a Bachelor of Science in Computer Science from Pamantasan ng Lungsod ng Muntinlupa,
equipped with a solid foundation in backend systems and database management. Throughout my academic journey,
I have focused heavily on mastering core programming concepts and applying them to engineer scalable IT solutions that solve real-world problems.
            </p>
        </div>

        <div class="hero-photo">
            <img src="includes/idpic.jpg" alt="Mark Christian Cunanan" class="profile-img">
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
        </div>
</div>
   

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
        
        <div>
            <div class="info-card">
                <h3 class="card-heading">Professional Summary</h3>
                <p style="line-height: 1.8;">
                    Dedicated Computer Science student with a strong foundation in PHP, Java, and Database Management. I am committed to leveraging my technical education and problem-solving skills to contribute to a dynamic engineering team. My objective is to bridge the gap between academic theory and industry-standard software development.
                </p>
            </div>

            <div class="info-card">
                <h3 class="card-heading">Education</h3>
                <div class="exp-item">
                    <strong>Bachelor of Science in Computer Science</strong><br>
                    Pamantasan Lungsod ng Muntinlupa | <span class="exp-date">2023 - 2026</span>
                </div>
                <div class="exp-item">
                    <strong>Information Technology & Web Development</strong><br>
                    STI College Alabang (Senior High) | <span class="exp-date">2016 - 2018</span>
                </div>
            </div>

            
            <div class="info-card">
                <h3 class="card-heading">Work Experience</h3>
                <div class="exp-item">
                    <strong>Counter Checker</strong><br>
                    Landmark Alabang Inc. | <span class="exp-date">Feb 2023 - July 2023</span>
                    <p style="font-size: 0.9rem; color: #666; margin-top: 5px;">Ensured 100% order accuracy through systematic inventory control and digital transaction verification.</p>
                </div>
                <div class="exp-item">
                    <strong>Sales Staff</strong><br>
                    MRPG Footwear Trading | <span class="exp-date">May 2021 - Dec 2022</span>
                    <p style="font-size: 0.9rem; color: #666; margin-top: 5px;">Achieved monthly targets through strategic upselling and customer relationship management.</p>
                </div>
            </div>
            
            
              <div class="info-card">
                <h3 class="card-heading">Internship </h3>
                <div class="exp-item">
                    <strong>Data Analyst / Data Encoder</strong><br>
                    BENCHMARK VALUERS & CREDIT SOLUTIONS, INC.|<br> <span class="exp-date">March 2026 - May 2026</span>
                    <p style="font-size: 0.9rem; color: #666; margin-top: 5px;">Maintained high levels of data integrity by accurately inputting and
cross-verifying information within the organization's digital systems.</p>
                </div>
            </div>
        </div>



        <aside>
            <div class="info-card" style="padding: 30px;">
                <h3 class="card-heading">Tech Stack</h3>
                <p style="font-weight: bold; font-size: 0.8rem; color: var(--accent-blue); margin-bottom: 10px;">LANGUAGES</p>
                <div style="margin-bottom: 20px;">
                    <span class="skill-box">PHP</span> <span class="skill-box">Java</span> 
                    <span class="skill-box">JavaScript</span> <span class="skill-box">SQL</span>
                    <span class="skill-box">Python</span> <span class="skill-box">C++</span>
                </div>

                <p style="font-weight: bold; font-size: 0.8rem; color: var(--accent-blue); margin-bottom: 10px;">FRAMEWORKS</p>
                <div style="margin-bottom: 20px;">
                    <span class="skill-box">Laravel</span> <span class="skill-box">React</span> 
                    <span class="skill-box">Node.js</span> <span class="skill-box">Pandas</span>
                </div>
            </div>

            <div class="info-card" style="padding: 30px;">
                <h3 class="card-heading">Certifications</h3>
                <ul style="list-style: none; padding: 0; font-size: 0.9rem;">
                    <li style="margin-bottom: 15px;">
                        <small style="color: var(--accent-blue); font-weight: bold;">2025</small><br>
                        Cloud Migration Strategies
                    </li>
                    <li style="margin-bottom: 15px;">
                        <small style="color: var(--accent-blue); font-weight: bold;">2018</small><br>
                        Database Management
                    </li>
                    <li style="margin-bottom: 15px;">
                        <small style="color: var(--accent-blue); font-weight: bold;">2018</small><br>
                        Office Productivity Tools
                    </li>
                </ul>
            </div>

            <div style="text-align: center;">
                <p style="font-size: 0.8rem; color: #999;">Ready to discuss how I can help your team?</p>
                <a href="contact.php" class="btn-cv" style="width: 100%;">Contact Me</a>
            </div>
        </aside>
    </div>
</div>

</div> 
<?php include('includes/footer.php'); ?>
</body>
</html>