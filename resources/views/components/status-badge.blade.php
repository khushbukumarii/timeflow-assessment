@props(['status'])

<span class="px-3 py-1 rounded-full text-white text-sm font-bold {{ $status == 'active' ? 'bg-green-500' : 'bg-gray-500' }}">
    {{ $status == 'active' ? 'WORKING NOW' : 'OFFLINE' }}
</span>