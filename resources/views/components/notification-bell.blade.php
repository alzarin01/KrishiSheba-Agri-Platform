@php $unread = auth()->user()->unreadNotifications()->count(); @endphp
<a href="{{ route('notifications.index') }}" aria-label="{{ __('নোটিফিকেশন') }}" class="icon-btn">
    <i class="fa-solid fa-bell text-lg"></i>
    @if($unread > 0)
        <span class="count">{{ $unread > 99 ? '99+' : $unread }}</span>
    @endif
</a>
