<?php
  require('include/essentials.php');
  require('include/db_confing.php');
  // adminLogin();  

  

?>
<!-- <!DOCTYPE html> -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin panel - Rooms</title>
    <?php
     require('include/links.php');
    ?>
</head>
<body class="bg-light">
    
   <?php require('include/header.php') ?>

   <div class="container-fluid" id="main-content">
      <div class="row">
          <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">ROOMS</h3>

            <div class="card border-0 shadow-sm mb-4" >
              <div class="card-body">

              <div class="text-end mb-4">
                  
                  <button type="button" class="btn btn-dark btn-sm shadow-none" data-bs-toggle="modal" data-bs-target="#add-room">
                   <i class="bi bi-plus-square me-2"></i>Add
                  </button>
              </div>
               
            <div class="table-responsive-lg" style="height: 450px; overflow-y: scroll;">
              <table class="table table-hover border text-center" style="table-layout: fixed;">
                  <thead>
                    <tr class="bg-dark text-light">
                      <th scope="col">#</th>
                      <th scope="col">Name</th>
                      <th scope="col">Area</th>
                      <th scope="col">Guests</th>
                      <th scope="col">Price</th>
                      <th scope="col">Quantity</th>
                      <th scope="col">Status</th>
                      <th scope="col" style="width: 12%;">Action</th>

                    </tr>
                  </thead>
                 <tbody id="room-data">
                  
                
                 </tbody>
                </table>
            </div>

              </div>
            </div>


                    </div>
                </div>
            </div>


     <!-- Add Room MODAL -->

    <div class="modal fade" id="add-room" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">


              <div class="modal-dialog modal-lg">
                <form id="add_room_form" autocomplete="off">
                  <div class="modal-content">
                      <div class="modal-header">
                      <h5 class="modal-title">Add Room</h5> 
                    </div>

                    <div class="modal-body">
                      <div class="row">

                        <div class="col-md-6 mb-3">
                          <label class="form-label fw-bold">Name</label>
                          <input type="text" name="name" class="form-control shadow-none" required >
                        </div>
                        <div class="col-md-6 mb-3">
                          <label class="form-label fw-bold">Area</label>
                          <input type="number" min="1" name="area" class="form-control shadow-none" required >
                        </div>
                        <div class="col-md-6 mb-3">
                          <label class="form-label fw-bold">Price</label>
                          <input type="number" min="1" name="price" class="form-control shadow-none" required >
                        </div>
                        <div class="col-md-6 mb-3">
                          <label class="form-label fw-bold">Quantity</label>
                          <input type="number" min="1" name="quantity" class="form-control shadow-none" required >
                        </div>
                        <div class="col-md-6 mb-3">
                          <label class="form-label fw-bold">Adult (Max.)</label>
                          <input type="number" min="1" name="adult" class="form-control shadow-none" required >
                        </div>
                        <div class="col-md-6 mb-3">
                          <label class="form-label fw-bold">Children (Max.)</label>
                          <input type="number" min="1" name="children" class="form-control shadow-none" required >
                        </div>
                        <div class="col-12 nb-3">
                            <label class="form-label fw-bold">Features</label>
                            <div class="row">
                              <?php
                                $res = selectAll('features');
                                while($opt = mysqli_fetch_assoc($res)) {
                                  echo "<div class='col-md-3 mb-1' >
                                          <label>
                                           <input type='checkbox' name='features' value='$opt[id]' class='form-check-input shadow-none'>
                                           $opt[name]
                                          </label>
                                        </div>
                                  ";
                                }
                              ?>

                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label fw-bold">Facilities</label>
                            <div class="row">
                              <?php
                                $res = selectAll('facilities');
                                while($opt = mysqli_fetch_assoc($res)) {
                                  echo "<div class='col-md-3 mb-1' >
                                          <label>
                                           <input type='checkbox' name='facilities' value='$opt[id]' class='form-check-input shadow-none'>
                                           $opt[name]
                                          </label>
                                        </div>
                                  ";
                                }
                              ?>

                            </div>
                        </div>
                        <div class="col-12 nb-3">
                          <label class="form-label fw-bold">Description</label>
                          <textarea name="desc" class="form-control shadow-none" rows="4" required></textarea>

                        </div>

                      </div>
                     
                      
                    </div>

                    <div class="modal-footer">
                      <button type="reset" class="btn text-secondary" data-bs-dismiss="modal">CANCEL</button>
                      <button type="submit" onclick="" class="btn custom-bg text-white">SUBMIT</button>
                    </div>

                  </div>
                </form>
              </div>
    </div>
     

     <!-- dit Room MODAL -->

    <div class="modal fade" id="edit-room" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">


      <div class="modal-dialog modal-lg">
          <form id="edit_room_form" autocomplete="off">
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title">edit Room</h5> 
              </div>

              <div class="modal-body">
                <div class="row">

                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Name</label>
                    <input type="text" name="name" class="form-control shadow-none" required >
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Area</label>
                    <input type="number" min="1" name="area" class="form-control shadow-none" required >
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Price</label>
                    <input type="number" min="1" name="price" class="form-control shadow-none" required >
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Quantity</label>
                    <input type="number" min="1" name="quantity" class="form-control shadow-none" required >
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Adult (Max.)</label>
                    <input type="number" min="1" name="adult" class="form-control shadow-none" required >
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Children (Max.)</label>
                    <input type="number" min="1" name="children" class="form-control shadow-none" required >
                  </div>
                  <div class="col-12 nb-3">
                      <label class="form-label fw-bold">Features</label>
                      <div class="row">
                        <?php
                          $res = selectAll('features');
                          while($opt = mysqli_fetch_assoc($res)) {
                            echo "<div class='col-md-3 mb-1' >
                                    <label>
                                    <input type='checkbox' name='features' value='$opt[id]' class='form-check-input shadow-none'>
                                    $opt[name]
                                    </label>
                                  </div>
                            ";
                          }
                        ?>

                      </div>
                  </div>
                  <div class="col-12 mb-3">
                      <label class="form-label fw-bold">Facilities</label>
                      <div class="row">
                        <?php
                          $res = selectAll('facilities');
                          while($opt = mysqli_fetch_assoc($res)) {
                            echo "<div class='col-md-3 mb-1' >
                                    <label>
                                    <input type='checkbox' name='facilities' value='$opt[id]' class='form-check-input shadow-none'>
                                    $opt[name]
                                    </label>
                                  </div>
                            ";
                          }
                        ?>

                      </div>
                  </div>
                  <div class="col-12 nb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="desc" class="form-control shadow-none" rows="4" required></textarea>

                  </div>

                  <input type="hidden" name="room_id">

                </div>
              
                
              </div>

              <div class="modal-footer">
                <button type="reset" class="btn text-secondary" data-bs-dismiss="modal">CANCEL</button>
                <button type="submit" onclick="" class="btn custom-bg text-white ">SUBMIT</button>
              </div>

            </div>
          </form>
        </div>
    </div>

<!-- Manage image sroom modal -->

<div class="modal fade" id="room-images" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      
      <!-- Modal Header -->
      <div class="modal-header">
        <h5 class="modal-title">Room name</h5>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body">
        <div id="image-alert"></div>
        <!-- Form Section -->
        <div class="border-bottom border-3 pb-3 mb-4">
          <form id="add_image_form">
            <label class="form-label fw-bold">Add Image</label>
            <input type="file" name="image" accept=".jpg, .png, .webp, .jpeg" class="form-control shadow-none mb-3" required>
            
            <input type="hidden" name="room_id">
            <button type="submit" class="btn custom-bg text-white">ADD</button>
          </form>
        </div>

        <!-- Table Section -->
        <div class="table-responsive-lg" style="height: 350px; overflow-y: auto;">
          <table class="table table-hover border text-center" style="table-layout: fixed;">
            <thead class="bg-dark text-light sticky-top">
              <tr>
                <th scope="col" style="width: 60%;">Image</th>
                <th scope="col">Thumb</th>
                <th scope="col">Delete</th>
              </tr>
            </thead>
            <tbody id="room-image-data"></tbody>
          </table>
        </div>



      </div>
    </div>
  </div>
</div>

      <?php require('include/scripts.php');?>

   <script src="scripts/rooms.js"></script>

   
</body>
</html>