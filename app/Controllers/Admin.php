<?php

namespace App\Controllers;

use CodeIgniter\Session\Session;
use App\Models\ProfileModel;
use App\Models\SettingModel;
use App\Models\PaymentModel;
use App\Models\SubjectModel;
use App\Models\DeptModel;
use App\Models\AuthModel;
use App\Models\StateModel;
use App\Models\LgaModel;
use App\Models\OlevelModel;
use App\Models\DocumentModel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Ramsey\Uuid\Uuid;

class Admin extends BaseController
{
    protected $session;
    public function __construct()
    {
        // Load session service  
        $this->session = \Config\Services::session();
    }
    public function pending()
    {
        $profilemodel = new ProfileModel();
        $records = $profilemodel
            ->select('profileId, application_id,firstname,surname,othername, dept_name, gender, result')
            ->join('olevel', 'olevel.userid = profile.authId')
            ->join('dept', 'dept.deptid = profile.deptid')
            ->where("session_applied", $_SESSION['current_session'])
            ->where("profile.status", "pending")
            ->findAll();
        return view('admin/pending', ['records' => $records]);
    }
    public function admitted()
    {
        $profilemodel = new ProfileModel();
        $records = $profilemodel
            ->select('profileId, application_id,firstname,surname,othername, dept_name, gender, result')
            ->join('olevel', 'olevel.userid = profile.authId')
            ->join('dept', 'dept.deptid = profile.deptid')
            ->where("session_applied", $_SESSION['current_session'])
            ->where("profile.status", "admitted")
            ->findAll();
        return view('admin/admitted', ['records' => $records]);
    }
    public function rejected()
    {
        $profilemodel = new ProfileModel();
        $records = $profilemodel
            ->select('profileId, application_id,firstname,surname,othername, dept_name, gender, result')
            ->join('olevel', 'olevel.userid = profile.authId')
            ->join('dept', 'dept.deptid = profile.deptid')
            ->where("session_applied", $_SESSION['current_session'])
            ->where("profile.status", "rejected")
            ->findAll();
        return view('admin/rejected', ['records' => $records]);
    }
    public function proposed()
    {
        $profilemodel = new ProfileModel();
        $records = $profilemodel
            ->select('profileId, application_id,firstname,surname,othername, dept_name, gender, result')
            ->join('olevel', 'olevel.userid = profile.authId')
            ->join('dept', 'dept.deptid = profile.deptid')
            ->where("session_applied", $_SESSION['current_session'])
            ->where("profile.status", "proposed")
            ->findAll();
        return view('admin/proposed', ['records' => $records]);
    }
    public function admission_status($status, $profileId)
    {
        /** 1: Rroposed */
        /** 2: Reject */
        /** 3: Admit */
        $profilemodel = new ProfileModel();

        if ($status == 1) {
            $update = $profilemodel
                ->set('status', 'proposed')
                ->where('profileId', $profileId)
                ->update();
            return redirect()->back()->with("success", "Applicant Proposed successfully");
        }
        if ($status == 2) {
            $update = $profilemodel
                ->set('status', 'rejected')
                ->where('profileId', $profileId)
                ->update();
            return redirect()->back()->with("success", "Applicant Rejected successfully");
        }
        if ($status == 3) {
            $update = $profilemodel
                ->set('status', 'admitted')
                ->where('profileId', $profileId)
                ->update();
            return redirect()->back()->with("success", "Applicant Admitted successfully");
        }
    }
    public function settings()
    {
        $settingmodel = new SettingModel();
        $session = $settingmodel->findAll();
        $deptmodel = new DeptModel();
        $dept = $deptmodel->findAll();
        return view('admin/session', ['session' => $session, 'dept' => $dept]);
    }
    public function update_session($status, $id)
    {
        $settingmodel = new SettingModel();
        if ($status == "active") {
            $session = $settingmodel
                ->set('status', 'inactive')->where('id', $id)->update();
            return redirect()->back()->with("success", "Sales of Application form closed");
        } else {
            $session = $settingmodel
                ->set('status', 'inactive')->where('status', 'active')->update();
            $session = $settingmodel
                ->set('status', 'active')->where('id', $id)->update();
            return redirect()->back()->with("success", "Sales of Application form Open");
        }
    }
    public function home()
    {
        return view('admin/dashboard');
    }
    public function fetch_user()
    {
        return view('admin/fetch_user');
    }
    public function getUserById()
    {
        $profilemodel = new ProfileModel();
        $user = $profilemodel
            ->join('dept', 'profile.deptid = dept.deptid')
            ->join('states', 'profile.stateid = states.stateid')
            ->join('lgas', 'profile.lgaid = lgas.id')
            ->join('olevel', 'profile.authId = olevel.userid')
            ->join('auth', 'profile.authId = auth.authId')
            ->where('profile.application_id', $_POST['application_id'])
            ->first();
        if (!$user) {
            return redirect()->back()->with("success", "No Record Found");
        }
        return view('admin/user_info', ['record' => $user]);
    }
    public function reset_password($authId, $application_id)
    {
        $authmodel = new AuthModel();
        $rec = $authmodel
            ->set('password', hash('SHA512', $application_id))
            ->where('authId', $authId)
            ->update();
        if ($rec) {
            return redirect('home')->with("success", "Password reset to Applicant Application ID");
        }
    }
    public function change_program($authId)
    {
        //echo $authId;
        $deptmodel = new DeptModel();
        $programs = $deptmodel->findAll();
        //var_dump($programs);
        return view('admin/change_program', ['programs' => $programs, 'authId' => $authId]);
    }
    public function update_program()
    {
        $profilemodel = new ProfileModel();
        $rec = $profilemodel
            ->set('deptid', $this->request->getVar('deptid'))
            ->where('authId', $this->request->getVar('authId'))
            ->update();
        return redirect('home')->with("success", "Program changed successfully");
    }
    public function payments()
    {
        $paymentmodel = new PaymentModel();
        $record = $paymentmodel
            ->select('firstname, surname, othername, gender, application_id, type, amount, payments.created_at, dept_name, payments.status as ps, profile.status as prs')
            ->join('profile', 'profile.authId = payments.userId')
            ->join('dept', 'profile.deptid = dept.deptid')
            ->where('profile.session_applied', $_SESSION['current_session'])
            ->findAll();
        return view('admin/payments', ['records' => $record]);
    }
    public function reports()
    {
        $profilemodel = new ProfileModel();
        $applicants = $profilemodel
            ->where('session_applied', $_SESSION['current_session'])
            ->findAll();
        $all = count($applicants);

        $db = \Config\Database::connect();
        $builder = $db->table('profile');

        $builder->select("
                    SUM(CASE WHEN gender = 'male' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS male_total,   
                    SUM(CASE WHEN gender = 'female' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS female_total,
                    SUM(CASE WHEN stateid = '21' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS kebbi,
                    SUM(CASE WHEN stateid != '21' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS others,
                    SUM(CASE WHEN status = 'admitted' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS admitted,
                    SUM(CASE WHEN status = 'rejected' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS rejected,
                    SUM(CASE WHEN status = 'pending' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS pending,
                    SUM(CASE WHEN status = 'proposed' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS proposed,
                    SUM(CASE WHEN deptid = '843fccba-9808-4ad0-bebe-3bfddfd11594' and gender ='Male' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS community_health_male,
                    SUM(CASE WHEN deptid = '843fccba-9808-4ad0-bebe-3bfddfd11594' and gender ='Female' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS community_health_female,
                    SUM(CASE WHEN deptid = '1da9ff42-51a7-4dbc-8b98-bbbc054a0bb2' and gender ='Male' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS environmental_health_male,
                    SUM(CASE WHEN deptid = '1da9ff42-51a7-4dbc-8b98-bbbc054a0bb2' and gender ='Female' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS environmental_health_female,
                    SUM(CASE WHEN deptid = '4f80ad72-766a-4ede-a7c9-88ae3b14bc27' and gender ='Male' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS pharmacy_technician_male,
                    SUM(CASE WHEN deptid = '4f80ad72-766a-4ede-a7c9-88ae3b14bc27' and gender ='Female' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS pharmacy_technician_female,
                    SUM(CASE WHEN deptid = '19d03854-bb34-4cff-84d1-7c447a2cdaed' and gender ='Male' and  session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS medical_laboratory_male,
                    SUM(CASE WHEN deptid = '19d03854-bb34-4cff-84d1-7c447a2cdaed' and gender ='Female' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS medical_laboratory_female,
                    SUM(CASE WHEN deptid = 'f7457813-9ff2-428a-9b78-22cee26b10b2' and gender ='Male' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS ph_male,
                    SUM(CASE WHEN deptid = 'f7457813-9ff2-428a-9b78-22cee26b10b2' and gender ='Female' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS ph_female,
                    SUM(CASE WHEN deptid = '56af367e-00b2-448b-9ed8-6a231b00fb06' and gender ='Male' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS him_male,
                    SUM(CASE WHEN deptid = '56af367e-00b2-448b-9ed8-6a231b00fb06' and gender ='Female' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS him_female,
                    SUM(CASE WHEN deptid = '92c7e5eb-081f-4740-af17-4ffa458212aa' and gender ='Male' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS hep_male,
                    SUM(CASE WHEN deptid = '92c7e5eb-081f-4740-af17-4ffa458212aa' and gender ='Female' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS hep_female,
                    SUM(CASE WHEN deptid = '8a6d99f9-46af-45e6-a401-162101b6bb7e' and gender ='Male' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS nutrition_male,
                    SUM(CASE WHEN deptid = '8a6d99f9-46af-45e6-a401-162101b6bb7e' and gender ='Female' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS nutrition_female,
                    SUM(CASE WHEN deptid = '1b0eaf7a-7559-4b5c-97c1-d86ec5b18fcb' and gender ='Male' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS remedial_male,
                    SUM(CASE WHEN deptid = '1b0eaf7a-7559-4b5c-97c1-d86ec5b18fcb' and gender ='Female' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS remedial_female,
                    SUM(CASE WHEN deptid = '36c76f35-825a-4326-aa64-d7d16210a62b' and gender ='Male' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS jchew_male,
                    SUM(CASE WHEN deptid = '36c76f35-825a-4326-aa64-d7d16210a62b' and gender ='Female' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS jchew_female,
                    SUM(CASE WHEN deptid = '34df5428-523f-4314-ac69-372ca3566117' and gender ='Male' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS rh_male,
                    SUM(CASE WHEN deptid = '34df5428-523f-4314-ac69-372ca3566117' and gender ='Female' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS rh_female,
                    SUM(CASE WHEN deptid = '7306113d-a572-412e-9506-16f9a0832013' and gender ='Male' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS evt_male,
                    SUM(CASE WHEN deptid = '7306113d-a572-412e-9506-16f9a0832013' and gender ='Female' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS evt_female,
                    SUM(CASE WHEN deptid = 'a3d77551-12a4-40f2-8f3b-eaa79c5de44e' and gender ='Male' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS fh_male,
                    SUM(CASE WHEN deptid = 'a3d77551-12a4-40f2-8f3b-eaa79c5de44e' and gender ='Female' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS fh_female,
                    SUM(CASE WHEN deptid = 'c007217b-af46-4065-b346-bab2616da4c5' and gender ='Male' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS eha_male,
                    SUM(CASE WHEN deptid = 'c007217b-af46-4065-b346-bab2616da4c5' and gender ='Female' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS eha_female,
                    SUM(CASE WHEN deptid = 'ee6630c6-af04-47f8-bcd6-c2873aee94bc' and gender ='Male' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS edc_male,
                    SUM(CASE WHEN deptid = 'ee6630c6-af04-47f8-bcd6-c2873aee94bc' and gender ='Female' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS edc_female,
                    SUM(CASE WHEN deptid = 'bf2813d8-fc80-43ae-9224-1348e97991d9' and gender ='Male' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS pha_male,
                    SUM(CASE WHEN deptid = 'bf2813d8-fc80-43ae-9224-1348e97991d9' and gender ='Female' and session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS pha_female,
                    SUM(CASE WHEN session_applied = '$_SESSION[current_session]' THEN 1 ELSE 0 END) AS total_applicants
                    
                    ");

        $result = $builder->get()->getRow();

        $data = array(
            'total_applicants' => $result->total_applicants,
            'male_total' => $result->male_total,
            'female_total' => $result->female_total,
            'kebbi' => $result->kebbi,
            'others' => $result->others,
            'admitted' => $result->admitted,
            'proposed' => $result->proposed,
            'pending' => $result->pending,
            'rejected' => $result->rejected,
            'community_health_male' => $result->community_health_male,
            'community_health_female' => $result->community_health_female,
            'environmental_health_male' => $result->environmental_health_male,
            'environmental_health_female' => $result->environmental_health_female,
            'pharmacy_technician_male' => $result->pharmacy_technician_male,
            'pharmacy_technician_female' => $result->pharmacy_technician_female,
            'medical_laboratory_male' => $result->medical_laboratory_male,
            'medical_laboratory_female' => $result->medical_laboratory_female,
            'ph_male' => $result->ph_male,
            'ph_female' => $result->ph_female,
            'him_male' => $result->him_male,
            'him_female' => $result->him_female,
            'hep_male' => $result->hep_male,
            'hep_female' => $result->hep_female,
            'nutrition_male' => $result->nutrition_male,
            'nutrition_female' => $result->nutrition_female,
            'remedial_male' => $result->remedial_male,
            'remedial_female' => $result->remedial_female,
            'jchew_male' => $result->jchew_male,
            'jchew_female' => $result->jchew_female,
            'rh_male' => $result->rh_male,
            'rh_female' => $result->rh_female,
            'evt_male' => $result->evt_male,
            'evt_female' => $result->evt_female,
            'fh_male' => $result->fh_male,
            'fh_female' => $result->fh_female,
            'eha_male' => $result->eha_male,
            'eha_female' => $result->eha_female,
            'edc_male' => $result->edc_male,
            'edc_female' => $result->edc_female,
            'pha_male' => $result->pha_male,    
            'pha_female' => $result->pha_female
            

        );
        return view('admin/reports', $data);
    }
    public function password(){
        return view('admin/password');
    }
    public function change_password()
    {
      if($_POST['password'] != $_POST['cpassword']){
        return redirect('password')->with("success", "Confirm Password mismatched, Please try again");
      } else {
        $authmodel = new AuthModel();
        $flag = $authmodel
            ->set('password', hash('sha512', $_POST['password']))
            ->where('authId', $_SESSION['user_id'])
            ->update();
            
                return redirect('password')->with("success", "Password Changed successfully");
            
            
      }
        
    }
    public function update_dept($status, $deptid)
    {
        if($status == "Active"){
            $status = "Inactive";
        } else {
            $status = "Active";
        }
        $deptmodel = new DeptModel();
        $dept = $deptmodel
            ->set('status', $status)
            ->where('deptid', $deptid)
            ->update();
        return redirect('settings')->with("success", "Department Status Changed successfully");
    }
    public function home2(){
        return view('ict/dashboard');
    }
     public function home3(){
        return view('admission/dashboard');
    }
    public function pin_status()
    {
       return view('admin/pin_status');
    }
    public function get_pin_status()
    {
        $profilemodel = new ProfileModel();
        $user = $profilemodel
            ->join('pins', 'profile.authId = pins.usedby')
            ->join('auth', 'profile.authId = auth.authId')
            ->join('states', 'profile.stateid = states.stateid')
            ->join('lgas', 'profile.lgaid = lgas.id')
            ->where('pins.pin', $_POST['pin'])
            ->first();
            
        if (!$user) {
            return redirect()->back()->with("success", "No Record Found");
        }
        return view('admin/pin_user', ['record' => $user]);
    }
    public function download(){
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=".$_SESSION['current_session']."_Applicants.xls");
        header("Pragma: no-cache");
        header("Expires: 0");
   
        $status = $_POST['status'];
     
       $profilemodel = new ProfileModel();
    //    
            if($status == "all"){       
                $user = $profilemodel
            ->join('dept', 'profile.deptid = dept.deptid')
            ->where('profile.session_applied', $_SESSION['current_session'])
            ->findAll();
            }else{
                $user = $profilemodel
            ->join('dept', 'profile.deptid = dept.deptid')
            ->where('profile.session_applied', $_SESSION['current_session'])
            ->where('profile.status', $status)
            ->findAll();
            }
            
            echo "<table border='1' style='width:100%'>";
            echo "<tr><td colspan='5' style='font-weight:bold; text-align:center; '>" . strtoupper($status) . " APPLICANTS FOR " . $_SESSION['current_session'] . " ACADEMIC SESSION </tr>";
            echo "<tr>";
            echo "<th>SN</th>";
            echo "<th>APPLICATION ID</th>";
            echo "<th>FULL NAME</th>";
            echo "<th>PHONE N</th>";
            echo "<th>DEPARTMENT</th>";
            echo "</tr>";
            $i = 1;
            foreach ($user as $row) {
                echo "<tr>";
                echo "<td>" . $i++ . "</td>";
                echo "<td>" . $row->application_id . "</td>";
                echo "<td>" . $row->surname . " " . $row->firstname . " " . $row->othername . "</td>";
                echo "<td>" . $row->phone . "</td>";
                echo "<td>" . $row->dept_name . "</td>";
              
            }
            echo "</table>";
    
          
       
    }
    public function applicant_form(){
        $profilemodel = new ProfileModel();
        $user = $profilemodel
            ->join('dept', 'profile.deptid = dept.deptid')
            
            ->where('profile.application_id', $_POST['application_id'])
            ->first();
            
        if (!$user) {
            return redirect()->back()->with("success", "No Record Found");
        }
        $deptmodel = new DeptModel();
        $statemodel = new StateModel();
        $olevelmodel = new OlevelModel();
        $lgamodel = new LgaModel();
        $paymentmodel = new PaymentModel();
        $documentmodel = new DocumentModel();
        $dept = $deptmodel->where('deptid', $user->deptid)->first();
        $state = $statemodel->where('stateid', $user->stateid)->first();
        $lga = $lgamodel->where('id', $user->lgaid)->first();
        $olevel = $olevelmodel->where('userid', $user->authId)->first();
        $payment = $paymentmodel->where('userId', $user->authId)->first();
        $doc = $documentmodel->where('user_id', $user->authId)->findAll();

        // Create a new QR code 
        $data =  $user->firstname . " " .  $user->surname . " " .  $user->othername . " - " .  $user->application_id;
        $qrCode = new QrCode($data);

        // Generate the QR code image  
        $writer = new PngWriter();
        $result = $writer->write($qrCode);
        $qrCodeImage = base64_encode($result->getString());



        return view('ict/print_form', ['dept' => $dept, 'lga' => $lga, 'state' => $state, 'olevel' => $olevel, 'payment' => $payment, 'doc' => $doc, 'qrCodeImage' => $qrCodeImage,]);
    }
}
