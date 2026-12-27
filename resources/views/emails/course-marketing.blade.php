<x-mail::message>
Hola **{{ $studentName }}**,

El instructor **{{ $instructorName }}** del curso **{{ $courseName }}** te envía el siguiente mensaje:

---

{!! $emailContent !!}

---

<x-mail::button :url="$courseUrl">
Ver Curso
</x-mail::button>

Gracias por ser parte de nuestra comunidad de aprendizaje.

Saludos,<br>
{{ config('app.name') }}
</x-mail::message>
