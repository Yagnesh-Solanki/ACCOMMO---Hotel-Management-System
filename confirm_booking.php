<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require('include/links.php') ?>
    <title><?php echo $settings_r['site_title']  ?> - CONFIRM BOOKING</title>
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

    <?php

    //    check room id from url is present or not
    //    shutdown mode is active or  
    //    user is logged in or not

    if (!isset($_GET['id']) || $settings_r['shutdown'] == true) {
        redirect('rooms.php');
    } else if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
        redirect('rooms.php');
    }

    //filter and get rooom and user data

    $data = filteration($_GET);

    $room_res = select("SELECT * FROM `rooms` WHERE `id`=? AND `status`=? AND `removed`=?", [$data['id'], 1, 0], 'iii');

    if (mysqli_num_rows($room_res) == 0) {
        redirect('rooms.php');
    }

    $room_data = mysqli_fetch_array($room_res);

    $_SESSION['room'] = [
        "id" => $room_data["id"],
        "name" => $room_data["name"],
        "price" => $room_data["price"],
        "payment" => null,
        "available" => false,
    ];

    $user_res = select("SELECT * FROM `user_cred` WHERE `id`=? LIMIT 1", [$_SESSION['uId']], 'i');
    $user_data = mysqli_fetch_assoc($user_res);

    ?>



    <div class="container">
        <div class="row">

            <div class="col-12 my-5 mb-4 px-4">
                <h2 class="fw-bold">CONFIRM BOOKING</h2>
                <div style="font-size:14px;">
                    <a href="index.php" class="text-secondary text-decoration-none">HOME</a>
                    <span class="text-secondary"> > </span>
                    <a href="rooms.php" class="text-secondary text-decoration-none">ROOMS</a>
                    <a href="#" class="text-secondary text-decoration-none">CONFIRM</a>

                </div>
            </div>

            <div class="col-lg-7 col-md-12 px-4">
                <?php
                $room_thumb = ROOMS_IMG_PATH . "thumbnail.jpg";
                $thumb_q = mysqli_query($con, "SELECT * FROM `room_images` WHERE `room_id`='$room_data[id]' AND `thumb`='1'");

                if (mysqli_num_rows($thumb_q) > 0) {
                    $thumb_res = mysqli_fetch_assoc($thumb_q);
                    $room_thumb = ROOMS_IMG_PATH . $thumb_res['image'];
                }

                echo <<<data
                    <div class="card p-3 shadow-sm rounded">
                        <img src="$room_thumb" class="img-fluid rounded mb-3">
                        <h5>$room_data[name]</h5>
                        <h6>₹$room_data[price] per night</h6>
                    </div>
                data;
                ?>

            </div>

            <div class="col-lg-5 col-mg-12 px-4">
                <div class="card mb-4 border-0 shadow-sm rounded-3">
                    <div class="card-body">

                        <form action='include/razorpay/submitpayment.php' method="POST" id="booking_form">
                            <h6 class="mb-3">BOOKING DETAILS</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Name</label>
                                    <input name="name" type="text" id="name" value="<?php echo $user_data['name'] ?>" class="form-control shadow-none" required>
                                </div>


                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input name="phonenum" type="number" id="phonenum" value="<?php echo $user_data['phonenum'] ?>" class="form-control shadow-none" required>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label>Email</label>
                                    <input type="email" class="form-control shadow-none" id="email" value="<?php echo $user_data['email'] ?>" name="billing_email" id="billing_email" placeholder="Enter email" required="">
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Address</label>
                                    <textarea name="address" value="<?php echo $user_data['address'] ?>" id="address" class="form-control shadow-none" rows="1"></textarea>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Check-in</label>
                                    <input name="checkin" onchange='check_availability()' id="checkin" type="date" class="form-control shadow-none" required>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Check-out</label>
                                    <input name="checkout" onchange='check_availability()' id="checkout" type="date" class="form-control shadow-none" required>
                                </div>

                                <div class="col-12">
                                    <div class="spinner-border text-info mb-3 d-none" id="info_loader" role="status">
                                        <span class="visually-hidden"></span>
                                    </div>

                                    <h6 class="mb-3 text-danger" id="pay_info">Provide Check-in & Check-out date!</h6>

                                    <button name="pay_now" value="payOrder" id="pay_now" class="btn w-100 text-white custom-bg shadow-none mb-1" disabled>Pay Now</button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>



        </div>
    </div>

    <?php require('include/footer.php'); ?>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>
        let booking_form = document.getElementById('booking_form');
        let info_loader = document.getElementById('info_loader');
        let pay_info = document.getElementById('pay_info');

        function check_availability() {
            let checkin_val = booking_form.elements['checkin'].value;
            let checkout_val = booking_form.elements['checkout'].value;

            booking_form.elements['pay_now'].setAttribute('disabled', true);

            if (checkin_val != '' && checkout_val != '') {

                pay_info.classList.add('d-none');
                pay_info.classList.replace('text-dark', 'text-danger');
                info_loader.classList.remove('d-none');

                let data = new FormData();

                data.append('check_availability', '');
                data.append('check_in', checkin_val);
                data.append('check_out', checkout_val);

                let xhr = new XMLHttpRequest();
                xhr.open("POST", "ajax/confirm_booking.php", true);

                xhr.onload = function() {
                    let data = JSON.parse(this.responseText);

                    if (data.status == 'check_in_out_equal') {
                        pay_info.innerText = "You cannot check-out on the same date!"
                    } else if (data.status == 'check_out_earlier') {
                        pay_info.innerText = "Check-out date is earliear than Check-in date!"
                    } else if (data.status == 'check_in_earlier') {
                        pay_info.innerText = "Check-in date is earliear than Today's date!"
                    } else if (data.status == 'unavailable') {
                        pay_info.innerText = "Room not available for this check-in date!"
                    } else {
                        pay_info.innerHTML = "No. of Days: " + data.days + "<br> Total Amount to Pay: ₹" + data.payment;
                        pay_info.classList.replace('text-danger', 'text-dark');
                        booking_form.elements['pay_now'].removeAttribute('disabled');
                    }

                    pay_info.classList.remove('d-none');
                    info_loader.classList.add('d-none');

                }

                xhr.send(data);

            }

        }



        booking_form.addEventListener('submit', function(event) {

            event.preventDefault();



            let callback_url = 'http://localhost/accommo/Accommosem-4/tusharwork/pay_response.php';

            //Pay Amount
            // jQuery(document).ready(function($){

            // jQuery('#PayNow').click(function(e){

            // var paymentOption='';
            // let billing_name = $('#billing_name').val();
            // let billing_mobile = $('#billing_mobile').val();
            // let billing_email = $('#billing_email').val();
            // var shipping_name = $('#billing_name').val();
            // var shipping_mobile = $('#billing_mobile').val();
            // var shipping_email = $('#billing_email').val();
            var paymentOption = "netbanking";
            // var payAmount = $('#payAmount').val();


            // var formData = {
            //     billing_name:billing_name,
            //     billing_mobile:billing_mobile,
            //     billing_email:billing_email,
            //     shipping_name:shipping_name,
            //     shipping_mobile:shipping_mobile,
            //     shipping_email:shipping_email,
            //     paymentOption:paymentOption,
            //     payAmount:payAmount,
            //     action:'payOrder'
            // }


            let billing_name = document.getElementById('name').value;
            let billing_mobile = document.getElementById('phonenum').value;
            let billing_email = document.getElementById('email').value;
            let billing_address = document.getElementById('address').value;
            let billing_checkin = document.getElementById('checkin').value;
            let billing_checkout = document.getElementById('checkout').value;
            let btn = document.getElementById('pay_now').value;

            let data = new FormData();

            data.append('name', billing_name);
            data.append('phonenum', billing_mobile);
            data.append('email', billing_email);
            data.append('address', billing_address);
            data.append('checkin', billing_checkin);
            data.append('checkout', billing_checkout);
            data.append('pay_now', btn);
            data.append('paymentOption', paymentOption);

            var request_url = "include/razorpay/submitpayment.php";

            let xhr = new XMLHttpRequest();
            xhr.open("POST", request_url, true);

            xhr.onload = function() {

                // console.log(JSON.parse(this.responseText));
                // die();

                let data = JSON.parse(this.responseText);

                // if(data.status == 'check_in_out_equal') {
                //     pay_info.innerText = "You cannot check-out on the same date!"
                // }
                // else if(data.status == 'check_out_earlier') {
                //     pay_info.innerText = "Check-out date is earliear than Check-in date!"
                // }
                // else if(data.status == 'check_in_earlier') {
                //     pay_info.innerText = "Check-in date is earliear than Today's date!"
                // }
                // else if(data.status == 'unavailable') {
                //     pay_info.innerText = "Room not available for this check-in date!"
                // }
                // else {
                //     pay_info.innerHTML = "No. of Days: "+data.days+"<br> Total Amount to Pay: ₹"+data.payment;
                //     pay_info.classList.replace('text-danger', 'text-dark');
                //     booking_form.elements['pay_now'].removeAttribute('disabled');
                // }

                // pay_info.classList.remove('d-none');
                // info_loader.classList.add('d-none');

                if (data.res == 'success') {
                    var orderID = data.order_number;
                    var orderNumber = data.order_number;
                    var options = {
                        "key": data.razorpay_key, // Enter the Key ID generated from the Dashboard
                        "amount": data.userData.amount, // Amount is in currency subunits. Default currency is INR. Hence, 50000 refers to 50000 paise
                        "currency": "INR",
                        "name": "ACCOMMO", //your business name
                        "description": data.userData.description,
                        "image": "https://cdn.razorpay.com/logos/GhRQcyean79PqE_medium.png",
                        "order_id": data.userData.rpay_order_id, //This is a sample Order ID. Pass 
                        "handler": function(response) {

                            console.log("res - payment success", response);

                            window.location.replace(callback_url + "?oid=" + orderID + "&rp_payment_id=" + response.razorpay_payment_id + "&rp_signature=" + response.razorpay_signature + "&status=true" + '&razorpay_order_id=' + response.razorpay_order_id);

                        },
                        "modal": {
                            "ondismiss": function() {
                                console.log("res - payment dismiss" + orderID);

                                window.location.replace(callback_url + "?oid=" + orderID + "&status=false");
                            }
                        },

                        "prefill": { //We recommend using the prefill parameter to auto-fill customer's contact information especially their phone number
                            "name": data.userData.name, //your customer's name
                            "email": data.userData.email,
                            "contact": data.userData.mobile //Provide the customer's phone number for better conversion rates 
                        },
                        "notes": {
                            "address": "ACCOMMO"
                        },
                        "config": {
                            "display": {
                                "blocks": {
                                    "banks": {
                                        "name": 'Pay using' + paymentOption,

                                        "instruments": [

                                            {
                                                "method": paymentOption
                                            },
                                        ],
                                    },
                                },
                                "sequence": ['block.banks'],
                                "preferences": {
                                    "show_default_blocks": true,
                                },
                            },
                        },
                        "theme": {
                            "color": "#738276"
                        }

                    };

                    var rzp1 = new Razorpay(options);
                    rzp1.on('payment.failed', function(response) {

                        window.location.replace(callback_url + "?oid=" + orderID + "&reason=" + response.error.description + "&paymentid=" + response.error.metadata.payment_id + "&status=false");

                    });
                    rzp1.open();
                    // e.preventDefault(); 
                }


            }


            xhr.send(data);

            // $.ajax({
            //     type: 'POST',
            //     url:request_url,
            //     data:formData,
            //     dataType: 'json',
            //     encode:true,
            // }).done(function(data){




            // });
            // });
            // });

        })
    </script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

</body>

</html>