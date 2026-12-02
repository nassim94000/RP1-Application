<!DOCTYPE html>
<html lang="fr">
@include('head')
<body>
    <header class="syn-app-header">
        <div class="syn-app-header__inner">
            <a href="/" class="syn-brand">
                <span class="syn-brand__name">Synchro</span>
            </a>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    @include('footer')
    @stack('scripts')
</body>
</html>