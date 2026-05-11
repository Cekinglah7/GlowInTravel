document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('carousel-wrapper');

    fetch(`${window.backendUrl}/api/carousels`)
        .then(res => res.json())
        .then(res => {
            if(res && res.data && res.data.length > 0){
                res.data.forEach((carousel, index) => {
                    const slide = document.createElement('div');
                    slide.classList.add('swiper-slide');

                    // Button di carousel

                    let buttons = '';
                    if(index === 0){
                        buttons = `<a href="{{ url('/package') }}" class="nir-btn">Discover More</a>`;
                    } else if(index === 1){
                        buttons =  `<a href="{{ url('/destination') }}" class="nir-btn me-4">Read More</a>
                                    <a href="#footer" class="nir-btn-black">Contact Us</a>`;
                    } else if(index === 2){
                        buttons = `<a href="#faq" class="nir-btn">Make An Enquiry</a>`;
                    } else {
                        buttons = `<a href="{{ url('/about') }}" class="nir-btn">Learn More</a>`;
                    }

                    slide.innerHTML = `
                        <div class="slide-inner">
                            <div class="slide-image" style="background-image:url('${window.backendUrl}/storage/${carousel.carousel_image}')"></div>
                            <div class="swiper-content">
                                <div class="entry-meta mb-2">
                                    <h5 class="entry-category mb-0 white">${carousel.carousel_subtitle}</h5>
                                </div>
                                <h1 class="mb-2"><a href="#" class="white">${carousel.carousel_title}</a></h1>
                                <div class="white mb-0">${carousel.carousel_description}</div>
                                <div class="slider-button d-flex justify-content-center mt-4">
                                    ${buttons}
                                </div>
                            </div>
                            <div class="dot-overlay"></div>
                        </div>
                    `;
                    wrapper.appendChild(slide);
                });

                new Swiper('.swiper-container', {
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                    loop: true,
                    speed: 3000,
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false,
                    }
                });
            }
        })
        .catch(err => console.error(err));
});