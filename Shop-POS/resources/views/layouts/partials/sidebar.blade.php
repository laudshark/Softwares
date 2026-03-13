<!-- Left side column. contains the logo and sidebar -->
@php
    $sidebarHasCustomLogo = businessBrandHasUploadedLogo();
@endphp
<aside class="side-bar app-sidebar tw-relative tw-hidden tw-h-full tw-bg-white tw-w-64 xl:tw-w-64 lg:tw-flex lg:tw-flex-col tw-shrink-0">

    <!-- sidebar: style can be found in sidebar.less -->

    {{-- <a href="{{route('home')}}" class="logo">
		<span class="logo-lg">{{ Session::get('business.name') }}</span>
	</a> --}}

    <a href="{{route('home')}}"
        class="sidebar-brand tw-flex tw-items-center tw-w-full tw-border-r tw-bg-@if(!empty(session('business.theme_color'))){{session('business.theme_color')}}@else{{'primary'}}@endif-800 tw-shrink-0 tw-border-primary-500/30">
        <div class="sidebar-brand-inner">
            <div class="sidebar-brand-mark {{ $sidebarHasCustomLogo ? 'sidebar-brand-mark--uploaded' : '' }}">
                <img
                    src="{{ businessBrandLogoUrl($sidebarHasCustomLogo ? 'full' : 'mark') }}"
                    alt="{{ businessBrandName('Shop POS') }}"
                    >
            </div>
            <div class="sidebar-brand-copy">
                <span class="sidebar-brand-eyebrow">Shop POS</span>
                <p class="tw-text-lg tw-font-medium tw-text-white side-bar-heading">
                    {{ Session::get('business.name') }}
                    <span class="sidebar-status-dot tw-inline-block tw-w-3 tw-h-3 tw-bg-green-400 tw-rounded-full" title="Online"></span>
                </p>
            </div>
        </div>
    </a>

    <!-- Sidebar Menu -->
    {!! Menu::render('admin-sidebar-menu', 'adminltecustom') !!}

    @if (auth()->check() && auth()->user()->can('backup'))
        <div class="sidebar-footer-actions">
            <div class="sidebar-footer-head">
                <span class="sidebar-footer-eyebrow">Recovery Tools</span>
                <p class="sidebar-footer-note">Create a fresh snapshot or open saved backup packages.</p>
            </div>
            <a href="{{ action([\App\Http\Controllers\BackUpController::class, 'create']) }}"
                class="sidebar-footer-action sidebar-footer-action--primary link_confirmation">
                <span class="sidebar-footer-action__icon">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M7 18a4.6 4.4 0 0 1 0 -9a5 4.8 0 0 1 9.7 -1.5a4 3.8 0 0 1 1.3 7.5" />
                        <path d="M12 12l0 9" />
                        <path d="M9 18l3 3l3 -3" />
                    </svg>
                </span>
                <span class="sidebar-footer-action__copy">
                    <span class="sidebar-footer-action__title">Create Backup</span>
                    <span class="sidebar-footer-action__meta">Generate a fresh backup package</span>
                </span>
            </a>
            <a href="{{ action([\App\Http\Controllers\BackUpController::class, 'index']) }}#backup-files"
                class="sidebar-footer-action {{ request()->segment(1) === 'backup' ? 'sidebar-footer-action--active' : '' }}">
                <span class="sidebar-footer-action__icon">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M3 12a9 9 0 1 0 3 -6.7" />
                        <path d="M3 3v6h6" />
                        <path d="M12 7v5l4 2" />
                    </svg>
                </span>
                <span class="sidebar-footer-action__copy">
                    <span class="sidebar-footer-action__title">Restore</span>
                    <span class="sidebar-footer-action__meta">Open saved backups and downloads</span>
                </span>
            </a>
        </div>
    @endif

    <!-- /.sidebar-menu -->
    <!-- /.sidebar -->
</aside>
