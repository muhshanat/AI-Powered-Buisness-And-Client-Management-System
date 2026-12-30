@extends('organization.layouts.app')

@section('title', 'Order Requests')
@section('heading', 'Order Requests')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/organization-orders.css') }}">
@endpush

@section('content')
<div class="content-card">

    <div class="page-header">
        <div>
            <h2>Order Requests</h2>
            <p>Review customer order requests and open their chats for context.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="success-alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="order-summary">
        <div class="order-summary-card">
            <span>Total Requests</span>
            <strong>{{ $orders->total() }}</strong>
        </div>
    </div>

    @if($orders->count() > 0)
        <div class="table-responsive">
            <table class="order-table">
                <thead>
                    <tr>
                        <th>Request Number</th>
                        <th>Source</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Total Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>

                            <td>
                                <span class="order-badge">
                                    {{ $order->source === 'chat' ? 'Chat request' : 'Website' }}
                                </span>

                                @if($order->conversation_id)
                                    <div style="margin-top: 6px;">
                                        <a href="{{ route('organization.conversations.show', $order->conversation_id) }}">
                                            View chat
                                        </a>
                                    </div>
                                @endif
                            </td>

                            <td>{{ $order->customer_name }}</td>
                            <td>{{ $order->customer_phone }}</td>
                            <td>৳{{ number_format($order->total_amount, 2) }}</td>

                            <td>
                                <span class="order-badge {{ $order->payment_status }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </td>

                            <td>
                                <span class="order-badge {{ $order->status }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('organization.orders.show', $order->id) }}"
                                   class="btn btn-view">
                                    Review Request
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $orders->links() }}
        </div>
    @else
        <div class="empty-state">
            <h3>No Order Requests Yet</h3>
            <p>Customer orders submitted through chat will appear here for review.</p>
        </div>
    @endif

</div>
@endsection