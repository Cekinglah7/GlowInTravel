<section class="banner overflow-hidden">
    <div class="slider top50">
        <div class="swiper-container">
            <div class="swiper-wrapper" id="carousel-wrapper">
                <!-- konten ada di InnerHTML carousel.js -->
            </div>
        </div>
    </div>
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
</section>

<script>
    window.backendUrl = "{{config('app.backendUrl')}}";
</script>
<script src="{{ asset('js/carousel.js') }}"></script>
