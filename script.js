document.addEventListener("DOMContentLoaded", function () {
    const slider = document.getElementById("serviceSlider");

    if (!slider) return; // pengaman kalau ID salah

    window.slideLeft = function () {
        slider.scrollBy({
            left: -350,
            behavior: "smooth"
        });
    };

    window.slideRight = function () {
        slider.scrollBy({
            left: 350,
            behavior: "smooth"
        });
    };
});
