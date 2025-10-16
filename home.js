// JavaScript for Watch Seller Website

// Slider functionality
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const totalSlides = slides.length;

function showSlide(index) {
    const slidesContainer = document.querySelector('.slides');
    slidesContainer.style.transform = `translateX(-${index * 25}%)`;
    slides.forEach((slide, i) => {
        slide.classList.toggle('active', i === index);
    });
}

function nextSlide() {
    currentSlide = (currentSlide + 1) % totalSlides;
    showSlide(currentSlide);
}

function prevSlide() {
    currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
    showSlide(currentSlide);
}

// Function to handle buy now button clicks
function buyNow(watchName, price) {
    alert(`You selected ${watchName} for $${price}. Proceeding to checkout...`);
    // In a real app, this would redirect to a checkout page or add to cart
}

// Add event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Slider arrows
    const leftArrow = document.querySelector('.left-arrow');
    const rightArrow = document.querySelector('.right-arrow');
    if (leftArrow) {
        leftArrow.addEventListener('click', prevSlide);
    }
    if (rightArrow) {
        rightArrow.addEventListener('click', nextSlide);
    }

    // Buy buttons
    const buttons = document.querySelectorAll('.watch-item button');
    buttons.forEach(button => {
        button.addEventListener('click', function() {
            const watchItem = this.parentElement;
            const watchName = watchItem.querySelector('h3').textContent;
            const price = watchItem.querySelector('p').textContent;
            buyNow(watchName, price);
        });
    });
});
