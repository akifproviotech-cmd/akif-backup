<div class="form-wrapper">
    <form action="javascript:" class="leadform" method="POST" novalidate="novalidate">

        <div class="form-main mb-2">
            <div class="form-group">
                <input name="name" type="text" placeholder="Your Name" class="form-control">
            </div>

            <div class="form-group email-group">
                <input name="email" type="email" placeholder="Your Email" class="form-control">
            </div>
        </div>

        <div class="form-group mb-2">
            <input name="phone" type="text" placeholder="Phone Number" class="form-control">
        </div>
        
        <div class="form-group mb-2">
            <select class="form-select" aria-label="Default select example">
                <option selected disabled>Select Desired Services</option>
                <option value="publishing">Publishing</option>
                <option value="marketing">Marketing</option>
                <option value="printing">Printing</option>
            </select>
        </div>
        
        <div class="form-group mess-group d-none mb-2">
            <textarea name="message" placeholder="Describe Your Project" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary form-btn center">
            <i class="btn-curve"></i><span class="btn-title">Submit</span></button>

    </form>
</div>