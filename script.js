const video = document.getElementById('video');
const canvas = document.getElementById('captureCanvas');
const photoContainer = document.getElementById('photoContainer');
const startBtn = document.getElementById('startBtn');

let blinkCount = 0;
let hasCaptured = false;

async function setupCamera() {
  try {
    const stream = await navigator.mediaDevices.getUserMedia({ video: true });
    video.srcObject = stream;
  } catch (err) {
    alert("Failed to access camera: " + err.message);
  }
}

function getEAR(eye) {
  const dist = (a, b) => Math.hypot(a.x - b.x, a.y - b.y);
  const vertical1 = dist(eye[1], eye[5]);
  const vertical2 = dist(eye[2], eye[4]);
  const horizontal = dist(eye[0], eye[3]);
  return (vertical1 + vertical2) / (2.0 * horizontal);
}

async function detectBlink() {
  const displaySize = { width: video.width, height: video.height };
  faceapi.matchDimensions(canvas, displaySize);

  setInterval(async () => {
    const detections = await faceapi.detectSingleFace(video, new faceapi.TinyFaceDetectorOptions())
      .withFaceLandmarks();

    if (!detections || !detections.landmarks) return;

    const resized = faceapi.resizeResults(detections, displaySize);
    const landmarks = resized.landmarks;
    const leftEye = landmarks.getLeftEye();
    const rightEye = landmarks.getRightEye();

    const leftEAR = getEAR(leftEye);
    const rightEAR = getEAR(rightEye);
    const avgEAR = (leftEAR + rightEAR) / 2;

    const EAR_THRESHOLD = 0.2;

    if (avgEAR < EAR_THRESHOLD && !hasCaptured) {
      blinkCount++;
      console.log("Blink detected!");

      // Wait a bit before capturing to avoid blur
      setTimeout(capturePhoto, 200);
      hasCaptured = true;
    }
  }, 100);
}

function capturePhoto() {
  const ctx = canvas.getContext('2d');
  ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
  const dataURL = canvas.toDataURL('image/png');

  const img = document.createElement('img');
  img.src = dataURL;
  img.style.border = '1px solid green';
  photoContainer.innerHTML = '';
  photoContainer.appendChild(img);
}

startBtn.addEventListener('click', async () => {
  await setupCamera();
  await faceapi.nets.tinyFaceDetector.loadFromUri('./models');
  await faceapi.nets.faceLandmark68Net.loadFromUri('./models');
  detectBlink();
});
