(() => {
    const form = document.querySelector('[data-ticket-scan-form]');
    const video = document.querySelector('[data-scanner-video]');
    const status = document.querySelector('[data-scanner-status]');
    const startButton = document.querySelector('[data-start-scanner]');
    const stopButton = document.querySelector('[data-stop-scanner]');
    const input = document.querySelector('[data-ticket-code-input]');

    if (!form || !video || !status || !startButton || !stopButton || !input) {
        return;
    }

    let stream = null;
    let detector = null;
    let frameRequest = 0;
    let submitting = false;

    // This updates the visible scanner status message for staff users.
    const setStatus = (message) => {
        status.textContent = message;
    };

    // This updates the camera action buttons so only the valid action stays enabled.
    const setButtons = (cameraRunning) => {
        startButton.disabled = cameraRunning;
        stopButton.disabled = !cameraRunning;
    };

    // This stops the live camera stream and clears any pending scan loop.
    const stopScanner = () => {
        if (frameRequest !== 0) {
            window.cancelAnimationFrame(frameRequest);
            frameRequest = 0;
        }

        if (stream !== null) {
            stream.getTracks().forEach((track) => track.stop());
            stream = null;
        }

        video.srcObject = null;
        detector = null;
        setButtons(false);
    };

    // This submits the detected ticket code through the existing staff scan form.
    const submitDetectedCode = (code) => {
        input.value = code;
        submitting = true;
        setStatus('Ticket detected. Checking the ticket now.');
        form.requestSubmit();
    };

    // This scans the live video feed frame by frame with the browser QR detector.
    const scanFrame = async () => {
        if (detector === null || video.readyState < HTMLMediaElement.HAVE_CURRENT_DATA || submitting) {
            frameRequest = window.requestAnimationFrame(scanFrame);
            return;
        }

        try {
            const barcodes = await detector.detect(video);
            const value = barcodes[0]?.rawValue?.trim() ?? '';

            if (value !== '') {
                submitDetectedCode(value);
                return;
            }
        } catch (_error) {
            setStatus('Camera started. If the QR code is not detected, use the manual ticket code field.');
        }

        frameRequest = window.requestAnimationFrame(scanFrame);
    };

    // This requests camera access and starts the QR scan loop when the browser supports it.
    const startScanner = async () => {
        if (!('BarcodeDetector' in window)) {
            setStatus('This browser does not support built-in QR scanning. Use the manual ticket code field.');
            return;
        }

        if (!window.isSecureContext) {
            setStatus('Camera scanning needs HTTPS or localhost. Use the manual ticket code field on this page.');
            return;
        }

        try {
            stopScanner();
            detector = new window.BarcodeDetector({ formats: ['qr_code'] });
            stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: { ideal: 'environment' },
                },
                audio: false,
            });

            video.srcObject = stream;
            await video.play();
            setButtons(true);
            setStatus('Camera active. Hold the ticket QR code steady in front of the camera.');
            frameRequest = window.requestAnimationFrame(scanFrame);
        } catch (_error) {
            stopScanner();
            setStatus('The camera could not be started. Use the manual ticket code field instead.');
        }
    };

    // This keeps manual form submission and camera submission from competing.
    const handleSubmit = () => {
        submitting = true;
    };

    form.addEventListener('submit', handleSubmit);
    startButton.addEventListener('click', startScanner);
    stopButton.addEventListener('click', () => {
        stopScanner();
        setStatus('Camera scanner stopped. You can still enter the ticket code manually.');
    });
    window.addEventListener('beforeunload', stopScanner);

    setButtons(false);
})();
