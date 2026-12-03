const form = document.querySelector('.auth-card form');

if (form) {
    // Χρησιμοποιούμε JavaScript για να εμφανίσουμε τον έλεγχο των πεδίων.
    form.noValidate = true;

    form.addEventListener('input', (event) => {
        event.target.setCustomValidity('');
    });

    form.addEventListener('submit', (event) => {
        const username = form.elements.namedItem('username');
        const password = form.elements.namedItem('password');
        const registrationCode = form.elements.namedItem('registration_code');

        if (username && username.value.trim() === '') {
            username.setCustomValidity('Συμπλήρωσε όνομα χρήστη.');
        }

        if (registrationCode && registrationCode.value.trim() === '') {
            registrationCode.setCustomValidity('Συμπλήρωσε τον ειδικό κωδικό εγγραφής.');
        }

        if (registrationCode && new TextEncoder().encode(password.value).length > 72) {
            password.setCustomValidity('Ο κωδικός πρόσβασης είναι πολύ μεγάλος.');
        }

        if (!form.reportValidity()) {
            event.preventDefault();
        }
    });
}