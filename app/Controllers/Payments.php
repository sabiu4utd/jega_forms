<?php

namespace App\Controllers;

use CodeIgniter\Session\Session;
use App\Models\ProfileModel;
use App\Models\DeptModel;
use App\Models\PaymentModel;
use Ramsey\Uuid\Uuid;

class Payments extends BaseController
{
    protected $session;
    public function __construct()
    {
        // Load session service  
        $this->session = \Config\Services::session();
    }
    public function form_payment()
    {
        $payments = new PaymentModel();
        $pay = $payments->insert([
            'paymentId' =>  Uuid::uuid4()->toString(),
            'userId' => $_SESSION['user_id'],
            'amount'=> '5000',
            'status'=>'Paid'
        ]);
        if($pay){
            session()->setFlashdata('success', "Payment Successful, Login to Continue");
            return redirect()->to('/');
        } else {
            session()->setFlashdata('failed', "Payment Failed, Login to Pay");
           return redirect()->to('/');
        }
       
    }
}
