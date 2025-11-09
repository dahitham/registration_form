<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = htmlspecialchars($_POST['fname']);
    $lname = htmlspecialchars($_POST['lname']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $dob = htmlspecialchars($_POST['dob']);
    $gender = htmlspecialchars($_POST['gender']);
    $course = htmlspecialchars($_POST['course']);
    $address = htmlspecialchars($_POST['address']);

    echo "
    <html>
    <head>
        <title>Registration Successful</title>
        <style>
            body {
                font-family: Poppins, sans-serif;
                background: linear-gradient(135deg, #2575fc, #6a11cb);
                color: white;
                display: flex;
                align-items: center;
                justify-content: center;
                height: 100vh;
                margin: 0;
            }
            .result-box {
                background: rgba(255,255,255,0.1);
                padding: 30px 50px;
                border-radius: 20px;
                backdrop-filter: blur(8px);
                text-align: left;
                width: 400px;
            }
            h2 {
                text-align: center;
                margin-bottom: 20px;
                color: #fff;
            }
            p {
                line-height: 1.6;
                font-size: 16px;
            }
            strong {
                color: #ffeb3b;
            }
        </style>
    </head>
    <body>
        <div class='result-box'>
            <h2>Registration Details</h2>
            <p><strong>First Name:</strong> $fname</p>
            <p><strong>Last Name:</strong> $lname</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Date of Birth:</strong> $dob</p>
            <p><strong>Gender:</strong> $gender</p>
            <p><strong>Course Applied:</strong> $course</p>
            <p><strong>Address:</strong> $address</p>
        </div>
    </body>
    </html>";
} else {
    echo "Invalid request!";
}
?>
