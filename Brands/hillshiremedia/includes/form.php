<form class="p-4 leadform has-validation-callback" method="POST" action="javascript:;">


    <div class="select-group form-group d-none my-lg-1">
        <select class="form-select" aria-label="What genre or type of book are you planning to write?">
            <option selected>What kind of book are you planning to create?</option>
            <option value="business">Business</option>
            <option value="biography">Biography</option>
            <option value="inspirational">Inspirational</option>
            <option value="non-fiction">Non-Fiction</option>
            <option value="how-to">How-To</option>
            <option value="autobiography/memoir">Autobiography/Memoir</option>
            <option value="self-help">Self-Help</option>
            <option value="children">Children</option>
            <option value="spiritual/religious">Spiritual/Religious</option>
            <option value="fiction">Fiction</option>
            <option value="art/photography">Art/Photography</option>
            <option value="cookbook">Cookbook</option>
            <option value="other">Other</option>
        </select>
    </div>

    <div class="select-group form-group d-none my-lg-1">
        <select class="form-select" aria-label="Approximately how many pages do you expect your book to have?">
            <option selected>How many pages do you expect your manuscript to have?</option>
            <option value="100-200">100 - 200</option>
            <option value="200-400">200 - 400</option>
            <option value="Other">Other</option>
        </select>
    </div>

    <div class="select-group form-group d-none my-lg-1">
        <select class="form-select" aria-label="Have you published any books before?">
            <option selected>Have you previously published a book?</option>
            <option value="yes">Yes</option>
            <option value="no">No</option>
        </select>
    </div>

    <div class="check-group form-group d-none my-lg-1">
        <h6 class="fw-bold text-white">Which services do you need support with?</h6>
        <div class="d-flex flex-wrap column-gap-4 row-gap-2">
            <div class="form-check">
                <input class="form-check-input bg-transparent border" type="checkbox" value="" id="selfpublishing">
                <label class="form-check-label text-white" for="selfpublishing">
                    Self-Publishing
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input bg-transparent border" type="checkbox" value="" id="editing">
                <label class="form-check-label text-white" for="editing">
                    Professional Editing
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input bg-transparent border" type="checkbox" value="" id="coverdesign">
                <label class="form-check-label text-white" for="coverdesign">
                    Custom Cover Design
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input bg-transparent border" type="checkbox" value="" id="formatting">
                <label class="form-check-label text-white" for="formatting">
                    Interior Layout & Formatting
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input bg-transparent border" type="checkbox" value="" id="illustration">
                <label class="form-check-label text-white" for="illustration">
                    Illustration Services
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input bg-transparent border" type="checkbox" value="" id="isbn-purchase">
                <label class="form-check-label text-white" for="isbn-purchase">
                    ISBN Acquisition
                </label>
            </div>
        </div>
    </div>

    <div class="form-main flex-sm-row flex-column gap-4">
        <div class="form-group mb-2 position-relative inp-txt-wrap form-icons ico1">
            <input type="text" class="form-control" name="name" placeholder="Enter Your Name">
        </div>
        <div class="form-group mb-2 position-relative inp-txt-wrap form-icons ico2">
            <input type="email" class="form-control" name="email" placeholder="Email Address"
                data-validation="required">
        </div>
    </div>

    <div class="form-main flex-sm-row flex-column gap-4">
        <div class="form-group mb-2 position-relative inp-txt-wrap">
            <input type="tel" class="form-control" id="phone2" name="phone" placeholder="Phone Number">
        </div>

        <div class="service-group form-group d-none my-lg-1">
            <select class="form-select" aria-label="Select Services">
                <option selected disabled>Select Services</option>
                <option value="publishing">Publishing</option>
                <option value="ghostwriting">Ghostwriting</option>
                <option value="bookcover">Book Cover Design</option>
                <option value="booktrailer">Book Trailer</option>
                <option value="videoanimation">Book Video Animation</option>
                <option value="illustration">Illustration</option>
                <option value="editing&proofreading">Book Editing & Proofreading</option>
                <option value="audiobook">Audiobook</option>
                <option value="bookmarketing">Book Marketing</option>
            </select>
        </div>
    </div>

    <div class="form-group message-group mb-2 position-relative inp-txt-wrap">
        <textarea name="message" id="" placeholder="Enter Your Message"></textarea>
    </div>

    <small style="font-size:11px; color:#aaa; line-height:1.6; display:block; margin-top:10px; text-align:center;">
    By submitting this form, you agree to receive SMS messages from Hillshire Media related to your inquiry. Message frequency may vary (1–5 messages per week). Message and data rates may apply. Reply STOP to opt out or HELP for assistance. View our <a href="https://hillshiremedia.co/privacy/" style="color:#888; text-decoration:underline;">Privacy Policy</a>.
</small>

    <div class="form-group btn-group w-100">
        <div id="formResult"></div>
        <button type="submit" class="banner-btn btn-1 form-control dft-btn p-0 border-0 align-text-top font-weight-bold"
            name="lets write your book" aria-label="Form Banner Button">Let's Write Your
            Book
        </button>
    </div>
</form>