
function sendEmail() {

    // alert("ok");

    var name = document.getElementById("name");
    var mobile = document.getElementById("mobile");
    var email = document.getElementById("email");
    var msg = document.getElementById("msg");

    const bodyMessage = `Fukk Name: ${name.value}<br> Mobile Number: ${mobile.value}<br> Email: ${email.value}<br> Message: ${msg.value}`;


    //    alert(name.value);

    var f = new FormData();

    f.append("name", name.value);
    f.append("mobile", mobile.value);
    f.append("email", email.value);
    f.append("msg", msg.value);


    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if ((request.readyState == 4) & (request.status == 200)) {
            var response = request.responseText;
            // alert(response);

            if (response == "Please Enter Your Name") {
                swal("OCTASOFT", "Please Enter Your Name", "warning");

            } else if (response == "Name Must Contain LOWER THAN 50 Characters.") {
                swal("OCTASOFT", "Name Must Contain LOWER THAN 50 Characters.", "warning");

            } else if (response == "Please Enter Your Mobile Number") {
                swal("OCTASOFT", "Please Enter Your Mobile Number", "warning");

            } else if (response == "Mobile Number Must Contain LOWER THAN 10 Characters.") {
                swal("OCTASOFT", "Mobile Number Must Contain LOWER THAN 10 Characters.", "warning");

            } else if (response == "Invalid Mobile Number.") {
                swal("OCTASOFT", "Invalid Mobile Number.", "error");

            } else if (response == "Please Enter Your Email") {
                swal("OCTASOFT", "Please Enter Your Email", "warning");

            } else if (response == "Email Address Must Contain LOWER THAN 100 characters.") {
                swal("OCTASOFT", "Email Address Must Contain LOWER THAN 100 characters.", "warning");

            } else if (response == "Invalid Email Address.") {
                swal("OCTASOFT", "Invalid Email Address.", "error");

            } else if (response == "Please Enter Your Message") {
                swal("OCTASOFT", "Please Enter Your Message", "warning");

            }else{

                if(response == "success"){

                    Email.send({
                        SecureToken: "f4ebf995-b137-48ea-8cdc-4a8f8665e426",
                        Username: "octasoft.lk@gmail.com",
                        Password: "E78B2C167A3E4801443626F11FFDD53585BD",
                        To: 'octasoft.lk@gmail.com',
                        From: "octasoft.lk@gmail.com",
                        Subject: "OCTASOFT Message Center",
                        Body: bodyMessage
                    });

                    swal("OCTASOFT", "Successfully Your Message Send.", "success");
                

                }

            }
        }


    }
    request.open("POST", "contactProcess.php", true);
    request.send(f);

}