

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <?php require('include/links.php')?>
    <title><?php echo $settings_r['site_title']  ?> - HOME</title>
    <style>
        .availabilty-form{
            margin-top: -50px;
            z-index: 2;
            position: relative;
        }
        @media screen and (max-width :575px) {
            .availabilty-form{
            margin-top: 20px;
            padding: 0 30px;
           }  
        }
        

    </style>
</head>
<body class="bg-light">
  
   <?php require('include/header.php'); ?>

   <?php if (!empty($login_success)) : ?>
    <div class="alert alert-success text-center position-fixed w-100" style="top: 10px; z-index: 1050;">
        <?php echo $login_success; ?>
    </div>
<?php endif; ?>

    <!-- carousel -->
    <div class="container-fluid px-lg-4 mt-4">
        <div class="swiper Swiper-container">
            <div class="swiper-wrapper">

            <?php
                $res = selectAll('carousel');

                while($row = mysqli_fetch_assoc($res)) {
                    $path = CAROUSEL_IMG_PATH;
                    echo <<<data
                      
                      <div class="swiper-slide">
                          <img src="$path$row[image]" class="w-100 d-block"/>
                      </div>
                    data;
                  }
            ?>
            </div>
        </div>
    </div>

    <!-- check availabilty form -->

    <div class="container availabilty-form">
        <div class="row">
            <div class="clo-lg-12 bg-white shadow p-4 rounded">
                <h5 class="mb-4">Check Booking Availabilty</h5>
                <form action="rooms.php">
                    <div class="row align-items-end">
                        <div class="col-lg-3 mb-3">
                            <label class="form-label " style="font-weight: 500; " >Check-In</label>
                            <input type="date" class="form-control shadow-none" name="checkin" required>   
                        </div>
                        <div class="col-lg-3 mb-3">
                            <label class="form-label " style="font-weight: 500; " >Check-Out</label>
                            <input type="date" class="form-control shadow-none" name="checkout" required>   
                        </div>
                        <div class="col-lg-3 mb-3">
                            <label class="form-label " style="font-weight: 500; " >Adult</label>
                            <select class="form-select shadow-none" name="adult"> 
                                <?php
                                  $guests_q = mysqli_query($con,"SELECT MAX(adult) AS `max_adult` , MAX(children) AS `max_children` from `rooms` WHERE `status`='1' AND `removed`='0'");

                                  $guests_res = mysqli_fetch_assoc($guests_q);

                                  for($i = 1; $i <= $guests_res['max_adult']; $i++) {
                                    echo"<option value='$i'>$i</option>";
                                  }
                                ?>
                                
                               
                            </select>
                        </div>

                        <input type="hidden" name="check_availability">

                        <div class="col-lg-2 mb-3">
                            <label class="form-label " style="font-weight: 500; " >Children</label>
                            <select class="form-select shadow-none" name="children">

                                <?php
                                  $guests_q = mysqli_query($con,"SELECT MAX(adult) AS `max_adult` , MAX(children) AS `max_children` from `rooms` WHERE `status`='1' AND `removed`='0'");

                                  $guests_res = mysqli_fetch_assoc($guests_q);

                                  for($i = 1; $i <= $guests_res['max_children']; $i++) {
                                    echo"<option value='$i'>$i</option>";
                                  }
                                ?>

                                
                            </select>
                        </div>
                        <div class="col-lg-1 mb-lg-3 mt-2">
                            <button type="submit" class="btn text-white custom-bg shadow-none">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--Our Rooms-->
    <h2 class="mt-5 pt-5 mb-4 text-center fw-bold h-font">OUR ROOMS</h2>
     
        <div class="container">
            <div class="row">

            <?php 
                $room_res = select("SELECT * FROM `rooms` WHERE `status`=? AND `removed`=? ORDER BY `id` DESC  LIMIT 3", [1, 0], 'ii');

                while($room_data = mysqli_fetch_assoc($room_res)) {
                //get features of room

                    $fea_q = mysqli_query($con, "SELECT f.name FROM `features` f INNER Join `room_features` rfea ON f.id = rfea.features_id WHERE rfea.room_id = '$room_data[id]'");

                    $features_data = "";
                    while($fea_row = mysqli_fetch_assoc($fea_q)) {
                        $features_data .= "<span class='badge rounded-pill bg-light text-dark text-wrap me-1 mb-1'>
                        $fea_row[name]
                        </span>";
                    }

                    
                    //get facilities of room

                    $fac_q = mysqli_query($con, "SELECT f.name FROM `facilities` f INNER Join `room_facilities` rfac ON f.id = rfac.facilities_id WHERE rfac.room_id = '$room_data[id]'");

                    $facilities_data = "";
                    while($fac_row = mysqli_fetch_assoc($fac_q)) {
                        $facilities_data .= "<span class='badge rounded-pill bg-light text-dark text-wrap'>
                        $fac_row[name]
                        </span>";
                    }

                    //get thumbnail of image

                    $room_thumb = ROOMS_IMG_PATH."thumbnail.jpg";
                    $thumb_q = mysqli_query($con, "SELECT * FROM `room_images` WHERE `room_id`='$room_data[id]' AND `thumb`='1'");

                    if(mysqli_num_rows($thumb_q) > 0) {
                        $thumb_res = mysqli_fetch_assoc($thumb_q);
                        $room_thumb = ROOMS_IMG_PATH.$thumb_res['image'];
                    }

                    $book_btn = '';

                    if(!$settings_r['shutdown']) {
                        $login = 0;
                        if(isset($_SESSION['login']) && $_SESSION['login'] == true) {
                            $login = 1;
                        }
                        $book_btn = "<button onclick='checkLoginToBook($login, $room_data[id])' class='btn btn-sm text-white custom-bg shadow-none'>Book Now</button>";
                    } 

                    $rating_q = "SELECT AVG(rating) AS `avg_rating` FROM `rating_review`
                        WHERE `room_id`='$room_data[id]' ORDER BY `sr_no` DESC LIMIT 20";

                    $rating_res = mysqli_query($con, $rating_q);
                    
                    $rating_fetch = mysqli_fetch_assoc($rating_res);

                    $rating_data = "";

                    if($rating_fetch["avg_rating"] != NULL) {

                        $rating_data .= '<div class="rating mb-4">
                                        <h6 class="mb-1">Rating</h6>
                                        <span class="badge rounded-pill bg-light">';
                        
                        for( $i = 0; $i < $rating_fetch['avg_rating']; $i++){
                            $rating_data .= '<i class="bi bi-star-fill text-warning"></i> ';

                        }

                        $rating_data .= "</span>
                            </div> ";
                    }


                    //print room card

                    echo<<<data

                        <div class="col-lg-4 col-md-6 my-3">
                            <div class="card border-0 shadow" style="max-width: 350px; margin: auto;">
                                <img src="$room_thumb" class="card-img-top">
                                <div class="card-body">
                                    <h5>$room_data[name]</h5>
                                    <h6 class="mb-4">₹$room_data[price] per night</h6>
                                    <div class="features mb-4">
                                        <h6 class="mb-1">Features</h6>
                                        $features_data
                                    </div>
                                    <div class="facilities mb-4">
                                        <h6 class="mb-1">Facilities</h6>
                                        $facilities_data
                                    </div>
                                    <div class="guest mb-4">
                                        <h6 class="mb-1">Guest</h6>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap ">$room_data[adult] Audults</span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap ">$room_data[children] Children</span>
                                    </div>

                                    $rating_data
                                    
                                    <div class="d-flex justify-content-evenly mb-2">
                                    $book_btn
                                        <a href="room_details.php?id=$room_data[id]" class="btn btn-sm btn-outline-dark">More Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    data;

                }
            ?>
               
            </div>
        </div>
            <div class="col-lg-12  text-center mt-5">
                <a href="rooms.php" class="btn btn-sm btn-outline-dark rounded-0">More Rooms >></a>
            </div>

    <!--our Facilities-->
            <h2 class="mt-5 pt-5 mb-4 text-center fw-bold h-font">OUR Facilities</h2>
            <div class="container">
                <div class="row justify-content-evenly px-lg-0 px-md-0 px-5">

                    <?php
                        $res = mysqli_query($con, "SELECT * FROM `facilities` ORDER BY `id` DESC LIMIT 5");
                        $path = FACILITIES_IMG_PATH;

                        while($row = mysqli_fetch_assoc($res)) {
                            echo<<<data

                            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
                                <img src="$path$row[icon]" width="60px">
                                <h5>$row[name]</h5>
                            </div>

                            data;
                        }
                    ?>

                    
                    <div class="col-lg-12 text-center mt-5">
                        <a href="facilities.php" class="btn btn-sm btn-outline-dark rounded-0">More Facilities >></a>
                    </div>
                </div>
            </div>  
        </div>
    </div>

            </div>
        </div>
    </div>
    <!--Testimonials-->
        <h2 class="mt-5 pt-5 mb-4 text-center fw-bold h-font">TESTIMONIALS</h2> 
        <div class="container mt-5">
            <div class="swiper swiper-testimonials">

                <div class="swiper-wrapper mb-5">

                <?php

                    $review_q = "SELECT rr.*, uc.name AS uname, uc.profile, r.name AS rname FROM `rating_review` rr
                    INNER JOIN `user_cred` uc ON rr.user_id = uc.id
                    INNER JOIN `rooms` r ON rr.room_id = r.id
                     ORDER BY `sr_no` DESC LIMIT 10";

                    $review_res = mysqli_query($con, $review_q);
                    $img_path = USERS_IMG_PATH;

                    if(mysqli_num_rows($review_res) == 0) {
                       echo 'No review yet!';
                    }
                    else {
                        while($row = mysqli_fetch_assoc($review_res)) {
                            $stars = "<i class='bi bi-star-fill text-warning'></i>";

                            for($i = 0; $i < $row['rating']; $i++) {
                                $stars .= " <i class='bi bi-star-fill text-warning'></i> ";
                            }

                            echo<<<slides
                                <div class="shadow-sm swiper-slide bg-white p-4">
                                    <div class="profile d-flex align-item-center mb-3">
                                        <img src="$img_path$row[profile]" class="rounded-circle" loading='lazy' width="30px">
                                        <h6 class="m-0 ms-2 mt-2">$row[uname]</h6>
                                    </div>
                                    <p> 
                                        $row[review]
                                    </p>
                                    <div class="rating">
                                        $stars
                                        
                                    </div>
                                </div>
                            slides;
                        }
                    }


                ?>

              
                </div>
                <div class="swiper-pagination"></div>
              </div>
              <div class="col-lg-12 text-center mt-5">
                <a href="about.php" class="btn btn-sm btn-outline-dark rounded-0">Know More >></a>
            </div>
        </div>

    <!--Reach us-->

    
        <h2 class="mt-5 pt-5 mb-4 text-center fw-bold h-font">REACH US</h2>
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-8 p-4 mb-lg-0 mb-3 bg-white rounded">
                    <iframe class="w-100 rounded" height="320" src="<?php echo $contact_r['iframe'] ?>" height="450"  loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="col-lg-4 col-md-4 ">
                    <div class="bg-white p-4 rounded mb-4">
                        <h5>Call Us</h5>
                        <a href="tel: +<?php echo $contact_r['pn1'] ?>" class="d-inline-block mb-2 text-decoration-none text-dark">
                            <i class="bi bi-telephone-outbound-fill"></i>+<?php echo $contact_r['pn1'] ?>
                        </a>
                        <br>

                        <?php

                            if($contact_r['pn2']!= ''){
                                echo<<<data

                                <a href="tel: +$contact_r[pn2]" class="d-inline-block mb-2 text-decoration-none text-dark">
                                    <i class="bi bi-telephone-outbound-fill"></i>+$contact_r[pn2]?>
                                </a><br>
                                data;
                            }
                        ?>
                    </div>
                    <div class="bg-white p-4 rounded mb-4 ">
                        <h5>Follow Us</h5>

                        <?php
                            if($contact_r['tw']!= ''){
                                echo<<<data
                                <a href="$contact_r[tw]" class="d-inline-block mb-3">
                                    <span class="badge bg-light text-dark fs-6 p-2">
                                        <i class="bi bi-twitter-x me-1 "></i> Twitter
                                    </span>
                                </a>
                                <br>
                                data;

                            }
                        ?>


                        <a href="<?php echo $contact_r['fb'] ?>" class="d-inline-block mb-2 ">
                            <span class="badge bg-light text-dark fs-6 p-2">
                                <i class="bi bi-facebook me-1"></i> Facebook
                            </span>
                        </a><br>
                        <a href="<?php echo $contact_r['insta'] ?>" class="d-inline-block  ">
                            <span class="badge bg-light text-dark fs-6 p-2">
                                <i class="bi bi-instagram me-1 "></i> Instagram
                            </span>
                        </a>
                    </div>  
                    </div>
                </div>
            </div>
        </div> 

    <!-- password reset odal -->
        <div class="modal fade" id="recoverymodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form id="recovery-form">
                        <div class="modal-header">
                            <h5 class="modal-title d-flex align-items-center" >
                                <i class="bi bi-shield-lock fs-3 me-2"></i>Set Up New Password
                            </h5>
                        </div>
                        <div class="modal-body">
                         
                            <div class="mb-4">
                                <label class="form-label">New Password</label>
                                <input type="password" name="pass" required class="form-control shadow-none" >
                                <input type="hidden" name="email">
                                <input type="hidden" name="token">
                            </div>
                            
                            <div class="mb-2 text-end">
                                <button type="button" class="btn shadow-none me-2" data-bs-dismiss="modal">
                                    CANCEL
                                </button>
                    
                                <button type="submit" class="btn btn-dark shadow-none"> SUBMIT</button>
                            </div>
                        </div>
                    </form>
                
                </div>
            </div>
        </div>
         
     <?php require('include/footer.php'); ?>

     <?php

     
     if(isset($_GET['account_recovery'])){
        $data = filteration($_GET);

        $t_date = date('Y-m-d');

        $query = select("SELECT * FROM `user_cred` WHERE `email`=? AND `token`=? AND `t_expire`=? LIMIT 1", [$data['email'], $data['token'], $t_date], 'sss');

        if(mysqli_num_rows($query) == 1){
            
            echo<<<showModal
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    var myModal = document.getElementById('recoverymodal');

                    myModal.querySelector("input[name='email']").value = '$data[email]';
                    myModal.querySelector("input[name='token']").value = '$data[token]';

                    var modal = bootstrap.Modal.getOrCreateInstance(myModal);
                    modal.show();
                });
            </script>
            showModal;


        } else {
            alert("error", "Invalid or Expire Link!");
        }
     }
     
    
     ?>
  


<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js">

    </script>

<script>
     document.addEventListener("DOMContentLoaded", function() {
         // Select the alert element
         var alertElement = document.querySelector('.alert');
         
         // Check if the alert exists on the page
         if (alertElement) {
             
             setTimeout(function() {
                 alertElement.remove();
     
             }, 2000); 
         }
     });



        var swiper = new Swiper(".Swiper-container", {
            spaceBetween: 30,
            effect: "fade",
            loop: true,
            autoplay: {
            delay: 3500,
            desableOnInteraction: false,  
            }
            },
        );

        var swiper = new Swiper(".swiper-testimonials", {
            effect: "coverflow",
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: "auto",
            slidesPerView:"3",
            loop: true,
            coverflowEffect: {
                rotate: 50,
                stretch: 0,
                depth: 100,
                modifier: 1,
                slideShadows: false,
            },
            pagination: {
                el: ".swiper-pagination",
            },
            breakpoints: {
                320: {
                    slidesPerView: 1,
                },
                640: {
                    slidesPerView: 1,
                },
                768: {
                    slidesPerView: 2,
                },
                1024: {
                    slidesPerView: 3,
                },
            }
        });


        let recovery_form = document.getElementById('recovery-form');

        recovery_form.addEventListener('submit', (e) => {
            e.preventDefault();

            let data = new FormData();

            data.append('email', recovery_form.elements['email'].value);
            data.append('token', recovery_form.elements['token'].value);
            data.append('pass', recovery_form.elements['pass'].value);
            data.append('recover_user', '');

            var myModal = document.getElementById('recoverymodal');
            var modal = bootstrap.Modal.getInstance(myModal);
            modal.hide();

            let xhr = new XMLHttpRequest();
            xhr.open("POST","ajax/login_register.php",true);
            
            xhr.onload = function()
            {
               if(this.responseText.trim() == 'failed') {
                alert('error', "Account Reset Failed!");
               } else {
                alert('success', "Account Reset Successfully!");
                recovery_form.reset();
               }

            }
            xhr.send(data);
        });


    </script>
</body>
</html>
 


 