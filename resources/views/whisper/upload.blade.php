<!DOCTYPE html>
<html>
<head>
    <title>Whisper Transcriber</title>
</head>
<body>
    <h1>Upload Audio for Transcription</h1>

    @if(session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif

    <form action="{{ route('whisper.transcribe') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label>Audio File (MP3 or WAV):</label>
        <input type="file" name="audio" required>
        <button type="submit">Transcribe</button>
    </form>
</body>
</html>
