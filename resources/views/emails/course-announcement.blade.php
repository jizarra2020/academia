<x-mail::message>
# {{ $announcementTitle }}

Hola **{{ $studentName }}**,

El instructor **{{ $instructorName }}** ha publicado un nuevo anuncio en el curso **{{ $courseName }}**:

---

{!! nl2br(e($announcementContent)) !!}

---

<x-mail::button :url="$courseUrl">
Ver Curso
</x-mail::button>

Gracias por ser parte de nuestra comunidad de aprendizaje.

Saludos,<br>
{{ config('app.name') }}
</x-mail::message>
