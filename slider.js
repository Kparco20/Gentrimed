document.addEventListener("DOMContentLoaded", function () {
    const slides = document.querySelectorAll(".news-slider .slide");
    let currentIndex = 0;
    const intervalTime = 4000; // 4 seconds per slide

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.remove("active");
            slide.style.opacity = "0";
            slide.style.transition = "opacity 1s ease";
        });

        slides[index].classList.add("active");
        slides[index].style.opacity = "1";
    }

    function nextSlide() {
        currentIndex = (currentIndex + 1) % slides.length; // loop back to first slide
        showSlide(currentIndex);
    }

    // Show first slide
    showSlide(currentIndex);

    // Auto slide
    setInterval(nextSlide, intervalTime);
});
