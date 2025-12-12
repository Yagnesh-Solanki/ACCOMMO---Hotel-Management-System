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
    <title>Admin panel - Features & Facilities</title>
    <?php
     require('include/links.php');
    ?>
</head>
<body class="bg-light">
    
   <?php require('include/header.php') ?>

   <div class="container-fluid" id="main-content">
      <div class="row">
          <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">FEATURES & FACILITIES</h3>

            <div class="card border-0 shadow-sm mb-4" >
              <div class="card-body">

              <div class="d-flex align-items-center justify-content-between mb-3">
                  <h5 class="card-title m-0">Features</h5>
                  <button type="button" class="btn btn-dark btn-sm shadow-none" data-bs-toggle="modal" data-bs-target="#feature-s">
                   <i class="bi bi-plus-square me-2"></i>Add
                  </button>
              </div>
               
            <div class="table-responsive-md" style="height: 350px; overflow-y: scroll;">
              <table class="table table-hover border" style="table-layout: fixed;">
                  <thead>
                    <tr class="bg-dark text-light">
                      <th scope="col">#</th>
                      <th scope="col">Name</th>
                      <th scope="col" style="width: 12%;">Action</th>
                    </tr>
                  </thead>
                 <tbody id="features-data">
                  
                
                 </tbody>
                </table>
            </div>

              </div>
            </div>

            <!-- facilities -->

            <div class="card border-0 shadow-sm mb-4" >
              <div class="card-body">

              <div class="d-flex align-items-center justify-content-between mb-3">
                  <h5 class="card-title m-0">Facilities</h5>
                  <button type="button" class="btn btn-dark btn-sm shadow-none" data-bs-toggle="modal" data-bs-target="#facility-s">
                   <i class="bi bi-plus-square me-2"></i>Add
                  </button>
              </div>
               
            <div class="table-responsive-md" style="height: 350px; overflow-y: scroll;">
              <table class="table table-hover border" style="table-layout: fixed;">
                  <thead>
                    <tr class="bg-dark text-light">
                      <th scope="col">#</th>
                      <th scope="col">Icon</th>
                      <th scope="col">Name</th>
                      <th scope="col" width="40%">Description</th>
                      <th scope="col" style="width: 12%;">Action</th>
                    </tr>
                  </thead>
                 <tbody id="facilities-data">
                  
                
                 </tbody>
                </table>
            </div>



              

              </div>
            </div>

          </div>
      </div>
   </div>


     <!-- FEATUREE MODAL -->

      <div class="modal fade" id="feature-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
              <div class="modal-dialog">
                <form id="feature_s_form">
                  <div class="modal-content">
                    
                    <div class="modal-header">
                      <h5 class="modal-title">Add Feature</h5> 
                    </div>

                    <div class="modal-body">
                      <div class="mb-3">
                        <label class="form-label fw-bold">Name</label>
                        <input type="text" name="feature_name" class="form-control shadow-none" required >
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
     
   
   
   
            <?php require('include/scripts.php');?>

    <!-- FACILITY MODAL -->
    <div class="modal fade" id="facility-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
              <div class="modal-dialog">
                <form id="facility_s_form">
                  <div class="modal-content">
                    
                    <div class="modal-header">
                      <h5 class="modal-title">Add Facility Member</h5> 
                    </div>

                    <div class="modal-body">
                      <div class="mb-3">
                        <label class="form-label fw-bold">Name</label>
                        <input type="text" name="facility_name" class="form-control shadow-none" required >
                      </div>
                      <div class="mb-3">
                        <label class="form-label fw-bold">Icon</label>
                        <input type="file" name="facility_icon" id="facility_icon_inp" accept=".svg" class="form-control shadow-none" required >
                      </div>
                      <div class="mb-3">
                         <label class="form-label">Description</label>
                          <textarea name='facility_desc' class="form-control" rows="3"></textarea>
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

   
   
            <script src="scripts/features_facilities.js"></script>

   
</body>
</html>