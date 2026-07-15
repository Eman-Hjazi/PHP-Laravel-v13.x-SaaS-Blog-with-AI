<x-layout>
    <x-slot:title>Notifications</x-slot:title>

 <main class="flex-grow pt-24 w-full max-w-container-max mx-auto px-gutter py-12">
            @foreach ($notifications as $notification)
            <div class="p-3 bg-white rounded shadow-sm mb-3">
                {{-- الوصول لبيانات المصفوفة المحولة تلقائياً من JSON --}}
                <h3 class="font-bold">{{ $notification->data['title'] }}</h3>
                <p>{{ $notification->data['body'] }}</p>

                {{-- عرض الوقت بتنسيق مقروء للبشر [4] --}}
                <small class="text-gray-500">
                    {{ $notification->created_at->diffForHumans() }}
                </small>
            </div>
        @endforeach
    </main>
</x-layout>
