
<?php

require('razorpay-php/Razorpay.php');

use Razorpay\Api\Api;


require('../../admin/include/db_confing.php');
require('../../admin/include/essentials.php');


require('../paytm/config_paytm.php');

date_default_timezone_set("Asia/Kolkata");

session_start();

if (!(isset($_SESSION["login"]) && $_SESSION["login"] == true)) {
    redirect("index.php");
}





if (isset($_POST['pay_now']) && $_POST['pay_now'] = 'payOrder') {



    

    if (razorpay_mode == 'test') {

        $razorpay_key = razorpay_test_key;

        $authAPIkey = "Basic " . base64_encode(razorpay_test_key . ":" . razorpay_test_secret_key);
    } else {

        $authAPIkey = "Basic " . base64_encode(razorpay_live_key . ":" . razorpay_live_secret_key);
        $razorpay_key = razorpay_live_key;
    }

    // Set transaction details
    // $order_id = uniqid();
    // $order_id = uniqid();

    $billing_name = $_POST['name'];
    $billing_mobile = $_POST['phonenum'];
    $billing_email = $_POST['email'];
    $shipping_name = $_POST['name'];
    $shipping_mobile = $_POST['phonenum'];
    $shipping_email = $_POST['email'];
    $paymentOption =  $_POST['paymentOption'];
    $payAmount = $_SESSION['room']['payment'];

    // $billing_name = 'yagnesh';
    // $billing_mobile = '74185296302';
    // $billing_email = 'uycgabs@gmail.com';
    // $shipping_name = 'solanki';
    // $shipping_mobile = '7418529630';
    // $shipping_email = 'aksgcb@gmail.com';
    // $paymentOption = "netbanking";
    // $payAmount = 5000;



    $note = "Payment of amount Rs. " . $payAmount;

    $postdata = array(
        "amount" => $payAmount * 100,
        "currency" => "INR",
        "receipt" => $note,
        "notes" => array(
            "notes_key_1" => $note,
            "notes_key_2" => ""
        )
    );

    $api = new Api(razorpay_test_key, razorpay_test_secret_key);
    // Create an order
    $order = $api->order->create($postdata);
    // $curl = curl_init();

    // curl_setopt_array($curl, array(
    //     CURLOPT_URL => 'https://api.razorpay.com/v1/orders',
    //     CURLOPT_RETURNTRANSFER => true,
    //     CURLOPT_ENCODING => '',
    //     CURLOPT_MAXREDIRS => 10,
    //     CURLOPT_TIMEOUT => 0,
    //     CURLOPT_FOLLOWLOCATION => true,
    //     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //     CURLOPT_CUSTOMREQUEST => 'POST',
    //     CURLOPT_POSTFIELDS => json_encode($postdata),
    //     CURLOPT_HTTPHEADER => array(
    //         'Content-Type: application/json',
    //         'Authorization: ' . $authAPIkey
    //     ),
    // ));

    // $response = curl_exec($curl);

    // curl_close($curl);
    // $orderRes = json_decode($response);
    $orderRes = $order;

    if (isset($orderRes->id)) {

        $rpay_order_id = $orderRes->id;

        $dataArr = array(
            'amount' => $payAmount,
            'description' => "Pay bill of Rs. " . $payAmount,
            'rpay_order_id' => $rpay_order_id,
            'name' => $billing_name,
            'email' => $billing_email,
            'mobile' => $billing_mobile
        );

        $ORDER_ID = 'ORD_' . $_SESSION['uId'] . random_int(11111, 9999999);
        $CUST_ID = $_SESSION['uId'];
        $INDUSTRY_TYPE_ID = INDUSTRY_TYPE_ID;
        $CHANNEL_ID = CHANNEL_ID;
        $TXN_AMOUNT = $_SESSION['room']['payment'];

        //insert data
        $frm_data = filteration($_POST);

        $query1 = "INSERT INTO `booking_order`(`user_id`, `room_id`, `check_in`, `check_out`,`order_id`) VALUES (?, ?, ?, ?, ?)";

        insert($query1, [$CUST_ID, $_SESSION['room']['id'], $frm_data['checkin'], $frm_data['checkout'], $ORDER_ID], 'issss');

        $booking_id = mysqli_insert_id($con);

        $query2 = "INSERT INTO `booking_details`(`booking_id`, `room_name`, `price`, `total_pay`, `user_name`, `phonenum`, `address`) VALUES 
         (?, ?, ?, ?, ?, ?, ?)";

        insert($query2, [
            $booking_id,
            $_SESSION['room']['name'],
            $_SESSION['room']['price'],
            $TXN_AMOUNT,
            $frm_data['name'],
            $frm_data['phonenum'],
            $frm_data['address']
        ], 'issssss');


        echo json_encode(['res' => 'success', 'order_number' => $ORDER_ID, 'userData' => $dataArr, 'razorpay_key' => $razorpay_key]);
        exit;

            
          

    } else {
        echo json_encode(['res' => 'error', 'order_id' => $ORDER_ID, 'info' => 'Error with payment']);
        exit;
    }
} else {
    echo json_encode(['res' => 'error']);
    exit;
}
?>   
