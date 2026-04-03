<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Subscription') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('subscription.checkout') }}" method="GET" class="flex gap-3">
                        @csrf

                        <button 
                            type="submit"
                            name="price_id"
                            value="price_1THzmrCphBaSFM7nrNP1Pi9a"
                            class="px-4 py-2 bg-green-500 text-white rounded"
                        >
                            Plano mensal
                        </button>

                        <button 
                            type="submit"
                            name="price_id"
                            value="price_1THzmrCphBaSFM7nhGuUFlUp"
                            class="px-4 py-2 bg-green-500 text-white rounded"
                        >
                            Plano semestral
                        </button>

                        <button 
                            type="submit"
                            name="price_id"
                            value="price_1THzmrCphBaSFM7nmt9hr5H6"
                            class="px-4 py-2 bg-green-500 text-white rounded"
                        >
                            Plano anual
                        </button>
                    </form>
                </div>

                <div class="p-6 text-white">
                    @if (auth()->user()?->subscribed('premium'))
                        <p>You are subscribed.</p>
                    @else
                        <p>You are not subscribed.</p>
                    @endif
                </div>

                @if (session('success'))
                    <div 
                        x-data="{ show: true }" 
                        x-init="setTimeout(() => show = false, 5000)"
                        x-show="show"
                        x-transition
                        class="fixed top-5 right-5 bg-green-500 text-white px-4 py-2 rounded shadow"
                    >
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('cancel'))
                    <div 
                        x-data="{ show: true }" 
                        x-init="setTimeout(() => show = false, 5000)"
                        x-show="show"
                        x-transition
                        class="fixed top-5 right-5 bg-red-500 text-white px-4 py-2 rounded shadow"
                    >
                        {{ session('cancel') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
