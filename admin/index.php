 <?php
require('include/db_confing.php');
require('include/essentials.php');

session_start();
if((isset($_SESSION['adminLogin']) && $_SESSION['adminLogin']==true))
{
   redirect('dashboard.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login Panel</title>
   
    <?php require('include/links.php'); ?>
    <style>
        .custom-bg{
        background-color: #007aff ;
        border: 1px solid #007aff ;
      }
      .custom-bg:hover{
        background-color:  #0356d3 ;
        border-color: #0356d3  ;
       }
       div.login-form{
        position: absolute;
        top: 50%;
        left:  50%;
        transform: translate(-50%,-50%);
        width: 400px;
       }
    </style>
</head>
<body class="bg-light">
    <div class="login-form text-center rounded bg-white shadow overflow-hidden">
        <form method="POST" >
            <h4 class="bg-dark text-white py-3">ADMIN LOGIN PANEL</h4>
            <div class="p-4">
                <div class="mb-3">
                    <input name="admin_name" required type="text" class="form-control text-center" placeholder="Admin name" >
                </div>
                <div class="mb-4">
                    <input name="admin_pass" required type="password" class="form-control mb-3 text-center" placeholder="Password">
                    <button name="login" type="submit" class="btn text-white custom-bg " >LOGIN</button>
                </div>
            </div>
        </form>
    </div>


 <?php
    if(isset($_POST['login']))
    {   
        $frm_data = filteration($_POST);
       
        $query = "SELECT*FROM `admin_cred` WHERE `admin_name`=? AND `admin_pass`=?";
        $values = [$frm_data['admin_name'],$frm_data['admin_pass']];

        $res =  select($query,$values,"ss");
        if($res->num_rows==1)
        {
            $row = mysqli_fetch_assoc($res);
            $_SESSION['adminLogin'] = true;
            $_SESSION['adminId'] = $row['sr_no'];
            redirect('dashboard.php');
        }
        else
        {
           alert('error','Login failed - Invalide Credentials!');
        }
    }
 ?>   
    

 <?php require('include/scripts.php') ?>
</body>
</html>


