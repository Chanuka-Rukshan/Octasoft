<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="src/output.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css">
</head>

<body class="w-full">
    <div class="side-icon from-blue-700 to-red-700 gradient element-to-rotate">
        <span></span>
        <i class="fa-regular fa-paper-plane"></i>
    </div>

    <div class="message-popup ">
        <div class="max-w-md p-8 mt-5 bg-white rounded-md shadow-md mxauto message-wrapper" >
            <div class="form-close">
                <i class="fa-solid fa-xmark"></i>
            </div>
            <h2 class="mb-6 text-2xl font-semibold">Send Your Order</h2>
            <form action="https://fabform.io/f/insert-form-id" method="POST">
                <div class="mb-4">
                    <label for="name" class="block mb-1 text-sm font-bold text-gray-700">Your Name</label>
                    <input type="text" id="name" name="name" placeholder="John Doe" required class="w-full px-3 py-2 border rounded-md focus:outline-none focus:border-blue-500">
                </div>
                <div class="mb-4">
                    <label for="email" class="block mb-1 text-sm font-bold text-gray-700">Your Mobile</label>
                    <input type="email" id="mobile" name="mobile" placeholder="0768000000" required class="w-full px-3 py-2 border rounded-md focus:outline-none focus:border-blue-500">
                </div>
                <div class="mb-4">
                    <label for="email" class="block mb-1 text-sm font-bold text-gray-700">Your Email</label>
                    <input type="email" id="email" name="email" placeholder="john@example.com" required class="w-full px-3 py-2 border rounded-md focus:outline-none focus:border-blue-500">
                </div>
                <div class="mb-5">
                    <label for="message" class="block mb-1 text-sm font-bold text-gray-700">Your Requirement</label>
                    <textarea id="msg" name="message" rows="2" placeholder="Enter Your Requirement" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:border-blue-500"></textarea>
                </div>

                <a href="#" onclick="sendEmail();"  class="px-4 py-2 font-medium tracking-wide text-white bg-blue-700 rounded-lg animate-bounce focus:animate-none bg-gradient-to-r from-blue-700 to-red-700 hover:animate-none gradient element-to-rotate text-md lg:block btn">
                    Send
                </a>

            </form>
        </div>
    </div>



    
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://smtpjs.com/v3/smtp.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script src="script.js"></script>
    <script src="contact.js"></script>

</html>