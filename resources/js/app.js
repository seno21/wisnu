import Alpine from 'alpinejs'
import ClassicEditor from '@ckeditor/ckeditor5-build-classic'
import { Notyf } from 'notyf'
import 'notyf/notyf.min.css'

window.Alpine = Alpine
Alpine.start()

window.notyf = new Notyf({
    duration: 5000,
    position: { x: 'right', y: 'top' },
    dismissible: true,
})

class MyUploadAdapter {
    constructor(loader) {
        this.loader = loader
    }

    upload() {
        return this.loader.file.then(file => new Promise((resolve, reject) => {
            const data = new FormData()
            data.append('upload', file)

            fetch('/admin/posts/upload-image', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content },
                body: data,
            })
            .then(res => res.json())
            .then(res => {
                if (res.url) resolve({ default: res.url })
                else reject(res.error || 'Upload failed')
            })
            .catch(reject)
        }))
    }

    abort() {}
}

function MyUploadAdapterPlugin(editor) {
    editor.plugins.get('FileRepository').createUploadAdapter = loader => new MyUploadAdapter(loader)
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('textarea.editor').forEach(textarea => {
        ClassicEditor
            .create(textarea, {
                extraPlugins: [MyUploadAdapterPlugin],
                toolbar: [
                    'undo', 'redo', '|',
                    'bold', 'italic', 'underline', '|',
                    'bulletedList', 'numberedList', '|',
                    'link', 'insertTable', 'codeBlock', '|',
                    'imageUpload', 'imageInsert', '|',
                    'sourceEditing',
                ],
                image: {
                    toolbar: [
                        'imageTextAlternative', 'imageStyle:inline',
                        'imageStyle:block', 'imageStyle:side',
                        '|', 'toggleImageCaption', 'imageResize',
                    ],
                    styles: ['inline', 'block', 'side'],
                    resizeOptions: [
                        { name: 'resizeImage:25', label: '25%', value: '25' },
                        { name: 'resizeImage:50', label: '50%', value: '50' },
                        { name: 'resizeImage:75', label: '75%', value: '75' },
                        { name: 'resizeImage:100', label: '100%', value: '100' },
                    ],
                },
                placeholder: 'Tulis konten di sini...',
            })
            .then(editor => {
                editor.model.document.on('change:data', () => {
                    editor.updateSourceElement()
                })
                textarea.closest('form')?.addEventListener('submit', () => {
                    editor.updateSourceElement()
                })
            })
            .catch(console.error)
    })

    if (window.flashMessages) {
        window.flashMessages.forEach(msg => {
            if (msg.type === 'success') notyf.success(msg.text)
            else if (msg.type === 'error') notyf.error(msg.text)
        })
    }
})
