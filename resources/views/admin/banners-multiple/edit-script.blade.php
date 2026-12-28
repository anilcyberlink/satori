$(document).ready(function () {
    const input = document.getElementById('multi_banners');
    const selectedList = document.getElementById('selected-banners');

    if (!input || !selectedList) return;

    let selectedFiles = new DataTransfer();

    function renderSelectedFiles() {
        selectedList.innerHTML = '';

        Array.from(selectedFiles.files).forEach((file, index) => {
            const item = document.createElement('div');
            item.className = 'multi-banner-selected-item';

            const fileName = document.createElement('span');
            fileName.textContent = file.name;

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'multi-banner-remove-btn';
            removeBtn.textContent = 'X';
            removeBtn.dataset.index = index;

            item.appendChild(fileName);
            item.appendChild(removeBtn);
            selectedList.appendChild(item);
        });
    }

    // Add newly selected images
    input.addEventListener('change', function () {
        Array.from(this.files).forEach(file => {
            const isDuplicate = Array.from(selectedFiles.files).some(existingFile =>
                existingFile.name === file.name &&
                existingFile.size === file.size &&
                existingFile.lastModified === file.lastModified
            );

            if (!isDuplicate) {
                selectedFiles.items.add(file);
            }
        });

        input.files = selectedFiles.files;
        renderSelectedFiles();
    });

    // Remove newly selected images
    selectedList.addEventListener('click', function (e) {
        if (!e.target.classList.contains('multi-banner-remove-btn')) return;

        const removeIndex = Number(e.target.dataset.index);
        const updatedFiles = new DataTransfer();

        Array.from(selectedFiles.files).forEach((file, index) => {
            if (index !== removeIndex) {
                updatedFiles.items.add(file);
            }
        });

        selectedFiles = updatedFiles;
        input.files = selectedFiles.files;

        renderSelectedFiles();
    });

    // Delete existing images from database and storage
    $(document).on('click', '.multi-banner-delete-existing', function () {
        if (!confirm('Are you sure you want to delete this banner?')) return;

        const button = $(this);
        const id = button.data('id');

        const url = "{{ route('multi-banner.destroy', ':id') }}".replace(':id', id);

        button.prop('disabled', true);

        $.ajax({
            type: 'DELETE',
            url: url,
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function () {
                $('.multi-banner-id' + id).remove();
            },
            error: function () {
                alert('Error deleting banner!');
                button.prop('disabled', false);
            }
        });
    });
});