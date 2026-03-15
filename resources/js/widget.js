import './bootstrap.js';
import IMask from "imask";

document.addEventListener("DOMContentLoaded", () => {

    const MAX_FILES = 5;

    const dropzone = document.getElementById("dropzone");
    const fileInput = document.getElementById("file-input");
    const preview = document.getElementById("file-preview");

    let files = [];

    const phoneInput = document.getElementById("phone");
    const maskOptions = {
        mask: /^\+\d{0,15}$/,
        lazy: false,
        placeholderChar: '0'
    };
    const mask = IMask(phoneInput, maskOptions);

    dropzone.addEventListener("click", () => {
        fileInput.click();
    });

    fileInput.addEventListener("change", (e) => {
        handleFiles(e.target.files);
    });

    dropzone.addEventListener("dragover", (e) => {
        e.preventDefault();
        dropzone.classList.add("border-blue-500","bg-blue-50");
    });

    dropzone.addEventListener("dragleave", () => {
        dropzone.classList.remove("border-blue-500","bg-blue-50");
    });

    dropzone.addEventListener("drop", (e) => {
        e.preventDefault();
        dropzone.classList.remove("border-blue-500","bg-blue-50");
        handleFiles(e.dataTransfer.files);
    });

    function handleFiles(selectedFiles){
        const filesError = document.getElementById('attachments-error');
        filesError.classList.add('hidden');

        if (files.length + selectedFiles.length > MAX_FILES) {
            filesError.innerText = `Максимальное число файлов: ${MAX_FILES}`;
            filesError.classList.remove('hidden');
            return;
        }

        for (let file of selectedFiles) {
            files.push(file);
            const fileRow = document.createElement("div");
            fileRow.className = "flex justify-between items-center bg-gray-100 rounded-lg p-1 text-sm";
            fileRow.innerHTML = `
                <span>${file.name}</span>
                <button type="button" class="text-red-500 cursor-pointer">Remove</button>
            `;
            fileRow.querySelector("button").addEventListener("click", () => {
                files = files.filter(f => f !== file);
                fileRow.remove();
            });
            preview.appendChild(fileRow);
        }
    }

    const form = document.getElementById("feedback-form");

    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const data = new FormData(form);
        const success = document.getElementById('success');
        const error = document.getElementById('error');

        success.classList.add('hidden');
        error.classList.add('hidden');

        files.forEach(file => {
            data.append("attachments[]", file);
        });

        try {
            await axios.post('/api/tickets', data);

            ['name','email','phone_number','subject','text','attachments'].forEach(f => {
                const el = document.getElementById(f+'-error');
                if(el) el.classList.add('hidden');
            });

            success.innerText = "Заявка успешно отправлена";
            success.classList.remove('hidden');

            form.reset();
            files = [];
            preview.innerHTML = "";
            fileInput.value = "";
        } catch (err) {
            success.classList.add('hidden');

            ['name','email','phone_number','subject','text','attachments, ratelimit'].forEach(f => {
                const el = document.getElementById(f+'-error');
                if(el) el.classList.add('hidden');
                if(el) el.innerText = '';
            });

            if (err.response && err.response.data && err.response.data.errors) {
                const errors = err.response.data.errors;
                Object.keys(errors).forEach(field => {
                    const el = document.getElementById(field + '-error');
                    console.log(el);
                    if(el) {
                        el.innerText = errors[field][0];
                        el.classList.remove('hidden');
                    }
                });
            } else {
                error.innerText = "Ошибка при отправке сообщения";
                error.classList.remove('hidden');
            }
        }
    });
});

