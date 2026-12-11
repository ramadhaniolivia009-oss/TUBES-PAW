<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pembayaran — Moods Station</title>
    <style>
        :root {
            --brand: #0a4f4a;
            --brand-dark: #073b37;
            --bg-outer: #3d3e3c;
            --surface: #ffffff;
            --surface-soft: #e9eceb;
            --surface-chip: #f2f3f2;
            --border: #dfe3e2;
            --text: #181a19;
            --muted: #6e7370;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg-outer);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: var(--text);
            display: flex;
            justify-content: center;
        }

        .phone-shell {
            width: 100%;
            max-width: 430px;
            min-height: 100vh;
            background: var(--surface);
            padding: 20px 18px 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.28);
        }

        .header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 22px;
        }

        .back-btn {
            text-decoration: none;
            color: var(--text);
            font-size: 20px;
            line-height: 1;
            padding: 4px 6px;
            border-radius: 8px;
        }

        .header-title {
            flex: 1;
            text-align: center;
            margin: 0;
            margin-right: 26px;
            font-size: 16px;
            font-weight: 700;
        }

        .upload-dropzone {
            position: relative;
            width: 100%;
            min-height: 176px;
            background: var(--surface-soft);
            border: 1.5px dashed #b9bfbd;
            border-radius: 12px;
            padding: 18px 16px;
            margin-bottom: 22px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .upload-dropzone:hover,
        .upload-dropzone.dragover {
            border-color: var(--brand);
            background: #e2e8e6;
        }

        .upload-dropzone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .upload-icon {
            width: 28px;
            height: 28px;
            margin-bottom: 8px;
            color: var(--text);
        }

        .upload-title {
            font-size: 13.5px;
            font-weight: 700;
            margin: 0 0 4px;
            color: var(--text);
        }

        .upload-hint {
            font-size: 11.5px;
            color: var(--muted);
            margin: 0;
        }

        .uploaded-preview {
            display: none;
            width: 100%;
            align-items: center;
            gap: 14px;
            text-align: left;
            position: relative;
        }

        .upload-dropzone.has-file .upload-empty {
            display: none;
        }

        .upload-dropzone.has-file .uploaded-preview {
            display: flex;
        }

        .receipt-thumb {
            width: 66px;
            height: 86px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #cfd5d3;
            background: #ffffff;
            flex-shrink: 0;
        }

        .receipt-meta {
            flex: 1;
            min-width: 0;
        }

        .receipt-filename {
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
            margin: 0 0 3px;
            word-break: break-all;
        }

        .receipt-status {
            font-size: 11.5px;
            color: var(--muted);
            margin: 0;
        }

        .preview-link {
            position: relative;
            z-index: 2;
            align-self: flex-start;
            color: var(--text);
            text-decoration: none;
            font-size: 15px;
            padding: 2px 4px;
        }

        .section-block {
            margin-bottom: 18px;
        }

        .section-title {
            font-size: 13.5px;
            font-weight: 700;
            margin: 0 0 10px;
            color: var(--text);
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .info-label {
            color: var(--muted);
        }

        .info-value-bold {
            font-weight: 700;
            color: var(--text);
        }

        .info-value-time {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 700;
            color: var(--text);
        }

        .divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 12px 0 16px;
        }

        .payment-box {
            background: var(--surface-chip);
            border-radius: 10px;
            padding: 9px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
        }

        .payment-number {
            font-size: 13.5px;
            font-weight: 500;
            color: #3a3e3c;
        }

        .helper-note {
            font-size: 11.5px;
            line-height: 1.45;
            color: var(--muted);
            margin: 0;
        }

        .mandiri-badge {
            width: 58px;
            height: 30px;
            flex-shrink: 0;
            display: block;
        }

        .submit-btn {
            display: block;
            width: 100%;
            text-align: center;
            text-decoration: none;
            background: var(--brand);
            color: #ffffff;
            border: none;
            border-radius: 999px;
            padding: 13px 18px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 16px;
        }

        .submit-btn:hover {
            background: var(--brand-dark);
        }

        .success-header {
            text-align: center;
            margin: 12px 0 20px;
        }

        .check-double {
            width: 56px;
            height: 40px;
            margin: 0 auto 14px;
            display: block;
        }

        .success-title {
            font-size: 18px;
            font-weight: 700;
            margin: 0 0 8px;
            color: var(--text);
        }

        .success-subtitle {
            font-size: 12.5px;
            line-height: 1.5;
            color: var(--muted);
            margin: 0 auto;
            max-width: 280px;
        }

        .summary-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px 14px;
            background: var(--surface);
        }

        .waiting-footer {
            text-align: center;
            font-size: 12px;
            color: var(--muted);
            margin-top: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .error-box {
            background: #fff3f2;
            border: 1px solid #f3c2be;
            color: #8f221b;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 12px;
            margin-bottom: 14px;
        }
    </style>
</head>
<body>
@php
    $totalAmount = isset($order) ? (int) ($order->total_amount ?? 41600) : (int) ($totalAmount ?? 41600);
    $estimatedTime = $estimatedTime ?? '10 - 15 menit';
    $paymentLabel = $paymentLabel ?? '**** **** **** 2143';
    $isSubmitted = !empty($proofSubmitted) || session('proof_uploaded', false);
    $uploadedFileName = $uploadedFileName ?? session('proof_filename', 'bukti_transfer.jpg');
    $uploadedFileUrl = $uploadedFileUrl ?? session('proof_url', '');
    $backUrl = isset($order) && \Illuminate\Support\Facades\Route::has('orders.show')
        ? route('orders.show', $order)
        : (\Illuminate\Support\Facades\Route::has('orders.index') ? route('orders.index') : url()->previous());
    $actionUrl = isset($order) && \Illuminate\Support\Facades\Route::has('orders.proof.store')
        ? route('orders.proof.store', $order)
        : '#';
    $statusUrl = isset($order) && \Illuminate\Support\Facades\Route::has('orders.status')
        ? route('orders.status', $order)
        : (\Illuminate\Support\Facades\Route::has('orders.show') && isset($order) ? route('orders.show', $order) : '#');
@endphp

<div class="phone-shell">
    @if ($isSubmitted)
        <div style="display: flex; flex-direction: column; justify-content: space-between; flex: 1;">
            <div>
                <div class="header">
                    <a href="{{ $backUrl }}" class="back-btn" aria-label="Kembali">&#8592;</a>
                    <h1 class="header-title">Bukti Pembayaran</h1>
                </div>

                <div class="success-header">
                    <svg class="check-double" viewBox="0 0 64 46" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M7 24L19 36L43 10" stroke="#0a4f4a" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M23 26L33 36L57 10" stroke="#0a4f4a" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <h2 class="success-title">Bukti Pembayaran Terkirim</h2>
                    <p class="success-subtitle">
                        Bukti pembayaran Anda sedang diverifikasi. Pesanan akan segera diproses.
                    </p>
                </div>

                <div class="summary-card">
                    <p class="section-title">Rincian Pembayaran</p>
                    <div class="info-row">
                        <span class="info-label">Total</span>
                        <span class="info-value-bold">Rp. {{ number_format($totalAmount, 0, ',', '.') }}</span>
                    </div>
                    <div class="info-row" style="margin-bottom: 0;">
                        <span class="info-label">Estimasi Waktu</span>
                        <span class="info-value-time">&#9201; {{ $estimatedTime }}</span>
                    </div>

                    <hr class="divider">

                    <p class="section-title">Metode Pembayaran</p>
                    <div class="payment-box" style="margin-bottom: 0;">
                        <svg class="mandiri-badge" viewBox="0 0 116 60" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Mandiri">
                            <rect width="116" height="60" rx="8" fill="#0d479a"/>
                            <path d="M29 19.5C34.5 11.5 43.5 11.5 50 18.5C56.5 25.5 64.5 25.5 71 17.5C75.5 12 81.5 11.5 87 15.5"
                                  fill="none" stroke="#f7b500" stroke-width="6.5" stroke-linecap="round"/>
                            <text x="58" y="47" text-anchor="middle" fill="#ffffff"
                                  font-family="Arial, Helvetica, sans-serif" font-size="19.5" font-weight="700" letter-spacing="-0.3">
                                mandiri
                            </text>
                        </svg>
                        <span class="payment-number">{{ $paymentLabel }}</span>
                    </div>
                </div>

                <div class="waiting-footer">
                    <span>&#9201;</span>
                    <span>Menunggu verifikasi kasir</span>
                </div>
            </div>

            <a href="{{ $statusUrl }}" class="submit-btn">Lihat Status</a>
        </div>
    @else
        <form action="{{ $actionUrl }}" method="POST" enctype="multipart/form-data" id="proof-form" style="display: flex; flex-direction: column; justify-content: space-between; flex: 1;">
            @csrf

            <div>
                <div class="header">
                    <a href="{{ $backUrl }}" class="back-btn" aria-label="Kembali">&#8592;</a>
                    <h1 class="header-title">Bukti Pembayaran</h1>
                </div>

                @if ($errors->any())
                    <div class="error-box">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <div class="upload-dropzone {{ $uploadedFileUrl ? 'has-file' : '' }}" id="upload-dropzone">
                    <input
                        type="file"
                        name="payment_proof"
                        id="payment_proof"
                        accept="image/jpeg,image/png,image/jpg"
                    >

                    <div class="upload-empty">
                        <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M17.5 19H7a4.5 4.5 0 0 1-.6-8.96A6 6 0 0 1 18.1 8.5 4 4 0 0 1 17.5 19Z"/>
                            <path d="M12 15V9"/>
                            <path d="m9.5 11.5 2.5-2.5 2.5 2.5"/>
                        </svg>
                        <p class="upload-title">Unggah Bukti Pembayaran</p>
                        <p class="upload-hint">Format JPG/PNG maks. 5 MB</p>
                    </div>

                    <div class="uploaded-preview" id="uploaded-preview">
                        <img
                            src="{{ $uploadedFileUrl }}"
                            alt="Preview Bukti Pembayaran"
                            class="receipt-thumb"
                            id="receipt-thumb"
                        >
                        <div class="receipt-meta">
                            <p class="receipt-filename" id="receipt-filename">{{ $uploadedFileName }}</p>
                            <p class="receipt-status">Format JPG/PNG Berhasil diunggah</p>
                        </div>
                        <a
                            href="{{ $uploadedFileUrl ?: '#' }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="preview-link"
                            id="preview-external-link"
                            title="Lihat bukti"
                        >&#8599;</a>
                    </div>
                </div>

                <div class="section-block">
                    <p class="section-title">Rincian Pembayaran</p>
                    <div class="info-row">
                        <span class="info-label">Total</span>
                        <span class="info-value-bold">Rp. {{ number_format($totalAmount, 0, ',', '.') }}</span>
                    </div>
                    <div class="info-row" style="margin-bottom: 0;">
                        <span class="info-label">Estimasi Waktu</span>
                        <span class="info-value-time">&#9201; {{ $estimatedTime }}</span>
                    </div>
                </div>

                <hr class="divider">

                <div class="section-block">
                    <p class="section-title">Metode Pembayaran</p>
                    <div class="payment-box">
                        <svg class="mandiri-badge" viewBox="0 0 116 60" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Mandiri">
                            <rect width="116" height="60" rx="8" fill="#0d479a"/>
                            <path d="M29 19.5C34.5 11.5 43.5 11.5 50 18.5C56.5 25.5 64.5 25.5 71 17.5C75.5 12 81.5 11.5 87 15.5"
                                  fill="none" stroke="#f7b500" stroke-width="6.5" stroke-linecap="round"/>
                            <text x="58" y="47" text-anchor="middle" fill="#ffffff"
                                  font-family="Arial, Helvetica, sans-serif" font-size="19.5" font-weight="700" letter-spacing="-0.3">
                                mandiri
                            </text>
                        </svg>
                        <span class="payment-number">{{ $paymentLabel }}</span>
                    </div>
                    <p class="helper-note">
                        Pastikan metode pembayaran yang dipilih sudah benar sebelum melanjutkan transaksi.
                    </p>
                </div>
            </div>

            <button type="submit" class="submit-btn">Kirim Bukti</button>
        </form>
    @endif
</div>

<script>
    (function () {
        const dropzone = document.getElementById('upload-dropzone');
        const fileInput = document.getElementById('payment_proof');
        const thumbImg = document.getElementById('receipt-thumb');
        const fileNameEl = document.getElementById('receipt-filename');
        const externalLink = document.getElementById('preview-external-link');
        const previewLinkEl = document.querySelector('.preview-link');

        if (!dropzone || !fileInput) return;

        function handleFileSelection(file) {
            if (!file) return;

            const maxBytes = 5 * 1024 * 1024;
            if (file.size > maxBytes) {
                alert('Ukuran file maksimal 5 MB.');
                fileInput.value = '';
                return;
            }

            const objectUrl = URL.createObjectURL(file);
            if (thumbImg) thumbImg.src = objectUrl;
            if (fileNameEl) fileNameEl.textContent = file.name;
            if (externalLink) externalLink.href = objectUrl;
            dropzone.classList.add('has-file');
        }

        fileInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                handleFileSelection(this.files[0]);
            }
        });

        ['dragenter', 'dragover'].forEach((evt) => {
            dropzone.addEventListener(evt, function (e) {
                e.preventDefault();
                dropzone.classList.add('dragover');
            });
        });

        ['dragleave', 'drop'].forEach((evt) => {
            dropzone.addEventListener(evt, function (e) {
                e.preventDefault();
                dropzone.classList.remove('dragover');
            });
        });

        dropzone.addEventListener('drop', function (e) {
            const droppedFiles = e.dataTransfer?.files;
            if (droppedFiles && droppedFiles[0]) {
                fileInput.files = droppedFiles;
                handleFileSelection(droppedFiles[0]);
            }
        });

        previewLinkEl?.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    })();
</script>
</body>
</html>