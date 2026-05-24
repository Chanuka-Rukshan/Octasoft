<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OCTASOFT</title>
    <link rel="shortcut icon" href="src/image/octasoft-logo-header.png" type="image/x-icon">
    <link rel="stylesheet" href="contact.css">
    <link rel="stylesheet" href="src/output.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body>

    <?php include "header.php" ?>

    <section>
        <div class="container">
            <div class="contactInfo from-blue-700 to-red-700 hover:animate-none gradient element-to-rotate">
                <div>
                    <h2 class="text-3xl">Contact Info</h2>
                    <ul class="info">
                        <li>
                            <span><i class="fa-solid fa-location-dot"></i></span>
                            <span>Colombo , Sri Lanka</span>
                        </li>
                        <li>
                            <span><i class="fa-regular fa-envelope"></i></span>
                            <span>octasoft.lk@gmail.com</span>
                        </li>
                        <li>
                            <span><i class="fa-solid fa-phone"></i></span>
                            <span>+94-775191469</span>
                        </li>
                    </ul>
                </div>
                <ul class="sci">
                    <li><a href="#"><i class="fa-brands fa-facebook"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                </ul>
            </div>

            <div class="contactForm">
                <h2 style="font-size: 1.55rem; text-align: center;">Send a Message</h2>
                <div class="formBox">
                    <div class="inputBox w100">
                        <input type="text" id="name" class="item" required>
                        <span>Full Name</span>
                    </div>
                    <div class="inputBox w100">
                        <input type="text" id="mobile" class="item" required>
                        <span>Mobile</span>
                    </div>
                    <div class="inputBox w100">
                        <input type="email" id="email" class="item" required>
                        <span>Email</span>
                    </div>
                    <div class="inputBox w100">
                        <textarea required id="msg" class="item"></textarea>
                        <span>Message</span>
                    </div>
                    <a href="#"><button onclick="sendEmail();" type="submit" class="text-white submit from-blue-700 to-red-700 hover:animate-none gradient element-to-rotate">Send</button></a>
                </div>
            </div>
        </div>
    </section>


    <?php include "footer.php" ?>



    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://smtpjs.com/v3/smtp.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script src="script.js"></script>
    <script src="contact.js"></script>
</body>

</html>