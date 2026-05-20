<div class="form-wrapper">
    <!-- <h2>Let's Get Started</h2> -->
    <!-- <form action="javascript:" class="leadform" method="POST" novalidate="novalidate">
        <div class="form-group">
            <input name="name" type="text" placeholder="Your Name" class="form-control">
        </div>
        <div class="form-group">
            <input name="email" type="email" placeholder="Your Email" class="form-control">
        </div>
        <div class="form-group">
            <input name="phone" type="text" placeholder="Phone Number" class="form-control">
        </div>
        <div class="form-group">
            <textarea name="message" id="" rows="5" class="form-control" placeholder="Message"></textarea>
        </div>
        <button type="submit" class="thm-btn-primary w-100 center">
            <i class="btn-curve"></i><span class="btn-title">Submit</span></button>
    </form> -->
    <form action="javascript:" class="leadform" method="POST" novalidate="novalidate">
        <h3 class="text-white pb-3">Get a Free Quote</h3>

        <div class="form-row">
            <div class="form-group">
                <input type="text" class="form-control" name="name" required placeholder="Full Name">
            </div>
            <div class="form-group">
                <input type="email" class="form-control email" name="email" required placeholder="Email">
            </div>
        </div>

        <div class="form-group">
            <input type="tel" class="form-control" name="phone" required placeholder="Phone Number">
        </div>

        <div class="form-group">
            <textarea class="form-control" name="message" required placeholder="I am looking for..." style="height:110px;"></textarea>
        </div>

        <label class="label-font">
            <input type="checkbox" name="bn_emailPromotional" required checked>
            Please CHECK THE BOX to COMMUNICATE VIA SMS OR EMAIL (
            <a href="privacy-policy.php">PRIVACY POLICY</a> &amp;
            <a href="terms-and-conditions.php">TERM &amp; CONDITIONS</a>)
            - Carrier charges may apply for SMS. Reply STOP or UNSUBSCRIBE to STOP to unsubscribe anytime.
        </label>

        <div class="py-2">
            <input type="submit" class="call-now-btn" value="Let's Get Started">
        </div>
    </form>

</div>