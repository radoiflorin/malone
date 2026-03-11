<?= $this->include('partials/header') ?>

            <div id="top"></div>

            <section class="bg-dark text-light relative jarallax">
                <div class="de-gradient-edge-top"></div>
                <img src="images/background/6.webp" class="jarallax-img" alt="">
                <div class="container relative z-2">
                    <div class="row gy-4 gx-5 justify-content-center">
                        <div class="col-lg-12 text-center">
                            <div class="spacer-double sm-hide"></div>
                            <h1 class="mb-3 wow fadeInUp" data-wow-delay=".2s">Contact</h1>
                            <div class="border-bottom mb-3"></div>
                            <ul class="crumb wow fadeInUp">
                                <li><a href="index.php">Home</a></li>
                                <li class="active">Contact</li>
                            </ul>   
                        </div>
                    </div>
                </div>

                <div class="sw-overlay"></div>
            </section>


            <section>
                <div class="container">
                    <div class="row g-4 justify-content-between">
                        <div class="col-lg-6">
                            <div class="p-40 h-100 jarallax rounded-1 overflow-hidden">
                                <img src="images/background/2.webp" class="jarallax-img" alt="">
                                <div class="sw-overlay"></div>
                                <div class="gradient-edge-bottom h-80"></div>
                                <div class="relative z-2">
                                    <div class="subtitle">Get In Touch</div>
                                    <h2 class="wow fadeInUp">We are always ready to help you</h2>

                                    <p>Whether you have a question, a suggestion, or just want to say hello, this is the place to do it. Please fill out the form below with your details and message, and we'll get back to you as soon as possible.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="p-40 bg-dark-2 text-light rounded-1">
                                <h3>Get In Touch</h3>
                                <form name="contactForm" id="contact_form" class="relative z1000" method="post" action="contact.php">

                                    <div class="field-set">
                                        <input type="text" name="name" id="name" class="form-control" placeholder="Your Name" required>
                                    </div>

                                    <div class="field-set">
                                        <input type="text" name="email" id="email" class="form-control" placeholder="Your Email" required>
                                    </div>

                                    <div class="field-set">
                                        <input type="text" name="phone" id="phone" class="form-control" placeholder="Your Phone" required>
                                    </div>

                                    <div class="field-set mb20">
                                        <textarea name="message" id="message" class="form-control" placeholder="Your Message" required></textarea>
                                    </div>


                                    <div id='submit' class="mt20">
                                        <input type='submit' id='send_message' value='Send Message' class="btn-main">
                                    </div>

                                    <div id="success_message" class='success'>
                                        Your message has been sent successfully. Refresh this page if you want to send more messages.
                                    </div>
                                    <div id="error_message" class='error'>
                                        Sorry there was an error sending your form.
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>

                    <div class="spacer-double"></div>

                    <div class="row g-4">
                        <div class="col-lg-4">
                            <h4>AutoDetail HQ</h4>
                            <i class="icofont-location-pin me-2 id-color"></i><span>125 Sunset Blvd, Los Angeles, CA</span><br>
                            <i class="icofont-phone me-2 id-color"></i><span>(213) 555-0181</span><br>
                            <i class="icofont-clock-time me-2 id-color me-2 id-color"></i><span>Monday - Friday 08.00 - 18.00</span>
                        </div>

                        <div class="col-lg-4">
                            <h4>AutoDetail East</h4>
                            <i class="icofont-location-pin me-2 id-color"></i><span>802 Riverfront Drive, Riverside, CA</span><br>
                            <i class="icofont-phone me-2 id-color"></i><span>(951) 555-0264</span><br>
                            <i class="icofont-clock-time me-2 id-color me-2 id-color"></i><span>Monday - Friday 08.00 - 18.00</span>
                        </div>

                        <div class="col-lg-4">
                            <h4>AutoDetail North</h4>
                              <i class="icofont-location-pin me-2 id-color"></i><span>3300 Silverstone Ave, San Jose, CA</span><br>
                              <i class="icofont-phone me-2 id-color"></i><span>(408) 555-0390</span><br>
                              <i class="icofont-clock-time me-2 id-color me-2 id-color"></i><span>Monday - Friday 08.00 - 18.00</span>
                        </div>
                    </div>

                </div>
            </section>

        </div>
        <!-- content end -->

        <?= $this->include('partials/footer') ?>
