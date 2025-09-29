// public/assets/js/app.js

document.addEventListener("DOMContentLoaded", () => {
    console.log('livewire:navigated');
    new Swiper(".mySwiper", {

        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        effect: "fade", // opciones: "slide", "fade", "cube", "coverflow", "flip"
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
});
