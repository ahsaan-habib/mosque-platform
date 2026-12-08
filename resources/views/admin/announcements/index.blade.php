@php($title = 'Announcements')
@extends('admin.layouts.app')

@section('content')
    <div class="admin-header">
        <div><p class="section-kicker">Announcements</p><h1 class="section-title">Manage announcements</h1></div>
        <a href="{{ route('admin.announcements.create') }}" class="admin-button">New announcement</a>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Title</th><th>Publish date</th><th>Active</th><th class="admin-actions-cell"></th></tr></thead>
            <tbody>
                @foreach ($announcements as $announcement)
                    <tr><td>{{ $announcement->localized('title', 'fi') }}</td><td>{{ $announcement->publish_date->format('d M Y') }}</td><td>{{ $announcement->is_active ? 'Yes' : 'No' }}</td><td class="admin-actions-cell"><a href="{{ route('admin.announcements.edit', $announcement) }}" class="admin-inline-link">Edit</a></td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
