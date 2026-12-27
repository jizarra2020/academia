@extends('layouts.app')

@section('content')
    <livewire:prompts.show :slug="$slug" />
@endsection
