document.addEventListener('DOMContentLoaded', function() {
    // Intersectional Observer for scroll animations
    const observerOptions = {
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.container > section').forEach(section => {
        section.classList.remove('animate'); // Reset for observer
        observer.observe(section);
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    // Form validation and submission
    const orderForm = document.getElementById('landing-order-form');
    if (orderForm) {
        orderForm.addEventListener('submit', function(e) {
            // Basic validation
            const phone = orderForm.querySelector('input[name="phone"]').value;
            if (phone.length < 11) {
                e.preventDefault();
                alert('অনুগ্রহ করে সঠিক মোবাইল নম্বর দিন (কমপক্ষে ১১ ডিজিট)');
            }
        });
    }
});
