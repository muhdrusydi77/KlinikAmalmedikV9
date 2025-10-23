<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class WhatsAppController extends Controller
{
    public function sendBulkMessages(Request $request)
    {
        // Validate incoming request
        $request->validate([
            'numbers' => 'required|array',
            'numbers.*' => 'required|string',
            'message' => 'required|string',
        ]);

        $numbers = implode(',', $request->input('numbers'));  // Convert numbers array to a comma-separated string
        $message = $request->input('message');

        // Path to the Python script (adjust the path based on your project structure)
        $pythonScriptPath = base_path('scripts/send_whatsapp.py');

        // Prepare the command to run the Python script
        $command = "python3 {$pythonScriptPath} {$numbers} '{$message}'";

        // Run the Python script
        try {
            $process = new Process($command);
            $process->run();

            // Check for any errors
            if (!$process->isSuccessful()) {
                throw new ProcessFailedException($process);
            }

            return response()->json(['status' => 'success', 'message' => 'Messages sent successfully']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
