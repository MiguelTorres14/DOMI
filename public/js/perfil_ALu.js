document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('avatarUploadForm');
    const fileInput = document.getElementById('subirImagenInput');
    const uploadPreview = document.getElementById('avatarUploadPreviewContainer');
    const headerAvatar = document.getElementById('avatarHeaderContainer');
    const fileName = document.getElementById('avatarFileName');
    const saveButton = document.getElementById('btnGuardarAvatar');

    if (!form || !fileInput || !uploadPreview || !headerAvatar || !saveButton) {
        console.error('No se encontraron los elementos del formulario de fotografía.');
        return;
    }

    const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    const maxSize = 2 * 1024 * 1024;

    function setPreview(container, imageId, initialsId, imageUrl, altText) {
        let image = document.getElementById(imageId);

        if (!image) {
            const initials = document.getElementById(initialsId);
            if (initials) initials.remove();

            image = document.createElement('img');
            image.id = imageId;
            image.alt = altText;
            container.replaceChildren(image);
        }

        image.src = imageUrl;
    }

    fileInput.addEventListener('change', () => {
        const file = fileInput.files[0];

        if (!file) {
            fileName.textContent = 'Ninguna imagen seleccionada';
            return;
        }

        if (!allowedTypes.includes(file.type)) {
            alert('Selecciona una imagen JPG, PNG o WEBP.');
            fileInput.value = '';
            fileName.textContent = 'Ninguna imagen seleccionada';
            return;
        }

        if (file.size > maxSize) {
            alert('La imagen no puede superar los 2 MB.');
            fileInput.value = '';
            fileName.textContent = 'Ninguna imagen seleccionada';
            return;
        }

        const reader = new FileReader();

        reader.onload = (event) => {
            const imageUrl = event.target.result;

            setPreview(
                uploadPreview,
                'avatarUploadPreviewImage',
                'avatarUploadInitials',
                imageUrl,
                'Vista previa de fotografía'
            );

            setPreview(
                headerAvatar,
                'avatarHeaderImage',
                'avatarHeaderInitials',
                imageUrl,
                'Fotografía de perfil'
            );

            fileName.textContent = file.name;
        };

        reader.onerror = () => {
            alert('No se pudo leer la imagen.');
            fileInput.value = '';
            fileName.textContent = 'Ninguna imagen seleccionada';
        };

        reader.readAsDataURL(file);
    });

    form.addEventListener('submit', (event) => {
        const file = fileInput.files[0];

        if (!file) {
            event.preventDefault();
            alert('Primero debes seleccionar una fotografía.');
            return;
        }

        if (!allowedTypes.includes(file.type) || file.size > maxSize) {
            event.preventDefault();
            alert('La imagen no es válida o supera los 2 MB.');
            return;
        }

        saveButton.disabled = true;
        saveButton.textContent = 'Guardando...';
    });
});