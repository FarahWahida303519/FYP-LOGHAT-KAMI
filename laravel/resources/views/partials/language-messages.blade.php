<script>
    window.loghatMessages = {{ Illuminate\Support\Js::from(app()->isLocale('ms') ? app('translation.loader')->load('ms', '*', '*') : []) }};
</script>
