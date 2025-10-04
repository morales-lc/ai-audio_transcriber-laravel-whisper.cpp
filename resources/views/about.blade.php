<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About – Whisper Transcriber</title>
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

        nav {
            background: #f0f0f0;
            text-align: center;
            padding: 10px 0;
        }

        nav a {
            margin: 0 15px;
            color: #007BFF;
            text-decoration: none;
            font-weight: 500;
        }

        nav a:hover {
            text-decoration: underline;
        }

        main {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            padding: 40px;
        }

        h1 {
            font-size: 26px;
            margin-bottom: 20px;
            text-align: center;
        }

        h2 {
            font-size: 20px;
            margin-top: 25px;
            color: #007BFF;
        }

        p {
            line-height: 1.6;
            margin: 15px 0;
            font-size: 15px;
            color: #333;
        }

        ul {
            margin: 10px 0 20px 25px;
            line-height: 1.6;
        }

        footer {
            text-align: center;
            font-size: 13px;
            color: #999;
            padding: 15px;
            margin-top: 40px;
        }
    </style>
</head>
<body>
<header>
    <h2>🎧 Whisper.cpp Audio Transcriber</h2>
</header>

<nav>
    <a href="{{ url('/') }}">Home</a>
    <a href="{{ url('/about') }}">About</a>
</nav>

<main>
    <h1>About Whisper Transcriber</h1>

    <p><strong>Whisper Transcriber</strong> is a speech-to-text web application powered by <strong>OpenAI’s Whisper</strong> model, an advanced neural network designed to convert spoken language into written text with high accuracy. This web app uses <strong>Whisper.cpp</strong>, a lightweight C++ implementation optimized for running on local systems or servers without heavy GPU requirements.</p>

    <h2>🔬 How Whisper Works</h2>
    <p>Whisper is a transformer-based neural network trained on a large dataset of multilingual and multitask supervised data collected from the web. It takes an audio waveform as input and outputs the corresponding text transcription.</p>
    <p>The process includes:</p>
    <ul>
        <li><strong>Audio preprocessing</strong> — the input audio is converted into log-Mel spectrograms.</li>
        <li><strong>Encoder</strong> — transforms the spectrogram into a high-level audio representation using transformer blocks.</li>
        <li><strong>Decoder</strong> — generates text tokens from the audio representation, one token at a time, similar to how GPT models predict words.</li>
    </ul>

    <h2>🧠 Model Details</h2>
    <ul>
        <li><strong>Model name:</strong> Whisper Base / Small / Medium / Large (depending on your system setup)</li>
        <li><strong>Architecture:</strong> Encoder–Decoder Transformer</li>
        <li><strong>Training data:</strong> ~680,000 hours of multilingual and multitask data from the internet</li>
        <li><strong>Capabilities:</strong> Speech recognition, translation, and language detection</li>
        <li><strong>Languages supported:</strong> 90+ languages</li>
    </ul>

    <h2>⚙️ About Whisper.cpp</h2>
    <p><strong>Whisper.cpp</strong> is a C++ port of OpenAI’s Whisper model by <a href="https://github.com/ggerganov/whisper.cpp" target="_blank">Georgi Gerganov</a>. It enables efficient local inference using quantized models, meaning you can transcribe audio quickly even on CPUs or low-end systems.</p>
    <ul>
        <li>Lightweight — no GPU required</li>
        <li>Cross-platform — runs on Windows, Linux, macOS</li>
        <li>Offline processing — no internet needed</li>
        <li>Integrates easily with Laravel via system calls or Python bridges</li>
    </ul>

    <h2>📊 Performance and Accuracy</h2>
    <p>Accuracy varies depending on audio quality, background noise, and speaker clarity. For clean speech, Whisper achieves near-human-level transcription accuracy and supports multiple accents and noisy environments.</p>

    <h2>🔒 Privacy and Security</h2>
    <p>All uploaded audio files are stored securely in <code>storage/app/private/uploads</code>. Transcriptions are processed locally — no external API calls are made. Users can download their transcription files and remove them as desired.</p>

    <p><em>“Whisper Transcriber” was created for research, educational, and practical transcription use cases.</em></p>
</main>

<footer>
    © {{ date('Y') }} Whisper Transcriber — Powered by Whisper.cpp + Laravel
</footer>
</body>
</html>
