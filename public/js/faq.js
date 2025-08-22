// FAQ Accordion JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const faqItems = document.querySelectorAll('.faq-item');
    
    // Initialize FAQ functionality
    initializeFAQ();
    
    function initializeFAQ() {
        faqItems.forEach((item, index) => {
            const question = item.querySelector('.faq-question');
            const answer = item.querySelector('.faq-answer');
            const icon = item.querySelector('.faq-icon');
            
            // Add click event listener to each question
            question.addEventListener('click', function() {
                toggleFAQ(item, answer, icon);
            });
            
            // Add keyboard accessibility
            question.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    toggleFAQ(item, answer, icon);
                }
            });
            
            // Make questions focusable for accessibility
            question.setAttribute('tabindex', '0');
            question.setAttribute('role', 'button');
            question.setAttribute('aria-expanded', 'false');
            
            // Set unique IDs for accessibility
            const questionId = `faq-question-${index + 1}`;
            const answerId = `faq-answer-${index + 1}`;
            
            question.setAttribute('id', questionId);
            question.setAttribute('aria-controls', answerId);
            answer.setAttribute('id', answerId);
            answer.setAttribute('aria-labelledby', questionId);
        });
        
        // Auto-open first FAQ item on load (optional)
        // toggleFAQ(faqItems[0], faqItems[0].querySelector('.faq-answer'), faqItems[0].querySelector('.faq-icon'));
    }
    
    function toggleFAQ(item, answer, icon) {
        const isActive = item.classList.contains('active');
        
        // Close all other FAQ items (for accordion behavior)
        closeAllFAQs();
        
        if (!isActive) {
            // Open the clicked item
            openFAQ(item, answer, icon);
        } else {
            // Close the clicked item if it was already open
            closeFAQ(item, answer, icon);
        }
        
        // Smooth scroll to the item if it's not fully visible
        setTimeout(() => {
            scrollToItemIfNeeded(item);
        }, 300);
    }
    
    function openFAQ(item, answer, icon) {
        item.classList.add('active');
        
        // Update icon
        icon.textContent = '−';
        
        // Update aria attributes
        const question = item.querySelector('.faq-question');
        question.setAttribute('aria-expanded', 'true');
        
        // Add opening animation class
        answer.style.maxHeight = answer.scrollHeight + 'px';
        
        // Trigger animation for smooth opening
        setTimeout(() => {
            answer.style.maxHeight = 'none';
        }, 500);
    }
    
    function closeFAQ(item, answer, icon) {
        // Set explicit height before closing
        answer.style.maxHeight = answer.scrollHeight + 'px';
        
        // Force reflow
        answer.offsetHeight;
        
        // Start closing animation
        answer.style.maxHeight = '0';
        
        // Remove active class after animation
        setTimeout(() => {
            item.classList.remove('active');
            
            // Update icon
            icon.textContent = '+';
            
            // Update aria attributes
            const question = item.querySelector('.faq-question');
            question.setAttribute('aria-expanded', 'false');
        }, 500);
    }
    
    function closeAllFAQs() {
        faqItems.forEach(item => {
            const answer = item.querySelector('.faq-answer');
            const icon = item.querySelector('.faq-icon');
            const question = item.querySelector('.faq-question');
            
            if (item.classList.contains('active')) {
                // Set explicit height before closing
                answer.style.maxHeight = answer.scrollHeight + 'px';
                
                // Force reflow
                answer.offsetHeight;
                
                // Start closing animation
                answer.style.maxHeight = '0';
                
                // Remove active class and update elements
                setTimeout(() => {
                    item.classList.remove('active');
                    icon.textContent = '+';
                    question.setAttribute('aria-expanded', 'false');
                }, 500);
            }
        });
    }
    
    function scrollToItemIfNeeded(item) {
        const rect = item.getBoundingClientRect();
        const windowHeight = window.innerHeight;
        
        // Check if the item (especially its answer) is not fully visible
        if (rect.bottom > windowHeight || rect.top < 0) {
            item.scrollIntoView({
                behavior: 'smooth',
                block: 'center',
                inline: 'nearest'
            });
        }
    }
    
    // Search functionality (optional enhancement)
    function addSearchFunctionality() {
        // Create search input
        const searchContainer = document.createElement('div');
        searchContainer.className = 'search-container mb-4';
        searchContainer.innerHTML = `
            <div class="input-group">
                <input type="text" class="form-control" id="faqSearch" placeholder="Cari pertanyaan..." aria-label="Cari FAQ">
                <button class="btn btn-outline-secondary" type="button" id="clearSearch">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        `;
        
        // Insert search before FAQ container
        const faqContainer = document.querySelector('.faq-container');
        faqContainer.parentNode.insertBefore(searchContainer, faqContainer);
        
        const searchInput = document.getElementById('faqSearch');
        const clearButton = document.getElementById('clearSearch');
        
        // Search functionality
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            filterFAQs(searchTerm);
        });
        
        // Clear search
        clearButton.addEventListener('click', function() {
            searchInput.value = '';
            filterFAQs('');
            searchInput.focus();
        });
        
        function filterFAQs(searchTerm) {
            faqItems.forEach(item => {
                const questionText = item.querySelector('h3').textContent.toLowerCase();
                const answerText = item.querySelector('.faq-content').textContent.toLowerCase();
                
                if (searchTerm === '' || questionText.includes(searchTerm) || answerText.includes(searchTerm)) {
                    item.style.display = 'block';
                    // Add highlight effect for search results
                    if (searchTerm !== '') {
                        item.style.border = '2px solid #ff6347';
                    } else {
                        item.style.border = 'none';
                    }
                } else {
                    item.style.display = 'none';
                }
            });
        }
    }
    
    // Uncomment the line below to enable search functionality
    // addSearchFunctionality();
    
    // Handle window resize for responsive behavior
    window.addEventListener('resize', function() {
        // Recalculate heights for open FAQ items
        faqItems.forEach(item => {
            if (item.classList.contains('active')) {
                const answer = item.querySelector('.faq-answer');
                answer.style.maxHeight = 'none';
                const height = answer.scrollHeight;
                answer.style.maxHeight = height + 'px';
            }
        });
    });
    
    // Add loading animation completion
    setTimeout(() => {
        document.body.classList.add('loaded');
    }, 1000);
});

// Utility function for smooth scrolling to top
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// Add scroll to top functionality
window.addEventListener('scroll', function() {
    const scrollButton = document.getElementById('scrollToTop');
    if (scrollButton) {
        if (window.pageYOffset > 300) {
            scrollButton.style.display = 'block';
        } else {
            scrollButton.style.display = 'none';
        }
    }
});

// Performance optimization: Throttle resize events
function throttle(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Apply throttling to resize event
window.addEventListener('resize', throttle(function() {
    // Responsive adjustments
    const faqContainer = document.querySelector('.faq-container');
    if (window.innerWidth <= 768) {
        faqContainer.style.margin = '0 0.5rem';
    } else {
        faqContainer.style.margin = '0 auto';
    }
}, 250));