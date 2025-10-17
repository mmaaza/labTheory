// Firebase Configuration
// Replace these values with your Firebase project configuration
const firebaseConfig = {
    apiKey: "AIzaSyCr5gOga0Jc6bTRchPq3I91VM8BunHQLYQ",
    authDomain: "lab-theory-6df98.firebaseapp.com",
    projectId: "lab-theory-6df98",
    storageBucket: "lab-theory-6df98.firebasestorage.app",
    messagingSenderId: "521241056179",
    appId: "1:521241056179:web:1ec9ee072461f8e10af1c6"
};

// Initialize Firebase
firebase.initializeApp(firebaseConfig);

// Initialize Firebase services
const auth = firebase.auth();
const db = firebase.firestore();

// Firebase Auth State Observer
auth.onAuthStateChanged((user) => {
    if (user) {
        // User is signed in
        console.log('User signed in:', user.uid);
        updateAuthUI(user);
    } else {
        // User is signed out
        console.log('User signed out');
        updateAuthUI(null);
    }
});

// Update UI based on authentication state
function updateAuthUI(user) {
    // Use the new header update function if available
    if (typeof updateHeaderUI !== 'undefined') {
        updateHeaderUI(user);
        return;
    }
    
    // Fallback to old method
    const loginBtn = document.getElementById('loginBtn');
    const signupBtn = document.getElementById('signupBtn');
    
    if (user) {
        // User is logged in
        if (loginBtn) {
            loginBtn.textContent = 'Dashboard';
            loginBtn.onclick = () => window.location.href = 'pages/dashboard.php';
        }
        if (signupBtn) {
            signupBtn.textContent = 'Logout';
            signupBtn.onclick = logout;
        }
    } else {
        // User is not logged in
        if (loginBtn) {
            loginBtn.textContent = 'Login';
            loginBtn.onclick = showLoginModal;
        }
        if (signupBtn) {
            signupBtn.textContent = 'Sign Up';
            signupBtn.onclick = showSignupModal;
        }
    }
}

// Authentication Functions
async function signUp(email, password, userData = {}) {
    try {
        const userCredential = await auth.createUserWithEmailAndPassword(email, password);
        const user = userCredential.user;
        
        // Save additional user data to Firestore
        if (Object.keys(userData).length > 0) {
            await db.collection('users').doc(user.uid).set({
                ...userData,
                createdAt: firebase.firestore.FieldValue.serverTimestamp(),
                updatedAt: firebase.firestore.FieldValue.serverTimestamp()
            });
        }
        
        showNotification('Account created successfully!', 'success');
        return user;
    } catch (error) {
        console.error('Sign up error:', error);
        showNotification(getErrorMessage(error), 'error');
        throw error;
    }
}

async function signIn(email, password) {
    try {
        const userCredential = await auth.signInWithEmailAndPassword(email, password);
        showNotification('Signed in successfully!', 'success');
        return userCredential.user;
    } catch (error) {
        console.error('Sign in error:', error);
        showNotification(getErrorMessage(error), 'error');
        throw error;
    }
}

async function logout() {
    try {
        await auth.signOut();
        showNotification('Signed out successfully!', 'success');
        window.location.href = 'index.php';
    } catch (error) {
        console.error('Logout error:', error);
        showNotification('Error signing out', 'error');
    }
}

// Firestore Functions
async function saveToFirestore(collection, docId, data) {
    try {
        const docRef = await db.collection(collection).doc(docId).set({
            ...data,
            updatedAt: firebase.firestore.FieldValue.serverTimestamp()
        });
        return docRef;
    } catch (error) {
        console.error('Firestore save error:', error);
        throw error;
    }
}

async function getFromFirestore(collection, docId) {
    try {
        const doc = await db.collection(collection).doc(docId).get();
        if (doc.exists) {
            return doc.data();
        } else {
            throw new Error('Document not found');
        }
    } catch (error) {
        console.error('Firestore get error:', error);
        throw error;
    }
}

async function queryFirestore(collection, conditions = []) {
    try {
        let query = db.collection(collection);
        
        conditions.forEach(condition => {
            query = query.where(condition.field, condition.operator, condition.value);
        });
        
        const snapshot = await query.get();
        const results = [];
        snapshot.forEach(doc => {
            results.push({
                id: doc.id,
                ...doc.data()
            });
        });
        
        return results;
    } catch (error) {
        console.error('Firestore query error:', error);
        throw error;
    }
}

// Utility Functions
function getErrorMessage(error) {
    const errorMessages = {
        'auth/user-not-found': 'No user found with this email address.',
        'auth/wrong-password': 'Incorrect password.',
        'auth/email-already-in-use': 'An account with this email already exists.',
        'auth/weak-password': 'Password should be at least 6 characters.',
        'auth/invalid-email': 'Please enter a valid email address.',
        'auth/user-disabled': 'This account has been disabled.',
        'auth/too-many-requests': 'Too many failed attempts. Please try again later.',
        'auth/network-request-failed': 'Network error. Please check your connection.'
    };
    
    return errorMessages[error.code] || error.message || 'An error occurred. Please try again.';
}

function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `alert alert--${type} fixed top-4 right-4 z-50 max-w-sm`;
    notification.textContent = message;
    
    // Add to page
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 5000);
}

// Modal Functions (you can implement these based on your UI needs)
function showLoginModal() {
    // Implement login modal
    console.log('Show login modal');
}

function showSignupModal() {
    // Implement signup modal
    console.log('Show signup modal');
}

// Export functions for use in other scripts
window.FirebaseAuth = {
    signUp,
    signIn,
    logout,
    saveToFirestore,
    getFromFirestore,
    queryFirestore,
    showNotification
};
