document.addEventListener('DOMContentLoaded', function () {
    const priceSlider = document.getElementById('maximumPrice');
    const priceValue = document.getElementById('priceValue');

    if (priceSlider && priceValue) {
        priceSlider.addEventListener('input', function () {
            priceValue.textContent = '€' + Number(priceSlider.value).toFixed(2);
        });
    }

    const productPhotoInput = document.getElementById('productPhoto');
    const photoPreview = document.getElementById('photoPreview');

    if (productPhotoInput && photoPreview) {
        productPhotoInput.addEventListener('change', function () {
            const selectedFile = productPhotoInput.files[0];

            if (selectedFile) {
                const imageUrl = URL.createObjectURL(selectedFile);
                photoPreview.innerHTML = '';

                const previewImage = document.createElement('img');
                previewImage.src = imageUrl;
                previewImage.alt = 'Selected product photo preview';
                previewImage.className = 'photo-preview-image';

                photoPreview.appendChild(previewImage);
            } else {
                photoPreview.innerHTML = '';
            }
        });
    }

    const contactForm = document.querySelector('.contact-layout form');

    if (contactForm) {
        contactForm.addEventListener('submit', function (event) {
            const messageField = document.getElementById('contactMessage');

            if (messageField && messageField.value.trim().length < 5) {
                event.preventDefault();
                alert('Please write a little more in your message.');
                messageField.focus();
            }
        });
    }

    const confirmForms = document.querySelectorAll('form[data-confirm]');

    confirmForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const confirmationText = form.getAttribute('data-confirm');

            if (!window.confirm(confirmationText)) {
                event.preventDefault();
            }
        });
    });
});
