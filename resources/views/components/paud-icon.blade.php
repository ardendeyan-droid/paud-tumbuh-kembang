@props([
    'name' => 'brand',
    'size' => 20,
    'class' => '',
])

@php
    $attrs = $attributes->merge([
        'width' => $size,
        'height' => $size,
        'viewBox' => '0 0 24 24',
        'fill' => 'none',
        'xmlns' => 'http://www.w3.org/2000/svg',
        'aria-hidden' => 'true',
        'class' => trim('paud-icon ' . $class),
    ]);
@endphp

<svg {{ $attrs }}>
@switch($name)
    @case('brand')
        {{-- Tunas tumbuh & balok mainan PAUD --}}
        <rect x="3" y="13.5" width="8.5" height="7.5" rx="2.2" fill="currentColor" fill-opacity="0.22" stroke="currentColor" stroke-width="1.9"/>
        <rect x="12.5" y="13.5" width="8.5" height="7.5" rx="2.2" fill="currentColor" fill-opacity="0.12" stroke="currentColor" stroke-width="1.9"/>
        <path d="M12 13.5V7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        <path d="M12 9C12 6.2 14.2 4 17 4C17 6.8 14.8 9 12 9Z" fill="currentColor" fill-opacity="0.28" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
        <path d="M12 10.5C12 8.1 10 6.2 7.5 6.2C7.5 8.6 9.5 10.5 12 10.5Z" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
        @break

    @case('home')
        {{-- Rumah belajar PAUD --}}
        <path d="M3.5 10.5L12 3.8L20.5 10.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M5.5 9.5V19.2C5.5 19.9 6.1 20.5 6.8 20.5H17.2C17.9 20.5 18.5 19.9 18.5 19.2V9.5" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
        <path d="M9.8 20.5V14.8C9.8 14.1 10.4 13.5 11.1 13.5H12.9C13.6 13.5 14.2 14.1 14.2 14.8V20.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        <circle cx="12" cy="9.2" r="1.4" fill="currentColor"/>
        @break

    @case('kids')
        {{-- Dua anak PAUD ceria --}}
        <circle cx="9" cy="7.5" r="3" fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="1.9"/>
        <path d="M4 19.2C4 16.2 6.2 14.2 9 14.2C11.8 14.2 14 16.2 14 19.2" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        <circle cx="16.2" cy="8.5" r="2.4" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="1.8"/>
        <path d="M14.8 14.6C17.2 14.7 19.8 16.3 20 19.2" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        @break

    @case('clipboard')
        {{-- Papan observasi & ceklis harian --}}
        <rect x="5" y="4.5" width="14" height="16.5" rx="2.8" fill="currentColor" fill-opacity="0.12" stroke="currentColor" stroke-width="1.9"/>
        <path d="M9 4.5C9 3.6 9.7 3 10.5 3H13.5C14.3 3 15 3.6 15 4.5V5.8H9V4.5Z" fill="currentColor" fill-opacity="0.28" stroke="currentColor" stroke-width="1.7"/>
        <path d="M8.5 11.5L10.5 13.5L15.5 9.2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M8.5 16.5H15" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        @break

    @case('report')
        {{-- Buku rapor anak --}}
        <path d="M5 5.2C5 4.2 5.8 3.5 6.8 3.5H18.2C18.9 3.5 19.5 4.1 19.5 4.8V19.2C19.5 19.9 18.9 20.5 18.2 20.5H6.8C5.8 20.5 5 19.8 5 18.8V5.2Z" fill="currentColor" fill-opacity="0.13" stroke="currentColor" stroke-width="1.9"/>
        <path d="M8.5 3.5V20.5" stroke="currentColor" stroke-width="1.8"/>
        <path d="M11.5 8.5H16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        <path d="M11.5 12H16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        <path d="M11.5 15.5H14.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        @break

    @case('chart')
        {{-- Balok pertumbuhan bertingkat --}}
        <rect x="4" y="13" width="4.2" height="7.5" rx="1.4" fill="currentColor" fill-opacity="0.22" stroke="currentColor" stroke-width="1.8"/>
        <rect x="9.9" y="9" width="4.2" height="11.5" rx="1.4" fill="currentColor" fill-opacity="0.32" stroke="currentColor" stroke-width="1.8"/>
        <rect x="15.8" y="4.5" width="4.2" height="16" rx="1.4" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="1.8"/>
        @break

    @case('blocks')
        {{-- Balok mainan PAUD (A-B-C) --}}
        <rect x="3.5" y="12.5" width="7.5" height="7.5" rx="1.8" fill="currentColor" fill-opacity="0.22" stroke="currentColor" stroke-width="1.8"/>
        <rect x="13" y="12.5" width="7.5" height="7.5" rx="1.8" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8"/>
        <rect x="8.2" y="4" width="7.5" height="7.5" rx="1.8" fill="currentColor" fill-opacity="0.28" stroke="currentColor" stroke-width="1.8"/>
        @break

    @case('settings')
        {{-- Pengaturan lembaga --}}
        <circle cx="12" cy="12" r="3.2" fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="1.9"/>
        <path d="M12 3.2V5.2M12 18.8V20.8M4.8 7.8L6.5 8.8M17.5 15.2L19.2 16.2M4.8 16.2L6.5 15.2M17.5 8.8L19.2 7.8M3.2 12H5.2M18.8 12H20.8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        @break

    @case('sun')
        {{-- Matahari ceria (Kelas A) --}}
        <circle cx="12" cy="12" r="4.5" fill="currentColor" fill-opacity="0.24" stroke="currentColor" stroke-width="1.9"/>
        <path d="M12 3V5M12 19V21M3 12H5M19 12H21M5.6 5.6L7.1 7.1M16.9 16.9L18.4 18.4M18.4 5.6L16.9 7.1M7.1 16.9L5.6 18.4" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        @break

    @case('rainbow')
        {{-- Pelangi ceria (Kelas B) --}}
        <path d="M4 17C4 12.6 7.6 9 12 9C16.4 9 20 12.6 20 17" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        <path d="M7.2 17C7.2 14.3 9.3 12.2 12 12.2C14.7 12.2 16.8 14.3 16.8 17" stroke="currentColor" stroke-width="2" stroke-linecap="round" opacity="0.72"/>
        <path d="M10.2 17C10.2 16 11 15.2 12 15.2C13 15.2 13.8 16 13.8 17" stroke="currentColor" stroke-width="2" stroke-linecap="round" opacity="0.48"/>
        @break

    @case('sprout')
        {{-- Tunas tumbuh (Kelas C) --}}
        <path d="M12 20V10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        <path d="M12 12C12 8.2 15.2 5 19 5C19 8.8 15.8 12 12 12Z" fill="currentColor" fill-opacity="0.25" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
        <path d="M12 14C12 10.6 9.3 7.8 5.8 7.8C5.8 11.2 8.5 14 12 14Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
        <path d="M7.5 20H16.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        @break

    @case('crayon')
        {{-- Krayon / catatan anekdot --}}
        <path d="M14.5 4.8L19.2 9.5L9.5 19.2L4.2 19.8L4.8 14.5L14.5 4.8Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
        <path d="M12.2 7.1L16.9 11.8" stroke="currentColor" stroke-width="1.8"/>
        @break

    @case('camera')
        {{-- Kamera bukti karya anak --}}
        <path d="M4 9C4 7.9 4.9 7 6 7H8.2L9.6 5H14.4L15.8 7H18C19.1 7 20 7.9 20 9V17.5C20 18.6 19.1 19.5 18 19.5H6C4.9 19.5 4 18.6 4 17.5V9Z" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
        <circle cx="12" cy="13" r="3.2" fill="currentColor" fill-opacity="0.22" stroke="currentColor" stroke-width="1.8"/>
        @break

    @case('school')
        {{-- Gedung PAUD --}}
        <path d="M12 3.5L4 8.5H20L12 3.5Z" fill="currentColor" fill-opacity="0.24" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
        <path d="M5.5 8.5V19.5H18.5V8.5" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
        <rect x="9.8" y="13.5" width="4.4" height="6" rx="1" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="1.8"/>
        <path d="M3.5 19.5H20.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        @break

    @case('book')
        {{-- Buku cerita terbuka --}}
        <path d="M12 6.5C9.8 5 6.5 4.8 4 5.8V18.5C6.5 17.5 9.8 17.7 12 19.2C14.2 17.7 17.5 17.5 20 18.5V5.8C17.5 4.8 14.2 5 12 6.5Z" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
        <path d="M12 6.5V19.2" stroke="currentColor" stroke-width="1.8"/>
        @break

    @case('aspek-agama')
        <path d="M12 19.5C12 19.5 4.5 14.8 4.5 9.5C4.5 7 6.5 5 8.9 5C10.3 5 11.4 5.7 12 6.7C12.6 5.7 13.7 5 15.1 5C17.5 5 19.5 7 19.5 9.5C19.5 14.8 12 19.5 12 19.5Z" fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
        @break

    @case('aspek-fisik')
        <circle cx="13.5" cy="5.5" r="2" fill="currentColor" fill-opacity="0.25" stroke="currentColor" stroke-width="1.8"/>
        <path d="M7.5 11.5L11.5 9.5L14.5 12L18 10.5M11.5 9.5L10.5 14.5L7 19M10.5 14.5L14.5 16L15.5 20" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('aspek-kognitif')
        <path d="M8.5 5H13V7.2C13 8 13.7 8.6 14.5 8.6C15.3 8.6 16 8 16 7.2V5H18.5C19.3 5 20 5.7 20 6.5V11H17.8C17 11 16.4 11.7 16.4 12.5C16.4 13.3 17 14 17.8 14H20V18.5C20 19.3 19.3 20 18.5 20H5.5C4.7 20 4 19.3 4 18.5V6.5C4 5.7 4.7 5 5.5 5H8.5Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
        @break

    @case('aspek-bahasa')
        <path d="M4.5 6.5C4.5 5.4 5.4 4.5 6.5 4.5H17.5C18.6 4.5 19.5 5.4 19.5 6.5V14.5C19.5 15.6 18.6 16.5 17.5 16.5H9.5L5.5 19.8V16.5H6.5C5.4 16.5 4.5 15.6 4.5 14.5V6.5Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
        <path d="M8.5 9.5H15.5M8.5 12.5H13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        @break

    @case('aspek-sosial')
        <circle cx="8" cy="8" r="2.3" fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="1.8"/>
        <circle cx="16" cy="8" r="2.3" fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="1.8"/>
        <path d="M4.5 18.5C4.5 15.8 6.2 14 8.5 14C9.9 14 11.1 14.7 12 15.8C12.9 14.7 14.1 14 15.5 14C17.8 14 19.5 15.8 19.5 18.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        @break

    @case('aspek-seni')
        <path d="M12 4C7.5 4 4 7.3 4 11.4C4 14.8 6.7 17.2 9.2 17.2C10.2 17.2 10.8 17.8 10.8 18.6C10.8 19.4 11.5 20 12.4 20C16.8 20 20 16.7 20 12.2C20 7.6 16.5 4 12 4Z" fill="currentColor" fill-opacity="0.15" stroke="currentColor" stroke-width="1.9"/>
        <circle cx="8.5" cy="10" r="1.2" fill="currentColor"/>
        <circle cx="12" cy="8" r="1.2" fill="currentColor"/>
        <circle cx="15.5" cy="10" r="1.2" fill="currentColor"/>
        @break

    @case('calendar')
        <rect x="4" y="5.5" width="16" height="14.5" rx="2.5" fill="currentColor" fill-opacity="0.12" stroke="currentColor" stroke-width="1.9"/>
        <path d="M8 3.5V7M16 3.5V7M4 10H20" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        <circle cx="12" cy="14.8" r="1.5" fill="currentColor"/>
        @break

    @case('check-circle')
        <circle cx="12" cy="12" r="8.8" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="1.9"/>
        <path d="M8.5 12.2L10.8 14.5L15.8 9.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('clock')
        <circle cx="12" cy="12" r="8.8" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.9"/>
        <path d="M12 7.5V12.2L15 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('plus')
        <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/>
        @break

    @case('pencil')
        <path d="M15.2 4.8L19.2 8.8L8.5 19.5H4.5V15.5L15.2 4.8Z" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
        @break

    @case('trash')
        <path d="M5 7H19M9 7V5C9 4.4 9.4 4 10 4H14C14.6 4 15 4.4 15 5V7M7.2 7L8 19C8 19.6 8.5 20 9.1 20H14.9C15.5 20 16 19.6 16 19L16.8 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('printer')
        <path d="M7 8.5V4.5H17V8.5M7 16H5.5C4.7 16 4 15.3 4 14.5V10.5C4 9.4 4.9 8.5 6 8.5H18C19.1 8.5 20 9.4 20 10.5V14.5C20 15.3 19.3 16 18.5 16H17" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
        <rect x="7" y="13.5" width="10" height="6.5" rx="1" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8"/>
        @break

    @case('search')
        <circle cx="11" cy="11" r="6.5" fill="currentColor" fill-opacity="0.1" stroke="currentColor" stroke-width="1.9"/>
        <path d="M16 16L20 20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        @break

    @case('filter')
        <path d="M4.5 6H19.5L14 12.5V18L10 19.5V12.5L4.5 6Z" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
        @break

    @case('reset')
        <path d="M5 10C6.2 6.8 9.3 4.8 12.8 5C16.7 5.2 19.8 8.4 19.8 12.3C19.8 16.2 16.6 19.3 12.7 19.3C9.6 19.3 7 17.4 6 14.7" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        <path d="M4.5 6.5V10.5H8.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('arrow-left')
        <path d="M18 12H6M11 7L6 12L11 17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('arrow-right')
        <path d="M6 12H18M13 7L18 12L13 17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('chevron-right')
        <path d="M9.5 6.5L15 12L9.5 17.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('logout')
        <path d="M10 5H6.5C5.4 5 4.5 5.9 4.5 7V17C4.5 18.1 5.4 19 6.5 19H10" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        <path d="M15 8.5L19 12L15 15.5M9.5 12H18.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('login')
        <path d="M14 5H17.5C18.6 5 19.5 5.9 19.5 7V17C19.5 18.1 18.6 19 17.5 19H14" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        <path d="M10.5 8.5L14.5 12L10.5 15.5M4.5 12H14" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('download')
        <path d="M12 4.5V14.5M8 11L12 15L16 11" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M5 17.5V18.5C5 19.3 5.7 20 6.5 20H17.5C18.3 20 19 19.3 19 18.5V17.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        @break

    @case('upload')
        <path d="M12 15.5V5.5M8 9L12 5L16 9" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M5 17.5V18.5C5 19.3 5.7 20 6.5 20H17.5C18.3 20 19 19.3 19 18.5V17.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        @break

    @case('list')
        <path d="M4.5 7H19.5M4.5 12H19.5M4.5 17H19.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        @break

    @case('shield')
        <path d="M12 3.8L5.5 6.5V11.8C5.5 15.9 8.3 19.2 12 20.4C15.7 19.2 18.5 15.9 18.5 11.8V6.5L12 3.8Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
        <path d="M9.2 12L11.2 14L15 10" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('eye')
        <path d="M2.5 12C4.6 8 8 6 12 6C16 6 19.4 8 21.5 12C19.4 16 16 18 12 18C8 18 4.6 16 2.5 12Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
        <circle cx="12" cy="12" r="2.6" fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="1.8"/>
        @break

    @case('eye-off')
        <path d="M3.5 12C5.4 8.4 8.5 6.5 12 6.5C15.5 6.5 18.6 8.4 20.5 12C19.6 13.7 18.4 15.1 17 16M9.5 17.2C6.8 16.5 4.7 14.6 3.5 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        <path d="M4.5 4.5L19.5 19.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        @break

    @case('mail')
        <rect x="3.5" y="5.5" width="17" height="13" rx="2.5" fill="currentColor" fill-opacity="0.12" stroke="currentColor" stroke-width="1.8"/>
        <path d="M4.5 7L12 12.5L19.5 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('lock')
        <rect x="5" y="10.5" width="14" height="9.5" rx="2.5" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8"/>
        <path d="M8 10.5V7.8C8 5.6 9.8 4 12 4C14.2 4 16 5.6 16 7.8V10.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        @break

    @case('image')
        <rect x="4" y="5" width="16" height="14" rx="2.5" fill="currentColor" fill-opacity="0.12" stroke="currentColor" stroke-width="1.8"/>
        <circle cx="9" cy="9.5" r="1.4" fill="currentColor"/>
        <path d="M5 16.5L10 12L13.5 15L16 12.8L19 16.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('person')
        <circle cx="12" cy="8.5" r="3.4" fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="1.9"/>
        <path d="M5.5 19.5C5.5 16.2 8.4 14 12 14C15.6 14 18.5 16.2 18.5 19.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        @break

    @case('trend-up')
        <path d="M4 16.5L9.5 11L13.5 14.5L20 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M15.5 7.5H20V12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        @break

    @case('alert')
        <circle cx="12" cy="12" r="8.8" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.9"/>
        <path d="M12 8V12.5M12 16H12.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        @break

    @default
        <circle cx="12" cy="12" r="7" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="1.9"/>
@endswitch
</svg>
