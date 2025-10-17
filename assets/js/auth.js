// Authentication JavaScript

// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('Auth.js loaded');
    initializeAuth();
});

// Initialize Authentication
function initializeAuth() {
    setupSignupForm();
    setupSigninForm();
    checkAuthState();
    
    // Update header UI based on current auth state
    if (typeof firebase !== 'undefined' && firebase.auth) {
        const user = firebase.auth().currentUser;
        updateHeaderUI(user);
    }
}

// Setup Signup Form
function setupSignupForm() {
    const signupForm = document.getElementById('signupForm');
    if (signupForm) {
        console.log('Setting up signup form');
        signupForm.addEventListener('submit', handleSignup);
    }
}

// Setup Signin Form
function setupSigninForm() {
    const signinForm = document.getElementById('signinForm');
    if (signinForm) {
        console.log('Setting up signin form');
        signinForm.addEventListener('submit', handleSignin);
    }
}

// Handle Signup
async function handleSignup(event) {
    event.preventDefault();
    console.log('Signup form submitted');
    
    const form = event.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const btnText = submitBtn.querySelector('.btn__text');
    const btnLoading = submitBtn.querySelector('.btn__loading');
    const messagesContainer = document.getElementById('formMessages');
    
    // Check if required elements exist
    if (!submitBtn || !btnText || !btnLoading || !messagesContainer) {
        console.error('Required form elements not found');
        return;
    }
    
    // Get form data
    const firstName = form.firstName.value.trim();
    const lastName = form.lastName.value.trim();
    const email = form.email.value.trim();
    const password = form.password.value;
    const confirmPassword = form.confirmPassword.value;
    
    // Clear previous messages
    messagesContainer.innerHTML = '';
    
    // Validate form
    if (!validateSignupForm(firstName, lastName, email, password, confirmPassword, messagesContainer)) {
        return;
    }
    
    // Show loading state
    console.log('Setting loading state');
    btnText.classList.add('d-none');
    btnLoading.classList.remove('d-none');
    submitBtn.disabled = true;
    
    try {
        console.log('Checking Firebase availability');
        
        // Check if Firebase is available
        if (typeof firebase !== 'undefined' && firebase.auth) {
            console.log('Firebase available, attempting signup');
            
            // Use Firebase Auth
            const userCredential = await firebase.auth().createUserWithEmailAndPassword(email, password);
            const user = userCredential.user;
            
            console.log('User created:', user.uid);
            
            // Save additional user data to Firestore if available
            if (firebase.firestore) {
                try {
                    await firebase.firestore().collection('users').doc(user.uid).set({
                        firstName: firstName,
                        lastName: lastName,
                        fullName: `${firstName} ${lastName}`,
                        email: email,
                        createdAt: firebase.firestore.FieldValue.serverTimestamp(),
                        updatedAt: firebase.firestore.FieldValue.serverTimestamp()
                    });
                    console.log('User data saved to Firestore');
                } catch (firestoreError) {
                    console.log('Firestore error (non-critical):', firestoreError);
                }
            }
            
            // Show success message
            showFormMessage('Account created successfully! Redirecting...', 'success', messagesContainer);
            
            // Redirect to home page after 2 seconds
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 2000);
            
        } else {
            console.log('Firebase not available, using demo mode');
            // Fallback for demo purposes
            showFormMessage('Account created successfully! (Demo mode)', 'success', messagesContainer);
            form.reset();
        }
        
    } catch (error) {
        console.error('Signup error:', error);
        let errorMessage = 'An error occurred during signup. Please try again.';
        
        if (error.code) {
            switch (error.code) {
                case 'auth/email-already-in-use':
                    errorMessage = 'An account with this email already exists.';
                    break;
                case 'auth/weak-password':
                    errorMessage = 'Password should be at least 6 characters.';
                    break;
                case 'auth/invalid-email':
                    errorMessage = 'Please enter a valid email address.';
                    break;
                default:
                    errorMessage = error.message || errorMessage;
            }
        }
        
        showFormMessage(errorMessage, 'error', messagesContainer);
    } finally {
        console.log('Resetting button state');
        // Reset button state
        btnText.classList.remove('d-none');
        btnLoading.classList.add('d-none');
        submitBtn.disabled = false;
    }
}

// Handle Signin
async function handleSignin(event) {
    event.preventDefault();
    console.log('Signin form submitted');
    
    const form = event.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const btnText = submitBtn.querySelector('.btn__text');
    const btnLoading = submitBtn.querySelector('.btn__loading');
    const messagesContainer = document.getElementById('formMessages');
    
    // Check if required elements exist
    if (!submitBtn || !btnText || !btnLoading || !messagesContainer) {
        console.error('Required form elements not found');
        return;
    }
    
    // Get form data
    const email = form.email.value.trim();
    const password = form.password.value;
    
    // Clear previous messages
    messagesContainer.innerHTML = '';
    
    // Validate form
    if (!validateSigninForm(email, password, messagesContainer)) {
        return;
    }
    
    // Show loading state
    console.log('Setting loading state');
    btnText.classList.add('d-none');
    btnLoading.classList.remove('d-none');
    submitBtn.disabled = true;
    
    try {
        console.log('Checking Firebase availability');
        
        // Check if Firebase is available
        if (typeof firebase !== 'undefined' && firebase.auth) {
            console.log('Firebase available, attempting signin');
            
            // Use Firebase Auth
            const userCredential = await firebase.auth().signInWithEmailAndPassword(email, password);
            const user = userCredential.user;
            
            console.log('User signed in:', user.uid);
            
            // Show success message
            showFormMessage('Signed in successfully! Redirecting...', 'success', messagesContainer);
            
            // Redirect to home page after 2 seconds
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 2000);
            
        } else {
            console.log('Firebase not available, using demo mode');
            // Fallback for demo purposes
            showFormMessage('Signed in successfully! (Demo mode)', 'success', messagesContainer);
            form.reset();
        }
        
    } catch (error) {
        console.error('Signin error:', error);
        let errorMessage = 'An error occurred during signin. Please try again.';
        
        if (error.code) {
            switch (error.code) {
                case 'auth/user-not-found':
                    errorMessage = 'No account found with this email address.';
                    break;
                case 'auth/wrong-password':
                    errorMessage = 'Incorrect password.';
                    break;
                case 'auth/invalid-email':
                    errorMessage = 'Please enter a valid email address.';
                    break;
                case 'auth/user-disabled':
                    errorMessage = 'This account has been disabled.';
                    break;
                case 'auth/too-many-requests':
                    errorMessage = 'Too many failed attempts. Please try again later.';
                    break;
                default:
                    errorMessage = error.message || errorMessage;
            }
        }
        
        showFormMessage(errorMessage, 'error', messagesContainer);
    } finally {
        console.log('Resetting button state');
        // Reset button state
        btnText.classList.remove('d-none');
        btnLoading.classList.add('d-none');
        submitBtn.disabled = false;
    }
}

// Validate Signup Form
function validateSignupForm(firstName, lastName, email, password, confirmPassword, messagesContainer) {
    let isValid = true;
    
    // Check if all fields are filled
    if (!firstName) {
        showFormMessage('First name is required.', 'error', messagesContainer);
        isValid = false;
    }
    
    if (!lastName) {
        showFormMessage('Last name is required.', 'error', messagesContainer);
        isValid = false;
    }
    
    if (!email) {
        showFormMessage('Email is required.', 'error', messagesContainer);
        isValid = false;
    } else if (!isValidEmail(email)) {
        showFormMessage('Please enter a valid email address.', 'error', messagesContainer);
        isValid = false;
    }
    
    if (!password) {
        showFormMessage('Password is required.', 'error', messagesContainer);
        isValid = false;
    } else if (password.length < 6) {
        showFormMessage('Password must be at least 6 characters long.', 'error', messagesContainer);
        isValid = false;
    }
    
    if (!confirmPassword) {
        showFormMessage('Please confirm your password.', 'error', messagesContainer);
        isValid = false;
    } else if (password !== confirmPassword) {
        showFormMessage('Passwords do not match.', 'error', messagesContainer);
        isValid = false;
    }
    
    return isValid;
}

// Validate Signin Form
function validateSigninForm(email, password, messagesContainer) {
    let isValid = true;
    
    if (!email) {
        showFormMessage('Email is required.', 'error', messagesContainer);
        isValid = false;
    } else if (!isValidEmail(email)) {
        showFormMessage('Please enter a valid email address.', 'error', messagesContainer);
        isValid = false;
    }
    
    if (!password) {
        showFormMessage('Password is required.', 'error', messagesContainer);
        isValid = false;
    }
    
    return isValid;
}

// Check Email Validity
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Check Authentication State
function checkAuthState() {
    // If user is already signed in, redirect to home
    if (typeof firebase !== 'undefined' && firebase.auth && firebase.auth().currentUser) {
        console.log('User already signed in, redirecting');
        // User is already signed in, redirect to home
        window.location.href = 'index.php';
    }
}

// Update Header UI based on auth state
function updateHeaderUI(user) {
    const loginBtn = document.getElementById('loginBtn');
    const signupBtn = document.getElementById('signupBtn');
    const logoutBtn = document.getElementById('logoutBtn');
    
    if (user) {
        // User is logged in
        if (loginBtn) {
            loginBtn.classList.add('d-none');
        }
        if (signupBtn) {
            signupBtn.classList.add('d-none');
        }
        if (logoutBtn) {
            logoutBtn.classList.remove('d-none');
        }
    } else {
        // User is not logged in
        if (loginBtn) {
            loginBtn.classList.remove('d-none');
        }
        if (signupBtn) {
            signupBtn.classList.remove('d-none');
        }
        if (logoutBtn) {
            logoutBtn.classList.add('d-none');
        }
    }
}

// Handle Logout
async function handleLogout() {
    try {
        console.log('Logging out user');
        
        if (typeof firebase !== 'undefined' && firebase.auth) {
            await firebase.auth().signOut();
            console.log('User signed out successfully');
        }
        
        // Redirect to home page
        window.location.href = 'index.php';
        
    } catch (error) {
        console.error('Logout error:', error);
        alert('Error signing out. Please try again.');
    }
}

// Show Form Message
function showFormMessage(message, type, container) {
    const messageEl = document.createElement('div');
    messageEl.className = `alert alert--${type}`;
    messageEl.textContent = message;
    container.appendChild(messageEl);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (messageEl.parentNode) {
            messageEl.parentNode.removeChild(messageEl);
        }
    }, 5000);
}

// Export functions for use in other scripts
window.AuthUtils = {
    validateSignupForm,
    validateSigninForm,
    isValidEmail,
    showFormMessage
};