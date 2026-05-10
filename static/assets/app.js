import 'bootstrap';
import './app.css';

const contactForm = document.querySelector('[data-static-contact]');

if (contactForm) {
    contactForm.addEventListener('submit', (event) => {
        event.preventDefault();

        const formData = new FormData(contactForm);
        const name = formData.get('name') || '';
        const email = formData.get('email') || '';
        const subject = formData.get('subject') || 'Portfolio inquiry';
        const category = formData.get('category') || 'General';
        const budget = formData.get('budget') || 'Not specified';
        const message = formData.get('message') || '';

        const body = [
            `Name: ${name}`,
            `Email: ${email}`,
            `Category: ${category}`,
            `Budget: ${budget}`,
            '',
            message,
        ].join('\n');

        const mailto = new URL('mailto:david@example.com');
        mailto.searchParams.set('subject', subject);
        mailto.searchParams.set('body', body);

        const status = contactForm.querySelector('[data-form-status]');
        if (status) {
            status.classList.add('is-visible');
        }

        window.location.href = mailto.toString();
    });
}
