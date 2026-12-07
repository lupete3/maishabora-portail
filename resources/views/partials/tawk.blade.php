{{--
    Widget de chat tawk.to (avec l'assistant IA « AI Assist » s'il est activé
    dans le tableau de bord tawk.to). Inclus seulement si TAWK_PROPERTY_ID est
    renseigné dans .env : voir config/services.php.
--}}
<script type="text/javascript">
    var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
    @auth
    // Visiteur connecté : l'agent (humain ou IA) voit son nom et son email.
    Tawk_API.visitor = @json(['name' => auth()->user()->name, 'email' => auth()->user()->email]);
    @endauth
    (function () {
        var s1 = document.createElement('script'), s0 = document.getElementsByTagName('script')[0];
        s1.async = true;
        s1.src = @json('https://embed.tawk.to/' . rawurlencode(config('services.tawk.property_id')) . '/' . rawurlencode(config('services.tawk.widget_id')));
        s1.charset = 'UTF-8';
        s1.setAttribute('crossorigin', '*');
        s0.parentNode.insertBefore(s1, s0);
    })();
</script>
