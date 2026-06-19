document.querySelector('#form-personal-infos').addEventListener("click", function() {
    document.querySelector('.popup.form-personal-infos').classList.add('active')
})
document.querySelector('.popup').addEventListener("click", function() {
    document.querySelector('.form-personal-infos').classList.remove('active')
})