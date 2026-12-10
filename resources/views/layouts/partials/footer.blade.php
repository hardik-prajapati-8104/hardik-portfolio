<footer class="app-footer">
    <span>© {{ date('Y') }} {{ \App\Models\ContactDetail::current()?->company_name ?? config('app.name') }}</span>
</footer>
