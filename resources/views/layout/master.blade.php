<!DOCTYPE html>
<html lang="en">

    @include('layout.head')

    <body id="page-top">
        @include('layout.header')

        <main >
            @yield('content')
        </main>

        @include('layout.footer')
    </body>
</html>