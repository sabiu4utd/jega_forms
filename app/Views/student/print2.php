


<!doctype html>
<html lang="en">

  

<?php echo view('head'); ?>
  <body>
    <div class="loader">
      <div class="loading-animation"></div>
    </div>
   
    <?php //include('header.php'); ?>

    <section class="bg-light">
      <div class="container">
        <div class="row justify-content-center">
          <!--<div class="col-xl-3 col-lg-2">
            <div class="card card-body shadow-lg">
              <?php//include('sidelink.php'); ?>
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
                    <h1>[ADMISSION APPLICATION FORM]</h1>
                    
                  </address>
                 
                  <div class="mb-4">
                <h2>Payment Receipt</h2>
              </div>
                  </center>
                
                   
                 
                </div>
               
              <!-- </div> -->
              
              
              <table class="table table-hover">
               
                <tr style="font-size:larger">
                    <td>
                       
                        Applicant Name: <?php echo $_SESSION['firstname']." ".$_SESSION['surname']." ".$_SESSION['othername']."<br />"; ?> 
                        Porgram Applied: <?php echo  $dept->dept_name."<br />"; ?> 
                        Phone No: <?php echo $_SESSION['phone']."<br />"; ?> 
                     </td> 
                     <td> 
                     Transaction ID:#<?php echo strtoupper(explode("-",$_SESSION['user_id'])[0]) ."<br />"; ?>
                    </td>
                </tr>
               
                </table>
                
                        <table class="table table-hover">
                        <?php 
                            $i =1; $total = 0;
                            // foreach ($result as $r){
                           
                                echo "<tr>";
                                    echo "<td>";
                                        echo $i;
                                    echo "</td>";
                                    echo "<td>";
                                         echo "Application Form";
                                    echo "</td>";
                                    echo "<td>";
                                        echo number_format(5000, 2,'.',',');
                                    echo "</td>";
                                echo "</tr>";
                                $total = $total + 5000;
                                
                            // $i++; } 
                            
                            echo "<tr>";
                                    echo "<td colspan=2 style=text-align:right; color:cardetblue>";
                                        echo "Total Amount Paid";
                                    echo "</td>";
                                    echo "<td>";
                                        echo number_format($total, 2, '.',',');
                                    echo "</td>";
                                echo "</tr>";
                            
                            
                            ?>
                         
                        </table>
             
              <div>
                
                
                
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <?php //include('footer.php');?>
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
            var now             = new Date;
            var day             = 864e5;
            var weeksToAdd      = 2;
            var tenWeeksFromNow = new Date(+now + day * 7 * weeksToAdd).toISOString().slice(0,10).replace(/\-/g, 'index.html');
            $('[data-countdown-date].add-countdown-time').attr('data-countdown-date', tenWeeksFromNow);
          })(jQuery);
    </script>
      <script> window.print();</script>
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
      window.addEventListener("load",function(){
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
      jQuery("form:not([action])").on('submit', function(){return false;});
    </script>

  </body>



</html>
