@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-lg shadow-sm']) }}>
