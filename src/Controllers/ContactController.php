<?php

namespace Pluralis\Website\Controllers;

class ContactController {

    public function sendEmail() {

        if(isset($_POST)){
            
            $recaptchaResponse = $_POST['token'];
            $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=6LfkrBQqAAAAAB1ZMXKom9eH1ATozihpbbgRThUn&response=$recaptchaResponse");
            $responseData = json_decode($response);
            
            if ($responseData->success && $responseData->score >= 0.7) {
                 echo json_encode([
                     'success' => true, 
                     'message' => 'Validación de reCAPTCHA exitosa. Procesando los datos...'
                 ]);
            } else {
                 echo json_encode([
                     'success' => true, 
                     'message' => 'error'
                 ]);
            }
            
        }

    }

}
