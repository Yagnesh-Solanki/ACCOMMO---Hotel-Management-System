<?php

define('PAYTM_ENVIRONMENT', 'TEST'); // PROD
define('PAYTM_MERCHANT_KEY', 'xxxxxxxxxxxxxxxxxxxxxxxx'); //Change this constant's value with Merchant key received from Paytm.
define('PAYTM_MERCHANT_MID', 'RleGah48431499588464'); //Change this constant's value with MID (Merchant ID) received from Paytm.
define('PAYTM_MERCHANT_WEBSITE', 'xxxxxxx'); //Change this constant's value with Website name received from Paytm.
define('INDUSTRY_TYPE_ID', 'Retail'); //  



define('CHANNEL_ID', 'WEB'); //
define('CALLBACK_URL', 'http://localhost/accommo/Accommosem-4/tusharwork/pay_response.php');

$PAYTM_STATUS_QUERY_NEW_URL = 'https://securegw-stage.paytm.in/merchant-status/getTxnStatus';
$PAYTM_TXN_URL = 'https://securegw-stage.paytm.in/theia/processTransaction';

if (PAYTM_ENVIRONMENT == 'PROD') {
	$PAYTM_STATUS_QUERY_NEW_URL = 'https://securegw-stage.paytm.in/merchant-status/getTxnStatus';
	$PAYTM_TXN_URL = 'https://securegw-stage.paytm.in/theia/processTransaction';
}

define('PAYTM_REFUND_URL', '');
define('PAYTM_STATUS_QUERY_URL', $PAYTM_STATUS_QUERY_NEW_URL);
define('PAYTM_STATUS_QUERY_NEW_URL', $PAYTM_STATUS_QUERY_NEW_URL);
define('PAYTM_TXN_URL', $PAYTM_TXN_URL);

//RAZORPAY KEYS

$razorpay_mode = 'test';

$razorpay_test_key = 'rzp_test_1uZRGNYWjUf4By'; //Your Test Key
$razorpay_test_secret_key = 'fHlw2YOGjPxv05QCWFjLc5P1'; //Your Test Secret Key

$razorpay_live_key = 'Your_Live_Key';
$razorpay_live_secret_key = 'Your_Live_Secret_Key';


define('razorpay_mode', $razorpay_mode); //  
define('razorpay_test_key', $razorpay_test_key); //  
define('razorpay_test_secret_key', $razorpay_test_secret_key); //  
define('razorpay_live_key', $razorpay_live_key); //  
define('razorpay_live_secret_key',$razorpay_live_secret_key); //  
