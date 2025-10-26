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
                    <div class="card card-body shadow-lg">
                        <!-- <div class="d-flex justify-content-between align-items-start pb-4 pb-md-5 mb-4 mb-md-5 border-bottom"> -->
                        <div>
                            <center>
                                <img src="<?php echo base_url(); ?>assets/img/logo.jpg" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
                                <h3>Kebbi State College of Health Science & Technology, Jega</h3>
                                <address>
                                    <h4>Office of the Registrar, Admissions Unit</h4>
                                    <h3>[<?php echo date('Y') - 1;
                                            echo "/";
                                            echo date('Y'); ?> UNADMITTED APPLICANTS]</h3>
                                </address>
                            </center>



                        </div>

                        <!-- </div> -->

                         <?php
                        if ($_SESSION['role'] == "admission") { ?>
                            <a href="home3" style='color:black'> <img src="<?php base_url() ?>assets/img/back2.jpg" alt="back" style='width:25px; text-align:right'></a>
                        <?php } else { ?>
                            <a href="home" style='color:black'> <img src="<?php base_url() ?>assets/img/back2.jpg" alt="back" style='width:25px; text-align:right'></a>
                            
                        <?php } ?>
                        <table class="table table-hover">
                           <tr>
                            <td colspan="9"></td>
                            <td><a href="#" style='color:black' title="Download Applicant List" style="position: fixed; right: 0; top: 50%; transform: translateY(-50%); width: 100px; height: 40px;"> <img src="<?php base_url() ?>assets/img/download.jpg" alt="back" style='width:25px; text-align:right'></a></td>
                           </tr>
                            <tr>
                                <th>#</th>
                                <th>Application Id</th>
                                <th>Applicant Name</th>
                                <th>Program Applied</th>
                                <th>Gender</th>
                                <th>OLevelResult</th>
                                <th>Proposed</th>
                                <?php if ($_SESSION['role'] == "admin") { ?>
                                    <th>Reject</th>
                                    <th>Admit</th>
                                <?php } ?>
                            </tr>
                            <?php $i = 1;
                            foreach ($records as $r) { ?>
                                <tr style="font-size:x-small">
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $r->application_id; ?></td>
                                    <td><?php echo $r->firstname . " " . $r->surname . " " . $r->othername; ?></td>
                                    <td><?php echo $r->dept_name; ?></td>
                                    <td><?php echo $r->gender; ?></td>
                                    <td><?php echo $r->result; ?></td>
                                    
                                    <td><a href="<?php echo site_url('admission_status/1/' . $r->profileId) ?>">Propose</a></td>
                                    <?php if($_SESSION['role'] == "admin") { ?>
                                    <td><a href="<?php echo site_url('admission_status/2/' . $r->profileId) ?>">Reject</a></td>
                                    <td><a href="<?php echo site_url('admission_status/3/' . $r->profileId) ?>">Admit</a></td>
                                    <?php } ?>

                                </tr>
                            <?php } ?>
                        </table>



                        <div>



                        </div>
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
    

    <!-- Modal -->
    


</html>