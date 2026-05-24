<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OCTASOFT</title>
    <link rel="shortcut icon" href="src/image/octasoft-logo-header.png" type="image/x-icon">

    <link rel="stylesheet" href="src/output.css" />
    <link rel="stylesheet" href="style.css" />
</head>

<body class="">
  
        <?php include "header.php" ?>

   
    <div class="bg-blue-700 rounded-lg focus:animate-none bg-gradient-to-r from-blue-700 to-red-700 hover:animate-none gradient element-to-rotate">

        <div class="flex flex-col grid-cols-2 mx-auto md:grid">
            <div class="flex col-start-1 col-end-2">
                <div class="lg:mt-52 lg:m-11 md:m-6 sm:mt-16 md:mt-48 div-p">
                    <span class="font-serif text-3xl font-bold text-white">New Event</span><br />
                    <span class="font-serif font-bold text-white text-7xl">Coming Soon !</span>
                    <p class="mt-2 font-sans text-xl text-white mb-7">Get ready to experience innovation like never before, our upcoming event is set to redefine the future!</p>
                    <p class="mb-2 text-zinc-300">Enter your email to be the first to participate.</p>
                    <div class="flex items-center">
                        <input type="email" class="w-full px-4 py-2 mr-3 bg-gray-100 rounded-md focus:outline-none focus:bg-white" placeholder="Enter your email">
                        <button type="submit" class="px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-600 focus:ring-opacity-50">Subscribe</button>
                    </div>
                    <br>
                </div>
            </div>

            <div class="flex col-start-2 col-end-3">
                <div class="lg:mt-48 lg:m-5 md:m-6 sm:mt-10 md:mt-48">

                    <img src="image/cheers-204742_1280.jpg" class="w-screen rounded-3xl img-4" />

                </div>
            </div>
        </div>
    </div>
    
    
    <?php include "footer.php" ?>

</body>

</html>