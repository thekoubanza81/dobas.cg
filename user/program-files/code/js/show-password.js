const password = document.getElementById('password')
const showPassword = document.getElementById('show-password')

function showHide() {
    if (password.type === 'password') {
        password.setAttribute('type', 'text')
        showPassword.classList.add('hide')
    } else {
        
        password.setAttribute('type', 'password')
        showPassword.classList.remove('hide')
    }
}