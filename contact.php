<?php
session_start();
include("config/db.php");

// 1. Fetch User Data if logged in to auto-fill the form
$user_fullname = "";
$user_email = "";
$nav_profile_pic = null;

if (isset($_SESSION['user_id'])) {
    $u_id = $_SESSION['user_id'];
    $user_query = mysqli_query($conn, "SELECT fullname, email, profile_pic FROM users WHERE user_id = '$u_id'");
    $user_data = mysqli_fetch_assoc($user_query);
    
    if ($user_data) {
        $user_fullname = $user_data['fullname'];
        $user_email = $user_data['email'];
        $nav_profile_pic = $user_data['profile_pic'] ?? null;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | PESO Baao</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <style>
        :root { 
            --peso-blue: #2557a7; 
            --peso-blue-hover: #1c4485;
            --light-blue-bg: #eef4ff;
            --border-color: #e4e2e0; 
        }
        
        body { font-family: 'Inter', sans-serif; background-color: #ffffff; color: #333; }

        .contact-hero {
            padding: 80px 0;
            position: relative;
            background-color: #fff;
            overflow: hidden;
            border-bottom: 1px solid var(--border-color);
        }

        .hero-badge {
            background: var(--light-blue-bg);
            color: var(--peso-blue);
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
            display: inline-block;
        }

        .text-blue { color: var(--peso-blue); }
        .fw-800 { font-weight: 800; }

        .icon-circle {
            position: absolute;
            width: 50px;
            height: 50px;
            background: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            animation: float 4s ease-in-out infinite;
            z-index: 1;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .btn-blue { 
            background-color: var(--peso-blue); 
            color: white; 
            border: none; 
            transition: 0.3s;
        }
        .btn-blue:hover { 
            background-color: var(--peso-blue-hover); 
            color: white; 
            transform: translateY(-2px);
        }

        .info-card {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 30px;
            transition: 0.3s;
            height: 100%;
        }
        .info-card:hover {
            border-color: var(--peso-blue);
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .icon-box-blue {
            width: 50px;
            height: 50px;
            background: var(--light-blue-bg);
            color: var(--peso-blue);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        .map-container {
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }
    </style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<section class="contact-hero text-center">
    <div class="container">
        <div class="floating-icons d-none d-lg-block">
            <div class="icon-circle" style="top: 20%; left: 5%; color: #0d6efd;"><i class="bi bi-envelope-fill"></i></div>
            <div class="icon-circle" style="bottom: 20%; left: 10%; color: #2557a7;"><i class="bi bi-telephone-fill"></i></div>
            <div class="icon-circle" style="top: 15%; right: 10%; color: #00a4ef;"><i class="bi bi-chat-left-dots-fill"></i></div>
        </div>

        <div class="mb-3">
            <span class="hero-badge">Get in Touch</span>
        </div>
        <h1 class="display-4 fw-800 mb-3">We'd love to <span class="text-blue">hear from you</span></h1>
        <p class="text-muted mx-auto" style="max-width: 600px;">Have questions about job placements or local services? Our team is here to help you every step of the way.</p>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="info-card">
                    <div class="icon-box-blue"><i class="bi bi-geo-alt"></i></div>
                    <h5 class="fw-bold">Visit Us</h5>
                    <p class="text-muted small">Ground Floor, Municipal Hall Annex, Baao, Camarines Sur, 4432</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card">
                    <div class="icon-box-blue"><i class="bi bi-telephone"></i></div>
                    <h5 class="fw-bold">Call Us</h5>
                    <p class="text-muted small">Open Monday - Friday<br><strong>+63910 495 5463</strong></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card">
                    <div class="icon-box-blue"><i class="bi bi-envelope"></i></div>
                    <h5 class="fw-bold">Email Us</h5>
                    <p class="text-muted small">pesobaao@gmail.com<br>support@pesobaao.com</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border">
                    <h3 class="fw-bold mb-4">Send us a message</h3>
                    
                    <?php if(isset($_GET['success'])): ?>
                        <div class="alert alert-success border-0 rounded-4 mb-4 animate__animated animate__fadeIn">
                            <i class="bi bi-check-circle-fill me-2"></i> Message sent successfully! We'll get back to you soon.
                        </div>
                    <?php endif; ?>

                    <form action="process_contact.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control bg-light border-0 p-3 shadow-none" 
                                   placeholder="Juan Dela Cruz" value="<?php echo htmlspecialchars($user_fullname); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control bg-light border-0 p-3 shadow-none" 
                                   placeholder="name@email.com" value="<?php echo htmlspecialchars($user_email); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Subject</label>
                            <input type="text" name="subject" class="form-control bg-light border-0 p-3 shadow-none" placeholder="What is this about?" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Message</label>
                            <textarea name="message" class="form-control bg-light border-0 p-3 shadow-none" rows="5" placeholder="Your message..." required></textarea>
                        </div>
                        <button type="submit" name="send_msg" class="btn btn-blue w-100 py-3 rounded-pill fw-bold shadow">Send Message</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="map-container h-100 shadow-sm" style="min-height: 400px;">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15494.407134375!2d123.35165845!3d13.4549176!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33a1975769213123%3A0x6a059732f796677!2sBaao%20Municipal%20Hall!5e0!3m2!1sen!2sph!4v1710000000000!5m2!1sen!2sph" 
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include("includes/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>