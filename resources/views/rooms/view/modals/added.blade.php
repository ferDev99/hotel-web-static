<!-- Modal -->
<div class="modal fade" id="sc-added-modal" tabindex="-1" aria-labelledby="addedModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h2 class="modal-title w-100 sc-regular-font">
                    {{ env('HOTEL_NAME')}}
                </h2>
                
                {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
            </div>
            <div class="modal-body">
                <div class="container">
                    <div class="text-center" style="padding-top: 50px; padding-bottom: 20px; padding-left: 80px; padding-right: 80px;">

                        <h3 class="fw-bold"><span id="sc-book-selected-room"></span> is now added to your list!</h3>

                        <div class="text-center mt-5">
                            <a
                                type="button"
                                class="sc-btn sc-btn-primary"
                                href="/">
                                Checkout Now
                            </a>
                        </div>

                        <div class="text-center mt-3">
                            <a
                                type="button"
                                class="sc-btn sc-btn-secondary"
                                href="/rooms">
                                Check More Rooms
                            </a>
                        </div>
                    </div>

                    
                    
                </div>
                
            </div>
            
        </div>
    </div>
</div>