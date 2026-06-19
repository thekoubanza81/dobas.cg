const form = document.getElementById('form')
const username = document.getElementById('username')
const phoneNumber = document.getElementById('phone-number')
const email = document.getElementById('email')
const password = document.getElementById('password')
const confirmPassword = document.getElementById('confirm-password')

form.addEventListener('submit', e => {
    e.preventDefault()

    validateInputs()
})

const setError = (element, message) => {
    const inputControl = element.parentElement
    const errorDisplay = inputControl.querySelector('.error')

    errorDisplay.innerText = message
    inputControl.classList.add('error')
    inputControl.classList.remove('success')
}

const setSuccess = element => {
    const inputControl = element.parentElement
    const errorDisplay = inputControl.querySelector('.error')

    errorDisplay.innerText = ''
    inputControl.classList.add('success')
    inputControl.classList.remove('error')
}

const isValidEmail = email => {
    const re = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/
    return re.test(String(email).toLowerCase())
}

const validateInputs = () => {
    const usernameValue = username.value.trim()
    const phoneNumberValue = phoneNumber.value.trim()
    const emailValue = email.value.trim()
    const passwordValue = password.value.trim()
    const confPasswordValue = confirmPassword.value.trim()

    if(usernameValue === '') {
        setError(username, '  !')
    } else {
        setSuccess(username)
    }

    if(phoneNumberValue === '') {
        setError(phoneNumber, 'fill the phoneNumber !')
    } else {
        setSuccess(phoneNumber)
    }

    if(emailValue === '') {
        setError(email, 'fill the email !')
    }  else if (!isValidEmail(emailValue)) {
        setError(email, 'the email address is invalid !')
    } else {
        setSuccess(email)
    }

    if(passwordValue === '') {
        setError(password, 'fill the password !')
    } else if (passwordValue.length < 8) {
        setError(password, 'the password must have at least 8 characters !')
    } else {
        setSuccess(password)
    }

    if(confPasswordValue === '') {
        setError(confirmPassword, 'fill the password !')
    } else if (confPasswordValue.length < 8) {
        setError(confirmPassword, 'the password must have at least 8 characters !')
    } else {
        setSuccess(confirmPassword)
    }
}
