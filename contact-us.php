<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <title>CONTACT-US - VetEranet</title>
    <?php include 'header.php'?>

    <div class="slider-wrap">
        <div id="slider_1" class="owl-carousel" data-nav="true" data-dots="true" data-autoplay="true" data-autoplaytimeout="7000">
            <div class="slider_item_container" data-bg_img="images/banner3.jpg" data-bg_color="#111111" data-bg_opacity="0.40">
                <div class="item">
                    <div class="slider-content">
                        <div class="container text-center">
                            <div class="row">
                                <div class="slider-bg">
                                    <div class="col-sm-12 wow fadeInUp" data-wow-duration="1s" style="padding-top: 150px;">
                                        <h2 class="light-text-color" data-animation-in="slideInUp" data-animation-out="animate-out fadeIn" style="font-size: 30px">WE NEED PEOPLE TO JOIN US IN ACTION IT GETS TO BE YOU
                                        </h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="section-content-block section-secondary-bg">
        <div class="container">
            <div class="row">
                <div class="col-sm-8 wow fadeInLeft">
                    <div class="contact-form-block">
                        <h2 class="contact-title">Contact Us</h2>
                        <p style="margin-bottom: 20px;">Phone: <strong>Office: (+425) 410 4472 | Cell: (+425) 802 9935</strong></p>
                        
                        <div id="form-message" style="display: none; margin: 16px; padding: 12px; border-radius: 4px;"></div>
                        
                        <script src="https://www.google.com/recaptcha/api.js?render=YOUR_RECAPTCHA_SITE_KEY"></script>
                        <form role="form" action="contact-process.php" method="post" id="contact-form">
                        <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
                        
                            <div class="form-group">
                                <input type="text" class="form-control" id="user_name" name="user_name" placeholder="Name" data-msg="Please Write Your Name" />
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-control" id="user_email" name="user_email" placeholder="Email" data-msg="Please Write Your Valid Email" />
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" id="email_subject" name="email_subject" placeholder="Subject" data-msg="Please Write Your Message Subject" />
                            </div>
                            <div class="form-group">
                                <textarea class="form-control" rows="5" name="email_message" id="email_message" placeholder="Message" data-msg="Please Write Your Message"></textarea>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-theme">Send Now</button>
                            </div>
                        </form>
                        
                        <script>
                        document.getElementById('contact-form').addEventListener('submit', function(e) {
                            e.preventDefault();
                            var form = this;
                            var formData = new FormData(form);
                            var messageBox = document.getElementById('form-message');
                            var submitBtn = form.querySelector('button[type="submit"]');

                            submitBtn.disabled = true;
                            submitBtn.textContent = 'Verifying...';

                            grecaptcha.ready(function() {
                                grecaptcha.execute('YOUR_RECAPTCHA_SITE_KEY', {action: 'submit'})
                                .then(function(token) {
                                    formData.append('g-recaptcha-response', token);

                                    submitBtn.textContent = 'Sending...';

                                    fetch('contact-process.php',{
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(response => response.text())
                                    .then(data => {
                                        messageBox.style.display = 'block';
                                        if (data === 'success') {
                                            messageBox.style.background = '#dcfce7';
                                            messageBox.style.color = '#166534';
                                            messageBox.textContent = 'Message sent successfully! We will get back to you soon.';
                                            form.reset();
                                        } else {
                                            messageBox.style.background = '#fee2e2';
                                            messageBox.style.color = '#991b1b';
                                            messageBox.textContent = data || 'Error sending message. Please try again.';
                                        }
                                    })
                                    .catch(error => {
                                        messageBox.style.display = 'block';
                                        messageBox.style.background = '#fee2e2';
                                        messageBox.style.color = '#991b1b';
                                        messageBox.textContent = 'Error: Could not send message. Please try again.';
                                    })
                                    .finally(() => {
                                        submitBtn.disabled = false;
                                        submitBtn.textContent = 'Send Now';
                                    });
                                });
                            });
                        });
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'?>
</body>
</html>