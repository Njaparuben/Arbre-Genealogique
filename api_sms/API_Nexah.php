<?php



function sendSMS($user, $password, $senderId, $message, $numero){



    $curl = curl_init();

    $data = array(
        // "user" => "oswaldwanko01@gmail.com",
        // "password" => "nexah2021",
        // "senderid" => "SENDER",
        // "sms" => "Hello World",
        // "mobiles" => "670857806"

        "user" => $user,
        "password" => $password,
        "senderid" => $senderId,
        "sms" => $message,
        "mobiles" => "$numero"
    );
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://smsvas.com/bulk/public/index.php/api/v1/sendsms',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json'
        ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo $response;
    echo "string";
    echo json_encode($data);
}
?>


