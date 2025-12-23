// Main JavaScript for Hospital Management System

document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            try {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            } catch (err) {
                // ignore
            }
        }, 5000);
    });

    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            // Prevent submission if form is invalid
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // Fallback: Ensure navbar links navigate correctly (useful on some hosting setups)
    const navLinks = document.querySelectorAll('a.nav-link');
    navLinks.forEach(a => {
        try {
            const href = a.getAttribute('href');
            if (href && href.startsWith('/')) {
                a.addEventListener('click', function(e) {
                    // allow default for ctrl/cmd clicks or middle-clicks
                    if (e.metaKey || e.ctrlKey || e.button === 1) return;
                    // If the link has target or is a dropdown toggle (href="#"), don't override
                    if (a.target && a.target !== '' ) return;
                    if (href === '#' || href.startsWith('javascript:')) return;

                    e.preventDefault();
                    window.location.href = href;
                });
            }
        } catch (err) {
            // ignore individual link errors
        }
    });
});

// API helper functions
const API = {
    async request(method, endpoint, data = null) {
        const token = localStorage.getItem('token');
        const options = {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Authorization': token ? `Bearer ${token}` : ''
            }
        };

        if (data) {
            options.body = JSON.stringify(data);
        }

        try {
            const response = await fetch(endpoint, options);
            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'An error occurred');
            }

            return result;
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    },

    get(endpoint) {
        return this.request('GET', endpoint);
    },

    post(endpoint, data) {
        return this.request('POST', endpoint, data);
    },

    put(endpoint, data) {
        return this.request('PUT', endpoint, data);
    },

    delete(endpoint) {
        return this.request('DELETE', endpoint);
    }
};

// Utility functions
const Utils = {
    // Show toast notification
    toast(message, type = 'info') {
        const toastHTML = `
            <div class="toast" role="alert">
                <div class="toast-header bg-${type} text-white">
                    <strong class="me-auto">${type.toUpperCase()}</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    ${message}
                </div>
            </div>
        `;
        
        const container = document.getElementById('toast-container') || createToastContainer();
        container.insertAdjacentHTML('beforeend', toastHTML);
        
        const toast = new bootstrap.Toast(container.lastElementChild);
        toast.show();
    },

    // Format date
    formatDate(date) {
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        return new Date(date).toLocaleDateString('en-US', options);
    },

    // Format time
    formatTime(time) {
        const [hours, minutes] = time.split(':');
        const hour = parseInt(hours);
        const ampm = hour >= 12 ? 'PM' : 'AM';
        const displayHour = hour % 12 || 12;
        return `${displayHour}:${minutes} ${ampm}`;
    },

    // Validate email
    validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    },

    // Validate phone
    validatePhone(phone) {
        const re = /^[0-9\-\+]{9,}$/;
        return re.test(phone);
    }
};

function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toast-container';
    container.setAttribute('aria-live', 'polite');
    container.setAttribute('aria-atomic', 'true');
    container.style.position = 'fixed';
    container.style.top = '20px';
    container.style.right = '20px';
    container.style.zIndex = '1050';
    document.body.appendChild(container);
    return container;
}

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { API, Utils };
}
