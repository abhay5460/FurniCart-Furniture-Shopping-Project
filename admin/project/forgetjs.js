function submitForm(event) {
    event.preventDefault();

    // Get the email entered by the user
    const email = document.getElementById('email').value;

    // Simulate a request to the server to reset the password
    // In a real-world scenario, you would send a request to the server here

    // Simulate sending an email using Email.js
    sendEmail(email);
}

function sendEmail(email) {
    const emailjsUserID = 'YOUR_EMAILJS_USER_ID';
    const emailjsServiceID = 'YOUR_EMAILJS_SERVICE_ID';

    emailjs.init(emailjsUserID);

    const templateParams = {
        to_email: email,
        message: 'Password reset link has been sent to your email. Check your inbox.'
    };

    emailjs.send(emailjsServiceID, 'template_id', templateParams)
        .then(function (response) {
            // Display a message to the user
            const resultDiv = document.getElementById('result');
            resultDiv.innerHTML = `A password reset link has been sent to ${email}. Check your email.`;
        }, function (error) {
            console.error('Error sending email:', error);
            // Handle the error accordingly
        });
}
