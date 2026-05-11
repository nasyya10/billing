document.addEventListener('DOMContentLoaded', function() {
    console.log('Billing App UI Loaded');

    // Handle AJAX Form Submissions if data-ajax attribute is present
    const ajaxForms = document.querySelectorAll('form[data-ajax="true"]');
    
    ajaxForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;
            const actionUrl = form.getAttribute('action');
            const formData = new FormData(form);
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Loading...';
            
            // Example Fetch API call (Currently we'll just simulate network delay, then submit normally or process JSON)
            // If the backend returns JSON, we handle it here.
            fetch(actionUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                // If the response is a redirect (e.g. successful login), the browser handles it automatically if it's not a JSON response.
                // For this native PHP setup without full REST API, we can just submit the form normally after a tiny delay 
                // if we don't want to change the backend logic to return JSON.
                // Let's actually submit it normally for auth to work seamlessly with existing PHP session redirects.
                setTimeout(() => {
                    form.removeAttribute('data-ajax'); // prevent loop
                    form.submit();
                }, 500);
            })
            .catch(error => {
                console.error('Error:', error);
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            });
        });
    });
});
