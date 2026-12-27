<?php

namespace App\Console\Commands;

use App\Models\Course;
use Illuminate\Console\Command;

class SyncCourseStudentsCount extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'courses:sync-students-count';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sincroniza el contador de estudiantes en cursos con la tabla course_user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Sincronizando contadores de estudiantes...');

        $courses = Course::withCount('enrolledStudents')->get();
        $updated = 0;

        foreach ($courses as $course) {
            $actualCount = $course->enrolled_students_count;

            if ($course->students_count !== $actualCount) {
                $course->update(['students_count' => $actualCount]);
                $this->line("Curso #{$course->id} '{$course->title}': {$course->students_count} -> {$actualCount}");
                $updated++;
            }
        }

        $this->info("¡Completado! Se actualizaron {$updated} cursos.");

        return Command::SUCCESS;
    }
}
