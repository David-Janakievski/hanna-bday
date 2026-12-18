const page = document.getElementById("cameraPage");
const video = document.getElementById("camera");
const preview = document.getElementById("preview");

const captureButton = document.getElementById("capture");
const flipButton = document.getElementById("flip");
const retakeButton = document.getElementById("retake");
const uploadForm = document.getElementById("uploadForm");
const photoInput = document.getElementById("photoInput");

let cameraStream = null;
let facingMode = "environment";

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

function showPreview(src) {
    preview.src = src;
    page.classList.add("has-photo");
    stopCamera();
}

function resetToCamera() {
    if (preview.src.startsWith("blob:")) {
        URL.revokeObjectURL(preview.src);
    }
    preview.removeAttribute("src");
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

            const file = new File([blob], `ханна-${Date.now()}.jpg`, {
                type: "image/jpeg",
            });

            const transfer = new DataTransfer();
            transfer.items.add(file);
            photoInput.files = transfer.files;

            showPreview(URL.createObjectURL(blob));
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

photoInput.addEventListener("change", () => {
    if (photoInput.files.length > 0) {
        showPreview(URL.createObjectURL(photoInput.files[0]));
    }
});

uploadForm.addEventListener("submit", (event) => {
    if (photoInput.files.length === 0) {
        event.preventDefault();
        alert("Прво сликајте или изберете слика.");
    }
});

window.addEventListener("pagehide", stopCamera);

if (new URLSearchParams(window.location.search).get("upload") === "1") {
    photoInput.click();
}

startCamera();
