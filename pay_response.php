<?php


require('./include/razorpay/razorpay-php/Razorpay.php');

use Razorpay\Api\Api;


require('admin/include/db_confing.php');
require('admin/include/essentials.php');


require('include/paytm/config_paytm.php');
// require('include/paytm/encdec_paytm.php');

date_default_timezone_set("Asia/Kolkata");

session_start();
unset($_SESSION["room"]);



function regenerate_session($uid)
{
    $user_q = select("SELECT * FROM `user_cred` WHERE `id`=? LIMIT 1", [$uid], 'i');

    $user_fetch = mysqli_fetch_assoc($user_q);

    $_SESSION['login'] = true;
    $_SESSION['uId'] = $user_fetch['id'];
    $_SESSION['uName'] = $user_fetch['name'];
    $_SESSION['uPic'] = $user_fetch['profile'];
    $_SESSION['uPhone'] = $user_fetch['phonenum'];
}

if (!(isset($_SESSION["login"]) && $_SESSION["login"] == true)) {
    redirect("index.php");
}


$api = new Api(razorpay_test_key, razorpay_test_secret_key);

// Check if payment is successful
$success = true;

$error = null;
$paramList = $_GET;

// Get the payment ID and the signature from the callback
$payment_id = isset($paramList['rp_payment_id']) ? $paramList['rp_payment_id'] : '';
$razorpay_signature = isset($paramList['rp_signature']) ? $paramList['rp_signature'] : '';
$razorpay_order_id = isset($paramList['razorpay_order_id']) ? $paramList['razorpay_order_id'] : '';


try {
    // Verify the payment
    $attributes = array(
        'razorpay_order_id' => $razorpay_order_id,
        'razorpay_payment_id' => $payment_id,
        'razorpay_signature' => $razorpay_signature
    );
    $api->utility->verifyPaymentSignature($attributes);
} catch (\Razorpay\Api\Errors\SignatureVerificationError $e) {
    $success = false;
    $error = 'Razorpay Signature Verification Failed';
}




// header("Pragma: no-cache");
// header("Cache-Control: no-cache");
// header("Expires: 0");

// $paytmChecksum = "";
// $paramList = array();

// $isValidChecksum = "FALSE";

// $paytmChecksum = isset($_POST["CHECKSUMHASH"]) ? $_POST["CHECKSUMHASH"] : ""; //Sent by Paytm pg

//Verify all parameters received from Paytm pg to your application. Like MID received from paytm pg is same as your application�s MID, TXN_AMOUNT and ORDER_ID are same as what was sent by you to Paytm PG for initiating transaction etc.
// $isValidChecksum = verifychecksum_e($paramList, PAYTM_MERCHANT_KEY, $paytmChecksum); //will return TRUE or FALSE string.

if ($success) {

    $payment = $api->payment->fetch($payment_id);


    // You can access payment details like $payment->amount, $payment->status, etc.
    $amount_paid = $payment->amount / 100; // Convert amount from paise to rupees

    $slct_query = "SELECT `booking_id`, `user_id` FROM `booking_order` WHERE `order_id`='$paramList[oid]'";

    $slct_res = mysqli_query($con, $slct_query);

    if (mysqli_num_rows($slct_res) == 0) {
        redirect("index.php");
    }

    $slct_fetch = mysqli_fetch_assoc($slct_res);

    if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
        //regenerate session
        regenerate_session($slct_fetch['user_id']);
    }

    if ($paramList["status"] == "true") {

        $upd_query = "UPDATE `booking_order` SET `booking_status`='booked',
                `trans_id`='$payment->id', `trans_amt`='$amount_paid',
                `trans_status`='TXN_SUCCESS', `trans_resp_msg`='$payment->description'
                WHERE `booking_id`='$slct_fetch[booking_id]'";

        mysqli_query($con, $upd_query);
    } else {

        $upd_query = "UPDATE `booking_order` SET `booking_status`='$payment->error_description',
                `trans_id`='$payment->id', `trans_amt`='$amount_paid',
                `trans_status`='TXN_FAILED', `trans_resp_msg`='$payment->description'
                WHERE `booking_id`='$slct_fetch[booking_id]'";

        mysqli_query($con, $upd_query);
    }
    redirect("pay_status.php?order=" . $paramList['oid']);
} else {
    redirect("index.php");
    
}
