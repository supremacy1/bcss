<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Courses List</title>

<!-- Bootstrap core CSS -->
<link href="css/bootstrap.min.css" rel="stylesheet">
<!-- Full Calender CSS -->
<link href="css/fullcalendar.css" rel="stylesheet">
<!-- Owl Carousel CSS -->
<link href="css/owl.carousel.css" rel="stylesheet">
<!-- Pretty Photo CSS -->
<link href="css/prettyPhoto.css" rel="stylesheet">
<!-- Bx-Slider StyleSheet CSS -->
<link href="css/jquery.bxslider.css" rel="stylesheet"> 
<!-- Font Awesome StyleSheet CSS -->
<link href="css/font-awesome.min.css" rel="stylesheet">
<!-- DL Menu CSS -->
<link href="js/dl-menu/component.css" rel="stylesheet">
<link href="svg/style.css" rel="stylesheet">
<!-- Widget CSS -->
<link href="css/widget.css" rel="stylesheet">
<!-- Typography CSS -->
<link href="css/typography.css" rel="stylesheet">
<!-- Shortcodes CSS -->
<link href="css/shortcodes.css" rel="stylesheet">
<!-- Custom Main StyleSheet CSS -->
<link href="style.css" rel="stylesheet">
<!-- Color CSS -->
<link href="css/color.css" rel="stylesheet">
<!-- Responsive CSS -->
<link href="css/responsive.css" rel="stylesheet">
<!-- SELECT MENU -->
<link href="css/selectric.css" rel="stylesheet">
<!-- SIDE MENU -->
<link rel="stylesheet" href="css/jquery.sidr.dark.css">
<link rel="icon" href="extra-images/bb.png" sizes="32x32">

<style>
/* Ensure inputs are visible and clickable */
.inputs_des input,
.inputs_des textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc; 
    border-radius: 5px;
    margin-top: 5px;
    background-color: #fff;
    z-index: 1;
    position: relative;
}

.inputs_des textarea {
    min-height: 120px;
    resize: vertical;
}

button[type="submit"] {
    padding: 10px;
    border: none;
    border-radius: 5px;
    font-weight: bold;
    cursor: pointer;
}

/* Make iframe responsive */
.map-responsive {
    position: relative;
    padding-bottom: 56.25%; 
    height: 0;
    overflow: hidden;
    border-radius: 8px;
}

.map-responsive iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}
</style>
</head>

<body>

<header id="header_2">
    <div class="top_bar_2">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-5">
                    <div class="pull-left">
                        <em class="contct_2"><i class="fa fa-phone"></i> Call Us on 09038038685 or +234 803 866 3805</em>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="kode_navigation">
        <div id="mobile-header">
            <a id="responsive-menu-button" href="#sidr-main"><i class="fa fa-bars"></i></a>
        </div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-6 col-md-2">
                    <div class="logo_wrap">
                        <a href="#"><img src="extra-images/logoh.png" alt="" class="img-fluid"></a>
                    </div>
                </div>
                <div class="col-6 col-md-10">
                    <div class="nav_2" id="navigation">
                        <ul class="d-none d-md-flex">
                            <li><a href="index">home</a></li>
                            <li><a href="aboutus">About Us</a></li>
                            <li><a href="contactus">Contact US</a></li>
                        </ul>
                        <div id="kode-responsive-navigation" class="dl-menuwrapper d-md-none">
                            <button class="dl-trigger">Open Menu</button>
                            <ul class="dl-menu">
                                <li><a href="index">home</a></li>
                                <li><a href="aboutus">about us</a></li>
                                <li><a href="contactus">Contact US</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="kf_inr_banner">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="kf_inr_ban_des">
                    <div class="inr_banner_heading">
                        <h3>Contact US</h3>
                    </div>
                    <div class="kf_inr_breadcrumb">
                        <ul>
                            <li><a href="index">Home</a></li>
                            <li><a href="#">contact us</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Responsive Map -->
<div class="google-map__default container my-4">
    <div class="map-responsive">
        <iframe src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d37820.57893381284!2d6.990505476284103!3d4.872698399980293!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sNo.%2010%20Elder%20Wobialor%20Street%2C%20off%20114%20Eneka%20Road%2C%20Rukpukwu!5e0!3m2!1sen!2sng!4v1754692341432!5m2!1sen!2sng" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</div>

<div class="kf_content_wrap container">
    <section>
        <div class="row">
            <!-- Contact Form -->
            <div class="col-12 col-lg-8">
                <form id="contactForm">
                    <div class="contact_heading">
                        <h4>Send A Message</h4>
                    </div>
                    <div class="row">
                        <!-- Left Side -->
                        <div class="col-12 col-md-6">
                            <div class="contact_des">
                                <div class="inputs_des">
                                    <span><i class="fa fa-user"></i> Name</span>
                                    <input type="text" name="name" placeholder="Enter your name" required>
                                </div>
                                <div class="inputs_des">
                                    <span><i class="fa fa-envelope-o"></i> E-mail</span>
                                    <input type="email" name="email" placeholder="Enter your email" required>
                                </div>
                                <div class="inputs_des">
                                    <span><i class="fa fa-file-text-o"></i> Subject</span>
                                    <input type="text" name="subject" placeholder="Enter subject" required>
                                </div>
                            </div>
                        </div>

                        <!-- Right Side -->
                        <div class="col-12 col-md-6">
                            <div class="inputs_des">
                                <span><i class="fa fa-comments-o"></i> Comments</span>
                                <textarea name="message" placeholder="Enter your message" required></textarea>
                            </div>
                            <button type="submit" style="background-color: orange; width: 100%; color: white;">Submit</button>
                        </div>
                    </div>
                </form>
                <div id="formMessage" style="margin-top:10px; font-weight:bold;"></div>
            </div>

            <!-- Contact Info -->
            <div class="col-12 col-lg-4 mt-4 mt-lg-0">
                <div class="contact_heading">
                    <h5>Contact Us</h5>
                    <ul>
                        <li>No. 10 Elder Wobialor Street, off 114 Eneka Road, Rukpukwu</li>
                        <li>Phone: 09038038685 or +234 803 866 3805</li>
                        <li>Email: Info@braincircuitscienceschool.com</li>
                    </ul>
                </div>
                <div class="contact_heading social">
                    <h4>Get Social</h4>
                </div>
                <ul class="cont_socil_meta">
                    <li><a href="https://web.facebook.com/profile.php?id=61578969767354"><i class="fa fa-facebook"></i></a></li>
                </ul>
            </div>
        </div>
    </section>
</div>

<footer>
    <div class="container">
        <div class="row">
            <!-- Footer Info -->
            <div class="col-12 col-md-3">
                <div class="widget widget-links">
                    <h5>Information</h5>
                    <ul>
                        <li><a href="aboutus">About us</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-12 col-md-3"></div>
            <div class="col-12 col-md-3">
                <div class="widget widget-contact">
                    <h5>Contact</h5>
                    <ul>
                        <li>No. 10 Elder Wobialor Street, off 114 Eneka Road, Rukpukwu</li>
                        <li>Phone : 09038038685, +234 803 866 3805</li>
                        <li>Email : Info@braincircuitscienceschool.com</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>

<div class="edu2_copyright_wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-3">
                <div class="edu2_ft_logo_wrap">
                    <a href="#"><img src="extra-images/ft_logo.png" alt="" class="img-fluid"/></a>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="copyright_des">
                    <span>&copy; All Rights reserved. Powered By <a href="#">ABTECH</a></span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.bxslider.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/jquery.prettyPhoto.js"></script>
<script src="js/dl-menu/modernizr.custom.js"></script>
<script src="js/dl-menu/jquery.dlmenu.js"></script>
<script src="js/moment.min.js"></script>
<script src="js/fullcalendar.min.js"></script>
<script src="js/jquery.downCount.js"></script>
<script src="js/jquery-filterable.js"></script>
<script src="js/jquery.accordion.js"></script>
<script src="js/waypoints-min.js"></script>
<script src="js/jquery.vticker.min.js"></script>
<script src="js/jquery.selectric.min.js"></script>
<script src="js/jquery.sidr.min.js"></script>
<script src="js/custom.js"></script>

<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    let form = e.target;
    let formData = new FormData(form);
    let messageBox = document.getElementById('formMessage');

    messageBox.innerHTML = "Sending...";
    messageBox.style.color = "blue";

    fetch('send_mail.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        messageBox.style.color = data.status === "success" ? "green" : "red";
        if (data.status === "success") form.reset();
        messageBox.innerHTML = data.message;
    })
    .catch(err => {
        messageBox.style.color = "red";
        messageBox.innerHTML = "An error occurred. Please try again.";
    });
});
</script>
</body>
</html>
