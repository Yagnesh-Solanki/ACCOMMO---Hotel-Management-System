<?php


    define('SITE_URL', 'http://127.0.0.1/accommo/');
    define('ABOUT_IMG_PATH', SITE_URL.'Accommosem-4/mainwork/images/about/');
    define('CAROUSEL_IMG_PATH', SITE_URL.'Accommosem-4/mainwork/images/carousel/');
    define('FACILITIES_IMG_PATH', SITE_URL.'Accommosem-4/mainwork/images/facilities/');
    define('ROOMS_IMG_PATH', SITE_URL.'Accommosem-4/mainwork/images/rooms/');
    define('USERS_IMG_PATH', SITE_URL.'Accommosem-4/mainwork/images/users/');

    //backend
    define('UPLOAD_IMAGE_PATH', $_SERVER['DOCUMENT_ROOT'].'/ACCOMMO/Accommosem-4/mainwork/images/');
    define('ABOUT_FOLDER', 'about/');
    define('CAROUSEL_FOLDER', 'carousel/');
    define('FACILITIES_FOLDER', 'facilities/');
    define('ROOMS_FOLDER', 'rooms/');
    define('USERS_FOLDER', 'users/');

    define('SENDGRID_API_KEY',"your sendgrid api key here");
    define('SENDGRID_EMAIL',"your verified sendgrid email here");
    define('SENDGRID_NAME',"Accommo");

    
 
    function alert($type,$msg)
    {
        $bs_class = ($type == "success") ? "alert-success" : "alert-danger";
        echo <<<alert
            <div class="alert $bs_class alert-dismissible fade show custom-alert" role="alert">
                <strong class="me-3">$msg</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        alert;
    }

    function adminLogin()
    {
        session_start();
        if(!(isset($_SESSION['adminLogin']) && $_SESSION['adminLogin']==true))
        {
            echo"<script> window.location.href='index.php' </script>";
        }
        exit;
        // session_regenerate_id(true);
    }

    function redirect($url)
    {
     echo"<script>window.location.href='$url';</script>";
     exit;
    }

    function uploadImage($image, $folder) {
        $valid_mine = ['image/jpeg', 'image/png', 'image/webp'];
        $img_mine = $image['type'];

        if(!in_array($img_mine, $valid_mine)) {
            return 'inv_img';  
        }
        else if(($image['size']/(1024*1024))>2) {
            return 'inv_size';
        }
        else {
            $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
            $rname = 'IMG_'.random_int(11111,99999).".$ext";

            $img_path = UPLOAD_IMAGE_PATH.$folder.$rname;
            if(move_uploaded_file($image['tmp_name'],$img_path)) {
                return $rname;
            }
            else {
                return 'upd_failed';
            }

        }
    }

    function deleteImage($image, $folder) {
        
    
        // Safety check: ensure file exists and is a file (not a directory)
        if(unlink(UPLOAD_IMAGE_PATH.$folder.$image)) {
            return true;
        }
    
        return false;
    }
    

    function uploadSVGImage($image, $folder) {
        $valid_mine = ['image/svg+xml'];
        $img_mine = $image['type'];

        if(!in_array($img_mine, $valid_mine)) {
            return 'inv_img';  
        }
        else if(($image['size']/(1024*1024))>1) {
            return 'inb_size';
        }
        else {
            $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
            $rname = 'IMG_'.random_int(11111,99999).".$ext";

            $img_path = UPLOAD_IMAGE_PATH.$folder.$rname;
            if(move_uploaded_file($image['tmp_name'],$img_path)) {
                return $rname;
            }
            else {
                return 'upd_failed';
            }

        }
    }

    function uploadUserImage($image) {
        $valid_mime = ['image/jpeg', 'image/png', 'image/webp'];
        $img_mime = mime_content_type($image['tmp_name']);
    
        if (!in_array($img_mime, $valid_mime)) {
            return 'inv_img';
        }
    
        // Generate a new name with correct extension
        $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
        $rname = 'IMG_' . random_int(11111, 99999) . "." . $ext;
    
        $img_path = UPLOAD_IMAGE_PATH . USERS_FOLDER . $rname;
    
        // Move the uploaded file directly
        if (move_uploaded_file($image['tmp_name'], $img_path)) {
            return $rname;
        } else {
            return 'upd_failed';
        }
    
    
    }

?>