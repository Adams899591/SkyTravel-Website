<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'SkyTravel' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#05153d] text-white antialiased"
      x-data="{
          open: window.innerWidth >= 1024 && (() => { try { return localStorage.getItem('sidebar') !== '0' } catch (e) { return true } })(),
          toggle() {
              this.open = !this.open
              if (window.innerWidth >= 1024) { try { localStorage.setItem('sidebar', this.open ? '1' : '0') } catch (e) {} }
          }
      }">

    <div x-show="open" x-transition.opacity @click="open = false" style="display: none"
         class="fixed inset-0 z-30 bg-black/60 lg:hidden"></div>

    <x-user.sidebar />
 
    <div class="relative min-h-screen overflow-x-clip transition-[padding] duration-300"
         :class="open ? 'lg:pl-64' : 'lg:pl-0'">
        <x-user.topbar />
        {{ $slot }}
    </div>
</body>
</html>