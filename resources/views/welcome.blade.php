@extends('layouts.auth2')
@section('title', env('APP_TITLE', config('app.name', 'ultimatePOS')))
@inject('request', 'Illuminate\Http\Request')

@section('css')
<style>
/* Enhanced login page styling */
.landing-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    position: relative;
    overflow: hidden;
}

.landing-container::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    animation: float 20s infinite linear;
}

@keyframes float {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.app-title {
    background: linear-gradient(45deg, #ffffff, #e3f2fd);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 0 4px 8px rgba(0,0,0,0.3);
    position: relative;
}

.app-subtitle {
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
}

.logo-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(45deg, #64b5f6, #42a5f5);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem auto;
    box-shadow: 0 8px 32px rgba(0,0,0,0.2);
}

@media (max-width: 768px) {
    .app-title {
        font-size: 3rem !important;
    }
    .logo-icon {
        width: 60px;
        height: 60px;
    }
}
</style>
@endsection

@section('content')
<div class="col-md-12 col-sm-12 col-xs-12 right-col tw-pt-20 tw-pb-10 tw-px-5 tw-flex tw-flex-col tw-items-center tw-justify-center tw-min-h-screen landing-container">
    
    <!-- Logo Icon -->
    <div class="logo-icon">
        <svg class="tw-w-10 tw-h-10 tw-text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
        </svg>
    </div>

    <!-- App Title -->
    <div class="tw-text-5xl md:tw-text-6xl tw-font-extrabold tw-text-center tw-mb-4 app-title">
        {{ config('app.name', 'UltimatePOS') }}
    </div>
    
    <!-- App Subtitle -->
    <div class="tw-text-lg tw-font-medium tw-text-center tw-text-white tw-rounded-lg tw-px-6 tw-py-3 app-subtitle">
        {{ env('APP_TITLE', 'Inventory Management System') }}
    </div>

</div>
@endsection
            