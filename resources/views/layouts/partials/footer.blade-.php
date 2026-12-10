<footer class="app-footer">
    <span>© {{ date('Y') }} {{ \App\Models\ContactDetail::current()?->company_name ?? config('app.name') }}. All rights reserved.</span>
    <span>Built with Laravel {{ app()->version() }}</span>
</footer>
