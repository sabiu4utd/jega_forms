<!doctype html>
<html lang="en">

<?php
echo view('head');
?>

<body>
  <!-- <div class="loader">
      <div class="loading-animation"></div>
    </div> -->

  <section class="row no-gutters p-0 bg-light min-vh-100">
    <div class="col-lg-5 d-none d-lg-block order-lg-2 bg-dark">
      <br />
      <h2 style="color:white;text-align:center">How to Apply</h2>
      <ul style="color:white; font-size:14pt">
        <li>Obtain scratch card from any commercial bank nationwide</li>
        <li>Visit https://wwww.forms.chstjega.edu.ng</li>
        <li>Click on "Apply Now" to create an account</li>
        <li>Or <a href="<?= base_url('student/register') ?>" class="text-white">Click here</a> for Student Registration</li>
        <li>Enter your details and submit</li>
        <li>After successful Account Creation, login back to the portal with your details</li>
        <li>Enter a 10 digit PIN to pay for the form</li>
        <li>Proceed with the application, choose program of choice</li>
        <li>Upload the following documents</li>
        <li>
          <ul>
            <li>Most recent passport photograp</li>
            <li>Olevel Result</li>
            <li>A level Result (if any)</li>
            <li>Certificate of Indegene</li>
            <li>Other relevant Documents</li>
          </ul>
        </li>
        <li>After successful upload, save your application</li>
        <li>Print your applicaiton form and wait for your admission shortlist</li>
        <li>For complain or enquiry call User Support Unit via  <br />08103709494, 08060698165 or email us @ kescohestj@gmail.com</li>
      </ul>
      
      
      
      
      
      <!-- <img class="flex-fill" src="<?php echo base_url(); ?>assets/img/sign-up.jpg" alt="Image"> -->
    </div>
    <div class="col-lg-7">
      <section class="p-0 bg-gradient text-white">
        <div class="container min-vh-lg-100 d-flex flex-column justify-content-between text-center py-4 py-md-5">
          <img src="<?php echo base_url(); ?>assets/img/logo.jpg" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
          <h3>
            Kebbi State College of Health Sciences & Technology, Jega
          </h3>


          <div class="row justify-content-center my-5">
            <div class="col-xl-7 col-lg-8">
              <div class="card card-body shadow text-left text-dark">
                <?php
                if (session()->getFlashdata('success') !="") {
                  echo "<div class='alert alert-warning'>" . session()->getFlashdata('success') . " </div>";
                } else {
                  echo "<div class='alert alert-warning'>" . session()->getFlashdata('failed') . " </div>";
                }
                ?>
                <form method="POST" action="<?php echo site_url('signin'); ?>">
                  <div class="form-group">
                    <input type="email" class="form-control" name="username" placeholder="Email Address" value="sabiu4utd@gmail.com">
                  </div>
                  <div class="form-group">
                    <input type="password" class="form-control" name="password" placeholder="Password" value="1">
                    <div class="text-right text-small mt-2">
                      <a href="account-forgot-password.html">Forgot Password?</a>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="custom-control custom-checkbox text-small">
                      <input type="checkbox" class="custom-control-input" id="sign-in-remember">
                      <label class="custom-control-label" for="sign-in-remember">Remember me next time</label>
                    </div>
                  </div>
                  <button class="btn btn-primary btn-block" type="submit">Sign In</button>
                </form>
              </div>
              <div class="text-center text-small mt-3">
                New here? <a class="text-white" href="<?php echo site_url('apply'); ?>">Apply Now</a> <br />
                Returning Student <a class="text-white" href="<?php echo site_url('student/register'); ?>">Returning Student</a>
              </div>
            </div>
          </div>
          
        </div>
      </section>
    </div>
  </section>

  <a href="#top" class="btn btn-primary rounded-circle btn-back-to-top" data-smooth-scroll data-aos="fade-up" data-aos-offset="2000" data-aos-mirror="true" data-aos-once="false">
    <img src="<?php echo base_url(); ?>assets/img/icons/interface/icon-arrow-up.svg" alt="Icon" class="icon bg-white" data-inject-svg>
  </a>
  <!-- Required vendor scripts (Do not remove) -->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jquery.min.js"></script>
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
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/aos.js"></script>
  <!-- Clipboard (copies content from browser into OS clipboard) -->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/clipboard.min.js"></script>
  <!-- Fancybox (handles image and video lightbox and galleries) -->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jquery.fancybox.min.js"></script>
  <!-- Flatpickr (calendar/date/time picker UI) -->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/flatpickr.min.js"></script>
  <!-- Flickity (handles touch enabled carousels and sliders) -->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/flickity.pkgd.min.js"></script>
  <!-- Ion rangeSlider (flexible and pretty range slider elements) -->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/ion.rangeSlider.min.js"></script>
  <!-- Isotope (masonry layouts and filtering) -->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/isotope.pkgd.min.js"></script>
  <!-- jarallax (parallax effect and video backgrounds) -->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jarallax.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jarallax-video.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jarallax-element.min.js"></script>
  <!-- jQuery Countdown (displays countdown text to a specified date) -->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jquery.countdown.min.js"></script>
  <!-- jQuery smartWizard facilitates steppable wizard content -->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jquery.smartWizard.min.js"></script>
  <!-- Plyr (unified player for Video, Audio, Vimeo and Youtube) -->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/plyr.polyfilled.min.js"></script>
  <!-- Prism (displays formatted code boxes) -->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/prism.js"></script>
  <!-- ScrollMonitor (manages events for elements scrolling in and out of view) -->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/scrollMonitor.js"></script>
  <!-- Smooth scroll (animation to links in-page)-->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/smooth-scroll.polyfills.min.js"></script>
  <!-- SVGInjector (replaces img tags with SVG code to allow easy inclusion of SVGs with the benefit of inheriting colors and styles)-->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/svg-injector.umd.production.js"></script>
  <!-- TwitterFetcher (displays a feed of tweets from a specified account)-->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/twitterFetcher_min.js"></script>
  <!-- Typed text (animated typing effect)-->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/typed.min.js"></script>
  <!-- Required theme scripts (Do not remove) -->
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/theme.js"></script>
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