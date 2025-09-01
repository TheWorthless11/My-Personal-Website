document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    const submitBtn = document.getElementById('submitBtn');
    if(form && submitBtn) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            // Extra JS validation for all fields
            const name = form.elements['name'].value.trim();
            const email = form.elements['email'].value.trim();
            const service = form.elements['service'].value.trim();
            const message = form.elements['message'].value.trim();
            if (!name || !email || !service || !message) {
                submitBtn.textContent = 'Fill all fields!';
                setTimeout(() => { submitBtn.textContent = 'Send it'; }, 2000);
                return;
            }
            const formData = new FormData(form);
            const originalBtnText = submitBtn.textContent;
            fetch('database.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                let msg = data.trim();
                if (msg.toLowerCase().includes('success')) {
                    submitBtn.textContent = 'Message sent!';
                    form.reset();
                } else {
                    submitBtn.textContent = msg || 'Error!';
                }
                setTimeout(() => { submitBtn.textContent = originalBtnText; }, 3000);
            })
            .catch(error => {
                submitBtn.textContent = 'Error! Try again';
                setTimeout(() => { submitBtn.textContent = originalBtnText; }, 3000);
            });
        });
    }
});
