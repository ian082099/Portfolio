<?php include('includes/header.php'); ?>

<style>
    /* 1. Base Styles for an Elegant and Professional Feel */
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
    .contact-elegant-wrapper {
        padding: 60px 0;
        animation: fadeIn 0.8s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* 2. Structured Hero Section for a Clear Introduction */
    .contact-hero {
        text-align: center;
        margin-bottom: 70px;
    }

    .job-title {
        color: #3498db;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-size: 0.9rem;
    }

    .main-heading {
        font-size: 3rem;
        color: #2c3e50;
        margin: 10px 0 20px;
        letter-spacing: -1px;
    }

    .sub-heading-border {
        width: 60px;
        height: 3px;
        background: #3498db;
        margin: 0 auto 30px;
    }

    /* 3. The Refined Contact Card Grid Layout */
    .contact-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 30px;
        margin-bottom: 60px;
    }

    /* 4. Elegant and Elevating Card Style with Subtle Depth */
    .contact-card {
        background: #fff;
        padding: 40px;
        text-align: center;
        border-radius: 4px; /* Slightly sharp for professional look */
        border: 1px solid #f0f0f0;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        display: block;
        text-decoration: none;
        color: #333;
    }

    .contact-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        border-color: #3498db;
    }

    /* Specific Border for Links that Direct Off-Site */
    .contact-card.link-card {
        border-top: 4px solid #3498db;
    }

    /* 5. Clean, Professional Typography within Each Card */
    .card-label {
        font-size: 0.85rem;
        color: #3498db;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 15px;
        display: block;
    }

    .card-value {
        font-size: 1.2rem;
        color: #2c3e50;
        font-weight: 600;
        word-wrap: break-word;
    }

    .card-handle {
        font-size: 1.1rem;
        color: #777;
    }

    /* 6. A Dedicated Profile Section for an Authentic Touch */
    .profile-card {
        background: #fff;
        padding: 40px;
        border-radius: 4px;
        border-top: 4px solid #2c3e50;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        display: flex;
        gap: 30px;
        align-items: center;
        margin-bottom: 60px;
    }

    .profile-img {
        width: 140px;
        height: 140px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #fff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .profile-details { flex: 1; }

    /* 7. The Final 'Ready for Interview' Call to Action Section */
    .interview-wrapper {
        text-align: center;
        margin-top: 80px;
        border-top: 1px solid #eee;
        padding-top: 60px;
    }

    .call-heading { font-size: 1.5rem; color: #2c3e50; margin-bottom: 10px; }

    .call-subheading { color: #666; font-size: 1rem; margin-bottom: 30px; }

    .btn-elegant-contact {
        display: inline-block;
        background: #2c3e50;
        color: #fff;
        padding: 15px 40px;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 1.5px;
        font-size: 0.85rem;
        text-decoration: none;
        border-radius: 2px;
        transition: background 0.3s;
    }

    .btn-elegant-contact:hover { background: #1c2834; }
</style>

<div class="contact-elegant-wrapper">
    <header class="contact-hero">
        <span class="job-title">Get In Touch</span>
        <h1 class="main-heading" style="color: #e2e8f0">Mark Christian Cunanan</h1>
        <div class="sub-heading-border"></div>
        <p style="color: #e2e8f0; max-width: 600px; margin: 0 auto; line-height: 1.8;">
            Thank you for visiting my portfolio. I am currently open to new opportunities and would love to hear from you. Please select your preferred contact method below, or use the form to send me a direct message.
        </p>
    </header>

    <div class="profile-card">
        <img src="<?php echo 'includes/idpic.jpg'; ?>" alt="Mark Christian Cunanan" class="profile-img">
        <div class="profile-details">
            <h3 style="margin-bottom: 10px; color: #2c3e50;">Junior IT Professional</h3>
            <p style="color: #666; font-size: 0.95rem; line-height: 1.7;">
                Passionate about the intersection of logic and creativity. As a Computer Science student at Pamantasan Lungsod ng Muntinlupa, I focus on crafting reliable software through disciplined programming and a commitment to lifelong learning in the ever-evolving IT landscape.
            </p>
        </div>
    </div>

    <div class="contact-grid">
        <div class="contact-card">
            <span class="card-label">Phone</span>
            <span class="card-value">0961 734 2001</span>
        </div>

        <div class="contact-card">
            <span class="card-label">Email</span>
            <span class="card-value">iancunanan81@gmail.com</span>
        </div>

        <a href="https://www.facebook.com/mark.christian.cunanan.2024/" target="_blank" class="contact-card link-card">
            <span class="card-label">Facebook</span>
            <span class="card-handle">Mark Christian Cunanan</span>
        </a>

        <a href="https://www.linkedin.com/in/mark-christian-cunanan-036469394/" target="_blank" class="contact-card link-card">
            <span class="card-label">LinkedIn</span>
            <span class="card-handle">MarkCunanan-Dev</span>
        </a>
    </div>

    <section class="interview-wrapper">
        <h2 class="call-heading" style="color:#3498db">Looking for your next IT team member?</h2>
        <p class="call-subheading" style="color: #e2e8f0">I am open to new opportunities and ready to discuss how my skills can benefit your company.</p>
        <a href="mailto:iancunanan81@gmail.com" class="btn-elegant-contact">Initiate Conversation</a>
    </section>
</div>

</div> 
<?php include('includes/footer.php'); ?>
</body>
</html>