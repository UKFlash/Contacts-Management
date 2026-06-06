// Canboards Login Page JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Password toggle functionality
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');
    
    if (togglePassword && passwordInput && eyeIcon) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle eye icon
            if (type === 'text') {
                eyeIcon.className = 'fas fa-eye-slash';
                togglePassword.title = 'Hide Password';
            } else {
                eyeIcon.className = 'fas fa-eye';
                togglePassword.title = 'Show Password';
            }
        });
    }

    // Form submission handling
    const loginForm = document.querySelector('form');
    const loginButton = document.querySelector('button[type="submit"]');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const username = document.querySelector('input[type="text"]').value;
            const password = passwordInput.value;
            const rememberMe = document.querySelector('input[type="checkbox"]').checked;
            
            // Basic validation
            if (!username || !password) {
                showNotification('Please fill in all fields', 'error');
                return;
            }
            
            // Show loading state
            if (loginButton) {
                loginButton.classList.add('login-loading');
                loginButton.textContent = 'Signing in...';
                loginButton.disabled = true;
            }
            
            // Simulate login process
            setTimeout(() => {
                // Simulate API call
                simulateLogin(username, password, rememberMe);
            }, 1500);
        });
    }

    // Social login buttons
    const socialButtons = document.querySelectorAll('.grid button');
    socialButtons.forEach(button => {
        button.addEventListener('click', function() {
            const provider = this.textContent.trim();
            showNotification(`Redirecting to ${provider} login...`, 'info');
            
            // Simulate social login redirect
            setTimeout(() => {
                showNotification(`${provider} login not implemented in demo`, 'warning');
            }, 1000);
        });
    });

    // Add floating animation to login image
    const loginImage = document.querySelector('.login-image');
    if (loginImage) {
        // Add subtle hover effect
        loginImage.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.02)';
        });
        
        loginImage.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    }

    // Add typing animation delay
    setTimeout(() => {
        const typingText = document.querySelector('.typing-text');
        if (typingText) {
            typingText.style.animation = 'typing 2s steps(10, end), blink 1s infinite';
        }
    }, 500);

    // Add gradient animation to login button
    const loginButton = document.querySelector('button[type="submit"]');
    if (loginButton) {
        loginButton.addEventListener('mouseenter', function() {
            this.style.background = 'linear-gradient(135deg, #8B5CF6 0%, #EC4899 100%)';
        });
        
        loginButton.addEventListener('mouseleave', function() {
            this.style.background = 'linear-gradient(135deg, #986DFF 0%, #FFA1E0 100%)';
        });
    }

    // Add glass effect to main container
    const mainContainer = document.querySelector('.bg-white.rounded-3xl');
    if (mainContainer) {
        mainContainer.classList.add('glass-effect');
    }

    // Add focus rings for accessibility
    const focusableElements = document.querySelectorAll('input, button, a, select, textarea');
    focusableElements.forEach(element => {
        element.classList.add('focus-ring');
    });

    // Responsive behavior
    function handleResize() {
        const container = document.querySelector('.w-full.max-w-7xl');
        if (window.innerWidth < 1024) {
            // Mobile/tablet view
            if (container) {
                container.style.aspectRatio = 'auto';
                container.style.height = '100vh';
            }
        } else {
            // Desktop view
            if (container) {
                container.style.aspectRatio = '16/10';
                container.style.height = 'auto';
            }
        }
    }

    // Initial resize handling
    handleResize();
    window.addEventListener('resize', handleResize);

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && e.target.tagName === 'INPUT') {
            const form = e.target.closest('form');
            if (form) {
                const submitButton = form.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.click();
                }
            }
        }
    });

    // Auto-focus on username field
    const usernameInput = document.querySelector('input[type="text"]');
    if (usernameInput) {
        usernameInput.focus();
    }
});

// Notification system
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotification = document.querySelector('.notification');
    if (existingNotification) {
        existingNotification.remove();
    }

    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification fixed top-4 right-4 p-4 rounded-lg text-white font-medium z-50 transform transition-all duration-300 translate-x-full`;
    
    // Set notification type
    switch (type) {
        case 'error':
            notification.style.backgroundColor = '#ef4444';
            break;
        case 'success':
            notification.style.backgroundColor = '#10b981';
            break;
        case 'warning':
            notification.style.backgroundColor = '#f59e0b';
            break;
        default:
            notification.style.backgroundColor = '#4B389B';
    }
    
    notification.textContent = message;
    document.body.appendChild(notification);

    // Animate in
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);

    // Auto remove after 3 seconds
    setTimeout(() => {
        notification.style.transform = 'translateX(full)';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 300);
    }, 3000);
}

// Simulate login process
function simulateLogin(username, password, rememberMe) {
    // Simulate API response
    const success = Math.random() > 0.3; // 70% success rate for demo
    
    if (success) {
        showNotification('Login successful! Redirecting...', 'success');
        
        // Simulate redirect
        setTimeout(() => {
            showNotification('Welcome to Canboards!', 'success');
            // Redirect to dashboard
            setTimeout(() => {
                window.location.href = 'dashboard.html';
            }, 1500);
        }, 1000);
    } else {
        showNotification('Invalid credentials. Please try again.', 'error');
        resetLoginForm();
    }
}

// Reset login form
function resetLoginForm() {
    const loginButton = document.querySelector('button[type="submit"]');
    if (loginButton) {
        loginButton.classList.remove('login-loading');
        loginButton.textContent = 'Log In';
        loginButton.disabled = false;
    }
}

// Add smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Add hover effects for social buttons
document.querySelectorAll('.grid button').forEach(button => {
    button.classList.add('social-btn');
});

// Performance optimization: Debounce resize events
function debounce(func, wait) {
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

// Apply debounced resize handler
window.addEventListener('resize', debounce(handleResize, 250));

// Add loading animation for page load
window.addEventListener('load', function() {
    document.body.style.opacity = '0';
    document.body.style.transition = 'opacity 0.5s ease-in-out';
    
    setTimeout(() => {
        document.body.style.opacity = '1';
    }, 100);
});

// Add error handling for form inputs
document.querySelectorAll('input').forEach(input => {
    input.addEventListener('invalid', function(e) {
        e.preventDefault();
        this.classList.add('border-red-500');
    });
    
    input.addEventListener('input', function() {
        this.classList.remove('border-red-500');
    });
});

    // Add click outside to close any open dropdowns (if any)
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.classList.remove('show');
            });
        }
    });

    // Add direct login button click handler for immediate testing
    const loginButton = document.querySelector('button[type="submit"]');
    if (loginButton) {
        loginButton.addEventListener('click', function(e) {
            // Prevent form submission if no username/password entered
            const username = document.querySelector('input[type="text"]').value;
            const password = document.getElementById('password').value;
            
            if (!username || !password) {
                e.preventDefault();
                showNotification('Please enter username and password', 'warning');
                return;
            }
            
            // If credentials are entered, let the form submission handle it
            // The existing form submit handler will take care of the login process
        });
    }

// Add touch support for mobile devices
if ('ontouchstart' in window) {
    document.querySelectorAll('button, a').forEach(element => {
        element.addEventListener('touchstart', function() {
            this.style.transform = 'scale(0.95)';
        });
        
        element.addEventListener('touchend', function() {
            this.style.transform = 'scale(1)';
        });
    });
}
