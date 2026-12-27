<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\BunnyStreamService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class TestStreamController extends Controller
{
    protected $bunnyStream;

    public function __construct(BunnyStreamService $bunnyStream)
    {
        $this->bunnyStream = $bunnyStream;
    }

    public function index()
    {
        return view('test-stream');
    }

    public function upload(Request $request)
    {
        Log::info('TestStreamController: Upload request started', [
            'all_files' => $request->allFiles(),
            'video_file' => $request->hasFile('video') ? $request->file('video')->getClientOriginalName() : 'none',
        ]);

        try {
            $allowedTypes = Setting::get('allowed_video_types', 'mp4,mov,avi,wmv,ts');
            // Convert simple extensions to mime types if necessary, or check logic.
            // Simplified approach: rely on mimetypes rule but constructed from extensions is hard.
            // Better: use 'mimes' rule which works with extensions.

            $request->validate([
                'video' => 'required|file|mimes:'.$allowedTypes.'|max:51200', // 50MB max for test
            ]);
        } catch (ValidationException $e) {
            Log::error('TestStreamController: Validation failed', ['errors' => $e->errors()]);
            throw $e;
        }

        $file = $request->file('video');
        $title = $request->input('title', 'Test Video '.now());

        try {
            // Store temp file to ensure it exists for the service
            // Fix for Windows: use getPathname() and manual put instead of storeAs()
            $path = 'temp/'.$file->getClientOriginalName();
            $contents = file_get_contents($file->getPathname());

            if ($contents === false) {
                throw new \Exception('Could not read temporary file');
            }

            Storage::disk('local')->put($path, $contents);
            $fullPath = storage_path('app/'.$path);

            $result = $this->bunnyStream->uploadVideo($fullPath, $title);

            // Clean up temp file
            @unlink($fullPath);

            if ($result) {
                return back()->with('success', 'Video uploaded successfully!')->with('video', $result);
            }

            return back()->with('error', 'Failed to upload video to Bunny Stream.');

        } catch (\Exception $e) {
            Log::error('Test upload failed', ['error' => $e->getMessage()]);

            return back()->with('error', 'Exception: '.$e->getMessage());
        }
    }

    /**
     * Create video entry and return TUS signature
     */
    public function create(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $title = $request->input('title');

        try {
            $data = $this->bunnyStream->createVideo($title);

            if ($data) {
                return response()->json($data);
            }

            return response()->json(['error' => 'Failed to create video'], 500);

        } catch (\Exception $e) {
            Log::error('TestStreamController: Create failed', ['error' => $e->getMessage()]);

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
