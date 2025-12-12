<?php
  require('include/essentials.php');
  // adminLogin();

?>
<!-- <!DOCTYPE html> -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin panel - Carousel</title>
    <?php
     require('include/links.php');
    ?>
</head>
<body class="bg-light">
    
   <?php require('include/header.php') ?>

   <div class="container-fluid" id="main-content">
      <div class="row">
          <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">CAROUSEL</h3>

          
              <!--  CAROUSEL SECTION -->

            <div class="card border-0 shadow-sm mb-4" >
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <h5 class="card-title m-0">Images</h5>
                  <button type="button" class="btn btn-dark btn-sm shadow-none" data-bs-toggle="modal" data-bs-target="#carousel-s">
                   <i class="bi bi-plus-square me-2"></i>Add
                  </button>
                </div>

                <div class="row" id="carousel-data">
                  <div class="col-md-2 mb-3">
                    <div class="card bg-dark text-white">
                      <img src="../images/about/team.jpg" class="card-img" >
                      <div class="card-img-overlay text-end">
                        <button type="button" class="btn btn-danger btn-sm shadow-none">
                          <i class="bi bi-trash me-1"></i>Delete
                        </button>
                      </div>
                      <p class="card-text text-center px-3 py-2">Random name</p>
                    </div>
                  </div>
                </div>
                

              </div>
            </div>


              <!-- CAROUSEL TEAM MODAL -->

            <div class="modal fade" id="carousel-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
              <div class="modal-dialog">
                <form id="carousel_s_form">
                  <div class="modal-content">
                    
                    <div class="modal-header">
                      <h5 class="modal-title">Add Image</h5> 
                    </div>

                    <div class="modal-body">
                      
                      <div class="mb-3">
                        <label class="form-label fw-bold">Picture</label>
                        <input type="file" name="carousel_picture" id="carousel_picture_inp" accept=".jpg, .png, .webp, .jpeg" class="form-control shadow-none" required >
                      </div>
                    </div>

                    <div class="modal-footer">
                      <button type="button" onclick=" carousel_picture.value=''" class="btn text-secondary" data-bs-dismiss="modal">CANCEL</button>
                      <button type="submit" onclick="" class="btn custom-bg text-white">SUBMIT</button>
                    </div>

                  </div>
                </form>
              </div>
            </div>


          </div>
      </div>
   </div>
     
    <?php require('include/scripts.php');?>

    <script src='scripts/carousel.js'></script>
</body>
</html>