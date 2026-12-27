<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CoursePackage;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Centralized Bunny Stream video service.
 *
 * This service handles all video uploads and management in Bunny Stream, ensuring:
 * - Collection (folder) management by course with SEO-friendly names
 * - Automatic deletion of old videos when replacing
 * - Course collection cleanup when deleting courses
 * - Reusable methods for future video features (social, sharing, etc.)
 */
class BunnyStreamService
{
    protected $libraryId;

    protected $apiKey;

    protected $hostname;

    protected $baseUrl;

    public function __construct()
    {
        $this->libraryId = Setting::get('bunny_stream_library_id', env('BUNNY_STREAM_LIBRARY_ID'));
        $this->apiKey = Setting::get('bunny_stream_api_key', env('BUNNY_STREAM_API_KEY'));
        $this->hostname = Setting::get('bunny_stream_hostname', env('BUNNY_STREAM_HOSTNAME'));
        $this->baseUrl = 'https://video.bunnycdn.com/library/'.$this->libraryId;
    }

    // ========================================
    // COLLECTION (FOLDER) MANAGEMENT
    // ========================================

    /**
     * Generate a SEO-friendly collection name for a course.
     * Format: Curso-{slug-truncated}-ID_{course_id}
     */
    public function generateCollectionName(string $courseName, int $courseId): string
    {
        // Create a slug from the course name, truncate to 40 chars for readability
        $slug = Str::slug($courseName, '-');
        $slug = Str::limit($slug, 40, '');

        return "Curso-{$slug}-ID_{$courseId}";
    }

    /**
     * Create a new collection (folder) in Bunny Stream.
     *
     * @param  string  $name  Collection name
     * @return array|null Collection data with 'guid' or null on failure
     */
    public function createCollection(string $name): ?array
    {
        try {
            $response = Http::withHeaders([
                'AccessKey' => $this->apiKey,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl.'/collections', [
                'name' => $name,
            ]);

            if (! $response->successful()) {
                Log::error('Failed to create collection in Bunny Stream', [
                    'name' => $name,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            $data = $response->json();
            Log::info('Collection created in Bunny Stream', [
                'collection_id' => $data['guid'] ?? null,
                'name' => $name,
            ]);

            return $data;

        } catch (\Exception $e) {
            Log::error('Exception creating collection', ['error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Get collection details by ID.
     */
    public function getCollection(string $collectionId): ?array
    {
        try {
            $response = Http::withHeaders([
                'AccessKey' => $this->apiKey,
                'Accept' => 'application/json',
            ])->get($this->baseUrl.'/collections/'.$collectionId);

            if (! $response->successful()) {
                return null;
            }

            return $response->json();

        } catch (\Exception $e) {
            Log::error('Failed to get collection', [
                'collection_id' => $collectionId,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * List all videos in a collection.
     */
    public function listCollectionVideos(string $collectionId): ?array
    {
        try {
            $response = Http::withHeaders([
                'AccessKey' => $this->apiKey,
                'Accept' => 'application/json',
            ])->get($this->baseUrl.'/videos', [
                'collection' => $collectionId,
            ]);

            if (! $response->successful()) {
                return null;
            }

            return $response->json();

        } catch (\Exception $e) {
            Log::error('Failed to list collection videos', [
                'collection_id' => $collectionId,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Delete a collection and optionally all its videos.
     *
     * @param  bool  $deleteVideos  Whether to delete all videos in the collection first
     */
    public function deleteCollection(string $collectionId, bool $deleteVideos = true): bool
    {
        try {
            // First delete all videos in the collection if requested
            if ($deleteVideos) {
                $videos = $this->listCollectionVideos($collectionId);
                if ($videos && isset($videos['items'])) {
                    foreach ($videos['items'] as $video) {
                        $this->deleteVideo($video['guid']);
                    }
                }
            }

            // Then delete the collection
            $response = Http::withHeaders([
                'AccessKey' => $this->apiKey,
            ])->delete($this->baseUrl.'/collections/'.$collectionId);

            if ($response->successful()) {
                Log::info('Collection deleted from Bunny Stream', ['collection_id' => $collectionId]);

                return true;
            }

            Log::error('Failed to delete collection', [
                'collection_id' => $collectionId,
                'status' => $response->status(),
            ]);

            return false;

        } catch (\Exception $e) {
            Log::error('Exception deleting collection', [
                'collection_id' => $collectionId,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Get or create a collection for a course.
     * Checks if course already has a collection_id, otherwise creates one.
     *
     * @return string|null Collection ID
     */
    public function getOrCreateCourseCollection(Course $course): ?string
    {
        // If course already has a collection, return it
        if ($course->bunny_collection_id) {
            return $course->bunny_collection_id;
        }

        // Create new collection
        $collectionName = $this->generateCollectionName($course->title, $course->id);
        $collection = $this->createCollection($collectionName);

        if ($collection && isset($collection['guid'])) {
            // Save collection ID to course
            $course->bunny_collection_id = $collection['guid'];
            $course->save();

            return $collection['guid'];
        }

        return null;
    }

    /**
     * Get or create a collection for a course package.
     * Checks if package already has a collection_id, otherwise creates one.
     *
     * @return string|null Collection ID
     */
    public function getOrCreatePackageCollection(CoursePackage $package): ?string
    {
        // If package already has a collection, return it
        if ($package->bunny_collection_id) {
            return $package->bunny_collection_id;
        }

        // Create new collection
        $collectionName = $this->generateCollectionName('Paquete: '.$package->title, $package->id);
        $collection = $this->createCollection($collectionName);

        if ($collection && isset($collection['guid'])) {
            // Save collection ID to package
            $package->bunny_collection_id = $collection['guid'];
            $package->save();

            return $collection['guid'];
        }

        return null;
    }

    // ========================================
    // VIDEO MANAGEMENT
    // ========================================

    /**
     * Create a video object and get upload signature for TUS.
     * Optionally places video in a collection.
     *
     * @param  string  $title  Video title
     * @param  string|null  $collectionId  Optional collection to place video in
     */
    public function createVideo(string $title, ?string $collectionId = null): ?array
    {
        try {
            $payload = ['title' => $title];

            if ($collectionId) {
                $payload['collectionId'] = $collectionId;
            }

            $response = Http::withHeaders([
                'AccessKey' => $this->apiKey,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl.'/videos', $payload);

            if (! $response->successful()) {
                Log::error('Failed to create video for TUS', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            $data = $response->json();
            $videoId = $data['guid'];

            // Generate Authorization Signature for TUS
            // Format: libraryId + apiKey + expirationTime + videoId
            $expirationTime = time() + 3600; // 1 hour expiration
            $signature = hash('sha256', $this->libraryId.$this->apiKey.$expirationTime.$videoId);

            return [
                'video_id' => $videoId,
                'authorization_signature' => $signature,
                'expiration_time' => $expirationTime,
                'library_id' => $this->libraryId,
                'collection_id' => $collectionId,
            ];

        } catch (\Exception $e) {
            Log::error('Exception generating TUS signature', ['error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Create a video for a course lesson, using the course's collection.
     * Also handles deletion of old video if updating.
     *
     * @param  string  $title  Video title
     * @param  string|null  $oldVideoId  Previous video ID to delete (if replacing)
     */
    public function createVideoForLesson(Course $course, string $title, ?string $oldVideoId = null): ?array
    {
        // Delete old video if replacing
        if ($oldVideoId) {
            $this->deleteVideo($oldVideoId);
        }

        // Get or create course collection
        $collectionId = $this->getOrCreateCourseCollection($course);

        // Create new video in collection
        return $this->createVideo($title, $collectionId);
    }

    /**
     * Create a promo video for a course, using the course's collection.
     *
     * @param  string|null  $oldVideoId  Previous promo video ID to delete
     */
    public function createPromoVideoForCourse(Course $course, ?string $oldVideoId = null): ?array
    {
        // Delete old promo video if replacing
        if ($oldVideoId) {
            $this->deleteVideo($oldVideoId);
        }

        // Get or create course collection
        $collectionId = $this->getOrCreateCourseCollection($course);

        // Create new video with title indicating it's the promo
        $title = $course->title.' - Video Promocional';

        return $this->createVideo($title, $collectionId);
    }

    /**
     * Create a promo video for a course package, using the package's collection.
     *
     * @param  string|null  $oldVideoId  Previous promo video ID to delete
     */
    public function createPromoVideoForPackage(CoursePackage $package, ?string $oldVideoId = null): ?array
    {
        // Delete old promo video if replacing
        if ($oldVideoId) {
            $this->deleteVideo($oldVideoId);
        }

        // Get or create package collection
        $collectionId = $this->getOrCreatePackageCollection($package);

        // Create new video with title indicating it's the promo
        $title = $package->title.' - Video Promocional (Paquete)';

        return $this->createVideo($title, $collectionId);
    }

    /**
     * Create a promo video for a service.
     *
     * @param  string|null  $oldVideoId  Previous promo video ID to delete
     */
    public function createPromoVideoForService(Service $service, ?string $oldVideoId = null): ?array
    {
        // Delete old promo video if replacing
        if ($oldVideoId && str_contains((string) $service->promo_video_url, 'iframe.mediadelivery.net')) {
            $this->deleteVideo($oldVideoId);
        }

        $title = $service->title.' - Video Promocional';

        return $this->createVideo($title);
    }

    /**
     * Upload a video to Bunny Stream (full upload, not TUS).
     *
     * @param  string  $videoPath  Path to the video file
     * @param  string  $title  Video title
     * @param  string|null  $collectionId  Optional collection ID
     * @return array|null Video data or null on failure
     */
    public function uploadVideo($videoPath, $title, $collectionId = null)
    {
        try {
            $payload = ['title' => $title];
            if ($collectionId) {
                $payload['collectionId'] = $collectionId;
            }

            // Step 1: Create video object
            $createResponse = Http::withHeaders([
                'AccessKey' => $this->apiKey,
                'Accept' => 'application/json',
            ])->post($this->baseUrl.'/videos', $payload);

            if (! $createResponse->successful()) {
                Log::error('Failed to create video object in Bunny Stream', [
                    'status' => $createResponse->status(),
                    'body' => $createResponse->body(),
                ]);

                return null;
            }

            $videoData = $createResponse->json();
            $videoId = $videoData['guid'];

            Log::info('Video object created in Bunny Stream', [
                'video_id' => $videoId,
                'title' => $title,
            ]);

            // Step 2: Upload video file
            $uploadResponse = Http::withHeaders([
                'AccessKey' => $this->apiKey,
            ])->attach(
                'file',
                file_get_contents($videoPath),
                basename($videoPath)
            )->put($this->baseUrl.'/videos/'.$videoId);

            if (! $uploadResponse->successful()) {
                Log::error('Failed to upload video file to Bunny Stream', [
                    'video_id' => $videoId,
                    'status' => $uploadResponse->status(),
                    'body' => $uploadResponse->body(),
                ]);

                return null;
            }

            Log::info('Video uploaded successfully to Bunny Stream', [
                'video_id' => $videoId,
                'title' => $title,
            ]);

            return [
                'video_id' => $videoId,
                'title' => $title,
                'thumbnail_url' => "https://{$this->hostname}/{$videoId}/thumbnail.jpg",
                'embed_url' => "https://iframe.mediadelivery.net/embed/{$this->libraryId}/{$videoId}",
                'stream_url' => "https://{$this->hostname}/{$videoId}/playlist.m3u8",
            ];

        } catch (\Exception $e) {
            Log::error('Exception during Bunny Stream upload', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return null;
        }
    }

    /**
     * Get video information.
     *
     * @param  string  $videoId  Video GUID
     * @return array|null Video data or null on failure
     */
    public function getVideo($videoId)
    {
        try {
            $response = Http::withHeaders([
                'AccessKey' => $this->apiKey,
                'Accept' => 'application/json',
            ])->get($this->baseUrl.'/videos/'.$videoId);

            if (! $response->successful()) {
                return null;
            }

            return $response->json();

        } catch (\Exception $e) {
            Log::error('Failed to get video from Bunny Stream', [
                'video_id' => $videoId,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Delete a video from Bunny Stream.
     *
     * @param  string|null  $videoId  Video GUID
     * @return bool Success status
     */
    public function deleteVideo(?string $videoId): bool
    {
        if (! $videoId) {
            return false;
        }

        try {
            $response = Http::withHeaders([
                'AccessKey' => $this->apiKey,
            ])->delete($this->baseUrl.'/videos/'.$videoId);

            if ($response->successful()) {
                Log::info('Video deleted from Bunny Stream', ['video_id' => $videoId]);

                return true;
            }

            Log::error('Failed to delete video from Bunny Stream', [
                'video_id' => $videoId,
                'status' => $response->status(),
            ]);

            return false;

        } catch (\Exception $e) {
            Log::error('Exception during Bunny Stream video deletion', [
                'video_id' => $videoId,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Delete a course's entire collection and all videos.
     * Call this when deleting a course.
     */
    public function deleteCourseCollection(Course $course): bool
    {
        if (! $course->bunny_collection_id) {
            return true; // No collection to delete
        }

        return $this->deleteCollection($course->bunny_collection_id, true);
    }

    /**
     * Delete a package's entire collection and all videos.
     * Call this when deleting a package.
     */
    public function deletePackageCollection(CoursePackage $package): bool
    {
        if (! $package->bunny_collection_id) {
            return true; // No collection to delete
        }

        return $this->deleteCollection($package->bunny_collection_id, true);
    }

    // ========================================
    // URL HELPERS
    // ========================================

    /**
     * Get the embed URL for a video.
     */
    public function getEmbedUrl(string $videoId): string
    {
        return "https://iframe.mediadelivery.net/embed/{$this->libraryId}/{$videoId}";
    }

    /**
     * Get the thumbnail URL for a video.
     */
    public function getThumbnailUrl(string $videoId): string
    {
        return "https://{$this->hostname}/{$videoId}/thumbnail.jpg";
    }

    /**
     * Get the stream URL for a video.
     */
    public function getStreamUrl(string $videoId): string
    {
        return "https://{$this->hostname}/{$videoId}/playlist.m3u8";
    }

    /**
     * Get embed code for a video.
     *
     * @param  string  $videoId  Video GUID
     * @param  int  $width  Player width
     * @param  int  $height  Player height
     * @return string HTML embed code
     */
    public function getEmbedCode($videoId, $width = 640, $height = 360)
    {
        return sprintf(
            '<iframe src="https://iframe.mediadelivery.net/embed/%s/%s?autoplay=false&loop=false&muted=false&preload=true" loading="lazy" style="border: 0; position: absolute; top: 0; height: 100%%; width: 100%%;" allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture;" allowfullscreen="true"></iframe>',
            $this->libraryId,
            $videoId
        );
    }

    /**
     * Get the library ID.
     */
    public function getLibraryId(): string
    {
        return $this->libraryId;
    }

    /**
     * Check if Bunny Stream is configured.
     */
    public function isConfigured(): bool
    {
        return ! empty($this->libraryId) && ! empty($this->apiKey);
    }
}
