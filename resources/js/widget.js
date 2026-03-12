import './app';

const form = document.getElementById('feedbackForm');

form.addEventListener('submit', async (e) => {

    e.preventDefault();

    const data = new FormData(form);

    const success = document.getElementById('success');
    const error = document.getElementById('error');

    success.classList.add('hidden');
    error.classList.add('hidden');

    try {
        await axios.post('/api/tickets', data);
        success.innerText = "Message sent successfully";
        success.classList.remove('hidden');
        form.reset();

    } catch (err) {
        let message = "Error sending message";
        if (err.response && err.response.data) {
            message = err.response.data.message ?? message;
        }
        error.innerText = message;
        error.classList.remove('hidden');
    }
});
