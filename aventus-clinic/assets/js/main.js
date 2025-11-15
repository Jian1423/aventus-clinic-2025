// Face Recognition Simulation
function simulateFaceRecognition() {
    const faceBox = document.getElementById('faceRecognitionBox');
    const registerBtn = document.getElementById('registerFaceBtn');
    const faceStatus = document.getElementById('faceStatus');
    
    registerBtn.disabled = true;
    registerBtn.textContent = 'Scanning...';
    
    // Simulate face scanning process
    setTimeout(() => {
        faceBox.innerHTML = `
            <div style="font-size: 48px; margin-bottom: 15px;">✓</div>
            <p>Face registered successfully!</p>
        `;
        faceStatus.value = '1';
        registerBtn.textContent = 'Registered';
        registerBtn.classList.remove('btn-primary');
        registerBtn.classList.add('btn-outline');
        
        // Show success message
        showMessage('Face registered successfully!', 'success');
    }, 2000);
}

// Show message function
function showMessage(message, type) {
    const messageDiv = document.createElement('div');
    messageDiv.className = `alert alert-${type}`;
    messageDiv.textContent = message;
    
    const container = document.querySelector('.container');
    container.insertBefore(messageDiv, container.firstChild);
    
    // Remove message after 5 seconds
    setTimeout(() => {
        messageDiv.remove();
    }, 5000);
}

// Date selection for appointments
function selectDate(dateElement) {
    // Remove active class from all dates
    document.querySelectorAll('.date-option').forEach(el => {
        el.classList.remove('selected');
    });
    
    // Add active class to clicked date
    dateElement.classList.add('selected');
    document.getElementById('selectedDate').value = dateElement.dataset.date;
}

// Time selection for appointments
function selectTime(timeElement) {
    // Remove active class from all times
    document.querySelectorAll('.time-slot').forEach(el => {
        el.classList.remove('selected');
    });
    
    // Add active class to clicked time
    timeElement.classList.add('selected');
    document.getElementById('selectedTime').value = timeElement.dataset.time;
}

// Form validation
function validateRegistrationForm() {
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    const idNumber = document.getElementById('idNumber').value;
    const faceStatus = document.getElementById('faceStatus').value;
    
    if (!name || !email || !phone || !idNumber) {
        showMessage('Please fill all required fields', 'error');
        return false;
    }
    
    if (faceStatus !== '1') {
        showMessage('Please complete face recognition', 'error');
        return false;
    }
    
    return true;
}

// Tab switching
function switchTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.style.display = 'none';
    });
    
    // Remove active class from all tabs
    document.querySelectorAll('.tab').forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Show selected tab content
    document.getElementById(tabName).style.display = 'block';
    
    // Add active class to clicked tab
    event.target.classList.add('active');
}

// Clear ID number
function clearIdNumber() {
    document.getElementById('idNumber').value = '';
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Set first tab as active
    if (document.querySelector('.tab')) {
        document.querySelector('.tab').classList.add('active');
        document.querySelector('.tab-content').style.display = 'block';
    }
});