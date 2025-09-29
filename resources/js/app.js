import './bootstrap';

import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';

document.addEventListener('livewire:navigated', () => {
    try {
        console.log('livewire:navigated');
        new Swiper(".hero-swiper", {
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            effect: "coverflow",
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: "auto",
            coverflowEffect: {
                rotate: 50,
                stretch: 0,
                depth: 200,
                modifier: 1,
                slideShadows: true,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
        });
    } catch (error) {
        console.log(error);
    }
});
