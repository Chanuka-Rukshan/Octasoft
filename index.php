<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OCTASOFT</title>
    <link rel="shortcut icon" href="src/image/octasoft-logo-header.png" type="image/x-icon">
    <link href="src/output.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="src/output.css">
    <link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
    <link rel="stylesheet" type="text/css" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body>
    <?php include "header.php" ?>
    <hr>
    <div class="body-1"></div>
    <div class="">
        <!-- Photo by '@insolitus' on Unsplash -->
        <div class="mt-10">
            <img src="src/image/logo.svg.png" class="mx-auto animate-bounce focus:animate-none img-3" alt="">
            <h1 class="p-2 mt-8 font-semibold text-center text-white bg-gray-800 rounded-sm line xl:text-5xl lg:text-4xl md:text-3xl sm:text-2xl xs:text-xl bg-opacity-40">
                Welcome to a World of Digital Transformation with us.</h1>

            <h3 class="mt-8 font-semibold text-center text-white rounded-sm xl:text-3xl lg:text-3xl md:text-3xl sm:text-2xl xs:text-xl">
                Your Digital Companion.</h3>
        </div>

    </div>
    <div class="mb-10 div-1">
        <a href="#" class="next-btn">View Our Services <span class="bg-blue-700 from-blue-700 to-red-700 gradient element-to-rotate"><i class="text-white fa-solid fa-arrow-right"></i></span></a>

    </div>

    <br>
    <br>

    <div class="mx-auto mt-2 imagewall">
        <div class="row">
            <div class="logos">
                <div class="logos-slide">
                    <img class="img-slide" src="src/logos/Java-Logo (1).png" />
                    <img class="img-slide" src="src/logos/ISO_C++_Logo.svg.png" />
                    <img class="img-slide" src="src/logos/html.png" />
                    <img class="img-slide" src="src/logos/javascript.png" />
                    <img class="img-slide" src="src/logos/PHP-logo.svg.png" />
                    <img class="img-slide" src="src/logos/Mysql_logo.png" />
                    <img class="img-slide" src="src/logos/Logo_C_sharp.svg.png" />
                    <img class="img-slide" src="src/logos/Python_logo_and_wordmark.svg.png" />
                </div>
            </div>
        </div>
    </div>
    <br>

    <?php include "carosul.php" ?>

    <div class="text-gray-700 body-font">
        <div class="container px-5 py-24 mx-auto">

            <div class="flex flex-wrap -m-4 text-center">
                <div class="w-full p-4 md:w-1/4 sm:w-1/2">
                    <div class="px-4 py-6 text-white transition duration-500 transform border-2 border-black rounded-2xl from-blue-700 to-red-700 hover:animate-none gradient element-to-rotate hover:scale-110">
                        <i class="mb-5 fa-solid fa-users" style="font-size: 2.5rem;"></i>
                        <h2 class="text-3xl font-medium title-font ">0</h2>
                        <p class="text-2xl leading-relaxed ">Customers</p>
                    </div>
                </div>
                <div class="w-full p-4 md:w-1/4 sm:w-1/2">
                    <div class="px-4 py-6 text-white transition duration-500 transform border-2 border-black rounded-2xl from-blue-700 to-red-700 hover:animate-none gradient element-to-rotate hover:scale-110">
                        <i class="mb-5 fa-solid fa-folder-closed" style="font-size: 2.5rem;"></i>

                        <h2 class="text-3xl font-medium title-font ">0</h2>
                        <p class="text-2xl leading-relaxed"> Projects</p>
                    </div>
                </div>
                <div class="w-full p-4 md:w-1/4 sm:w-1/2">
                    <div class="px-4 py-6 text-white transition duration-500 transform border-2 border-black rounded-2xl from-blue-700 to-red-700 hover:animate-none gradient element-to-rotate hover:scale-110">
                        <i class="mb-5 fa-solid fa-newspaper" style="font-size: 2.5rem;"></i>

                        <h2 class="text-3xl font-medium title-font ">0</h2>
                        <p class="text-2xl leading-relaxed">Researches</p>
                    </div>
                </div>
                <div class="w-full p-4 md:w-1/4 sm:w-1/2">
                    <div class="px-4 py-6 text-white transition duration-500 transform border-2 border-black rounded-2xl from-blue-700 to-red-700 hover:animate-none gradient element-to-rotate hover:scale-110">
                        <i class="mb-5 fa-solid fa-right-left" style="font-size: 2.5rem;"></i>

                        <h2 class="text-3xl font-medium title-font ">0</h2>
                        <p class="text-2xl leading-relaxed">Transation</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include "site-contact.php" ?>

<?php include "footer.php" ?>


    <script>
        var copy = document.querySelector(".logos-slide").cloneNode(true);
        document.querySelector('.logos').appendChild(copy);
    </script>
    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/script.js"></script>

</body>

</html>