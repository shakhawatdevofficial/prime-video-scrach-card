@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@push('styles')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .stat-card {
        background-color: var(--color-surface-card);
        border: 1px solid var(--color-hairline);
        border-radius: 16px;
        padding: 20px;
    }

    .stat-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--color-muted);
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 26px;
        font-weight: 800;
        color: var(--color-ink);
    }

    .welcome-title {
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .welcome-text {
        font-size: 13px;
        color: var(--color-muted);
        line-height: 1.5;
    }
</style>
@endpush

@section('content')
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Scratch Cards</div>
            <div class="stat-value">0</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Redeemed Cards</div>
            <div class="stat-value" style="color: var(--color-primary);">0</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Active Resellers</div>
            <div class="stat-value" style="color: var(--color-secondary);">1</div>
        </div>
    </div>

    <div class="panel-card">
        <h2 class="welcome-title">Welcome, {{ auth()->user()->name }}</h2>
        <p class="welcome-text">
            You are logged in to the Gift Access Admin Panel. Use the top-right menu to manage your profile, change your password, or check notifications.
        </p>
    </div>
@endsection
