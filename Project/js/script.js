// ============================================
// LocalJobs - JavaScript
// ============================================

// Set minimum expiry date to tomorrow
document.addEventListener('DOMContentLoaded', function() {
    var expiryInput = document.getElementById('expiry_date');
    if (expiryInput) {
        var tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        var minDate = tomorrow.toISOString().split('T')[0];
        expiryInput.setAttribute('min', minDate);
        if (!expiryInput.value) {
            // Default to 30 days from now
            var defaultExpiry = new Date();
            defaultExpiry.setDate(defaultExpiry.getDate() + 30);
            expiryInput.value = defaultExpiry.toISOString().split('T')[0];
        }
    }

    // Form validation
    var form = document.getElementById('postJobForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            var minAge = parseInt(document.getElementById('min_age').value) || 18;
            var maxAge = parseInt(document.getElementById('max_age').value) || 65;
            if (minAge > maxAge) {
                e.preventDefault();
                alert('Minimum age cannot be greater than maximum age.');
                return false;
            }
            var cgpa = parseFloat(document.getElementById('min_cgpa').value) || 0;
            if (cgpa < 0 || cgpa > 4.0) {
                e.preventDefault();
                alert('CGPA must be between 0.00 and 4.00.');
                return false;
            }
        });
    }

    // Auto-dismiss alerts after 5 seconds
    var alerts = document.querySelectorAll('.alert-success, .alert-info');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() { alert.remove(); }, 500);
        }, 5000);
    });
});
