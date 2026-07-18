<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Kasir Dashboard') }}</title>

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body
        x-data="{ page: '', 'darkMode': false, 'sidebarToggle': false }"
        x-init="
             darkMode = JSON.parse(localStorage.getItem('darkMode'));
             $watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))"
        :class="{'dark bg-gray-950': darkMode === true}"
        class="font-outfit text-gray-900 dark:text-white antialiased bg-gray-50 dark:bg-gray-900 transition-colors duration-200"
    >
        <div class="flex h-screen overflow-hidden">
            <!-- Mobile Sidebar Backdrop -->
            <div
              x-show="sidebarToggle"
              x-transition:enter="transition-opacity ease-linear duration-200"
              x-transition:enter-start="opacity-0"
              x-transition:enter-end="opacity-100"
              x-transition:leave="transition-opacity ease-linear duration-200"
              x-transition:leave-start="opacity-100"
              x-transition:leave-end="opacity-0"
              @click="sidebarToggle = false"
              class="fixed inset-0 z-9998 bg-black/50 lg:hidden"
              style="display: none;"
            ></div>

            <!-- Sidebar -->
            @include('layouts.sidebar')

            <!-- Content Area -->
            <div class="relative flex flex-col flex-1 overflow-x-hidden overflow-y-auto">
                <!-- Header -->
                @include('layouts.header')

                <!-- Main Content -->
                <main class="p-4 mx-auto w-full max-w-[1440px] md:p-6 flex-grow">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>

