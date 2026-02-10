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


//import database
include("connection.php");





if($_POST){

    $result= $database->query("select * from webuser");

    $fname=$_SESSION['personal']['fname'];
    $lname=$_SESSION['personal']['lname'];
    $name=$fname." ".$lname;
    $address=$_SESSION['personal']['address'];
    $nic=$_SESSION['personal']['nic'];
    $dob=$_SESSION['personal']['dob'];
    $email=$_POST['newemail'];
    $tele=$_POST['tele'];
    $newpassword=$_POST['newpassword'];
    $cpassword=$_POST['cpassword'];
    
    if ($newpassword==$cpassword){
        $sqlmain= "select * from webuser where email=?;";
        $stmt = $database->prepare($sqlmain);
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result->num_rows==1){
            $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Already have an account for this Email address.</label>';
        }else{
            //TODO
            $database->query("insert into patient(pemail,pname,ppassword, paddress, pnic,pdob,ptel) values('$email','$name','$newpassword','$address','$nic','$dob','$tele');");
            $database->query("insert into webuser values('$email','p')");

            //print_r("insert into patient values($pid,'$email','$fname','$lname','$newpassword','$address','$nic','$dob','$tele');");
            $_SESSION["user"]=$email;
            $_SESSION["usertype"]="p";
            $_SESSION["username"]=$fname;

            header('Location: patient/index.php');
            $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;"></label>';
        }
        
    }else{
        $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Password Conformation Error! Reconform Password</label>';
    }



    
}else{
    //header('location: signup.php');
    $error='<label for="promter" class="form-label"></label>';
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
        
    <title>Create Account</title>
    <style>
        .container{
            animation: transitionIn-X 0.5s;
        }
    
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
        
        table[border="0"] {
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
        
        td {
            width: 100% !important;
        }
        
        /* Button container row */
        tr:nth-child(15) {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        tr:nth-child(15) td {
            flex: 1;
            min-width: 120px;
        }
        
        /* Error message styling */
        .form-label[style*="color:rgb(255, 62, 62)"] {
            font-size: 0.85rem !important;
            padding: 10px 12px;
            background-color: rgba(255, 62, 62, 0.05);
            border-radius: 6px;
            margin: 10px 0;
            line-height: 1.4;
            display: block;
            text-align: center !important;
        }
        
        /* Prevent zoom on input focus for iOS */
        @media screen and (max-width: 768px) {
            input[type="email"],
            input[type="tel"],
            input[type="password"],
            input[type="text"] {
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
        
        /* Adjust pattern for mobile */
        input[type="tel"] {
            min-height: 44px; /* Minimum touch target size */
        }
        
        /* Stack buttons vertically on small screens */
        @media (max-width: 480px) {
            tr:nth-child(15) {
                flex-direction: column;
                gap: 5px;
            }
            
            tr:nth-child(15) td {
                width: 100% !important;
            }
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
        tr:nth-child(15) {
            flex-direction: column;
        }
        
        tr:nth-child(15) td {
            width: 100% !important;
        }
    }
    
    /* For tablets and medium screens */
    @media (min-width: 769px) and (max-width: 1024px) {
        .container {
            width: 70% !important;
            padding: 40px 20px !important;
        }
        
        table[border="0"] {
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
</head>
<body>
    <center>
    <div class="container">
        <table border="0" style="width: 69%;">
            <tr>
                <td colspan="2">
                    <p class="header-text">Let's Get Started</p>
                    <p class="sub-text">It's Okey, Now Create User Account.</p>
                </td>
            </tr>
            <tr>
                <form action="" method="POST" >
                <td class="label-td" colspan="2">
                    <label for="newemail" class="form-label">Email: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="email" name="newemail" class="input-text" placeholder="Email Address" required>
                </td>
                
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="tele" class="form-label">Mobile Number: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="tel" name="tele" class="input-text"  placeholder="ex: 0712345678" pattern="[0]{1}[0-9]{9}" >
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="newpassword" class="form-label">Create New Password: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="password" name="newpassword" class="input-text" placeholder="New Password" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="cpassword" class="form-label">Conform Password: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="password" name="cpassword" class="input-text" placeholder="Conform Password" required>
                </td>
            </tr>
     
            <tr>
                
                <td colspan="2">
                    <?php echo $error ?>

                </td>
            </tr>
            
            <tr>
                <td>
                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input type="submit" value="Sign Up" class="login-btn btn-primary btn">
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
<script>
    // JavaScript for better mobile experience
    document.addEventListener('DOMContentLoaded', function() {
        // Prevent zoom on input focus (iOS)
        document.addEventListener('touchstart', function() {}, {passive: true});
        
        // Add focus styles for better accessibility
        const inputs = document.querySelectorAll('.input-text');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.style.borderColor = '#4a90e2';
                this.style.boxShadow = '0 0 0 3px rgba(74, 144, 226, 0.1)';
            });
            input.addEventListener('blur', function() {
                this.style.borderColor = '#ddd';
                this.style.boxShadow = 'none';
            });
        });
        
        // Handle orientation change
        window.addEventListener('orientationchange', function() {
            setTimeout(function() {
                window.scrollTo(0, 0);
            }, 100);
        });
        
        // Real-time password validation
        const password = document.querySelector('input[name="newpassword"]');
        const confirmPassword = document.querySelector('input[name="cpassword"]');
        
        function validatePasswords() {
            if (password.value && confirmPassword.value) {
                if (password.value !== confirmPassword.value) {
                    confirmPassword.style.borderColor = 'rgb(255, 62, 62)';
                    confirmPassword.style.boxShadow = '0 0 0 3px rgba(255, 62, 62, 0.1)';
                } else {
                    confirmPassword.style.borderColor = '#4CAF50';
                    confirmPassword.style.boxShadow = '0 0 0 3px rgba(76, 175, 80, 0.1)';
                }
            }
        }
        
        if (password && confirmPassword) {
            password.addEventListener('input', validatePasswords);
            confirmPassword.addEventListener('input', validatePasswords);
        }
    });
</script>

</html>