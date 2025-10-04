<!DOCTYPE html>
<html>
<head>
    <title>Whisper Transcription Result</title>
</head>
<body>
    <h1>Transcription Result</h1>

    <h3>File: {{ $file }}</h3>

    @if($transcript)
        <h4>Transcript:</h4>
        <pre>{{ $transcript }}</pre>
    @else
        <p style="color:red;">No transcript generated.</p>
    @endif

    <hr>
    <h4>Debug Info</h4>
    <p><strong>Command:</strong> {{ $command }}</p>
    <pre>{{ implode("\n", $output) }}</pre>
</body>
</html>
