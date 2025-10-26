<!doctype html>
<html lang="en">
<?php echo view('head');

$opt = "";
foreach ($list as $row) {
  $opt .= "<option value=" . $row->deptid . " >" . $row->dept_name . " </option>";
}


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
    <h3 style="text-align: center; color:maroon">[ORDER APPLICATION FORM]</h3>
    <section class="py-3">
      <div class="container">
        <div class="row">
          <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-sm-12">
            <div class="card card-body shadow">
              <h1 class="h5 text-center"> Welcome Mr. <?php echo $_SESSION['firstname'] . " " . $_SESSION['surname']; ?></h1>
              <img src="<?php echo base_url(); ?>assets/img/placeholder.jpg" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
            </div>
            <hr />
            <div class="card card-body shadow">
            <form method="POST" action="<?php echo site_url('process_pin'); ?>">
                <div class="form-group">
                  <label for="program">
                    <div class="alert alert-info">Obtain Scratch Card from any of our accredited agents, scratched it and enter the 10 Digits PIN to proceed with your application  </div>
                    </label>
                  <input type="text" name="pin" class="form-control" placeholder="Enter 10 Digits PIN">
                </div>
               <button type="submit" class="btn btn-primary">Proceed</button>
            </form>
            </div>
          </div>
          
          <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-sm-12">
            <div class="card card-body shadow">
              <div class="alert alert-danger"> E-payment currently unavailable please be patient while we are working to have it fixed</div>
              <h1 class="h5 text-center">Choose Programme to Apply</h1>
              <form id = "paymentForm">
                <div class="form-group">
                  <label for="program">Program</label>
                  <select class="form-control" id="program" name="program">
                    <?php echo $opt; ?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="amount">Amount</label>
                  <input type="text" value="5000" id="amount" disabled class="form-control">
                  <input type="hidden" name="amount" value="5000" id="amount" class="form-control">
                </div>
                <div class="form-group">
                  <label for="fname">Full Name</label>
                  <input type="text" value="<?php echo $_SESSION['firstname'] . " " . $_SESSION['surname']; ?>" id="fname" disabled class="form-control">
                  <input type="hidden" id="first-name" name="fname" value="<?php echo $_SESSION['firstname'] . " " . $_SESSION['surname']; ?>">
                </div>
                <div class="form-group">
                  <label for="amount">email</label>
                  <input type="text" value="<?php echo $_SESSION['username'] ?>" id="amount" disabled class="form-control">
                  <input type="hidden" name="email" value="<?php echo $_SESSION['username'] ?>" id="email-address">
                </div>
                <!-- <button class="btn btn-primary btn-block" type="submit">Pay Now</button> -->
                <!-- <button type="submit" name="pay_now" id="pay-now" title="Pay now" onclick="payWithPaystack()">Pay now</button> -->
              </form>
            </div>

          </div>
        </div>
      </div>
    </section>
  </div>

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
          location.href="form_payment";
          //alert(message);

        }
      });

      handler.openIframe();
    }
  </script>
   <script src="https://js.paystack.co/v1/inline.js"></script> 

</body>




</html>