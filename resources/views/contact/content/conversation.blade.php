<section>
    <div class="wrapper">
        <div class="image-layout">

        </div>

        <div class="content-layout sc-body-bg-primary">
            <form action="">
                <div class="sc-text-light-color">
                    <h3>Let's start a conversation</h3>

                </div>

                <div class="row g-3">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="contactFormName" class="form-label sc-text-light-color">
                                <span>Your Name</span>
                            </label>
                            <input
                                type="text"
                                id="contactFormName"
                                class="form-control rounded-0"
                                placeholder="ex. JOHN DOE"
                            />
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="contactFormEmail" class="form-label sc-text-light-color">
                                <span>Your Email</span>
                            </label>
                            <input
                                type="email"
                                id="contactFormEmail"
                                class="form-control rounded-0"
                                placeholder="ex. johndoe@email.com"
                            />
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="contactFormMessage" class="form-label sc-text-light-color">
                                <span>Your Message</span>
                            </label>
                            <textarea
                                id="contactFormMessage"
                                class="form-control rounded-0"
                                cols="30"
                                rows="5"
                                placeholder="any message here...">
                            </textarea>
                        </div>
                    </div>
                    <div class="d-grid gap-2 mt-4">
                        <a
                            type="button"
                            class="sc-btn sc-btn-secondary"
                            href="{{ url('/checkout') }}">
                            Send Your Message
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>