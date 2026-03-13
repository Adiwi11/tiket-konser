@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-black border-gray-700 text-white focus:border-red-600 focus:ring-red-600 rounded-lg shadow-sm']) }}>
