<?php
    require('admin/include/db_confing.php');
    require('admin/include/essentials.php');

    if(isset($_GET['email_confirmation'])) {
        $data = filteration($_GET);

        $query = select("SELECT * FROM `user_cred` WHERE `email`=? AND `token`=? LIMIT 1", [$data['email'], $data['token']], 'ss');

        if(mysqli_num_rows($query) == 1) {

            $fetch = mysqli_fetch_assoc($query);

            if($fetch['is_verified'] == 1) {
                echo "<script>alert('Email alredy verified!')</script>";
            }
            else {
                $update = update("UPDATE `user_cred` SET `is_verified`=? WHERE `id`=?", [1, $fetch['id']], 'ii');
                if($update) {
                    echo "<script>alert('Email verification successfully!')</script>";
                } else {
                    echo "<script>alert('Email verification failed, server down!')</script>";

                }
                redirect('index.php');
            }
            redirect('index.php');
        }
        else {
            echo"<script>alert('invalid link!')</script>";
            redirect('index.php');

        }
    }

?>