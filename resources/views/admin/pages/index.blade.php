@php($title = 'Pages')
@extends('admin.layouts.app')

@section('content')
    <div class="admin-header">
        <div>
            <p class="section-kicker">Pages</p>
            <h1 class="section-title">Dynamic page content</h1>
        </div>
        <a href="{{ route('admin.pages.create') }}" class="admin-button">New page</a>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Title</th><th>Slug</th><th>Home</th><th class="admin-actions-cell"></th></tr></thead>
            <tbody>
                @foreach ($pages as $page)
                    <tr>
                        <td>{{ $page->localized('title', 'fi') }}</td>
                        <td>{{ $page->slug }}</td>
                        <td>{{ $page->is_home ? 'Yes' : 'No' }}</td>
                        <td class="admin-actions-cell">
                            <a href="{{ route('admin.pages.edit', $page) }}" class="admin-inline-link">Edit</a>
                            <a href="{{ $page->public_url }}" target="_blank" rel="noopener noreferrer" class="ml-4 admin-inline-link">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
