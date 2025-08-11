<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Secure Face Challenge</title>
  <style>
    body {
      text-align: center;
      font-family: sans-serif;
    }
    video, canvas {
      display: block;
      margin: 10px auto;
      border: 2px solid #ccc;
      border-radius: 8px;
      max-width: 100%;
    }
    #message {
      font-size: 20px;
      margin: 15px;
    }
    #fallback {
      color: red;
      font-weight: bold;
      display: none;
      margin-top: 20px;
    }
    #capturedImage {
      margin-top: 20px;
      display: none;
      border: 2px solid #444;
      border-radius: 8px;
      max-width: 90%;
    }
  </style>
</head>
<body>
  <h2>Secure Face Challenge</h2>
  <video id="webcam" autoplay muted playsinline width="640" height="480"></video>
  <canvas id="canvas" width="640" height="480"></canvas>
  <div id="message">Loading model...</div>
  <div id="fallback">⚠️ Camera access not supported. Please open this page in Chrome or Safari.</div>
  <img id="capturedImage" alt="Captured during blink"/>

  <script src="https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/face_mesh.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js"></script>
  <script>
    const webcam = document.getElementById('webcam');
    const canvas = document.getElementById('canvas');
    const ctx = canvas.getContext('2d');
    const message = document.getElementById('message');
    const fallback = document.getElementById('fallback');
    const capturedImage = document.getElementById('capturedImage');

    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
      fallback.style.display = 'block';
      webcam.style.display = 'none';
      canvas.style.display = 'none';
      message.textContent = '';
      throw new Error("getUserMedia not supported");
    }

    const tasks = ['Turn Left', 'Turn Right', 'Blink', 'Smile'];
    let completed = {};
    let currentTask = null;
    let lastX = null;
    let lastBlink = Date.now();
    let taskCooldown = false;
    let restartTimeout = null;
    let blinkTimeout = null;
    let capturedBlinkImage = null;

    function drawArrow(direction) {
      ctx.font = '60px sans-serif';
      ctx.fillStyle = 'rgba(0, 0, 0, 0.5)';
      ctx.textAlign = 'center';
      const arrow = direction === 'Turn Left' ? '←' : direction === 'Turn Right' ? '→' : '';
      if (arrow) {
        ctx.fillText(arrow, canvas.width / 2, canvas.height / 2);
      }
    }

    function pickNextTask() {
      const remaining = tasks.filter(t => !completed[t]);
      if (remaining.length === 0) {
        message.textContent = "✅ Challenge Passed!";
        webcam.style.display = "none";
        canvas.style.display = "none";
        if (capturedBlinkImage) {
          capturedImage.src = capturedBlinkImage;
          capturedImage.style.display = 'block';
        }
        return;
      }
      taskCooldown = true;
      currentTask = remaining[Math.floor(Math.random() * remaining.length)];
      message.textContent = `🧠 Do: ${currentTask}`;

      if (currentTask === 'Blink') {
        clearTimeout(blinkTimeout);
        blinkTimeout = setTimeout(() => {
          if (!completed['Blink']) {
            message.textContent = '👀 Please blink!';
          }
        }, 15000); // 15s blink warning
      }

      setTimeout(() => {
        taskCooldown = false;
      }, 2000);
    }

    function restartChallenge(reason) {
      message.textContent = `❌ ${reason}. Restarting...`;
      completed = {};
      currentTask = null;
      lastX = null;
      taskCooldown = true;
      clearTimeout(restartTimeout);
      clearTimeout(blinkTimeout);
      capturedBlinkImage = null;
      capturedImage.style.display = 'none';
      restartTimeout = setTimeout(() => {
        taskCooldown = false;
        pickNextTask();
      }, 2000);
    }

    function captureImage() {
      const tempCanvas = document.createElement('canvas');
      tempCanvas.width = webcam.videoWidth;
      tempCanvas.height = webcam.videoHeight;
      const tempCtx = tempCanvas.getContext('2d');
      tempCtx.drawImage(webcam, 0, 0);
      return tempCanvas.toDataURL('image/png');
    }

    const faceMesh = new FaceMesh({
      locateFile: file => `https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/${file}`
    });

    faceMesh.setOptions({
      maxNumFaces: 1,
      refineLandmarks: true,
      minDetectionConfidence: 0.5,
      minTrackingConfidence: 0.5
    });

    faceMesh.onResults(results => {
      ctx.clearRect(0, 0, canvas.width, canvas.height);

      if (!results.multiFaceLandmarks.length || !currentTask || taskCooldown) return;
      const landmarks = results.multiFaceLandmarks[0];

      for (const point of landmarks) {
        ctx.beginPath();
        ctx.arc(point.x * canvas.width, point.y * canvas.height, 1.5, 0, 2 * Math.PI);
        ctx.fillStyle = "red";
        ctx.fill();
      }

      if (currentTask === 'Turn Left' || currentTask === 'Turn Right') {
        drawArrow(currentTask);
      }

      const nose = landmarks[1];
      const mouthTop = landmarks[13];
      const mouthBottom = landmarks[14];
      const leftEyeTop = landmarks[159];
      const leftEyeBottom = landmarks[145];
      const rightEyeTop = landmarks[386];
      const rightEyeBottom = landmarks[374];

      const dx = lastX !== null ? (nose.x * 1000 - lastX) : 0;
      lastX = nose.x * 1000;
      const leftEyeDist = Math.abs(leftEyeTop.y - leftEyeBottom.y);
      const rightEyeDist = Math.abs(rightEyeTop.y - rightEyeBottom.y);
      const mouthOpen = Math.abs(mouthBottom.y - mouthTop.y);

      const detected = {
        'Turn Left': dx < -25,
        'Turn Right': dx > 25,
        'Blink': (leftEyeDist < 0.015 && rightEyeDist < 0.015 && Date.now() - lastBlink > 1000),
        'Smile': mouthOpen > 0.03
      };

      if (detected[currentTask]) {
        if (currentTask === 'Blink') {
          lastBlink = Date.now();
          if (!capturedBlinkImage) {
            capturedBlinkImage = captureImage();
            uploadImage(capturedBlinkImage); // send to PHP
          }
        }

        completed[currentTask] = true;
        taskCooldown = true;
        clearTimeout(blinkTimeout);
        message.textContent = `✅ Detected: ${currentTask}`;
        setTimeout(pickNextTask, 2000);
        return;
      }

      for (let task of tasks) {
        if (task !== currentTask && detected[task]) {
          restartChallenge(`Wrong action. Expected ${currentTask}`);
          return;
        }
      }
    });

    const camera = new Camera(webcam, {
      onFrame: async () => {
        await faceMesh.send({ image: webcam });
      },
      width: 640,
      height: 480
    });

    function uploadImage(base64Image) {
  fetch('upload.php', {
    method: 'POST',
    body: JSON.stringify({ image: base64Image }),
    headers: {
      'Content-Type': 'application/json'
    }
  })
  .then(res => res.text())
  .then(response => console.log('✅ Upload Success:', response))
  .catch(error => console.error('❌ Upload Error:', error));
}


    camera.start();
    pickNextTask();
  </script>
</body>
</html>
