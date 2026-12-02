<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('API Token') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Generate a token to use the API with Postman or any HTTP client. Creating a new token deletes the previous one.') }}
        </p>
    </header>

    @if (session('api_token'))
        <div class="mt-4 p-4 bg-yellow-50 border border-yellow-300 rounded">
            <p class="text-sm text-gray-700">
                {{ __('Copy your token now, it will not be shown again:') }}
            </p>
            <code class="mt-2 block break-all text-sm font-mono text-gray-900">{{ session('api_token') }}</code>
        </div>
    @endif

    <form method="post" action="{{ route('api-token.store') }}" class="mt-6">
        @csrf

        <x-primary-button>{{ __('Generate token') }}</x-primary-button>
    </form>
</section>
