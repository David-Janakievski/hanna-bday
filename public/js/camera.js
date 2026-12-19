const page = document.getElementById("cameraPage");
const video = document.getElementById("camera");
const preview = document.getElementById("preview");

const captureButton = document.getElementById("capture");
const flipButton = document.getElementById("flip");
const retakeButton = document.getElementById("retake");
const deleteButton = document.getElementById("deletePhoto");
const thumbsBox = document.getElementById("thumbs");
const uploadForm = document.getElementById("uploadForm");
const photoInput = document.getElementById("photoInput");

let cameraStream = null;
let facingMode = "environment";

let files = [];
let current = 0;
let urls = [];

function stopCamera() {
    if (cameraStream) {
        cameraStream.getTracks().forEach((track) => track.stop());
        cameraStream = null;
    }
}

async function startCamera() {
    stopCamera();
    try {
        cameraStream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: facingMode },
            audio: false,
        });
        video.srcObject = cameraStream;
    } catch (error) {
        alert(
            "Ве молиме одобрете користење на камера за да можете да сликате или прикачите слика.",
        );
    }
}

function syncInput() {
    const transfer = new DataTransfer();
    files.forEach((file) => transfer.items.add(file));
    photoInput.files = transfer.files;
}

function clearUrls() {
    urls.forEach((url) => URL.revokeObjectURL(url));
    urls = [];
}

function render() {
    if (files.length === 0) {
        resetToCamera();
        return;
    }

    clearUrls();
    urls = files.map((file) => URL.createObjectURL(file));

    current = Math.min(current, files.length - 1);
    preview.src = urls[current];

    thumbsBox.innerHTML = "";
    if (files.length > 1) {
        urls.forEach((url, index) => {
            const thumb = document.createElement("button");
            thumb.type = "button";
            thumb.className = "thumb" + (index === current ? " active" : "");
            thumb.setAttribute("aria-label", `Слика ${index + 1}`);
            thumb.innerHTML = `<img src="${url}" alt="">`;
            thumb.addEventListener("click", () => {
                current = index;
                render();
            });
            thumbsBox.appendChild(thumb);
        });
    }

    syncInput();
    page.classList.add("has-photo");
    stopCamera();
}

function resetToCamera() {
    clearUrls();
    files = [];
    current = 0;
    preview.removeAttribute("src");
    thumbsBox.innerHTML = "";
    photoInput.value = "";
    page.classList.remove("has-photo");
    startCamera();
}

captureButton.addEventListener("click", () => {
    if (!video.videoWidth) {
        alert("Почекајте да се вклучи камерата.");
        return;
    }

    const canvas = document.createElement("canvas");
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext("2d").drawImage(video, 0, 0, canvas.width, canvas.height);

    canvas.toBlob(
        (blob) => {
            if (!blob) {
                alert("Грешка при сликање.");
                return;
            }

            files = [
                new File([blob], `ханна-${Date.now()}.jpg`, {
                    type: "image/jpeg",
                }),
            ];
            current = 0;
            render();
        },
        "image/jpeg",
        0.9,
    );
});

flipButton.addEventListener("click", () => {
    facingMode = facingMode === "environment" ? "user" : "environment";
    startCamera();
});

retakeButton.addEventListener("click", resetToCamera);

deleteButton.addEventListener("click", () => {
    files.splice(current, 1);
    if (current >= files.length) {
        current = Math.max(files.length - 1, 0);
    }
    render();
});

photoInput.addEventListener("change", () => {
    if (photoInput.files.length > 0) {
        files = Array.from(photoInput.files);
        current = 0;
        render();
    }
});

uploadForm.addEventListener("submit", (event) => {
    if (files.length === 0) {
        event.preventDefault();
        alert("Прво сликајте или изберете слика.");
    }
});

window.addEventListener("pagehide", stopCamera);

if (new URLSearchParams(window.location.search).get("upload") === "1") {
    const uploadLink = document.querySelector(".upload-link");
    if (uploadLink) {
        uploadLink.classList.add("pulse");
    }
}

startCamera();
