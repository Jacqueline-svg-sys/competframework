@extends('employee.layouts.app')
@section('title', 'Home')

@section('content')

<style>
    .hero-banner {
        background: linear-gradient(135deg, #7a1020 0%, #5c0d18 60%, #3d0810 100%);
        border-radius: 14px;
        padding: 48px 40px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }

    .hero-banner::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle, rgba(255,255,255,0.04) 1px, transparent 1px);
        background-size: 24px 24px;
        pointer-events: none;
    }

    .hero-decoration {
        position: absolute;
        right: 48px;
        top: 50%;
        transform: translateY(-50%);
        opacity: 0.15;
    }

    .hero-banner h1 {
        font-size: 32px;
        font-weight: 800;
        color: #fff;
        margin: 0 0 14px 0;
        line-height: 1.2;
        position: relative;
        z-index: 1;
        max-width: 680px;
    }

    .hero-banner p {
        font-size: 15px;
        color: rgba(255,255,255,0.75);
        line-height: 1.6;
        margin: 0;
        position: relative;
        z-index: 1;
        max-width: 560px;
    }

    .intro-card {
        background: #fff;
        border: 1px solid #e8e9eb;
        border-radius: 14px;
        padding: 36px 40px;
        margin-bottom: 24px;
    }

    .intro-card p {
        font-size: 15px;
        color: #374151;
        line-height: 1.85;
        margin: 0 0 20px 0;
    }

    .intro-card p:last-child { margin-bottom: 0; }

    .intro-card .highlight {
        font-size: 15px;
        font-weight: 700;
        color: #7a1020;
        line-height: 1.7;
        margin: 0;
    }

    .quick-links {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }

    .quick-link-card {
        background: #fff;
        border: 1px solid #e8e9eb;
        border-radius: 12px;
        padding: 28px 24px;
        text-decoration: none;
        display: block;
        transition: box-shadow 0.15s, border-color 0.15s;
    }

    .quick-link-card:hover {
        box-shadow: 0 4px 16px rgba(0,0,0,0.07);
        border-color: #d1d5db;
    }

    .quick-link-icon {
        width: 44px;
        height: 44px;
        background: #fdf5f5;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
    }

    .quick-link-title {
        font-size: 15px;
        font-weight: 700;
        color: #1a1d23;
        margin-bottom: 6px;
    }

    .quick-link-desc {
        font-size: 13px;
        color: #6b7280;
        line-height: 1.5;
    }

    .notice-banner {
        background: #fdf5f5;
        border: 1px solid #f3c4c4;
        border-radius: 12px;
        padding: 18px 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .notice-banner p {
        font-size: 13px;
        color: #7a1020;
        margin: 0;
        line-height: 1.5;
    }
</style>

{{-- Welcome Statement --}}
<div style="margin-bottom:24px;">
    <h1 style="font-size:26px; font-weight:700; color:#1a1d23; letter-spacing:-0.4px;">
        Welcome back, {{ Auth::user()->name }} 👋
    </h1>
    <p style="font-size:13px; color:#6b7280; margin-top:4px;">
        Here's an overview of the competency framework at LMI Holdings.
    </p>
</div>

{{-- Hero Banner --}}
<div class="hero-banner">
    <div class="hero-decoration">
        <svg width="160" height="160" fill="none" viewBox="0 0 160 160">
            <circle cx="80" cy="60" r="50" stroke="white" stroke-width="6"/>
            <path d="M80 110 L55 155 L80 140 L105 155 Z" stroke="white" stroke-width="6" fill="none" stroke-linejoin="round"/>
        </svg>
    </div>
    <h1>Welcome to the LMI Competency Framework</h1>
    <p>The Group-wide reference point for defining the skills, knowledge, abilities and behaviours required to succeed at LMI Holdings.</p>
</div>

{{-- Intro Text Card --}}
<div class="intro-card">
    <p>
        This framework reflects our commitment to building a high-performing, future-ready workforce by clearly
        articulating what excellence looks like across roles and levels. It provides a common language for
        performance, development, and career progression, ensuring consistency while supporting the diverse
        needs of our businesses.
    </p>
    <p>
        The LMI Competency Framework guides how we recruit, develop, assess, and grow our people. It aligns
        individual capability with business strategy and supports informed decisions on learning investments,
        talent development, and succession planning.
    </p>
    <p>
        As a living framework, it evolves with our strategy, our people, and the environments in which we
        operate. We encourage all employees and leaders to actively use the framework as a tool for continuous
        learning, professional growth, and shared accountability for performance.
    </p>
    <p class="highlight">
        Together, this framework helps us develop the capabilities that drive sustainable success for LMI Holdings.
    </p>
</div>

{{-- Quick Links --}}
<div class="quick-links">
    <a href="{{ route('employee.dashboard') }}" class="quick-link-card">
        <div class="quick-link-icon">
            <svg width="22" height="22" fill="none" stroke="#7a1020" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
            </svg>
        </div>
        <div class="quick-link-title">My Dashboard</div>
        <div class="quick-link-desc">View your competency scores and performance overview</div>
    </a>

    <a href="{{ route('employee.assessments') }}" class="quick-link-card">
        <div class="quick-link-icon">
            <svg width="22" height="22" fill="none" stroke="#7a1020" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
        </div>
        <div class="quick-link-title">My Assessments</div>
        <div class="quick-link-desc">Check your latest competency assessment results</div>
    </a>

    <a href="{{ route('employee.about') }}" class="quick-link-card">
        <div class="quick-link-icon">
            <svg width="22" height="22" fill="none" stroke="#7a1020" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
        </div>
        <div class="quick-link-title">About the Framework</div>
        <div class="quick-link-desc">Learn about the LMI Competency Framework</div>
    </a>
</div>

{{-- Notice --}}
<div class="notice-banner">
    <svg width="18" height="18" fill="none" stroke="#7a1020" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;">
        <circle cx="12" cy="12" r="10"/>
        <line x1="12" y1="8" x2="12" y2="12"/>
        <line x1="12" y1="16" x2="12.01" y2="16"/>
    </svg>
    <p>For any questions about the competency framework, please contact  L&D Unit (HR Department) - LMI Holdings.</p>
</div>

@endsection