<?php

require('./admin/include/essentials.php');
require('./admin/include/db_confing.php');
require('C:\xampp\htdocs\accommo\Accommosem-4\tusharwork\dompdf\vendor\autoload.php');
// adminLogin();  

use Dompdf\Dompdf;

if (isset($_GET['gen_pdf']) && isset($_GET['id'])) {

    $frm_data = filteration($_GET);

    $query = "SELECT bo.*, bd.*, uc.email FROM booking_order bo
              INNER JOIN booking_details bd ON bo.booking_id=bd.booking_id
              INNER JOIN user_cred uc ON bo.user_id = uc.id
              WHERE ((bo.booking_status = 'booked' AND bo.arrival = 1) 
              OR (bo.booking_status = 'cancelled' AND bo.refund = 1)
              OR (bo.booking_status = 'payment failed') )
              AND bo.booking_id = '$frm_data[id]'";

    $res = mysqli_query($con, $query);
    $total_rows = mysqli_num_rows($res);

    if ($total_rows == 0) {
        header("location: dashboard.php");
        exit;
    }

    $data = mysqli_fetch_assoc($res);
    $date = date("h:ia | d-m-Y", strtotime($data["datentime"]));
    $checkin = date("d-m-Y", strtotime($data["check_in"]));
    $checkout = date("d-m-Y", strtotime($data["check_out"]));

    $html = "
    <style>
        body { font-family: DejaVu Sans, sans-serif; margin: 20px; color: #333; }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header img {
            width: 80px;
            height: 80px;
        }
        .header h1 {
            margin: 5px 0 0;
            font-size: 24px;
            color: #004aad;
        }
        .receipt-title {
            text-align: center;
            font-size: 20px;
            margin-top: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px 15px;
            font-size: 14px;
        }
        th {
            background-color: #f8f8f8;
            text-align: left;
        }
        tr:nth-child(even) {
            background-color: #fcfcfc;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 13px;
            color: #777;
        }
    </style>

    <div class='header'>
        
        <h1>AccommoStay Hotel</h1>
    </div>

    <div class='receipt-title'>Booking Receipt</div>

    <table>
      <tr>
          <th>Order ID</th>
          <td>{$data['order_id']}</td>
      </tr>
      <tr>
          <th>Booking Date</th>
          <td>$date</td>
      </tr>
      <tr>
          <th>Status</th>
          <td>{$data['booking_status']}</td>
      </tr>
      <tr>
          <th>Name</th>
          <td>{$data['user_name']}</td>
      </tr>
      <tr>
          <th>Email</th>
          <td>{$data['email']}</td>
      </tr>
      <tr>
          <th>Phone Number</th>
          <td>{$data['phonenum']}</td>
      </tr>
      <tr>
          <th>Address</th>
          <td>{$data['address']}</td>
      </tr>
      <tr>
          <th>Room Name</th>
          <td>{$data['room_name']}</td>
      </tr>
      <tr>
          <th>Cost per Night</th>
          <td>₹{$data['price']}</td>
      </tr>
      <tr>
          <th>Check-in</th>
          <td>$checkin</td>
      </tr>
      <tr>
          <th>Check-out</th>
          <td>$checkout</td>
      </tr>";

    if ($data['booking_status'] == 'cancelled') {
        $refund = ($data['refund']) ? 'Amount Refunded' : 'Not yet Refunded';
        $html .= "
          <tr>
              <th>Amount Paid</th>
              <td>₹{$data['trans_amt']}</td>
          </tr>
          <tr>
              <th>Refund Status</th>
              <td>$refund</td>
          </tr>";
    } elseif ($data["booking_status"] == "payment failed") {
        $html .= "
          <tr>
              <th>Transaction Amount</th>
              <td>₹{$data['trans_amt']}</td>
          </tr>
          <tr>
              <th>Failure Response</th>
              <td>{$data['trans_resp_msg']}</td>
          </tr>";
    } else {
        $html .= "
          <tr>
              <th>Room Number</th>
              <td>{$data['room_no']}</td>
          </tr>
          <tr>
              <th>Amount Paid</th>
              <td>₹{$data['trans_amt']}</td>
          </tr>";
    }

    $html .= "</table>

    <div class='footer'>
        Thank you for choosing AccommoStay. We look forward to welcoming you again!<br>
        Contact us: support@accommostay.com | +91 9876543210
    </div>
    ";

    // Create and stream PDF
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream($data['order_id'] . '.pdf', ["Attachment" => true]);

} else {
    header("location: index.php");
}

?>
