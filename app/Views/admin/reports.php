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
                                            echo date('Y'); ?> APPLICATION REPORT]</h3>
                                </address>
                            </center>



                        </div>

                        <!-- </div> -->

                        <a href="home" style='color:black'> <img src="<?php base_url() ?>assets/img/back2.jpg" alt="back" style='width:25px; text-align:right'></a>
                        <table class="table table-hover">
                            <tr style="background-color: maroon; color:white">
                                <td colspan='2'>APPLICANTS</td>
                            </tr>

                            <tr>
                                <td>Total Applicants</td>
                                <td><?php echo $total_applicants; ?></td>
                            </tr>
                            <tr>
                                <td>Male Applicants</td>
                                <td><?php echo $male_total; ?></td>
                            </tr>
                            <tr>
                                <td>Female Applicants</td>
                                <td><?php echo $female_total; ?></td>
                            </tr>
                            <tr style="background-color: maroon; color:white">
                                <td colspan='2'>PROGRAMS</td>
                            </tr>
                            <tr>
                                <td>Community Health</td>
                                <td>
                                    Male: <?php echo $community_health_male?> <br />
                                    Feale: <?php echo $community_health_female?> <br />
                                </td>
                            </tr>
                            <tr>
                                <td>Environmental Health</td>
                                <td>
                                    Male: <?php echo $environmental_health_male?> <br />
                                    Feale: <?php echo $environmental_health_female?> <br />
                                </td>
                            </tr>
                            <tr>
                                <td>Pharmacy Technician</td>
                                <td>
                                    Male: <?php echo $pharmacy_technician_male?> <br />
                                    Feale: <?php echo $pharmacy_technician_female?> <br />
                                </td>
                            </tr>

                            <tr>
                                <td>Medical Laboratory</td>
                                <td>
                                    Male: <?php echo $medical_laboratory_male?> <br />
                                    Feale: <?php echo $medical_laboratory_female?> <br />
                                </td>
                            </tr>

                            <tr>
                                <td>Public Health</td>
                                <td>
                                    Male: <?php echo $ph_male?> <br />
                                    Feale: <?php echo $ph_female?> <br />
                                </td>
                            </tr>

                            <tr>
                                <td>Health Information Management</td>
                                <td>
                                    Male: <?php echo $him_male?> <br />
                                    Feale: <?php echo $him_female?> <br />
                                </td>
                            </tr>

                            <tr>
                                <td>Health Education and Promotion</td>
                                <td>
                                    Male: <?php echo $hep_male?> <br />
                                    Feale: <?php echo $hep_female?> <br />
                                </td>
                            </tr>

                            <tr>
                                <td>Nutrition and Dietetics</td>
                                <td>
                                    Male: <?php echo $nutrition_male?> <br />
                                    Feale: <?php echo $nutrition_female?> <br />
                                </td>
                            </tr>

                            <tr>
                                <td>Remedial and Gen studies</td>
                                <td>
                                    Male: <?php echo $remedial_male?> <br />
                                    Feale: <?php echo $remedial_female?> <br />
                                </td>
                            </tr>
                             <tr>
                                <td>Junior community Health Extension Worker (JCHEW)</td>
                                <td>
                                    Male: <?php echo $jchew_male; ?> <br />
                                    Feale: <?php echo $jchew_female; ?> <br />
                                </td>
                            </tr>
                            <tr>
                                <td>Reproductive Health (RH)</td>
                                <td>
                                    Male: <?php echo $rh_male; ?> <br />
                                    Feale: <?php echo $rh_female; ?> <br />
                                </td>
                            </tr>
                            <tr>
                                <td>Environmental Health Technician (EVT)</td>
                                <td>
                                    Male: <?php echo $evt_male; ?> <br />
                                    Feale: <?php echo $evt_female; ?> <br />
                                </td>
                            </tr>
                            <tr>
                                <td>Food Hygiene (FH)</td>
                                <td>
                                    Male: <?php echo $fh_male; ?> <br />
                                    Feale: <?php echo $fh_female; ?> <br />
                                </td>
                            </tr>
                            <tr>
                                <td>Environmental Health Assistant (EHA)</td>
                                <td>
                                    Male: <?php echo $eha_male; ?> <br />
                                    Feale: <?php echo $eha_female; ?> <br />
                                </td>
                            </tr>
                            <tr>
                                <td>Epidemiology and Disease Control</td>
                                <td>
                                    Male: <?php echo $edc_male; ?> <br />
                                    Feale: <?php echo $edc_female; ?> <br />
                                </td>
                            </tr>
                            <tr>
                                <td>Public Health Assistant (PHA)</td>
                                <td>
                                    Male: <?php echo $pha_male; ?> <br />
                                    Feale: <?php echo $pha_female; ?> <br />
                                </td>
                            </tr>













                            <tr style="background-color: maroon; color:white">
                                <td colspan='2'>ADMISSIONS</td>
                            </tr>
                            <tr>
                                <td>Unadmitted</td>
                                <td><?php echo $pending?></td>
                            </tr>
                            <tr>
                                <td>Prposed</td>
                                <td><?php echo $proposed?></td>
                            </tr>
                            <tr>
                                <td>Rejected</td>
                                <td><?php echo $rejected?></td>
                            </tr>
                            <tr>
                                <td>Admitted</td>
                                <td><?php echo $admitted?></td>
                            </tr>
                            <tr style="background-color: maroon; color:white">
                                <td colspan='2'>APPLICANT BY STATES</td>
                            </tr>
                            <tr>
                                <td>Kebbi</td>
                                <td><?php echo $kebbi?></td>
                            </tr>
                            <tr>
                                <td>Others</td>
                                <td><?php echo $others?></td>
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