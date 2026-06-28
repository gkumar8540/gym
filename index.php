<?php
session_start();
require('code/connDB.php');
require('code/codeDB.php');
include('pages/header.php');
$action = '';
$result="";
if( isset ($_POST['action'])) {
    $action=$_POST['action'];
} else if ( isset ($_GET['action'])) {
    $action=$_GET['action'];
} else {
    $action="home";
}
switch ($action)
{
    case "aboutus":
        include "./pages/aboutus.php";
        break;
    case "classes":
        $data= getClasses();
        include "./pages/classes.php";
        break;
    case "insert":
        if(isset($_POST)){
            $data=$_POST;
            $rs = insert($data);
            if($rs==1){
                $result="congrats, You registered Successfuly!<br>".
                "Email for Sign in :- ".$data["cemail"].
                "<br>Password :- ".$data["cpwd"];
            }else{
                $result="Database Error!!!";
            }
        }else{
            $result = "Form Input Error!!!";
        }
        include "./pages/confirmation.php";
        break;


    case "home":
        $data= getClasses();

        include('pages/home.php');        
        break;
    case "contact":
        include('pages/contact.php');        
        break;
        
    case "signin":
        include('pages/signin.php');        
        break;
    case "gallery":
        include('pages/gallery.php');        
        break;
    case "joinus":
        include('pages/joinus.php');        
        break;            
    case "login":
        include('pages/login.php');        
        break;            
        case "logout":
            session_destroy();
            $result="You logged out successfully!!!";
            include('./pages/confirmation.php');        
            break;
        case "loginCheck":
    
            $email=$_POST["cemail"];
            $pwd=$_POST["cpwd"];
            $rs=signIncheck($email,$pwd);
            if($rs==''){
                $result="Invalid Username and Password!!!!!";
                include "./pages/confirmation.php";
            }
            else{
                $_SESSION['myUser']=$email;
                $data=getTraineeInfo($email);
                include "./pages/tpanel.php";
            }
            break;
                
    default :
        echo "link  error";
        break;
}
include('pages/footer.php');
?>
