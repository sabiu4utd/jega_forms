<!doctype html>
<html lang="en">



<?php echo view('head'); ?>

<body>
    <div class="loader">
        <div class="loading-animation"></div>
    </div>

    <?php //include('header.php'); 
    ?>

    <section class="bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <!--<div class="col-xl-3 col-lg-2">
            <div class="card card-body shadow-lg">
              <?php //include('sidelink.php'); 
                ?>
            </div>
          </div>-->
                <div class="col-xl-12 col-lg-12">

                    <div data-overlay class="min-vh-100 bg-light d-flex flex-column justify-content-md-center">

                        <section class="py-3">
                            <div class="container">
                                <div class="row justify-content-center">

                                    <div class="col-xl-6 col-lg-6 col-md-8">
                                        <div class="card card-body shadow">
                                            <a href="account" style='color:black'> <img src="<?php base_url() ?>assets/img/back2.jpg" alt="back" style='width:25px; text-align:right'></a>
                                            <?php
                                            if (session()->getflashData('success') != "") {
                                                echo "<div class='alert alert-warning'>";
                                                echo session()->getflashData('success');
                                                echo "</div>";
                                            }
                                            ?>
                                            <h1 class="h5 text-center">Next of Kin Information</h1>
                                            <p>Please fill in the form below to add a next of kin.</p>
                                            <form method="post" action="<?php echo site_url('save_contact'); ?>">
                                                <div class="row mb-3">
                                                    <!-- First Row: First Name & Surname -->
                                                    <div class="col-md-6">
                                                        <label for="firstName" class="form-label">First Name</label>
                                                        <input type="text" class="form-control" name="kin_fname" placeholder="Enter first name" />
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="surname" class="form-label">Surname</label>
                                                        <input type="text" class="form-control" name="kin_sname" placeholder="Enter surname" />
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <!-- Second Row: Email & Phone -->
                                                    <div class="col-md-6">
                                                        <label for="email" class="form-label">Email</label>
                                                        <input type="email" class="form-control" name="kin_email" placeholder="Enter email" />
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="phone" class="form-label">Phone Contact</label>
                                                        <input type="tel" class="form-control" name="kin_phone" placeholder="Enter phone number" />
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <!-- Third Row: Address & Relationship -->
                                                    <div class="col-md-6">
                                                        <label for="address" class="form-label">Address</label>
                                                        <input type="text" class="form-control" name="kin_address" placeholder="Enter address" />
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="relationship" class="form-label">Relationship</label>
                                                        <select class="form-control" id="relationship" name="kin_relationship">
                                                            <option value="">Select Relationship</option>
                                                            <option value="Parent">Parent</option>
                                                            <option value="Spouse">Spouse</option>
                                                            <option value="Sibling">Sibling</option>
                                                            <option value="Child">Child</option>
                                                            <option value="Guardian">Guardian</option>
                                                            <option value="Other">Other</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <button type="submit" class="btn btn-primary">Save</button>
                                            </form>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php //include('footer.php');
    ?>
    <a href="#top" class="btn btn-primary rounded-circle btn-back-to-top" data-smooth-scroll data-aos="fade-up" data-aos-offset="2000" data-aos-mirror="true" data-aos-once="false">
        <img src="assets/img/icons/interface/icon-arrow-up.svg" alt="Icon" class="icon bg-white" data-inject-svg>
    </a>
    <!-- Required vendor scripts (Do not remove) -->
    <script type="text/javascript" src="assets/js/jquery.min.js"></script>
    <script type="text/javascript" src="assets/js/popper.min.js"></script>
    <script type="text/javascript" src="assets/js/bootstrap.js"></script>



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