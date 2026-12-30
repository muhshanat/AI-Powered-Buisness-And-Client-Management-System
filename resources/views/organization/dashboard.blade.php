@extends('organization.layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<style>
    .dashboard-welcome {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 24px;
        padding: 30px;
        border: 1px solid #d5e3f1;
        border-left: 4px solid #3287d8;
        border-radius: 14px;
        background: linear-gradient(110deg, #fff, #f0f7ff);
    }

    .dashboard-welcome h1 {
        margin-bottom: 8px;
        color: #153b60;
        font-size: 25px;
    }

    .dashboard-welcome p,
    .dashboard-date span {
        color: #71869d;
    }

    .dashboard-date {
        min-width: 140px;
        padding: 14px 18px;
        border: 1px solid #d5e3f1;
        border-radius: 12px;
        background: #fff;
        text-align: center;
    }

    .dashboard-date span,
    .dashboard-date strong {
        display: block;
    }

    .dashboard-date span {
        margin-bottom: 7px;
        font-size: 13px;
    }

    .dashboard-date strong {
        color: #153b60;
        font-size: 15px;
    }

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .dashboard-stat,
    .dashboard-panel {
        padding: 22px;
        border: 1px solid #cbdbea;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 4px 12px rgba(30, 65, 100, 0.06);
    }

    .dashboard-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        color: #405b78;
        font-size: 14px;
        font-weight: 600;
    }

    .dashboard-stat-icon {
        display: flex;
        width: 40px;
        height: 40px;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #e1effc;
        color: #2675bd;
        font-size: 19px;
    }

    .dashboard-stat h2 {
        margin-top: 18px;
        color: #153b60;
        font-size: 30px;
    }

    .dashboard-stat p {
        margin-top: 6px;
        color: #8294a8;
        font-size: 13px;
    }

    .dashboard-panels {
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 20px;
    }

    .dashboard-panel h3 {
        margin-bottom: 16px;
        color: #153b60;
        font-size: 18px;
    }

    .dashboard-info-row {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        padding: 13px 0;
        border-bottom: 1px solid #edf1f6;
        font-size: 14px;
    }

    .dashboard-info-row:last-child {
        border-bottom: 0;
    }

    .dashboard-info-row span {
        color: #71869d;
    }

    .dashboard-info-row strong {
        color: #244665;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .dashboard-status {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        background: #e1f5eb;
        color: #188453;
        font-size: 12px;
    }

    .dashboard-actions {
        display: grid;
        gap: 10px;
    }

    .dashboard-action {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 13px 15px;
        border: 1px solid #dce7f2;
        border-radius: 9px;
        color: #245c91;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.2s, border-color 0.2s;
    }

    .dashboard-action:hover {
        border-color: #9fc5e8;
        background: #f3f8fd;
    }

    .dashboard-action span:last-child {
        color: #7d97b0;
        font-size: 18px;
    }

    @media (max-width: 1050px) {
        .dashboard-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .dashboard-welcome {
            align-items: flex-start;
            flex-direction: column;
            padding: 22px;
        }

        .dashboard-stats,
        .dashboard-panels {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-welcome">
    <div>
        <h1>Welcome back, {{ $user->name }}!</h1>
        <p>Here’s an overview of your organization workspace.</p>
    </div>

    <div class="dashboard-date">
        <span>Today</span>
        <strong>{{ now()->format('d M Y') }}</strong>
    </div>
</div>

<div class="dashboard-stats">
    <div class="dashboard-stat">
        <div class="dashboard-stat-top">
            <span>Products</span>
            <span class="dashboard-stat-icon">▣</span>
        </div>
        <h2>{{ $productCount }}</h2>
        <p>Products in your organization</p>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-top">
            <span>Orders</span>
            <span class="dashboard-stat-icon">🛒</span>
        </div>
        <h2>{{ $orderCount }}</h2>
        <p>Orders received by your organization</p>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-top">
            <span>Conversations</span>
            <span class="dashboard-stat-icon">✉</span>
        </div>
        <h2>{{ $conversationCount }}</h2>
        <p>Customer conversations</p>
    </div>
</div>

<div class="dashboard-panels">
    <section class="dashboard-panel">
        <h3>Organization Information</h3>

        <div class="dashboard-info-row">
            <span>Organization Name</span>
            <strong>{{ $organization->name }}</strong>
        </div>

        <div class="dashboard-info-row">
            <span>Owner Name</span>
            <strong>{{ $user->name }}</strong>
        </div>

        <div class="dashboard-info-row">
            <span>Email Address</span>
            <strong>{{ $user->email }}</strong>
        </div>

        <div class="dashboard-info-row">
            <span>Account Status</span>
            <strong>
                <span class="dashboard-status">
                    {{ ucfirst($organization->status) }}
                </span>
            </strong>
        </div>
    </section>

    <section class="dashboard-panel">
        <h3>Quick Actions</h3>

        <nav class="dashboard-actions">
            <a class="dashboard-action" href="{{ route('organization.website-connection.index') }}">
                <span>View Products</span>
                <span aria-hidden="true">›</span>
            </a>

            <a class="dashboard-action" href="{{ route('organization.orders.index') }}">
                <span>View Orders</span>
                <span aria-hidden="true">›</span>
            </a>

            <a class="dashboard-action" href="{{ route('organization.conversations.index') }}">
                <span>Open Conversations</span>
                <span aria-hidden="true">›</span>
            </a>

            <a class="dashboard-action" href="{{ route('organization.settings.index') }}">
                <span>Organization Settings</span>
                <span aria-hidden="true">›</span>
            </a>
        </nav>
    </section>
</div>
@endsection