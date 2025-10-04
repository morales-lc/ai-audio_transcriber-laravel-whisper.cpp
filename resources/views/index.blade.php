<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Whisper Transcriber</title>
    <style>
        body {
            font-family: 'Inter', Arial, sans-serif;
            background: #f7f9fb;
            color: #222;
            margin: 0;
            padding: 0;
        }

        header {
            background: #007BFF;
            color: #fff;
            padding: 20px 0;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        main {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding: 40px 20px;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            max-width: 600px;
            width: 100%;
            padding: 30px;
            text-align: center;
        }

        h1 {
            font-size: 26px;
            margin-bottom: 10px;
        }

        p.subtitle {
            color: #666;
            font-size: 14px;
            margin-bottom: 25px;
        }

        input[type="file"] {
            display: block;
            margin: 0 auto 20px auto;
            border: 2px dashed #ccc;
            padding: 30px;
            width: 100%;
            max-width: 400px;
            border-radius: 10px;
            background: #fafafa;
            cursor: pointer;
            transition: all 0.3s;
        }

        input[type="file"]:hover {
            border-color: #007BFF;
            background: #f0f8ff;
        }

        button {
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #0056b3;
        }

        textarea {
            width: 100%;
            height: 200px;
            margin-top: 20px;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-family: monospace;
            font-size: 15px;
            background: #fafafa;
            resize: none;
        }

        .btn-download {
            display: inline-block;
            margin-top: 10px;
            background: #28a745;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.3s;
        }

        .btn-download:hover {
            background: #1e7e34;
        }

        .error {
            color: red;
            margin-bottom: 15px;
        }

        /* Loading overlay */
        #loadingOverlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(255,255,255,0.9);
            z-index: 9999;
            display: none;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .spinner {
            border: 6px solid #f3f3f3;
            border-top: 6px solid #007BFF;
            border-radius: 50%;
            width: 70px;
            height: 70px;
            animation: spin 1.2s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading-text {
            font-size: 18px;
            color: #333;
            margin-top: 20px;
        }

        footer {
            text-align: center;
            font-size: 13px;
            color: #999;
            padding: 15px;
        }
    </style>
</head>
<body>
<header>
    <h2>🎧 Audio Transcriber</h2>
    <nav style="margin-top:10px;">
    <a href="{{ url('/') }}" style="color:white; text-decoration:none; margin-right:15px;">Home</a>
    <a href="{{ url('/about') }}" style="color:white; text-decoration:none;">About</a>
</nav>
</header>

<main>
    <div class="card">
        <h1>Upload Audio File</h1>
        <p class="subtitle">Supported formats: <strong>MP3, WAV</strong> — Max size: <strong>10 MB</strong></p>

        @if (session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif

        <form id="transcribeForm" method="POST" action="{{ route('whisper.transcribe') }}" enctype="multipart/form-data">
            @csrf
            <input type="file" name="audio" accept=".mp3,.wav" required>
            <button type="submit">Transcribe</button>
        </form>

        @isset($transcription)
            <h3 style="margin-top:30px;">📝 Transcription Result</h3>
            <textarea readonly>{{ $transcription }}</textarea>
            <a class="btn-download" href="{{ $downloadUrl }}" download="{{ $filename }}">⬇️ Download Transcript</a>
        @endisset
    </div>
</main>

<!-- Loading overlay -->
<div id="loadingOverlay">
    <div class="spinner"></div>
    <div class="loading-text">Processing your audio... Please wait 🎤</div>
</div>

<footer>
    Powered by <strong>Whisper.cpp</strong> + <strong>Laravel</strong>
</footer>

<script>
    const form = document.getElementById('transcribeForm');
    const overlay = document.getElementById('loadingOverlay');
    form.addEventListener('submit', () => {
        overlay.style.display = 'flex';
    });
</script>
</body>
</html>
