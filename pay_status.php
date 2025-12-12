<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require('include/links.php') ?>
    <title><?php echo $settings_r['site_title']  ?> - BOOKING STATUS</title>
    <style>
        .pop:hover {
            border-top-color: #007aff !important;
            transform: scale(1.04);
            transition: all 0.7s;
        }

        .custom-bg {
            background-color: #007aff;
            border: 1px solid #007aff;
        }

        .custom-bg:hover {
            background-color: #0356d3;
            border-color: #0356d3;
        }
    </style>

</head>

<body class="bg-light">

    <?php require('include/header.php'); ?>

    



    <div class="container">
        <div class="row">

            <div class="col-12 my-5 mb-3 px-4">
                <h2 class="fw-bold">PAYMENT STATUS</h2>

            </div>

            <?php

            $frm_data = filteration($_GET);

            if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
                redirect('index.php');
            }

            $booking_q = "SELECT bo.*, bd.* FROM `booking_order` bo
            INNER JOIN `booking_details` bd ON bo.booking_id=bd.booking_id
            WHERE bo.order_id=? AND bo.user_id=? AND bo.booking_status != ?";

            $booking_res = select($booking_q, [$frm_data['order'], $_SESSION['uId'], 'pending'], 'sis');

            if (mysqli_num_rows($booking_res) == 0) {
                redirect('index.php');
            }

            $booking_fetch = mysqli_fetch_array($booking_res);
            
            

            if ($booking_fetch['trans_status'] == 'TXN_SUCCESS') {
                echo <<<data
                    <div class="col-12 px-4">
                        <p class="fw-bold alert alert-success">
                            <i class="bi bi-check-circle-fill"></i>
                            Payment done! Booking Successful.
                            <br><br>
                            <a href="bookings.php">Go To Bookings</a>
                        </p>
                    </div>

                data;
            } else {
                echo <<<data
                    <div class="col-12 px-4">
                        <p class="fw-bold alert alert-danger">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            Payment failed! $booking_fetch[trans_res_msg]
                            <br><br>
                            <a href="bookings.php">Go To Bookings</a>
                        </p>
                    </div>

                data;
            }

            ?>





        </div>
    </div>

    <?php require('include/footer.php'); ?>



    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

</body>

</html>