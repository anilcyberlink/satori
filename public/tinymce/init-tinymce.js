var pendingImageMetadata = {};

function getImageFilePath(imageUrl) {
    try {
        var url = new URL(imageUrl, window.location.origin);
        var path = decodeURIComponent(url.pathname);

        if (path.startsWith('/storage/')) {
            return path.replace(/^\/storage\//, '');
        }

        return null;
    } catch (error) {
        return null;
    }
}

var editor_config = {
    license_key: 'gpl',
    selector: 'textarea.my-editor',
    height: 500,
    menubar: true,

    relative_urls: false,

    plugins: [
        'advlist',
        'anchor',
        'autolink',
        'charmap',
        'code',
        'emoticons',
        'fullscreen',
        'image',
        'insertdatetime',
        'link',
        'lists',
        'media',
        'pagebreak',
        'preview',
        'searchreplace',
        'table',
        'visualblocks',
        'visualchars',
        'wordcount'
    ],

    toolbar: [
        'undo redo | blocks | fontfamily fontsize |',
        'bold italic underline strikethrough removeformat |',
        'alignleft aligncenter alignright alignjustify |',
        'outdent indent | bullist numlist |',
        'forecolor backcolor |',
        'link unlink image media |',
        'charmap emoticons |',
        'table | hr | insertdatetime | code fullscreen preview'
    ].join(' '),

    toolbar_mode: 'sliding',

    forced_root_block: 'p',
    entity_encoding: 'raw',
    valid_elements: '*[*]',

    // Enable TinyMCE figure/caption support
    image_caption: true,

    file_picker_types: 'file image media',

    setup: function(editor) {

        editor.on('NodeChange', function(e) {

            // Wait until TinyMCE finishes inserting the selected image
            setTimeout(function() {

                var images = editor.getBody().querySelectorAll('img');

                images.forEach(function(img) {

                    var filePath = getImageFilePath(img.src);

                    if (!filePath || !pendingImageMetadata[filePath]) {
                        return;
                    }

                    var metadata = pendingImageMetadata[filePath];

                    // Apply the saved alternative description
                    img.setAttribute('alt', metadata.alt_text || '');

                    // Don't insert an empty caption
                    if (!metadata.caption) {
                        delete pendingImageMetadata[filePath];
                        return;
                    }

                    // Don't wrap an image that already has a figure
                    if (img.parentElement && img.parentElement.tagName === 'FIGURE') {
                        delete pendingImageMetadata[filePath];
                        return;
                    }

                    var figure = editor.getDoc().createElement('figure');
                    var caption = editor.getDoc().createElement('figcaption');

                    caption.textContent = metadata.caption;

                    img.parentNode.insertBefore(figure, img);

                    figure.appendChild(img);
                    figure.appendChild(caption);

                    // If the image was inside an otherwise empty paragraph,
                    // replace that paragraph with the figure.
                    var parent = figure.parentNode;

                    if (
                        parent &&
                        parent.tagName === 'P' &&
                        parent.textContent.trim() === '' &&
                        parent.children.length === 1
                    ) {
                        parent.parentNode.replaceChild(figure, parent);
                    }

                    delete pendingImageMetadata[filePath];

                    editor.nodeChanged();
                });

            }, 100);
        });
    },

    file_picker_callback: function(callback, value, meta) {

        var x = window.innerWidth ||
            document.documentElement.clientWidth ||
            document.body.clientWidth;

        var y = window.innerHeight ||
            document.documentElement.clientHeight ||
            document.body.clientHeight;

        var cmsURL = '/laravel-filemanager?editor=' + meta.fieldname;

        if (meta.filetype === 'image') {
            cmsURL += '&type=Images';
        } else if (meta.filetype === 'media') {
            cmsURL += '&type=Videos';
        } else {
            cmsURL += '&type=Files';
        }

        tinymce.activeEditor.windowManager.openUrl({
            title: 'File Manager',
            url: cmsURL,
            width: x * 0.8,
            height: y * 0.8,
            resizable: true,
            close_previous: false,

            onMessage: async function(api, message) {

                var imageUrl = message.content;

                // Keep existing behavior for files and videos
                if (meta.filetype !== 'image') {
                    callback(imageUrl);
                    return;
                }

                var filePath = getImageFilePath(imageUrl);

                if (!filePath) {
                    callback(imageUrl);
                    return;
                }

                try {

                    var response = await fetch(
                        '/media/metadata?file_path=' + encodeURIComponent(filePath),
                        {
                            headers: {
                                'Accept': 'application/json'
                            }
                        }
                    );

                    if (!response.ok) {
                        throw new Error('Unable to retrieve image metadata.');
                    }

                    var metadata = await response.json();

                    pendingImageMetadata[filePath] = metadata;

                    // Populate TinyMCE's Alternative description field
                    callback(imageUrl, {
                        alt: metadata.alt_text || ''
                    });

                } catch (error) {

                    console.error('Image metadata error:', error);

                    // Still allow image insertion if metadata lookup fails
                    callback(imageUrl);
                }
            }
        });
    }
};

tinymce.init(editor_config);