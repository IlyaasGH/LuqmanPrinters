// Contact form functionality
document.addEventListener('DOMContentLoaded', function() {
    // Get the inquiry type select element
    const inquiryTypeSelect = document.getElementById('inquiry_type');
    // Get the quote fields container
    const quoteFields = document.querySelector('.quote-fields');
    
    // Add event listener to the inquiry type select
    if (inquiryTypeSelect && quoteFields) {
        inquiryTypeSelect.addEventListener('change', function() {
            // If the selected value is "quote", show the quote fields
            if (this.value === 'quote') {
                quoteFields.classList.add('show');
            } else {
                // Otherwise, hide the quote fields
                quoteFields.classList.remove('show');
            }
        });
        
        // Check on page load if "quote" is already selected
        if (inquiryTypeSelect.value === 'quote') {
            quoteFields.classList.add('show');
        }
    }
    
    // Form validation
    const contactForm = document.getElementById('contactForm');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(event) {
            let isValid = true;
            const formMessage = document.querySelector('.form-message');
            
            // Get form fields
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const phoneInput = document.getElementById('phone');
            const messageInput = document.getElementById('message');
            
            // Reset previous error messages
            if (formMessage) {
                formMessage.innerHTML = '';
                formMessage.classList.remove('error');
            }
            
            // Validate name
            if (!nameInput.value.trim()) {
                isValid = false;
                nameInput.classList.add('is-invalid');
            } else {
                nameInput.classList.remove('is-invalid');
            }
            
            // Validate email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailInput.value.trim() || !emailRegex.test(emailInput.value.trim())) {
                isValid = false;
                emailInput.classList.add('is-invalid');
            } else {
                emailInput.classList.remove('is-invalid');
            }
            
            // Validate phone (optional, but if provided, must be valid)
            if (phoneInput.value.trim()) {
                // Simple phone validation (at least 10 digits)
                const phoneRegex = /^\d{10,}$/;
                if (!phoneRegex.test(phoneInput.value.replace(/[^0-9]/g, ''))) {
                    isValid = false;
                    phoneInput.classList.add('is-invalid');
                } else {
                    phoneInput.classList.remove('is-invalid');
                }
            }
            
            // Validate message
            if (!messageInput.value.trim()) {
                isValid = false;
                messageInput.classList.add('is-invalid');
            } else {
                messageInput.classList.remove('is-invalid');
            }
            
            // If quote is selected, validate quote-specific fields
            if (inquiryTypeSelect.value === 'quote') {
                const projectTypeInput = document.getElementById('project_type');
                const budgetInput = document.getElementById('budget');
                
                if (!projectTypeInput.value.trim()) {
                    isValid = false;
                    projectTypeInput.classList.add('is-invalid');
                } else {
                    projectTypeInput.classList.remove('is-invalid');
                }
                
                if (!budgetInput.value.trim()) {
                    isValid = false;
                    budgetInput.classList.add('is-invalid');
                } else {
                    budgetInput.classList.remove('is-invalid');
                }
            }
            
            // If form is not valid, prevent submission and show error message
            if (!isValid) {
                event.preventDefault();
                
                if (formMessage) {
                    formMessage.innerHTML = 'Please fill out all required fields correctly.';
                    formMessage.classList.add('error');
                }
            }
        });
    }
    
    // Add styles for invalid form fields
    const style = document.createElement('style');
    style.textContent = `
        .is-invalid {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
        }
        .form-message.error {
            color: #721c24;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 0.75rem;
            border-radius: 0.25rem;
        }
    `;
    document.head.appendChild(style);
});