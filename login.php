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

        $email=$_POST['useremail'];
        $password=$_POST['userpassword'];
        
        $error='<label for="promter" class="form-label"></label>';

        $result= $database->query("select * from webuser where email='$email'");
        if($result->num_rows==1){
            $utype=$result->fetch_assoc()['usertype'];
            if ($utype=='p'){
                //TODO
                $checker = $database->query("select * from patient where pemail='$email' and ppassword='$password'");
                if ($checker->num_rows==1){


                    //   Patient dashbord
                    $_SESSION['user']=$email;
                    $_SESSION['usertype']='p';
                    
                    header('location: patient/index.php');

                }else{
                    $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Wrong credentials: Invalid email or password</label>';
                }

            }elseif($utype=='a'){
                //TODO
                $checker = $database->query("select * from admin where aemail='$email' and apassword='$password'");
                if ($checker->num_rows==1){


                    //   Admin dashbord
                    $_SESSION['user']=$email;
                    $_SESSION['usertype']='a';
                    
                    header('location: admin/index.php');

                }else{
                    $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Wrong credentials: Invalid email or password</label>';
                }


            }elseif($utype=='d'){
                //TODO
                $checker = $database->query("select * from doctor where docemail='$email' and docpassword='$password'");
                if ($checker->num_rows==1){


                    //   doctor dashbord
                    $_SESSION['user']=$email;
                    $_SESSION['usertype']='d';
                    header('location: doctor/index.php');

                }else{
                    $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Wrong credentials: Invalid email or password</label>';
                }

            }
            
        }else{
            $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">We cant found any acount for this email.</label>';
        }






        
    }else{
        $error='<label for="promter" class="form-label">&nbsp;</label>';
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
    <link rel="stylesheet" href="css/login.css">
        
    <title>Login</title>

    <style>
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
                max-width: 400px;
                margin: 0 auto !important;
                border-spacing: 0;
                border-collapse: collapse;
            }
            
            .header-text {
                font-size: 1.8rem !important;
                margin: 20px 0 10px 0 !important;
                text-align: center;
            }
            
            .sub-text {
                font-size: 0.9rem !important;
                text-align: center;
                margin: 10px 0 20px 0 !important;
                padding: 0 10px;
                line-height: 1.4;
            }
            
            .label-td {
                padding: 8px 0 !important;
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
            }
            
            .login-btn {
                width: 100% !important;
                padding: 14px !important;
                font-size: 1rem !important;
                margin: 15px 0 !important;
                border-radius: 8px;
                cursor: pointer;
            }
            
            .hover-link1 {
                font-size: 0.9rem !important;
            }
            
            /* Make form rows stack properly */
            tr {
                display: block;
                width: 100%;
                margin-bottom: 5px;
            }
            
            td {
                display: block;
                width: 100% !important;
                text-align: left;
                padding: 0;
            }
            
            /* Error message styling */
            .form-label[style*="color:rgb(255, 62, 62)"] {
                font-size: 0.85rem !important;
                padding: 8px 12px;
                background-color: rgba(255, 62, 62, 0.05);
                border-radius: 6px;
                margin: 5px 0;
                line-height: 1.4;
                display: block;
                text-align: center !important;
            }
            
            /* Form body container */
            .form-body {
                background: white;
                padding: 20px;
                border-radius: 12px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
                margin: 15px 0;
            }
            
            /* Adjust spacing for small screens */
            br {
                display: none;
            }
            
            .sub-text + a {
                margin-left: 5px;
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
            
            .form-body {
                padding: 15px;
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
        
        /* Prevent zoom on input focus for iOS */
        @media screen and (max-width: 768px) {
            input[type="email"],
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

    </style>
    
</head>
<body>
    <center>
    <div class="container">
        <table border="0" style="margin: 0;padding: 0;width: 60%;">
            <tr>
                <td>
                    <p class="header-text">Welcome Back!</p>
                </td>
            </tr>
        <div class="form-body">
            <tr>
                <td>
                    <p class="sub-text">Login with your details to continue</p>
                </td>
            </tr>
            <tr>
                <form action="" method="POST" >
                <td class="label-td">
                    <label for="useremail" class="form-label">Email: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input type="email" name="useremail" class="input-text" placeholder="Email Address" required>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <label for="userpassword" class="form-label">Password: </label>
                </td>
            </tr>

            <tr>
                <td class="label-td">
                    <input type="Password" name="userpassword" class="input-text" placeholder="Password" required>
                </td>
            </tr>


            <tr>
                <td><br>
                <?php echo $error ?>
                </td>
            </tr>

            <tr>
                <td>
                    <input type="submit" value="Login" class="login-btn btn-primary btn">
                </td>
            </tr>
        </div>
            <tr>
                <td>
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Don't have an account&#63; </label>
                    <a href="signup.php" class="hover-link1 non-style-link">Sign Up</a>
                    <br><br><br>
                </td>
            </tr>
                        
                        
    
                        
                    </form>
        </table>

    </div>
</center>
</body>
</html>
