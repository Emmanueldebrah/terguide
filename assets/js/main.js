// Mobile Menu Toggle
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');

    if (hamburger) {
        hamburger.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });

        // Close menu when a link is clicked
        const navLinks = navMenu.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                navMenu.classList.remove('active');
            });
        });
    }

    // Animated Counter
    const counters = document.querySelectorAll('.stat-number');
    if (counters.length > 0) {
        const observerOptions = {
            threshold: 0.5
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = parseInt(counter.textContent);
                    animateCounter(counter, target);
                    observer.unobserve(counter);
                }
            });
        }, observerOptions);

        counters.forEach(counter => observer.observe(counter));
    }

    // Search and Filter
    const searchInput = document.getElementById('search-universities');
    const filterButtons = document.querySelectorAll('.filter-btn');

    if (searchInput) {
        searchInput.addEventListener('keyup', filterUniversities);
    }

    filterButtons.forEach(button => {
        button.addEventListener('click', filterUniversities);
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
});

// Animate Counter Function
function animateCounter(element, target) {
    let current = 0;
    const increment = target / 50;
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = target + '+';
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(current) + '+';
        }
    }, 30);
}

// Filter Universities
function filterUniversities() {
    const searchValue = document.getElementById('search-universities')?.value.toLowerCase() || '';
    const typeFilter = document.getElementById('type-filter')?.value || '';
    const regionFilter = document.getElementById('region-filter')?.value || '';

    const cards = document.querySelectorAll('.university-card');

    cards.forEach(card => {
        const name = card.querySelector('.university-card-title')?.textContent.toLowerCase() || '';
        const type = card.dataset.type || '';
        const region = card.dataset.region || '';

        let show = true;

        if (searchValue && !name.includes(searchValue)) {
            show = false;
        }

        if (typeFilter && type !== typeFilter) {
            show = false;
        }

        if (regionFilter && region !== regionFilter) {
            show = false;
        }

        card.style.display = show ? 'block' : 'none';
    });
}

// Compare Universities
function toggleCompare(universityId) {
    const compareList = JSON.parse(localStorage.getItem('compareList')) || [];
    const index = compareList.indexOf(universityId);

    if (index > -1) {
        compareList.splice(index, 1);
    } else {
        if (compareList.length < 3) {
            compareList.push(universityId);
        } else {
            alert('You can compare up to 3 universities at a time');
            return;
        }
    }

    localStorage.setItem('compareList', JSON.stringify(compareList));
    updateCompareButton(universityId);
}

function updateCompareButton(universityId) {
    const compareList = JSON.parse(localStorage.getItem('compareList')) || [];
    const button = document.querySelector(`[data-university-id="${universityId}"]`);

    if (button) {
        if (compareList.includes(universityId)) {
            button.classList.add('active');
            button.textContent = '✓ Added to Compare';
        } else {
            button.classList.remove('active');
            button.textContent = 'Compare';
        }
    }
}

// Load Compare List on Page Load
function loadCompareList() {
    const compareList = JSON.parse(localStorage.getItem('compareList')) || [];
    compareList.forEach(id => {
        updateCompareButton(id);
    });
}

// Scroll Animation
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.animation = 'fadeIn 0.6s ease forwards';
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.university-card, .course-card, .feature-card').forEach(el => {
        observer.observe(el);
    });
    loadCompareList();
});
