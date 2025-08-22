@extends('layout.admin')
@section('content')
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Create Pertanyaan FAQ</title>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
                background: white;
                min-height: 100vh;
                padding: 20px;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .container {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                border-radius: 24px;
                padding: 40px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
                width: 100%;
                max-width: 700px;
                border: 1px solid rgba(255, 255, 255, 0.2);
            }

            .form-header {
                text-align: center;
                margin-bottom: 40px;
            }

            .form-header h3 {
                color: #2d3748;
                font-size: 32px;
                font-weight: 700;
                margin-bottom: 8px;
                background: black;
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .form-header p {
                color: #718096;
                font-size: 16px;
                font-weight: 400;
            }

            .form-group {
                margin-bottom: 28px;
                position: relative;
            }

            .form-group label {
                display: block;
                margin-bottom: 8px;
                color: #2d3748;
                font-weight: 600;
                font-size: 15px;
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .form-group label i {
                color: black;
                font-size: 16px;
            }

            .form-control {
                width: 100%;
                padding: 16px 20px;
                border: 2px solid #e2e8f0;
                border-radius: 12px;
                font-size: 16px;
                transition: all 0.3s ease;
                background: #ffffff;
                color: #2d3748;
                outline: none;
            }

            .form-control:focus {
                border-color: #667eea;
                box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
                transform: translateY(-2px);
            }

            .form-control:disabled {
                background: #f7fafc;
                color: #a0aec0;
                cursor: not-allowed;
            }

            select.form-control {
                cursor: pointer;
                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
                background-position: right 16px center;
                background-repeat: no-repeat;
                background-size: 20px;
                padding-right: 50px;
                appearance: none;
            }

            textarea.form-control {
                min-height: 120px;
                resize: vertical;
                font-family: inherit;
                line-height: 1.5;
            }

            .form-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 20px;
            }

            .btn-submit {
                width: 100%;
                padding: 18px 24px;
                background: #667eea;
                color: white;
                border: none;
                border-radius: 12px;
                font-size: 18px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                margin-top: 20px;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 12px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .btn-submit:hover {
                transform: translateY(-3px);
                box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
            }

            .btn-submit:active {
                transform: translateY(-1px);
            }

            .required {
                color: #e53e3e;
                font-size: 14px;
            }

            .form-group.has-icon {
                position: relative;
            }

            .form-group.has-icon .form-control {
                padding-left: 50px;
            }

            .form-group.has-icon .input-icon {
                position: absolute;
                left: 18px;
                top: 50%;
                transform: translateY(-50%);
                color: #a0aec0;
                font-size: 16px;
                pointer-events: none;
                z-index: 10;
            }

            .animated-bg {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
                transform: translateX(-100%);
                transition: transform 0.6s;
            }

            .form-control:focus+.animated-bg {
                transform: translateX(100%);
            }

            @media (max-width: 768px) {
                .container {
                    padding: 24px;
                    margin: 10px;
                }

                .form-header h3 {
                    font-size: 24px;
                }

                .form-row {
                    grid-template-columns: 1fr;
                    gap: 16px;
                }

                .btn-submit {
                    font-size: 16px;
                    padding: 16px 20px;
                }
            }

            /* Loading animation */
            .loading {
                position: relative;
                overflow: hidden;
            }

            .loading::after {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
                animation: loading 1.5s infinite;
            }

            @keyframes loading {
                0% {
                    left: -100%;
                }

                100% {
                    left: 100%;
                }
            }
        </style>
    </head>

    <body>
        <div class="container">
            <div class="form-header">
                <h3><i class="fas fa-question-circle"></i> Create Pertanyaan FAQ</h3>
                <p>Buat pertanyaan dan jawaban untuk layanan Anda</p>
            </div>

            <form action="{{ route('faq.store') }}" method="POST" id="faqForm">
                @csrf

                <!-- Pilih Layanan -->
                <div class="form-group">
                    <label for="layanan_id">
                        <i class="fas fa-cog"></i>
                        Pilih Layanan <span class="required">*</span>
                    </label>
                    <select name="layanan_id" id="layanan_id" class="form-control" required>
                        <option value="">--Pilih Layanan--</option>
                        @foreach ($layanan as $l)
                            <option value="{{ $l->id }}" data-bidang-id="{{ $l->bidang->id }}"
                                data-bidang-nama="{{ $l->bidang->nama_bidang }}">
                                {{ $l->nama_layanan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Bidang otomatis -->
                <div class="form-group">
                    <label for="bidang_nama">
                        <i class="fas fa-building"></i>
                        Bidang
                    </label>
                    <input type="text" id="bidang_nama" class="form-control" disabled
                        placeholder="Bidang akan terisi otomatis">
                    <input type="hidden" name="bidang_id" id="bidang_id">
                </div>

                <!-- Pertanyaan -->
                <div class="form-group">
                    <label for="question">
                        <i class="fas fa-question"></i>
                        Pertanyaan <span class="required">*</span>
                    </label>
                    <textarea name="question" id="question" class="form-control"
                        placeholder="Masukkan pertanyaan yang sering ditanyakan..." required></textarea>
                </div>

                <!-- Jawaban -->
                <div class="form-group">
                    <label for="answer">
                        <i class="fas fa-reply"></i>
                        Jawaban <span class="required">*</span>
                    </label>
                    <textarea name="answer" id="answer" class="form-control"
                        placeholder="Masukkan jawaban yang lengkap dan informatif..." required></textarea>
                </div>

                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="fas fa-paper-plane"></i>
                    Submit Pertanyaan
                </button>
            </form>
        </div>

        <script>
            const layananSelect = document.getElementById('layanan_id');
            const bidangNamaInput = document.getElementById('bidang_nama');
            const bidangIdInput = document.getElementById('bidang_id');
            const submitBtn = document.getElementById('submitBtn');
            const form = document.getElementById('faqForm');

            layananSelect.addEventListener('change', function () {
                const selectedOption = this.options[this.selectedIndex];
                const bidangId = selectedOption.getAttribute('data-bidang-id');
                const bidangNama = selectedOption.getAttribute('data-bidang-nama');

                if (bidangId && bidangNama) {
                    bidangIdInput.value = bidangId;
                    bidangNamaInput.value = bidangNama;

                    // Add loading animation
                    bidangNamaInput.classList.add('loading');
                    setTimeout(() => {
                        bidangNamaInput.classList.remove('loading');
                    }, 600);
                } else {
                    bidangIdInput.value = '';
                    bidangNamaInput.value = '';
                }
            });

            // Form submission with loading state
            form.addEventListener('submit', function (e) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
                submitBtn.disabled = true;
            });

            // Auto-resize textareas
            document.querySelectorAll('textarea').forEach(textarea => {
                textarea.addEventListener('input', function () {
                    this.style.height = 'auto';
                    this.style.height = (this.scrollHeight) + 'px';
                });
            });

            // Add focus animation to form controls
            document.querySelectorAll('.form-control').forEach(control => {
                control.addEventListener('focus', function () {
                    this.parentElement.style.transform = 'scale(1.02)';
                });

                control.addEventListener('blur', function () {
                    this.parentElement.style.transform = 'scale(1)';
                });
            });
        </script>
    </body>

    </html>
@endsection