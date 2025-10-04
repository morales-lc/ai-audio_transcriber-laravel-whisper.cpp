<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WhisperController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function transcribe(Request $request)
    {
        $request->validate([
            'audio' => 'required|mimes:mp3,wav|max:10240',
        ]);

        // ✅ Store uploaded file in storage/app/public/uploads
        $path = $request->file('audio')->store('uploads', 'public');
        $audioPath = storage_path('app/public/' . $path);

        // 🧾 Output .txt file will share the same base name
        $baseName = pathinfo($path, PATHINFO_FILENAME);
        $dirName  = pathinfo($path, PATHINFO_DIRNAME);
        $outputFileName = $baseName . '.txt';
        $outputPath = storage_path("app/public/{$dirName}/{$baseName}");

        $whisperExe = 'C:\whisper.cpp\bin\Release\whisper-cli.exe';
        $modelPath  = 'C:\whisper.cpp\models\ggml-small.en.bin';

        // 👇 Build the full whisper command
        $command = "\"$whisperExe\" -m \"$modelPath\" -f \"$audioPath\" --output-txt --output-file \"$outputPath\"";

        exec($command . " 2>&1", $output, $returnCode);

        if ($returnCode !== 0) {
            return back()->with('error', "Transcription failed. Check whisper path or file format.\n" . implode("\n", $output));
        }

        $fullOutputTxtPath = storage_path("app/public/{$dirName}/{$outputFileName}");

        // ✅ Read the transcription
        $transcription = file_exists($fullOutputTxtPath)
            ? file_get_contents($fullOutputTxtPath)
            : '';

        // ✅ Public URLs for viewing and download
        $audioUrl = asset('storage/' . $path);
        $downloadUrl = asset('storage/' . $dirName . '/' . $outputFileName);

        return view('index', [
            'transcription' => $transcription,
            'audioUrl' => $audioUrl,
            'downloadUrl' => $downloadUrl,
            'filename' => $outputFileName,
        ]);
    }

    // Optional: Serve downloads through Laravel
    public function download($filename)
    {
        $path = 'public/uploads/' . $filename;
        if (!Storage::exists($path)) {
            abort(404, 'File not found.');
        }
        return Storage::download($path);
    }
}
