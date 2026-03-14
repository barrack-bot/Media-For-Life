document.addEventListener('DOMContentLoaded', function() {
    // Get all carousel slides and dots
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.carousel-dot');
    let currentSlide = 0;
    const slideCount = slides.length;
    let slideInterval;

    // Function to show a specific slide
    function showSlide(index) {
        // Hide all slides and remove active class from dots
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('bg-white', 'shadow-lg', 'scale-125'));
        dots.forEach(dot => dot.classList.add('bg-white/40'));
        
        // Show the current slide and update dot
        slides[index].classList.add('active');
        dots[index].classList.remove('bg-white/40');
        dots[index].classList.add('bg-white', 'shadow-lg', 'scale-125');
        
        currentSlide = index;
    }

    // Function to go to next slide
    function nextSlide() {
        let newIndex = (currentSlide + 1) % slideCount;
        showSlide(newIndex);
    }

    // Add click event listeners to dots
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            showSlide(index);
            resetInterval();
        });
    });

    // Auto-advance slides
    function startSlideShow() {
        slideInterval = setInterval(nextSlide, 5000); // Change slide every 5 seconds
    }

    // Reset the interval when user interacts with the carousel
    function resetInterval() {
        clearInterval(slideInterval);
        startSlideShow();
    }

    // Pause on hover
    const carouselContainer = document.querySelector('.carousel-container');
    if (carouselContainer) {
        carouselContainer.addEventListener('mouseenter', () => {
            clearInterval(slideInterval);
        });

        carouselContainer.addEventListener('mouseleave', () => {
            startSlideShow();
        });
    }

    // Initialize the carousel
    if (slides.length > 0) {
        showSlide(0);
        startSlideShow();
    }
});
