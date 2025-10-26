<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\DeptModel;
use CodeIgniter\Session\Session;
use App\Models\SubjectModel;
use App\Models\ContactModel;
use App\Models\OlevelModel;
use App\Models\DocumentModel;
use App\Models\StateModel;
use App\Models\LgaModel;
use App\Models\PaymentModel;
use App\Models\PinModel;
use App\Models\AuthModel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use CodeIgniter\HTTP\Files\UploadedFile;

use Ramsey\Uuid\Uuid;

class Account extends BaseController
{
    protected $session;
    public function __construct()
    {
        // Load session service  
        $this->session = \Config\Services::session();
    }
    public function index()
    {
        $subject = new SubjectModel();
        $sub = $subject->findAll();

        $olevel = new OlevelModel();
        $ol = $olevel->where('userid', $_SESSION['user_id'])->first();

        $document = new DocumentModel();
        $doc = $document->where('user_id', $_SESSION['user_id'])->findAll();

        $department = new DeptModel();
        $dept = $department->where('deptid', $_SESSION['deptid'])->first();


        $data = array("subject" => $sub, 'olevel' => $ol, 'document' => $doc, 'department' => $dept);
        return view('student/account', $data);
    }
    public function olevel()
    {

        $result1 = $_POST['subject1'] . " " . $_POST['grade1'];
        $result2 = $_POST['subject2'] . " " . $_POST['grade2'];
        $result3 = $_POST['subject3'] . " " . $_POST['grade3'];
        $result4 = $_POST['subject4'] . " " . $_POST['grade4'];
        $result5 = $_POST['subject5'] . " " . $_POST['grade5'];
        $results = $result1 . ", " . $result2 . ", " . $result3 . ", " . $result4 . ", " . $result5;
        $olevel = new OlevelModel();
        $ol = $olevel->insert([
            'id' => Uuid::uuid4()->toString(),
            'userid' => $_SESSION['user_id'],
            'result' => $results
        ]);
        if ($ol) {
            session()->setFlashdata('success', 'Olevel Saved successful');
            return redirect()->back()->with("success", "Olevel Uploaded Successful");
        } else {
            session()->setFlashdata('failed', 'Olevel Upload Failed');
            return redirect('account');
        }
    }
    public function drop_olevel($id)
    {
        $olevel = new OlevelModel();
        $ol = $olevel->delete($id);
        if ($ol) {
            session()->setFlashdata('success', 'Olevel deleted successful');
            return redirect('/');
        }
    }
    public function upload_doc()
    {

        $this->validateData([], [
            'file' => [
                'uploaded[file]',
                'max_size[file,100]',
                'mime_in[file,image/png,image/jpg,image/gif]',
                'ext_in[file,png,jpg,gif,pdf]',
                'max_dims[file,1024,768]',
            ],
        ]);

        $file = $this->request->getFile('file');

        if (! $path = $file->store()) {
            return redirect()->back()->with('success', 'Upload Failed');
        }
        $data = ['upload_file_path' => $path];
        $filepath = base_url() . "writable/uploads/" . $path;
        //    return redirect()->back()->with('success', 'Upload Successful');
        $document = new DocumentModel();
        $doc = $document->insert([
            'id' => Uuid::uuid4()->toString(),
            'user_id' => $_SESSION['user_id'],
            'type' => $this->request->getVar('type'),
            'year_obtained' => $this->request->getVar('year_obtained'),
            'filepath' => $filepath
        ]);

        if ($doc) {
            return redirect()->back()->with('success', 'Upload successful');
        }
    }
    public function drop_doc($id)
    {
        $document = new DocumentModel();
        $doc = $document->delete($id);
        if ($doc) {
            return redirect()->back()->with("success", "Document Deleted successfully");
        }
    }
    public function receipt()
    {
        $deptmodel = new DeptModel();
        $dept = $deptmodel->where('deptid', $_SESSION['deptid'])->first();
        return view('student/print2', ['dept' => $dept]);
    }
    public function print_form()
    {
        $deptmodel = new DeptModel();
        $statemodel = new StateModel();
        $olevelmodel = new OlevelModel();
        $lgamodel = new LgaModel();
        $paymentmodel = new PaymentModel();
        $documentmodel = new DocumentModel();
        $dept = $deptmodel->where('deptid', $_SESSION['deptid'])->first();
        $state = $statemodel->where('stateid', $_SESSION['stateid'])->first();
        $lga = $lgamodel->where('id', $_SESSION['lgaid'])->first();
        $olevel = $olevelmodel->where('userid', $_SESSION['user_id'])->first();
        $payment = $paymentmodel->where('userId', $_SESSION['user_id'])->first();
        $doc = $documentmodel->where('user_id', $_SESSION['user_id'])->findAll();

        // Create a new QR code 
        $data = $_SESSION['firstname'] . " " . $_SESSION['surname'] . " " . $_SESSION['othername'] . " - " . $_SESSION['application_id'];
        $qrCode = new QrCode($data);

        // Generate the QR code image  
        $writer = new PngWriter();
        $result = $writer->write($qrCode);
        $qrCodeImage = base64_encode($result->getString());



        return view('student/print_form', ['dept' => $dept, 'lga' => $lga, 'state' => $state, 'olevel' => $olevel, 'payment' => $payment, 'doc' => $doc, 'qrCodeImage' => $qrCodeImage,]);
    }
    public function process_pin()
    {
        $pinmodel = new PinModel();
        $pin = $pinmodel
            ->where('pin', $this->request->getPost('pin'))
            ->where('status', 'used')
            ->first();
        if ($pin) {
            return redirect('/')->with("success", $this->request->getPost("pin") . " Has been used by another user");
        } else {
            $valid = $pinmodel
                ->where('pin', $this->request->getPost('pin'))
                ->where('status', 'unused')
                ->first();
            if ($valid) {
                $paymentmodel = new PaymentModel();
                $savepayment = $paymentmodel->insert([
                    'paymentId' => Uuid::uuid4()->toString(),
                    'userId' => $_SESSION['user_id'],
                    'type' => 'Form',
                    'amount' => 5000,
                    'status' => 'Paid'
                ]);

                $update = $pinmodel
                    ->set('status', 'used')
                    ->set('usedby', $_SESSION['user_id'])
                    ->where('pin', $this->request->getPost('pin'))
                    ->update();
                return redirect("signin2")->with("success", "PIN Processed successful, please login to continue");
            } else {
                return redirect("/")->with("success", $this->request->getPost("pin") . " Has been used by another user");
            }
        }
    }
    public function passport()
    {
        if (strlen($_SESSION['photo']) > 0) {
            return redirect("account")->with("success", "You can only upload passport once");
        }
        return view('student/passport');
    }
    public function upload_passport()
    {
        $this->validateData([], [
            'file' => [
                'uploaded[file]',
                'max_size[file,100]',
                'mime_in[file,image/png,image/jpg,image/gif]',
                'ext_in[file,png,jpg,gif,pdf]',
                'max_dims[file,1024,768]',
            ],
        ]);

        $file = $this->request->getFile('filetoupload');

        if (! $path = $file->store()) {
            return redirect()->back()->with('success', 'Upload Failed');
        }
        $data = ['upload_file_path' => $path];
        $filepath = base_url() . "writable/uploads/" . $path;
        //    return redirect()->back()->with('success', 'Upload Successful');
        $document = new DocumentModel();
        $doc = $document->insert([
            'id' => Uuid::uuid4()->toString(),
            'user_id' => $_SESSION['user_id'],
            'type' => 'passport',
            'year_obtained' => 'passport',
            'filepath' => $filepath
        ]);

        if ($doc) {
            return redirect('passport')->with('success', 'Upload successful');
        }
    }
    public function changePassword()
    {
        return view("student/changePassword");
    }
    public function changePswd()
    { {
            if ($_POST['password'] != $_POST['cpassword']) {
                return redirect('password')->with("success", "Confirm Password mismatched, Please try again");
            } else {
                $authmodel = new AuthModel();
                $flag = $authmodel
                    ->set('password', hash('sha512', $_POST['password']))
                    ->where('authId', $_SESSION['user_id'])
                    ->update();
                return redirect('changePassword')->with("success", "Password Changed successfully");
            }
        }
    }
    public function contact()
    {
        if(strlen($_SESSION['kin_fname']) > 0){
            return redirect()->back()->with('success', 'Next of Kin Contact already saved');
        }
        return view("student/contact");
    }
    public function save_contact()
    {
        $contactmodel = new ContactModel();
        $contact = $contactmodel->insert([
            'id' => Uuid::uuid4()->toString(),
            'user_id' => $_SESSION['user_id'],
            'kin_fname' => $_POST['kin_fname'],
            'kin_sname' => $_POST['kin_sname'],
            'kin_email' => $_POST['kin_email'],
            'kin_phone' => $_POST['kin_phone'],
            'kin_address' => $_POST['kin_address'],
            'kin_relationship' => $_POST['kin_relationship']
        ]);
        if ($contact) {
            return redirect()->back()->with('success', 'Next of Kin Contact saved successfully');
        } else {
            return redirect()->back()->with('success', 'Next of Kin Contact save failed');
        }
    }
}
