@extends('layouts.app')

@section('content')
<div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 2rem;">
    <div style="background: white; border-radius: 16px; padding: 3rem; max-width: 500px; text-align: center; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        
        <div style="font-size: 3rem; margin-bottom: 1rem;">🔧</div>
        
        <h1 style="color: #1a202c; font-size: 1.8rem; margin-bottom: 0.5rem; font-weight: 700;">Database Connection Issue</h1>
        
        <p style="color: #6b7280; font-size: 1rem; line-height: 1.6; margin-bottom: 2rem;">
            The application is currently unable to connect to the database. This is usually due to MySQL services not running.
        </p>

        <div style="background: #fef3c7; border-left: 4px solid #f59e0b; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; text-align: left;">
            <h3 style="margin: 0 0 0.5rem 0; color: #92400e; font-weight: 600;">Quick Fix:</h3>
            <ol style="margin: 0; padding-left: 1.5rem; color: #92400e;">
                <li>Open <strong>Laragon</strong> application</li>
                <li>Click the <strong>Start</strong> button (power icon)</li>
                <li>Wait for services to turn <strong>green</strong></li>
                <li><strong>Refresh</strong> this page</li>
            </ol>
        </div>

        <div style="background: #f0f4ff; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; text-align: left;">
            <h3 style="margin: 0 0 1rem 0; color: #667eea; font-weight: 600;">📖 Setup Instructions:</h3>
            <p style="margin: 0; color: #1a202c; font-size: 0.95rem; line-height: 1.6;">
                For detailed setup instructions, see: <code style="background: #e5e7eb; padding: 0.25rem 0.5rem; border-radius: 4px;">SETUP_GUIDE.md</code>
            </p>
        </div>

        <a href="{{ route('home') }}" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 0.75rem 2rem; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.2s ease;">
            Try Again
        </a>

        <p style="color: #9ca3af; font-size: 0.85rem; margin-top: 2rem; margin-bottom: 0;">
            Error Code: SQLSTATE[HY000] [2002]
        </p>
    </div>
</div>
@endsection
