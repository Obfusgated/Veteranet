<footer>

    <section class="footer-widget-area footer-widget-area-bg section-custom-bg" data-bg_img="images/footer_bg.jpg" data-bg_opacity="0.9">

        <div class="container">

            <div class="row">

                <!--  end .col-md-12  -->

            </div> <!--  end .row  -->

            <div class="row">

                <div class="col-md-4 col-sm-6 col-xs-12">

                    <div class="footer-widget">

                        <div class="sidebar-widget-wrapper">

                            <div class="footer-widget-header clearfix">
                                <h3>Contact Us</h3>
                            </div>  <!--  end .footer-widget-header -->


<div class="textwidget">
                                 <i class="fa fa-envelope-o fa-contact"></i> <p>
                                     <a href="mailto:Christopher.Snook@Veteranet.org">Christopher.Snook@Veteranet.org</a><br/>
                                     <a href="mailto:Michael.Clermont@Veteranet.org">Michael.Clermont@Veteranet.org</a>
                                 </p>

                                 <i class="fa-location-arrow fa-contact"></i> <p>
                                    25457 SE 42ND PL<br>
                                    ISSAQUAH, WA 98029
                                 </p>

                                 <i class="fa-phone fa-contact"></i> <p>
                                    Office: (+425) 410 4472<br>
                                    Cell: (+425) 802 9935
                                 </p>
                             </div>

                        </div> <!-- end .footer-widget-wrapper  -->

                    </div> <!--  end .footer-widget  -->

                </div> <!--  end .col-md-4 col-sm-12 -->

                <div class="col-md-4 col-sm-12 col-xs-12">

                    <div class="footer-widget clearfix">

                        <div class="sidebar-widget-wrapper">

                            <div class="footer-widget-header clearfix">
                                <h3>Support Links</h3>
                            </div>  <!--  end .footer-widget-header -->


                            <ul class="footer-useful-links">

                                <li>
                                    <a href="our-vision.php">
                                        <i class="fa fa-caret-right fa-footer"></i>
                                        Our Vision
                                    </a>
                                </li>

                                <li>
                                    <a href="give-help.php">
                                        <i class="fa fa-caret-right fa-footer"></i>
                                        Give Help
                                    </a>
                                </li>

                                <li>
                                    <a href="get-help.php">
                                        <i class="fa fa-caret-right fa-footer"></i>
                                       Get Help
                                    </a>
                                </li>

                                <li>
                                    <a href="donate-now.php">
                                        <i class="fa fa-caret-right fa-footer"></i>
                                        Donate now
                                    </a>
                                </li>

                                <li>
                                    <a href="contact-us.php">
                                        <i class="fa fa-caret-right fa-footer"></i>
                                        Contact
                                    </a>
                                </li>



                            </ul>

                        </div> <!--  end .footer-widget  -->

                    </div> <!--  end .footer-widget  -->

                </div> <!--  end .col-md-4 col-sm-12 -->

                <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="footer-widget">
                        <div class="sidebar-widget-wrapper">
                            <div class="footer-widget-header clearfix">
                                <h3>Subscribe Us</h3>
                            </div>
                            <p>Sign up for updates on veteran housing, AI programs, and Buckley land preservation.</p>
                            <div id="newsletter-form-container" x-data="newsletterForm()">
                                <form id="newsletter-form" @submit.prevent="submitForm">
                                    <div class="form-group mb-2">
                                        <input x-model="email" class="form-control" required placeholder="Enter Your Email" name="EMAIL" type="email">
                                    </div>
                                    <div class="form-group mb-2">
                                        <input x-model="fname" type="text" class="form-control optional" placeholder="First Name (Optional)" name="FNAME">
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-default" :disabled="isSubmitting">
                                            <span x-show="!isSubmitting">Subscribe Now</span>
                                            <span x-show="isSubmitting" x-text="submitText"></span>
                                        </button>
                                    </div>
                                    <p class="newsletter-message mt-2 text-sm" :class="status === 'success' ? 'text-green-600 font-semibold' : 'text-red-600'" x-show="message" x-text="message"></p>
                                </form>
                            </div>
                        </div>
                    </div>

                </div> <!--  end .col-md-4 col-sm-12 -->

            </div> <!-- end row  -->

        </div> <!-- end .container  -->

    </section> <!--  end .footer-widget-area  -->

    <!--FOOTER CONTENT  -->

    <section class="footer-contents">

        <div class="container">

            <div class="row clearfix">

                <div class="col-md-12 col-sm-12 text-center">
                    <p class="copyright-text"> Copyright ©2018 Obfusgate. DESIGNED by <a href="http://www.Obfusgate.com/"
" target="_blank">Obfusgate.com</a> </p>
                </div>  <!-- end .col-sm-6  -->

            </div> <!-- end .row  -->

        </div> <!--  end .container  -->

    </section> <!--  end .footer-content  -->

</footer>

<!-- Back To Top Button  -->

<a id="backTop">Back To Top</a>
<script type="text/javascript" src="//downloads.mailchimp.com/js/signup-forms/popup/embed.js" data-dojo-config="usePlainJson: true, isDebug: false"></script><script type="text/javascript">require(["mojo/signup-forms/Loader"], function(L) { L.start({"baseUrl":"mc.us19.list-manage.com","uuid":"7dccdfb4cbaafb0b76a631021","lid":"4b644f1bc0"}) })</script>
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/wow.min.js"></script>
<script src="js/jquery.backTop.min.js"></script>
<script src="js/waypoints.min.js"></script>
<script src="js/waypoints-sticky.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/jquery.stellar.min.js"></script>
<script src="js/jquery.counterup.min.js"></script>
<script src="js/venobox.min.js"></script>
<script src="js/jquery.countdown.min.js"></script>
<script src="js/custom-scripts.js"></script>

<!-- Newsletter Form Alpine.js Component -->
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('newsletterForm', () => ({
        email: '',
        fname: '',
        lname: '',
        isSubmitting: false,
        submitText: 'Subscribe Now',
        message: '',
        status: null,

        async submitForm() {
            this.isSubmitting = true;
            this.submitText = 'Processing...';
            this.message = '';
            this.status = null;

            try {
                const formData = new FormData();
                formData.append('EMAIL', this.email);
                formData.append('FNAME', this.fname);
                formData.append('LNAME', this.lname);

                const response = await fetch('newsletter-process.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    this.email = '';
                    this.fname = '';
                    this.lname = '';
                    this.status = 'success';
                    this.message = data.message;
                } else {
                    this.status = 'error';
                    this.message = data.message || 'Something went wrong. Please try again.';
                }
            } catch (error) {
                this.status = 'error';
                this.message = 'Connection error. Please try again.';
                console.error('Newsletter submission error:', error);
            } finally {
                this.isSubmitting = false;
                this.submitText = 'Subscribe Now';

                setTimeout(() => {
                    this.message = '';
                    this.status = null;
                }, 5000);
            }
        }
    }));
});
</script>
</body>


</html>