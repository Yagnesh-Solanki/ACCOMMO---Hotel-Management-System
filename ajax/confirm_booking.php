<?php
require('../admin/include/db_confing.php');
require('../admin/include/essentials.php');

date_default_timezone_set("Asia/Kolkata");

if(isset($_POST["check_availability"])) {
    $frm_data = filteration($_POST);
    $status = "";
    $result = "";

    // Date Validation
    $today_date = new DateTime(date("Y-m-d"));
    $checkin_date = new DateTime($frm_data['check_in']);
    $checkout_date = new DateTime($frm_data['check_out']);

    // Validate dates: check-in can't be same as check-out, check-out can't be before check-in, etc.
    if($checkin_date == $checkout_date) {
        $status = 'check_in_out_equal';
        $result = json_encode(['status'=> $status]);
    } 
    else if($checkout_date < $checkin_date) {
        $status = 'check_out_earlier';
        $result = json_encode(['status'=> $status]); 
    } 
    else if($checkin_date < $today_date) {
        $status = 'check_in_earlier';
        $result = json_encode(['status'=> $status]);
    }

    // If there are validation errors, return the status
    if ($status != '') {
        echo $result;
        exit;
    } else {
        session_start();

        // Query to check room availability based on the booking dates
        $tb_query = "SELECT count(*) AS total_bookings FROM booking_order
            WHERE booking_status=? AND room_id=? AND check_out > ? AND check_in < ?";

        $values = ['booked', $_SESSION['room']['id'], $frm_data['check_in'], $frm_data['check_out']];
        $tb_fetch = mysqli_fetch_assoc(select($tb_query, $values, 'siss'));

        // Get room quantity from the rooms table
        $rq_result = select("SELECT quantity FROM rooms WHERE id=?", [$_SESSION['room']['id']], 'i');
        $rq_fetch = mysqli_fetch_assoc($rq_result);

        // Check availability: If room is unavailable, send error
        if(($rq_fetch['quantity'] - $tb_fetch['total_bookings']) == 0) {
            $status = 'unavailable';
            $result = json_encode(['status'=> $status]);
            echo $result;
            exit;
        }

        // Calculate the total payment based on days selected
        $count_days = date_diff($checkin_date, $checkout_date)->days;
        $payment = $_SESSION['room']['price'] * $count_days;

        // Store payment and availability information in the session
        $_SESSION['room']['payment'] = $payment;
        $_SESSION['room']['available'] = true;

        $result = json_encode(['status'=> 'available', "days"=> $count_days, "payment"=> $payment]);
        echo $result;
    }
}
?>
