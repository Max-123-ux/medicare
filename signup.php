<?php

//learn from w3schools.com
//Unset all the server side variables

session_start();

$_SESSION["user"]="";
$_SESSION["usertype"]="";

// Set the new timezone
date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');

$_SESSION["date"]=$date;



if($_POST){

    

    $_SESSION["personal"]=array(
        'fname'=>$_POST['fname'],
        'lname'=>$_POST['lname'],
        'address'=>$_POST['address'],
        'nic'=>$_POST['nic'],
        'dob'=>$_POST['dob']
    );


    print_r($_SESSION["personal"]);
    header("location: create-account.php");




}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/signup.css">
        
    <title>Sign Up</title>

    <style>
    /* Responsive CSS for mobile devices */
    @media (max-width: 768px) {
        .container {
            width: 100% !important;
            padding: 20px 15px !important;
            margin: 0 !important;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        table {
            width: 100% !important;
            max-width: 500px;
            margin: 0 auto !important;
            border-spacing: 0 10px;
        }
        
        .header-text {
            font-size: 1.8rem !important;
            margin: 10px 0 5px 0 !important;
            text-align: center;
        }
        
        .sub-text {
            font-size: 0.9rem !important;
            text-align: center;
            margin: 5px 0 20px 0 !important;
            padding: 0 10px;
            line-height: 1.4;
        }
        
        .label-td {
            padding: 8px 5px !important;
            display: block;
            width: 100% !important;
        }
        
        .form-label {
            font-size: 0.95rem !important;
            text-align: left;
            display: block;
            margin-bottom: 5px;
            padding-left: 2px;
        }
        
        .input-text {
            width: 100% !important;
            padding: 12px 15px !important;
            font-size: 1rem !important;
            box-sizing: border-box;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin: 0 !important;
        }
        
        .login-btn {
            width: 100% !important;
            padding: 14px !important;
            font-size: 1rem !important;
            margin: 10px 0 !important;
            border-radius: 8px;
            cursor: pointer;
        }
        
        .hover-link1 {
            font-size: 0.9rem !important;
        }
        
        /* Stack form rows properly on mobile */
        tr {
            display: flex;
            flex-wrap: wrap;
            width: 100%;
            margin-bottom: 5px;
        }
        
        /* First name & Last name side by side on mobile */
        tr:nth-child(4) td,
        tr:nth-child(5) td {
            width: 48% !important;
            flex: 0 0 48%;
        }
        
        tr:nth-child(4) td:first-child {
            margin-right: 4%;
        }
        
        /* Make reset and next buttons stack on small screens */
        @media (max-width: 480px) {
            tr:nth-child(4) td,
            tr:nth-child(5) td {
                width: 100% !important;
                flex: 0 0 100%;
            }
            
            tr:nth-child(4) td:first-child {
                margin-right: 0;
                margin-bottom: 10px;
            }
        }
        
        /* Button container row */
        tr:nth-child(13) {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        tr:nth-child(13) td {
            flex: 1;
            min-width: 120px;
        }
        
        /* Prevent zoom on input focus for iOS */
        @media screen and (max-width: 768px) {
            input[type="text"],
            input[type="date"],
            input[type="email"],
            input[type="password"] {
                font-size: 16px !important;
            }
        }
        
        /* Better focus states for mobile */
        .input-text:focus {
            outline: none;
            border-color: #4a90e2;
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
        }
        
        /* Improve button tap target */
        .login-btn {
            -webkit-tap-highlight-color: transparent;
        }
        
        /* Make links easier to tap */
        .hover-link1 {
            display: inline-block;
            padding: 5px 0;
        }
        
        /* Adjust date input for mobile */
        input[type="date"] {
            min-height: 44px; /* Minimum touch target size */
        }
    }
    
    /* For very small screens */
    @media (max-width: 480px) {
        .container {
            padding: 15px 10px !important;
        }
        
        .header-text {
            font-size: 1.6rem !important;
        }
        
        .sub-text {
            font-size: 0.85rem !important;
            padding: 0 5px;
        }
        
        .input-text {
            padding: 10px 12px !important;
            font-size: 0.95rem !important;
        }
        
        .login-btn {
            padding: 12px !important;
            font-size: 0.95rem !important;
        }
        
        /* Stack buttons vertically on very small screens */
        tr:nth-child(13) {
            flex-direction: column;
        }
        
        tr:nth-child(13) td {
            width: 100% !important;
        }
    }
    
    /* For tablets and medium screens */
    @media (min-width: 769px) and (max-width: 1024px) {
        .container {
            width: 70% !important;
            padding: 40px 20px !important;
        }
        
        table {
            width: 80% !important;
        }
        
        .header-text {
            font-size: 2.2rem !important;
        }
        
        .sub-text {
            font-size: 1.1rem !important;
        }
    }
</style>

<script>
    // JavaScript for better mobile experience
    document.addEventListener('DOMContentLoaded', function() {
        // Prevent zoom on input focus (iOS)
        document.addEventListener('touchstart', function() {}, {passive: true});
        
        // Add focus styles for better accessibility
        const inputs = document.querySelectorAll('.input-text');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });
        
        // Handle orientation change
        window.addEventListener('orientationchange', function() {
            setTimeout(function() {
                window.scrollTo(0, 0);
            }, 100);
        });
        
        // Format date input for mobile (set max date to today)
        const dobInput = document.querySelector('input[name="dob"]');
        if (dobInput) {
            const today = new Date().toISOString().split('T')[0];
            dobInput.setAttribute('max', today);
        }
    });
</script>
    
</head>
<body>
    <center>
    <div class="container">
        <table border="0">
            <tr>
                <td colspan="2">
                    <p class="header-text">Let's Get Started</p>
                    <p class="sub-text">Add Your Personal Details to Continue</p>
                </td>
            </tr>
            <tr>
                <form action="" method="POST" >
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Name: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input type="text" name="fname" class="input-text" placeholder="First Name" required>
                </td>
                <td class="label-td">
                    <input type="text" name="lname" class="input-text" placeholder="Last Name" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="address" class="form-label">Address: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="text" name="address" class="input-text" placeholder="Address" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="nic" class="form-label">NIC: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="text" name="nic" class="input-text" placeholder="NIC Number" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="dob" class="form-label">Date of Birth: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="date" name="dob" class="input-text" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                </td>
            </tr>

            <tr>
                <td>
                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input type="submit" value="Next" class="login-btn btn-primary btn">
                </td>

            </tr>
            <tr>
                <td colspan="2">
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Already have an account&#63; </label>
                    <a href="login.php" class="hover-link1 non-style-link">Login</a>
                    <br><br><br>
                </td>
            </tr>

                    </form>
            </tr>
        </table>

    </div>
</center>
</body>
</html>