/**
 * Main JavaScript - B2B Lead Generation & E-commerce
 * File: assets/js/script.js
 */

// Global cart variable
let cart = [];

document.addEventListener('DOMContentLoaded', function() {
    initMobileNavigation();
    initFormHandlers();
    initSmoothScrolling();
    initAnimations();
    initCart();
    initProductPage();
});

/**
 * Mobile Navigation Functionality
 */
function initMobileNavigation() {
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function() {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
        
        // Close menu when clicking on links
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
            });
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.nav') && navMenu.classList.contains('active')) {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
            }
        });
    }
}

/**
 * Form Handling and Validation
 */
function initFormHandlers() {
    const leadForm = document.querySelector('.lead-form form');
    const contactForm = document.querySelector('#contactForm');
    const orderForm = document.querySelector('#orderForm');
    
    // Lead Form Handling
    if (leadForm) {
        leadForm.addEventListener('submit', function(e) {
            if (!validateLeadForm(this)) {
                e.preventDefault();
            } else {
                showFormLoading(this);
            }
        });
    }
    
    // Contact Form Handling
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            if (!validateContactForm(this)) {
                e.preventDefault();
            } else {
                showFormLoading(this);
            }
        });
    }
    
    // Order Form Handling
    if (orderForm) {
        orderForm.addEventListener('submit', function(e) {
            if (!validateOrderForm(this)) {
                e.preventDefault();
            } else {
                showFormLoading(this);
            }
        });
    }
    
    // Real-time validation
    initRealTimeValidation();
}

/**
 * Validate Lead Form
 */
function validateLeadForm(form) {
    let isValid = true;
    clearFormErrors(form);
    
    // Required fields validation
    const requiredFields = form.querySelectorAll('[required]');
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            showFieldError(field, 'Field ini wajib diisi.');
            isValid = false;
        }
    });
    
    // Email validation
    const emailField = form.querySelector('input[type="email"]');
    if (emailField && emailField.value.trim()) {
        if (!isValidEmail(emailField.value)) {
            showFieldError(emailField, 'Format email tidak valid.');
            isValid = false;
        }
    }
    
    return isValid;
}

/**
 * Validate Contact Form
 */
function validateContactForm(form) {
    let isValid = true;
    clearFormErrors(form);
    
    const requiredFields = form.querySelectorAll('[required]');
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            showFieldError(field, 'Field ini wajib diisi.');
            isValid = false;
        }
    });
    
    const emailField = form.querySelector('input[type="email"]');
    if (emailField && emailField.value.trim()) {
        if (!isValidEmail(emailField.value)) {
            showFieldError(emailField, 'Format email tidak valid.');
            isValid = false;
        }
    }
    
    return isValid;
}

/**
 * Validate Order Form
 */
function validateOrderForm(form) {
    let isValid = true;
    clearFormErrors(form);
    
    const requiredFields = form.querySelectorAll('[required]');
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            showFieldError(field, 'Field ini wajib diisi.');
            isValid = false;
        }
    });
    
    const emailField = form.querySelector('input[type="email"]');
    if (emailField && emailField.value.trim()) {
        if (!isValidEmail(emailField.value)) {
            showFieldError(emailField, 'Format email tidak valid.');
            isValid = false;
        }
    }
    
    // Check if cart has items
    const cartItemsInput = form.querySelector('#cartItemsInput');
    if (cartItemsInput) {
        try {
            const cartItems = JSON.parse(cartItemsInput.value);
            if (!cartItems || cartItems.length === 0) {
                showToast('Silakan pilih produk terlebih dahulu', 'error');
                isValid = false;
            }
        } catch (e) {
            showToast('Error: Keranjang belanja kosong', 'error');
            isValid = false;
        }
    }
    
    return isValid;
}

/**
 * Real-time Form Validation
 */
function initRealTimeValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        const inputs = form.querySelectorAll('input, textarea, select');
        
        inputs.forEach(input => {
            // Validate on blur
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            // Clear error on focus
            input.addEventListener('focus', function() {
                clearFieldError(this);
            });
            
            // Real-time email validation
            if (input.type === 'email') {
                input.addEventListener('input', function() {
                    if (this.value.trim() && !isValidEmail(this.value)) {
                        showFieldError(this, 'Format email tidak valid.');
                    } else {
                        clearFieldError(this);
                    }
                });
            }
        });
    });
}

/**
 * Shopping Cart Functionality
 */
function initCart() {
    // Load cart from sessionStorage
    const savedCart = sessionStorage.getItem('cart');
    if (savedCart) {
        try {
            cart = JSON.parse(savedCart);
            updateCartDisplay();
        } catch (e) {
            console.error('Error loading cart:', e);
            cart = [];
        }
    }
    
    // Initialize cart event listeners
    const floatingCart = document.getElementById('floatingCart');
    const cartSidebar = document.getElementById('cartSidebar');
    const cartOver