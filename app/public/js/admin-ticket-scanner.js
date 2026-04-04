(() => {
    const form        = document.querySelector('[data-ticket-scan-form]');
    const video       = document.querySelector('[data-scanner-video]');
    const status      = document.querySelector('[data-scanner-status]');
    const startButton = document.querySelector('[data-start-scanner]');
    const stopButton  = document.querySelector('[data-stop-scanner]');
    const input       = document.querySelector('[data-ticket-code-input]');

    if (!form || !video || !status || !startButton || !stopButton || !input) {
        return;
    }

    let stream       = null;
    let scanTimer    = null;
    let submitting   = false;
    const canvas     = document.createElement('canvas');
    const ctx        = canvas.getContext('2d');

    const setStatus = (msg) => { status.textContent = msg; };

    const setButtons = (running) => {
        startButton.disabled = running;
        stopButton.disabled  = !running;
    };

    const stopScanner = () => {
        if (scanTimer) { clearTimeout(scanTimer); scanTimer = null; }
        if (stream) { stream.getTracks().forEach(t => t.stop()); stream = null; }
        video.srcObject = null;
        setButtons(false);
    };

    const scanFrame = () => {
        if (submitting) return;

        if (video.readyState >= HTMLMediaElement.HAVE_CURRENT_DATA && video.videoWidth > 0) {
            canvas.width  = video.videoWidth;
            canvas.height = video.videoHeight;
            ctx.drawImage(video, 0, 0);

            const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
            const result    = jsQR(imageData.data, imageData.width, imageData.height, { inversionAttempts: 'attemptBoth' });

            if (result && result.data.trim() !== '') {
                input.value = result.data.trim();
                submitting  = true;
                setStatus('Ticket detected. Checking now…');
                form.requestSubmit();
                return;
            }
        }

        // Scan every 300ms to give the camera time to focus.
        scanTimer = setTimeout(scanFrame, 300);
    };

    const startScanner = async () => {
        if (!window.isSecureContext) {
            setStatus('Camera scanning requires HTTPS or localhost. Use the manual field below.');
            return;
        }

        try {
            stopScanner();
            stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: 'environment' }, width: { ideal: 1280 }, height: { ideal: 720 } },
                audio: false,
            });
            video.srcObject = stream;
            await video.play();
            setButtons(true);
            setStatus('Camera active. Hold the QR code steady in front of the camera.');
            scanTimer = setTimeout(scanFrame, 500); // small delay to let camera warm up
        } catch (_e) {
            stopScanner();
            setStatus('Camera could not be started. Use the manual ticket code field below.');
        }
    };

    form.addEventListener('submit', () => { submitting = true; });
    startButton.addEventListener('click', startScanner);
    stopButton.addEventListener('click', () => {
        stopScanner();
        setStatus('Camera stopped. You can still enter the ticket code manually.');
    });
    window.addEventListener('beforeunload', stopScanner);

    setButtons(false);
})();
