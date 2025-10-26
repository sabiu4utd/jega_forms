<?php

namespace App\Controllers;

use App\Models\StudentModel;
use CodeIgniter\Controller;

class StudentController extends Controller
{
    public function index()
    {
        //echo "dljscndsdns"; exit;
        return view('student_registration');
    }

    public function register()
    {
        $studentModel = new StudentModel();

            $data = [
                'surname' => $this->request->getPost('surname'),
                'firstname' => $this->request->getPost('firstname'),
                'othername' => $this->request->getPost('othername'),
                'dob' => $this->request->getPost('dob'),
                'pnumber' => $this->request->getPost('pnumber'),
                'department' => $this->request->getPost('department'),
                'programid' => $this->request->getPost('programid'),
                'current_level' => $this->request->getPost('current_level'),
                'gender' => $this->request->getPost('gender'),
                'phone' => $this->request->getPost('phone'),
                'email' => $this->request->getPost('email'),
                'nin' => $this->request->getPost('nin'),
                'sponsor_name' => $this->request->getPost('sponsor_name'),
                'sponsor_phone' => $this->request->getPost('sponsor_phone'),
                'kin_name' => $this->request->getPost('kin_name'),
                'kin_phone' => $this->request->getPost('kin_phone'),
                'session_admitted' => $this->request->getPost('session_admitted')
            ];

           if($studentModel->insert($data)){
            return redirect()->to('landing')->with('success', 'Student registered successfully.');
           }
                
          
        
    }
    public function landing_page()
    {
        return view('landing_page');
    }
}
