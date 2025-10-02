<?php

session_start();

include 'header.php';

require "connect.php";


?>

     <!-- Courses Start -->
     <div class="container-xxl py-6">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 28.125rem;">
                <div class="position-relative h-100">
                        <iframe class="position-relative w-100 h-100"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3001156.4288297426!2d-78.01371936852176!3d42.72876761954724!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4ccc4bf0f123a5a9%3A0xddcfc6c1de189567!2sNew%20York%2C%20USA!5e0!3m2!1sen!2sbd!4v1603794290143!5m2!1sen!2sbd"
                        frameborder="0" style="min-height: 28.125rem; border:0;" allowfullscreen="" aria-hidden="false"
                        tabindex="0"></iframe>
                    </div>
                </div>

                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <h6 class="text-primary text-uppercase mb-2">Contact Us</h6>
                    <h1 class="display-6 mb-4">If You Have Any Query, Please Contact Us</h1>
                    <p class="mb-4">Dear valued visitors, 
                        We would like to express our heartfelt gratitude for your continuous support 
                        and presence on our platform.

                        At EnjoyRide Transportation service, we are dedicated to delivering excellence and ensuring 
                        that your experience with us is nothing short of exceptional. We value your support, 
                        suggestions, and ideas, as they play a crucial role in helping us grow and enhance our offerings. <a href="contact.php">Support Now</a>.</p>
                        </div>
                
        <div class="contact-form">
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <h3 class="title">ENJOYRIDE IS AVALIABLE</h3>

                <div class="col-lg-8 my-6 mb-0 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="bg-primary text-center p-5">
                        <h1 class="mb-4 text-white">Make Appointment</h1>
                        <form>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-0" id="gname"
                                            placeholder="Gurdian Name" name="fname" value="<?php echo htmlspecialchars($fname) ?>" />
                                        <label for="gname">Full Name</label>
                                    </div>
                                    <div style="color: red; font-size: 16px;"><?php echo $errors['fname']; ?></div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control border-0" id="gmail"
                                            placeholder="Gurdian Email" name="email"  value="<?php echo htmlspecialchars($email) ?>" />
                                        <label for="gmail">Your Email</label>
                                    </div>
                                    <div style="color: red; font-size: 16px;"><?php echo $errors['email']; ?></div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-0" id="cname"
                                            placeholder="Phone Number" name="phone" value="<?php echo htmlspecialchars($phone) ?>"/>
                                        <label for="cname">Phone Number</label>
                                    </div>
                                    <div style="color: red; font-size: 16px;"><?php echo $errors['phone']; ?></div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-0" id="cage1"
                                            placeholder="Route From" name="rfrom" value="<?php echo htmlspecialchars($rfrom) ?>" />
                                        <label for="cage1">Route From</label>
                                    </div>
                                    <div style="color: red; font-size: 16px;"><?php echo $errors['rfrom']; ?></div>
                                </div>

                                <div class="col-sm-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-0" id="cage"
                                            placeholder="Route To" name="rto" value="<?php echo htmlspecialchars($rto) ?>" />
                                        <label for="cage">Route to</label>
                                    </div>
                                    <div style="color: red; font-size: 16px;"><?php echo $errors['rto']; ?></div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control border-0" placeholder="Any note for the driver?"
                                            id="message" style="height: 100px" name="message" value="<?php echo htmlspecialchars($message) ?>"></textarea>
                                        <label for="message">Any note for driver?</label>
                                    </div>
                                    <div style="color: red; font-size: 16px;"><?php echo $errors['message']; ?></div>
                                </div>

                                <div class="col-12">
                                    <button class="btn btn-dark w-100 py-3" type="submit" name="send">
                                        Confirm Order
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
                    </div>
                    </div>
                    </div>
               

    <!-- Courses End -->

    <?php
include('footer.php');

?>