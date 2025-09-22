<?php

    $to = "fgharehbaghi5@gmail.com"; 
    $from = $_REQUEST['email'];
    $name = $_REQUEST['name'];
    $subject = $_REQUEST['subject'];
    $number = isset($_REQUEST['number']) ? $_REQUEST['number'] : '';
    $cmessage = $_REQUEST['message'];

    $headers  = "From: " . $from . "\r\n";
    $headers .= "Reply-To: ". $from . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    $subject = "پیام جدید از فرم تماس سایت شما";

    $logo = 'img/logo.png';
    $link = '#';

    $body  = "<!DOCTYPE html><html lang='fa'><head><meta charset='UTF-8'><title>ایمیل تماس</title></head><body>";
    $body .= "<table style='width: 100%; direction:rtl; font-family:tahoma, sans-serif;'>";
    $body .= "<thead style='text-align: center;'><tr><td style='border:none;' colspan='2'>";
    $body .= "<a href='{$link}'><img src='{$logo}' alt='لوگو'></a><br><br>";
    $body .= "</td></tr></thead><tbody>";
    $body .= "<tr><td style='border:none;'><strong>نام:</strong> {$name}</td>";
    $body .= "<td style='border:none;'><strong>ایمیل:</strong> {$from}</td></tr>";
    if(!empty($number)){
        $body .= "<tr><td style='border:none;'><strong>شماره تماس:</strong> {$number}</td></tr>";
    }
    $body .= "<tr><td style='border:none;'><strong>موضوع:</strong> {$subject}</td></tr>";
    $body .= "<tr><td colspan='2' style='border:none;'><strong>متن پیام:</strong><br>{$cmessage}</td></tr>";
    $body .= "</tbody></table>";
    $body .= "</body></html>";

    $send = mail($to, $subject, $body, $headers);

    if($send){
        echo "پیام شما با موفقیت ارسال شد.";
    } else {
        echo "خطا در ارسال پیام. لطفا دوباره تلاش کنید.";
    }

?>
