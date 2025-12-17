/**
 * Plantopia Auth AJAX Handler
 * Handles login and registration forms without page reload
 */

class PlantopiaAuth {
    constructor() {
        this.init();
    }

    init() {
        // Initialize CSRF token
        this.setupCSRF();
        
        // Initialize login form if exists
        const loginForm = document.getElementById('loginForm');
        if (loginForm) {
            this.initLoginForm(loginForm);
        }

        // Initialize register form if exists
        const registerForm = document.getElementById('registerForm');
        if (registerForm) {
            this.initRegisterForm(registerForm);
        }
    }

    setupCSRF() {
        const token = document.querySelector('meta[name="csrf-token"]');
        if (token) {
            this.csrfToken = token.getAttribute('content');
        }
    }

    initLoginForm(form) {
        const submitBtn = document.getElementById('loginBtn');
        const btnText = document.getElementById('loginBtnText');
        const spinner = document.getElementById('loginSpinner');
        const alertContainer = document.getElementById('alertContainer');

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            this.handleFormSubmit(form, submitBtn, btnText, spinner, alertContainer, 'تسجيل الدخول');
        });
    }

    initRegisterForm(form) {
        const submitBtn = document.getElementById('registerBtn');
        const btnText = document.getElementById('registerBtnText');
        const spinner = document.getElementById('registerSpinner');
        const alertContainer = document.getElementById('alertContainer');

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            this.handleFormSubmit(form, submitBtn, btnText, spinner, alertContainer, 'إنشاء الحساب');
        });
    }

    async handleFormSubmit(form, submitBtn, btnText, spinner, alertContainer, originalBtnText) {
        // Clear previous errors
        this.clearErrors();
        
        // Show loading state
        this.setLoadingState(submitBtn, btnText, spinner, true);
        
        try {
            const formData = new FormData(form);
            
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': this.csrfToken
                }
            });

            const data = await this.handleResponse(response);
            
            if (data.success) {
                this.showAlert(alertContainer, 'success', data.message || 'تمت العملية بنجاح!');
                
                // Redirect after success
                setTimeout(() => {
                    window.location.href = data.redirect || '/dashboard';
                }, 1500);
            }
        } catch (error) {
            console.error('Form submission error:', error);
            this.handleError(error, alertContainer);
        } finally {
            // Reset button state
            this.setLoadingState(submitBtn, btnText, spinner, false, originalBtnText);
        }
    }

    async handleResponse(response) {
        if (response.ok) {
            return await response.json();
        }
        
        if (response.status === 422) {
            // Validation errors
            const data = await response.json();
            throw data;
        }
        
        if (response.status === 401) {
            // Authentication failed
            throw {
                message: 'بيانات تسجيل الدخول غير صحيحة'
            };
        }
        
        // Other errors
        throw {
            message: 'حدث خطأ في الخادم. يرجى المحاولة مرة أخرى.'
        };
    }

    handleError(error, alertContainer) {
        if (error.errors) {
            // Display validation errors
            Object.keys(error.errors).forEach(field => {
                this.showFieldError(field, error.errors[field][0]);
            });
        } else if (error.message) {
            this.showAlert(alertContainer, 'danger', error.message);
        } else {
            this.showAlert(alertContainer, 'danger', 'حدث خطأ غير متوقع. يرجى المحاولة مرة أخرى.');
        }
    }

    setLoadingState(btn, btnText, spinner, isLoading, originalText = '') {
        btn.disabled = isLoading;
        
        if (isLoading) {
            btnText.textContent = btn.id.includes('login') ? 'جاري تسجيل الدخول...' : 'جاري إنشاء الحساب...';
            spinner.style.display = 'inline-block';
        } else {
            btnText.textContent = originalText;
            spinner.style.display = 'none';
        }
    }

    clearErrors() {
        // Clear field errors
        document.querySelectorAll('.text-danger').forEach(el => {
            el.style.display = 'none';
            el.textContent = '';
        });
        
        // Remove invalid classes and reset border colors
        document.querySelectorAll('.form-control').forEach(el => {
            el.classList.remove('is-invalid');
            el.style.borderColor = '';
        });
        
        // Clear alert container
        const alertContainer = document.getElementById('alertContainer');
        if (alertContainer) {
            alertContainer.innerHTML = '';
        }
    }

    showFieldError(field, message) {
        const errorElement = document.getElementById(field + 'Error');
        const inputElement = document.getElementById(field);
        
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.style.display = 'block';
        }
        
        if (inputElement) {
            inputElement.classList.add('is-invalid');
            inputElement.style.borderColor = '#dc3545';
        }
    }

    showAlert(container, type, message) {
        if (!container) return;
        
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        
        container.innerHTML = `
            <div class="alert ${alertClass}">
                <i class="fas ${icon} me-2"></i>
                ${message}
            </div>
        `;
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new PlantopiaAuth();
});