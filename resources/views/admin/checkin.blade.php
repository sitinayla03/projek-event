@extends('layouts.app')
@section('title', 'Check-in '.$event->name)
@section('content')
<div class="flex flex-wrap justify-between items-start gap-3 mb-4">
    <div><h1 class="text-2xl font-bold">Check-in: {{ $event->name }}</h1><p class="text-sm text-slate-500">{{ $event->event_code }}</p></div>
    <div class="bg-white rounded-xl shadow px-5 py-3 text-center"><p class="text-xs text-slate-500">Hadir / Terdaftar</p>
        <p class="text-2xl font-bold text-emerald-600"><span id="attended">{{ $event->attended_count }}</span> / <span id="registered">{{ $event->registered_count }}</span></p></div>
</div>
<div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow p-4 space-y-3">
        <div class="flex gap-2">
            <button id="btn-checkin" onclick="setMode('checkin')" class="flex-1 py-2 rounded-lg bg-indigo-600 text-white">Check-in</button>
            <button id="btn-checkout" onclick="setMode('checkout')" class="flex-1 py-2 rounded-lg bg-slate-200">Check-out</button>
        </div>

        <div class="flex flex-wrap gap-2">
            <button id="btn-start" onclick="startScanner()" class="flex-1 min-w-28 bg-emerald-600 text-white rounded-lg px-3 py-2 text-sm">📷 Mulai Kamera</button>
            <button id="btn-stop" onclick="stopScanner()" class="flex-1 min-w-28 bg-slate-200 rounded-lg px-3 py-2 text-sm" disabled>⏹ Hentikan</button>
            <button id="btn-switch" onclick="switchCamera()" class="bg-slate-200 rounded-lg px-3 py-2 text-sm" disabled title="Ganti kamera depan/belakang">🔄 Ganti</button>
        </div>

        <div id="reader" class="w-full min-h-64 overflow-hidden rounded-lg bg-slate-900"></div>
        <p id="camera-status" class="text-xs text-slate-500" aria-live="polite">Kamera belum aktif.</p>
        <p class="text-xs text-slate-400">Arahkan kamera ke QR Code pada tiket peserta. Kamera membutuhkan HTTPS atau localhost. Bisa juga input kode manual:</p>

        <form onsubmit="event.preventDefault(); send(document.getElementById('manual').value); this.reset();" class="flex gap-2">
            <input id="manual" placeholder="TKT-XXXXXXXXXX" class="flex-1 border rounded-lg px-3 py-2 font-mono">
            <button class="bg-slate-800 text-white px-4 rounded-lg">Kirim</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow p-4">
        <div id="result" class="p-4 rounded-lg bg-slate-100 text-slate-500 text-center mb-3" aria-live="polite">Menunggu scan…</div>
        <ul id="history" class="text-sm space-y-1 max-h-72 overflow-auto"></ul>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
let mode = 'checkin';
let scanner = null;
let isScanning = false;
let cameraIds = [];
let currentCameraId = null;
let requestInFlight = false;
let pendingCode = '';
let lastCode = '';
let lastCodeAt = 0;
let audioContext = null;
let resultTimer = null;
const NOTIFICATION_DURATION = 5000;

const scanUrl = @json(route('admin.checkin.scan', $event));
const csrfToken = document.querySelector('meta[name=csrf-token]').content;

function setMode(nextMode) {
    mode = nextMode;
    document.getElementById('btn-checkin').className = 'flex-1 py-2 rounded-lg ' + (mode === 'checkin' ? 'bg-indigo-600 text-white' : 'bg-slate-200');
    document.getElementById('btn-checkout').className = 'flex-1 py-2 rounded-lg ' + (mode === 'checkout' ? 'bg-indigo-600 text-white' : 'bg-slate-200');
}

function setCameraStatus(message, classes = 'text-slate-500') {
    const status = document.getElementById('camera-status');
    status.textContent = message;
    status.className = 'text-xs ' + classes;
}

function syncScannerButtons() {
    document.getElementById('btn-start').disabled = isScanning;
    document.getElementById('btn-stop').disabled = !isScanning;
    document.getElementById('btn-switch').disabled = !isScanning || cameraIds.length < 2;
}

function ensureAudioContext() {
    try {
        audioContext ||= new (window.AudioContext || window.webkitAudioContext)();
        if (audioContext.state === 'suspended') audioContext.resume();
    } catch (e) {
        // Audio feedback tidak wajib; abaikan jika browser memblokir.
    }
}

function feedback(ok) {
    if (navigator.vibrate) navigator.vibrate(ok ? 100 : [80, 50, 80]);
    try {
        ensureAudioContext();
        const oscillator = audioContext.createOscillator();
        const gain = audioContext.createGain();
        oscillator.type = 'sine';
        oscillator.frequency.value = ok ? 880 : 220;
        gain.gain.setValueAtTime(0.08, audioContext.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.0001, audioContext.currentTime + 0.18);
        oscillator.connect(gain);
        gain.connect(audioContext.destination);
        oscillator.start();
        oscillator.stop(audioContext.currentTime + 0.2);
    } catch (e) {
        // Abaikan kegagalan audio.
    }
}

function scanBox(viewfinderWidth, viewfinderHeight) {
    const size = Math.floor(Math.min(viewfinderWidth, viewfinderHeight) * 0.72);
    return { width: size, height: size };
}

async function loadCameras() {
    try {
        const cameras = await Html5Qrcode.getCameras();
        cameraIds = cameras.map(camera => camera.id);
        if (!currentCameraId && cameras.length) currentCameraId = cameras[0].id;
    } catch (e) {
        cameraIds = [];
    }
    syncScannerButtons();
}

async function startScanner() {
    if (isScanning) return;
    if (typeof Html5Qrcode === 'undefined') {
        setCameraStatus('Library scanner gagal dimuat. Periksa koneksi internet atau gunakan input manual.', 'text-red-600');
        return;
    }

    ensureAudioContext();
    setCameraStatus('Meminta akses kamera…', 'text-amber-600');

    try {
        scanner ||= new Html5Qrcode('reader', { verbose: false });
        const cameraConfig = currentCameraId ? { deviceId: { exact: currentCameraId } } : { facingMode: 'environment' };

        await scanner.start(
            cameraConfig,
            { fps: 10, qrbox: scanBox, aspectRatio: 1.0 },
            decodedText => send(decodedText),
            () => {},
        );

        isScanning = true;
        setCameraStatus('Kamera aktif. Arahkan ke QR Code tiket.', 'text-emerald-600');
        syncScannerButtons();
        await loadCameras();
    } catch (error) {
        isScanning = false;
        syncScannerButtons();
        try {
            if (scanner) await scanner.clear();
        } catch (e) {
            // Abaikan kegagalan pembersihan scanner setelah error.
        }
        const message = String(error?.message || error || '');
        if (/permission|notallowed/i.test(message)) {
            setCameraStatus('Izin kamera ditolak. Izinkan akses kamera di browser lalu coba lagi.', 'text-red-600');
        } else if (/notfound|devices/i.test(message)) {
            setCameraStatus('Kamera tidak ditemukan. Gunakan input kode manual.', 'text-red-600');
        } else {
            setCameraStatus('Kamera tidak tersedia. Gunakan HTTPS/localhost dan input manual bila perlu.', 'text-red-600');
        }
    }
}

async function stopScanner() {
    if (!isScanning || !scanner) return;
    try {
        await scanner.stop();
        await scanner.clear();
    } catch (e) {
        // Kamera mungkin sudah berhenti; tetap perbarui status di bawah.
    }
    isScanning = false;
    setCameraStatus('Kamera dihentikan. Klik "Mulai Kamera" untuk memindai lagi.', 'text-slate-500');
    syncScannerButtons();
}

async function switchCamera() {
    if (cameraIds.length < 2) return;
    const currentIndex = cameraIds.indexOf(currentCameraId);
    currentCameraId = cameraIds[(currentIndex + 1) % cameraIds.length];
    if (isScanning) {
        await stopScanner();
        await startScanner();
    }
}

async function send(code) {
    code = (code || '').trim();
    if (!code) return;
    if (requestInFlight) {
        pendingCode = code;
        return;
    }

    const now = Date.now();
    // Abaikan QR yang sama selama 4 detik agar tidak terkirim berulang kali.
    if (code === lastCode && now - lastCodeAt < 4000) return;
    lastCode = code;
    lastCodeAt = now;
    requestInFlight = true;

    let data;
    try {
        const response = await fetch(scanUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ code, mode }),
        });
        data = await response.json();
        if (data.attended !== undefined) {
            document.getElementById('attended').textContent = data.attended;
            document.getElementById('registered').textContent = data.registered;
        }
    } catch (e) {
        data = { ok: false, message: 'Gagal menghubungi server.' };
    } finally {
        requestInFlight = false;
    }

    const box = document.getElementById('result');
    box.className = 'p-4 rounded-lg text-center mb-3 font-medium ' + (data.ok ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800');
    box.textContent = data.message + (data.who ? ' — ' + data.who : '');

    clearTimeout(resultTimer);
    resultTimer = setTimeout(() => {
        box.className = 'p-4 rounded-lg bg-slate-100 text-slate-500 text-center mb-3';
        box.textContent = 'Menunggu scan…';
    }, NOTIFICATION_DURATION);

    const item = document.createElement('li');
    item.className = 'border-b pb-1';
    item.textContent = new Date().toLocaleTimeString() + ' · ' + (data.ok ? '✔ ' : '✖ ') + data.message + (data.who ? ' · ' + data.who : '');
    const history = document.getElementById('history');
    history.prepend(item);
    while (history.children.length > 25) history.lastElementChild.remove();

    feedback(Boolean(data.ok));

    if (pendingCode) {
        const nextCode = pendingCode;
        pendingCode = '';
        send(nextCode);
    }
}

syncScannerButtons();
startScanner();
</script>
@endpush
