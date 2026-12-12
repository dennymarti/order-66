// Client-side checks for the signup form. The server validates the same rules again.

function fieldLabel(input) {
    return input.dataset.label || input.name;
}

// to validate names
function validateText(event) {
    const input = event.currentTarget;
    const textPattern = /^[a-zA-Z]+$/;
    const value = input.value;
    const label = fieldLabel(input);

    if (value.length < 1) {
        setInvalid(input, label + " can't be blank.");
        return;
    }

    if (value.length < 3) {
        setInvalid(input, label + ' must have at least 3 characters');
        return;
    }

    if (!textPattern.test(value)) {
        setInvalid(input, label + ' may only contain letters');
        return;
    }
    setValid(input);
}

// to validate for a strong password that prevents brute force attacks
function validatePassword(event) {
    const input = event.currentTarget;
    const passwordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[#?!@$%&*\-+\/])(?=.{8,})/;
    const value = input.value;
    const label = fieldLabel(input);

    if (value.length < 1) {
        setInvalid(input, label + " can't be blank.");
        return;
    }

    if (input.id !== 'confirmPassword') {
        if (value.length < 8) {
            setInvalid(input, label + ' must have at least 8 characters.');
            return;
        }

        if (!passwordPattern.test(value)) {
            setInvalid(input, label + ' must contain one uppercase and downcase, a number and a special character.');
            return;
        }
    } else {
        const password = document.getElementById('password');
        if (password && value !== password.value) {
            setInvalid(input, label + " doesn't match.");
            return;
        }
    }
    setValid(input);
}

// To visualize the user that the input is valid
function setValid(element) {
    element.parentElement.querySelector('.bxs-check-circle').classList.remove('hide');
    element.parentElement.querySelector('.bxs-x-circle').classList.add('hide');

    const row = element.parentElement.parentElement;
    row.querySelector('.error-box').classList.add('hide');
    row.classList.remove('big-alert');
    row.classList.remove('invalid');
}

// To visualize the user that the input is invalid and say why
function setInvalid(element, message) {
    element.parentElement.querySelector('.bxs-check-circle').classList.add('hide');
    element.parentElement.querySelector('.bxs-x-circle').classList.remove('hide');

    const row = element.parentElement.parentElement;
    const errorMessage = row.querySelector('.error-message');
    row.querySelector('.error-box').classList.remove('hide');
    errorMessage.textContent = message;

    row.classList.add('invalid');
    row.classList.toggle('big-alert', message.length > 50);
}
