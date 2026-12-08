@php($title = 'Notices')
@extends('admin.layouts.app')

@section('content')
    <div class="admin-header">
        <div><p class="section-kicker">Notices</p><h1 class="section-title">Manage notices</h1></div>
        <a href="{{ route('admin.notices.create') }}" class="admin-button">New notice</a>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Title</th><th>Publish date</th><th>Active</th><th class="admin-actions-cell"></th></tr></thead>
            <tbody>
                @foreach ($notices as $notice)
                    <tr><td>{{ $notice->localized('title', 'fi') }}</td><td>{{ $notice->publish_date->format('d M Y') }}</td><td>{{ $notice->is_active ? 'Yes' : 'No' }}</td><td class="admin-actions-cell"><a href="{{ route('admin.notices.edit', $notice) }}" class="admin-inline-link">Edit</a></td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
