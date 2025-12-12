<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <?php require('include/links.php')?>
    <title><?php echo $settings_r['site_title']  ?> - ABOUT</title>

    <style>
      .box:hover{
        border-top-color: #007aff !important ;
      }
    </style>
   
   
</head>
<body class="bg-light">
  
   <?php require('include/header.php'); ?>

   <div class="my-5 px-4">
      <h2 class="fw-bold h-font text-center">ABOUT US</h2>
        <div class="h-line bg-dark"></div>
          <p class="text-center mt-3">Welcome to Accommo, where comfort meets elegance in a warm and inviting atmosphere
          </p>
   </div>

   <div class="container">
    <div class="row justify-content-between align-items-center">
      <div class="col-lg-6 col-md-5 mb-4 order-lg-1 order-md-1 order-2">
       <!-- <h3 class="mb-3">
          Lorem ipsum dolor sit.
        </h3>-->
        <p>Welcome to Accommo, where we pride ourselves on offering an exceptional experience for every guest. Our accommodations are designed with your comfort and convenience in mind, providing a perfect blend of luxury and warmth.</p>
        <h3>
        Our Rooms:
        </h3>
        <p>
        Each of our elegantly appointed rooms reflects a commitment to quality and comfort. Whether you choose a Superior Room, Deluxe Room, Guest Room, or Single Room, you will find modern amenities, stylish decor, and stunning views to enhance your stay. We ensure that every detail is thoughtfully curated to create a relaxing atmosphere.
        </p>
      </div>
      <div class="col-lg-5 col-md-5 mb-4 order-lg-2 order-md-2 order-1">
        <img src="images/about/about-2.jpg" class="w-100">
      </div>
    </div>
   </div>

   <div class="conteiner mt-5 p-4">
    <div class="row">
      <div class="col-lg-3 col-md-6 mb-4 px-4 ">
        <div class="bg-white rounded shadow p-4 border-top border-4 text-center  box">
          <img src="images/about/hotel.svg" width="70px">
          <h4 class="mt-3">100 ROOMS</h4>
        </div>    
      </div>
      <div class="col-lg-3 col-md-6 mb-4 px-4 ">
        <div class="bg-white rounded shadow p-4 border-top border-4 text-center  box">
          <img src="images/about/customers.svg" width="70px">
          <h4 class="mt-3">200+ CUSTOMERS</h4>
        </div>    
      </div>
      <div class="col-lg-3 col-md-6 mb-4 px-4 ">
        <div class="bg-white rounded shadow p-4 border-top border-4 text-center  box">
          <img src="images/about/rating.svg" width="70px">
          <h4 class="mt-3">150+ REVIES</h4>
        </div>    
      </div>
      <div class="col-lg-3 col-md-6 mb-4 px-4 ">
        <div class="bg-white rounded shadow p-4 border-top border-4 text-center  box">
          <img src="images/about/staff.svg" width="70px">
          <h4 class="mt-3">200+ STAFF</h4>
        </div>    
      </div>
      
    </div>
   </div>

  <h4 class="my-5 fw-bold h-font text-center">MANAGEMENT TEAM</h4>
   
  <div class="container px-4">
    <div class="swiper mySwiper">
      <div class="swiper-wrapper mb-5">

      <?php
        $about_r = selectAll('team_details');
        $path = ABOUT_IMG_PATH;

        while($row = mysqli_fetch_assoc($about_r)) {
          echo<<<data
          <div class="swiper-slide bg-white text-center overflow-hidden rounded">
            <img src="$path$row[picture]" class="w-100">
            <h5 class="mt-2">$row[name]</h5>
          </div>
          data;
        }
      ?>



        <div class="swiper-slide bg-white text-center overflow-hidden rounded">
          <img src="images/about/team-2.jpeg" class="w-100">
          <h5 class="mt-2">Manager</h5>
        </div>
        <div class="swiper-slide bg-white text-center overflow-hidden rounded">
          <img src="images/about/team-2.jpeg" class="w-100">
          <h5 class="mt-2">Assistant Manager:</h5>
        </div>
        <div class="swiper-slide bg-white text-center overflow-hidden rounded">
          <img src="images/about/team-2.jpeg" class="w-100">
          <h5 class="mt-2">Housekeeping Manager:</h5>
        </div>
        <div class="swiper-slide bg-white text-center overflow-hidden rounded">
          <img src="images/about/team-2.jpeg" class="w-100">
          <h5 class="mt-2">Random Name</h5>
        </div>
        <div class="swiper-slide bg-white text-center overflow-hidden rounded">
          <img src="images/about/team-2.jpeg" class="w-100">
          <h5 class="mt-2">Random Name</h5>
        </div>
        <div class="swiper-slide bg-white text-center overflow-hidden rounded">
          <img src="images/about/team-2.jpeg" class="w-100">
          <h5 class="mt-2">Random Name</h5>
        </div>
        <div class="swiper-slide bg-white text-center overflow-hidden rounded">
          <img src="images/about/team-2.jpeg" class="w-100">
          <h5 class="mt-2">Random Name</h5>
        </div>
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>

         
     <?php require('include/footer.php'); ?>
  
     <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Initialize Swiper -->
    <script>
      var swiper = new Swiper(".mySwiper", {
        spaceBetween:40,
        pagination: {
          el: ".swiper-pagination",
          dynamicBullets: true,
        },
        breakpoints: {
        320: {
            slidesPerView: 1,
        },
        640: {
            slidesPerView: 1,
        },
        768: {
            slidesPerView: 3,
        },
        1024: {
            slidesPerView: 3,
        },
      }
      });
    </script>
</body>
</html>
 


 