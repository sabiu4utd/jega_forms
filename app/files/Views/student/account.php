<!doctype html>
<html lang="en">

<?php
$option = "";
foreach ($subject as $row) {
  $option .= "<option>" . $row->subject . "</option>";
} ?>
<meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
<?php echo view('head'); ?>

<body>



  <!-- <section class="pb-5">
      <div class="container">
        <div class="row mb-5">
          <div class="col d-flex align-items-center">
            <div class="d-inline-block p-3 p-md-4 rounded-circle bg-primary-alt">
              <img src="assets/img/icons/theme/general/settings-1.svg" alt="Confirmation Icon" class="icon bg-primary" data-inject-svg="data-inject-svg">
            </div>
            <div class="ml-4">
              <h1 class="mb-2">Account Settings</h1>
              <div class="lead">Manage your profile, billing, and notification preferences.</div>
            </div>
          </div>
        </div>
      </div>
    </section> -->
  <div class="bg-white">
    <div class="container">
      <div class="row">
        <div class="col">
          <ul class="nav nav-tabs border-0" id="myTab" role="tablist">
            <li class="nav-item">
              <a class="nav-link active" id="general-tab" data-toggle="tab" href="#general" role="tab" aria-controls="general" aria-selected="true">Profile</a>
            </li>
            <li class="nav-item">
              <a  class="nav-link" id="billing-tab" data-toggle="tab" href="#olevel" role="tab" aria-controls="olevel" aria-selected="false">Upload Olevel</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="notifications-tab" data-toggle="tab" href="#docs" role="tab" aria-controls="docs" aria-selected="false">Upload Doc</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" style="text-decoration:none" href="<?php echo site_url("passport"); ?>" role="tab" aria-controls="attestation">Upload Passport</a>
            </li>
            
            <li class="nav-item">
              <a class="nav-link" style="text-decoration:none" href="<?php echo site_url("contact"); ?>" role="tab" aria-controls="attestation">Contact</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?php echo site_url("print_form"); ?>" role="tab" aria-controls="attestation">Print Form</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?php echo site_url("changePassword"); ?>" role="tab" aria-controls="attestation">Change Password</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?php echo site_url("logout"); ?>" role="tab" aria-controls="attestation">Logo Out</a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  <section class="bg-light tab-content pt-5">
    <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
      <div class="container">
        <!-- <div class="row mb-4 mb-lg-5">
          <div class="col">
            <div class="d-flex align-items-md-center">
              <img src="<?php echo base_url(); ?>assets/img/placeholder.jpg" alt="Avatar" class="avatar avatar-lg flex-shrink-0">
              <div class="ml-4">
                <button class="btn btn-sm btn-primary">Upload Passort</button>
                <div class="text-small mt-3">For best results, use an image at least 256px by 256px in either .jpg or .png format</div> 
              </div>
            </div>

          </div>
        </div> -->

        <div class="col-lg-8 border-lg-right pr-lg-5">
          <div class="row mb-lg-5">
            <div class="col">
              <h3>Profile Information</h3>
            </div>
          </div>
          <?php if (session()->getflashData('success') != "") { ?>
            <div class="alert alert-warning">
              <?php echo session()->getflashData('success'); ?>
            </div>
          <?php } ?>
          <form>
            <div class="row form-row">
              <div class="col-sm-6">
                <div class="form-group">
                  <label for="city">First Name</label>
                  <input type="text" class="form-control" id="city" value="<?php echo $_SESSION['firstname']; ?>">
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label for="country">Surname</label>
                  <input type="text" class="form-control" id="country" value="<?php echo $_SESSION['surname']; ?>">
                </div>
              </div>
            </div>
            <div class="row form-row">
              <div class="col-sm-6">
                <div class="form-group">
                  <label for="birthday">Other Name</label>
                  <input type="text" class="form-control" value="<?php echo $_SESSION['othername']; ?>">
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label for="country">Email</label>
                  <input type="text" class="form-control" id="country" value="<?php echo $_SESSION['username']; ?>">
                </div>
              </div>
            </div>
            <div class="row form-row">
              <div class="col-sm-6">
                <div class="form-group">
                  <label for="birthday">Phone</label>
                  <input type="text" class="form-control" value="<?php echo $_SESSION['phone']; ?>">
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label for="country">Surname</label>
                  <input type="text" class="form-control" id="country" value="<?php echo $_SESSION['gender'] ?>">
                </div>
              </div>
            </div>
            <div class="row form-row">
              <div class="col-sm-6">
                <div class="form-group">
                  <label for="birthday">Program Applied</label>
                  <input type="text" class="form-control" value="<?php echo $department->dept_name;  ?>">
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label for="country">Application ID</label>
                  <input type="text" class="form-control" value="<?php echo $_SESSION['application_id']; ?>">
                </div>
              </div>
            </div>
            <button class="btn btn-primary" disabled="disabled" type="submit">Save changes</button>
          </form>
        </div>
      </div>
    </div>
    </div>
    <div class="tab-pane fade" id="olevel" role="tabpanel" aria-labelledby="billing-tab">
      <div class="container">
        <div class="row justify-content-between align-items-center mb-4 mb-md-5">
          <div class="col-auto">
            <h3 class="mb-sm-0">Olevel</h3>
          </div>

        </div>
      </div>
      <div class="container form-container">
        <?php if (!$olevel) { ?>
          <form class="text-center" method="post" action="<?php echo site_url('olevel'); ?>">
            <div class="row">
              <div class="col-md-3">
                <div class="form-group">
                  <select name="subject1" class="form-control" required>
                    <option value="" selected disabled> Choose Subject</option>
                    <?php echo $option; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <select name="grade1" id="" class="form-control" required>
                    <option value="" selected disabled>Choose Grade</option>
                    <option value="A1">A1</option>
                    <option value="B2">B2</option>
                    <option value="B3">B3</option>
                    <option value="C4">C4</option>
                    <option value="C5">C5</option>
                    <option value="C6">C6</option>
                    <option value="D7">D7</option>
                    <option value="E8">E8</option>
                    <option value="F9">F9</option>
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <select name="type1" id="" class="form-control" required>
                    <option value="" selected disabled>Choose Exam Type</option>
                    <option value="NECO">NECO</option>
                    <option value="WAEC">WAEC</option>
                    <option value="NABTEC">NABTEC</option>

                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <input type="text" class="form-control" name="exam1" placeholder="Enter Exam Number" required>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-3">
                <div class="form-group">
                  <select name="subject2" class="form-control" required>
                    <option value="" selected disabled> Choose Subject</option>
                    <?php echo $option; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <select name="grade2" id="" class="form-control" required>
                    <option value="" selected disabled>Choose Grade</option>
                    <option value="A1">A1</option>
                    <option value="B2">B2</option>
                    <option value="B3">B3</option>
                    <option value="C4">C4</option>
                    <option value="C5">C5</option>
                    <option value="C6">C6</option>
                    <option value="D7">D7</option>
                    <option value="E8">E8</option>
                    <option value="F9">F9</option>
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <select name="type2" id="" class="form-control" required>
                    <option value="" selected disabled>Choose Exam Type</option>
                    <option value="NECO">NECO</option>
                    <option value="WAEC">WAEC</option>
                    <option value="NABTEC">NABTEC</option>

                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <input type="text" class="form-control" name="exam2" placeholder="Enter Exam Number" required>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-3">
                <div class="form-group">
                  <select name="subject3" class="form-control" required>
                    <option value="" selected disabled> Choose Subject</option>
                    <?php echo $option; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <select name="grade3" id="" class="form-control" required>
                    <option value="" selected disabled>Choose Grade</option>
                    <option value="A1">A1</option>
                    <option value="B2">B2</option>
                    <option value="B3">B3</option>
                    <option value="C4">C4</option>
                    <option value="C5">C5</option>
                    <option value="C6">C6</option>
                    <option value="D7">D7</option>
                    <option value="E8">E8</option>
                    <option value="F9">F9</option>
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <select name="type3" id="" class="form-control" required>
                    <option value="" selected disabled>Choose Exam Type</option>
                    <option value="NECO">NECO</option>
                    <option value="WAEC">WAEC</option>
                    <option value="NABTEC">NABTEC</option>

                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <input type="text" class="form-control" name="exam3" placeholder="Enter Exam Number" required>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-3">
                <div class="form-group">
                  <select name="subject4" class="form-control" required>
                    <option value="" selected disabled> Choose Subject</option>
                    <?php echo $option; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <select name="grade4" id="" class="form-control" required>
                    <option value="" selected disabled>Choose Grade</option>
                    <option value="A1">A1</option>
                    <option value="B2">B2</option>
                    <option value="B3">B3</option>
                    <option value="C4">C4</option>
                    <option value="C5">C5</option>
                    <option value="C6">C6</option>
                    <option value="D7">D7</option>
                    <option value="E8">E8</option>
                    <option value="F9">F9</option>
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <select name="type4" id="" class="form-control" required>
                    <option value="" selected disabled>Choose Exam Type</option>
                    <option value="NECO">NECO</option>
                    <option value="WAEC">WAEC</option>
                    <option value="NABTEC">NABTEC</option>

                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <input type="text" class="form-control" name="exam4" placeholder="Enter Exam Number" required>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-3">
                <div class="form-group">
                  <select name="subject5" class="form-control" required>
                    <option value="" selected disabled> Choose Subject</option>
                    <?php echo $option; ?>
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <select name="grade5" id="" class="form-control" required>
                    <option value="" selected disabled>Choose Grade</option>
                    <option value="A1">A1</option>
                    <option value="B2">B2</option>
                    <option value="B3">B3</option>
                    <option value="C4">C4</option>
                    <option value="C5">C5</option>
                    <option value="C6">C6</option>
                    <option value="D7">D7</option>
                    <option value="E8">E8</option>
                    <option value="F9">F9</option>
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <select name="type5" id="" class="form-control" required>
                    <option value="" selected disabled>Choose Exam Type</option>
                    <option value="NECO">NECO</option>
                    <option value="WAEC">WAEC</option>
                    <option value="NABTEC">NABTEC</option>

                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <input type="text" class="form-control" name="exam5" placeholder="Enter Exam Number" required>
                </div>
              </div>
            </div>

            <button type="submit" class="btn btn-primary">Save Olevel Result</button>
          </form>

      </div>
      <div class="container ">
      <?php } else { ?>
        <div class="row mb-4 mb-md-5">
          <div class="col-md-2">1</div>
          <div class="col-md-8">
            <?php echo $olevel->result; ?>
          </div>
          <div class="col-md-2">
            <a href="<?php echo site_url('drop/' . $olevel->id) ?>" style="color:red; font-weight:bolder">Cancel Upload</a>
          </div>
        </div>
        </tr>

      <?php } ?>
      </div>

    </div>
    <div class="tab-pane fade" id="docs" role="tabpanel" aria-labelledby="notifications-tab">
      <div class="container">
        <div class="row mb-4 mb-md-5">
          <div class="col-auto">
            <h3>Upload Document</h3>
          </div>
        </div>
        <div class="row">
          <div class="col">
            <form method="POST" action="<?php echo site_url("upload_doc"); ?>" enctype="multipart/form-data">
              <div class="custom-control custom-switch mb-4">
                <label for="">Document Type</label>
                <select name="type" id="" class="form-control">
                  <option value="Olevel Result">Olevel </option>
                  <option value="Primary Certificate">Primary Certificate </option>
                  <option value="Indigene Letter">Indigene Letter</option>
                  <option value="Other Document">Others</option>
                </select>
              </div>
              <div class="custom-control custom-switch mb-4">
                <label for="">Year Obtained</label>
                <select name="year_obtained" id="" class="form-control">
                  <?php

                  for ($year = date('Y'); $year >= Date('Y') - 30; $year--) {
                    echo "<option value=" . $year . ">" . $year . "</option>";
                  }

                  ?>
                </select>
              </div>

              <div class="custom-control custom-switch mb-4">
                <input type="file" name="file" class="form-control">
                <hr>
                <button class="btn btn-sm btn-primary" type="submit">Save</button>
              </div>
              <div class="mt-4 mt-md-2">

              </div>
            </form>



            <div class="container bg-white p-5">
              <h5>Uploaded Document</h5>
              <hr />
              <?php $i = 1;
              foreach ($document as $doc) { ?>
                <div class="row mb-4 mb-md-5">
                  <div class="col-md-2">
                    <?php echo $i++;  ?>
                  </div>
                  <div class="col-md-2">
                    <?php echo $doc->type; ?>
                  </div>
                  <div class="col-md-2">
                    <?php echo $doc->year_obtained; ?>
                  </div>
                  <div class="col-md-4">
                    <a href="<?php echo $doc->filepath; ?>" target="_blank">Preview</a>

                  </div>
                  <div class="col-md-2">
                    <a href="<?php echo site_url('drop_doc/' . $doc->id) ?>" style="color:red; font-weight:bolder">Cancel Upload</a>
                  </div>
                </div>
                </tr>

              <?php } ?>
            </div>



          </div>
        </div>
      </div>
    </div>
    <div class="tab-pane fade" id="attestation" role="tabpanel" aria-labelledby="notifications-tab">
      <div class="container">
        <div class="row mb-4 mb-md-5">
          <div class="col-auto">
            <h3>Preferences</h3>
            <div>When would you like to receive notification emails?</div>
          </div>
        </div>
        <div class="row">
          <div class="col">
            <form>
              <div class="custom-control custom-switch mb-4">
                <input type="checkbox" class="custom-control-input" id="switch-1" checked>
                <label class="custom-control-label" for="switch-1">When someone mentions me</label>
              </div>
              <div class="custom-control custom-switch mb-4">
                <input type="checkbox" class="custom-control-input" id="switch-2">
                <label class="custom-control-label" for="switch-2">When someone follows me</label>
              </div>
              <div class="custom-control custom-switch mb-4">
                <input type="checkbox" class="custom-control-input" id="switch-3">
                <label class="custom-control-label" for="switch-3">When shares my activirty</label>
              </div>
              <div class="custom-control custom-switch mb-4">
                <input type="checkbox" class="custom-control-input" id="switch-4" checked>
                <label class="custom-control-label" for="switch-4">When someone messages me</label>
              </div>
              <div class="custom-control custom-switch mb-4">
                <input type="checkbox" class="custom-control-input" id="switch-5">
                <label class="custom-control-label" for="switch-5">There is a sale or promotion</label>
              </div>
              <div class="mt-4 mt-md-5">
                <button class="btn btn-sm btn-primary" disabled type="submit">Save Preferences</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <div class="tab-pane fade" id="print" role="tabpanel" aria-labelledby="notifications-tab">
      <div class="container">
        <div class="row mb-4 mb-md-5">
          <div class="col-auto">
            <h3>Preferences</h3>
            <div>When would you like to receive notification emails?</div>
          </div>
        </div>
        <div class="row">
          <div class="col">
            <form>
              <div class="custom-control custom-switch mb-4">
                <input type="checkbox" class="custom-control-input" id="switch-1" checked>
                <label class="custom-control-label" for="switch-1">When someone mentions me</label>
              </div>
              <div class="custom-control custom-switch mb-4">
                <input type="checkbox" class="custom-control-input" id="switch-2">
                <label class="custom-control-label" for="switch-2">When someone follows me</label>
              </div>
              <div class="custom-control custom-switch mb-4">
                <input type="checkbox" class="custom-control-input" id="switch-3">
                <label class="custom-control-label" for="switch-3">When shares my activirty</label>
              </div>
              <div class="custom-control custom-switch mb-4">
                <input type="checkbox" class="custom-control-input" id="switch-4" checked>
                <label class="custom-control-label" for="switch-4">When someone messages me</label>
              </div>
              <div class="custom-control custom-switch mb-4">
                <input type="checkbox" class="custom-control-input" id="switch-5">
                <label class="custom-control-label" for="switch-5">There is a sale or promotion</label>
              </div>
              <div class="mt-4 mt-md-5">
                <button class="btn btn-sm btn-primary" disabled type="submit">Save Preferences</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer class="bg-primary-3 text-white links-white pb-4 footer-1 text-center">
    (c) <?php echo date("Y"); ?> Designed by MMTECH IT Solutions

  </footer>
  <a href="#top" class="btn btn-primary rounded-circle btn-back-to-top" data-smooth-scroll data-aos="fade-up" data-aos-offset="2000" data-aos-mirror="true" data-aos-once="false">
    <img src="assets/img/icons/interface/icon-arrow-up.svg" alt="Icon" class="icon bg-white" data-inject-svg>
  </a>
  <!-- Required vendor scripts (Do not remove) -->
  <script type="text/javascript" src="assets/js/jquery.min.js"></script>
  <script type="text/javascript" src="assets/js/popper.min.js"></script>
  <script type="text/javascript" src="assets/js/bootstrap.js"></script>

  <!-- 
             This appears in the demo only.  This script ensures our demo countdowns are always showing a date in the future 
             by altering the date before the countdown is initialized 
        -->
  <script type="text/javascript">
    (($) => {
      var now = new Date;
      var day = 864e5;
      var weeksToAdd = 2;
      var tenWeeksFromNow = new Date(+now + day * 7 * weeksToAdd).toISOString().slice(0, 10).replace(/\-/g, 'index-2.html');
      $('[data-countdown-date].add-countdown-time').attr('data-countdown-date', tenWeeksFromNow);
    })(jQuery);
  </script>

  <!-- Optional Vendor Scripts (Remove the plugin script here and comment initializer script out of index.js if site does not use that feature) -->

  <!-- AOS (Animate On Scroll - animates elements into view while scrolling down) -->
  <script type="text/javascript" src="assets/js/aos.js"></script>
  <!-- Clipboard (copies content from browser into OS clipboard) -->
  <script type="text/javascript" src="assets/js/clipboard.min.js"></script>
  <!-- Fancybox (handles image and video lightbox and galleries) -->
  <script type="text/javascript" src="assets/js/jquery.fancybox.min.js"></script>
  <!-- Flatpickr (calendar/date/time picker UI) -->
  <script type="text/javascript" src="assets/js/flatpickr.min.js"></script>
  <!-- Flickity (handles touch enabled carousels and sliders) -->
  <script type="text/javascript" src="assets/js/flickity.pkgd.min.js"></script>
  <!-- Ion rangeSlider (flexible and pretty range slider elements) -->
  <script type="text/javascript" src="assets/js/ion.rangeSlider.min.js"></script>
  <!-- Isotope (masonry layouts and filtering) -->
  <script type="text/javascript" src="assets/js/isotope.pkgd.min.js"></script>
  <!-- jarallax (parallax effect and video backgrounds) -->
  <script type="text/javascript" src="assets/js/jarallax.min.js"></script>
  <script type="text/javascript" src="assets/js/jarallax-video.min.js"></script>
  <script type="text/javascript" src="assets/js/jarallax-element.min.js"></script>
  <!-- jQuery Countdown (displays countdown text to a specified date) -->
  <script type="text/javascript" src="assets/js/jquery.countdown.min.js"></script>
  <!-- jQuery smartWizard facilitates steppable wizard content -->
  <script type="text/javascript" src="assets/js/jquery.smartWizard.min.js"></script>
  <!-- Plyr (unified player for Video, Audio, Vimeo and Youtube) -->
  <script type="text/javascript" src="assets/js/plyr.polyfilled.min.js"></script>
  <!-- Prism (displays formatted code boxes) -->
  <script type="text/javascript" src="assets/js/prism.js"></script>
  <!-- ScrollMonitor (manages events for elements scrolling in and out of view) -->
  <script type="text/javascript" src="assets/js/scrollMonitor.js"></script>
  <!-- Smooth scroll (animation to links in-page)-->
  <script type="text/javascript" src="assets/js/smooth-scroll.polyfills.min.js"></script>
  <!-- SVGInjector (replaces img tags with SVG code to allow easy inclusion of SVGs with the benefit of inheriting colors and styles)-->
  <script type="text/javascript" src="assets/js/svg-injector.umd.production.js"></script>
  <!-- TwitterFetcher (displays a feed of tweets from a specified account)-->
  <script type="text/javascript" src="assets/js/twitterFetcher_min.js"></script>
  <!-- Typed text (animated typing effect)-->
  <script type="text/javascript" src="assets/js/typed.min.js"></script>
  <!-- Required theme scripts (Do not remove) -->
  <script type="text/javascript" src="assets/js/theme.js"></script>
  <!-- This script appears only on the demo.  It is used to delay unnecessary image loading until after the main page content is loaded. -->
  <script type="text/javascript">
    window.addEventListener("load", function() {
      setTimeout(function() {
        const delayedImages = document.querySelectorAll('[data-delay-src]');
        theme.mrUtil.forEach(delayedImages, (index, elem) => {
          const source = elem.getAttribute('data-delay-src');
          elem.removeAttribute('data-delay-src');
          elem.setAttribute('src', source);
        });
      }, 500);
    });
  </script>

  <script type="text/javascript">
    // This script appears only in the demo - it disables forms with no action attribute to prevent 
    // navigating away from the page.
    jQuery("form:not([action])").on('submit', function() {
      return false;
    });
  </script>

</body>




</html>