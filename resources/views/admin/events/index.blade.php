@php($title = 'Events')
@extends('admin.layouts.app')

@section('content')
    <div class="admin-header">
        <div><p class="section-kicker">Events</p><h1 class="section-title">Manage events</h1></div>
        <a href="{{ route('admin.events.create') }}" class="admin-button">New event</a>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Title</th><th>Starts</th><th>Location</th><th>File</th><th class="admin-actions-cell"></th></tr></thead>
            <tbody>
                @foreach ($events as $event)
                    <tr><td>{{ $event->localized('title', 'fi') }}</td><td>{{ $event->starts_at->format('d M Y H:i') }}</td><td>{{ $event->localized('location', 'fi') }}</td><td>@if($event->resolved_attachment_url)<a href="{{ $event->resolved_attachment_url }}" target="_blank" rel="noopener noreferrer" class="admin-inline-link">{{ $event->attachment_name ?: 'Open file' }}</a>@else — @endif</td><td class="admin-actions-cell"><a href="{{ route('admin.events.edit', $event) }}" class="admin-inline-link">Edit</a></td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
