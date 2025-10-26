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

                        <div>
                            <center>
                                <img src="<?php echo base_url(); ?>assets/img/logo.jpg" style="width:100px; margin:auto; border-radius:360px 360px 360px 360px" alt="logo">
                                <h3>Kebbi State College of Health Science & Technology, Jega</h3>
                                <address>
                                    <h4>Office of the Registrar, Admissions Unit</h4>
                                    <h3>[SETTINGS]</h3>
                                </address>
                            </center>

                        </div>

                        <!-- </div> -->
                        <?php
                        if ($_SESSION['role'] == "ict") { ?>
                            <a href="home2" style='color:black'> <img src="<?php base_url() ?>assets/img/back2.jpg" alt="back" style='width:25px; text-align:right'></a>
                        <?php } else { ?>
                            <a href="home" style='color:black'> <img src="<?php base_url() ?>assets/img/back2.jpg" alt="back" style='width:25px; text-align:right'></a>
                        <?php } ?>

                        <table class="table table-hover">
                            <tr>
                                <td>
                                    <table class="table table-hover">
                                        <tr>
                                            
                                            <th colspan="3"><h3>Sessions</h3></th>
                                        </tr>
                                        <?php $i = 1;
                                        foreach ($session as $r) { ?>
                                            <tr>
                                                <td><?php echo $i++; ?></td>
                                                <td>
                                                    <?php echo  $r->session . "  Academic Session is " ?> <a href="<?php echo site_url('update_session/' . $r->status . "/" . $r->id) ?>"><?php if ($r->status == "inactive") {
                                                     echo "<span style='color:green'>Closed click to open </span>";
                                                     } else {
                                                         echo "<span style='color:red'>Open click to closed</span>";
                                                     } ?></a>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </table>
                                </td>
                                <td>
                                   <table>
                                    <tr>
                                        <td colspan="3">
                                            <h3>Program</h3>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>SN</th>
                                        <th>Program</th>
                                        <th>Status</th>
                                    </tr>
                                    <?php foreach ($dept as $r) { ?>
                                            <tr>
                                                <td><?php echo $i++; ?></td>
                                                <td><?php echo $r->dept_name; ?></td>
                                                <td><a href="<?php echo site_url('update_dept/' . $r->status . "/" . $r->deptid) ?>"><?php if($r->status == "Active"){
                                                    echo "<span style='color:green'>Click to close</span>";
                                                } else {
                                                    echo "<span style='color:red'>click to open</span>";
                                                } ?></a></td>
                                            </tr>
                                        <?php } ?>
                                   </table>
                                </td>
                            </tr>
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



</html>