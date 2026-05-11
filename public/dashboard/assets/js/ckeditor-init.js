document.addEventListener("DOMContentLoaded", function () {
    initCKEditor(".text-editor");
    window.initCKEditor = initCKEditor;
});

const editorInstances = {};

function initCKEditor(selector) {
    document.querySelectorAll(selector).forEach((editor, i) => {
        if (!editor.classList.contains("ck-editor-loaded")) {
            editor.classList.add("ck-editor-loaded");

            // ✅ Beri ID unik kalau belum ada
            if (!editor.id) {
                editor.id = `ckeditor-${Date.now()}-${i}`;
            }

            CKEDITOR.ClassicEditor.create(editor, {
                toolbar: {
                    items: [
                        'findAndReplace', 'selectAll', '|',
                        'heading', '|',
                        'bold', 'italic', 'strikethrough', 'underline', 'subscript', 'superscript',
                        'removeFormat', '|',
                        'bulletedList', 'numberedList', '|',
                        'outdent', 'indent', '|',
                        'undo', 'redo',
                        '-',
                        'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|',
                        'alignment', '|',
                        'link', 'uploadImage', 'blockQuote', 'insertTable', '|',
                        'specialCharacters', 'horizontalLine', '|'
                    ],
                    shouldNotGroupWhenFull: true
                },
                list: {
                    properties: {
                        styles: true,
                        startIndex: true,
                        reversed: true
                    }
                },
                placeholder: 'Tuliskan sesuatu...',
                fontFamily: {
                    options: [
                        'default',
                        'Arial, Helvetica, sans-serif',
                        'Courier New, Courier, monospace',
                        'Georgia, serif',
                        'Lucida Sans Unicode, Lucida Grande, sans-serif',
                        'Tahoma, Geneva, sans-serif',
                        'Times New Roman, Times, serif',
                        'Trebuchet MS, Helvetica, sans-serif',
                        'Verdana, Geneva, sans-serif'
                    ],
                    supportAllValues: true
                },
                fontSize: {
                    options: [10, 12, 14, 'default', 18, 20, 22],
                    supportAllValues: true
                },
                collaboration: {
                    channelId: 'dokumen-unik-001'
                },
                removePlugins: [
                    'AIAssistant', 'CKBox', 'CKFinder', 'EasyImage', 'MultiLevelList',
                    'RealTimeCollaborativeComments', 'RealTimeCollaborativeTrackChanges',
                    'RealTimeCollaborativeRevisionHistory', 'PresenceList', 'Comments',
                    'TrackChanges', 'TrackChangesData', 'RevisionHistory', 'Pagination',
                    'WProofreader', 'MathType', 'SlashCommand', 'Template', 'DocumentOutline',
                    'FormatPainter', 'TableOfContents', 'PasteFromOfficeEnhanced', 'CaseChange'
                ]
            })
            .then(editorInstance => {
                // ✅ Simpan berdasarkan ID
                editorInstances[editor.id] = editorInstance;

                // ✅ Sinkronisasi ke textarea asli
                editorInstance.model.document.on('change:data', () => {
                    editor.value = editorInstance.getData();
                });
            })
            .catch((err) => {
                console.error("CKEditor init error:", err);
            });
        }
    });
}
