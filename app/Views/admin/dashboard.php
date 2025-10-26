<!doctype html>
<html lang="en">
<?php echo view('head');



?>
<script src="https://js.paystack.co/v2/inline.js"></script>

<body>

  <!-- <div class="loader">
      <div class="loading-animation"></div>
    </div> -->
  <div class="navbar-container">
    <nav class="navbar navbar-expand-lg navbar-light" data-overlay>
      <div class="container">
        <img src="<?php echo base_url(); ?>assets/img/logo.jpg" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
        <h1 style="text-align:center">KEBBI STATE COLLEGE OF HEALTH SCIENCE AND TECHNOLOGY, JEGA</h1>
        <img src="<?php echo base_url(); ?>assets/img/logo.jpg" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
      </div>
    </nav>
  </div>

  <div data-overlay class="min-vh-100 bg-light d-flex flex-column justify-content-md-center; margin-top:10px;">
    <h3 style="text-align: center; color:maroon">[ADMIN DASHBOARD]</h3>
    <?php
    if (session()->getflashData('success') != "") {
      echo "<div class='alert alert-warning'>";
      echo session()->getflashData('success');
      echo "</div>";
    }
    ?>
    <section class="py-3">
      <div class="container">
        <div class="row">
          <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-sm-12">
            <a href="<?php echo site_url("pending"); ?>">
              <div class="card card-body shadow">
                <img src="<?php echo base_url(); ?>assets/img/applicant.jpg" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
                <h4 style="text-align: center;">APPLICANTS</h4>
              </div>
            </a>
            <hr />
          </div>
          <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-sm-12">
            <a href="<?php echo site_url("admitted"); ?>">
              <div class="card card-body shadow">
                <img src="<?php echo base_url(); ?>assets/img/admission.jpg" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
                <h4 style="text-align: center;">ADMITTED</h4>
              </div>
            </a>
          </div>
          <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-sm-12">
            <a href="<?php echo site_url("rejected"); ?>">
              <div class="card card-body shadow">
                <img src="<?php echo base_url(); ?>assets/img/reject.jpg" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
                <h4 style="text-align: center;">REJECTED </h4>
              </div>
            </a>
          </div>
          <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-sm-12">
            <a href="<?php echo site_url("proposed"); ?>">
              <div class="card card-body shadow">
                <img src="<?php echo base_url(); ?>assets/img/proposed.png" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
                <h4 style="text-align: center;">PROPOSED</h4>
              </div>
            </a>
            <hr />
          </div>
        </div>
        <div class="row" style="margin-top: -10px;">
          <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-sm-12">
            <a href="<?php echo site_url("fetch-user"); ?>">
              <div class="card card-body shadow">
                <img src="<?php echo base_url(); ?>assets/img/manage1.jpg" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
                <h4 style="text-align: center;">MANAGE USERS</h4>
              </div>
            </a>
            <hr />
          </div>
          <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-sm-12">
            <a href="<?php echo site_url("settings"); ?>">
              <div class="card card-body shadow">
                <img src="<?php echo base_url(); ?>assets/img/settings.jpg" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
                <h4 style="text-align: center;">SETTINGS</h4>
              </div>
            </a>
            <hr />
          </div>
          <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-sm-12">
            <a href="<?php echo site_url("reports"); ?>">
              <div class="card card-body shadow">
                <img src="<?php echo base_url(); ?>assets/img/analysis.jpg" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
                <h4 style="text-align: center;">REPORTS</h4>
              </div>
            </a>
          </div>
          <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-sm-12">
            <a href="<?php echo site_url("payments"); ?>">
              <div class="card card-body shadow">
                <img src="<?php echo base_url(); ?>assets/img/naira.jpg" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
                <h4 style="text-align: center;">PAYMENTS</h4>
              </div>
            </a>
            <hr />
          </div>


        </div>
        <div class="row" style="margin-top: -10px;">
          <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-sm-12">
            <a href="#" data-toggle="modal" data-target="#exampleModal">
              <div class="card card-body shadow">
                <img src="<?php echo base_url(); ?>assets/img/download.jpg" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
                <h4 style="text-align: center;" data-toggle="modal" data-target="#exampleModal">DOWNLOAD </h4>
              </div>
            </a>
          </div> <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-sm-12">
            <a href="<?php echo site_url("password"); ?>">
              <div class="card card-body shadow">
                <img src="<?php echo base_url(); ?>assets/img/password.jpg" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
                <h4 style="text-align: center;">PASSWORD</h4>
              </div>
            </a>
          </div>
          <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-sm-12">
            <a href="<?php echo site_url("pin_status"); ?>">
              <div class="card card-body shadow">
              <img src="<?php echo base_url(); ?>assets/img/pin.jpg" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
              <h4 style="text-align: center;">MANAGE PINS </h4>
              </div>
            </a>
          </div>
           <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-sm-12">
            <a href="<?php echo site_url("logout"); ?>">
              <div class="card card-body shadow">
                <img src="<?php echo base_url(); ?>assets/img/signout.jpg" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
                <h4 style="text-align: center;">LOGOUT </h4>
              </div>
            </a>
          </div>


        </div>


      </div>
    </section>
  </div>
  <!-- PIN Modal -->
  

 

  <a href="#top" class="btn btn-primary rounded-circle btn-back-to-top" data-smooth-scroll data-aos="fade-up" data-aos-offset="2000" data-aos-mirror="true" data-aos-once="false"></a>
  <!-- Required vendor scripts (Do not remove) -->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/popper.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/bootstrap.js"></script>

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

    //Payment gateway integration 

    const paymentForm = document.getElementById('paymentForm');
    paymentForm.addEventListener("submit", payWithPaystack, false);

    function payWithPaystack(e) {
      e.preventDefault();

      let handler = PaystackPop.setup({
        key: 'pk_test_9e27f42ce0c0dbd5fc415b90caaaa75f7babe222', // Replace with your public key
        email: document.getElementById("email-address").value,
        amount: document.getElementById("amount").value * 100,
        currency: 'NGN',
        ref: '' + Math.floor((Math.random() * 1000000000) + 1), // generates a pseudo-unique reference. Please replace with a reference you generated. Or remove the line entirely so our API will generate one for you
        // label: "Optional string that replaces customer email"
        onClose: function() {
          alert('Window closed.');
        },
        callback: function(response) {
          let message = 'Payment complete! Reference: ' + response.reference;
          location.href = "form_payment";
          //alert(message);

        }
      });

      handler.openIframe();
    }
  </script>
  <script src="https://js.paystack.co/v1/inline.js"></script>

  <script>
    // Initialize Bootstrap modal functionality
    $(document).ready(function() {
      // Ensure modal triggers work properly
      $('[data-toggle="modal"]').on('click', function(e) {
        e.preventDefault();
        var target = $(this).attr('data-target');
        $(target).modal('show');
      });
    });
  </script>

  <!-- Modal -->
  <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Download Applicant List</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="<?php echo site_url('download') ?>" method="post">
            <div class="form-group">
              <select name="status" class="form-control">
                <option value="">Select Applicant by Status</option>
                <option value="all">All</option>
                <option value="admitted">Admitted</option>
                <option value="rejected">Rejected</option>
                <option value="proposed">Proposed</option>
                <option value="pending">Pending</option>
              </select>
            </div>
            <button type="submit" class="btn btn-primary">Download</button>
          </form>
        </div>
      </div>
    </div>
  </div>

</body>

</html>