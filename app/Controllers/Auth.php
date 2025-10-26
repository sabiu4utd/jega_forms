<?php

namespace App\Controllers;

use CodeIgniter\Session\Session;
use App\Models\ProfileModel;
use App\Models\PaymentModel;
use App\Models\ContactModel;
use App\Models\SubjectModel;
use App\Models\DeptModel;
use App\Models\AuthModel;
use App\Models\DocumentModel;
use App\Models\StateModel;
use App\Models\SettingModel;
use App\Models\LgaModel;
use App\Models\Staff_model;
use Ramsey\Uuid\Uuid;

class Auth extends BaseController
{
    protected $session;
    public function __construct()
    {
        // Load session service  
        $this->session = \Config\Services::session();
    }
    public function index(): string
    {
        return view('Auth/login');
    }
    public function logout()
    {
        session()->setflashData("success", "Logout successufl Bye!");
        session_destroy();
        return view('Auth/login');
    }
    public function apply()
    {
        $settingmodel = new SettingModel();
        $current_session = $settingmodel->where('status', 'active')->first();
        if ($current_session) {
            $_SESSION['current_session'] = $current_session->session;
        } else {
            return redirect('/')->with('success', 'Sales of Application form is officially closed');
        }


        $deptmodel = new DeptModel();
        $list = $deptmodel
            ->where('status', 'Active')
            ->findAll();
        $statemodel = new StateModel();
        $state = $statemodel->findAll();

        $lgamodel = new LgaModel();
        $lga = $lgamodel->findAll();
        $data = array('list' => $list, 'state' => $state, 'lga' => $lga);

        return view('Auth/signup', $data);
    }
    public function signup()
    {
        $authModel = new AuthModel();
        $userid = Uuid::uuid4()->toString();
        $email = $authModel
            ->where('username', $this->request->getVar("email"))
            ->find();
        if ($email) {
            session()->setFlashdata('failed', $this->request->getVar("email") . ' has been used previously by Another applicant');
            return redirect('apply');
        }
        $password =  $this->request->getVar("password");
        if ($password != $this->request->getVar("confirm_password")) {
            session()->setFlashdata('failed', 'Password Mismatched, Please try again!');
            return redirect('apply');
        }
        $username = $this->request->getVar("email");
        $password = hash('sha512', $password);
        $auth = $authModel
            ->insert([
                'authId' => $userid,
                'username' => $username,
                'password' =>  $password,
                'role' => 'student'
            ]);

        $profilemodel = new ProfileModel();
        $account = $profilemodel
            ->insert([
                'profileId' => Uuid::uuid4()->toString(),
                'authId' => $userid,
                'application_id' => "CHSTJ" . date('y') . "-" . time(),
                'firstname' => $this->request->getVar("firstname"),
                'surname' => $this->request->getVar("surname"),
                'othername' => $this->request->getVar("othername"),
                'phone' => $this->request->getVar("phone"),
                'gender' => $this->request->getVar("gender"),
                'deptid' => $this->request->getVar("deptid"),
                'stateid' => $this->request->getVar("stateid"),
                'lgaid' => $this->request->getVar("lgaid"),
                'session_applied' => $_SESSION['current_session']
            ]);
        if ($account) {
            session()->setFlashdata('success', "Account Created Successfully");
            $_SESSION['username'] = $username;
            $_SESSION['password'] = $password;
            $_SESSION['photo'] = '';
            return redirect('signin2');
        } else {
            session()->setFlashdata('failed', "Something went wrong please contact admin");
            return redirect('/');
        }
    }
    public function load_lgas()
    {
        $stateid = $this->request->getPost('stateid');
        $model = new LgaModel();
        $localGovernments = $model->where('stateid', $stateid)->findAll(); // Adjust your query as needed  
        // Return the result as JSON  
        return $this->response->setJSON($localGovernments);
    }
    public function signin()
    {

        $username = $this->request->getVar('username');
        $password = hash('sha512', $this->request->getVar('password'));
        $auth = new AuthModel();
        $account = $auth
            ->join('profile', 'profile.authId = auth.authId')
            ->where('username', $username)
            ->where('password', $password)
            ->first();
        if (!$account) {
            session()->setFlashdata('failed', 'Invalid Username and Password');
            return redirect('/');
        } else {
            $settingmodel = new SettingModel();
            $current_session = $settingmodel->where('status', 'active')->first();
            if ($current_session) {
                $_SESSION['current_session'] = $current_session->session;
            } else {
                $_SESSION['current_session'] = null;
            }

            $_SESSION['user_id'] = $account->authId;
            $_SESSION['username'] = $account->username;
            $_SESSION['firstname'] = $account->firstname;
            $_SESSION['surname'] = $account->surname;
            $_SESSION['othername'] = $account->othername;
            $_SESSION['deptid'] = $account->deptid;
            $_SESSION['application_id'] = $account->application_id;
            $_SESSION['gender'] = $account->gender;
            $_SESSION['phone'] = $account->phone;
            $_SESSION['stateid'] = $account->stateid;
            $_SESSION['lgaid'] = $account->lgaid;
            $_SESSION['role'] = $account->role;
            $deptmodel = new DeptModel();
            $list = $deptmodel->findAll();
            $data = array('list' => $list);

            $documentmodel = new DocumentModel();
            $photo = $documentmodel
                ->where('user_id', $_SESSION['user_id'])
                ->where('type', 'passport')
                ->first();

            if ($photo) {
                $_SESSION['photo'] = $photo->filepath;
            } else {
                $_SESSION['photo'] = null;
            }

            $contactmodel = new ContactModel();
            $contact = $contactmodel
                ->where('user_id', $_SESSION['user_id'])
                ->first();

            if ($contact) {
                $_SESSION['kin_fname'] = $contact->kin_fname;
                $_SESSION['kin_sname'] = $contact->kin_sname;
                $_SESSION['kin_email'] = $contact->kin_email;
                $_SESSION['kin_phone'] = $contact->kin_phone;
                $_SESSION['kin_address'] = $contact->kin_address;
                $_SESSION['kin_relationship'] = $contact->kin_relationship;
            }
            $payments = new PaymentModel();
            $pay = $payments
                ->where('userId', $account->authId)
                ->where('status', 'Paid')
                ->first();
            if ($account->role == "admin") {
                return view('admin/dashboard');
            }
            if ($account->role == "ict") {
                return view('ict/dashboard');
            }
             if ($account->role == "admission") {
                return view('admission/dashboard');
            }

            $paymentDetails = array('payment' => $pay);
            if ($pay) {
                return view('student/dashboard2', $paymentDetails);
            } else {
                if (!$_SESSION['current_session']) {
                    return redirect('/')->with('success', 'Sales of Application form is officially closed');
                }
                return view('student/dashboard', $data);
            }
        }
    }
    public function signin2()
    {
        $username = $_SESSION['username'];
        $password = $_SESSION['password'];

        $_SESSION['kin_fname'] = "";
        $_SESSION['kin_sname'] = "";
        $_SESSION['kin_email'] ="";
        $_SESSION['kin_phone'] = "";
        $_SESSION['kin_address'] ="";
        $_SESSION['kin_relationship'] = "";




        $auth = new AuthModel();
        $account = $auth
            ->join('profile', 'profile.authId = auth.authId')
            ->where('username', $username)
            ->where('password', $password)
            ->first();
        if (!$account) {
            session()->setFlashdata('failed', 'Invalid Username and Password');
            return redirect('/');
        } else {
            $settingmodel = new SettingModel();
            $current_session = $settingmodel->where('status', 'active')->first();
            if ($current_session) {
                $_SESSION['current_session'] = $current_session->session;
            } else {
                $_SESSION['current_session'] = null;
            }

            $_SESSION['user_id'] = $account->authId;
            $_SESSION['username'] = $account->username;
            $_SESSION['firstname'] = $account->firstname;
            $_SESSION['surname'] = $account->surname;
            $_SESSION['othername'] = $account->othername;
            $_SESSION['deptid'] = $account->deptid;
            $_SESSION['application_id'] = $account->application_id;
            $_SESSION['gender'] = $account->gender;
            $_SESSION['phone'] = $account->phone;
            $_SESSION['stateid'] = $account->stateid;
            $_SESSION['lgaid'] = $account->lgaid;
            $deptmodel = new DeptModel();
            $list = $deptmodel->findAll();
            $data = array('list' => $list);

            $payments = new PaymentModel();
            $pay = $payments
                ->where('userId', $account->authId)
                ->where('status', 'Paid')
                ->first();
            if ($account->role == "admin") {
                return view('admin/dashboard');
            }

            $paymentDetails = array('payment' => $pay);
            if ($pay) {
                return view('student/dashboard2', $paymentDetails);
            } else {
                if (!$_SESSION['current_session']) {
                    return redirect('/')->with('success', 'Sales of Application form is officially closed');
                }
                return view('student/dashboard', $data);
            }
        }
    }
    public function staff()
    {
        $deptmodel = new DeptModel();
        $list = $deptmodel
            ->where('status', 'Active')
            ->findAll();
            //var_dump($list); exit;
        $statemodel = new StateModel();
        $state = $statemodel->findAll();

        $lgamodel = new LgaModel();
        $lga = $lgamodel->findAll();
        $data = array('list' => $list, 'state' => $state, 'lga' => $lga);
        return view('auth/staff', $data);
        
    }
    public function staff_data()
    {
        $staff_model = new Staff_model();
        //var_dump($_POST); exit;
        $staff_model->insert($_POST);
        session()->setFlashdata('success', 'Staff Data Captured Successfully');
        return redirect('landing');
    }
    public function landing(){
        return view('auth/landing');
    }
}
