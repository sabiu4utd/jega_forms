<style>
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    .card {
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        border-radius: 15px;
        border: none;
        background: linear-gradient(to bottom right, #ffffff, #f8f9fa);
    }

    .card-header {
        background: linear-gradient(135deg, #3498db, #2980b9);
        border-radius: 15px 15px 0 0;
        padding: 25px;
        text-align: center;
    }

    .card-header h2 {
        color: #ffffff;
        margin: 0;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .card-body {
        padding: 40px;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
    }

    form {
        grid-column: 1 / -1;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .row {
        margin-bottom: 0;
    }

    .form-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .form-control {
        border-radius: 8px;
        border: 2px solid #e0e6ed;
        padding: 12px 15px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.2);
        transform: translateY(-2px);
    }

    .btn-primary {
        background: linear-gradient(135deg, #3498db, #2980b9);
        border: none;
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 8px;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        width: 100%;
        max-width: 200px;
        margin: 20px auto;
        display: block;
        grid-column: 1 / -1;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #2980b9, #3498db);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
    }

    .alert {
        border-radius: 8px;
        margin-bottom: 25px;
        padding: 15px 20px;
        grid-column: 1 / -1;
    }

    .mb-3 {
        margin-bottom: 1rem !important;
    }

    @media (max-width: 768px) {
        .card-body {
            padding: 20px;
            grid-template-columns: 1fr;
        }

        form {
            grid-template-columns: 1fr;
        }
    }

    .container {
        max-width: 800px;
        /* Reduced width for better readability */
    }

    .card {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
    }

    .card-header {
        background: #3498db;
        padding: 15px;
    }

    .card-body {
        padding: 20px;
        display: block;
        /* Simplified layout */
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .row {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 15px;
    }

    .col-md-4,
    .col-md-6 {
        flex: 1 1 300px;
        /* More flexible columns */
    }

    .form-control {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .btn-primary {
        width: auto;
        padding: 10px 20px;
        margin: 10px 0;
        background: #3498db;
    }

    @media (min-width: 768px) {
        form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .row {
            grid-column: 1 / -1;
        }

        .col-md-4 {
            width: calc(100% / 3);
        }

        .col-md-6 {
            width: 50%;
        }
    }

    .col-md-4 {
        width: 33.33333333%;
    }

    .col-md-6 {
        width: 50%;
    }

    .row {
        display: flex;
        flex-wrap: wrap;
        margin-right: -15px;
        margin-left: -15px;
    }

    .row>* {
        padding-right: 15px;
        padding-left: 15px;
    }

    form .mb-3:not(.row) {
        grid-column: 1 / -1;
    }

    .form-control {
        width: 100%;
    }
</style>


<div class="container mt-5">
     <div style="background-color: #f8d7da; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        NOTE: Please ensure that you fill out the required form on/or before 20th August, 2025. Your prompt attention to this matter is greatly appreciated to facilitate smooth processing.
    </div>
    <div class="card">
        <div class="card-header">
            <h2>CHST Jega, Returning Students Data Capture</h2>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?php session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?php session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <form action="<?php base_url('student/register') ?>" method="post">
                <?php csrf_field() ?>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="surname" class="form-label">Surname</label>
                        <input type="text" class="form-control" id="surname" name="surname" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="firstname" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="firstname" name="firstname" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="othername" class="form-label">Other Name</label>
                        <input type="text" class="form-control" id="othername" name="othername">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="dob" class="form-label">Date of Birth</label>
                        <input type="date" class="form-control" id="dob" name="dob" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="gender" class="form-label">Gender</label>
                        <select class="form-control" id="gender" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="pnumber" class="form-label">Student Number</label>
                        <input type="text" class="form-control" id="pnumber" name="pnumber" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="deptid" class="form-label">Department</label>
                        <select name="department" id="" class="form-control" required>

                            <option>Community Health Extension Worker CHEW</option>
                            <option>Environmental Health Officer (EHO)</option>
                            <option>Pharmacy Technician</option>
                            <option>Medical Laboratory</option>
                            <option>Public Health Technician</option>
                            <option>Health Information Management </option>
                            <option>Health Education and Promotion </option>
                            <option>Diploma Nutrition and Dietetics</option>
                            <option>Remedial and Gen studies</option>
                            <option>Junior community Health Extension Worker (JCHEW)</option>
                            <option>Reproductive Health (RH)</option>
                            <option>Environmental Health Technician (EVT)</option>
                            <option>Food Hygiene (FH)</option>
                            <option>Environmental Health Assistant (EHA)</option>
                            <option>Epidemiology and Disease Control</option>
                            <option>Public Health Assistant (PHA)</option>

                        </select>
                    </div>

                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="current_level" class="form-label">Current Level</label>
                        <input type="text" class="form-control" id="current_level" name="current_level" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="nin" class="form-label">NIN</label>
                    <input type="text" class="form-control" id="nin" name="nin" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="sponsor_name" class="form-label">Sponsor Name</label>
                        <input type="text" class="form-control" id="sponsor_name" name="sponsor_name" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="sponsor_phone" class="form-label">Sponsor Phone</label>
                        <input type="tel" class="form-control" id="sponsor_phone" name="sponsor_phone" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="kin_name" class="form-label">Next of Kin Name</label>
                        <input type="text" class="form-control" id="kin_name" name="kin_name" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="kin_phone" class="form-label">Next of Kin Phone</label>
                        <input type="tel" class="form-control" id="kin_phone" name="kin_phone" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="nin" class="form-label">Session Admitted</label>
                   <select name="session_admitted" id="" class="form-control" required>
                        <option value="">Select Session</option>
                        <?php for ($i = 2020; $i <= date('Y'); $i++): ?>
                            <option><?php echo $i."/".$i+1; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Register</button>
            </form>
        </div>
    </div>
</div>