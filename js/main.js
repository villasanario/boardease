// js/main.js

const video = document.getElementById('video');
const instructions = document.getElementById('instructions');
const overlay = document.getElementById('overlay');
const imageDataInput = document.getElementById('imageData');
const uploadForm = document.getElementById('upload-form');

let verificationState = 'detect_face'; // States: detect_face, detect_blink, captured
const EYE_ASPECT_RATIO_THRESHOLD = 0.2; // Adjusted threshold for better accuracy with this model version
let blinkDetected = false;
let detectionInterval;

// --- 1. Load Models and Start Webcam ---

// Note: The path '/models' must be correct relative to your web server root
const MODEL_URL = '/camera-verification/models'; // Be explicit with the path

Promise.all([
    faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
    faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
    faceapi.nets.faceExpressionNet.loadFromUri(MODEL_URL) // Good to load for more robust landmark detection
]).then(startWebcam)
  .catch(err => {
      console.error(err);
      instructions.textContent = "Error loading models. Please check the model path and refresh.";
  });

async function startWebcam() {
    try {
        const stream = await navigator.mediaDevices.getUserMedia({ 
            video: true,
            audio: false 
        });
        video.srcObject = stream;
        instructions.textContent = "Please hold your ID below your face."; // First instruction
    } catch (err) {
        console.error("Camera access error:", err);
        instructions.textContent = "Could not access camera. Please grant permission and refresh.";
    }
}

// --- 2. Face Detection Logic ---

video.addEventListener('play', () => {
    const canvas = faceapi.createCanvasFromMedia(video);
    document.body.append(canvas); // Append canvas to body to be sure it's in the DOM

    const displaySize = { width: video.width, height: video.height };
    faceapi.matchDimensions(overlay, displaySize);

    let faceDetectedPreviously = false;

    detectionInterval = setInterval(async () => {
        const detections = await faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions())
                                     .withFaceLandmarks();
        
        const resizedDetections = faceapi.resizeResults(detections, displaySize);
        const context = overlay.getContext('2d');
        context.clearRect(0, 0, overlay.width, overlay.height);

        if (resizedDetections.length > 0) {
            // Give the user time to follow the first instruction
            if (!faceDetectedPreviously) {
                faceDetectedPreviously = true;
                setTimeout(() => {
                    if (verificationState === 'detect_face') {
                        instructions.textContent = "Great! Now, please blink your eyes.";
                        verificationState = 'detect_blink';
                    }
                }, 2000); // Wait 2 seconds before asking for a blink
            }
            
            if (verificationState === 'detect_blink' && !blinkDetected) {
                const landmarks = resizedDetections[0].landmarks;
                const leftEye = landmarks.getLeftEye();
                const rightEye = landmarks.getRightEye();

                const leftEAR = getEyeAspectRatio(leftEye);
                const rightEAR = getEyeAspectRatio(rightEye);
                
                if ((leftEAR + rightEAR) / 2.0 < EYE_ASPECT_RATIO_THRESHOLD) {
                    blinkDetected = true;
                    instructions.textContent = "Blink detected! Capturing...";
                    captureAndSend();
                }
            }
        } else {
            // Reset if face is lost
            faceDetectedPreviously = false;
            if(verificationState !== 'captured') {
                verificationState = 'detect_face';
                instructions.textContent = "Position your face inside the frame.";
            }
        }
    }, 200);
});

// --- 3. Blink Detection and Capture ---

function getEyeAspectRatio(eye) {
    const p2_p6 = faceapi.euclideanDistance([eye[1], eye[5]]);
    const p3_p5 = faceapi.euclideanDistance([eye[2], eye[4]]);
    const p1_p4 = faceapi.euclideanDistance([eye[0], eye[3]]);
    return (p2_p6 + p3_p5) / (2.0 * p1_p4);
}

function captureAndSend() {
    verificationState = 'captured';
    clearInterval(detectionInterval); // Stop detection

    const captureCanvas = document.createElement('canvas');
    captureCanvas.width = video.videoWidth;
    captureCanvas.height = video.videoHeight;
    captureCanvas.getContext('2d').drawImage(video, 0, 0);

    const imageDataURL = captureCanvas.toDataURL('image/jpeg');
    
    video.srcObject.getTracks().forEach(track => track.stop());
    
    imageDataInput.value = imageDataURL;
    uploadForm.submit();
}