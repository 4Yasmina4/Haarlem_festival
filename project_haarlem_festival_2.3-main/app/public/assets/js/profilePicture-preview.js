const profilePictureInput = document.getElementById('profilePictureUrl');
const previewImg = document.getElementById('preview');

profilePictureInput.addEventListener('input', function() {
    const url = this.value.trim();
    if(url) {
        previewImg.src = url;
    }
});