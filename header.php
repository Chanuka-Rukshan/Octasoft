<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="src/output.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body >


    <nav class="bg-transparent py-2.5 ">
        <div class="flex flex-wrap items-center justify-between max-w-screen-xl px-4 mx-auto">
            <img src="src/image/logo.svg.png" class="img-1 " alt="" width="120" />
            <div class="flex items-center lg:order-2">
                <div class="hidden mt-2 mr-4 sm:inline-block">
                    <span></span>
                </div>
                <a href="contact.php" class="hidden px-4 py-2 font-medium tracking-wide text-white bg-blue-700 rounded-lg focus:animate-none bg-gradient-to-r from-blue-700 to-red-700 hover:animate-none gradient element-to-rotate text-md lg:block h-btn">
                    <span class="ml-2">Contact Us &nbsp;&nbsp;<i class="fa-regular fa-paper-plane"></i></span>
                </a>
                <div class="flex lg:hidden">
                    <button id="hamburger">
                        <img class="block toggle" src="https://img.icons8.com/fluent-systems-regular/2x/menu-squared-2.png" width="40" height="40" />
                        <img class="hidden toggle" src="https://img.icons8.com/fluent-systems-regular/2x/close-window.png" width="40" height="40" />
                    </button>
                </div>
            </div>
            <div class="items-center justify-between hidden w-full lg:flex lg:w-auto lg:order-1 toggle" id="mobile-menu-2">
                <ul class="flex flex-col mt-4 font-medium lg:flex-row lg:space-x-8 lg:mt-0">
                <li>
                        <a href="index.php" class="block py-2 pl-3 pr-4 text-white border-b rounded from-blue-700 to-red-700 gradient lg:text-black lg:p-0 dark:text-white lg:hidden " aria-current="page">Home</a>
                    </li>
                    <li>
                        <a href="index.php" class="hidden py-2 pl-3 pr-4 lg:text-black lg:bg-transparent lg:p-0 dark:text-white lg:hover:text-blue-700 lg:block" aria-current="page">Home</a>
                    </li>

                    <li>
                        <a href="service.php" class="block py-2 pl-3 pr-4 border-b border-gray-100 lg:text-black hover:bg-gray-50 lg:hover:bg-transparent lg:border-0 lg:hover:text-blue-700 lg:p-0 dark:text-gray-400 lg:dark:hover:text-white dark:hover:bg-gray-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-gray-700">Services</a>
                    </li>
                    <li>
                        <a href="about.php" class="block py-2 pl-3 pr-4 border-b border-gray-100 lg:text-black hover:bg-gray-50 lg:hover:bg-transparent lg:border-0 lg:hover:text-blue-700 lg:p-0 dark:text-gray-400 lg:dark:hover:text-white dark:hover:bg-gray-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-gray-700">About</a>
                    </li>
                    <li>
                        <a href="research.php" class="block py-2 pl-3 pr-4 border-b border-gray-100 lg:text-black hover:bg-gray-50 lg:hover:bg-transparent lg:border-0 lg:hover:text-blue-700 lg:p-0 dark:text-gray-400 lg:dark:hover:text-white dark:hover:bg-gray-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-gray-700">Research</a>
                    </li>
                    <li>
                        <a href="portfolio.php" class="block py-2 pl-3 pr-4 border-b border-gray-100 lg:text-black hover:bg-gray-50 lg:hover:bg-transparent lg:border-0 lg:hover:text-blue-700 lg:p-0 dark:text-gray-400 lg:dark:hover:text-white dark:hover:bg-gray-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-gray-700">Portfolio</a>
                    </li>
                    <li>
                        <a href="event.php" class="block py-2 pl-3 pr-4 border-b border-gray-100 lg:text-black hover:bg-gray-50 lg:hover:bg-transparent lg:border-0 lg:hover:text-blue-700 lg:p-0 dark:text-gray-400 lg:dark:hover:text-white dark:hover:bg-gray-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-gray-700">Events</a>
                    </li>
                    <li>
                        <a href="review.php" class="block py-2 pl-3 pr-4 border-b border-gray-100 lg:text-black hover:bg-gray-50 lg:hover:bg-transparent lg:border-0 lg:hover:text-blue-700 lg:p-0 dark:text-gray-400 lg:dark:hover:text-white dark:hover:bg-gray-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-gray-700">Reviews</a>
                    </li>
                    <li>
                        <a href="contact.php" class="block py-2 pl-3 pr-4 border-b border-gray-100 lg:text-black hover:bg-gray-50 lg:hover:bg-transparent lg:border-0 lg:hover:text-blue-700 lg:p-0 dark:text-gray-400 lg:dark:hover:text-white dark:hover:bg-gray-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-gray-700 lg:hidden">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>



    <script>
        document.getElementById("hamburger").onclick = function toggleMenu() {
            const navToggle = document.getElementsByClassName("toggle");
            for (let i = 0; i < navToggle.length; i++) {
                navToggle.item(i).classList.toggle("hidden");
            }
        };
    </script>
    
    <script src="script.js"></script>

</body>

</html>