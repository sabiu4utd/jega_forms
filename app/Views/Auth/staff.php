<!doctype html>
<html lang="en">


<?php echo view('head'); ?>


<style>
  .dropdown {
    position: relative;
    display: inline-block;
  }

  .dropdown-content {
    display: none;
    position: absolute;
    background-color: #f9f9f9;
    min-width: 160px;
    border: 1px solid #ccc;
    z-index: 1;
  }

  .dropdown-content div {
    padding: 8px 12px;
    cursor: pointer;
  }

  .dropdown-content div:hover {
    background-color: #f1f1f1;
  }

  .show {
    display: block;
  }
</style>

<?php
$opt = "";
foreach ($list as $row) {
  $opt .= "<option value=" . $row->deptid . " >" . $row->dept_name . " </option>";
}
$state_options = "";
foreach ($state as $st) {
  $state_options .= "<option value=" . $st->stateid . " >" . $st->state_name . " </option>";
}
$lgas_options = "";
foreach ($lga as $lg) {
  $lgas_options .= "<option value=" . $lg->id . " >" . $lg->lga_name . " </option>";
}
?>

<body>
  <!-- <div class="loader"
      <div class="loading-animation"></div>
    </div> -->

  <section class="row no-gutters p-0 bg-light min-vh-100">
    <!-- <div class="col-lg-5 d-none d-lg-block order-lg-2">
      <img class="flex-fill" src="assets/img/account.jpg" alt="Image">
    </div> -->
    <div class="col-lg-12">
      <section class="p-0 bg-gradient text-white">
        <div class="container min-vh-lg-100 d-flex flex-column justify-content-between text-center py-4 py-md-5">

        <img src="<?php echo base_url(); ?>assets/img/logo.jpg" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
          <h3>
           Staff Data Capature Page
          </h3>

          <div class="row justify-content-center my-5">
            <div class="col-xl-7 col-lg-8">
              <!-- <h1 class="h2 text-center mb-lg-5">Create Account</h1> -->
              <div class="card card-body shadow text-left text-dark mt-100px">

                <?php
                if (session()->getFlashdata('failed') != "") {
                  echo "<div class='alert alert-warning'>" . session()->getFlashdata('failed') . " </div>";
                }
                ?>
                <form method="post" action="<?php echo site_url("staff_data"); ?>">
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="firstname">Firstname</label>
                      <input type="text" class="form-control" name="firstname"  required>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="surname">Surname</label>
                      <input type="text" class="form-control" name="surname"  required>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="email">Email Address</label>
                   <input type="email" class="form-control" name="email"  required>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="phone">Phone Number</label>
                    <input type="text" class="form-control" name="phone" required>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="stateid">State</label>
                    <select name="stateid" id="state" class="form-control" required>
                      <option value="" selected disabled>Choose State</option>
                      <?php echo $state_options; ?>
                    </select>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="lgaid">LGA</label>
                    <select name="lgaid" id="lga" class="form-control" required>
                      <option value="" selected disabled>Choose LGA</option>
                    </select>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="dofa">Date of first Appointment</label>
                      <input type="date" class="form-control" name="dofa" >
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="dopa">Date of present Appointment</label>
                      <input type="date" class="form-control" name="dopa"  required>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6 mb-3">
                          <label for="gl">Grade Level</label>
                      <input type="text" class="form-control" name="gl" >
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="compno">Computer Number</label>
                      <input type="text" class="form-control" name="compno"  required>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="gender">Gender</label>
                      <select name="gender" id="" class="form-control" required>
                        <option value="" selected disabled>Choose Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                      </select>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="deptid">Departments</label>
                      <select name="deptid" id="" class="form-control" required>
                        <option value="" selected disabled>Choose Departments</option>
                        <?php echo $opt; ?>
                      </select>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6 mb-3">
                        <label> Academic Qualifications</label>
                      <input type="text" class="form-control" name="acad_qual" >
                    </div>
                    <div class="col-md-6 mb-3">
                        <label> Professional Qualification</label>
                      <input type="text" class="form-control" name="prof_qual"  required>
                    </div>
                  </div>

                  <div class="row">
                 
                    <div class="col-md-12 mb-3">
                    <label> Permanent Address</label>
                    <textarea name="address" class="form-control"></textarea>
                    </div>
                  </div>
                 
                  <div class="row">
                    <div class="col-md-6 mb-3">
                        
                    <input type="password" class="form-control" disabled required>
                    </div>
                    <div class="col-md-6 mb-3">
                    <button class="btn btn-primary btn-block" type="submit">Submit</button>
                    </div>
                  </div>
                </form>
              </div>
              <div class="text-center text-small mt-3">
                Already have an account? <a class="text-white" href="<?php echo site_url("/"); ?>">Sign in here</a>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  </section>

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


    $(document).ready(function() {
      $('#state').change(function() {
        var stateid = $(this).val();
        if (stateid) {
          $.ajax({
            url: '<?= base_url('local_government') ?>', // Update with your base URL  
            type: 'POST',
            data: {
              stateid: stateid
            },
            success: function(data) {
              $('#lga').empty(); // Clear previous local governments  
              $('#lga').append('<option value="">Select Local Government</option>'); // Reset to default  
              $.each(data, function(key, value) {

                $('#lga').append('<option value="' + value.id + '">' + value.lga_name + '</option>');
              });
            }
          });
        } else {
          $('#lga').empty().append('<option value="">Select Local Government</option>');
        }
      });
    });
  </script>

</body>


<!-- Mirrored from jumpstart.mediumra.re/account-sign-up-cover.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 09 Mar 2025 09:37:58 GMT -->

</html>