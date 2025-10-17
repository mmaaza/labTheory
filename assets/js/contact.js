// Contact Page Specific JavaScript

document.addEventListener('DOMContentLoaded', function() {
    initializeContactPage();
});

function initializeContactPage() {
    setupContactFormValidation();
    setupFormAnimations();
}

// Form Validation
function setupContactFormValidation() {
    const form = document.getElementById('contactForm');
    if (!form) return;
    
    const inputs = form.querySelectorAll('input, textarea, select');
    
    inputs.forEach(input => {
        // Real-time validation
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            clearFieldError(this);
        });
    });
}

function validateField(field) {
    const value = field.value.trim();
    const fieldName = field.name;
    let isValid = true;
    let errorMessage = '';
    
    // Required field validation
    if (field.hasAttribute('required') && !value) {
        isValid = false;
        errorMessage = `${getFieldLabel(field)} is required.`;
    }
    
    // Email validation
    if (fieldName === 'email' && value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            isValid = false;
            errorMessage = 'Please enter a valid email address.';
        }
    }
    
    // Name validation
    if ((fieldName === 'firstName' || fieldName === 'lastName') && value) {
        if (value.length < 2) {
            isValid = false;
            errorMessage = 'Name must be at least 2 characters long.';
        }
    }
    
    // Message validation
    if (fieldName === 'message' && value) {
        if (value.length < 10) {
            isValid = false;
            errorMessage = 'Message must be at least 10 characters long.';
        }
    }
    
    // Show/hide error
    if (!isValid) {
        showFieldError(field, errorMessage);
    } else {
        clearFieldError(field);
    }
    
    return isValid;
}

function getFieldLabel(field) {
    const label = field.closest('.form-group').querySelector('.form-label');
    return label ? label.textContent : field.name;
}

function showFieldError(field, message) {
    clearFieldError(field);
    
    field.classList.add('form-input--error');
    
    const errorEl = document.createElement('div');
    errorEl.className = 'form-error';
    errorEl.textContent = message;
    
    field.parentNode.appendChild(errorEl);
}

function clearFieldError(field) {
    field.classList.remove('form-input--error');
    
    const existingError = field.parentNode.querySelector('.form-error');
    if (existingError) {
        existingError.remove();
    }
}

// Form Animations
function setupFormAnimations() {
    const form = document.getElementById('contactForm');
    if (!form) return;
    
    // Animate form fields on focus
    const inputs = form.querySelectorAll('input, textarea, select');
    
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentNode.classList.add('form-group--focused');
        });
        
        input.addEventListener('blur', function() {
            if (!this.value) {
                this.parentNode.classList.remove('form-group--focused');
            }
        });
        
        // Check if field has value on load
        if (input.value) {
            input.parentNode.classList.add('form-group--focused');
        }
    });
}

// Enhanced form submission with better UX
document.getElementById('contactForm')?.addEventListener('submit', async function(event) {
    event.preventDefault();
    
    const form = event.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const btnText = submitBtn.querySelector('.btn__text');
    const btnLoading = submitBtn.querySelector('.btn__loading');
    const messagesContainer = document.getElementById('formMessages');
    
    // Validate all fields
    const inputs = form.querySelectorAll('input, textarea, select');
    let isFormValid = true;
    
    inputs.forEach(input => {
        if (!validateField(input)) {
            isFormValid = false;
        }
    });
    
    if (!isFormValid) {
        showFormMessage('Please correct the errors above and try again.', 'error', messagesContainer);
        return;
    }
    
    // Show loading state
    btnText.classList.add('d-none');
    btnLoading.classList.remove('d-none');
    submitBtn.disabled = true;
    
    // Clear previous messages
    messagesContainer.innerHTML = '';
    
    try {
        // Get form data
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());
        
        // Add additional metadata
        const contactData = {
            ...data,
            timestamp: new Date().toISOString(),
            userAgent: navigator.userAgent,
            referrer: document.referrer,
            pageUrl: window.location.href
        };
        
        // Save to Firestore
        if (typeof FirebaseAuth !== 'undefined') {
            await FirebaseAuth.saveToFirestore('contacts', Date.now().toString(), contactData);
        }
        
        // Show success message
        showFormMessage('Thank you for your message! We\'ll get back to you within 24 hours.', 'success', messagesContainer);
        
        // Reset form
        form.reset();
        inputs.forEach(input => {
            input.parentNode.classList.remove('form-group--focused');
        });
        
        // Track successful submission (if analytics available)
        if (typeof gtag !== 'undefined') {
            gtag('event', 'form_submit', {
                event_category: 'contact',
                event_label: 'contact_form'
            });
        }
        
    } catch (error) {
        console.error('Contact form error:', error);
        showFormMessage('Sorry, there was an error sending your message. Please try again or contact us directly.', 'error', messagesContainer);
    } finally {
        // Reset button state
        btnText.classList.remove('d-none');
        btnLoading.classList.add('d-none');
        submitBtn.disabled = false;
    }
});

// Auto-save form data to localStorage
function setupAutoSave() {
    const form = document.getElementById('contactForm');
    if (!form) return;
    
    const inputs = form.querySelectorAll('input, textarea, select');
    const storageKey = 'contact_form_draft';
    
    // Load saved data
    const savedData = AppUtils.Storage.get(storageKey);
    if (savedData) {
        Object.keys(savedData).forEach(key => {
            const input = form.querySelector(`[name="${key}"]`);
            if (input) {
                input.value = savedData[key];
                if (input.value) {
                    input.parentNode.classList.add('form-group--focused');
                }
            }
        });
    }
    
    // Save data on input
    inputs.forEach(input => {
        input.addEventListener('input', debounce(function() {
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());
            AppUtils.Storage.set(storageKey, data);
        }, 500));
    });
    
    // Clear saved data on successful submission
    form.addEventListener('submit', function() {
        AppUtils.Storage.remove(storageKey);
    });
}

// Initialize auto-save
setupAutoSave();
