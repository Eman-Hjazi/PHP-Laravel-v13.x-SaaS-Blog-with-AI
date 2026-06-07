@auth('web')
    <a href="{{ route('dashboard.posts.create') }}"
        class="ml-2 bg-primary-container text-on-primary px-6 py-2 rounded-lg font-ui-button text-ui-button hover:opacity-90 active:scale-95 transition-all">
        Create Post
    </a>
    <div class="ml-2">
        <span class="material-symbols-outlined" data-icon="account-circle">account_circle</span>
        {{ $user->name }}
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
    @else
    <a href="{{ route('login') }}"
        class="ml-2 bg-primary-container text-on-primary px-6 py-2 rounded-lg font-ui-button text-ui-button hover:opacity-90 active:scale-95 transition-all">
        Login
    </a>
@endauth
